<?php get_header(); $status_url = sawyerlab_status_url(); ?>
<section class="hero"><div class="grid-bg"></div><div class="orb"></div>
  <div class="shell hero-grid">
    <div class="hero-copy"><span class="eyebrow"><i class="dot"></i> Systems online · experiments active</span><h1>Build.<br>Host. <em>Automate.</em></h1><p>SawyerLab is a personal technology lab exploring self-hosting, networking, automation and the craft of running useful systems.</p>
      <div class="actions"><a class="button primary" href="<?php echo esc_url(home_url('/projects/')); ?>">Explore projects</a><a class="button secondary" href="<?php echo esc_url(home_url('/about/')); ?>">Enter the lab</a></div>
      <div class="hero-meta"><span><b>01</b> infrastructure</span><span><b>02</b> experiments</span><span><b>03</b> field notes</span></div>
    </div>
    <div class="terminal glass"><div class="terminal-top"><span></span><span></span><span></span><b>sawyer@lab:~</b></div><pre><i>$</i> labctl overview

HOST       <strong>sawyerlab</strong>
MODE       <strong>learning_in_public</strong>
FOCUS      <strong>self-host · network · automate</strong>
UPTIME     <strong><?php echo $status_url ? 'see live status' : 'not configured'; ?></strong>

<i>$</i> <span class="cursor">_</span></pre>
      <div class="status-panel glass"><div><span class="dot"></span> Lab status</div><strong><?php echo $status_url ? 'View live status' : 'Demo status'; ?></strong><p><?php echo $status_url ? 'Availability is published on the status page.' : 'Status integration is not configured yet.'; ?></p><?php if ($status_url) : ?><a href="<?php echo esc_url($status_url); ?>" target="_blank" rel="noopener">Open status page</a><?php endif; ?></div>
    </div>
  </div>
</section>

<section class="section shell"><div class="section-title"><div><span class="eyebrow">What happens here</span><h2>Practical technology,<br><em>under the surface.</em></h2></div><p>The lab is where ideas become running systems—built to understand the whole stack, not just the polished interface.</p></div>
  <div class="service-grid">
  <?php $services = [
    ['Self-hosting','Running useful services on owned infrastructure, with an emphasis on portability, backups and learning by doing.'],
    ['Networking','Exploring segmentation, secure remote access, DNS and the invisible systems that keep a homelab reachable.'],
    ['Automation','Turning repetitive maintenance into dependable workflows, from deployments to monitoring and housekeeping.'],
    ['Observability','Building a clear view of service health, resource use and availability before small issues become outages.'],
  ]; foreach ($services as $service) : ?>
    <article class="card"><svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h.01M7 12h.01M11 8h6M11 12h6M7 16h10"/></svg><h3><?php echo esc_html($service[0]); ?></h3><p><?php echo esc_html($service[1]); ?></p></article>
  <?php endforeach; ?>
  </div>
</section>

<section class="section band"><div class="shell split"><div><span class="eyebrow">Current work</span><h2>Experiments with<br>real-world <em>edges.</em></h2><p>Each project starts with a question: can this be simpler, more reliable, or more understandable?</p><a class="text-link" href="<?php echo esc_url(home_url('/projects/')); ?>">See all projects</a></div>
  <div class="project-list">
  <?php $projects = new WP_Query(['post_type'=>'project','posts_per_page'=>2]); if ($projects->have_posts()) : while ($projects->have_posts()) : $projects->the_post(); ?>
    <article class="project"><div class="project-meta"><span class="project-status">active</span><span><?php echo esc_html(get_the_date('Y')); ?></span></div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(get_the_excerpt()); ?></p></article>
  <?php endwhile; wp_reset_postdata(); else : ?>
    <article class="project"><div class="project-meta"><span class="project-status">starter</span></div><h3>Your first project</h3><p>Add Projects in the WordPress dashboard and they will appear here automatically.</p></article>
  <?php endif; ?>
  </div></div>
</section>
<?php get_footer(); ?>
