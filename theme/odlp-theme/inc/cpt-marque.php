<?php
/**
 * Type de contenu « marque » et taxonomie « famille », avec champs natifs (sans ACF).
 *
 * Champs : nom (titre), texte (éditeur), accroche (extrait), photo principale
 * (image mise en avant, verticale), logo, photos « En images », famille,
 * « à la une », site officiel, ancienne adresse sur le site actuel.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Base des adresses des pages marque. Les anciennes adresses du site actuel
 * sont conservées via le slug ; si l'ancien site n'utilisait pas « marques/ »,
 * le fichier de redirections (dossier redirections/) fait le lien.
 */
function odlp_marque_base() {
	return apply_filters( 'odlp_marque_base', 'lunettes' );
}

add_action(
	'init',
	function () {
		register_post_type(
			'marque',
			array(
				'labels'          => array(
					'name'               => 'Marques',
					'singular_name'      => 'Marque',
					'menu_name'          => 'Marques',
					'add_new'            => 'Ajouter',
					'add_new_item'       => 'Ajouter une marque',
					'edit_item'          => 'Modifier la marque',
					'new_item'           => 'Nouvelle marque',
					'view_item'          => 'Voir la marque',
					'view_items'         => 'Voir les marques',
					'search_items'       => 'Rechercher une marque',
					'not_found'          => 'Aucune marque',
					'not_found_in_trash' => 'Aucune marque dans la corbeille',
					'all_items'          => 'Toutes les marques',
					'featured_image'     => 'Photo principale (verticale 4:5)',
					'set_featured_image' => 'Choisir la photo principale',
					'remove_featured_image' => 'Retirer la photo principale',
					'use_featured_image' => 'Utiliser comme photo principale',
					'item_published'     => 'Marque publiée.',
					'item_updated'       => 'Marque mise à jour.',
				),
				'public'          => true,
				'show_in_rest'    => true,
				'menu_icon'       => 'dashicons-visibility',
				'menu_position'   => 5,
				'has_archive'     => false, // La liste est la page « Marques ».
				'rewrite'         => array(
					'slug'       => odlp_marque_base(),
					'with_front' => false,
				),
				'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		);

		register_taxonomy(
			'famille',
			'marque',
			array(
				'labels'            => array(
					'name'          => 'Familles',
					'singular_name' => 'Famille',
					'menu_name'     => 'Familles',
					'all_items'     => 'Toutes les familles',
					'edit_item'     => 'Modifier la famille',
					'add_new_item'  => 'Ajouter une famille',
				),
				'public'            => true,
				'hierarchical'      => true, // Cases à cocher dans l'éditeur.
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'famille' ),
			)
		);

		register_post_meta( 'marque', '_odlp_logo_id', array( 'type' => 'integer', 'single' => true, 'sanitize_callback' => 'absint', 'auth_callback' => fn() => current_user_can( 'edit_posts' ) ) );
		register_post_meta( 'marque', '_odlp_gallery', array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'odlp_sanitize_id_list', 'auth_callback' => fn() => current_user_can( 'edit_posts' ) ) );
		register_post_meta( 'marque', '_odlp_featured', array( 'type' => 'boolean', 'single' => true, 'auth_callback' => fn() => current_user_can( 'edit_posts' ) ) );
		register_post_meta( 'marque', '_odlp_website', array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'esc_url_raw', 'auth_callback' => fn() => current_user_can( 'edit_posts' ) ) );
		register_post_meta( 'marque', '_odlp_instagram', array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'odlp_sanitize_instagram', 'auth_callback' => fn() => current_user_can( 'edit_posts' ) ) );
		register_post_meta( 'marque', '_odlp_old_url', array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'esc_url_raw', 'auth_callback' => fn() => current_user_can( 'edit_posts' ) ) );
	}
);

/**
 * Familles proposées (créées à l'activation).
 *
 * @return array<string,string> slug => nom
 */
function odlp_familles() {
	return array(
		'createurs'       => 'Créateurs',
		'incontournables' => 'Incontournables',
		'enfants'         => 'Enfants',
	);
}

/**
 * Nettoie une liste d'ID séparés par des virgules.
 *
 * @param string $value Liste brute.
 */
