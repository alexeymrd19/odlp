<?php
/**
 * Barre d'onglets en bas de l'écran sur mobile.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

$tabs = array(
	array( 'Accueil', home_url( '/' ), 'home', is_front_page() ),
	array( 'Marques', odlp_page_url( 'marques' ), 'frames', is_page( 'lunettes' ) || is_singular( 'marque' ) || is_tax( 'famille' ) ),
	array( 'Réserver', odlp_page_url( 'rendez-vous' ), 'calendar', is_page( 'rendez-vous' ) ),
	array( 'Lentilles', odlp_page_url( 'lentilles' ), 'lens', is_page( 'lentilles' ) ),
	array( 'Magasin', odlp_page_url( 'magasin' ), 'shop', is_page( 'magasin' ) ),
);
?>
<nav class="tabbar" aria-label="Navigation rapide">
	<ul>
		<?php foreach ( $tabs as $i => $tab ) : ?>
			<li class="<?php echo 2 === $i ? 'tabbar__primary' : ''; ?>">
				<a href="<?php echo esc_url( $tab[1] ); ?>"<?php echo $tab[3] ? ' aria-current="page"' : ''; ?>>
					<?php echo odlp_icon( $tab[2] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php echo esc_html( $tab[0] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
