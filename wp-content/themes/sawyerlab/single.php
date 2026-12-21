<?php get_header(); while (have_posts()) : the_post(); ?>
<header class="page-head shell"><span class="eyebrow"><?php echo esc_html(get_post_type() === 'project' ? 'Project' : get_the_date()); ?></span><h1><?php the_title(); ?></h1><?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?></header>
<section class="section shell content-grid"><article class="entry-content"><?php the_content(); ?></article><aside class="sidebar-card glass"><span class="eyebrow">Published</span><p><?php echo esc_html(get_the_date()); ?></p><?php edit_post_link('Edit this entry'); ?></aside></section>
<?php endwhile; get_footer(); ?>
