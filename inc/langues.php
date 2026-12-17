<?php
/**
 * Sélecteur de langue FR / EN dans le header (extension Polylang).
 * Shortcode [eco_langues] : la langue en cours est en rose poudré,
 * l'autre est un lien vers la même page dans l'autre langue
 * (ou vers l'accueil de cette langue si la page n'est pas traduite).
 * Avec GTranslate (traduction automatique Google) : deux liens FR / EN
 * de l'extension, dans le même style que le reste du header.
 * Sans Polylang : le texte « FR / EN » d'avant, sans lien.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function eco_langues_affichage() {
	// GTranslate : liens [gt-link] de l'extension, « notranslate » pour que FR / EN ne soit pas traduit
	if ( shortcode_exists( 'gt-link' ) ) {
		$fr = do_shortcode( '[gt-link lang="fr" label="FR" widget_look="lang_codes"]' );
		$en = do_shortcode( '[gt-link lang="en" label="EN" widget_look="lang_codes"]' );

		return '<nav class="eco-langues notranslate" aria-label="Langue / Language" translate="no">' . $fr . ' / ' . $en . '</nav>';
	}

	if ( ! function_exists( 'pll_the_languages' ) ) {
		return '<p class="eco-langues"><span class="eco-langues__actif" lang="fr">FR</span> / <span lang="en">EN</span></p>';
	}

	$langues = pll_the_languages(
		array(
			'raw'                    => 1,
			'hide_if_no_translation' => 0,
			'hide_current'           => 0,
		)
	);

	if ( empty( $langues ) ) {
		return '';
	}

	$liens = array();

	foreach ( $langues as $langue ) {
		$code = esc_html( strtoupper( $langue['slug'] ) );
		$nom  = esc_attr( $langue['name'] );
		$lang = esc_attr( $langue['slug'] );

		if ( ! empty( $langue['current_lang'] ) ) {
			$liens[] = '<span class="eco-langues__actif" lang="' . $lang . '" aria-current="true">' . $code . '</span>';
		} else {
			$liens[] = '<a class="eco-langues__lien" href="' . esc_url( $langue['url'] ) . '" lang="' . $lang . '" hreflang="' . $lang . '" aria-label="' . $nom . '">' . $code . '</a>';
		}
	}

	return '<nav class="eco-langues" aria-label="Langue / Language">' . implode( ' / ', $liens ) . '</nav>';
}
add_shortcode( 'eco_langues', 'eco_langues_affichage' );
