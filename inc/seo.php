<?php
/**
 * SEO : meta description de chaque page.
 * Le texte vient du champ « Extrait » de la page (ou du produit),
 * rempli à la main dans l'éditeur : colonne de droite › Extrait.
 * Si l'extrait est vide, aucune balise n'est ajoutée.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Affiche le champ « Extrait » dans l'éditeur des pages
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' );
} );

// <meta name="description"> dans le <head>
add_action( 'wp_head', function () {
	if ( ! is_singular() ) {
		return;
	}

	$extrait = get_post_field( 'post_excerpt', get_queried_object_id() );
	$extrait = trim( wp_strip_all_tags( (string) $extrait ) );

	if ( '' === $extrait ) {
		return;
	}

	echo '<meta name="description" content="' . esc_attr( $extrait ) . '">' . "\n";
}, 1 );
