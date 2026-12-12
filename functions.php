<?php

define(
    'CRUELTY_CHECK_FONTS',
    'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Source+Serif+4:ital,wght@0,400;0,700;1,400&family=Pinyon+Script&display=swap'
);

// Sur le site : polices, style.css, composants, styles de l'accueil et scripts
add_action( 'wp_enqueue_scripts', function () {
    $version = wp_get_theme()->get( 'Version' );
    $dossier = get_stylesheet_directory_uri();

    wp_enqueue_style( 'cruelty-check-fonts', CRUELTY_CHECK_FONTS, array(), null );

    wp_enqueue_style(
        'cruelty-check-child-style',
        get_stylesheet_uri(),
        array(),
        $version
    );

    wp_enqueue_style(
        'cruelty-check-card',
        $dossier . '/assets/css/components/card.css',
        array( 'cruelty-check-child-style' ),
        $version
    );

    // Styles des sections de l'accueil : chargés seulement sur l'accueil
    if ( is_front_page() ) {
        wp_enqueue_style(
            'cruelty-check-accueil',
            $dossier . '/assets/css/accueil.css',
            array( 'cruelty-check-child-style' ),
            $version
        );
    }

    wp_enqueue_script(
        'cruelty-check-navigation',
        $dossier . '/assets/js/navigation.js',
        array(),
        $version,
        true
    );

    // Comportements communs (apparition au défilement)
    wp_enqueue_script(
        'cruelty-check-main',
        $dossier . '/assets/js/main.js',
        array(),
        $version,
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
