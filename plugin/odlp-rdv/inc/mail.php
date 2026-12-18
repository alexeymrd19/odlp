<?php
/**
 * E-mails : confirmation, notification au magasin, rappel, nettoyage.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adresse de la page de réservation (pour les liens d'annulation).
 */
function odlp_rdv_page_url() {
	$page = get_page_by_path( 'rendez-vous' );
	return apply_filters( 'odlp_rdv_page_url', $page ? get_permalink( $page ) : home_url( '/rendez-vous/' ) );
}

/**
 * @param int $id Rendez-vous.
 * @return array<string,string>
 */
function odlp_rdv_info( $id ) {
	$start = (int) get_post_meta( $id, '_odlp_start', true );
	return array(
		'quand'    => odlp_rdv_when( $start ),
		'service'  => odlp_rdv_service( (int) get_post_meta( $id, '_odlp_service', true ) )['nom'] ?? '',
		'opticien' => odlp_rdv_opticien( (int) get_post_meta( $id, '_odlp_opticien', true ) )['nom'] ?? '',
		'prenom'   => (string) get_post_meta( $id, '_odlp_prenom', true ),
		'tel'      => (string) get_post_meta( $id, '_odlp_tel', true ),
		'email'    => (string) get_post_meta( $id, '_odlp_email', true ),
		'marque'   => (string) get_post_meta( $id, '_odlp_marque', true ),
		'lien'     => add_query_arg( 'annuler', (string) get_post_meta( $id, '_odlp_token', true ), odlp_rdv_page_url() ),
	);
}

/**
 * Pied commun : adresse du magasin.
 */
function odlp_rdv_footer_text() {
	return "\n\nOptique de la Place\n27 route de Castres, 31130 Quint-Fonsegrives\n" . odlp_rdv_settings()['telephone'];
}

/**
 * Confirmation au client.
 *
 * @param int $id Rendez-vous.
 */
function odlp_rdv_send_confirmation( $id ) {
	$i = odlp_rdv_info( $id );
	$m = "Bonjour {$i['prenom']},\n\nVotre rendez-vous est confirmé :\n\n  {$i['quand']}\n  {$i['service']}\n  avec {$i['opticien']}\n"
		. ( $i['marque'] ? "  Marque à essayer : {$i['marque']}\n" : '' )
		. "\nBesoin de modifier ou d’annuler ? Utilisez ce lien (jusqu’à " . odlp_rdv_settings()['annulation_h'] . " h avant) :\n{$i['lien']}\n\nÀ bientôt !"
		. odlp_rdv_footer_text();
	wp_mail( $i['email'], 'Votre rendez-vous du ' . $i['quand'], $m );
}

/**
 * Rappel la veille.
 *
 * @param int $id Rendez-vous.
 */
function odlp_rdv_send_reminder( $id ) {
	$i = odlp_rdv_info( $id );
	$m = "Bonjour {$i['prenom']},\n\nUn petit rappel : nous vous attendons {$i['quand']} pour « {$i['service']} », avec {$i['opticien']}.\n\nUn empêchement ? Annulez en un clic :\n{$i['lien']}" . odlp_rdv_footer_text();
	wp_mail( $i['email'], 'Rappel : votre rendez-vous demain', $m );
}

/**
 * Prévient le magasin (nouveau rendez-vous ou annulation).
 *
 * @param int    $id   Rendez-vous.
 * @param string $type « nouveau » ou « annule ».
 */
function odlp_rdv_send_notification( $id, $type ) {
	$to = odlp_rdv_settings()['email_notif'];
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );
	$i  = odlp_rdv_info( $id );
	$t  = 'nouveau' === $type ? 'Nouveau rendez-vous' : 'Rendez-vous annulé';
	$m  = "$t\n\n  {$i['quand']}\n  {$i['service']}\n  Opticien : {$i['opticien']}\n  Client : {$i['prenom']}, {$i['tel']}, {$i['email']}\n"
		. ( $i['marque'] ? "  Marque à essayer : {$i['marque']}\n" : '' )
		. "\nDétail : " . admin_url( 'post.php?post=' . (int) $id . '&action=edit' );
	wp_mail( $to, "$t : {$i['prenom']}, {$i['quand']}", $m );
}

/**
 * Envoie les rappels des rendez-vous qui ont lieu dans les 24 à 25 heures.
 */
function odlp_rdv_send_reminders() {
	$ids = get_posts(
		array(
			'post_type'      => 'odlp_rdv',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'meta_query'     => array(
				'relation' => 'AND',
				array( 'key' => '_odlp_statut', 'value' => 'confirme' ),
				array( 'key' => '_odlp_rappel', 'value' => 0, 'type' => 'NUMERIC' ),
				array( 'key' => '_odlp_start', 'value' => array( time() + 6 * HOUR_IN_SECONDS, time() + 25 * HOUR_IN_SECONDS ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' ),
			),
		)
	);
	foreach ( $ids as $id ) {
		update_post_meta( $id, '_odlp_rappel', 1 );
		odlp_rdv_send_reminder( $id );
	}
}

/**
 * Supprime les rendez-vous trop anciens (minimisation des données).
 */
function odlp_rdv_purge_old() {
	$mois = (int) odlp_rdv_settings()['conservation_mois'];
	if ( $mois < 1 ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'odlp_rdv',
			'post_status'    => 'any',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => '_odlp_start', 'value' => time() - $mois * MONTH_IN_SECONDS, 'compare' => '<', 'type' => 'NUMERIC' ) ),
		)
	);
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
}
