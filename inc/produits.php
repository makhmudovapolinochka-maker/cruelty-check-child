<?php
/**
 * Produits Cruelty Check : type de contenu « Produit », champs de la fiche,
 * recherche WordPress limitée aux produits et blocs [eco_…] des gabarits.
 *
 * Démo pour le jury : 2 ou 3 produits suffisent.
 * Admin : menu « Produits » → Ajouter. Titre = nom du produit,
 * « Image mise en avant » = photo, boîte « Fiche Cruelty Check » = le reste.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
   1. Type de contenu « Produit » (adresse : /produit/nom-du-produit/)
   ========================================================= */
add_action( 'init', function () {
	register_post_type( 'produit', array(
		'labels'       => array(
			'name'          => 'Produits',
			'singular_name' => 'Produit',
			'add_new_item'  => 'Ajouter un produit',
			'edit_item'     => 'Modifier le produit',
			'search_items'  => 'Rechercher un produit',
			'not_found'     => 'Aucun produit',
		),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'produit' ),
		'menu_icon'    => 'dashicons-search',
		'supports'     => array( 'title', 'thumbnail' ),
		'show_in_rest' => true,
	) );
} );


/* =========================================================
   2. Champs de la fiche (boîte dans l'écran d'édition du produit)
   ========================================================= */

// Liste des champs : clé => libellé et choix possibles
function eco_champs_produit() {
	return array(
		'eco_marque'           => array( 'label' => 'Marque (ex. NYX PROFESSIONAL MAKEUP)' ),
		'eco_categorie'        => array( 'label' => 'Catégorie (ex. Blush)' ),
		'eco_cruelty'          => array( 'label' => 'Cruelty-free', 'choix' => array( 'oui' => 'Oui', 'non' => 'Non' ) ),
		'eco_cruelty_label'    => array( 'label' => 'Label cruelty-free (ex. Leaping Bunny, vide si aucun)' ),
		'eco_vegan'            => array( 'label' => 'Vegan', 'choix' => array( 'oui' => 'Oui', 'non' => 'Non' ) ),
		'eco_vegan_label'      => array( 'label' => 'Label vegan (ex. Vegan Society, vide si aucun)' ),
		'eco_emballage'        => array( 'label' => 'Emballage', 'choix' => array( 'responsable' => 'Responsable', 'partiel' => 'Partiellement responsable', 'non' => 'Non responsable' ) ),
		'eco_emballage_detail' => array( 'label' => 'Détail emballage (vide = texte par défaut)' ),
		'eco_recharge'         => array( 'label' => 'Recharge', 'choix' => array( 'oui' => 'Disponible', 'non' => 'Indisponible' ) ),
		'eco_source_nom'       => array( 'label' => 'Source : nom (ex. NYX)' ),
		'eco_source_url'       => array( 'label' => 'Source : adresse web', 'type' => 'url' ),
	);
}

add_action( 'add_meta_boxes_produit', function () {
	add_meta_box( 'eco-fiche', 'Fiche Cruelty Check', 'eco_afficher_boite_fiche', 'produit', 'normal', 'high' );
} );

