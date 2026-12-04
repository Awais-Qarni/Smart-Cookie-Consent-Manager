<?php
/**
 * Admin tab: Tools.
 *
 * @package SmartCookieConsentManager
 * @var array $settings
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="sccm-panel">
	<h2><?php esc_html_e( 'Ask everyone again', 'smart-cookie-consent-manager' ); ?></h2>
	<?php $sccm_version = (int) get_option( 'sccm_consent_version', 1 ); ?>
	<p>
		<?php
		/* translators: 1: current banner version, 2: what is known about it, 3: next version */
		printf( esc_html__( 'Current banner version: %1$d (%2$s). Asking everyone again starts banner version %3$d: every visitor sees the banner again, for example after you change your cookie use or policy. Their new records show version %3$d, so you can tell them apart from older ones in Consent Records.', 'smart-cookie-consent-manager' ), (int) $sccm_version, esc_html( SCCM_Cookies::version_note( $sccm_version ) ? SCCM_Cookies::version_note( $sccm_version ) : __( 'no date known', 'smart-cookie-consent-manager' ) ), (int) $sccm_version + 1 );
		?>
	</p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php SCCM_Admin::action_fields( 'bump_version' ); ?>
		<button class="button button-primary" data-sccm-confirm><?php esc_html_e( 'Ask all visitors again', 'smart-cookie-consent-manager' ); ?></button>
	</form>
</div>

