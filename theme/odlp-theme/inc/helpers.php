<?php
/**
 * Fonctions utilitaires partagées par les gabarits.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

/** Marqueur des informations encore inconnues. */
const ODLP_TODO = '[À COMPLÉTER]';

/**
 * Valeurs par défaut des réglages du Customizer.
 * Aucune donnée inventée : ce qui n'est pas connu reste « [À COMPLÉTER] ».
 *
 * @return array<string,mixed>
 */
function odlp_defaults() {
	return array(
		// Accueil et style.
		'odlp_home_variation' => 'a',
		'odlp_title_font'     => 'michroma',
		'odlp_display_font'   => 'eb-garamond',
		'odlp_accent_enable'  => false,
		'odlp_accent_color'   => '#c8a96a',
		// Établissement.
		'odlp_shop_name'      => 'Optique de la Place',
		'odlp_shop_street'    => ODLP_TODO,
		'odlp_shop_postcode'  => ODLP_TODO,
		'odlp_shop_city'      => 'Quint-Fonsegrives',
		'odlp_shop_phone'     => ODLP_TODO,
		'odlp_shop_email'     => ODLP_TODO,
		'odlp_shop_hours'     => "Lundi | Fermé\nMardi | 9h–12h30 · 14h30–19h\nMercredi | 9h–12h30 · 14h30–19h\nJeudi | 9h–12h30 · 14h30–19h\nVendredi | 9h–12h30 · 14h30–19h\nSamedi | 9h–12h30 · 14h30–19h\nDimanche | Fermé",
		'odlp_shop_hours_note' => 'Horaires à valider avec Jules. Fermetures exceptionnelles : [À COMPLÉTER]',
		'odlp_shop_maps_url'  => '',
		'odlp_instagram_url'  => '',
		'odlp_facebook_url'   => '',
		// Rendez-vous.
		'odlp_booking_shortcode' => '',
		'odlp_booking_intro'     => 'Choisissez le motif, puis le créneau. Nous vous demandons seulement votre prénom, votre téléphone et votre e-mail.',
		'odlp_booking_fallback'  => 'La réservation en ligne arrive bientôt. En attendant, appelez-nous : nous trouvons un créneau ensemble.',
		'odlp_motifs'            => "Contrôle de la vue | 30 min | controle\nChoisir mes lunettes | 1 h 30 | lunettes\nLentilles | 30 min | lentilles\nAjustage ou réparation | 30 min | ajustage",
		// Textes d'accueil.
		'odlp_hero_title'     => 'Votre opticien, sur la place.',
		'odlp_hero_text'      => 'Examen de vue, montures de créateurs et lentilles, avec le temps qu’il faut. Réservez votre créneau en ligne.',
		'odlp_spirit_title'   => 'L’esprit de la maison',
		'odlp_spirit_text'    => '[À COMPLÉTER] Quelques lignes de Jules sur le magasin, son parcours et sa façon de conseiller.',
	);
}

/**
 * Lit un réglage du thème avec sa valeur par défaut.
 *
 * @param string $key Nom du réglage.
 * @return mixed
 */
