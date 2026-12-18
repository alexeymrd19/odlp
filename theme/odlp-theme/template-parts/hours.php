<?php
/**
 * Tableau des horaires.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<dl class="hours">
	<?php foreach ( odlp_hours() as $row ) : ?>
		<div class="hours__row<?php echo false !== mb_stripos( $row[1], 'fermé' ) ? ' is-closed' : ''; ?>">
			<dt><?php echo esc_html( $row[0] ); ?></dt>
			<dd><?php echo odlp_text_or_todo( $row[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dd>
		</div>
	<?php endforeach; ?>
</dl>
<?php if ( odlp_mod( 'odlp_shop_hours_note' ) ) : ?>
	<p class="hours__note"><?php echo esc_html( odlp_mod( 'odlp_shop_hours_note' ) ); ?></p>
<?php endif; ?>
