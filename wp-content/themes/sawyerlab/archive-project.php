<?php get_header(); ?>
<header class="page-head shell"><span class="eyebrow">Projects</span><h1>Work in progress, by design.</h1><p>Selected infrastructure, networking and automation experiments from the lab.</p></header>
<section class="section shell project-list"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article class="project"><div class="project-meta"><span class="project-status">active</span><span><?php echo esc_html(get_the_date('Y')); ?></span></div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(get_the_excerpt()); ?></p></article><?php endwhile; the_posts_pagination(); else : ?><p>Add a Project from the WordPress dashboard to populate this page.</p><?php endif; ?></section>
<?php get_footer(); ?>
