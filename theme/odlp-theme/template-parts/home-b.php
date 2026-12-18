<?php
/**
 * Accueil B · Marques : les marques d'abord, chacune avec « Réserver mon essayage ».
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

$brands = odlp_get_marques( array( 'featured' => true, 'limit' => 6 ) );
if ( ! $brands ) {
	$brands = odlp_get_marques( array( 'limit' => 6 ) );
}
?>
<section class="hero hero--b">
	<div class="hero__bg">
		<?php odlp_photo( 'vitrine', 'photo--cover', '100vw' ); ?>
	</div>
	<div class="wrap hero__overlay">
		<p class="eyebrow">Créateurs · Incontournables · Enfants</p>
		<h1 class="display"><?php echo odlp_display_html( odlp_mod( 'odlp_hero_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
		<p class="lead"><?php echo esc_html( odlp_mod( 'odlp_hero_text' ) ); ?></p>
		<p class="hero__actions">
			<a class="btn" href="<?php echo esc_url( odlp_page_url( 'marques' ) ); ?>">Découvrir les marques</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Prendre rendez-vous</a>
		</p>
	</div>
</section>

<section class="section section--dark" aria-labelledby="marques-titre">
	<div class="wrap">
		<div class="section__head">
			<h2 id="marques-titre" class="title">Nos marques</h2>
			<ul class="chips" aria-label="Familles">
				<?php foreach ( odlp_familles() as $slug => $name ) : ?>
					<li><a class="chip" href="<?php echo esc_url( add_query_arg( 'famille', $slug, odlp_page_url( 'marques' ) ) . '#liste' ); ?>"><?php echo esc_html( $name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php if ( $brands ) : ?>
			<ul class="brand-grid">
				<?php foreach ( $brands as $brand ) : ?>
					<li><?php get_template_part( 'template-parts/marque-card', null, array( 'post' => $brand ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<?php get_template_part( 'template-parts/marques-empty' ); ?>
		<?php endif; ?>
		<p class="section__more"><a class="link-arrow" href="<?php echo esc_url( odlp_page_url( 'marques' ) ); ?>">Toutes les marques <?php echo odlp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
	</div>
</section>
