<?php
/**
 * Section des services (un par motif de rendez-vous).
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--light" aria-labelledby="services-titre">
	<div class="wrap">
		<p class="eyebrow">Sur rendez-vous</p>
		<h2 id="services-titre" class="title">Nos services</h2>
		<ul class="service-grid">
			<?php foreach ( odlp_motifs() as $motif ) : ?>
				<li class="service">
					<?php odlp_photo( odlp_motif_photo_slot( $motif['slug'] ), '', '(min-width: 960px) 25vw, (min-width: 600px) 45vw, 90vw' ); ?>
					<h3 class="service__title"><?php echo esc_html( $motif['label'] ); ?></h3>
					<p class="service__time"><?php echo odlp_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $motif['duree'] ); ?></p>
					<a class="link-arrow" href="<?php echo esc_url( odlp_booking_url( array( 'motif' => $motif['slug'] ) ) ); ?>">Réserver<span class="screen-reader-text"> : <?php echo esc_html( $motif['label'] ); ?></span> <?php echo odlp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
