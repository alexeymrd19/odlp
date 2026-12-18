<?php
/**
 * En-tête du site.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="site-header">
	<div class="site-header__inner wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( odlp_mod( 'odlp_shop_name' ) ); ?>, accueil">
			<?php
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'brand__logo', 'alt' => '' ) );
			} else {
				echo '<span class="brand__wordmark" aria-hidden="true"><span>Optique</span> <span>de la Place</span></span>';
			}
			?>
		</a>

		<nav class="site-nav" aria-label="Menu principal">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-list',
					'depth'          => 1,
					'fallback_cb'    => 'odlp_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<?php if ( odlp_tel_href() ) : ?>
				<a class="icon-btn" href="<?php echo esc_url( odlp_tel_href(), array( 'tel' ) ); ?>" aria-label="Appeler le magasin">
					<?php echo odlp_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
			<?php endif; ?>
			<a class="btn btn--small site-header__cta" href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Prendre rendez-vous</a>
		</div>
	</div>
</header>

<main id="contenu" class="site-main" tabindex="-1">
