<?php
/**
 * Section magasin : adresse, horaires, accès.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--dark" aria-labelledby="magasin-titre">
	<div class="wrap split split--reverse">
		<div class="split__media">
			<?php odlp_photo( 'facade_v', '', '(min-width: 960px) 40vw, 100vw' ); ?>
		</div>
		<div class="split__text">
			<p class="eyebrow">Le magasin</p>
			<h2 id="magasin-titre" class="title">Sur la place, à <?php echo esc_html( odlp_mod( 'odlp_shop_city' ) ); ?></h2>
			<?php get_template_part( 'template-parts/shop-info' ); ?>
			<p class="hero__actions">
				<a class="btn" href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Prendre rendez-vous</a>
				<?php if ( odlp_tel_href() ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( odlp_tel_href(), array( 'tel' ) ); ?>">Appeler</a>
				<?php endif; ?>
			</p>
		</div>
	</div>
</section>
