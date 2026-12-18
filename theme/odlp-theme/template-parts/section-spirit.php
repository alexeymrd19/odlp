<?php
/**
 * Section « L'esprit de la maison ».
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--light" aria-labelledby="esprit-titre">
	<div class="wrap split">
		<div class="split__media">
			<?php odlp_photo( 'interieur_v', '', '(min-width: 960px) 40vw, 100vw' ); ?>
		</div>
		<div class="split__text">
			<p class="eyebrow">La maison</p>
			<h2 id="esprit-titre" class="title"><?php echo esc_html( odlp_mod( 'odlp_spirit_title' ) ); ?></h2>
			<p class="lead"><?php echo odlp_text_or_todo( odlp_mod( 'odlp_spirit_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<p><a class="btn btn--dark" href="<?php echo esc_url( odlp_page_url( 'magasin' ) ); ?>">Découvrir le magasin</a></p>
		</div>
	</div>
</section>
