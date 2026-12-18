<?php
/**
 * Polices hébergées sur le site (aucun appel à Google Fonts : RGPD).
 *
 * Les fichiers sont dans assets/fonts/. Pour chaque face, le thème cherche
 * d'abord le .woff2 fourni, puis les .ttf téléchargés depuis Google Fonts
 * (noms d'origine acceptés). Une face sans fichier est simplement ignorée et
 * le texte s'affiche avec la police de secours. Voir assets/fonts/LISEZMOI.md.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Polices proposées pour les petits titres (choix laissé à Jules).
 *
 * @return array<string,array{label:string,family:string,fallback:string,faces:array}>
 */
function odlp_title_fonts() {
	return array(
		'michroma'  => array(
			'label'    => 'Michroma',
			'family'   => 'Michroma',
			'fallback' => '"Arial Black", Arial, sans-serif',
			'faces'    => array(
				array( 'files' => array( 'michroma-400', 'Michroma-Regular' ), 'weight' => '400', 'style' => 'normal' ),
			),
		),
		'krona-one' => array(
			'label'    => 'Krona One',
			'family'   => 'Krona One',
			'fallback' => '"Arial Black", Arial, sans-serif',
			'faces'    => array(
				array( 'files' => array( 'krona-one-400', 'KronaOne-Regular' ), 'weight' => '400', 'style' => 'normal' ),
			),
		),
		'syncopate' => array(
			'label'    => 'Syncopate',
			'family'   => 'Syncopate',
			'fallback' => 'Arial, sans-serif',
			'faces'    => array(
				array( 'files' => array( 'syncopate-400', 'Syncopate-Regular' ), 'weight' => '400', 'style' => 'normal' ),
				array( 'files' => array( 'syncopate-700', 'Syncopate-Bold' ), 'weight' => '700', 'style' => 'normal' ),
			),
		),
		'unbounded' => array(
			'label'    => 'Unbounded',
			'family'   => 'Unbounded',
			'fallback' => '"Arial Black", Arial, sans-serif',
			'faces'    => array(
				array( 'files' => array( 'unbounded-variable', 'Unbounded-VariableFont_wght' ), 'weight' => '200 900', 'style' => 'normal' ),
			),
		),
	);
}

/**
 * Police fixe du texte courant : Open Sans.
 *
 * @return array<string,array{family:string,faces:array}>
 */
function odlp_base_fonts() {
	return array(
		'open-sans' => array(
			'family' => 'Open Sans',
			'faces'  => array(
				array( 'files' => array( 'open-sans-variable', 'OpenSans-VariableFont_wdth,wght' ), 'weight' => '300 800', 'style' => 'normal' ),
				array( 'files' => array( 'open-sans-variable-italic', 'OpenSans-Italic-VariableFont_wdth,wght' ), 'weight' => '300 800', 'style' => 'italic' ),
			),
		),
	);
}

/**
 * Polices proposées pour les grands titres.
 *
 * Cormorant Garamond est celle de la maquette, mais ses lettres accentuées
 * (ô, à, ê…) se sont affichées décalées lors des essais dans Chromium sous Linux
 * (même rendu avec le fichier servi par Google Fonts) : EB Garamond, très proche
 * et sans ce défaut, est donc proposée par défaut. À trancher avec Jules après
 * vérification sur son téléphone.
 *
 * @return array<string,array{label:string,family:string,fallback:string,weight:string,faces:array}>
 */
function odlp_display_fonts() {
	return array(
		'eb-garamond' => array(
			'label'    => 'EB Garamond (accents vérifiés)',
			'family'   => 'EB Garamond',
			'fallback' => 'Georgia, "Times New Roman", serif',
			'weight'   => '400',
			'faces'    => array(
				array( 'files' => array( 'eb-garamond-variable', 'EBGaramond-VariableFont_wght' ), 'weight' => '400 800', 'style' => 'normal' ),
				array( 'files' => array( 'eb-garamond-variable-italic', 'EBGaramond-Italic-VariableFont_wght' ), 'weight' => '400 800', 'style' => 'italic' ),
			),
		),
		'cormorant'   => array(
			'label'    => 'Cormorant Garamond (maquette ; vérifier les accents)',
			'family'   => 'Cormorant Garamond',
			'fallback' => 'Georgia, "Times New Roman", serif',
			'weight'   => '300',
			'faces'    => array(
				array( 'files' => array( 'cormorant-garamond-300-normal', 'CormorantGaramond-Light' ), 'weight' => '300', 'style' => 'normal' ),
				array( 'files' => array( 'cormorant-garamond-500-normal', 'CormorantGaramond-Medium' ), 'weight' => '500', 'style' => 'normal' ),
				array( 'files' => array( 'cormorant-garamond-300-italic', 'CormorantGaramond-LightItalic' ), 'weight' => '300', 'style' => 'italic' ),
			),
		),
	);
}

