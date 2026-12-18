<?php
/**
 * Réglages du thème : supports, menus, images, styles, commentaires.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'odlp', ODLP_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 480,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		register_nav_menus(
			array(
				'primary' => 'Menu principal (ordinateur)',
				'footer'  => 'Liens du pied de page',
			)
		);

		// Vertical 4:5 et horizontal 3:2 (liste des photos du doc).
		add_image_size( 'odlp-portrait', 800, 1000, true );
		add_image_size( 'odlp-portrait-lg', 1600, 2000, true );
		add_image_size( 'odlp-landscape', 1200, 800, true );
		add_image_size( 'odlp-landscape-lg', 2400, 1600, true );
		add_image_size( 'odlp-logo', 400, 200, false );
	}
);

/**
 * Les tailles générées sont enregistrées en WebP quand le serveur le permet.
 * Les originaux téléversés en WebP restent en WebP.
 */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$supports_webp = function_exists( 'wp_image_editor_supports' ) && wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) );
		if ( $supports_webp ) {
			$formats['image/jpeg'] = 'image/webp';
			$formats['image/png']  = 'image/webp';
		}
		return $formats;
	}
);

/**
 * Styles et scripts : CSS et JS natifs, sans dépendance.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$css = ODLP_DIR . '/assets/css/main.css';
		$js  = ODLP_DIR . '/assets/js/main.js';
		wp_enqueue_style( 'odlp-main', ODLP_URI . '/assets/css/main.css', array(), ODLP_VERSION . '-' . ( file_exists( $css ) ? filemtime( $css ) : '0' ) );
		wp_add_inline_style( 'odlp-main', odlp_fonts_css() . odlp_dynamic_css() );
		wp_enqueue_script(
			'odlp-main',
			ODLP_URI . '/assets/js/main.js',
			array(),
			ODLP_VERSION . '-' . ( file_exists( $js ) ? filemtime( $js ) : '0' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		// Le thème n'utilise pas les blocs côté visiteur : on retire leur CSS global.
		if ( ! is_singular() || ! has_blocks() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'global-styles' );
		}
	}
);

// Pas d'émojis externes (RGPD et performance).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Couleur d'accent optionnelle et police des petits titres (CSS dynamique).
 */
function odlp_dynamic_css() {
	$display = odlp_display_font();
	$css     = ':root{--font-title:' . odlp_title_font_stack() . ';--font-display:"' . $display['family'] . '", ' . $display['fallback'] . ';--display-weight:' . $display['weight'] . ';}';
	if ( odlp_mod( 'odlp_accent_enable' ) ) {
		$accent = sanitize_hex_color( odlp_mod( 'odlp_accent_color' ) );
		if ( $accent ) {
			$on   = odlp_contrast_text( $accent );
			$css .= ':root{--accent-dark:' . $accent . ';--on-accent-dark:' . $on . ';--accent-light:' . $accent . ';--on-accent-light:' . $on . ';}';
		}
	}
	return $css;
}

/**
 * Noir ou blanc selon la couleur de fond, pour garder un contraste AA.
 *
 * @param string $hex Couleur #rrggbb.
 */
function odlp_contrast_text( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$lin = array();
	foreach ( str_split( $hex, 2 ) as $c ) {
		$v     = hexdec( $c ) / 255;
		$lin[] = $v <= 0.03928 ? $v / 12.92 : ( ( $v + 0.055 ) / 1.055 ) ** 2.4;
	}
	$l          = 0.2126 * $lin[0] + 0.7152 * $lin[1] + 0.0722 * $lin[2];
	$with_black = ( $l + 0.05 ) / 0.05;
	$with_white = 1.05 / ( $l + 0.05 );
	return $with_black >= $with_white ? '#0a0a0a' : '#ffffff';
}

/**
 * Commentaires désactivés partout (site vitrine).
 */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_action(
	'init',
	function () {
		foreach ( get_post_types() as $type ) {
			if ( post_type_supports( $type, 'comments' ) ) {
				remove_post_type_support( $type, 'comments' );
				remove_post_type_support( $type, 'trackbacks' );
			}
		}
	},
	100
);
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' );
	}
);
add_action(
	'wp_before_admin_bar_render',
	function () {
		global $wp_admin_bar;
		$wp_admin_bar->remove_menu( 'comments' );
	}
);

/**
 * Classe de la variation d'accueil sur <body>.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_front_page() ) {
			$classes[] = 'home-variation-' . odlp_home_variation();
		}
		return $classes;
	}
);

/**
 * Variation d'accueil active. En aperçu, ?variation=a|b|c permet de comparer
 * sans rien enregistrer (réservé aux personnes connectées qui peuvent personnaliser).
 */
function odlp_home_variation() {
	$v = odlp_mod( 'odlp_home_variation' );
	if ( isset( $_GET['variation'] ) && current_user_can( 'customize' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$v = sanitize_key( wp_unslash( $_GET['variation'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	return in_array( $v, array( 'a', 'b', 'c' ), true ) ? $v : 'a';
}

/**
 * Aperçus de partage (Open Graph) minimalistes, sans plugin.
 */
add_action(
	'wp_head',
	function () {
		$title = wp_get_document_title();
		$desc  = is_singular() && has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description' );
		if ( '' === trim( (string) $desc ) ) {
			$desc = odlp_mod( 'odlp_hero_text' );
		}
		$img = '';
		if ( is_singular() && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'large' );
		} elseif ( get_theme_mod( 'odlp_share_image' ) ) {
			$img = wp_get_attachment_image_url( absint( get_theme_mod( 'odlp_share_image' ) ), 'large' );
		}
		echo '<meta property="og:locale" content="fr_FR">' . "\n";
		echo '<meta property="og:type" content="' . ( is_front_page() ? 'website' : 'article' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( is_singular() ? get_permalink() : home_url( add_query_arg( array() ) ) ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		if ( $img ) {
			echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#0a0a0a">' . "\n";
	},
	5
);

/**
 * Menu de repli si aucun menu n'est attribué.
 */
function odlp_fallback_menu() {
	$items = array(
		'marques'     => 'Marques',
		'lentilles'   => 'Lentilles',
		'magasin'     => 'Magasin',
		'rendez-vous' => 'Rendez-vous',
	);
	echo '<ul class="nav-list">';
	foreach ( $items as $slug => $label ) {
		$current = is_page( $slug ) ? ' aria-current="page"' : '';
		echo '<li><a href="' . esc_url( odlp_page_url( $slug ) ) . '"' . $current . '>' . esc_html( $label ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}
