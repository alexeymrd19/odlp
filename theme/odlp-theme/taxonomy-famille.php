<?php
/**
 * Les pages de famille renvoient vers la page Marques filtrée.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

$term = get_queried_object();
wp_safe_redirect( add_query_arg( 'famille', $term->slug, odlp_page_url( 'marques' ) ) . '#liste', 301 );
exit;
