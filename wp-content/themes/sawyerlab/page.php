<?php get_header(); while (have_posts()) : the_post(); ?>
<header class="page-head shell"><span class="eyebrow">Page / <?php echo esc_html(sprintf('%02d', get_the_ID() % 100)); ?></span><h1><?php the_title(); ?></h1><?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?></header>
<section class="section shell content-grid"><article class="entry-content"><?php the_content(); ?></article><aside class="sidebar-card glass"><span class="eyebrow">SawyerLab</span><h2>Build. Host. Automate.</h2><p>Editable in the site dashboard, hosted on your own infrastructure.</p></aside></section>
<?php endwhile; get_footer(); ?>
