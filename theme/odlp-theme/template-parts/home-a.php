<?php
/**
 * Accueil A · Créneau direct : les motifs et les créneaux dès l'accueil.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hero hero--a">
	<div class="wrap hero__grid">
		<div class="hero__text">
			<p class="eyebrow">Optique de la Place · <?php echo esc_html( odlp_mod( 'odlp_shop_city' ) ); ?></p>
			<h1 class="display"><?php echo odlp_display_html( odlp_mod( 'odlp_hero_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
			<p class="lead"><?php echo esc_html( odlp_mod( 'odlp_hero_text' ) ); ?></p>

			<h2 class="eyebrow eyebrow--spaced">Réserver un créneau</h2>
			<ul class="motif-list">
				<?php foreach ( odlp_motifs() as $motif ) : ?>
					<li>
						<a class="motif-row" href="<?php echo esc_url( odlp_booking_url( array( 'motif' => $motif['slug'] ) ) ); ?>">
							<?php echo odlp_motif_icon( $motif['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span class="motif-row__label"><?php echo esc_html( $motif['label'] ); ?></span>
							<span class="motif-row__time"><?php echo esc_html( $motif['duree'] ); ?></span>
							<?php echo odlp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="hero__media">
			<?php odlp_photo( 'hero_a', '', '(min-width: 960px) 45vw, 100vw' ); ?>
		</div>
	</div>
</section>

<?php if ( odlp_booking_shortcode_ready() ) : ?>
	<section class="section section--dark" aria-labelledby="creneaux-titre">
		<div class="wrap">
			<h2 id="creneaux-titre" class="title">Les prochains créneaux</h2>
			<?php odlp_booking_block( array( 'compact' => true ) ); ?>
		</div>
	</section>
<?php endif; ?>
