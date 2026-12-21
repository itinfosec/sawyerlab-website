<?php
if (!is_user_logged_in()) { auth_redirect(); exit; }
nocache_headers();
get_header();
while (have_posts()) : the_post(); ?>
<header class="page-head shell"><span class="eyebrow">Authenticated zone</span><h1>Lab console.</h1><p>This route and its WordPress content are returned only after server-side authentication.</p></header>
<section class="section shell"><article class="entry-content private-panel glass"><p><code>ACCESS GRANTED — <?php echo esc_html(wp_get_current_user()->display_name); ?></code></p><?php the_content(); ?><p><a class="button primary" href="<?php echo esc_url(admin_url()); ?>">Open WordPress admin</a> <a class="button secondary" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Sign out</a></p></article></section>
<?php endwhile; get_footer(); ?>
