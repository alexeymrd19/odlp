<?php
/**
 * Optique de la Place : fonctions du thème.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

define( 'ODLP_VERSION', '1.0.0' );
define( 'ODLP_DIR', get_template_directory() );
define( 'ODLP_URI', get_template_directory_uri() );

require ODLP_DIR . '/inc/helpers.php';
require ODLP_DIR . '/inc/setup.php';
require ODLP_DIR . '/inc/fonts.php';
require ODLP_DIR . '/inc/customizer.php';
require ODLP_DIR . '/inc/cpt-marque.php';
require ODLP_DIR . '/inc/booking.php';
require ODLP_DIR . '/inc/brands-import.php';
require ODLP_DIR . '/inc/activation.php';
require ODLP_DIR . '/inc/admin.php';
