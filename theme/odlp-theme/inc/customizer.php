<?php
/**
 * Customizer : Apparence › Personnaliser › Optique de la Place.
 *
 * Tous les choix encore ouverts avec Jules sont ici (variation d'accueil,
 * police des petits titres, couleur d'accent, plugin de réservation).
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$d = odlp_defaults();

		$wp_customize->add_panel(
			'odlp',
			array(
				'title'       => 'Optique de la Place',
				'description' => 'Réglages du site : accueil, style, photos, magasin et rendez-vous.',
				'priority'    => 20,
			)
		);

		$text = function ( $id, $section, $label, $type = 'text', $description = '' ) use ( $wp_customize, $d ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $d[ $id ] ?? '',
					'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : ( 'url' === $type ? 'esc_url_raw' : 'sanitize_text_field' ),
				)
			);
			$wp_customize->add_control(
				$id,
				array(
					'label'       => $label,
					'section'     => $section,
					'type'        => $type,
					'description' => $description,
				)
			);
		};

		/* Accueil ---------------------------------------------------- */
		$wp_customize->add_section(
			'odlp_home',
			array(
				'title'       => 'Accueil',
				'panel'       => 'odlp',
				'description' => 'Choisissez le haut de la page d’accueil. Les trois variations gardent la même identité.',
			)
		);
		$wp_customize->add_setting(
			'odlp_home_variation',
			array(
				'default'           => $d['odlp_home_variation'],
				'sanitize_callback' => fn( $v ) => in_array( $v, array( 'a', 'b', 'c' ), true ) ? $v : 'a',
			)
		);
		$wp_customize->add_control(
			'odlp_home_variation',
			array(
				'label'   => 'Variation d’accueil',
				'section' => 'odlp_home',
				'type'    => 'radio',
				'choices' => array(
					'a' => 'A · Créneau direct : motifs et créneaux dès l’accueil',
					'b' => 'B · Marques : vos marques d’abord',
					'c' => 'C · Guidé : « Que cherchez-vous aujourd’hui ? »',
				),
			)
		);
		$text( 'odlp_hero_title', 'odlp_home', 'Titre d’accueil' );
		$text( 'odlp_hero_text', 'odlp_home', 'Texte d’accueil', 'textarea' );
		$text( 'odlp_spirit_title', 'odlp_home', 'Titre « L’esprit de la maison »' );
		$text( 'odlp_spirit_text', 'odlp_home', 'Texte « L’esprit de la maison »', 'textarea' );

		/* Style ------------------------------------------------------ */
		$wp_customize->add_section(
			'odlp_style',
			array(
				'title'       => 'Style et polices',
				'panel'       => 'odlp',
				'description' => 'Style « Noir galerie » : noir et blanc. Le texte courant reste en Open Sans.',
			)
		);
		$wp_customize->add_setting(
			'odlp_title_font',
			array(
				'default'           => $d['odlp_title_font'],
				'sanitize_callback' => fn( $v ) => array_key_exists( $v, odlp_title_fonts() ) ? $v : 'michroma',
			)
		);
		$choices = array();
		foreach ( odlp_title_fonts() as $key => $font ) {
			$choices[ $key ] = $font['label'];
		}
		$wp_customize->add_control(
			'odlp_title_font',
			array(
				'label'       => 'Police des petits titres et boutons',
				'description' => 'Quatre polices libres proches du logo.',
				'section'     => 'odlp_style',
				'type'        => 'radio',
				'choices'     => $choices,
			)
		);
		$wp_customize->add_setting(
			'odlp_display_font',
			array(
				'default'           => $d['odlp_display_font'],
				'sanitize_callback' => fn( $v ) => array_key_exists( $v, odlp_display_fonts() ) ? $v : 'eb-garamond',
			)
		);
		$display_choices = array();
		foreach ( odlp_display_fonts() as $key => $font ) {
			$display_choices[ $key ] = $font['label'];
		}
		$wp_customize->add_control(
			'odlp_display_font',
			array(
				'label'       => 'Police des grands titres',
				'description' => 'Cormorant Garamond est celle de la maquette, mais ses lettres accentuées se sont affichées décalées lors des essais : vérifiez « Contrôle de la vue » sur votre téléphone avant de la choisir.',
				'section'     => 'odlp_style',
				'type'        => 'radio',
				'choices'     => $display_choices,
			)
		);
		$wp_customize->add_setting(
			'odlp_accent_enable',
			array(
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'odlp_accent_enable',
			array(
				'label'       => 'Ajouter une touche de couleur',
				'description' => 'Décoché : noir et blanc uniquement. Coché : la couleur ci-dessous colore les boutons et les filets. Le texte des boutons passe automatiquement en noir ou en blanc pour rester lisible.',
				'section'     => 'odlp_style',
				'type'        => 'checkbox',
			)
		);
		$wp_customize->add_setting(
			'odlp_accent_color',
			array(
				'default'           => $d['odlp_accent_color'],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'odlp_accent_color',
				array(
					'label'   => 'Couleur d’accent',
					'section' => 'odlp_style',
				)
			)
		);

		/* Photos ----------------------------------------------------- */
		$wp_customize->add_section(
			'odlp_photos',
			array(
				'title'       => 'Photos des sections',
				'panel'       => 'odlp',
				'description' => 'Vertical = portrait 4:5 (environ 1600 × 2000 px). Horizontal = paysage 3:2 (environ 2400 × 1600 px). De préférence en WebP ou JPEG compressé. Sans photo, un repère « Photo à venir » s’affiche.',
			)
		);
		foreach ( odlp_photo_slots() as $slot => $info ) {
			$id = 'odlp_photo_' . $slot;
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => 0,
					'sanitize_callback' => 'absint',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$id,
					array(
						'label'       => $info['label'] . ' (' . $info['format'] . ')',
						'description' => $info['where'],
						'section'     => 'odlp_photos',
						'mime_type'   => 'image',
					)
				)
			);
		}
		$wp_customize->add_setting(
			'odlp_share_image',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'odlp_share_image',
				array(
					'label'       => 'Image de partage (réseaux sociaux)',
					'description' => 'Vignette ODLP fournie dans le dossier DA, utilisée quand une page est partagée.',
					'section'     => 'odlp_photos',
					'mime_type'   => 'image',
				)
			)
		);

		/* Établissement --------------------------------------------- */
		$wp_customize->add_section(
			'odlp_shop',
			array(
				'title'       => 'Magasin : adresse, téléphone, horaires',
				'panel'       => 'odlp',
				'description' => 'Laissez « [À COMPLÉTER] » tant que l’information n’est pas confirmée : le site n’affichera pas de lien d’appel ni d’e-mail tant qu’elle n’est pas remplie.',
			)
		);
		$text( 'odlp_shop_name', 'odlp_shop', 'Nom du magasin' );
		$text( 'odlp_shop_street', 'odlp_shop', 'Adresse (numéro et rue)' );
		$text( 'odlp_shop_postcode', 'odlp_shop', 'Code postal' );
		$text( 'odlp_shop_city', 'odlp_shop', 'Ville' );
		$text( 'odlp_shop_phone', 'odlp_shop', 'Téléphone', 'text', 'Format libre, par exemple 05 00 00 00 00.' );
		$text( 'odlp_shop_email', 'odlp_shop', 'E-mail affiché' );
		$text( 'odlp_shop_hours', 'odlp_shop', 'Horaires', 'textarea', 'Une ligne par jour : « Jour | horaires ».' );
		$text( 'odlp_shop_hours_note', 'odlp_shop', 'Note sous les horaires', 'textarea' );
		$text( 'odlp_shop_maps_url', 'odlp_shop', 'Lien vers la fiche Google Maps', 'url', 'Lien simple (pas de carte intégrée, pour éviter les cookies).' );
		$text( 'odlp_instagram_url', 'odlp_shop', 'Lien Instagram', 'url' );
		$text( 'odlp_facebook_url', 'odlp_shop', 'Lien Facebook', 'url' );

		/* Rendez-vous ----------------------------------------------- */
		$wp_customize->add_section(
			'odlp_booking',
			array(
				'title'       => 'Rendez-vous',
				'panel'       => 'odlp',
				'description' => 'Le plugin de réservation reste à choisir (Bookly pressenti). Collez ici son shortcode, par exemple [bookly-form]. Tant que le champ est vide, ou si le plugin n’est pas activé, la page affiche « Appelez-nous ».',
			)
		);
		$text( 'odlp_booking_shortcode', 'odlp_booking', 'Shortcode du plugin de réservation', 'text', 'Astuce : {marque} et {motif} sont remplacés par la marque ou le motif choisis, si le plugin accepte un paramètre.' );
		$text( 'odlp_booking_intro', 'odlp_booking', 'Texte au-dessus du module', 'textarea' );
		$text( 'odlp_booking_fallback', 'odlp_booking', 'Texte de repli « Appelez-nous »', 'textarea' );
		$text( 'odlp_motifs', 'odlp_booking', 'Motifs de rendez-vous', 'textarea', 'Une ligne par motif : « Libellé | durée | code ». Durées à valider avec Jules.' );
	}
);

/**
 * Lien « Personnaliser » direct vers le panneau du thème dans le menu Apparence.
 */
add_action(
	'admin_menu',
	function () {
		add_theme_page(
			'Optique de la Place',
			'Optique de la Place',
			'customize',
			'customize.php?autofocus[panel]=odlp'
		);
	}
);
