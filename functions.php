<?php
add_action( 'wp_enqueue_scripts', 'theme_enqueue_assets' );
function theme_enqueue_assets() {
    //style theme parent
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );

    //style theme enfant
    wp_enqueue_style('style', get_stylesheet_directory_uri() . '/assets/css/theme.css');

    //js anim titre
    wp_enqueue_script( 'titre-scripts', get_stylesheet_directory_uri() . '</assets/js/animation-titre.js', array(), '1.0', true );

    //js skrollr
    wp_enqueue_script( 'skrollr-scripts', get_stylesheet_directory_uri() . '</assets/js/skrollr.min.js', array(), '1.0', true );
    //js swiper js + css
    wp_enqueue_script( 'swiper-scripts', get_stylesheet_directory_uri() . '</assets/js/swiper-bundle.min.js', array(), '1.0', true );
    wp_enqueue_style('swiper-style', get_stylesheet_directory_uri() . '/assets/css/swiper.min.css');
    wp_enqueue_script( 'slider-perso-scripts', get_stylesheet_directory_uri() . '</assets/js/slider-perso.js', array(), '1.0', true );

}

// Get customizer options form parent theme
if ( get_stylesheet() !== get_template() ) {
    add_filter( 'pre_update_option_theme_mods_' . get_stylesheet(), function ( $value, $old_value ) {
        update_option( 'theme_mods_' . get_template(), $value );
        return $old_value; // prevent update to child theme mods
    }, 10, 2 );
    add_filter( 'pre_option_theme_mods_' . get_stylesheet(), function ( $default ) {
        return get_option( 'theme_mods_' . get_template(), $default );
    } );
}