<div class="sccm-panel">
	<h2><?php esc_html_e( 'Export / import settings', 'smart-cookie-consent-manager' ); ?></h2>
	<p><?php esc_html_e( 'Export all settings and the cookie list to a file, then import it on another website that uses this plugin.', 'smart-cookie-consent-manager' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="sccm-inline-form">
		<?php SCCM_Admin::action_fields( 'export_settings' ); ?>
		<button class="button"><?php esc_html_e( 'Export settings', 'smart-cookie-consent-manager' ); ?></button>
	</form>
	<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="sccm-import">
		<?php SCCM_Admin::action_fields( 'import_settings' ); ?>
		<p><label for="sccm-import-file"><?php esc_html_e( 'Settings file (.json)', 'smart-cookie-consent-manager' ); ?></label><br>
			<input type="file" id="sccm-import-file" name="import_file" accept=".json,application/json" required></p>
		<p><label><input type="checkbox" name="with_cookies" value="1" checked> <?php esc_html_e( 'Also import the cookie list', 'smart-cookie-consent-manager' ); ?></label></p>
		<button class="button" data-sccm-confirm><?php esc_html_e( 'Import settings', 'smart-cookie-consent-manager' ); ?></button>
	</form>
</div>

<div class="sccm-panel" id="sccm-move-records">
	<h2><?php esc_html_e( 'Export / import consent records', 'smart-cookie-consent-manager' ); ?></h2>
	<p><?php esc_html_e( 'Export every consent record to a file, and import such a file to add its records to this website. Use it when records would otherwise be lost, for example when you move the website, restore a backup or replace it with a copy.', 'smart-cookie-consent-manager' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="sccm-inline-form">
		<?php SCCM_Admin::action_fields( 'export_log' ); ?>
		<button class="button"><?php esc_html_e( 'Export consent records', 'smart-cookie-consent-manager' ); ?></button>
	</form>
	<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="sccm-import" data-sccm-busy="<?php esc_attr_e( 'Importing… please wait', 'smart-cookie-consent-manager' ); ?>">
		<?php SCCM_Admin::action_fields( 'import_log' ); ?>
		<p><label for="sccm-import-log"><?php esc_html_e( 'Consent records file (.csv)', 'smart-cookie-consent-manager' ); ?></label><br>
			<input type="file" id="sccm-import-log" name="import_file" accept=".csv,text/csv" required></p>
		<?php /* translators: %s: size, e.g. 64 MB */ ?>
		<p class="description"><?php echo esc_html( sprintf( __( 'The file from Export consent records (or Consent Records → Export CSV). Largest file your server accepts: %s.', 'smart-cookie-consent-manager' ), size_format( wp_max_upload_size() ) ) ); ?></p>
		<button class="button"><?php esc_html_e( 'Import consent records', 'smart-cookie-consent-manager' ); ?></button>
	</form>
	<?php $sccm_imports = array_filter( (array) get_option( 'sccm_import_log', array() ), 'is_array' ); ?>
	<?php if ( $sccm_imports ) : ?>
		<table class="widefat striped sccm-import-log">
			<caption><?php esc_html_e( 'Recent imports (only administrators see this)', 'smart-cookie-consent-manager' ); ?></caption>
			<thead><tr>
				<th><?php esc_html_e( 'When', 'smart-cookie-consent-manager' ); ?></th>
				<th><?php esc_html_e( 'By', 'smart-cookie-consent-manager' ); ?></th>
				<th><?php esc_html_e( 'File', 'smart-cookie-consent-manager' ); ?></th>
				<th><?php esc_html_e( 'Added', 'smart-cookie-consent-manager' ); ?></th>
				<th><?php esc_html_e( 'Already here', 'smart-cookie-consent-manager' ); ?></th>
				<th><?php esc_html_e( 'Left out', 'smart-cookie-consent-manager' ); ?></th>
			</tr></thead>
			<tbody>
			<?php foreach ( $sccm_imports as $sccm_import ) : ?>
				<?php $sccm_user = get_userdata( (int) ( $sccm_import['user'] ?? 0 ) ); ?>
				<tr>
					<td><?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) ( $sccm_import['time'] ?? 0 ) ) ); ?></td>
					<td><?php echo esc_html( $sccm_user ? $sccm_user->display_name : __( 'a deleted user', 'smart-cookie-consent-manager' ) ); ?></td>
					<td class="sccm-break"><?php echo esc_html( (string) ( $sccm_import['file'] ?? '' ) ); ?></td>
					<td><?php echo (int) ( $sccm_import['added'] ?? 0 ); ?></td>
					<td><?php echo (int) ( $sccm_import['skipped'] ?? 0 ); ?></td>
					<td title="<?php esc_attr_e( 'Older than your retention period, or not valid.', 'smart-cookie-consent-manager' ); ?>"><?php echo (int) ( $sccm_import['old'] ?? 0 ) + (int) ( $sccm_import['invalid'] ?? 0 ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<details class="sccm-details">
		<summary><?php esc_html_e( 'How the import treats records', 'smart-cookie-consent-manager' ); ?></summary>
		<ul class="sccm-list">
			<li><?php esc_html_e( 'Records already here (same consent ID, time and choice) are skipped, so importing a file twice doubles nothing.', 'smart-cookie-consent-manager' ); ?></li>
			<li><?php esc_html_e( 'Every value is checked; lines that are not valid are left out and counted.', 'smart-cookie-consent-manager' ); ?></li>
			<li><?php esc_html_e( 'This website\'s privacy settings apply: full IP addresses are saved as set under Settings → Consent records, and records older than the retention period are not imported.', 'smart-cookie-consent-manager' ); ?></li>
			<li><?php esc_html_e( 'Imported records are stored exactly as they were given: same date, choice, categories and page. The list above shows who imported which file.', 'smart-cookie-consent-manager' ); ?></li>
			<li><?php esc_html_e( 'To keep the records a website collects while a copy of it is prepared: export just before the copy replaces it, import right after.', 'smart-cookie-consent-manager' ); ?></li>
		</ul>
	</details>
</div>

<div class="sccm-panel">
	<h2><?php esc_html_e( 'Uninstall', 'smart-cookie-consent-manager' ); ?></h2>
	<?php SCCM_Admin::form_open( 'tools' ); ?>
	<table class="form-table" role="presentation">
		<?php SCCM_Admin::checkbox( 'delete_on_uninstall', __( 'Delete all data when the plugin is deleted', 'smart-cookie-consent-manager' ), $settings['delete_on_uninstall'], __( 'Removes settings, the cookie list and all consent records. Keep this off if you may need the records as evidence.', 'smart-cookie-consent-manager' ) ); ?>
	</table>
	<?php SCCM_Admin::form_close(); ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php SCCM_Admin::action_fields( 'reset_settings' ); ?>
		<button class="button button-link-delete" data-sccm-confirm><?php esc_html_e( 'Reset settings to defaults', 'smart-cookie-consent-manager' ); ?></button>
	</form>
</div>

<p class="description">
	<?php
	printf(
		/* translators: %s: link to the Help tab */
		esc_html__( 'Shortcodes, links and code for developers are on the %s page.', 'smart-cookie-consent-manager' ),
		'<a href="' . esc_url( SCCM_Admin::url( 'help' ) . '#sccm-help-shortcodes' ) . '">' . esc_html__( 'Help', 'smart-cookie-consent-manager' ) . '</a>'
	);
	?>
</p>
