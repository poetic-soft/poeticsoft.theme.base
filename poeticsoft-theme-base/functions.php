<?php
/**
 * Poeticsoft Theme Base Functions
 *
 * @package Poeticsoft_Theme_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup
 */

add_action( 
  'after_setup_theme', 
  function () {

    // Add theme support for block styles
    add_theme_support( 'wp-block-styles' );

    // Add theme support for responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Add theme support for editor styles
    add_theme_support( 'editor-styles' );

    // Add theme support for post thumbnails
    add_theme_support( 'post-thumbnails' );

    // Add theme support for title tag
    add_theme_support( 'title-tag' );

    // Add theme support for HTML5 markup
    add_theme_support( 'html5', array(
      'comment-list',
      'comment-form',
      'search-form',
      'gallery',
      'caption',
      'style',
      'script'
    ) );

    // Add theme support for automatic feed links
    add_theme_support( 'automatic-feed-links' );

    // Add theme support for align wide
    add_theme_support( 'align-wide' );

    // Load theme text domain
    load_theme_textdomain( 'poeticsoft-theme-base', get_template_directory() . '/languages' );
  }
);

/**
 * Enqueue scripts and styles
 */

add_action( 
  'wp_enqueue_scripts', 
  function () {

    // Enqueue theme stylesheet
    wp_enqueue_style(
      'poeticsoft-style',
      get_stylesheet_uri(),
      array(),
      wp_get_theme()->get( 'Version' )
    );
  }
);

/**
 * Add editor styles
 */

add_action(
  'after_setup_theme', 
  function () {

    add_editor_style('style.css');
  }
);