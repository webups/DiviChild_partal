<?php
/**
 * Feuille de style du thème enfant.
 *
 * Divi charge lui-même ses propres styles (et, selon les versions, celle du
 * thème enfant) : on n'ajoute celle de l'enfant que si elle n'est pas déjà là.
 */
function divi_child_partal_enqueue_styles() {
    $child_css = get_stylesheet_uri();
    foreach ( wp_styles()->queue as $handle ) {
        $style = wp_styles()->registered[ $handle ] ?? null;
        if ( $style && strtok( (string) $style->src, '?' ) === $child_css ) {
            return;
        }
    }
    wp_enqueue_style( 'partal-child-style', $child_css, array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'divi_child_partal_enqueue_styles', 20 );

/* Ajout des fonctions PHP personnalisées ci-dessous :
 * ------------------------------------------------------------------------- */
