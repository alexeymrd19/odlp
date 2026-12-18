<?php
/**
 * Administration : page Outils › Optique de la Place et avertissements.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_management_page( 'Optique de la Place', 'Optique de la Place', 'manage_options', 'odlp-tools', 'odlp_tools_page' );
	}
);

/**
 * Liste des informations encore à compléter.
 *
 * @return string[]
 */
function odlp_todo_list() {
	$todo   = array();
	$fields = array(
		'odlp_shop_street'   => 'Adresse du magasin',
		'odlp_shop_postcode' => 'Code postal',
		'odlp_shop_phone'    => 'Téléphone',
		'odlp_shop_email'    => 'E-mail',
	);
	foreach ( $fields as $key => $label ) {
		if ( ! odlp_is_filled( odlp_mod( $key ) ) ) {
			$todo[] = $label . ' (Personnaliser › Optique de la Place › Magasin)';
		}
	}
	if ( ! odlp_booking_shortcode_ready() ) {
		$todo[] = 'Plugin de réservation et son shortcode (Personnaliser › Optique de la Place › Rendez-vous) : en attendant, « Appelez-nous » s’affiche';
	}
	$count = (int) wp_count_posts( 'marque' )->publish;
	if ( $count < 1 ) {
		$todo[] = 'Marques : aucune marque importée. Compléter inc/data/marques.csv dans le thème, puis Outils › Optique de la Place › Importer les marques';
	}
	if ( odlp_missing_fonts() ) {
		$todo[] = 'Polices manquantes dans assets/fonts : ' . implode( ', ', odlp_missing_fonts() );
	}
	return $todo;
}

/**
 * Page Outils › Optique de la Place.
 */
function odlp_tools_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$report = null;
	if ( isset( $_POST['odlp_import'] ) && check_admin_referer( 'odlp_import' ) ) {
		$report = odlp_import_marques();
		flush_rewrite_rules();
	}
	if ( isset( $_POST['odlp_pages'] ) && check_admin_referer( 'odlp_import' ) ) {
		odlp_ensure_pages();
		echo '<div class="notice notice-success"><p>Pages vérifiées : les pages manquantes ont été recréées.</p></div>';
	}
	$data = odlp_read_marques_data();
	?>
	<div class="wrap">
		<h1>Optique de la Place</h1>

		<?php if ( $report ) : ?>
			<div class="notice notice-success">
				<p><strong>Import terminé.</strong> <?php echo esc_html( count( $report['created'] ) ); ?> marque(s) créée(s), <?php echo esc_html( count( $report['skipped'] ) ); ?> déjà présente(s) ou ignorée(s), sur <?php echo esc_html( $report['total'] ); ?> ligne(s) dans le fichier.</p>
				<?php if ( $report['renamed'] ) : ?>
					<p>Adresses modifiées par WordPress (slug déjà pris) : <?php echo esc_html( implode( ' ; ', $report['renamed'] ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<h2>À compléter</h2>
		<?php $todo = odlp_todo_list(); ?>
		<?php if ( $todo ) : ?>
			<ul style="list-style:disc;padding-left:1.5em">
				<?php foreach ( $todo as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p>Tout est renseigné.</p>
		<?php endif; ?>

		<h2>Marques</h2>
		<p>Fichier de données : <code>wp-content/themes/<?php echo esc_html( get_template() ); ?>/inc/data/marques.csv</code> — <?php echo esc_html( count( $data ) ); ?> marque(s) dans le fichier, <?php echo esc_html( (int) wp_count_posts( 'marque' )->publish ); ?> publiée(s) sur le site.</p>
		<p>L’import crée les marques absentes avec la même adresse (slug) que sur le site actuel. Les marques déjà présentes ne sont pas modifiées.</p>
		<form method="post">
			<?php wp_nonce_field( 'odlp_import' ); ?>
			<p>
				<button class="button button-primary" name="odlp_import" value="1">Importer les marques</button>
				<button class="button" name="odlp_pages" value="1">Recréer les pages manquantes</button>
			</p>
		</form>

		<h2>Raccourcis</h2>
		<ul style="list-style:disc;padding-left:1.5em">
			<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=odlp' ) ); ?>">Personnaliser : variation d’accueil, photos, police, couleur, magasin, rendez-vous</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=marque' ) ); ?>">Gérer les marques</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'options-permalink.php' ) ); ?>">Réglages › Permaliens</a> (cliquer sur « Enregistrer » une fois après l’activation)</li>
			<li><a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>">Réglages › Lecture</a> : décocher « ne pas indexer » le jour de la mise en ligne seulement. Actuellement : <strong><?php echo get_option( 'blog_public' ) ? 'site visible des moteurs' : 'site masqué aux moteurs'; ?></strong>.</li>
		</ul>
	</div>
	<?php
}

/**
 * Avertissements en haut de l'administration.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( get_option( 'odlp_show_welcome' ) ) {
			delete_option( 'odlp_show_welcome' );
			$report = get_option( 'odlp_last_brand_import', array() );
			$count  = isset( $report['created'] ) ? count( $report['created'] ) : 0;
			echo '<div class="notice notice-success is-dismissible"><p><strong>Thème Optique de la Place activé.</strong> Pages créées, accueil réglé, fuseau Europe/Paris, commentaires fermés, site masqué aux moteurs, ' . esc_html( $count ) . ' marque(s) importée(s).</p><p>Étape suivante : <a href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">Réglages › Permaliens › Enregistrer</a> (sans rien changer), puis <a href="' . esc_url( admin_url( 'customize.php?autofocus[panel]=odlp' ) ) . '">Personnaliser › Optique de la Place</a>.</p></div>';
		}
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->id, array( 'dashboard', 'themes', 'edit-marque' ), true ) ) {
			$todo = odlp_todo_list();
			if ( $todo ) {
				echo '<div class="notice notice-warning"><p><strong>Optique de la Place : ' . esc_html( count( $todo ) ) . ' point(s) à compléter.</strong> <a href="' . esc_url( admin_url( 'tools.php?page=odlp-tools' ) ) . '">Voir la liste</a></p></div>';
			}
		}
	}
);
