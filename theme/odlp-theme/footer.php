<?php
/**
 * Pied de page et barre d'onglets mobile.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div>
			<p class="eyebrow">Optique de la Place</p>
			<p class="site-footer__address">
				<?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_street' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><br>
				<?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_postcode' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( odlp_mod( 'odlp_shop_city' ) ); ?>
			</p>
			<p>
				<?php if ( odlp_tel_href() ) : ?>
					<a href="<?php echo esc_url( odlp_tel_href(), array( 'tel' ) ); ?>"><?php echo esc_html( odlp_mod( 'odlp_shop_phone' ) ); ?></a>
				<?php else : ?>
					Téléphone : <?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_phone' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php endif; ?>
				<br>
				<?php if ( odlp_is_filled( odlp_mod( 'odlp_shop_email' ) ) && is_email( odlp_mod( 'odlp_shop_email' ) ) ) : ?>
					<a href="mailto:<?php echo esc_attr( antispambot( odlp_mod( 'odlp_shop_email' ) ) ); ?>"><?php echo esc_html( antispambot( odlp_mod( 'odlp_shop_email' ) ) ); ?></a>
				<?php else : ?>
					E-mail : <?php echo odlp_text_or_todo( odlp_mod( 'odlp_shop_email' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php endif; ?>
			</p>
		</div>
		<div>
			<p class="eyebrow">Horaires</p>
			<?php get_template_part( 'template-parts/hours' ); ?>
		</div>
		<div>
			<p class="eyebrow">Le site</p>
			<ul class="footer-links">
				<li><a href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Rendez-vous</a></li>
				<li><a href="<?php echo esc_url( odlp_page_url( 'marques' ) ); ?>">Marques</a></li>
				<li><a href="<?php echo esc_url( odlp_page_url( 'lentilles' ) ); ?>">Lentilles</a></li>
				<li><a href="<?php echo esc_url( odlp_page_url( 'magasin' ) ); ?>">Magasin</a></li>
				<li><a href="<?php echo esc_url( odlp_page_url( 'mentions-legales' ) ); ?>">Mentions légales</a></li>
				<li><a href="<?php echo esc_url( odlp_page_url( 'confidentialite' ) ); ?>">Confidentialité</a></li>
				<?php if ( odlp_mod( 'odlp_instagram_url' ) ) : ?>
					<li><a href="<?php echo esc_url( odlp_mod( 'odlp_instagram_url' ) ); ?>" rel="noopener">Instagram</a></li>
				<?php endif; ?>
				<?php if ( odlp_mod( 'odlp_facebook_url' ) ) : ?>
					<li><a href="<?php echo esc_url( odlp_mod( 'odlp_facebook_url' ) ); ?>" rel="noopener">Facebook</a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
	<p class="wrap site-footer__legal">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( odlp_mod( 'odlp_shop_name' ) ); ?></p>
</footer>

<?php get_template_part( 'template-parts/tabbar' ); ?>

<?php wp_footer(); ?>
</body>
</html>
