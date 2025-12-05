<?php
/**
 * Starter Theme functions and definitions
 */

if (!defined('ABSPATH')) {
    exit;
}

define('STARTER_THEME_VERSION', '1.0.0');

/**
 * Enqueue styles and scripts
 */
function starter_theme_scripts() {
    // Tailwind CSS
    wp_enqueue_style(
        'starter-theme-tailwind',
        get_template_directory_uri() . '/assets/css/style.css',
        [],
        STARTER_THEME_VERSION
    );

    // Theme style.css (for WordPress theme info)
    wp_enqueue_style(
        'starter-theme-style',
        get_stylesheet_uri(),
        ['starter-theme-tailwind'],
        STARTER_THEME_VERSION
    );
}
add_action('wp_enqueue_scripts', 'starter_theme_scripts');

/**
 * Theme setup
 */
function starter_theme_setup() {
    // Add default posts and comments RSS feed links
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable featured images
    add_theme_support('post-thumbnails');

    // HTML5 support
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Register navigation menus
    register_nav_menus([
        'primary' => __('Primary Menu', 'starter-theme'),
        'footer'  => __('Footer Menu', 'starter-theme'),
    ]);
}
add_action('after_setup_theme', 'starter_theme_setup');

/**
 * Register widget areas
 */
function starter_theme_widgets_init() {
    register_sidebar([
        'name'          => __('Sidebar', 'starter-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'starter-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s mb-6">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title text-lg font-bold mb-3">',
        'after_title'   => '</h2>',
    ]);
}
add_action('widgets_init', 'starter_theme_widgets_init');
