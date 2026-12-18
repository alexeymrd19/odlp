<?php
/**
 * Flux agenda (ICS) par opticien, à abonner dans Google Agenda ou sur le téléphone.
 * L'adresse contient un jeton secret : ne la partager qu'avec l'opticien concerné.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adresse du flux d'un opticien.
 *
 * @param array<string,mixed> $o Opticien.
 */
function odlp_rdv_ics_url( $o ) {
	return add_query_arg( 'odlp_ics', $o['ics'], home_url( '/' ) );
}

add_action(
	'init',
	function () {
		if ( empty( $_GET['odlp_ics'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$token = sanitize_text_field( wp_unslash( $_GET['odlp_ics'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$found = null;
		foreach ( odlp_rdv_settings()['opticiens'] as $o ) {
			if ( ! empty( $o['ics'] ) && hash_equals( $o['ics'], $token ) ) {
				$found = $o;
			}
		}
		if ( ! $found ) {
			status_header( 404 );
			exit;
		}
		$ids = get_posts(
			array(
				'post_type'      => 'odlp_rdv',
				'post_status'    => 'publish',
				'posts_per_page' => 500,
				'fields'         => 'ids',
				'meta_query'     => array(
					'relation' => 'AND',
					array( 'key' => '_odlp_statut', 'value' => 'confirme' ),
					array( 'key' => '_odlp_opticien', 'value' => (int) $found['id'], 'type' => 'NUMERIC' ),
					array( 'key' => '_odlp_start', 'value' => time() - 7 * DAY_IN_SECONDS, 'compare' => '>', 'type' => 'NUMERIC' ),
				),
			)
		);
		$esc = fn( $t ) => str_replace( array( '\\', ';', ',', "\n" ), array( '\\\\', '\\;', '\\,', '\\n' ), (string) $t );
		$out = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Optique de la Place//Rendez-vous//FR\r\nCALSCALE:GREGORIAN\r\nX-WR-CALNAME:" . $esc( 'Rendez-vous · ' . $found['nom'] ) . "\r\n";
		foreach ( $ids as $id ) {
			$i    = odlp_rdv_info( $id );
			$out .= "BEGIN:VEVENT\r\nUID:odlp-rdv-{$id}@" . wp_parse_url( home_url(), PHP_URL_HOST ) . "\r\n"
				. 'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ) . "\r\n"
				. 'DTSTART:' . gmdate( 'Ymd\THis\Z', (int) get_post_meta( $id, '_odlp_start', true ) ) . "\r\n"
				. 'DTEND:' . gmdate( 'Ymd\THis\Z', (int) get_post_meta( $id, '_odlp_end', true ) ) . "\r\n"
				. 'SUMMARY:' . $esc( $i['prenom'] . ' · ' . $i['service'] ) . "\r\n"
				. 'DESCRIPTION:' . $esc( 'Tél. ' . $i['tel'] . ( $i['marque'] ? "\nMarque : " . $i['marque'] : '' ) ) . "\r\n"
				. "END:VEVENT\r\n";
		}
		$out .= "END:VCALENDAR\r\n";
		nocache_headers();
		header( 'Content-Type: text/calendar; charset=utf-8' );
		echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}
);
