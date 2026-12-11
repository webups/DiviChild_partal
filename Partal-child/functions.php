<?php
/**
 * Chargement de la feuille de style du thème enfant.
 *
 * Divi (depuis la 4.10) charge lui-même ses propres styles :
 * inutile de ré-enqueuer le style.css du parent.
 */
function divi_child_partal_enqueue_styles() {
    wp_enqueue_style(
        'partal-child-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'divi_child_partal_enqueue_styles', 20 );

/* Ajout des fonctions PHP personnalisées ci-dessous :
 * ------------------------------------------------------------------------- */
