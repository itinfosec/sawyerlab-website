</main>
<footer class="site-footer">
  <div class="shell footer-grid">
    <div><a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><span class="logo-mark">S<i></i></span><span>Sawyer<span>Lab</span></span></a><p>A personal homelab for self-hosting, networking, automation and technology.</p></div>
    <div><span class="eyebrow">Navigate</span><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a><a href="<?php echo esc_url(home_url('/projects/')); ?>">Projects</a><a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></div>
    <div><span class="eyebrow">Connect</span><a href="<?php echo esc_url(sawyerlab_github_url()); ?>" target="_blank" rel="noopener">GitHub</a><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a><a href="<?php echo esc_url(home_url('/private/')); ?>">Private portal</a></div>
  </div>
  <div class="shell copyright"><span>© <?php echo esc_html(gmdate('Y')); ?> SawyerLab</span><span>Built in the lab · self-hosted at sawyerlab.co.uk</span></div>
</footer>
<?php wp_footer(); ?>
</body></html>
