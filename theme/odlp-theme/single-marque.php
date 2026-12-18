<?php
/**
 * Page d'une marque.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$logo     = absint( get_post_meta( get_the_ID(), '_odlp_logo_id', true ) );
	$gallery  = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( get_the_ID(), '_odlp_gallery', true ) ) ) );
	$website  = (string) get_post_meta( get_the_ID(), '_odlp_website', true );
	$insta    = (string) get_post_meta( get_the_ID(), '_odlp_instagram', true );
	$familles = get_the_terms( get_the_ID(), 'famille' );
	?>
	<article class="brand-page">
		<section class="hero hero--brand">
			<div class="wrap hero__grid">
				<div class="hero__text">
					<p class="eyebrow">
						<a href="<?php echo esc_url( odlp_page_url( 'marques' ) ); ?>">Marques</a>
						<?php if ( $familles && ! is_wp_error( $familles ) ) : ?>
							· <?php echo esc_html( implode( ' · ', wp_list_pluck( $familles, 'name' ) ) ); ?>
						<?php endif; ?>
					</p>
					<?php if ( $logo ) : ?>
						<div class="brand-page__logo"><?php echo wp_get_attachment_image( $logo, 'odlp-logo', false, array( 'alt' => '' ) ); ?></div>
					<?php endif; ?>
					<h1 class="display"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<p class="hero__actions">
						<?php echo odlp_marque_booking_button( get_post(), 'btn btn--large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php if ( $insta ) : ?>
							<a class="btn btn--ghost btn--large" href="<?php echo esc_url( $insta ); ?>" rel="noopener" target="_blank">Voir <?php the_title(); ?> sur Instagram<span class="screen-reader-text"> (nouvel onglet)</span></a>
						<?php endif; ?>
					</p>
				</div>
				<div class="hero__media">
					<?php odlp_image_or_placeholder( get_post_thumbnail_id(), 'Photo de ' . get_the_title(), 'vertical', 'ratio-portrait', 'odlp-portrait-lg', '(min-width: 960px) 45vw, 100vw' ); ?>
				</div>
			</div>
		</section>

		<?php
		// Grille toujours visible : emplacements « photo à venir » tant que la galerie est vide.
		$grid_ids = $gallery ? $gallery : array_fill( 0, 6, 0 );
		?>
		<section class="section section--dark brand-photos" aria-label="Photos de <?php echo esc_attr( get_the_title() ); ?>">
			<div class="wrap">
				<ul class="gallery-grid">
					<?php foreach ( $grid_ids as $id ) : ?>
						<li><?php odlp_image_or_placeholder( $id, get_the_title(), 'horizontal', 'ratio-landscape', 'odlp-landscape', '(min-width: 960px) 33vw, 100vw' ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php if ( $insta ) : ?>
					<p class="brand-photos__insta"><a class="btn btn--ghost btn--large" href="<?php echo esc_url( $insta ); ?>" rel="noopener" target="_blank">Suivre <?php the_title(); ?> sur Instagram<span class="screen-reader-text"> (nouvel onglet)</span></a></p>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( '' !== trim( get_the_content() ) || $website ) : ?>
			<section class="section section--light">
				<div class="wrap prose">
					<?php the_content(); ?>
					<?php if ( $website ) : ?>
						<p><a href="<?php echo esc_url( $website ); ?>" rel="noopener">Site officiel de <?php the_title(); ?></a></p>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="section section--light cta-band">
			<div class="wrap">
				<h2 class="title">Essayer <?php the_title(); ?> en magasin</h2>
				<p class="lead">Réservez un créneau : nous préparons la collection avant votre venue.</p>
				<p><?php echo odlp_marque_booking_button( get_post(), 'btn btn--dark btn--large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
