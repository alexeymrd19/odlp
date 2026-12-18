<?php
/**
 * Réglages : services, opticiens, horaires, délais.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valeurs de départ : reprises de la page de rendez-vous du site actuel (18/12/2026).
 * Les horaires individuels sont ceux du magasin : à ajuster par opticien dans les réglages.
 *
 * @return array<string,mixed>
 */
function odlp_rdv_defaults() {
	$h = '09:00-12:30, 14:30-19:00';
	$week = array( 0 => '', 1 => '', 2 => $h, 3 => $h, 4 => $h, 5 => $h, 6 => $h );
	return array(
		'services'    => array(
			array( 'id' => 13, 'slug' => 'examen-de-vue', 'alias' => 'controle', 'nom' => 'Examen de la vue', 'duree' => 30, 'note' => 'À partir de 16 ans.', 'actif' => 1 ),
			array( 'id' => 3, 'slug' => 'examen-monture', 'alias' => '', 'nom' => 'Examen de la vue + achat de monture', 'duree' => 120, 'note' => 'À partir de 16 ans.', 'actif' => 1 ),
			array( 'id' => 5, 'slug' => 'lentilles', 'alias' => 'lentilles', 'nom' => 'Achat ou renouvellement de lentilles', 'duree' => 30, 'note' => '', 'actif' => 1 ),
			array( 'id' => 2, 'slug' => 'monture-verres', 'alias' => 'lunettes', 'nom' => 'Achat de monture et/ou verres', 'duree' => 90, 'note' => '', 'actif' => 1 ),
			array( 'id' => 8, 'slug' => 'montage-verres', 'alias' => '', 'nom' => 'Montage de verres', 'duree' => 120, 'note' => '', 'actif' => 1 ),
			array( 'id' => 9, 'slug' => 'livraison-sav', 'alias' => '', 'nom' => 'Livraison / SAV de lunettes', 'duree' => 30, 'note' => '', 'actif' => 1 ),
			array( 'id' => 10, 'slug' => 'entretien-reglages', 'alias' => 'ajustage', 'nom' => 'Entretien et réglages', 'duree' => 30, 'note' => '', 'actif' => 1 ),
			array( 'id' => 11, 'slug' => 'devis', 'alias' => '', 'nom' => 'Demande de devis', 'duree' => 90, 'note' => '', 'actif' => 1 ),
		),
		'opticiens'   => array(
			array( 'id' => 1, 'nom' => 'Emmanuel Duranton', 'en_ligne' => 0, 'services' => array( 2, 5, 8, 9, 10, 11 ), 'horaires' => $week, 'conges' => '', 'ics' => '' ),
			array( 'id' => 2, 'nom' => 'Claire Duranton', 'en_ligne' => 1, 'services' => array( 2, 5, 9, 10, 11 ), 'horaires' => $week, 'conges' => '', 'ics' => '' ),
			array( 'id' => 6, 'nom' => 'Jules', 'en_ligne' => 1, 'services' => array( 2, 3, 5, 8, 9, 10, 11, 13 ), 'horaires' => $week, 'conges' => '', 'ics' => '' ),
			array( 'id' => 9, 'nom' => 'Théo', 'en_ligne' => 1, 'services' => array( 2, 8, 9, 10, 11 ), 'horaires' => $week, 'conges' => '', 'ics' => '' ),
		),
		'fermetures'  => '',
		'delai_min_h' => 2,
		'jours_max'   => 60,
		'pas'         => 30,
		'annulation_h' => 2,
		'conservation_mois' => 12,
		'email_notif' => '',
		'telephone'   => '05 61 36 53 74',
	);
}

/**
 * Réglages enregistrés (créés au premier appel).
 *
 * @return array<string,mixed>
 */
function odlp_rdv_settings() {
	$s = get_option( 'odlp_rdv' );
	if ( ! is_array( $s ) || empty( $s['services'] ) ) {
		$s = odlp_rdv_defaults();
		foreach ( $s['opticiens'] as $k => $o ) {
			$s['opticiens'][ $k ]['ics'] = wp_generate_password( 24, false );
		}
		update_option( 'odlp_rdv', $s, false );
	}
	return $s;
}

/**
 * @param int $id Identifiant du service.
 * @return array<string,mixed>|null
 */
function odlp_rdv_service( $id ) {
	foreach ( odlp_rdv_settings()['services'] as $s ) {
		if ( (int) $s['id'] === (int) $id ) {
			return $s;
		}
	}
	return null;
}

/**
 * @param int $id Identifiant de l'opticien.
 * @return array<string,mixed>|null
 */
function odlp_rdv_opticien( $id ) {
	foreach ( odlp_rdv_settings()['opticiens'] as $o ) {
		if ( (int) $o['id'] === (int) $id ) {
			return $o;
		}
	}
	return null;
}

/**
 * « 09:00-12:30, 14:30-19:00 » devient [[540,750],[870,1140]] (minutes depuis minuit).
 *
 * @param string $text Texte saisi.
 * @return array<int,array{0:int,1:int}>
 */
function odlp_rdv_parse_hours( $text ) {
	$out = array();
	foreach ( explode( ',', (string) $text ) as $part ) {
		if ( preg_match( '/^\s*(\d{1,2})[h:](\d{2})\s*[-–]\s*(\d{1,2})[h:](\d{2})\s*$/u', $part, $m ) ) {
			$a = (int) $m[1] * 60 + (int) $m[2];
			$b = (int) $m[3] * 60 + (int) $m[4];
			if ( $b > $a ) {
				$out[] = array( $a, $b );
			}
		}
	}
	return $out;
}

/**
 * Lignes « 2026-12-25 » ou « 2026-12-24 > 2026-12-26 » en plages de dates.
 *
 * @param string $text Texte saisi.
 * @return array<int,array{0:string,1:string}>
 */
function odlp_rdv_parse_ranges( $text ) {
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) $text ) as $line ) {
		if ( preg_match( '/(\d{4}-\d{2}-\d{2})(?:\s*(?:>|-->|au|à)\s*(\d{4}-\d{2}-\d{2}))?/u', $line, $m ) ) {
			$out[] = array( $m[1], $m[2] ?? $m[1] );
		}
	}
	return $out;
}

/**
 * @param array<int,array{0:string,1:string}> $ranges Plages.
 * @param string                              $ymd    Date AAAA-MM-JJ.
 */
function odlp_rdv_in_ranges( $ranges, $ymd ) {
	foreach ( $ranges as $r ) {
		if ( $ymd >= $r[0] && $ymd <= $r[1] ) {
			return true;
		}
	}
	return false;
}

/**
 * Jours de la semaine (0 = dimanche) où au moins un opticien réservable travaille.
 *
 * @return int[]
 */
function odlp_rdv_open_days() {
	$days = array();
	foreach ( odlp_rdv_settings()['opticiens'] as $o ) {
		if ( empty( $o['en_ligne'] ) ) {
			continue;
		}
		foreach ( $o['horaires'] as $dow => $txt ) {
			if ( odlp_rdv_parse_hours( $txt ) ) {
				$days[ (int) $dow ] = true;
			}
		}
	}
	$days = array_keys( $days );
	sort( $days );
	// Lundi d'abord : 1..6 puis 0.
	usort( $days, fn( $a, $b ) => ( ( $a + 6 ) % 7 ) <=> ( ( $b + 6 ) % 7 ) );
	return $days;
}
