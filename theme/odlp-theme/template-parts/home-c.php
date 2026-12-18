<?php
/**
 * Accueil C · Guidé : « Que cherchez-vous aujourd'hui ? », quatre choix, puis les créneaux.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hero hero--c">
	<div class="wrap">
		<p class="eyebrow">Optique de la Place · <?php echo esc_html( odlp_mod( 'odlp_shop_city' ) ); ?></p>
		<h1 class="display">Que cherchez-vous aujourd’hui&nbsp;?</h1>
		<p class="lead"><?php echo esc_html( odlp_mod( 'odlp_hero_text' ) ); ?></p>
		<ul class="choice-grid">
			<?php foreach ( odlp_motifs() as $i => $motif ) : ?>
				<li>
					<a class="choice" href="<?php echo esc_url( odlp_booking_url( array( 'motif' => $motif['slug'] ) ) ); ?>">
						<span class="choice__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php echo odlp_motif_icon( $motif['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="choice__label"><?php echo esc_html( $motif['label'] ); ?></span>
						<span class="choice__time"><?php echo esc_html( $motif['duree'] ); ?></span>
						<span class="choice__go">Voir les créneaux <?php echo odlp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="wrap hero__media hero__media--wide">
		<?php odlp_photo( 'hero_c', '', '100vw' ); ?>
	</div>
</section>
