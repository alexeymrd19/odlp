<?php
/**
 * Page d'accueil : variation A, B ou C choisie dans le Customizer.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();

$variation = odlp_home_variation();
get_template_part( 'template-parts/home', $variation );

$sections = array(
	'a' => array( 'brands', 'spirit', 'services', 'shop' ),
	'b' => array( 'services', 'spirit', 'shop' ),
	'c' => array( 'brands', 'spirit', 'shop' ),
);
foreach ( $sections[ $variation ] as $section ) {
	get_template_part( 'template-parts/section', $section );
}

// Contenu libre éventuellement saisi dans la page « Accueil ».
while ( have_posts() ) {
	the_post();
	if ( '' !== trim( get_the_content() ) ) {
		echo '<section class="section section--light"><div class="wrap prose">';
		the_content();
		echo '</div></section>';
	}
}

get_footer();
