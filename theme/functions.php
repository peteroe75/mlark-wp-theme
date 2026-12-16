<?php

/**
 * Frontend styles
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('mlark-base', get_stylesheet_uri(), [], '0.1');
    wp_enqueue_style('mlark-site', get_theme_file_uri('assets/site.css'), ['mlark-base'], '0.1');
    wp_enqueue_style('mlark-headfoot', get_theme_file_uri('assets/headfoot.css'), ['mlark-site'], '0.1');
});

/**
 * Theme supports
 */
add_action('after_setup_theme', function () {

    // Let WordPress manage <title>
    add_theme_support('title-tag');

    // Block editor alignment
    add_theme_support('align-wide');

    // Featured images
    add_theme_support('post-thumbnails');
});

/**
 * Block editor styles (iframe-safe)
 */
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_style(
        'mlark-editor-css',
        get_theme_file_uri('/assets/admin-editor.css'),
        [],
        '1.0'
    );
});

/**
 * Component system
 */
require_once get_template_directory() . '/mlark-components/seed.php';
require_once get_template_directory() . '/mlark-components/editor.php';
require_once get_template_directory() . '/mlark-components/cpt.php';
require_once get_template_directory() . '/mlark-components/render.php';

/**
 * Block styles
 */
add_action('init', function () {

    register_block_style('core/group', [
        'name'  => 'section',
        'label' => 'Section',
    ]);

    register_block_style('core/group', [
        'name'  => 'section-tight',
        'label' => 'Section (Tight)',
    ]);

    register_block_style('core/group', [
        'name'  => 'section-dark',
        'label' => 'Section (Dark)',
    ]);
});


/**
 * Meadowlark native theme updates.
 */
add_filter(
    'update_themes_assets.meadowlarkit.dev',
    function ($update, $theme_data, $theme_stylesheet) {

        if ($theme_stylesheet !== get_template()) {
            return $update;
        }

        $response = wp_remote_get(
            'https://assets.meadowlarkit.dev/skele-theme/update.json',
            ['timeout' => 10]
        );

        if (is_wp_error($response)) {
            return $update;
        }

        if (wp_remote_retrieve_response_code($response) !== 200) {
            return $update;
        }

        $data = json_decode(
            wp_remote_retrieve_body($response),
            true
        );

        if (empty($data['version']) || empty($data['package'])) {
            return $update;
        }

        return [
            'theme'   => $theme_stylesheet,
            'version' => $data['version'],
            'package' => $data['package'],
            'url'     => $data['url'] ?? '',
        ];
    },
    10,
    3
);


















































/**
 * Show one-time activation notice
 */
add_action('after_switch_theme', function () {
    update_option('mlark_show_activation_notice', true);
});

/**
 * Render activation notice
 */
add_action('admin_notices', function () {

    if (!get_option('mlark_show_activation_notice')) {
        return;
    }

    // Only show in admin, not during AJAX
    if (!is_admin() || wp_doing_ajax()) {
        return;
    }

    ?>
      <div class="notice notice-success is-dismissible">
        <p><strong>Welcome to Meadowlark Skeleton Theme V2.0</strong></p>

        <p>
            This theme is designed for building sites with native HTML, CSS, and JavaScript —
            without page builders.
        </p>


 <p>
         <strong><code>[component]</code>s are insertable into pages/posts within the PATTERN section of the block editor</strong>

        </p>
<br>
<p><strong>WordPress 7.0 Native HTML/CSS/JS Blocks are supported by default in all areas!</strong></p>

<br>
            <em>Return to primitives. Have fun.</em>
        </p>
    </div>
    <?php

    // Ensure it only shows once
    delete_option('mlark_show_activation_notice');
});

