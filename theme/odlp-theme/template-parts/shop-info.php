<?php
/**
 * Adresse, téléphone et horaires du magasin.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="shop-info">
	<p class="shop-info__line">
		<?php echo odlp_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span>
			<?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_street' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><br>
			<?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_postcode' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( odlp_mod( 'odlp_shop_city' ) ); ?>
			<?php if ( odlp_mod( 'odlp_shop_maps_url' ) ) : ?>
				<br><a href="<?php echo esc_url( odlp_mod( 'odlp_shop_maps_url' ) ); ?>" rel="noopener">Itinéraire</a>
			<?php endif; ?>
		</span>
	</p>
	<p class="shop-info__line">
		<?php echo odlp_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span>
			<?php if ( odlp_tel_href() ) : ?>
				<a href="<?php echo esc_url( odlp_tel_href(), array( 'tel' ) ); ?>"><?php echo esc_html( odlp_mod( 'odlp_shop_phone' ) ); ?></a>
			<?php else : ?>
				<?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_phone' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
		</span>
	</p>
	<div class="shop-info__line" id="horaires">
		<?php echo odlp_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div><?php get_template_part( 'template-parts/hours' ); ?></div>
	</div>
</div>
