<?php
if (!defined('ABSPATH')) { exit; }

function sawyerlab_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('editor-styles');
    add_editor_style('style.css');
    register_nav_menus(['primary' => __('Primary navigation', 'sawyerlab')]);
}
add_action('after_setup_theme', 'sawyerlab_setup');

function sawyerlab_assets(): void {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('sawyerlab', get_stylesheet_uri(), [], $version);
    wp_enqueue_script('sawyerlab', get_template_directory_uri() . '/assets/theme.js', [], $version, true);
}
add_action('wp_enqueue_scripts', 'sawyerlab_assets');

function sawyerlab_brand_icon(): void {
    $icon = esc_url(get_template_directory_uri() . '/assets/favicon.svg');
    echo '<link rel="icon" href="' . $icon . '" type="image/svg+xml">' . "\n";
    echo '<link rel="shortcut icon" href="' . $icon . '">' . "\n";
}
remove_action('wp_head', 'wp_site_icon', 99);
add_action('wp_head', 'sawyerlab_brand_icon', 1);
add_action('admin_head', 'sawyerlab_brand_icon', 1);
add_action('login_head', 'sawyerlab_brand_icon', 1);

remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

function sawyerlab_login_branding(): void {
    $icon = esc_url(get_template_directory_uri() . '/assets/favicon.svg');
    echo '<style>body.login{background:#07110d}body.login #login h1 a{background-image:url(' . $icon . ');background-size:84px;width:84px;height:84px}body.login #loginform{border:1px solid #23372c;box-shadow:none}body.login a{color:#087c3d}</style>';
}
add_action('login_enqueue_scripts', 'sawyerlab_login_branding');
add_filter('login_headerurl', fn() => home_url('/'));
add_filter('login_headertext', fn() => 'SawyerLab');
add_filter('login_title', fn() => 'Sign in — SawyerLab');
add_filter('admin_footer_text', fn() => 'SawyerLab');
add_filter('update_footer', '__return_empty_string', 99);
add_action('admin_bar_menu', function ($admin_bar): void {
    $admin_bar->remove_node('wp-logo');
}, 999);
add_action('wp_dashboard_setup', function (): void {
    remove_meta_box('dashboard_primary', 'dashboard', 'side');
});

function sawyerlab_projects(): void {
    register_post_type('project', [
        'labels' => ['name' => __('Projects', 'sawyerlab'), 'singular_name' => __('Project', 'sawyerlab')],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-hammer',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'],
        'has_archive' => 'projects',
        'rewrite' => ['slug' => 'project'],
    ]);
}
add_action('init', 'sawyerlab_projects');

function sawyerlab_github_url(): string {
    $username = getenv('SAWYERLAB_GITHUB_USERNAME') ?: 'itinfosec';
    return 'https://github.com/' . rawurlencode($username);
}

function sawyerlab_status_url(): string {
    return esc_url(getenv('SAWYERLAB_STATUS_URL') ?: '');
}

function sawyerlab_menu_fallback(): void {
    $items = ['About', 'Services', 'Projects', 'Blog', 'Contact'];
    echo '<ul>';
    foreach ($items as $item) {
        echo '<li><a href="' . esc_url(home_url('/' . strtolower($item) . '/')) . '">' . esc_html($item) . '</a></li>';
    }
    echo '<li class="private-nav"><a href="' . esc_url(home_url('/private/')) . '">Private</a></li></ul>';
}

function sawyerlab_excerpt_length(): int { return 24; }
add_filter('excerpt_length', 'sawyerlab_excerpt_length');