function odlp_sanitize_id_list( $value ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
	return implode( ',', array_unique( $ids ) );
}

/**
 * Accepte une adresse Instagram ou un simple identifiant (@marque).
 *
 * @param string $value Valeur saisie.
 */
function odlp_sanitize_instagram( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( ! preg_match( '#^https?://#i', $value ) ) {
		$value = 'https://www.instagram.com/' . ltrim( preg_replace( '#^(www\.)?instagram\.com/#i', '', $value ), '@/' ) . '/';
	}
	return esc_url_raw( $value );
}

/* Meta boxes ------------------------------------------------------------ */

add_action(
	'add_meta_boxes_marque',
	function () {
		add_meta_box( 'odlp_marque_details', 'Fiche de la marque', 'odlp_marque_metabox', 'marque', 'normal', 'high' );
	}
);

/**
 * Contenu de la meta box.
 *
 * @param WP_Post $post Marque.
 */
function odlp_marque_metabox( $post ) {
	wp_nonce_field( 'odlp_marque_save', 'odlp_marque_nonce' );
	$logo     = absint( get_post_meta( $post->ID, '_odlp_logo_id', true ) );
	$gallery  = (string) get_post_meta( $post->ID, '_odlp_gallery', true );
	$featured = (bool) get_post_meta( $post->ID, '_odlp_featured', true );
	$website  = (string) get_post_meta( $post->ID, '_odlp_website', true );
	$old_url  = (string) get_post_meta( $post->ID, '_odlp_old_url', true );
	$insta    = (string) get_post_meta( $post->ID, '_odlp_instagram', true );
	?>
	<div class="odlp-metabox">
		<p class="description">Le nom de la marque est le titre ci-dessus. Le texte de présentation va dans l’éditeur, une phrase d’accroche dans « Extrait ». La photo principale (verticale 4:5) se choisit dans « Photo principale », à droite. La famille se coche dans « Familles ».</p>

		<p>
			<label>
				<input type="checkbox" name="odlp_featured" value="1" <?php checked( $featured ); ?>>
				<strong>À la une</strong> : afficher cette marque en tête de l’accueil et de la page Marques (3 marques conseillées).
			</label>
		</p>

		<div class="odlp-field">
			<strong>Logo</strong>
			<p class="description">SVG, PNG transparent ou WebP, de préférence en blanc sur fond transparent.</p>
			<div class="odlp-media" data-multiple="0">
				<input type="hidden" name="odlp_logo_id" value="<?php echo esc_attr( $logo ?: '' ); ?>">
				<div class="odlp-media__preview"><?php echo $logo ? wp_get_attachment_image( $logo, 'thumbnail' ) : ''; ?></div>
				<button type="button" class="button odlp-media__pick">Choisir le logo</button>
				<button type="button" class="button-link odlp-media__clear">Retirer</button>
			</div>
		</div>

		<div class="odlp-field">
			<strong>Grille de photos de la marque</strong>
			<p class="description">Elles forment la grille en haut de la page de la marque. Six photos horizontales (3:2) conseillées.</p>
			<div class="odlp-media" data-multiple="1">
				<input type="hidden" name="odlp_gallery" value="<?php echo esc_attr( $gallery ); ?>">
				<div class="odlp-media__preview">
					<?php
					foreach ( array_filter( array_map( 'absint', explode( ',', $gallery ) ) ) as $id ) {
						echo wp_get_attachment_image( $id, 'thumbnail' );
					}
					?>
				</div>
				<button type="button" class="button odlp-media__pick">Choisir les photos</button>
				<button type="button" class="button-link odlp-media__clear">Tout retirer</button>
			</div>
		</div>

		<p class="odlp-field">
			<label for="odlp_website"><strong>Site officiel de la marque</strong> (facultatif)</label><br>
			<input type="url" class="widefat" id="odlp_website" name="odlp_website" value="<?php echo esc_attr( $website ); ?>" placeholder="https://">
		</p>

		<p class="odlp-field">
			<label for="odlp_instagram"><strong>Instagram de la marque</strong> (facultatif : @identifiant ou adresse du compte)</label><br>
			<input type="text" class="widefat" id="odlp_instagram" name="odlp_instagram" value="<?php echo esc_attr( $insta ); ?>" placeholder="@nomdelamarque">
		</p>

		<p class="odlp-field">
			<label for="odlp_old_url"><strong>Ancienne adresse sur le site actuel</strong> (pour les redirections)</label><br>
			<input type="url" class="widefat" id="odlp_old_url" name="odlp_old_url" value="<?php echo esc_attr( $old_url ); ?>" placeholder="https://optiquedelaplace.com/…">
		</p>

		<p class="description">Le bouton « Réserver mon essayage » s’affiche automatiquement et ouvre la page Rendez-vous avec cette marque déjà indiquée.</p>
	</div>
	<?php
}

