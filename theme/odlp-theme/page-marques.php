<?php
/**
 * Page « Marques » : à la une, puis toutes les marques filtrables par famille.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

get_header();

$familles = odlp_familles();
$current  = isset( $_GET['famille'] ) ? sanitize_title( wp_unslash( $_GET['famille'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
if ( ! isset( $familles[ $current ] ) ) {
	$current = '';
}
$featured = $current ? array() : odlp_get_marques( array( 'featured' => true, 'limit' => 3 ) );
$all      = odlp_get_marques( array( 'famille' => $current ) );

while ( have_posts() ) :
	the_post();
	?>
	<section class="hero hero--b hero--short">
		<div class="hero__bg"><?php odlp_photo( 'vitrine', 'photo--cover', '100vw' ); ?></div>
		<div class="wrap hero__overlay">
			<p class="eyebrow">Créateurs · Incontournables · Enfants</p>
			<h1 class="display display--page"><?php the_title(); ?></h1>
			<div class="lead"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;

if ( $featured ) :
	?>
	<section class="section section--dark" aria-labelledby="une-titre">
		<div class="wrap">
			<h2 id="une-titre" class="title">À la une</h2>
			<ul class="brand-grid brand-grid--three">
				<?php foreach ( $featured as $brand ) : ?>
					<li><?php get_template_part( 'template-parts/marque-card', null, array( 'post' => $brand ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<section class="section section--dark" id="liste" aria-labelledby="toutes-titre">
	<div class="wrap">
		<div class="section__head">
			<h2 id="toutes-titre" class="title"><?php echo esc_html( $current ? $familles[ $current ] : 'Toutes les marques' ); ?></h2>
			<ul class="chips" aria-label="Filtrer par famille">
				<li><a class="chip" href="<?php echo esc_url( get_permalink() ); ?>#liste"<?php echo '' === $current ? ' aria-current="true"' : ''; ?>>Toutes</a></li>
				<?php foreach ( $familles as $slug => $name ) : ?>
					<li><a class="chip" href="<?php echo esc_url( add_query_arg( 'famille', $slug, get_permalink() ) ); ?>#liste"<?php echo $current === $slug ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php if ( $all ) : ?>
			<ul class="brand-grid">
				<?php foreach ( $all as $brand ) : ?>
					<li><?php get_template_part( 'template-parts/marque-card', null, array( 'post' => $brand ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php elseif ( $current ) : ?>
			<p>Aucune marque dans cette famille pour le moment.</p>
		<?php else : ?>
			<?php get_template_part( 'template-parts/marques-empty' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
