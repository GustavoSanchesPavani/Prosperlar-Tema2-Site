<?php
/**
 * Funcoes do tema Refugio do Litoral.
 */

function prosperlar_theme_assets() {
    wp_enqueue_style( 'prosperlar-style', get_stylesheet_uri(), [], wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'prosperlar-script', get_template_directory_uri() . '/assents/js/script.js', [], wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'prosperlar_theme_assets' );
