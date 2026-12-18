<?php
/**
 * Page standard (mentions légales, confidentialité, pages ajoutées par Jules).
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header' );
	?>
	<section class="section section--light">
		<div class="wrap prose">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
