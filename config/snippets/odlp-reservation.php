<?php
/**
 * Plugin Name: ODLP – Préremplissage de la réservation
 * Description: Fournit le code court [odlp_reservation] : lit ?motif= et ?marque= dans l'adresse, présélectionne le motif dans le plugin de réservation (Bookly ou LatePoint) et préremplit le champ « Marque à essayer ».
 * Version: 1.0.0
 * Author: Optique de la Place
 *
 * Installation : copier ce fichier dans wp-content/mu-plugins/ (créer le dossier
 * s'il n'existe pas, via cPanel › Gestionnaire de fichiers). Un « mu-plugin »
 * est toujours actif et ne peut pas être désactivé par erreur depuis l'admin.
 * Procédure complète : config/reservation.md, partie 7.
 *
 * Contrat d'adresse (à respecter par le thème, bouton « Réserver mon essayage ») :
 *   /rendez-vous/?motif=lunettes&marque=<identifiant-de-la-marque>
 * motif : controle | lunettes | lentilles | ajustage
 * marque : identifiant (slug) d'une fiche du type de contenu « marque ».
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Réglages. Les numéros (ID) des prestations se lisent dans l'admin du plugin
 * (Bookly › Prestations, colonne ID ; LatePoint › Services, colonne ID).
 * Ils peuvent aussi être fournis par le thème via le filtre 'odlp_reservation_reglages'.
 */
function odlp_reservation_reglages() {
	$reglages = array(
		// 'bookly' (choix recommandé) ou 'latepoint' (plan B).
		'plugin'           => 'bookly',
		// motif => ID de la prestation. 0 = pas de présélection.
		'prestations'      => array(
			'controle'  => 0, // [À COMPLÉTER] Contrôle de la vue, 30 min
			'lunettes'  => 0, // [À COMPLÉTER] Choisir mes lunettes, 30 min
			'lentilles' => 0, // [À COMPLÉTER] Lentilles, 45 min
			'ajustage'  => 0, // [À COMPLÉTER] Ajustage ou réparation, 15 min
		),
		// Type de contenu des marques (créé par le thème).
		'type_marque'      => 'marque',
		// Début du libellé du champ personnalisé qui reçoit la marque.
		'libelle_marque'   => 'Marque à essayer',
	);
	return apply_filters( 'odlp_reservation_reglages', $reglages );
}

/**
 * Motif demandé dans l'adresse, ou chaîne vide.
 * Sans motif mais avec une marque, on suppose « Choisir mes lunettes ».
 */
function odlp_reservation_motif() {
	$reglages = odlp_reservation_reglages();
	$motif    = isset( $_GET['motif'] ) ? sanitize_key( wp_unslash( $_GET['motif'] ) ) : '';
	if ( '' === $motif && isset( $_GET['marque'] ) ) {
		$motif = 'lunettes';
	}
	return array_key_exists( $motif, $reglages['prestations'] ) ? $motif : '';
}

/**
 * Nom lisible de la marque demandée, ou chaîne vide.
 * Seules les marques publiées sont acceptées : rien de ce qui est tapé dans
 * l'adresse n'est recopié tel quel dans le formulaire.
 */
function odlp_reservation_marque() {
	if ( empty( $_GET['marque'] ) ) {
		return '';
	}
	$reglages = odlp_reservation_reglages();
	$slug     = sanitize_title( wp_unslash( $_GET['marque'] ) );
	if ( '' === $slug || ! post_type_exists( $reglages['type_marque'] ) ) {
		return '';
	}
	$marque = get_page_by_path( $slug, OBJECT, $reglages['type_marque'] );
	if ( ! $marque || 'publish' !== $marque->post_status ) {
		return '';
	}
	return trim( wp_strip_all_tags( get_the_title( $marque ) ) );
}

/**
 * Code court [odlp_reservation] : à placer dans la page « Rendez-vous »
 * (ou appelé par le gabarit du thème avec do_shortcode()).
 */
function odlp_reservation_code_court() {
	$reglages = odlp_reservation_reglages();
	$motif    = odlp_reservation_motif();
	$id       = $motif ? absint( $reglages['prestations'][ $motif ] ) : 0;
	$marque   = odlp_reservation_marque();

	if ( 'latepoint' === $reglages['plugin'] ) {
		// Attribut selected_service de LatePoint : [NON VÉRIFIÉ] sur la doc officielle.
		$code = $id ? sprintf( '[latepoint_book_form selected_service="%d"]', $id ) : '[latepoint_book_form]';
	} else {
		// Bookly : service_id présélectionne la prestation ; hide masque les listes inutiles
		// (un seul magasin, un seul opticien). Attributs [NON VÉRIFIÉS] sur la doc officielle :
		// comparer avec le générateur de code court de Bookly (bouton « Ajouter un formulaire Bookly »).
		$code = $id
			? sprintf( '[bookly-form service_id="%d" hide="categories,staff_members"]', $id )
			: '[bookly-form hide="categories,staff_members"]';
	}

	$html = do_shortcode( $code );

	if ( $marque ) {
		$html .= sprintf(
			'<p class="odlp-reservation-marque">%s</p>',
			esc_html( sprintf( 'Essayage demandé : %s.', $marque ) )
		);
		$html .= odlp_reservation_script_marque( $marque, $reglages['libelle_marque'] );
	}

	return '<div class="odlp-reservation">' . $html . '</div>';
}
add_shortcode( 'odlp_reservation', 'odlp_reservation_code_court' );

/**
 * Petit script natif : quand l'étape « Vos coordonnées » s'affiche (chargée
 * dynamiquement par le plugin), remplit le champ dont le libellé commence par
 * « Marque à essayer », s'il est vide. Ne touche à aucun autre champ.
 */
function odlp_reservation_script_marque( $marque, $libelle ) {
	$donnees = wp_json_encode(
		array(
			'marque'  => $marque,
			'libelle' => $libelle,
		),
		JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	);

	$js = <<<'JS'
(function (d) {
  var cfg = %s;
  var racine = d.currentScript ? d.currentScript.closest('.odlp-reservation') : d;
  function remplir() {
    var libelles = racine.querySelectorAll('label');
    for (var i = 0; i < libelles.length; i++) {
      if (libelles[i].textContent.trim().indexOf(cfg.libelle) !== 0) continue;
      var champ = libelles[i].control ||
        (libelles[i].parentNode && libelles[i].parentNode.querySelector('input[type="text"], textarea'));
      if (champ && !champ.value) {
        champ.value = cfg.marque;
        champ.dispatchEvent(new Event('input', { bubbles: true }));
        champ.dispatchEvent(new Event('change', { bubbles: true }));
      }
      return;
    }
  }
  new MutationObserver(remplir).observe(racine, { childList: true, subtree: true });
  remplir();
})(document);
JS;

	return '<script>' . sprintf( $js, $donnees ) . '</script>';
}
