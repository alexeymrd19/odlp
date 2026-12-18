<?php
/**
 * Calcul des créneaux libres.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rendez-vous confirmés entre deux instants, par opticien.
 *
 * @param int $ts_from Début (timestamp).
 * @param int $ts_to   Fin (timestamp).
 * @return array<int,array<int,array{0:int,1:int}>> opticien => [[début, fin], …]
 */
function odlp_rdv_busy( $ts_from, $ts_to ) {
	$busy  = array();
	$posts = get_posts(
		array(
			'post_type'      => 'odlp_rdv',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				'relation' => 'AND',
				array( 'key' => '_odlp_statut', 'value' => 'confirme' ),
				array( 'key' => '_odlp_start', 'value' => $ts_to, 'compare' => '<', 'type' => 'NUMERIC' ),
				array( 'key' => '_odlp_end', 'value' => $ts_from, 'compare' => '>', 'type' => 'NUMERIC' ),
			),
		)
	);
	foreach ( $posts as $id ) {
		$o = (int) get_post_meta( $id, '_odlp_opticien', true );
		$busy[ $o ][] = array( (int) get_post_meta( $id, '_odlp_start', true ), (int) get_post_meta( $id, '_odlp_end', true ) );
	}
	return $busy;
}

/**
 * Opticiens réservables pour un service (et, si > 0, un opticien précis).
 *
 * @param int $service_id Service.
 * @param int $opticien   Opticien voulu (0 = peu importe).
 * @return array<int,array<string,mixed>>
 */
function odlp_rdv_eligible( $service_id, $opticien = 0 ) {
	$out = array();
	foreach ( odlp_rdv_settings()['opticiens'] as $o ) {
		if ( empty( $o['en_ligne'] ) || ! in_array( (int) $service_id, array_map( 'intval', $o['services'] ), true ) ) {
			continue;
		}
		if ( $opticien > 0 && (int) $o['id'] !== (int) $opticien ) {
			continue;
		}
		$out[] = $o;
	}
	return $out;
}

/**
 * Créneaux libres d'une journée.
 *
 * @param array<string,mixed> $service  Service.
 * @param int                 $opticien Opticien voulu (0 = peu importe).
 * @param string              $ymd      Date AAAA-MM-JJ.
 * @param array               $busy     Rendez-vous existants (odlp_rdv_busy).
 * @return array<string,int[]> « HH:MM » => identifiants d'opticiens libres.
 */
function odlp_rdv_day_slots( $service, $opticien, $ymd, $busy ) {
	$s    = odlp_rdv_settings();
	$tz   = wp_timezone();
	$day  = new DateTimeImmutable( $ymd . ' 00:00:00', $tz );
	$dow  = (int) $day->format( 'w' );
	$min  = time() + (int) $s['delai_min_h'] * HOUR_IN_SECONDS;
	$max  = time() + (int) $s['jours_max'] * DAY_IN_SECONDS;
	$dur  = max( 5, (int) $service['duree'] );
	$step = max( 5, (int) $s['pas'] );
	$map  = array();

	if ( odlp_rdv_in_ranges( odlp_rdv_parse_ranges( $s['fermetures'] ), $ymd ) ) {
		return $map;
	}
	foreach ( odlp_rdv_eligible( $service['id'], $opticien ) as $o ) {
		if ( odlp_rdv_in_ranges( odlp_rdv_parse_ranges( $o['conges'] ), $ymd ) ) {
			continue;
		}
		foreach ( odlp_rdv_parse_hours( $o['horaires'][ $dow ] ?? '' ) as $iv ) {
			for ( $m = $iv[0]; $m + $dur <= $iv[1]; $m += $step ) {
				$start = $day->setTime( intdiv( $m, 60 ), $m % 60 )->getTimestamp();
				$end   = $start + $dur * MINUTE_IN_SECONDS;
				if ( $start < $min || $start > $max ) {
					continue;
				}
				foreach ( $busy[ (int) $o['id'] ] ?? array() as $b ) {
					if ( $b[0] < $end && $b[1] > $start ) {
						continue 2;
					}
				}
				$map[ sprintf( '%02d:%02d', intdiv( $m, 60 ), $m % 60 ) ][] = (int) $o['id'];
			}
		}
	}
	ksort( $map );
	return $map;
}

/**
 * Créneaux d'une période, pour la grille.
 *
 * @param int    $service_id Service.
 * @param int    $opticien   Opticien voulu (0 = peu importe).
 * @param string $from       Premier jour AAAA-MM-JJ.
 * @param int    $days       Nombre de jours (1 à 14).
 * @return array<int,array{date:string,slots:array<int,array{t:string,o:int[]}>}>
 */
function odlp_rdv_slots( $service_id, $opticien, $from, $days ) {
	$service = odlp_rdv_service( $service_id );
	if ( ! $service || empty( $service['actif'] ) ) {
		return array();
	}
	$tz   = wp_timezone();
	$d0   = new DateTimeImmutable( $from . ' 00:00:00', $tz );
	$busy = odlp_rdv_busy( $d0->getTimestamp() - DAY_IN_SECONDS, $d0->modify( '+' . ( $days + 1 ) . ' days' )->getTimestamp() );
	$out  = array();
	for ( $i = 0; $i < $days; $i++ ) {
		$ymd   = $d0->modify( "+$i days" )->format( 'Y-m-d' );
		$slots = array();
		foreach ( odlp_rdv_day_slots( $service, $opticien, $ymd, $busy ) as $t => $ids ) {
			$slots[] = array( 't' => $t, 'o' => $ids );
		}
		$out[] = array( 'date' => $ymd, 'slots' => $slots );
	}
	return $out;
}

/**
 * Choisit l'opticien libre le moins chargé ce jour-là.
 *
 * @param int[] $ids  Opticiens libres.
 * @param array $busy Rendez-vous existants.
 * @param string $ymd Date.
 */
function odlp_rdv_pick_opticien( $ids, $busy, $ymd ) {
	$tz   = wp_timezone();
	$best = null;
	$load = PHP_INT_MAX;
	foreach ( $ids as $id ) {
		$n = 0;
		foreach ( $busy[ $id ] ?? array() as $b ) {
			if ( ( new DateTimeImmutable( '@' . $b[0] ) )->setTimezone( $tz )->format( 'Y-m-d' ) === $ymd ) {
				++$n;
			}
		}
		if ( $n < $load ) {
			$load = $n;
			$best = $id;
		}
	}
	return (int) $best;
}

/**
 * Date et heure lisibles : « mardi 22 décembre à 9h30 ».
 *
 * @param int $ts Timestamp.
 */
function odlp_rdv_when( $ts ) {
	return wp_date( 'l j F', $ts ) . ' à ' . str_replace( ':', 'h', wp_date( 'G:i', $ts ) );
}