function eco_afficher_boite_fiche( $post ) {
	wp_nonce_field( 'eco_fiche', 'eco_fiche_nonce' );
	echo '<table class="form-table"><tbody>';
	foreach ( eco_champs_produit() as $cle => $champ ) {
		$valeur = get_post_meta( $post->ID, $cle, true );
		echo '<tr><th><label for="' . esc_attr( $cle ) . '">' . esc_html( $champ['label'] ) . '</label></th><td>';
		if ( isset( $champ['choix'] ) ) {
			echo '<select id="' . esc_attr( $cle ) . '" name="' . esc_attr( $cle ) . '">';
			foreach ( $champ['choix'] as $code => $texte ) {
				echo '<option value="' . esc_attr( $code ) . '"' . selected( $valeur, $code, false ) . '>' . esc_html( $texte ) . '</option>';
			}
			echo '</select>';
		} else {
			$type = isset( $champ['type'] ) ? $champ['type'] : 'text';
			echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="' . esc_attr( $cle ) . '" name="' . esc_attr( $cle ) . '" value="' . esc_attr( $valeur ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post_produit', function ( $post_id ) {
	// wp_update_post() plus bas relance ce même crochet : on l'ignore
	static $en_cours = false;
	if ( $en_cours ) {
		return;
	}
	if ( ! isset( $_POST['eco_fiche_nonce'] ) || ! wp_verify_nonce( $_POST['eco_fiche_nonce'], 'eco_fiche' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( eco_champs_produit() as $cle => $champ ) {
		if ( ! isset( $_POST[ $cle ] ) ) {
			continue;
		}
		$valeur = wp_unslash( $_POST[ $cle ] );
		if ( isset( $champ['choix'] ) ) {
			$valeur = array_key_exists( $valeur, $champ['choix'] ) ? $valeur : array_key_first( $champ['choix'] );
		} elseif ( isset( $champ['type'] ) && 'url' === $champ['type'] ) {
			$valeur = esc_url_raw( $valeur );
		} else {
			$valeur = sanitize_text_field( $valeur );
		}
		update_post_meta( $post_id, $cle, $valeur );
	}

	// La recherche WordPress lit le titre et l'extrait : on copie la marque
	// et la catégorie dans l'extrait (invisible sur le site) pour que
	// « NYX » ou « blush » trouvent aussi le produit.
	$en_cours = true;
	wp_update_post( array(
		'ID'           => $post_id,
		'post_excerpt' => get_post_meta( $post_id, 'eco_marque', true ) . ' ' . get_post_meta( $post_id, 'eco_categorie', true ),
	) );
	$en_cours = false;
} );


/* =========================================================
   3. Recherche : seulement les produits, et un seul résultat
      → on ouvre directement sa fiche
   ========================================================= */
add_action( 'pre_get_posts', function ( $requete ) {
	if ( ! is_admin() && $requete->is_main_query() && $requete->is_search() ) {
		$requete->set( 'post_type', 'produit' );
		$requete->set( 'posts_per_page', 12 );
	}
} );

add_action( 'template_redirect', function () {
	global $wp_query;
	if ( is_search() && 1 === (int) $wp_query->found_posts ) {
		wp_safe_redirect( get_permalink( $wp_query->posts[0]->ID ) );
		exit;
	}
} );


/* =========================================================
   4. Données pour les suggestions (recherche.js)
   ========================================================= */
function eco_liste_produits() {
	$produits = array();
	foreach ( get_posts( array( 'post_type' => 'produit', 'numberposts' => 20, 'orderby' => 'title', 'order' => 'ASC' ) ) as $produit ) {
		$produits[] = array(
			'nom'    => get_the_title( $produit ),
			'marque' => get_post_meta( $produit->ID, 'eco_marque', true ),
			'lien'   => get_permalink( $produit ),
		);
	}
	return $produits;
}


/* =========================================================
   5. Blocs des gabarits (codes courts dans templates/*.html)
   Le HTML est écrit sur une ligne : le bloc « Code court »
   ajouterait sinon des <p> et des <br>.
   ========================================================= */
function eco_compacter( $html ) {
	$html = preg_replace( '/>\s+</', '><', $html );
	return trim( preg_replace( '/\s+/', ' ', $html ) );
}

// Icônes dessinées en SVG (décoratives : aria-hidden)
function eco_icone_loupe() {
	return '<svg class="eco-recherche__loupe" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M15.5 15.5 20 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
}

function eco_icone_fleche() {
	return '<svg class="eco-recherche__fleche" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M7.5 12h8M12.5 8.5 16 12l-3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

/**
 * [eco_recherche titre="h1"] : titre, barre de recherche, recherches populaires.
 * titre="p" sur la fiche produit (le H1 de la page est alors le nom du produit).
 */
add_shortcode( 'eco_recherche', function ( $attributs ) {
	$attributs = shortcode_atts( array( 'titre' => 'h1' ), $attributs );
	$balise    = in_array( $attributs['titre'], array( 'h1', 'h2', 'p' ), true ) ? $attributs['titre'] : 'h1';

	ob_start();
	?>
	<section class="eco-recherche" aria-labelledby="eco-recherche-titre">
		<<?php echo $balise; ?> id="eco-recherche-titre" class="eco-recherche__titre">Découvre quels produits sont <span class="eco-recherche__script">cruelty free</span></<?php echo $balise; ?>>
		<form class="eco-recherche__form" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<div class="eco-recherche__barre">
				<?php echo eco_icone_loupe(); ?>
				<label for="eco-recherche-champ" class="eco-visuellement-cache">Rechercher une marque ou un produit</label>
				<input id="eco-recherche-champ" class="eco-recherche__champ" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Rechercher une marque ou un produit…" required autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="eco-recherche-suggestions">
				<button type="submit" class="eco-recherche__bouton"><span class="eco-recherche__bouton-texte">Rechercher</span><?php echo eco_icone_fleche(); ?></button>
			</div>
			<ul id="eco-recherche-suggestions" class="eco-recherche__suggestions" role="listbox" aria-label="Suggestions" hidden></ul>
		</form>
		<?php $produits = eco_liste_produits(); ?>
		<?php if ( $produits ) : ?>
			<div class="eco-recherche__populaires">
				<p class="eco-recherche__populaires-titre">Recherches populaires :</p>
				<ul class="eco-recherche__chips">
					<?php foreach ( array_slice( $produits, 0, 5 ) as $produit ) : ?>
						<li><a class="eco-chip" href="<?php echo esc_url( $produit['lien'] ); ?>"><?php echo esc_html( $produit['nom'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</section>
	<?php
	return eco_compacter( ob_get_clean() );
} );

// Textes des critères selon la réponse (contenus Figma)
function eco_critere( $type, $valeur, $post_id ) {
	$label = '';
	switch ( $type ) {
		case 'cruelty':
			$label = get_post_meta( $post_id, 'eco_cruelty_label', true );
			return 'oui' === $valeur
				? array( 'ok' => true, 'icone' => 'critere-oui', 'titre' => 'Cruelty-free', 'texte' => 'Ni le produit ni ses ingrédients ne sont testés sur les animaux.', 'label' => $label ? $label : 'Aucun label', 'ancre' => 'cruelty-free' )
				: array( 'ok' => false, 'icone' => 'critere-non', 'titre' => 'Pas cruelty-free', 'texte' => 'La marque ne garantit pas l’absence de tests sur les animaux, pour ce produit ou ses ingrédients.', 'label' => $label ? $label : 'Aucun label reconnu', 'ancre' => 'cruelty-free' );
		case 'vegan':
			$label = get_post_meta( $post_id, 'eco_vegan_label', true );
			return 'oui' === $valeur
				? array( 'ok' => true, 'icone' => 'critere-oui', 'titre' => 'Vegan', 'texte' => 'Aucun ingrédient d’origine animale.', 'label' => $label ? $label : 'Aucun label', 'ancre' => 'vegan' )
				: array( 'ok' => false, 'icone' => 'critere-non', 'titre' => 'Non vegan', 'texte' => 'Ce produit contient au moins un ingrédient d’origine animale (par exemple de la cire d’abeille, du carmin ou de la lanoline).', 'label' => $label ? $label : 'Aucun label vegan', 'ancre' => 'vegan' );
		case 'emballage':
			$detail = get_post_meta( $post_id, 'eco_emballage_detail', true );
			$textes = array(
				'responsable' => array( true, 'emballage-responsable', 'Emballage responsable', 'Entièrement recyclable ou réutilisable : flacon en verre, étui en carton, sans plastique superflu.' ),
				'partiel'     => array( false, 'emballage-partiel', 'Emballage partiellement responsable', 'Une partie de l’emballage seulement est recyclable.' ),
				'non'         => array( false, 'emballage-non', 'Emballage non responsable', 'Emballage difficile à recycler : plastique mélangé à d’autres matériaux, impossible à trier.' ),
			);
			$t = isset( $textes[ $valeur ] ) ? $textes[ $valeur ] : $textes['non'];
			return array( 'ok' => $t[0], 'icone' => $t[1], 'titre' => $t[2], 'texte' => $detail ? $detail : $t[3], 'label' => '', 'ancre' => 'emballage' );
		default: // recharge
			return 'oui' === $valeur
				? array( 'ok' => true, 'icone' => 'recharge-oui', 'titre' => 'Recharge disponible', 'texte' => 'Ce produit existe en version rechargeable.', 'label' => '', 'ancre' => '' )
				: array( 'ok' => false, 'icone' => 'recharge-non', 'titre' => 'Recharge indisponible', 'texte' => 'Aucune recharge n’est proposée pour ce produit pour le moment.', 'label' => '', 'ancre' => '' );
	}
}

/**
 * [eco_fiche_produit] : la fiche du produit affiché (gabarit single-produit).
 */
add_shortcode( 'eco_fiche_produit', function () {
	$id = get_the_ID();
	if ( ! $id || 'produit' !== get_post_type( $id ) ) {
		return '';
	}

	$criteres = array();
	foreach ( array( 'cruelty', 'vegan', 'emballage', 'recharge' ) as $type ) {
		$criteres[] = eco_critere( $type, get_post_meta( $id, 'eco_' . $type, true ), $id );
	}
	$respectes  = count( array_filter( wp_list_pluck( $criteres, 'ok' ) ) );
	$source_nom = get_post_meta( $id, 'eco_source_nom', true );
	$source_url = get_post_meta( $id, 'eco_source_url', true );
	$images     = get_stylesheet_directory_uri() . '/assets/images/criteres/';

	ob_start();
	?>
	<section class="eco-fiche" aria-labelledby="eco-fiche-nom">
		<div class="eco-fiche__produit">
			<?php if ( has_post_thumbnail( $id ) ) : ?>
				<figure class="eco-fiche__photo"><?php echo get_the_post_thumbnail( $id, 'large', array( 'alt' => get_the_title( $id ) ) ); ?></figure>
			<?php endif; ?>
			<div class="eco-fiche__texte">
				<h1 id="eco-fiche-nom" class="eco-fiche__nom"><?php echo esc_html( get_the_title( $id ) ); ?></h1>
				<div class="eco-fiche__infos">
					<p class="eco-fiche__info eco-fiche__info--marque"><span class="eco-fiche__etiquette">Marque</span><span class="eco-fiche__valeur"><?php echo esc_html( get_post_meta( $id, 'eco_marque', true ) ); ?></span></p>
					<p class="eco-fiche__info eco-fiche__info--categorie"><span class="eco-fiche__etiquette">Catégorie</span><span class="eco-fiche__valeur"><?php echo esc_html( get_post_meta( $id, 'eco_categorie', true ) ); ?></span></p>
				</div>
			</div>
		</div>

		<div class="eco-fiche__resume">
			<p class="eco-fiche__badge">En résumé : <?php echo (int) $respectes; ?> critères sur 4 respectés</p>
			<ul class="eco-fiche__criteres">
				<?php foreach ( $criteres as $critere ) : ?>
					<li class="eco-critere <?php echo $critere['ok'] ? 'eco-critere--ok' : 'eco-critere--non'; ?>">
						<img class="eco-critere__icone" src="<?php echo esc_url( $images . $critere['icone'] . '.svg' ); ?>" alt="" width="48" height="48">
						<div class="eco-critere__texte">
							<h2 class="eco-critere__titre"><?php echo esc_html( $critere['titre'] ); ?></h2>
							<p class="eco-critere__description"><?php echo esc_html( $critere['texte'] ); ?>
								<?php if ( $critere['label'] ) : ?>
									<br><span class="eco-critere__label">Label :&nbsp;</span><em><?php echo esc_html( $critere['label'] ); ?></em>
								<?php endif; ?>
							</p>
							<?php if ( $critere['ancre'] ) : ?>
								<a class="eco-critere__lien" href="<?php echo esc_url( home_url( '/?pagename=guide-des-mentions#' . $critere['ancre'] ) ); ?>">Qu’est-ce que ça veut dire ?</a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $source_nom ) : ?>
				<p class="eco-fiche__source">Source : <?php echo $source_url ? '<a href="' . esc_url( $source_url ) . '" rel="noopener" target="_blank">' . esc_html( $source_nom ) . '<span class="eco-visuellement-cache"> (nouvel onglet)</span></a>' : esc_html( $source_nom ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return eco_compacter( ob_get_clean() );
} );

/**
 * [eco_resultats] : liste des produits trouvés (gabarit search),
 * ou message « aucun résultat ».
 */
add_shortcode( 'eco_resultats', function () {
	global $wp_query;
	ob_start();
	?>
	<section class="eco-resultats" aria-labelledby="eco-resultats-titre">
		<?php if ( have_posts() ) : ?>
			<h2 id="eco-resultats-titre" class="eco-resultats__titre"><?php echo (int) $wp_query->found_posts; ?> produits pour « <?php echo esc_html( get_search_query() ); ?> »</h2>
			<ul class="eco-resultats__liste">
				<?php while ( have_posts() ) : the_post(); ?>
					<li class="eco-resultat">
						<a class="eco-resultat__lien" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium', array( 'class' => 'eco-resultat__photo', 'alt' => '' ) ); ?>
							<?php endif; ?>
							<span class="eco-resultat__marque"><?php echo esc_html( get_post_meta( get_the_ID(), 'eco_marque', true ) ); ?></span>
							<span class="eco-resultat__nom"><?php the_title(); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
		<?php elseif ( '' === trim( get_search_query() ) ) : ?>
			<h2 id="eco-resultats-titre" class="eco-resultats__titre">Tape le nom d’une marque ou d’un produit</h2>
			<p class="eco-resultats__aide">Par exemple une marque de maquillage, ou choisis une recherche populaire ci-dessus.</p>
		<?php else : ?>
			<h2 id="eco-resultats-titre" class="eco-resultats__titre">Aucun produit trouvé pour « <?php echo esc_html( get_search_query() ); ?> »</h2>
			<p class="eco-resultats__aide">Essaie avec le nom d’une marque ou d’un produit, ou choisis une recherche populaire ci-dessus.</p>
		<?php endif; ?>
	</section>
	<?php
	wp_reset_postdata();
	return eco_compacter( ob_get_clean() );
} );