add_action(
	'save_post_marque',
	function ( $post_id ) {
		if ( ! isset( $_POST['odlp_marque_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['odlp_marque_nonce'] ) ), 'odlp_marque_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_odlp_logo_id', absint( $_POST['odlp_logo_id'] ?? 0 ) );
		update_post_meta( $post_id, '_odlp_gallery', odlp_sanitize_id_list( sanitize_text_field( wp_unslash( $_POST['odlp_gallery'] ?? '' ) ) ) );
		update_post_meta( $post_id, '_odlp_featured', ! empty( $_POST['odlp_featured'] ) ? 1 : 0 );
		update_post_meta( $post_id, '_odlp_website', esc_url_raw( wp_unslash( $_POST['odlp_website'] ?? '' ) ) );
		update_post_meta( $post_id, '_odlp_instagram', odlp_sanitize_instagram( sanitize_text_field( wp_unslash( $_POST['odlp_instagram'] ?? '' ) ) ) );
		update_post_meta( $post_id, '_odlp_old_url', esc_url_raw( wp_unslash( $_POST['odlp_old_url'] ?? '' ) ) );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || 'marque' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'odlp-admin-marque', ODLP_URI . '/assets/js/admin-marque.js', array( 'jquery' ), ODLP_VERSION, true );
		wp_add_inline_style( 'wp-admin', '.odlp-field{margin:1.25em 0}.odlp-media__preview{display:flex;flex-wrap:wrap;gap:6px;margin:.5em 0}.odlp-media__preview img{width:80px;height:80px;object-fit:cover;background:#111}' );
	}
);

/* Colonnes de la liste --------------------------------------------------- */

add_filter(
	'manage_marque_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['odlp_featured'] = 'À la une';
				$new['odlp_photo']    = 'Photo';
			}
		}
		return $new;
	}
);
add_action(
	'manage_marque_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'odlp_featured' === $col ) {
			echo get_post_meta( $post_id, '_odlp_featured', true ) ? '★' : '—';
		} elseif ( 'odlp_photo' === $col ) {
			echo has_post_thumbnail( $post_id ) ? 'Oui' : '<span style="color:#b32d2e">À venir</span>';
		}
	},
	10,
	2
);

/* Lecture ---------------------------------------------------------------- */

/**
 * Marques à afficher.
 *
 * @param array $args featured (bool), famille (slug), limit (int).
 * @return WP_Post[]
 */
function odlp_get_marques( $args = array() ) {
	$q = array(
		'post_type'      => 'marque',
		'post_status'    => 'publish',
		'posts_per_page' => $args['limit'] ?? -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'no_found_rows'  => true,
	);
	if ( ! empty( $args['featured'] ) ) {
		$q['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'   => '_odlp_featured',
				'value' => '1',
			),
		);
	}
	if ( ! empty( $args['famille'] ) ) {
		$q['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'famille',
				'field'    => 'slug',
				'terms'    => $args['famille'],
			),
		);
	}
	return get_posts( $q );
}

/**
 * Bouton « Réserver mon essayage » d'une marque.
 *
 * @param WP_Post|int $post  Marque.
 * @param string      $class Classes du bouton.
 */
function odlp_marque_booking_button( $post, $class = 'btn' ) {
	$post = get_post( $post );
	$url  = odlp_booking_url(
		array(
			'essayage' => $post->post_name,
			'motif'  => 'lunettes',
		)
	);
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">Réserver mon essayage<span class="screen-reader-text"> : ' . esc_html( get_the_title( $post ) ) . '</span></a>';
}
