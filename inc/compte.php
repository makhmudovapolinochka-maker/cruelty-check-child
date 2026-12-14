<?php
/**
 * Compte Cruelty Check : inscription et connexion, sans plugin.
 *
 * Page « connexion » (slug connexion) : un bloc Shortcode [eco_compte]
 * affiche la carte avec les onglets « Créer un compte / Se connecter ».
 * Les formulaires sont envoyés à admin-post.php puis on revient sur la page.
 *
 * Sécurité : nonce sur chaque formulaire, données nettoyées, mot de passe
 * jamais renvoyé dans l'adresse, rôle forcé à « abonné ».
 * RGPD : case de consentement obligatoire et décochée par défaut,
 * date du consentement et choix newsletter gardés dans le profil.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
   1. Outils
   ========================================================= */

// Adresse de la page connexion, avec des paramètres éventuels
function eco_compte_url( $parametres = array() ) {
	return add_query_arg( $parametres, home_url( '/?pagename=connexion' ) ) . '#compte';
}

// Textes des erreurs (code dans l'adresse → message affiché)
function eco_compte_erreurs() {
	return array(
		'session'     => array( '', 'La page a expiré. Recharge-la et réessaie.' ),
		'fermee'      => array( '', 'Les inscriptions sont fermées pour le moment.' ),
		'pseudo'      => array( 'eco-pseudo', 'Choisis un pseudo de 3 caractères minimum (lettres, chiffres, tiret ou tiret bas).' ),
		'pseudo-pris' => array( 'eco-pseudo', 'Ce pseudo est déjà pris. Essaie-en un autre.' ),
		'email'       => array( 'eco-email', "Cette adresse e-mail n'est pas valide." ),
		'email-pris'  => array( 'eco-email', 'Un compte existe déjà avec cette adresse. Connecte-toi.' ),
		'mdp'         => array( 'eco-mdp', 'Le mot de passe doit contenir au moins 8 caractères.' ),
		'rgpd'        => array( 'eco-rgpd', 'Accepte la politique de confidentialité pour créer ton compte.' ),
		'creation'    => array( '', "Le compte n'a pas pu être créé. Réessaie plus tard." ),
		'connexion'   => array( 'eco-connexion-email', 'Adresse e-mail ou mot de passe incorrect.' ),
	);
}

// Retour vers la page avec une erreur, puis arrêt
function eco_compte_retour_erreur( $onglet, $code ) {
	wp_safe_redirect( eco_compte_url( array(
		'onglet' => $onglet,
		'erreur' => $code,
	) ) );
	exit;
}

// La barre d'administration reste réservée à l'équipe (pas aux abonnés)
add_filter( 'show_admin_bar', function ( $afficher ) {
	return current_user_can( 'edit_posts' ) ? $afficher : false;
} );


/* =========================================================
   2. Traitement : créer un compte
   ========================================================= */
add_action( 'admin_post_nopriv_eco_inscription', 'eco_compte_inscription' );
add_action( 'admin_post_eco_inscription', 'eco_compte_inscription' );

function eco_compte_inscription() {
	$nonce = isset( $_POST['eco_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['eco_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'eco_inscription' ) ) {
		eco_compte_retour_erreur( 'inscription', 'session' );
	}

	// Réglages → Général → « Tout le monde peut s'enregistrer »
	if ( ! get_option( 'users_can_register' ) ) {
		eco_compte_retour_erreur( 'inscription', 'fermee' );
	}

	$pseudo = isset( $_POST['pseudo'] ) ? sanitize_user( wp_unslash( $_POST['pseudo'] ), true ) : '';
	$email  = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$mdp    = isset( $_POST['mot_de_passe'] ) ? (string) wp_unslash( $_POST['mot_de_passe'] ) : '';

	if ( strlen( $pseudo ) < 3 || ! validate_username( $pseudo ) ) {
		eco_compte_retour_erreur( 'inscription', 'pseudo' );
	}
	if ( username_exists( $pseudo ) ) {
		eco_compte_retour_erreur( 'inscription', 'pseudo-pris' );
	}
	if ( ! is_email( $email ) ) {
		eco_compte_retour_erreur( 'inscription', 'email' );
	}
	if ( email_exists( $email ) ) {
		eco_compte_retour_erreur( 'inscription', 'email-pris' );
	}
	if ( strlen( $mdp ) < 8 ) {
		eco_compte_retour_erreur( 'inscription', 'mdp' );
	}
	if ( empty( $_POST['rgpd'] ) ) {
		eco_compte_retour_erreur( 'inscription', 'rgpd' );
	}

	$id = wp_insert_user( array(
		'user_login'   => $pseudo,
		'user_email'   => $email,
		'user_pass'    => $mdp,
		'display_name' => $pseudo,
		'nickname'     => $pseudo,
		'role'         => 'subscriber',
	) );

	if ( is_wp_error( $id ) ) {
		eco_compte_retour_erreur( 'inscription', 'creation' );
	}

	// Choix newsletter et preuve du consentement (RGPD)
	update_user_meta( $id, 'eco_newsletter', empty( $_POST['newsletter'] ) ? '0' : '1' );
	update_user_meta( $id, 'eco_consentement_date', current_time( 'mysql' ) );

	// Connexion directe après l'inscription
	wp_set_current_user( $id );
	wp_set_auth_cookie( $id, false, is_ssl() );

	wp_safe_redirect( eco_compte_url( array( 'compte' => 'cree' ) ) );
	exit;
}


