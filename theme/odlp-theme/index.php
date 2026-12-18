<?php
/**
 * Gabarit de secours (actualités éventuelles, recherche, archives).
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();

$title = 'Actualités';
if ( is_search() ) {
	$title = 'Recherche : ' . get_search_query();
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
}
get_template_part( 'template-parts/page-header', null, array( 'title' => $title ) );
?>
<section class="section section--light">
	<div class="wrap prose">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'entry' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination( array( 'prev_text' => 'Précédent', 'next_text' => 'Suivant' ) ); ?>
		<?php else : ?>
			<p>Aucun contenu pour le moment.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
