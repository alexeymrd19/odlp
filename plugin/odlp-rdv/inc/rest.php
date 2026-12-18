<?php
/**
 * API REST : configuration, créneaux, réservation, annulation.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		$ns = 'odlp-rdv/v1';
		register_rest_route( $ns, '/config', array( 'methods' => 'GET', 'callback' => 'odlp_rdv_api_config', 'permission_callback' => '__return_true' ) );
		register_rest_route( $ns, '/slots', array( 'methods' => 'GET', 'callback' => 'odlp_rdv_api_slots', 'permission_callback' => '__return_true' ) );
		register_rest_route( $ns, '/book', array( 'methods' => 'POST', 'callback' => 'odlp_rdv_api_book', 'permission_callback' => '__return_true' ) );
		register_rest_route( $ns, '/rdv', array( 'methods' => 'GET', 'callback' => 'odlp_rdv_api_rdv', 'permission_callback' => '__return_true' ) );
		register_rest_route( $ns, '/cancel', array( 'methods' => 'POST', 'callback' => 'odlp_rdv_api_cancel', 'permission_callback' => '__return_true' ) );
	}
);

/**
 * Services et opticiens réservables, sans donnée privée.
 */
function odlp_rdv_api_config() {
	$s        = odlp_rdv_settings();
	$services = array();
	foreach ( $s['services'] as $sv ) {
		if ( empty( $sv['actif'] ) || ! odlp_rdv_eligible( $sv['id'] ) ) {
			continue;
		}
		$services[] = array(
			'id'    => (int) $sv['id'],
			'slug'  => $sv['slug'],
			'alias' => $sv['alias'],
			'nom'   => $sv['nom'],
			'duree' => (int) $sv['duree'],
			'note'  => $sv['note'],
		);
	}
	$opticiens = array();
	foreach ( $s['opticiens'] as $o ) {
		if ( ! empty( $o['en_ligne'] ) ) {
			$opticiens[] = array( 'id' => (int) $o['id'], 'nom' => $o['nom'], 'services' => array_map( 'intval', $o['services'] ) );
		}
	}
	return array(
		'services'  => $services,
		'opticiens' => $opticiens,
		'jours'     => odlp_rdv_open_days(),
		'telephone' => $s['telephone'],
		'now'       => wp_date( 'Y-m-d' ),
	);
}

/**
 * @param WP_REST_Request $req Requête (service, opticien, from, days).
 */
function odlp_rdv_api_slots( $req ) {
	$from = (string) $req->get_param( 'from' );
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $from ) ) {
		$from = wp_date( 'Y-m-d' );
	}
	$days = min( 14, max( 1, (int) $req->get_param( 'days' ) ?: 7 ) );
	return array( 'days' => odlp_rdv_slots( (int) $req->get_param( 'service' ), (int) $req->get_param( 'opticien' ), $from, $days ) );
}

/**
 * @param WP_REST_Request $req Requête de réservation.
 */
