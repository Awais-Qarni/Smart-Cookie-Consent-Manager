<?php
/**
 * Installation, upgrades and deactivation.
 *
 * @package SmartCookieConsentManager
 */

defined( 'ABSPATH' ) || exit;

/**
 * Creates database tables, default options and scheduled events.
 */
class SCCM_Install {

	/**
	 * Database schema version. Bump when the table structure or stored data needs an upgrade step.
	 */
	const DB_VERSION = '8';

	/**
	 * Option that stores the installed schema version.
	 */
	const DB_VERSION_OPTION = 'sccm_db_version';

	/**
	 * Activation hook.
	 *
	 * @param bool $network_wide Whether activated network wide (multisite).
	 */
	public static function activate( $network_wide = false ) {
		if ( is_multisite() && $network_wide ) {
			$site_ids = get_sites(
				array(
					'fields' => 'ids',
					'number' => 0,
				)
			);
			foreach ( $site_ids as $site_id ) {
				switch_to_blog( $site_id );
				self::install();
				restore_current_blog();
			}
			return;
		}
		self::install();
	}

	/**
	 * Deactivation hook: remove scheduled events (data is kept).
	 */
	public static function deactivate() {
		wp_clear_scheduled_hook( 'sccm_scan_event' );
		wp_clear_scheduled_hook( 'sccm_daily_event' );
		wp_clear_scheduled_hook( 'sccm_purge_cache_event' );
		wp_clear_scheduled_hook( 'sccm_scan_continue_event' );
		wp_clear_scheduled_hook( 'sccm_report_send_event' );
	}

	/**
	 * Run the installer for the current site.
	 */
	public static function install() {
		self::create_tables();

		if ( false === get_option( SCCM_Settings::OPTION ) ) {
			// Autoloaded: the front end reads the settings on every request, so they should arrive
			// with the other options instead of costing an extra query.
			add_option( SCCM_Settings::OPTION, SCCM_Settings::defaults(), '', true );
		}
		if ( false === get_option( 'sccm_consent_version' ) ) {
			add_option( 'sccm_consent_version', 1 );
		}
		// A Cookie Policy page from an earlier install is linked again (never a second page).
		if ( class_exists( 'SCCM_Shortcodes', false ) ) {
			SCCM_Shortcodes::policy_page();
		}

		$previous = get_option( self::DB_VERSION_OPTION );
		SCCM_Cookies::seed_defaults();
		self::schedule_events();
		if ( false !== $previous && version_compare( (string) $previous, '2', '<' ) ) {
			self::upgrade_to_2();
		}
		if ( false !== $previous && version_compare( (string) $previous, '3', '<' ) ) {
			self::upgrade_to_3();
		}
		if ( false !== $previous && version_compare( (string) $previous, '4', '<' ) ) {
			self::upgrade_to_4();
		}
		if ( false !== $previous && version_compare( (string) $previous, '5', '<' ) ) {
			self::upgrade_to_5();
		}
		if ( false !== $previous && version_compare( (string) $previous, '6', '<' ) ) {
			self::upgrade_to_6();
		}
		if ( false !== $previous && version_compare( (string) $previous, '7', '<' ) ) {
			self::upgrade_to_7();
		}

		update_option( self::DB_VERSION_OPTION, self::DB_VERSION );
	}

	/**
	 * Version 7: visitors' browsers no longer report cookies (their reports listed cookies of
	 * extensions and other tools that the website does not set). Their stored data goes: the
	 * reported names waiting for more visitors, the pages they were seen on, the marks of review
	 * items that were only in the admin's browser, and the three settings.
	 */
	private static function upgrade_to_7() {
		foreach ( array( 'sccm_candidates', 'sccm_found_on', 'sccm_browser_only' ) as $option ) {
			delete_option( $option );
		}
		$settings = get_option( SCCM_Settings::OPTION );
		if ( is_array( $settings ) ) {
			unset( $settings['scanner_client'], $settings['learn_visitors'], $settings['learn_days'] );
			update_option( SCCM_Settings::OPTION, $settings, true );
			SCCM_Settings::flush();
		}
	}

