<?php
/**
 * Section « Marques à la une ».
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

$brands = odlp_get_marques( array( 'featured' => true, 'limit' => 3 ) );
if ( ! $brands ) {
	$brands = odlp_get_marques( array( 'limit' => 3 ) );
}
?>
<section class="section section--dark" aria-labelledby="une-titre">
	<div class="wrap">
		<div class="section__head">
			<div>
				<p class="eyebrow">Les marques</p>
				<h2 id="une-titre" class="title">À la une en ce moment</h2>
			</div>
			<a class="link-arrow" href="<?php echo esc_url( odlp_page_url( 'marques' ) ); ?>">Toutes les marques <?php echo odlp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
		<?php if ( $brands ) : ?>
			<ul class="brand-grid brand-grid--three">
				<?php foreach ( $brands as $brand ) : ?>
					<li><?php get_template_part( 'template-parts/marque-card', null, array( 'post' => $brand ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<?php get_template_part( 'template-parts/marques-empty' ); ?>
		<?php endif; ?>
	</div>
</section>
