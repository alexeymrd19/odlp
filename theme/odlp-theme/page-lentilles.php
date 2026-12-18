<?php
/**
 * Page « Lentilles ».
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'eyebrow' => 'Lentilles de contact' ) );
	?>
	<section class="section section--light">
		<div class="wrap split">
			<div class="split__media"><?php odlp_photo( 'lentilles', '', '(min-width: 960px) 40vw, 100vw' ); ?></div>
			<div class="split__text prose"><?php the_content(); ?></div>
		</div>
	</section>
	<section class="section section--dark cta-band">
		<div class="wrap">
			<h2 class="title">Un rendez-vous lentilles</h2>
			<?php
			$duree = '';
			foreach ( odlp_motifs() as $m ) {
				if ( 'lentilles' === $m['slug'] ) {
					$duree = $m['duree'];
				}
			}
			?>
			<p class="lead">Adaptation, essai et conseils d’entretien.<?php echo $duree ? ' Prévoyez environ ' . esc_html( $duree ) . '.' : ''; ?></p>
			<p><a class="btn btn--large" href="<?php echo esc_url( odlp_booking_url( array( 'motif' => 'lentilles' ) ) ); ?>">Réserver un rendez-vous lentilles</a></p>
		</div>
	</section>
	<?php
endwhile;
get_footer();
