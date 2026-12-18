<?php
/**
 * Page « Magasin » : la maison, l'équipe, les services, l'atelier, comment venir.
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
			<div class="split__text prose">
				<p class="eyebrow">La maison</p>
				<?php the_content(); ?>
			</div>
			<div class="split__media">
				<?php odlp_photo( 'interieur_v', '', '(min-width: 960px) 40vw, 100vw' ); ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section-services' ); ?>

	<section class="section section--dark" aria-label="L’atelier et l’intérieur du magasin">
		<div class="wrap gallery-grid gallery-grid--two">
			<?php odlp_photo( 'interieur_h', '', '(min-width: 960px) 50vw, 100vw' ); ?>
			<?php odlp_photo( 'atelier', '', '(min-width: 960px) 50vw, 100vw' ); ?>
		</div>
	</section>

	<section class="section section--light" aria-labelledby="venir-titre">
		<div class="wrap split">
			<div class="split__text">
				<p class="eyebrow">Nous trouver</p>
				<h2 id="venir-titre" class="title">Venir au magasin</h2>
				<?php get_template_part( 'template-parts/shop-info' ); ?>
			</div>
			<div class="split__text">
				<p class="eyebrow">Sur rendez-vous ou sans</p>
				<h2 class="title">Un conseil, un essayage</h2>
				<p class="lead">Choisissez votre opticien, le service et le créneau qui vous conviennent, ou passez simplement nous voir.</p>
				<p><a class="btn btn--dark btn--large" href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Prendre rendez-vous</a></p>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
