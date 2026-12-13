<?php

// Produits, fiche et recherche (type de contenu « Produit »)
require_once get_stylesheet_directory() . '/inc/produits.php';

define(
    'CRUELTY_CHECK_FONTS',
    'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Source+Serif+4:ital,wght@0,400;0,700;1,400&family=Pinyon+Script&display=swap'
);

// Sur le site : polices, style.css, composants, styles de l'accueil et scripts
add_action( 'wp_enqueue_scripts', function () {
    $dossier = get_stylesheet_directory_uri();

    // Version = date de modification du fichier : dès qu'un fichier change
    // sur le serveur, le navigateur recharge la nouvelle version (pas de cache)
    $version = function ( $fichier ) {
        return (string) filemtime( get_stylesheet_directory() . '/' . $fichier );
    };

    wp_enqueue_style( 'cruelty-check-fonts', CRUELTY_CHECK_FONTS, array(), null );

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

// Dans l'éditeur Gutenberg : les mêmes polices, le composant carte et l'accueil
add_action( 'after_setup_theme', function () {
    add_editor_style( array(
        CRUELTY_CHECK_FONTS,
        'assets/css/components/card.css',
        'assets/css/accueil.css',
    ) );
} );
