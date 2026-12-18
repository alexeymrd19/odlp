<?php
/**
 * Titre de page.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = $args['eyebrow'] ?? '';
$title   = $args['title'] ?? get_the_title();
$lead    = $args['lead'] ?? '';
?>
<header class="page-header<?php echo ! empty( $args['class'] ) ? ' ' . esc_attr( $args['class'] ) : ''; ?>">
	<div class="wrap">
		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="display display--page"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $lead ) : ?>
			<p class="lead"><?php echo esc_html( $lead ); ?></p>
		<?php endif; ?>
	</div>
</header>