	/**
	 * Version 5: local storage has no expiry date, so "Persistent" (which read like a retention
	 * period) becomes "No expiry date (stays until cleared)". Rows the site owner added by hand
	 * are left alone.
	 */
	private static function upgrade_to_5() {
		global $wpdb;
		// The old text as stored: in English, or translated when the site runs in another language.
		$old = array( 'Persistent', translate( 'Persistent', 'smart-cookie-consent-manager' ) ); // phpcs:ignore WordPress.WP.I18n
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( 'UPDATE %i SET duration = %s WHERE source <> %s AND type = %s AND duration IN (%s, %s)', SCCM_Cookies::table(), __( 'No expiry date (stays until cleared)', 'smart-cookie-consent-manager' ), 'manual', 'localStorage', $old[0], $old[1] ) );
		SCCM_Cookies::flush();
	}

	/**
	 * Version 6: Google Maps is Marketing (was Preferences). The map sets Google's NID cookie,
	 * which Google also uses for advertising. Rows the site owner added or edited by hand are left
	 * alone. Visitors are not asked again: the change only blocks more (the map now waits for
	 * Marketing). The page caches are cleared, so the banner shows the new category.
	 */
	private static function upgrade_to_6() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$moved = $wpdb->query( $wpdb->prepare( 'UPDATE %i SET category = %s WHERE source <> %s AND service = %s AND category = %s', SCCM_Cookies::table(), 'marketing', 'manual', 'google-maps', 'functional' ) );
		SCCM_Cookies::flush();
		if ( $moved ) {
			/** This action is documented in includes/class-sccm-cookies.php */
			do_action( 'sccm_cookie_list_changed' );
		}
	}

	/**
	 * Version 4: shortened IP addresses show their hidden part as *** instead of 0 (a 0 looked like
	 * a real address). Records saved before were shortened to "a.b.c.0" (IPv4) or "a:b:c::" (IPv6);
	 * only that shortening produced those values, so they are rewritten to the new form.
	 */
	private static function upgrade_to_4() {
		global $wpdb;
		$table = SCCM_Consent_Log::table();
		// phpcs:disable WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "UPDATE %i SET ip = CONCAT( LEFT( ip, CHAR_LENGTH( ip ) - 1 ), '***' ) WHERE ip REGEXP %s", $table, '^[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.0$' ) );
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, ip FROM %i WHERE ip LIKE %s", $table, '%::' ), ARRAY_A );
		// phpcs:enable
		foreach ( (array) $rows as $row ) {
			$packed = @inet_pton( $row['ip'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			if ( false !== $packed && 16 === strlen( $packed ) && str_repeat( "\0", 10 ) === substr( $packed, 6 ) ) {
				$wpdb->update( $table, array( 'ip' => SCCM_Consent_Log::anonymize_ip( $row['ip'] ) ), array( 'id' => (int) $row['id'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
		}
	}

	/**
	 * Version 3: button orders. The compact banner used to show "Allow all · Deny · Customize"
	 * (or "Deny · Allow all · Customize") whatever the order setting; "Customize" now takes the
	 * place of "Allow selection". Saved orders move to the new ones that keep the compact banner
	 * exactly as it was (the detailed dialog then shows Allow selection last).
	 */
	private static function upgrade_to_3() {
		$settings = get_option( SCCM_Settings::OPTION );
		if ( ! is_array( $settings ) || empty( $settings['button_order'] ) ) {
			return;
		}
		$map = array(
			'accept_first' => 'accept_reject',
			'reject_first' => 'reject_accept',
		);
		if ( isset( $map[ $settings['button_order'] ] ) ) {
			$settings['button_order'] = $map[ $settings['button_order'] ];
			update_option( SCCM_Settings::OPTION, $settings );
			SCCM_Settings::flush();
		}
	}

	/**
	 * Version 2: clean up the noisy cookie list of version 0.1.0.
	 *
	 *  - WordPress login cookies were listed for visitors (only logged-in users have them).
	 *  - Unreviewed items reported by browsers (local storage keys, extension cookies…) cluttered
	 *    the list. Real cookies are found again by the next scan.
	 *  - The settings are now autoloaded.
	 */
	private static function upgrade_to_2() {
		global $wpdb;
		$table = SCCM_Cookies::table();

		// phpcs:disable WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE source = %s AND service = %s', $table, 'default', 'wordpress' ) );
		$wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE status = %s AND source = %s', $table, 'pending', 'scanner' ) );
		// phpcs:enable
		delete_option( 'sccm_pending_alert' );

		$settings = get_option( SCCM_Settings::OPTION );
		if ( is_array( $settings ) ) {
			delete_option( SCCM_Settings::OPTION );
			add_option( SCCM_Settings::OPTION, $settings, '', true );
		}

		// Fill the list again with what is really on the site.
		wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'sccm_scan_event' );
	}

	/**
	 * Upgrade routine, called on every load; cheap when nothing changed.
	 */
	public static function maybe_upgrade() {
		if ( get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			self::install();
		}
	}

	/**
	 * Make sure the cron events exist and match the settings.
	 */
	public static function schedule_events() {
		$schedule = SCCM_Settings::get( 'scan_schedule' );

		$email_at = SCCM_Scanner::next_daily_time();

		// Scheduled scans run one hour before the daily email, so the email includes what they found.
		wp_clear_scheduled_hook( 'sccm_scan_event' );
		if ( in_array( $schedule, array( 'daily', 'weekly' ), true ) ) {
			$scan_at = $email_at - HOUR_IN_SECONDS;
			if ( $scan_at <= time() ) {
				$scan_at += DAY_IN_SECONDS;
			}
			wp_schedule_event( $scan_at, $schedule, 'sccm_scan_event' );
		}

		// The daily email (sent only when something changed) at the hour chosen in the settings.
		$next = wp_next_scheduled( SCCM_Scanner::DAILY_EVENT );
		if ( ! $next || (int) wp_date( 'G', $next ) !== (int) SCCM_Settings::get( 'alert_hour' ) ) {
			wp_clear_scheduled_hook( SCCM_Scanner::DAILY_EVENT );
			wp_schedule_event( $email_at, 'daily', SCCM_Scanner::DAILY_EVENT );
		}

		// First install: scan once shortly after activation so the cookie list is filled
		// before most visitors give consent (avoids asking them again a few days later).
		if ( false === get_option( 'sccm_last_scan' ) && 'off' !== $schedule ) {
			wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'sccm_scan_event' );
		}
	}

	/**
	 * Create or update the plugin tables.
	 */
	public static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();
		$cookies = $wpdb->prefix . 'sccm_cookies';
		$log     = $wpdb->prefix . 'sccm_consent_log';

		$sql_cookies = "CREATE TABLE {$cookies} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(191) NOT NULL,
			type varchar(20) NOT NULL DEFAULT 'cookie',
			category varchar(20) NOT NULL DEFAULT 'necessary',
			provider varchar(191) NOT NULL DEFAULT '',
			purpose text NULL,
			duration varchar(100) NOT NULL DEFAULT '',
			service varchar(64) NOT NULL DEFAULT '',
			status varchar(20) NOT NULL DEFAULT 'active',
			source varchar(20) NOT NULL DEFAULT 'manual',
			first_seen datetime NULL,
			last_seen datetime NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY name (name),
			KEY status (status),
			KEY category (category)
		) {$charset};";

		$sql_log = "CREATE TABLE {$log} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			consent_id varchar(64) NOT NULL,
			choice varchar(20) NOT NULL,
			categories varchar(191) NOT NULL DEFAULT '',
			gpc tinyint(1) NOT NULL DEFAULT 0,
			consent_version int(10) unsigned NOT NULL DEFAULT 1,
			url varchar(2048) NOT NULL DEFAULT '',
			ip varchar(100) NOT NULL DEFAULT '',
			user_agent varchar(255) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			imported_at datetime NULL,
			PRIMARY KEY  (id),
			KEY consent_id (consent_id),
			KEY created_at (created_at),
			KEY choice (choice)
		) {$charset};";

		dbDelta( $sql_cookies );
		dbDelta( $sql_log );
	}

	/**
	 * Remove every trace of the plugin (used by uninstall.php).
	 */
	public static function remove_all_data() {
		global $wpdb;

		// Uninstall only, when the owner chose "delete all data": the plugin's own tables.
		// phpcs:disable WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'sccm_cookies' ) );
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'sccm_consent_log' ) );
		// phpcs:enable
		if ( class_exists( 'SCCM_Cookies', false ) ) { // Not loaded by uninstall.php.
			SCCM_Cookies::flush();
		}

		foreach ( array( SCCM_Settings::OPTION, 'sccm_consent_version', self::DB_VERSION_OPTION, 'sccm_last_scan', 'sccm_pending_alert', 'sccm_last_alert', 'sccm_candidates', 'sccm_last_cache_purge', 'sccm_last_mail', 'sccm_scan_state', 'sccm_browser_scan', 'sccm_scan_tokens', 'sccm_scan_lock', 'sccm_browser_only', 'sccm_version_history', 'sccm_asset_retired', 'sccm_rest_check', 'sccm_found_on', 'sccm_report_sent', 'sccm_last_report_mail', 'sccm_report_job', 'sccm_rest_problem', 'sccm_consent_problem', 'sccm_measured_durations', 'sccm_last_import' ) as $option ) {
			delete_option( $option );
		}
		delete_metadata( 'user', 0, 'sccm_notice', '', true );

		wp_clear_scheduled_hook( 'sccm_scan_event' );
		wp_clear_scheduled_hook( 'sccm_daily_event' );
		wp_clear_scheduled_hook( 'sccm_purge_cache_event' );
		wp_clear_scheduled_hook( 'sccm_scan_continue_event' );
		wp_clear_scheduled_hook( 'sccm_report_send_event' );

		// Versioned copies of the plugin's CSS/JS (see SCCM_Plugin::asset()).
		$uploads = wp_upload_dir( null, false );
		if ( empty( $uploads['error'] ) ) {
			$dir = trailingslashit( $uploads['basedir'] ) . 'sccm-assets';
			foreach ( (array) glob( $dir . '/*' ) as $file ) {
				if ( $file ) {
					wp_delete_file( $file );
				}
			}
			@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
		}
	}
}
