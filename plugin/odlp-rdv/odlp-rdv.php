<?php
/**
 * Plugin Name: Optique de la Place · Rendez-vous
 * Description: Prise de rendez-vous en ligne sur mesure : choix du service et de l'opticien, grille de créneaux, e-mails de confirmation et de rappel, flux agenda. Aucune donnée de santé.
 * Version: 1.0.0
 * Requires PHP: 8.1
 * Requires at least: 6.4
 * Text Domain: odlp-rdv
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

define( 'ODLP_RDV_VERSION', '1.0.0' );
define( 'ODLP_RDV_DIR', plugin_dir_path( __FILE__ ) );
define( 'ODLP_RDV_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'settings', 'availability', 'mail', 'rest', 'ics', 'admin', 'shortcode' ) as $odlp_rdv_file ) {
	require_once ODLP_RDV_DIR . 'inc/' . $odlp_rdv_file . '.php';
}

register_activation_hook(
	__FILE__,
	function () {
		odlp_rdv_settings();
		odlp_rdv_register_cpt();
		if ( ! wp_next_scheduled( 'odlp_rdv_cron' ) ) {
			wp_schedule_event( time() + 300, 'hourly', 'odlp_rdv_cron' );
		}
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'odlp_rdv_cron' );
	}
);

add_action(
	'odlp_rdv_cron',
	function () {
		odlp_rdv_send_reminders();
		odlp_rdv_purge_old();
	}
);
