<?php
/**
 * Page « Rendez-vous » : module du plugin de réservation, ou « Appelez-nous ».
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array(
			'eyebrow' => 'Réserver',
			'class'   => odlp_booking_is_native() ? 'page-header--compact' : '',
		) );
	?>
	<section class="section section--dark booking-section<?php echo odlp_booking_is_native() ? ' booking-section--wide' : ''; ?>">
		<div class="wrap booking-layout<?php echo odlp_booking_is_native() ? ' booking-layout--wide' : ''; ?>">
			<div class="booking-layout__main">
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<div class="prose prose--dark"><?php the_content(); ?></div>
				<?php endif; ?>

				<?php if ( ! odlp_requested_motif() && ! odlp_booking_is_native() ) : ?>
					<h2 class="eyebrow eyebrow--spaced">Le motif de votre visite</h2>
					<ul class="motif-list">
						<?php
						$marque = odlp_requested_marque();
						foreach ( odlp_motifs() as $motif ) :
							$args = array( 'motif' => $motif['slug'] );
							if ( $marque ) {
								$args['essayage'] = $marque->post_name;
							}
							?>
							<li>
								<a class="motif-row" href="<?php echo esc_url( odlp_booking_url( $args ) ); ?>#module">
									<?php echo odlp_motif_icon( $motif['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<span class="motif-row__label"><?php echo esc_html( $motif['label'] ); ?></span>
									<span class="motif-row__time"><?php echo esc_html( $motif['duree'] ); ?></span>
									<?php echo odlp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div id="module">
					<?php odlp_booking_block(); ?>
				</div>
			</div>

			<aside class="booking-layout__side" aria-label="Informations pratiques">
				<ol class="steps">
					<li><span class="steps__num">1</span> Le motif de la visite</li>
					<li><span class="steps__num">2</span> Le créneau</li>
					<li><span class="steps__num">3</span> Prénom, téléphone, e-mail</li>
					<li><span class="steps__num">4</span> La confirmation</li>
				</ol>
				<p class="small">Vous recevez un e-mail de confirmation, puis un rappel avant le rendez-vous. Aucune information médicale n’est demandée.</p>
				<?php get_template_part( 'template-parts/shop-info' ); ?>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
