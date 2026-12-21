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
