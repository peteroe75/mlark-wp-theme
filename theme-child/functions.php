<?php
defined('ABSPATH') || exit;

/**
 * Load child theme stylesheet.
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'meadowlark-child',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
}, 20);

/**
 * Custom website functionality goes here.
 */
