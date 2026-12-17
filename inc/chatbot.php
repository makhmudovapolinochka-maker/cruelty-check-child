<?php
/**
 * Chatbot « Ton assistant » : bulle en bas à droite sur toutes les pages.
 *
 * L'extension Eco IA (cours Déploiement IA) fournit le chatbot avec le code
 * court [eco_ia_chatbot] : FAQ, appel à l'IA, mention de transparence.
 * Le thème le place dans un panneau qui s'ouvre depuis une bulle
 * (maquettes Figma « Les états du chatbot »).
 * Pas sur la page « Chatbot » elle-même : le chatbot y est déjà affiché.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Le chatbot flottant est-il affiché sur cette page ?
 *
 * @return bool
 */
function eco_chatbot_actif() {
	return function_exists( 'eco_ia_eq_chatbot_pret' )
		&& eco_ia_eq_chatbot_pret()
		&& ! is_page( 'chatbot' );
}

// Styles et script du panneau (le CSS et le JS du chatbot viennent de l'extension)
add_action( 'wp_enqueue_scripts', function () {
	if ( ! eco_chatbot_actif() ) {
		return;
	}
	$dossier = get_stylesheet_directory_uri();
	$chemin  = get_stylesheet_directory();

	wp_enqueue_style(
		'cruelty-check-chatbot',
		$dossier . '/assets/css/chatbot.css',
		array(),
		(string) filemtime( $chemin . '/assets/css/chatbot.css' )
	);
	wp_enqueue_script(
		'cruelty-check-chatbot',
		$dossier . '/assets/js/chatbot.js',
		array(),
		(string) filemtime( $chemin . '/assets/js/chatbot.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
} );

// Bulle + panneau, en bas de chaque page (priorité 5 : avant l'impression des scripts)
add_action( 'wp_footer', function () {
	if ( ! eco_chatbot_actif() ) {
		return;
	}

	// Texte de la bulle = « Titre du chatbot » dans Réglages › Eco IA
	$titre = '';
	if ( function_exists( 'eco_ia_eq_chatbot_reglages' ) ) {
		$reglages = eco_ia_eq_chatbot_reglages();
		$titre    = isset( $reglages['titre'] ) ? (string) $reglages['titre'] : '';
	}
	if ( '' === $titre ) {
		$titre = 'Une question ?';
	}
	?>
	<div class="eco-chat" data-eco-chat>
		<button type="button" class="eco-chat__bulle" aria-expanded="false" aria-controls="eco-chat-panneau">
			<?php echo esc_html( $titre ); ?>
		</button>

		<section id="eco-chat-panneau" class="eco-chat__panneau" role="dialog" aria-labelledby="eco-chat-nom" hidden>
			<header class="eco-chat__entete">
				<div>
					<p class="eco-chat__nom" id="eco-chat-nom">Ton assistant</p>
					<p class="eco-chat__sous-titre">Répond à partir des fiches du site</p>
				</div>
				<button type="button" class="eco-chat__fermer" aria-label="Fermer le chatbot">
					<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				</button>
			</header>
			<div class="eco-chat__corps">
				<?php echo do_shortcode( '[eco_ia_chatbot]' ); ?>
			</div>
		</section>
	</div>
	<?php
}, 5 );

/**
 * Textes du chatbot écrits dans le code de l'extension (pas dans Réglages › Eco IA).
 * On les remplace par ceux de notre document (Feuilles-Equipe-04), juste avant
 * le script de l'extension. Vaut pour la bulle ET pour la page « Chatbot ».
 */
add_action( 'wp_footer', function () {
	if ( ! wp_script_is( 'eco-ia-ecologis', 'enqueued' ) ) {
		return;
	}
	$messages = array(
		// Question avec un e-mail, un téléphone ou un lien
		'donnee_perso' => 'Oh... pourriez-vous retirer votre e-mail, tél, nom, je ne veux que savoir si vous êtes un consommateur de make-up responsable.',
	);
	wp_add_inline_script(
		'eco-ia-ecologis',
		'if (window.ECOLOGIS && ECOLOGIS.textes && ECOLOGIS.textes.chatbot) {'
			. 'Object.assign(ECOLOGIS.textes.chatbot.messages, ' . wp_json_encode( $messages ) . ');'
			. '}',
		'before'
	);
}, 15 );
