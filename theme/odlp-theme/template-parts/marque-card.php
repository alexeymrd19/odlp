<?php
/**
 * Carte d'une marque (photo verticale, logo, nom, bouton d'essayage).
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

$brand = get_post( $args['post'] ?? null );
if ( ! $brand ) {
	return;
}
$logo     = absint( get_post_meta( $brand->ID, '_odlp_logo_id', true ) );
$familles = get_the_terms( $brand, 'famille' );
$title_id = 'marque-' . $brand->ID;
?>
<article class="brand-card" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
	<a class="brand-card__media" href="<?php echo esc_url( get_permalink( $brand ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		odlp_image_or_placeholder( get_post_thumbnail_id( $brand ), 'Photo de ' . get_the_title( $brand ), 'vertical', 'ratio-portrait', 'odlp-portrait', '(min-width: 960px) 25vw, (min-width: 600px) 45vw, 90vw' );
		if ( $logo ) {
			echo '<span class="brand-card__logo">' . wp_get_attachment_image( $logo, 'odlp-logo', false, array( 'alt' => '' ) ) . '</span>';
		}
		?>
	</a>
	<div class="brand-card__body">
		<?php if ( $familles && ! is_wp_error( $familles ) ) : ?>
			<p class="eyebrow eyebrow--small"><?php echo esc_html( implode( ' · ', wp_list_pluck( $familles, 'name' ) ) ); ?></p>
		<?php endif; ?>
		<h3 class="brand-card__title" id="<?php echo esc_attr( $title_id ); ?>"><a href="<?php echo esc_url( get_permalink( $brand ) ); ?>"><?php echo esc_html( get_the_title( $brand ) ); ?></a></h3>
		<?php echo odlp_marque_booking_button( $brand, 'btn btn--small btn--ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</article>
