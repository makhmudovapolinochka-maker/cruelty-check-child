<?php
/**
 * Polices : préchargement des 2 polices du haut de page
 * (Source Serif 4 et Pinyon Script, déclarées dans theme.json).
 * Le navigateur les télécharge tout de suite : le texte ne change
 * presque plus de police en cours de chargement (CLS plus bas).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', function () {
	$polices = array(
		'assets/fonts/source-serif-4.woff2',
		'assets/fonts/pinyon-script.woff2',
	);

	foreach ( $polices as $police ) {
		echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( $police ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}, 1 );
