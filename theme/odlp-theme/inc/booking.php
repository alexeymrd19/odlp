<?php
/**
 * Module de rendez-vous : shortcode du plugin choisi plus tard (Bookly pressenti),
 * avec repli « Appelez-nous » tant qu'il n'est pas en place.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Marque demandée dans l'adresse (?essayage=slug ; pas « marque », réservé par WordPress au type de contenu), si elle existe.
 *
 * @return WP_Post|null
 */
function odlp_requested_marque() {
	if ( empty( $_GET['essayage'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return null;
	}
	$slug  = sanitize_title( wp_unslash( $_GET['essayage'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$posts = get_posts(
		array(
			'post_type'      => 'marque',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);
	return $posts[0] ?? null;
}

/**
 * Motif demandé dans l'adresse (?motif=code), si connu.
 *
 * @return array{label:string,duree:string,slug:string}|null
 */
function odlp_requested_motif() {
	if ( empty( $_GET['motif'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return null;
	}
	$slug = sanitize_title( wp_unslash( $_GET['motif'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	foreach ( odlp_motifs() as $motif ) {
		if ( $motif['slug'] === $slug ) {
			return $motif;
		}
	}
	return null;
}

/**
 * Le shortcode configuré est-il utilisable (renseigné et plugin actif) ?
 */
function odlp_booking_code() {
	$code = trim( (string) odlp_mod( 'odlp_booking_shortcode' ) );
	if ( '' === $code && shortcode_exists( 'odlp_rdv' ) ) {
		$code = '[odlp_rdv service="{motif}" marque="{marque_nom}"]';
	}
	return $code;
}

/**
 * Le module maison (plugin odlp-rdv) gère lui-même le choix du service.
 */
function odlp_booking_is_native() {
	return shortcode_exists( 'odlp_rdv' ) && false !== strpos( odlp_booking_code(), 'odlp_rdv' );
}

function odlp_booking_shortcode_ready() {
	$code = odlp_booking_code();
	if ( '' === $code || ! preg_match( '/^\[\s*([A-Za-z0-9_\-]+)/', $code, $m ) ) {
		return false;
	}
	return shortcode_exists( $m[1] );
}

/**
 * Affiche le bloc de réservation complet.
 *
 * @param array $args compact (bool) : version courte pour l'accueil.
 */
function odlp_booking_block( $args = array() ) {
	$marque  = odlp_requested_marque();
	$motif   = odlp_requested_motif();
	$compact = ! empty( $args['compact'] );

	$data = '';
	if ( $marque ) {
		$data .= ' data-marque="' . esc_attr( get_the_title( $marque ) ) . '"';
	}
	if ( $motif ) {
		$data .= ' data-motif="' . esc_attr( $motif['label'] ) . '"';
	}
	echo '<div class="booking"' . $data . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

	if ( ( $marque || $motif ) && ! odlp_booking_is_native() ) {
		echo '<div class="booking__choice" role="status">';
		if ( $marque ) {
			echo '<p><span class="eyebrow">Essayage</span> ' . esc_html( get_the_title( $marque ) ) . '</p>';
		}
		if ( $motif ) {
			echo '<p><span class="eyebrow">Motif</span> ' . esc_html( $motif['label'] ) . ( $motif['duree'] ? ' · ' . esc_html( $motif['duree'] ) : '' ) . '</p>';
		}
		if ( $marque ) {
			echo '<p class="booking__hint">Indiquez « ' . esc_html( get_the_title( $marque ) ) . ' » dans votre demande : nous préparons la collection pour votre venue.</p>';
		}
		echo '</div>';
	}

	if ( odlp_booking_shortcode_ready() ) {
		if ( ! $compact ) {
			echo '<p class="booking__intro">' . esc_html( odlp_mod( 'odlp_booking_intro' ) ) . '</p>';
		}
		$code = odlp_booking_code();
		$code = str_replace(
			array( '{marque_nom}', '{marque}', '{motif}' ),
			array( $marque ? esc_attr( get_the_title( $marque ) ) : '', $marque ? esc_attr( $marque->post_name ) : '', $motif ? esc_attr( $motif['slug'] ) : '' ),
			$code
		);
		echo '<div class="booking__plugin">' . do_shortcode( $code ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		odlp_booking_fallback();
	}
	echo '</div>';
}

/**
 * Repli « Appelez-nous ».
 */
function odlp_booking_fallback() {
	$tel = odlp_tel_href();
	echo '<div class="booking__fallback">';
	echo '<p class="booking__fallback-title">Appelez-nous</p>';
	echo '<p>' . esc_html( odlp_mod( 'odlp_booking_fallback' ) ) . '</p>';
	if ( $tel ) {
		echo '<p><a class="btn btn--large" href="' . esc_url( $tel, array( 'tel' ) ) . '">' . odlp_icon( 'phone' ) . '<span>' . esc_html( odlp_mod( 'odlp_shop_phone' ) ) . '</span></a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p class="btn btn--large btn--disabled">' . odlp_icon( 'phone' ) . '<span>Téléphone ' . odlp_text_or_todo( odlp_mod( 'odlp_shop_phone' ) ) . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<p class="booking__hours-link"><a href="' . esc_url( odlp_page_url( 'magasin' ) ) . '#horaires">Voir les horaires d’ouverture</a></p>';
	if ( current_user_can( 'customize' ) && ! odlp_booking_shortcode_ready() ) {
		$code = trim( (string) odlp_mod( 'odlp_booking_shortcode' ) );
		$msg  = '' === $code
			? 'Visible par les administrateurs seulement : aucun shortcode de réservation n’est renseigné (Apparence › Personnaliser › Optique de la Place › Rendez-vous).'
			: 'Visible par les administrateurs seulement : le shortcode « ' . $code . ' » n’est pas reconnu. Le plugin de réservation est-il activé ?';
		echo '<p class="admin-hint">' . esc_html( $msg ) . '</p>';
	}
	echo '</div>';
}

/**
 * Shortcode [odlp_rendez_vous] pour placer le module dans n'importe quelle page.
 */
add_shortcode(
	'odlp_rendez_vous',
	function () {
		ob_start();
		odlp_booking_block();
		return ob_get_clean();
	}
);
