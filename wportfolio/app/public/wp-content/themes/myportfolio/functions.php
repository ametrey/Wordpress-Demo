<?php

function wportfolio_files() {
	wp_enqueue_script( 'main-university-js', get_theme_file_uri( '/build/index.js' ), array( 'jquery' ), '1.0', true );
	wp_enqueue_style( 'wportfolio_main_styles', get_theme_file_uri( '/build/style-index.css' ) );
	wp_enqueue_style( 'wportfolio_extra_styles', get_theme_file_uri( '/build/index.css' ) );
	wp_enqueue_style( 'font-awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css' );
	wp_enqueue_style( 'font-awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css' );
}

add_action( 'wp_enqueue_scripts', 'wportfolio_files' );

function portfolio_features() {
	add_theme_support('title-tag');
}
add_action('after_setup_theme', 'portfolio_features');

?>