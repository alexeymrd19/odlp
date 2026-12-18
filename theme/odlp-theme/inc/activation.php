<?php
/**
 * Mise en place automatique à la première activation du thème.
 *
 * Pages, page d'accueil, permaliens, fuseau Europe/Paris, commentaires
 * désactivés, contenu d'exemple supprimé, « ne pas indexer » coché, menu,
 * familles et marques importées.
 *
 * Les réglages du site (indexation, permaliens, fuseau…) ne sont appliqués
 * qu'une seule fois : réactiver le thème après la mise en ligne ne remet pas
 * le site en « ne pas indexer ». Les pages et marques manquantes, elles, sont
 * recréées à chaque activation sans toucher à l'existant.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages créées par le thème : slug => [titre, contenu].
 *
 * @return array<string,array{0:string,1:string}>
 */
function odlp_pages_definition() {
	$todo = '<p><strong>[À COMPLÉTER]</strong></p>';
	return array(
		'accueil'          => array( 'Accueil', '' ),
		'rendez-vous'      => array( 'Rendez-vous', '<p>Réservez votre visite en ligne : contrôle de la vue, choix de lunettes, lentilles ou simple ajustage.</p>' ),
		'lunettes'         => array( 'Marques', '<p>Créateurs, incontournables et montures pour enfants : chaque marque se découvre en magasin, sur rendez-vous si vous le souhaitez.</p>' ),
		'lentilles'        => array( 'Lentilles', '<p>Première adaptation, renouvellement ou lentilles spécifiques : nous prenons le temps de trouver celles qui vous conviennent.</p>' . $todo . '<p>Texte de Jules sur l’adaptation en lentilles (déroulé du rendez-vous, suivi, marques de lentilles proposées).</p>' ),
		'magasin'          => array( 'Magasin', '<p>Un magasin indépendant sur la place de Quint-Fonsegrives.</p>' . $todo . '<p>Quelques lignes sur le magasin, son histoire et l’atelier.</p><h2>L’équipe</h2><p>[À COMPLÉTER : présentation de l’équipe, avec l’accord des personnes citées.]</p>' ),
		'mentions-legales' => array(
			'Mentions légales',
			'<h2>Éditeur du site</h2><p>Optique de la Place, [À COMPLÉTER : forme juridique, capital], [À COMPLÉTER : adresse]. SIRET : [À COMPLÉTER]. RCS : [À COMPLÉTER]. TVA intracommunautaire : [À COMPLÉTER].</p><p>Directeur de la publication : [À COMPLÉTER].</p><h2>Opticien</h2><p>Numéro RPPS : [À COMPLÉTER]. Diplôme : [À COMPLÉTER].</p><h2>Hébergement</h2><p>o2switch, [À COMPLÉTER : adresse et téléphone de l’hébergeur].</p><h2>Médiation de la consommation</h2><p>[À COMPLÉTER : médiateur auquel le magasin adhère et ses coordonnées].</p><p><em>Texte définitif fourni par le dossier legal/ du dépôt.</em></p>',
		),
		'confidentialite'  => array(
			'Politique de confidentialité',
			'<p>Nous collectons seulement les informations nécessaires à la prise de rendez-vous : prénom, téléphone et e-mail. Aucune information médicale n’est demandée sur ce site.</p><p>Le site n’utilise pas d’outil de mesure d’audience ni de cookie publicitaire. Les polices de caractères sont hébergées sur le site.</p><p>Responsable du traitement, durée de conservation, droits et contact : [À COMPLÉTER].</p><p><em>Texte définitif fourni par le dossier legal/ du dépôt.</em></p>',
		),
	);
}

/**
 * Crée les pages manquantes et renvoie leurs ID.
 *
 * @return array<string,int>
 */
function odlp_ensure_pages() {
	$ids = array();
	foreach ( odlp_pages_definition() as $slug => $def ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page && 'trash' !== $page->post_status ) {
			$ids[ $slug ] = (int) $page->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $def[0],
				'post_name'      => $slug,
				'post_content'   => $def[1],
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = (int) $id;
		}
	}
	return $ids;
}