/**
 * Police des grands titres choisie.
 *
 * @return array
 */
function odlp_display_font() {
	$fonts = odlp_display_fonts();
	$key   = odlp_mod( 'odlp_display_font' );
	return $fonts[ $key ] ?? $fonts['eb-garamond'];
}

/**
 * Clé de la police des petits titres choisie.
 */
function odlp_title_font_key() {
	$key   = odlp_mod( 'odlp_title_font' );
	$fonts = odlp_title_fonts();
	return isset( $fonts[ $key ] ) ? $key : 'michroma';
}

/**
 * Pile CSS de la police des petits titres.
 */
function odlp_title_font_stack() {
	$font = odlp_title_fonts()[ odlp_title_font_key() ];
	return '"' . $font['family'] . '", ' . $font['fallback'];
}

/**
 * Fichiers trouvés pour une face : liste de [url, format].
 *
 * @param array $candidates Noms de fichiers sans extension.
 * @return array<int,array{0:string,1:string}>
 */
function odlp_font_sources( $candidates ) {
	$found = array();
	foreach ( array( 'woff2' => 'woff2', 'ttf' => 'truetype' ) as $ext => $format ) {
		foreach ( $candidates as $name ) {
			if ( file_exists( ODLP_DIR . "/assets/fonts/$name.$ext" ) ) {
				$found[] = array( ODLP_URI . '/assets/fonts/' . rawurlencode( "$name.$ext" ), $format );
				break;
			}
		}
	}
	return $found;
}

/**
 * Déclarations @font-face pour les polices utilisées.
 */
function odlp_fonts_css() {
	$families   = odlp_base_fonts();
	$families[] = odlp_display_font();
	$families[] = odlp_title_fonts()[ odlp_title_font_key() ];
	$css        = '';
	foreach ( $families as $font ) {
		foreach ( $font['faces'] as $face ) {
			$src = odlp_font_sources( $face['files'] );
			if ( ! $src ) {
				continue;
			}
			$parts = array();
			foreach ( $src as $s ) {
				$parts[] = 'url("' . esc_url_raw( $s[0] ) . '") format("' . $s[1] . '")';
			}
			$css .= '@font-face{font-family:"' . $font['family'] . '";font-style:' . $face['style'] . ';font-weight:' . $face['weight'] . ';font-display:swap;src:' . implode( ',', $parts ) . ';}';
		}
	}
	return $css;
}

/**
 * Préchargement des polices visibles dès l'ouverture.
 */
add_action(
	'wp_head',
	function () {
		$preload = array(
			odlp_base_fonts()['open-sans']['faces'][0]['files'],
			odlp_display_font()['faces'][0]['files'],
			odlp_title_fonts()[ odlp_title_font_key() ]['faces'][0]['files'],
		);
		foreach ( $preload as $files ) {
			foreach ( odlp_font_sources( $files ) as $src ) {
				if ( 'woff2' === $src[1] ) {
					echo '<link rel="preload" href="' . esc_url( $src[0] ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
				}
			}
		}
	},
	2
);

/**
 * Liste des polices dont aucun fichier n'est présent (pour l'avertissement admin).
 *
 * @return string[]
 */
function odlp_missing_fonts() {
	$missing = array();
	foreach ( array_merge( odlp_base_fonts(), odlp_display_fonts(), odlp_title_fonts() ) as $font ) {
		foreach ( $font['faces'] as $face ) {
			if ( ! odlp_font_sources( $face['files'] ) ) {
				$missing[] = $font['family'] . ' ' . $face['weight'] . ( 'italic' === $face['style'] ? ' italique' : '' );
			}
		}
	}
	return $missing;
}