function odlp_mod( $key ) {
	$defaults = odlp_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

/**
 * Vrai si la valeur est renseignée (ni vide ni marquée « À COMPLÉTER »).
 *
 * @param mixed $value Valeur.
 */
function odlp_is_filled( $value ) {
	if ( ! is_string( $value ) ) {
		return ! empty( $value );
	}
	$value = trim( $value );
	return '' !== $value && false === mb_stripos( $value, 'À COMPLÉTER' ) && false === stripos( $value, 'A COMPLETER' );
}

/**
 * Affiche une valeur, ou le marqueur visible si elle est inconnue.
 *
 * @param mixed $value Valeur.
 */
function odlp_text_or_todo( $value ) {
	if ( odlp_is_filled( $value ) ) {
		return esc_html( $value );
	}
	return '<span class="todo">' . esc_html( is_string( $value ) && '' !== trim( $value ) ? $value : ODLP_TODO ) . '</span>';
}

/**
 * Lien tel: à partir du numéro saisi (ou chaîne vide si inconnu).
 */
function odlp_tel_href() {
	$phone = odlp_mod( 'odlp_shop_phone' );
	if ( ! odlp_is_filled( $phone ) ) {
		return '';
	}
	$digits = preg_replace( '/[^0-9+]/', '', $phone );
	if ( str_starts_with( $digits, '0' ) ) {
		$digits = '+33' . substr( $digits, 1 );
	}
	return 'tel:' . $digits;
}

/**
 * Adresse complète sur une ligne.
 */
function odlp_address_line() {
	$parts = array(
		odlp_mod( 'odlp_shop_street' ),
		trim( odlp_mod( 'odlp_shop_postcode' ) . ' ' . odlp_mod( 'odlp_shop_city' ) ),
	);
	return implode( ', ', array_filter( $parts ) );
}

/**
 * Lignes d'horaires : tableau de [jour, heures].
 *
 * @return array<int,array{0:string,1:string}>
 */
function odlp_hours() {
	$rows = array();
	foreach ( preg_split( '/\r?\n/', (string) odlp_mod( 'odlp_shop_hours' ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$bits   = array_map( 'trim', explode( '|', $line, 2 ) );
		$rows[] = array( $bits[0], $bits[1] ?? '' );
	}
	return $rows;
}

/**
 * Motifs de rendez-vous : tableau de ['label','duree','slug'].
 *
 * @return array<int,array{label:string,duree:string,slug:string}>
 */
function odlp_motifs() {
	$rows = array();
	foreach ( preg_split( '/\r?\n/', (string) odlp_mod( 'odlp_motifs' ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$bits   = array_map( 'trim', explode( '|', $line ) );
		$rows[] = array(
			'label' => $bits[0],
			'duree' => $bits[1] ?? '',
			'slug'  => sanitize_title( $bits[2] ?? $bits[0] ),
		);
	}
	return $rows;
}

/**
 * Adresse d'une page créée par le thème, par son slug.
 *
 * @param string $slug Slug de la page.
 */
function odlp_page_url( $slug ) {
	// La liste des marques garde l'adresse du site actuel : /lunettes/.
	if ( 'marques' === $slug ) {
		$slug = 'lunettes';
	}
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Adresse de la page rendez-vous, avec marque ou motif préremplis.
 *
 * @param array<string,string> $args Paramètres (marque, motif).
 */
function odlp_booking_url( $args = array() ) {
	$args = array_filter( array_map( 'sanitize_title', $args ) );
	return add_query_arg( $args, odlp_page_url( 'rendez-vous' ) );
}

/**
 * Libellés des emplacements photo (Customizer et repères).
 *
 * @return array<string,array{label:string,format:string,where:string}>
 */
function odlp_photo_slots() {
	return array(
		'vitrine'          => array( 'label' => 'Vitrine et montures', 'format' => 'vertical', 'where' => 'Accueil B, tête de la page Marques' ),
		'facade_v'         => array( 'label' => 'Façade du magasin', 'format' => 'vertical', 'where' => 'Section magasin de l’accueil' ),
		'facade_h'         => array( 'label' => 'Façade du magasin', 'format' => 'horizontal', 'where' => 'Page Magasin' ),
		'interieur_v'      => array( 'label' => 'Intérieur du magasin', 'format' => 'vertical', 'where' => '« L’esprit de la maison »' ),
		'interieur_h'      => array( 'label' => 'Intérieur du magasin', 'format' => 'horizontal', 'where' => 'Page Magasin' ),
		'atelier'          => array( 'label' => 'Atelier', 'format' => 'horizontal', 'where' => 'Page Magasin' ),
		'examen'           => array( 'label' => 'Examen de vue', 'format' => 'vertical', 'where' => 'Service « Contrôle de la vue »' ),
		'essayage'         => array( 'label' => 'Essayage', 'format' => 'vertical', 'where' => 'Service « Choisir mes lunettes »' ),
		'lentilles'        => array( 'label' => 'Conseil lentilles', 'format' => 'vertical', 'where' => 'Service lentilles, page Lentilles' ),
		'reglage'          => array( 'label' => 'Réglage, ajustage', 'format' => 'vertical', 'where' => 'Service « Ajustage ou réparation »' ),
		'hero_a'           => array( 'label' => 'Photo d’accueil A', 'format' => 'horizontal', 'where' => 'Accueil A (créneau direct)' ),
		'hero_c'           => array( 'label' => 'Photo d’accueil C', 'format' => 'horizontal', 'where' => 'Accueil C (guidé)' ),
	);
}

/**
 * Affiche une photo du Customizer, ou un repère « photo à venir ».
 *
 * @param string $slot  Emplacement (voir odlp_photo_slots()).
 * @param string $class Classe CSS supplémentaire.
 * @param string $sizes Attribut sizes.
 */
function odlp_photo( $slot, $class = '', $sizes = '(min-width: 960px) 50vw, 100vw' ) {
	$slots = odlp_photo_slots();
	$info  = $slots[ $slot ] ?? array( 'label' => $slot, 'format' => 'vertical', 'where' => '' );
	$id    = absint( get_theme_mod( 'odlp_photo_' . $slot ) );
	$ratio = 'horizontal' === $info['format'] ? 'ratio-landscape' : 'ratio-portrait';
	$size  = 'horizontal' === $info['format'] ? 'odlp-landscape' : 'odlp-portrait';
	odlp_image_or_placeholder( $id, $info['label'], $info['format'], trim( "$ratio $class" ), $size, $sizes );
}

/**
 * Image de la médiathèque, ou repère « photo à venir ».
 *
 * @param int    $id     ID de la pièce jointe (0 si aucune).
 * @param string $label  Ce que la photo doit montrer.
 * @param string $format vertical|horizontal.
 * @param string $class  Classes CSS.
 * @param string $size   Taille d'image.
 * @param string $sizes  Attribut sizes.
 */
function odlp_image_or_placeholder( $id, $label, $format, $class, $size = 'large', $sizes = '100vw' ) {
	echo '<figure class="photo ' . esc_attr( $class ) . '">';
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image(
			$id,
			$size,
			false,
			array(
				'loading' => 'lazy',
				'sizes'   => $sizes,
			)
		);
	} else {
		$fmt = 'horizontal' === $format ? 'horizontale 3:2' : 'verticale 4:5';
		echo '<span class="photo-placeholder" role="img" aria-label="' . esc_attr( 'Photo à venir : ' . $label ) . '">';
		echo '<span class="photo-placeholder__label">Photo à venir</span>';
		echo '<span class="photo-placeholder__what">' . esc_html( $label ) . '</span>';
		echo '<span class="photo-placeholder__fmt">' . esc_html( $fmt ) . '</span>';
		echo '</span>';
	}
	echo '</figure>';
}

/**
 * Titre d'accroche : la partie après la première virgule passe en italique
 * lavande (« Votre opticien, <em>sur la place.</em> »), comme sur Instagram.
 *
 * @param string $text Titre brut.
 * @return string HTML échappé.
 */
function odlp_display_html( $text ) {
	$parts = explode( ',', (string) $text, 2 );
	if ( 2 !== count( $parts ) ) {
		return esc_html( $text );
	}
	return esc_html( $parts[0] ) . ', <em>' . esc_html( trim( $parts[1] ) ) . '</em>';
}

/**
 * Icône SVG en ligne (traits fins, couleur héritée).
 *
 * @param string $name Nom de l'icône.
 */
function odlp_icon( $name ) {
	$paths = array(
		'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',
		'frames'   => '<circle cx="6.5" cy="13" r="3.5"/><circle cx="17.5" cy="13" r="3.5"/><path d="M10 13c.7-.8 3.3-.8 4 0"/><path d="M3 13 4.5 7M21 13l-1.5-6"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="1.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/><path d="M12 13.5v4M10 15.5h4"/>',
		'lens'     => '<circle cx="12" cy="12" r="8.5"/><path d="M6.5 9.5c1.5-2.6 4.5-3.6 7.5-2.8"/>',
		'shop'     => '<path d="M4 9h16l-1-5H5L4 9Z"/><path d="M5 9v11h14V9"/><path d="M9.5 20v-6h5v6"/>',
		'phone'    => '<path d="M5 3.5h3.5l1.5 4.5-2 1.5a12 12 0 0 0 6.5 6.5l1.5-2 4.5 1.5V19a1.5 1.5 0 0 1-1.5 1.5A16.5 16.5 0 0 1 3.5 5 1.5 1.5 0 0 1 5 3.5Z"/>',
		'pin'      => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'eye'      => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>',
		'tool'     => '<path d="M14.5 6.5a4 4 0 0 0 5 5l-8 8a2.1 2.1 0 0 1-3-3l8-8a4 4 0 0 0-2-2Z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Icône associée à un motif de rendez-vous.
 *
 * @param string $slug Slug du motif.
 */
function odlp_motif_icon( $slug ) {
	$map = array(
		'controle'  => 'eye',
		'lunettes'  => 'frames',
		'lentilles' => 'lens',
		'ajustage'  => 'tool',
	);
	return odlp_icon( $map[ $slug ] ?? 'calendar' );
}

/**
 * Photo d'illustration associée à un motif.
 *
 * @param string $slug Slug du motif.
 */
function odlp_motif_photo_slot( $slug ) {
	$map = array(
		'controle'  => 'examen',
		'lunettes'  => 'essayage',
		'lentilles' => 'lentilles',
		'ajustage'  => 'reglage',
	);
	return $map[ $slug ] ?? 'examen';
}
