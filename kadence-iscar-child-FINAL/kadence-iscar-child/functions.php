<?php
/**
 * Kadence ISCAR Child Theme Functions
 * 
 * @package Kadence_ISCAR_Child
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue parent and child theme styles
 */
function kadence_iscar_enqueue_styles() {
    // Parent theme stylesheet
    wp_enqueue_style( 
        'kadence-parent-style', 
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );
    
    // Child theme stylesheet
    wp_enqueue_style( 
        'kadence-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'kadence-parent-style' ),
        wp_get_theme()->get('Version')
    );
    
    // Custom JavaScript for module toggles
    wp_enqueue_script(
        'kadence-iscar-custom',
        get_stylesheet_directory_uri() . '/assets/js/custom.js',
        array( 'jquery' ),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Pass AJAX URL and nonce to JavaScript
    wp_localize_script( 'kadence-iscar-custom', 'iscarData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'iscar_learndash_nonce' )
    ));
}
add_action( 'wp_enqueue_scripts', 'kadence_iscar_enqueue_styles' );

/**
 * Add theme support features
 */
function kadence_iscar_theme_setup() {
    // Add support for custom logo
    add_theme_support( 'custom-logo' );
    
    // Add support for title tag
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'kadence_iscar_theme_setup' );
