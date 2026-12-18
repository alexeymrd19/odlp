<?php
/**
 * Import des marques du site actuel depuis inc/data/marques.csv.
 *
 * Lancé à la première activation du thème, puis à la demande depuis
 * Outils › Optique de la Place. Idempotent : une marque dont le slug existe
 * déjà n'est ni dupliquée ni modifiée.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lit le fichier de données des marques.
 *
 * @return array<int,array{nom:string,slug:string,familles:string[],featured:bool,old_url:string}>
 */
function odlp_read_marques_data() {
	$file = ODLP_DIR . '/inc/data/marques.csv';
	$rows = array();
	if ( ! is_readable( $file ) ) {
		return $rows;
	}
	$handle = fopen( $file, 'r' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! $handle ) {
		return $rows;
	}
	$header = null;
	while ( ( $line = fgets( $handle ) ) !== false ) { // phpcs:ignore Generic.CodeAnalysis.AssignmentInCondition
		$line = trim( preg_replace( '/^\xEF\xBB\xBF/', '', $line ) );
		if ( '' === $line || str_starts_with( $line, '#' ) ) {
			continue;
		}
		$cells = array_map( 'trim', str_getcsv( $line, ';', '"', '\\' ) );
		if ( null === $header ) {
			$header = array_map( 'strtolower', $cells );
			continue;
		}
		$row = array_combine( $header, array_pad( array_slice( $cells, 0, count( $header ) ), count( $header ), '' ) );
		$nom = $row['nom'] ?? '';
		if ( '' === $nom ) {
			continue;
		}
		$familles = array_filter( array_map( 'sanitize_title', explode( ',', $row['famille'] ?? '' ) ) );
		$rows[]   = array(
			'nom'      => $nom,
			'slug'     => sanitize_title( '' !== ( $row['slug'] ?? '' ) ? $row['slug'] : $nom ),
			'familles' => array_values( $familles ),
			'featured' => in_array( strtolower( $row['a_la_une'] ?? '' ), array( 'oui', 'yes', '1', 'x' ), true ),
			'old_url'  => esc_url_raw( $row['ancienne_url'] ?? '' ),
		);
	}
	fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return $rows;
}

/**
 * Crée les familles et importe les marques.
 *
 * @return array{created:string[],skipped:string[],renamed:string[],total:int}
 */
function odlp_import_marques() {
	foreach ( odlp_familles() as $slug => $name ) {
		if ( ! term_exists( $slug, 'famille' ) ) {
			wp_insert_term( $name, 'famille', array( 'slug' => $slug ) );
		}
	}

	$report = array(
		'created' => array(),
		'skipped' => array(),
		'renamed' => array(),
		'total'   => 0,
	);
	$order  = 0;
	foreach ( odlp_read_marques_data() as $row ) {
		++$report['total'];
		++$order;
		$existing = get_posts(
			array(
				'post_type'      => 'marque',
				'name'           => $row['slug'],
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			$report['skipped'][] = $row['nom'];
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'marque',
				'post_status'  => 'publish',
				'post_title'   => $row['nom'],
				'post_name'    => $row['slug'],
				'post_content' => '',
				'menu_order'   => $order,
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			$report['skipped'][] = $row['nom'] . ' (erreur : ' . $post_id->get_error_message() . ')';
			continue;
		}
		if ( $row['familles'] ) {
			wp_set_object_terms( $post_id, $row['familles'], 'famille' );
		}
		update_post_meta( $post_id, '_odlp_featured', $row['featured'] ? 1 : 0 );
		if ( $row['old_url'] ) {
			update_post_meta( $post_id, '_odlp_old_url', $row['old_url'] );
		}
		$report['created'][] = $row['nom'];
		if ( get_post_field( 'post_name', $post_id ) !== $row['slug'] ) {
			$report['renamed'][] = $row['nom'] . ' : ' . $row['slug'] . ' → ' . get_post_field( 'post_name', $post_id );
		}
	}
	update_option( 'odlp_last_brand_import', $report + array( 'date' => current_time( 'mysql' ) ), false );
	return $report;
}
