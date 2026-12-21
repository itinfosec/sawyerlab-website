<?php get_header(); ?>
<header class="page-head shell"><span class="eyebrow">Field notes</span><h1>Notes from the build log.</h1><p>Lessons, decisions and useful failures from running a small but ambitious homelab.</p></header>
<section class="post-list shell">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?><article class="post-card"><div class="post-meta"><?php echo esc_html(get_the_date()); ?></div><div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div></article><?php endwhile; the_posts_pagination(); else : ?><div class="section"><p>No field notes have been published yet.</p></div><?php endif; ?>
</section><?php get_footer(); ?>