/**
 * Supprime le contenu d'exemple de WordPress s'il n'a pas été modifié.
 */
function odlp_delete_sample_content() {
	$candidates = array(
		array( 'post', array( 'hello-world', 'bonjour-tout-le-monde' ) ),
		array( 'page', array( 'sample-page', 'page-d-exemple' ) ),
		array( 'page', array( 'privacy-policy', 'politique-de-confidentialite' ), 'draft' ),
	);
	foreach ( $candidates as $c ) {
		foreach ( $c[1] as $slug ) {
			$posts = get_posts(
				array(
					'post_type'      => $c[0],
					'name'           => $slug,
					'post_status'    => $c[2] ?? 'any',
					'posts_per_page' => 5,
				)
			);
			foreach ( $posts as $p ) {
				// On ne supprime que le contenu jamais retouché depuis l'installation.
				if ( $p->post_modified_gmt === $p->post_date_gmt || 'draft' === $p->post_status ) {
					wp_delete_post( $p->ID, true );
				}
			}
		}
	}
}

/**
 * Crée le menu principal s'il n'existe pas.
 *
 * @param array<string,int> $ids ID des pages.
 */
function odlp_ensure_menu( $ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( $locations['primary'] ) ) {
		return;
	}
	$menu = wp_get_nav_menu_object( 'Menu principal' );
	if ( $menu ) {
		$menu_id = $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( 'Menu principal' );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
		foreach ( array( 'lunettes', 'lentilles', 'magasin', 'rendez-vous' ) as $slug ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Point d'entrée : activation du thème.
 */
function odlp_on_activation() {
	$first_time = ! get_option( 'odlp_setup_done' );

	$ids = odlp_ensure_pages();

	if ( $first_time ) {
		// Page d'accueil statique.
		if ( ! empty( $ids['accueil'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['accueil'] );
		}
		if ( ! empty( $ids['confidentialite'] ) ) {
			update_option( 'wp_page_for_privacy_policy', $ids['confidentialite'] );
		}

		// Adresses lisibles, fuseau et formats français.
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		update_option( 'timezone_string', 'Europe/Paris' );
		update_option( 'gmt_offset', '' );
		update_option( 'date_format', 'j F Y' );
		update_option( 'time_format', 'G\hi' );
		update_option( 'start_of_week', 1 );

		// Commentaires et rétroliens fermés.
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		update_option( 'default_pingback_flag', 0 );
		update_option( 'comment_registration', 1 );

		// Site de test masqué aux moteurs de recherche.
		update_option( 'blog_public', '0' );

		odlp_delete_sample_content();

		// Ferme les commentaires éventuellement ouverts sur l'existant.
		global $wpdb;
		$wpdb->query( "UPDATE {$wpdb->posts} SET comment_status = 'closed', ping_status = 'closed'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	odlp_ensure_menu( $ids );
	odlp_import_marques();

	update_option( 'odlp_setup_done', ODLP_VERSION, false );
	update_option( 'odlp_schema', 2, false );
	update_option( 'odlp_show_welcome', 1, false );

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'odlp_on_activation' );

/**
 * Mise à jour d'un site déjà installé avec la version 1.0 : la liste des marques
 * passe de /marques/ à /lunettes/ (adresse du site actuel) et les marques sont importées.
 */
function odlp_maybe_upgrade() {
	if ( ! get_option( 'odlp_setup_done' ) || (int) get_option( 'odlp_schema', 1 ) >= 2 ) {
		return;
	}
	$old = get_page_by_path( 'marques', OBJECT, 'page' );
	if ( $old && ! get_page_by_path( 'lunettes', OBJECT, 'page' ) ) {
		wp_update_post(
			array(
				'ID'        => $old->ID,
				'post_name' => 'lunettes',
			)
		);
	}
	odlp_ensure_pages();
	odlp_import_marques();
	update_option( 'odlp_schema', 2, false );
	flush_rewrite_rules();
}
add_action( 'init', 'odlp_maybe_upgrade', 99 );
