<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#07110d">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="shell nav">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="SawyerLab home">
      <span class="logo-mark">S<i></i></span><span>Sawyer<span>Lab</span></span>
    </a>
    <button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false" aria-label="Toggle navigation">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <nav id="site-navigation" class="main-nav" aria-label="Primary navigation">
      <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'sawyerlab_menu_fallback']); ?>
    </nav>
    <button class="theme-toggle" type="button" aria-label="Change colour theme">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    </button>
  </div>
</header>
<main class="site-main">
