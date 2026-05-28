<?php
/**
 * Plugin Name: 3D Card Lab Elementor Widget
 * Description: Standalone repeater-based widget matching exact provided markup with live preview.
 * Version:     1.4.0
 * Author:      Developer
 * Text Domain: card-lab
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Frontend Enqueues
add_action( 'wp_enqueue_scripts', function() {
    $uri = plugin_dir_url( __FILE__ );
    wp_register_style( 'card-lab-styles', $uri . 'style.css', [], '1.4.0' );
    wp_register_script( 'card-lab-scripts', $uri . 'script.js', [ 'jquery' ], '1.4.0', true );
} );

// Force Enqueue inside Elementor Editor Iframe for Live Preview
add_action( 'elementor/editor/after_enqueue_styles', function() {
    wp_enqueue_style( 'card-lab-styles', plugin_dir_url( __FILE__ ) . 'style.css', [], '1.4.0' );
});
add_action( 'elementor/editor/before_enqueue_scripts', function() {
    wp_enqueue_script( 'card-lab-scripts', plugin_dir_url( __FILE__ ) . 'script.js', [ 'jquery' ], '1.4.0', true );
});

add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    require_once __DIR__ . '/class-card-lab-widget.php';
    $widgets_manager->register( new \Elementor_Card_Lab_Widget() );
} );