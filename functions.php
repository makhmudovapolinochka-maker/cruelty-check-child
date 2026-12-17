<?php

// Produits, fiche et recherche (type de contenu « Produit »)
require_once get_stylesheet_directory() . '/inc/produits.php';

// Compte : inscription et connexion sans plugin (bloc Shortcode [eco_compte])
require_once get_stylesheet_directory() . '/inc/compte.php';

// Sélecteur de langue FR / EN (Polylang)
require_once get_stylesheet_directory() . '/inc/langues.php';

// Chatbot « Ton assistant » (extension Eco IA) : bulle en bas à droite
require_once get_stylesheet_directory() . '/inc/chatbot.php';

// SEO : meta description depuis le champ « Extrait » de chaque page
require_once get_stylesheet_directory() . '/inc/seo.php';

// Polices : préchargement pour limiter le décalage du texte (CLS)
require_once get_stylesheet_directory() . '/inc/polices.php';

// Polices : 2 familles (Source Serif 4 + Pinyon Script) hébergées dans
// assets/fonts et déclarées dans theme.json (RGPD : rien chez Google)

// Sur le site : style.css, composants, styles de l'accueil et scripts
add_action( 'wp_enqueue_scripts', function () {
    $dossier = get_stylesheet_directory_uri();

    // Version = date de modification du fichier : dès qu'un fichier change
    // sur le serveur, le navigateur recharge la nouvelle version (pas de cache)
    $version = function ( $fichier ) {
        return (string) filemtime( get_stylesheet_directory() . '/' . $fichier );
    };

    wp_enqueue_style(
        'cruelty-check-child-style',
        get_stylesheet_uri(),
        array(),
        $version( 'style.css' )
    );

    wp_enqueue_style(
        'cruelty-check-card',
        $dossier . '/assets/css/components/card.css',
        array( 'cruelty-check-child-style' ),
        $version( 'assets/css/components/card.css' )
    );

    // Styles des sections de l'accueil : chargés seulement sur l'accueil
    if ( is_front_page() ) {
        wp_enqueue_style(
            'cruelty-check-accueil',
            $dossier . '/assets/css/accueil.css',
            array( 'cruelty-check-child-style' ),
            $version( 'assets/css/accueil.css' )
        );
    }

    // Page Guide des mentions (construite à la main dans l'éditeur)
    if ( is_page( 'guide-des-mentions' ) ) {
        wp_enqueue_style(
            'cruelty-check-guide',
            $dossier . '/assets/css/guide.css',
            array( 'cruelty-check-child-style' ),
            $version( 'assets/css/guide.css' )
        );
    }

    // Page Éco-quiz : styles, questions (quiz-donnees.js) et logique (quiz.js)
    if ( is_page( 'eco-quiz' ) ) {
        wp_enqueue_style(
            'cruelty-check-quiz',
            $dossier . '/assets/css/quiz.css',
            array( 'cruelty-check-child-style' ),
            $version( 'assets/css/quiz.css' )
        );

        wp_enqueue_script(
            'cruelty-check-quiz-donnees',
            $dossier . '/assets/js/quiz-donnees.js',
            array(),
            $version( 'assets/js/quiz-donnees.js' ),
            array( 'strategy' => 'defer', 'in_footer' => true )
        );

        wp_enqueue_script(
            'cruelty-check-quiz',
            $dossier . '/assets/js/quiz.js',
            array( 'cruelty-check-quiz-donnees' ),
            $version( 'assets/js/quiz.js' ),
            array( 'strategy' => 'defer', 'in_footer' => true )
        );

        // Dossier des icônes juste / faux de la correction
        wp_add_inline_script(
            'cruelty-check-quiz',
            'window.ecoQuizIcones = ' . wp_json_encode( $dossier . '/assets/images/criteres/' ) . ';',
            'before'
        );
    }

    // Page Connexion : styles de la page et onglets du formulaire
    if ( is_page( 'connexion' ) ) {
        wp_enqueue_style(
            'cruelty-check-connexion',
            $dossier . '/assets/css/connexion.css',
            array( 'cruelty-check-child-style' ),
            $version( 'assets/css/connexion.css' )
        );

        wp_enqueue_script(
            'cruelty-check-connexion',
            $dossier . '/assets/js/connexion.js',
            array(),
            $version( 'assets/js/connexion.js' ),
            array( 'strategy' => 'defer', 'in_footer' => true )
        );
    }

    // Pages Recherche, fiche produit et résultats : styles + suggestions
    if ( is_page( 'recherche' ) || is_singular( 'produit' ) || is_search() ) {
        wp_enqueue_style(
            'cruelty-check-recherche',
            $dossier . '/assets/css/recherche.css',
            array( 'cruelty-check-child-style' ),
            $version( 'assets/css/recherche.css' )
        );

        wp_enqueue_script(
            'cruelty-check-recherche',
            $dossier . '/assets/js/recherche.js',
            array(),
            $version( 'assets/js/recherche.js' ),
            array( 'strategy' => 'defer', 'in_footer' => true )
        );

        wp_add_inline_script(
            'cruelty-check-recherche',
            'window.ecoRecherche = ' . wp_json_encode( array(
                'accueil'  => home_url( '/' ),
                'produits' => eco_liste_produits(),
            ) ) . ';',
            'before'
        );
    }

    wp_enqueue_script(
        'cruelty-check-navigation',
        $dossier . '/assets/js/navigation.js',
        array(),
        $version( 'assets/js/navigation.js' ),
        true
    );

    // Comportements communs (apparition au défilement)
    wp_enqueue_script(
        'cruelty-check-main',
        $dossier . '/assets/js/main.js',
        array(),
        $version( 'assets/js/main.js' ),
        array( 'strategy' => 'defer', 'in_footer' => true )
    );
} );

// Dans l'éditeur Gutenberg : le composant carte, l'accueil, le guide, le quiz et la connexion
add_action( 'after_setup_theme', function () {
    add_editor_style( array(
        'assets/css/components/card.css',
        'assets/css/accueil.css',
        'assets/css/guide.css',
        'assets/css/quiz.css',
        'assets/css/connexion.css',
    ) );
} );
