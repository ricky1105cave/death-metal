<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <header>
    <div class="container nav">
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Home <?php bloginfo('name'); ?>">
        <span class="mark" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path d="M12 2l2.4 5.2L20 9l-4 3.9.9 5.6L12 16.7 7.1 18.5l.9-5.6L4 9l5.6-1.8L12 2z"/>
          </svg>
        </span>
        <span class="title">
          <strong><?php bloginfo('name'); ?></strong>
          <span><?php bloginfo('description'); ?></span>
        </span>
      </a>

      <nav class="navlinks" aria-label="<?php esc_attr_e('Menu', 'gravewrought'); ?>">
        <?php
       wp_nav_menu( array(
         'theme_location' => 'primary',
         'container'      => false,
         'fallback_cb'    => false,
         'items_wrap'     => '%3$s', // niente <ul>, usiamo direttamente i <a> (lo stile li prende lo stesso)
       ) );
       ?>
      </nav>
    </div>
  </header>