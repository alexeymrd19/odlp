<?php
/**
 * Message quand aucune marque n'est encore publiée.
 *
 * @package odlp
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="empty-state">
	<p>Les marques arrivent très bientôt sur le site. Passez nous voir en magasin pour découvrir la collection.</p>
	<?php if ( current_user_can( 'manage_options' ) ) : ?>
		<p class="admin-hint">Visible par les administrateurs seulement : aucune marque publiée. Complétez <code>inc/data/marques.csv</code> dans le thème puis lancez Outils › Optique de la Place › Importer les marques, ou ajoutez-les dans Marques › Ajouter.</p>
	<?php endif; ?>
</div>
