<?php
/**
 * Administration : liste des rendez-vous, fiche, réglages.
 *
 * @package odlp-rdv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Type de contenu « rendez-vous » (privé, sans page publique).
 */
function odlp_rdv_register_cpt() {
	register_post_type(
		'odlp_rdv',
		array(
			'labels'              => array(
				'name'          => 'Rendez-vous',
				'singular_name' => 'Rendez-vous',
				'menu_name'     => 'Rendez-vous',
				'all_items'     => 'Tous les rendez-vous',
				'edit_item'     => 'Rendez-vous',
				'search_items'  => 'Chercher un rendez-vous',
				'not_found'     => 'Aucun rendez-vous.',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'menu_position'       => 25,
			'menu_icon'           => 'dashicons-calendar-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'odlp_rdv_register_cpt' );

add_filter(
	'manage_odlp_rdv_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox">',
			'quand'    => 'Quand',
			'client'   => 'Client',
			'opticien' => 'Opticien',
			'service'  => 'Service',
			'statut'   => 'Statut',
		);
	}
);

add_action(
	'manage_odlp_rdv_posts_custom_column',
	function ( $col, $id ) {
		$i = odlp_rdv_info( $id );
		switch ( $col ) {
			case 'quand':
				echo '<a href="' . esc_url( get_edit_post_link( $id ) ) . '"><strong>' . esc_html( ucfirst( $i['quand'] ) ) . '</strong></a>';
				break;
			case 'client':
				echo esc_html( $i['prenom'] ) . '<br>' . esc_html( $i['tel'] ) . '<br><a href="mailto:' . esc_attr( $i['email'] ) . '">' . esc_html( $i['email'] ) . '</a>';
				break;
			case 'opticien':
				echo esc_html( $i['opticien'] );
				break;
			case 'service':
				echo esc_html( $i['service'] ) . ( $i['marque'] ? '<br><em>' . esc_html( $i['marque'] ) . '</em>' : '' );
				break;
			case 'statut':
				echo 'annule' === get_post_meta( $id, '_odlp_statut', true ) ? '<span style="color:#b32d2e">Annulé</span>' : 'Confirmé';
				break;
		}
	},
	10,
	2
);

add_filter(
	'manage_edit-odlp_rdv_sortable_columns',
	function ( $c ) {
		$c['quand'] = 'quand';
		return $c;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'odlp_rdv' === $q->get( 'post_type' ) ) {
			$q->set( 'meta_key', '_odlp_start' );
			$q->set( 'orderby', 'meta_value_num' );
			$q->set( 'order', 'asc' === strtolower( (string) $q->get( 'order' ) ) || ! $q->get( 'order' ) ? 'DESC' : 'ASC' );
		}
	}
);

add_action(
	'add_meta_boxes_odlp_rdv',
	function () {
		add_meta_box(
			'odlp_rdv_box',
			'Détail du rendez-vous',
			function ( $post ) {
				$i = odlp_rdv_info( $post->ID );
				wp_nonce_field( 'odlp_rdv_statut', 'odlp_rdv_nonce' );
				echo '<table class="form-table"><tr><th>Quand</th><td>' . esc_html( ucfirst( $i['quand'] ) ) . '</td></tr>';
				echo '<tr><th>Service</th><td>' . esc_html( $i['service'] ) . '</td></tr>';
				echo '<tr><th>Opticien</th><td>' . esc_html( $i['opticien'] ) . '</td></tr>';
				echo '<tr><th>Client</th><td>' . esc_html( $i['prenom'] . ' · ' . $i['tel'] . ' · ' . $i['email'] ) . '</td></tr>';
				if ( $i['marque'] ) {
					echo '<tr><th>Marque à essayer</th><td>' . esc_html( $i['marque'] ) . '</td></tr>';
				}
				$st = get_post_meta( $post->ID, '_odlp_statut', true );
				echo '<tr><th><label for="odlp_statut">Statut</label></th><td><select id="odlp_statut" name="odlp_statut"><option value="confirme"' . selected( $st, 'confirme', false ) . '>Confirmé</option><option value="annule"' . selected( $st, 'annule', false ) . '>Annulé (libère le créneau)</option></select></td></tr></table>';
			},
			'odlp_rdv',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_odlp_rdv',
	function ( $id ) {
		if ( ! isset( $_POST['odlp_rdv_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['odlp_rdv_nonce'] ) ), 'odlp_rdv_statut' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$st = sanitize_key( wp_unslash( $_POST['odlp_statut'] ?? 'confirme' ) );
		update_post_meta( $id, '_odlp_statut', in_array( $st, array( 'confirme', 'annule' ), true ) ? $st : 'confirme' );
	}
);

/* Réglages ------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'edit.php?post_type=odlp_rdv', 'Réglages des rendez-vous', 'Réglages', 'manage_options', 'odlp-rdv-reglages', 'odlp_rdv_settings_page' );
	}
);

add_action(
	'admin_post_odlp_rdv_save',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Accès refusé.' );
		}
		check_admin_referer( 'odlp_rdv_save' );
		$old = odlp_rdv_settings();
		$in  = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		$services = array();
		$next_id  = 1 + max( array_merge( array( 0 ), array_map( fn( $s ) => (int) $s['id'], $old['services'] ), array_map( fn( $o ) => (int) $o['id'], $old['opticiens'] ) ) );
		foreach ( (array) ( $in['services'] ?? array() ) as $row ) {
			$nom = sanitize_text_field( $row['nom'] ?? '' );
			if ( '' === $nom ) {
				continue;
			}
			$id         = (int) ( $row['id'] ?? 0 ) ?: $next_id++;
			$services[] = array(
				'id'    => $id,
				'slug'  => sanitize_title( $row['slug'] ?? '' ) ?: sanitize_title( $nom ),
				'alias' => sanitize_title( $row['alias'] ?? '' ),
				'nom'   => $nom,
				'duree' => max( 5, min( 480, (int) ( $row['duree'] ?? 30 ) ) ),
				'note'  => sanitize_text_field( $row['note'] ?? '' ),
				'actif' => empty( $row['actif'] ) ? 0 : 1,
			);
		}

		$opticiens = array();
		foreach ( (array) ( $in['opticiens'] ?? array() ) as $row ) {
			$nom = sanitize_text_field( $row['nom'] ?? '' );
			if ( '' === $nom ) {
				continue;
			}
			$id      = (int) ( $row['id'] ?? 0 ) ?: $next_id++;
			$horaire = array();
			for ( $d = 0; $d <= 6; $d++ ) {
				$horaire[ $d ] = sanitize_text_field( $row['horaires'][ $d ] ?? '' );
			}
			$opticiens[] = array(
				'id'       => $id,
				'nom'      => $nom,
				'en_ligne' => empty( $row['en_ligne'] ) ? 0 : 1,
				'services' => array_values( array_map( 'intval', (array) ( $row['services'] ?? array() ) ) ),
				'horaires' => $horaire,
				'conges'   => sanitize_textarea_field( $row['conges'] ?? '' ),
				'ics'      => preg_match( '/^[A-Za-z0-9]{24}$/', (string) ( $row['ics'] ?? '' ) ) ? $row['ics'] : wp_generate_password( 24, false ),
			);
		}

		$new = array(
			'services'          => $services ?: $old['services'],
			'opticiens'         => $opticiens ?: $old['opticiens'],
			'fermetures'        => sanitize_textarea_field( $in['fermetures'] ?? '' ),
			'delai_min_h'       => max( 0, min( 168, (int) ( $in['delai_min_h'] ?? 2 ) ) ),
			'jours_max'         => max( 1, min( 365, (int) ( $in['jours_max'] ?? 60 ) ) ),
			'pas'               => in_array( (int) ( $in['pas'] ?? 30 ), array( 15, 30, 60 ), true ) ? (int) $in['pas'] : 30,
			'annulation_h'      => max( 0, min( 168, (int) ( $in['annulation_h'] ?? 2 ) ) ),
			'conservation_mois' => max( 1, min( 36, (int) ( $in['conservation_mois'] ?? 12 ) ) ),
			'email_notif'       => sanitize_email( $in['email_notif'] ?? '' ),
			'telephone'         => sanitize_text_field( $in['telephone'] ?? '' ),
		);
		update_option( 'odlp_rdv', $new, false );
		wp_safe_redirect( admin_url( 'edit.php?post_type=odlp_rdv&page=odlp-rdv-reglages&saved=1' ) );
		exit;
	}
);

/**
 * Page de réglages.
 */
function odlp_rdv_settings_page() {
	$s    = odlp_rdv_settings();
	$jour = array( 1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 0 => 'Dimanche' );
	$svcs = $s['services'];
	$svcs[] = array( 'id' => 0, 'slug' => '', 'alias' => '', 'nom' => '', 'duree' => 30, 'note' => '', 'actif' => 1 );
	$opts = $s['opticiens'];
	$opts[] = array( 'id' => 0, 'nom' => '', 'en_ligne' => 1, 'services' => array(), 'horaires' => array(), 'conges' => '', 'ics' => '' );
	?>
	<div class="wrap">
		<h1>Réglages des rendez-vous</h1>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p>Réglages enregistrés.</p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="odlp_rdv_save">
			<?php wp_nonce_field( 'odlp_rdv_save' ); ?>

			<h2>Général</h2>
			<table class="form-table">
				<tr><th>Délai minimum avant un rendez-vous</th><td><input type="number" name="delai_min_h" value="<?php echo esc_attr( $s['delai_min_h'] ); ?>" min="0" class="small-text"> heures</td></tr>
				<tr><th>Réservation possible jusqu’à</th><td><input type="number" name="jours_max" value="<?php echo esc_attr( $s['jours_max'] ); ?>" min="1" class="small-text"> jours à l’avance</td></tr>
				<tr><th>Pas de la grille</th><td><select name="pas"><?php foreach ( array( 15, 30, 60 ) as $p ) : ?><option value="<?php echo (int) $p; ?>" <?php selected( (int) $s['pas'], $p ); ?>><?php echo (int) $p; ?> minutes</option><?php endforeach; ?></select></td></tr>
				<tr><th>Annulation en ligne jusqu’à</th><td><input type="number" name="annulation_h" value="<?php echo esc_attr( $s['annulation_h'] ); ?>" min="0" class="small-text"> heures avant</td></tr>
				<tr><th>Adresse qui reçoit les rendez-vous</th><td><input type="email" name="email_notif" value="<?php echo esc_attr( $s['email_notif'] ); ?>" class="regular-text" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>"><p class="description">Vide : l’adresse de l’administrateur du site.</p></td></tr>
				<tr><th>Téléphone affiché</th><td><input type="text" name="telephone" value="<?php echo esc_attr( $s['telephone'] ); ?>" class="regular-text"></td></tr>
				<tr><th>Conservation des rendez-vous</th><td><input type="number" name="conservation_mois" value="<?php echo esc_attr( $s['conservation_mois'] ); ?>" min="1" class="small-text"> mois, puis suppression automatique</td></tr>
				<tr><th>Fermetures du magasin</th><td><textarea name="fermetures" rows="4" class="large-text" placeholder="2026-12-25&#10;2026-12-31 > 2027-01-02"><?php echo esc_textarea( $s['fermetures'] ); ?></textarea><p class="description">Une ligne par date (AAAA-MM-JJ) ou par période (date &gt; date). Aucun créneau n’est proposé ces jours-là.</p></td></tr>
			</table>

			<h2>Services</h2>
			<p class="description">Laissez le nom vide pour supprimer un service. Le dernier tableau vide sert à en ajouter un.</p>
			<table class="widefat striped" style="max-width:1000px">
				<thead><tr><th>En ligne</th><th>Nom</th><th>Durée (min)</th><th>Note affichée</th><th>Code d’adresse</th></tr></thead>
				<?php foreach ( $svcs as $k => $sv ) : ?>
					<tr>
						<td><input type="hidden" name="services[<?php echo (int) $k; ?>][id]" value="<?php echo (int) $sv['id']; ?>"><input type="hidden" name="services[<?php echo (int) $k; ?>][slug]" value="<?php echo esc_attr( $sv['slug'] ); ?>"><input type="checkbox" name="services[<?php echo (int) $k; ?>][actif]" value="1" <?php checked( ! empty( $sv['actif'] ) ); ?>></td>
						<td><input type="text" class="regular-text" name="services[<?php echo (int) $k; ?>][nom]" value="<?php echo esc_attr( $sv['nom'] ); ?>"></td>
						<td><input type="number" class="small-text" min="5" step="5" name="services[<?php echo (int) $k; ?>][duree]" value="<?php echo esc_attr( $sv['duree'] ); ?>"></td>
						<td><input type="text" class="regular-text" name="services[<?php echo (int) $k; ?>][note]" value="<?php echo esc_attr( $sv['note'] ); ?>"></td>
						<td><input type="text" class="regular-text" name="services[<?php echo (int) $k; ?>][alias]" value="<?php echo esc_attr( $sv['alias'] ); ?>" placeholder="optionnel"></td>
					</tr>
				<?php endforeach; ?>
			</table>

			<h2>Opticiens</h2>
			<p class="description">Chaque opticien a ses services et ses horaires. Horaires au format <code>09:00-12:30, 14:30-19:00</code> ; vide = ne travaille pas ce jour-là. Décochez « Réservable en ligne » pour ne pas le proposer sur le site.</p>
			<?php foreach ( $opts as $k => $o ) : ?>
				<div class="postbox" style="max-width:1000px;padding:12px 16px;margin-top:12px">
					<input type="hidden" name="opticiens[<?php echo (int) $k; ?>][id]" value="<?php echo (int) $o['id']; ?>">
					<input type="hidden" name="opticiens[<?php echo (int) $k; ?>][ics]" value="<?php echo esc_attr( $o['ics'] ); ?>">
					<p><label><strong>Nom</strong> <input type="text" name="opticiens[<?php echo (int) $k; ?>][nom]" value="<?php echo esc_attr( $o['nom'] ); ?>" class="regular-text"></label>
						&nbsp; <label><input type="checkbox" name="opticiens[<?php echo (int) $k; ?>][en_ligne]" value="1" <?php checked( ! empty( $o['en_ligne'] ) ); ?>> Réservable en ligne</label></p>
					<p><strong>Services</strong><br>
						<?php foreach ( $s['services'] as $sv ) : ?>
							<label style="display:inline-block;margin:0 14px 4px 0"><input type="checkbox" name="opticiens[<?php echo (int) $k; ?>][services][]" value="<?php echo (int) $sv['id']; ?>" <?php checked( in_array( (int) $sv['id'], array_map( 'intval', $o['services'] ), true ) ); ?>> <?php echo esc_html( $sv['nom'] ); ?></label>
						<?php endforeach; ?></p>
					<table class="form-table" style="margin:0"><?php foreach ( $jour as $d => $label ) : ?>
						<tr><th style="padding:4px 0;width:110px"><?php echo esc_html( $label ); ?></th><td style="padding:4px 0"><input type="text" class="regular-text" name="opticiens[<?php echo (int) $k; ?>][horaires][<?php echo (int) $d; ?>]" value="<?php echo esc_attr( $o['horaires'][ $d ] ?? '' ); ?>" placeholder="fermé"></td></tr>
					<?php endforeach; ?></table>
					<p><label><strong>Congés</strong> (une date ou période par ligne)<br><textarea rows="2" class="large-text" name="opticiens[<?php echo (int) $k; ?>][conges]"><?php echo esc_textarea( $o['conges'] ); ?></textarea></label></p>
					<?php if ( $o['ics'] ) : ?>
						<p class="description">Agenda de <?php echo esc_html( $o['nom'] ); ?> (à ajouter dans Google Agenda : « À partir de l’URL ») : <code><?php echo esc_html( odlp_rdv_ics_url( $o ) ); ?></code><br>Adresse secrète : ne la partager qu’avec la personne concernée. Google met à jour ce type d’agenda toutes les quelques heures.</p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<?php submit_button( 'Enregistrer' ); ?>
		</form>
	</div>
	<?php
}