/* =========================================================
   3. Traitement : se connecter (avec l'adresse e-mail)
   ========================================================= */
add_action( 'admin_post_nopriv_eco_connexion', 'eco_compte_connexion' );
add_action( 'admin_post_eco_connexion', 'eco_compte_connexion' );

function eco_compte_connexion() {
	$nonce = isset( $_POST['eco_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['eco_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'eco_connexion' ) ) {
		eco_compte_retour_erreur( 'connexion', 'session' );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$mdp   = isset( $_POST['mot_de_passe'] ) ? (string) wp_unslash( $_POST['mot_de_passe'] ) : '';

	// WordPress accepte l'adresse e-mail comme identifiant
	$utilisateur = wp_signon( array(
		'user_login'    => $email,
		'user_password' => $mdp,
		'remember'      => false,
	), is_ssl() );

	if ( is_wp_error( $utilisateur ) ) {
		eco_compte_retour_erreur( 'connexion', 'connexion' );
	}

	wp_safe_redirect( eco_compte_url( array( 'compte' => 'connecte' ) ) );
	exit;
}


/* =========================================================
   4. Affichage : bloc Shortcode [eco_compte]
   Sans JavaScript, les onglets sont de simples liens (?onglet=…).
   Avec JavaScript (connexion.js), ils deviennent de vrais onglets.
   ========================================================= */
add_shortcode( 'eco_compte', 'eco_compte_affichage' );

function eco_compte_affichage() {
	$dossier = get_stylesheet_directory();
	$url     = get_stylesheet_directory_uri();

	// Lapin qui dépasse de la carte (desktop), seulement si l'image existe
	$lapin = '';
	if ( file_exists( $dossier . '/assets/images/connexion/lapin.webp' ) ) {
		$lapin = '<img class="eco-compte__lapin" src="' . esc_url( $url . '/assets/images/connexion/lapin.webp' ) . '" alt="" width="132" height="132" loading="lazy">';
	}

	// Déjà connecté : carte de confirmation
	if ( is_user_logged_in() ) {
		return eco_compte_confirmation( $lapin );
	}

	$onglet = ( isset( $_GET['onglet'] ) && 'connexion' === $_GET['onglet'] ) ? 'connexion' : 'inscription';

	// Erreur éventuelle renvoyée par le traitement
	$erreurs = eco_compte_erreurs();
	$code    = isset( $_GET['erreur'] ) ? sanitize_key( wp_unslash( $_GET['erreur'] ) ) : '';
	$erreur  = isset( $erreurs[ $code ] ) ? $erreurs[ $code ] : null;
	$champ   = $erreur ? $erreur[0] : '';

	$message = function ( $panneau ) use ( $erreur, $onglet ) {
		if ( ! $erreur || $panneau !== $onglet ) {
			return '';
		}
		return '<p class="eco-compte__message" id="eco-erreur-' . esc_attr( $panneau ) . '" role="alert">' . esc_html( $erreur[1] ) . '</p>';
	};

	// Attributs d'un champ en erreur (lu par les lecteurs d'écran)
	$invalide = function ( $id, $panneau ) use ( $champ, $onglet ) {
		if ( $id !== $champ || $panneau !== $onglet ) {
			return '';
		}
		return ' aria-invalid="true" aria-describedby="eco-erreur-' . esc_attr( $panneau ) . '"';
	};

	$action   = esc_url( admin_url( 'admin-post.php' ) );
	$lien_rgpd = get_privacy_policy_url();
	$texte_rgpd = $lien_rgpd
		? 'la <a href="' . esc_url( $lien_rgpd ) . '">politique de confidentialité</a>'
		: 'la politique de confidentialité';

	ob_start();
	?>
<div class="eco-compte" id="compte" data-onglet="<?php echo esc_attr( $onglet ); ?>"><?php echo $lapin; // déjà échappé ?>
<div class="eco-compte__onglets">
<a class="eco-compte__onglet" id="onglet-inscription" href="<?php echo esc_url( eco_compte_url( array( 'onglet' => 'inscription' ) ) ); ?>" data-panneau="panneau-inscription"<?php echo 'inscription' === $onglet ? ' aria-current="true"' : ''; ?>>Créer un compte</a>
<a class="eco-compte__onglet" id="onglet-connexion" href="<?php echo esc_url( eco_compte_url( array( 'onglet' => 'connexion' ) ) ); ?>" data-panneau="panneau-connexion"<?php echo 'connexion' === $onglet ? ' aria-current="true"' : ''; ?>>Se connecter</a>
</div>
<div class="eco-compte__panneau" id="panneau-inscription"<?php echo 'inscription' === $onglet ? '' : ' hidden'; ?>>
<?php echo $message( 'inscription' ); ?>
<form class="eco-compte__formulaire" method="post" action="<?php echo $action; ?>">
<input type="hidden" name="action" value="eco_inscription">
<?php wp_nonce_field( 'eco_inscription', 'eco_nonce', false ); ?>
<div class="eco-compte__champs">
<p class="eco-compte__champ"><label for="eco-pseudo">Pseudo</label><input id="eco-pseudo" name="pseudo" type="text" autocomplete="nickname" required minlength="3" maxlength="60"<?php echo $invalide( 'eco-pseudo', 'inscription' ); ?>></p>
<p class="eco-compte__champ"><label for="eco-email">Adresse e-mail</label><input id="eco-email" name="email" type="email" autocomplete="email" required<?php echo $invalide( 'eco-email', 'inscription' ); ?>></p>
<p class="eco-compte__champ"><label for="eco-mdp">Mot de passe</label><input id="eco-mdp" name="mot_de_passe" type="password" autocomplete="new-password" required minlength="8"<?php echo $invalide( 'eco-mdp', 'inscription' ) ?: ' aria-describedby="eco-mdp-aide"'; ?>><span class="eco-compte__aide" id="eco-mdp-aide">8 caractères minimum</span></p>
</div>
<div class="eco-compte__cases">
<p class="eco-compte__case"><input id="eco-newsletter" name="newsletter" type="checkbox" value="1"><label for="eco-newsletter">M'inscrire à la Newsletter</label></p>
<p class="eco-compte__case"><input id="eco-rgpd" name="rgpd" type="checkbox" value="1" required<?php echo $invalide( 'eco-rgpd', 'inscription' ); ?>><label for="eco-rgpd">J'accepte <?php echo $texte_rgpd; // déjà échappé ?>*</label></p>
</div>
<button class="eco-compte__bouton" type="submit">Créer mon compte</button>
</form>
</div>
<div class="eco-compte__panneau" id="panneau-connexion"<?php echo 'connexion' === $onglet ? '' : ' hidden'; ?>>
<?php echo $message( 'connexion' ); ?>
<form class="eco-compte__formulaire" method="post" action="<?php echo $action; ?>">
<input type="hidden" name="action" value="eco_connexion">
<?php wp_nonce_field( 'eco_connexion', 'eco_nonce', false ); ?>
<div class="eco-compte__champs">
<p class="eco-compte__champ"><label for="eco-connexion-email">Adresse e-mail</label><input id="eco-connexion-email" name="email" type="email" autocomplete="email" required<?php echo $invalide( 'eco-connexion-email', 'connexion' ); ?>></p>
<p class="eco-compte__champ"><label for="eco-connexion-mdp">Mot de passe</label><input id="eco-connexion-mdp" name="mot_de_passe" type="password" autocomplete="current-password" required><a class="eco-compte__oubli" href="<?php echo esc_url( wp_lostpassword_url( eco_compte_url( array( 'onglet' => 'connexion' ) ) ) ); ?>">Mot de passe oublié ?</a></p>
</div>
<button class="eco-compte__bouton" type="submit">Se connecter</button>
</form>
</div>
</div>
	<?php
	// Une seule ligne : évite que WordPress ajoute des <p> ou <br> au milieu
	return str_replace( array( "\r", "\n", "\t" ), '', ob_get_clean() );
}

// Carte « compte créé » ou « déjà connecté »
function eco_compte_confirmation( $lapin ) {
	$utilisateur = wp_get_current_user();
	$etat        = isset( $_GET['compte'] ) ? sanitize_key( wp_unslash( $_GET['compte'] ) ) : '';

	if ( 'cree' === $etat ) {
		$titre = 'Ton compte est créé, bienvenue ' . $utilisateur->display_name . ' !';
	} elseif ( 'connecte' === $etat ) {
		$titre = 'Te revoilà, ' . $utilisateur->display_name . ' !';
	} else {
		$titre = 'Tu es connecté·e en tant que ' . $utilisateur->display_name . '.';
	}

	$icone = '<span class="eco-compte__valide" aria-hidden="true"><svg viewBox="0 0 24 24" width="32" height="32"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';

	return '<div class="eco-compte eco-compte--confirmation" id="compte">' . $lapin . $icone
		. '<p class="eco-compte__titre" role="status">' . esc_html( $titre ) . '</p>'
		. '<p class="eco-compte__texte">Tu peux faire le quiz ou vérifier un produit quand tu veux.</p>'
		. '<p class="eco-compte__liens"><a class="eco-compte__bouton" href="' . esc_url( home_url( '/?pagename=eco-quiz' ) ) . '">Faire le quiz</a>'
		. '<a class="eco-compte__deconnexion" href="' . esc_url( wp_logout_url( home_url( '/?pagename=connexion' ) ) ) . '">Se déconnecter</a></p>'
		. '</div>';
}
