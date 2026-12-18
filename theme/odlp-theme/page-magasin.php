<?php
/**
 * Page « Magasin » : présentation, photos, adresse, horaires.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'eyebrow' => 'Le magasin' ) );
	?>
	<section class="section section--light">
		<div class="wrap">
			<?php odlp_photo( 'facade_h', 'photo--wide', '100vw' ); ?>
		</div>
		<div class="wrap split">
			<div class="split__text prose"><?php the_content(); ?></div>
			<div class="split__text">
				<h2 class="eyebrow">Nous trouver</h2>
				<?php get_template_part( 'template-parts/shop-info' ); ?>
				<p><a class="btn btn--dark" href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Prendre rendez-vous</a></p>
			</div>
		</div>
	</section>
	<section class="section section--dark" aria-label="Photos du magasin">
		<div class="wrap gallery-grid gallery-grid--two">
			<?php odlp_photo( 'interieur_h', '', '(min-width: 960px) 50vw, 100vw' ); ?>
			<?php odlp_photo( 'atelier', '', '(min-width: 960px) 50vw, 100vw' ); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
