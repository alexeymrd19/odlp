<?php
/**
 * Shortcode [odlp_rdv service="" marque=""] : le module de réservation.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'odlp_rdv',
	function ( $atts ) {
		$a = shortcode_atts( array( 'service' => '', 'marque' => '' ), $atts, 'odlp_rdv' );
		wp_enqueue_style( 'odlp-rdv', ODLP_RDV_URL . 'assets/rdv.css', array(), ODLP_RDV_VERSION );
		wp_enqueue_script( 'odlp-rdv', ODLP_RDV_URL . 'assets/rdv.js', array(), ODLP_RDV_VERSION, true );

		$service = sanitize_title( $a['service'] );
		if ( '' === $service && ! empty( $_GET['motif'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$service = sanitize_title( wp_unslash( $_GET['motif'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		$marque = '';
		$slug   = sanitize_title( $a['marque'] );
		if ( '' === $slug && ! empty( $_GET['essayage'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$slug = sanitize_title( wp_unslash( $_GET['essayage'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		if ( '' !== $slug && post_type_exists( 'marque' ) ) {
			$p = get_posts( array( 'post_type' => 'marque', 'name' => $slug, 'post_status' => 'publish', 'posts_per_page' => 1 ) );
			if ( $p ) {
				$marque = get_the_title( $p[0] );
			}
		}
		$annuler = ! empty( $_GET['annuler'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_GET['annuler'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

		$tel = odlp_rdv_settings()['telephone'];
		return sprintf(
			'<div class="odlp-rdv" data-api="%s" data-service="%s" data-marque="%s" data-annuler="%s" data-privacy="%s" data-tel="%s"><noscript><p>La réservation en ligne demande JavaScript. Appelez-nous au %s : nous trouvons un créneau ensemble.</p></noscript></div>',
			esc_url( rest_url( 'odlp-rdv/v1' ) ),
			esc_attr( $service ),
			esc_attr( $marque ),
			esc_attr( $annuler ),
			esc_url( get_privacy_policy_url() ?: home_url( '/confidentialite/' ) ),
			esc_attr( $tel ),
			esc_html( $tel )
		);
	}
);