function odlp_rdv_api_book( $req ) {
	$p = $req->get_json_params();
	$p = is_array( $p ) ? $p : $req->get_params();

	// Anti-spam : champ piège, délai minimal, limite par adresse IP.
	if ( ! empty( $p['site'] ) || ( time() - (int) ( $p['ts'] ?? 0 ) / 1000 ) < 3 ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Merci de réessayer dans un instant.' ), 400 );
	}
	$key = 'odlp_rdv_rl_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 6 ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Trop de demandes. Appelez-nous, nous trouvons un créneau ensemble.' ), 429 );
	}

	$prenom = trim( sanitize_text_field( (string) ( $p['prenom'] ?? '' ) ) );
	$tel    = trim( sanitize_text_field( (string) ( $p['telephone'] ?? '' ) ) );
	$email  = sanitize_email( (string) ( $p['email'] ?? '' ) );
	$marque = mb_substr( trim( sanitize_text_field( (string) ( $p['marque'] ?? '' ) ) ), 0, 80 );
	$date   = (string) ( $p['date'] ?? '' );
	$time   = (string) ( $p['time'] ?? '' );
	$svc    = odlp_rdv_service( (int) ( $p['service'] ?? 0 ) );
	$pref   = (int) ( $p['opticien'] ?? 0 );

	$err = array();
	if ( mb_strlen( $prenom ) < 2 || mb_strlen( $prenom ) > 60 ) {
		$err['prenom'] = 'Indiquez votre prénom.';
	}
	if ( ! preg_match( '/^[0-9 +().\-]{8,20}$/', $tel ) ) {
		$err['telephone'] = 'Indiquez un numéro de téléphone valide.';
	}
	if ( ! is_email( $email ) ) {
		$err['email'] = 'Indiquez une adresse e-mail valide.';
	}
	if ( empty( $p['consent'] ) ) {
		$err['consent'] = 'Merci de cocher la case pour continuer.';
	}
	if ( ! $svc || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) || ! preg_match( '/^\d{2}:\d{2}$/', $time ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Créneau invalide.' ), 400 );
	}
	if ( $err ) {
		return new WP_REST_Response( array( 'ok' => false, 'errors' => $err, 'message' => 'Merci de vérifier les champs signalés.' ), 422 );
	}

	global $wpdb;
	$locked = false;
	if ( str_contains( strtolower( get_class( $wpdb ) ), 'sqlite' ) === false && method_exists( $wpdb, 'get_var' ) && ! defined( 'SQLITE_DB_DROPIN_VERSION' ) ) {
		$locked = (int) $wpdb->get_var( "SELECT GET_LOCK('odlp_rdv_book', 5)" ) === 1; // phpcs:ignore WordPress.DB
	}

	$tz    = wp_timezone();
	$start = ( new DateTimeImmutable( "$date $time:00", $tz ) )->getTimestamp();
	$busy  = odlp_rdv_busy( $start - DAY_IN_SECONDS, $start + 2 * DAY_IN_SECONDS );
	$free  = odlp_rdv_day_slots( $svc, $pref, $date, $busy )[ $time ] ?? array();

	if ( ! $free ) {
		if ( $locked ) {
			$wpdb->query( "SELECT RELEASE_LOCK('odlp_rdv_book')" ); // phpcs:ignore WordPress.DB
		}
		return new WP_REST_Response( array( 'ok' => false, 'conflict' => true, 'message' => 'Ce créneau vient d’être pris. Choisissez-en un autre.' ), 409 );
	}
	$opt   = odlp_rdv_pick_opticien( $free, $busy, $date );
	$end   = $start + (int) $svc['duree'] * MINUTE_IN_SECONDS;
	$token = wp_generate_password( 24, false );
	$id    = wp_insert_post(
		array(
			'post_type'   => 'odlp_rdv',
			'post_status' => 'publish',
			'post_title'  => $prenom . ' · ' . $svc['nom'] . ' · ' . odlp_rdv_when( $start ),
			'meta_input'  => array(
				'_odlp_start'    => $start,
				'_odlp_end'      => $end,
				'_odlp_opticien' => $opt,
				'_odlp_service'  => (int) $svc['id'],
				'_odlp_prenom'   => $prenom,
				'_odlp_tel'      => $tel,
				'_odlp_email'    => $email,
				'_odlp_marque'   => $marque,
				'_odlp_statut'   => 'confirme',
				'_odlp_token'    => $token,
				'_odlp_rappel'   => 0,
			),
		),
		true
	);
	if ( $locked ) {
		$wpdb->query( "SELECT RELEASE_LOCK('odlp_rdv_book')" ); // phpcs:ignore WordPress.DB
	}
	if ( is_wp_error( $id ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Impossible d’enregistrer le rendez-vous. Appelez-nous.' ), 500 );
	}
	set_transient( $key, $cnt + 1, HOUR_IN_SECONDS );
	odlp_rdv_send_confirmation( $id );
	odlp_rdv_send_notification( $id, 'nouveau' );

	return array(
		'ok'       => true,
		'quand'    => odlp_rdv_when( $start ),
		'service'  => $svc['nom'],
		'opticien' => odlp_rdv_opticien( $opt )['nom'] ?? '',
		'email'    => $email,
	);
}

/**
 * Détail d'un rendez-vous pour la page d'annulation (par jeton).
 *
 * @param WP_REST_Request $req Requête (token).
 */
function odlp_rdv_api_rdv( $req ) {
	$id = odlp_rdv_find_by_token( (string) $req->get_param( 'token' ) );
	if ( ! $id ) {
		return new WP_REST_Response( array( 'ok' => false ), 404 );
	}
	$start = (int) get_post_meta( $id, '_odlp_start', true );
	return array(
		'ok'        => true,
		'quand'     => odlp_rdv_when( $start ),
		'service'   => odlp_rdv_service( (int) get_post_meta( $id, '_odlp_service', true ) )['nom'] ?? '',
		'opticien'  => odlp_rdv_opticien( (int) get_post_meta( $id, '_odlp_opticien', true ) )['nom'] ?? '',
		'statut'    => get_post_meta( $id, '_odlp_statut', true ),
		'annulable' => $start - time() >= (int) odlp_rdv_settings()['annulation_h'] * HOUR_IN_SECONDS,
	);
}

/**
 * @param WP_REST_Request $req Requête (token).
 */
function odlp_rdv_api_cancel( $req ) {
	$id = odlp_rdv_find_by_token( (string) $req->get_param( 'token' ) );
	if ( ! $id || 'confirme' !== get_post_meta( $id, '_odlp_statut', true ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Rendez-vous introuvable ou déjà annulé.' ), 404 );
	}
	$start = (int) get_post_meta( $id, '_odlp_start', true );
	if ( $start - time() < (int) odlp_rdv_settings()['annulation_h'] * HOUR_IN_SECONDS ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Il est trop tard pour annuler en ligne. Appelez-nous au ' . odlp_rdv_settings()['telephone'] . '.' ), 403 );
	}
	update_post_meta( $id, '_odlp_statut', 'annule' );
	odlp_rdv_send_notification( $id, 'annule' );
	return array( 'ok' => true );
}

/**
 * @param string $token Jeton.
 * @return int Identifiant du rendez-vous, ou 0.
 */
function odlp_rdv_find_by_token( $token ) {
	if ( ! preg_match( '/^[A-Za-z0-9]{24}$/', $token ) ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'odlp_rdv',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_odlp_token', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $token, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? (int) $ids[0] : 0;
}
