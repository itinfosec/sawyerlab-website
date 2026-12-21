<?php
/**
 * Plugin Name: SawyerLab Security Boundary
 * Description: Enforces authentication for the private portal across HTML, REST, search, and sitemaps.
 */
if (!defined('ABSPATH')) { exit; }

function sawyerlab_private_page_id(): int {
    static $id = null;
    if ($id === null) {
        $page = get_page_by_path('private');
        $id = $page ? (int) $page->ID : 0;
    }
    return $id;
}

add_action('template_redirect', function (): void {
    if (is_page('private') && !is_user_logged_in()) {
        auth_redirect();
        exit;
    }
    if (is_page('private')) { nocache_headers(); }
}, 0);

add_filter('rest_prepare_page', function ($response, $post, $request) {
    if ((int) $post->ID === sawyerlab_private_page_id() && !is_user_logged_in()) {
        return new WP_Error('rest_forbidden', 'Authentication is required.', ['status' => 401]);
    }
    return $response;
}, 10, 3);

add_filter('rest_page_query', function (array $args): array {
    if (!is_user_logged_in()) {
        $args['post__not_in'] = array_unique(array_merge((array) ($args['post__not_in'] ?? []), array_filter([sawyerlab_private_page_id()])));
    }
    return $args;
});

add_action('pre_get_posts', function (WP_Query $query): void {
    $private_id = sawyerlab_private_page_id();
    if (!$private_id || is_user_logged_in() || is_admin()) { return; }
    if ($query->is_search() || $query->is_home() || $query->is_archive()) {
        $excluded = (array) $query->get('post__not_in');
        $excluded[] = $private_id;
        $query->set('post__not_in', array_unique($excluded));
    }
});

add_filter('wp_sitemaps_posts_query_args', function (array $args, string $post_type): array {
    if ($post_type === 'page') {
        $args['post__not_in'] = array_filter([sawyerlab_private_page_id()]);
    }
    return $args;
}, 10, 2);

add_filter('wp_robots', function (array $robots): array {
    if (is_page('private')) { $robots['noindex'] = true; $robots['nofollow'] = true; }
    return $robots;
});
