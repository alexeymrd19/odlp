<?php
/**
 * Page introuvable.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow' => 'Erreur 404',
		'title'   => 'Cette page n’existe plus',
		'lead'    => 'Le site a fait peau neuve : certaines adresses ont changé.',
	)
);
?>
<section class="section section--light">
	<div class="wrap prose">
		<p><a class="btn btn--dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l’accueil</a> <a class="btn btn--dark" href="<?php echo esc_url( odlp_page_url( 'marques' ) ); ?>">Voir les marques</a> <a class="btn btn--dark" href="<?php echo esc_url( odlp_page_url( 'rendez-vous' ) ); ?>">Prendre rendez-vous</a></p>
	</div>
</section>
<?php
get_footer();
