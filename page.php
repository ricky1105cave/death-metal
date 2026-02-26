<?php
/**
 * page.php — Template generico per le pagine WordPress
 * Gravewrought WordPress Theme
 */

get_header(); ?>

  <main class="container">

    <div class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
      <span>›</span>
      <span><?php the_title(); ?></span>
    </div>

    <?php while (have_posts()) : the_post(); ?>

      <h2 class="section-title"><?php the_title(); ?></h2>

      <div class="card">
        <div class="pad">
          <?php the_content(); ?>
        </div>
      </div>

    <?php endwhile; ?>

  </main>

<?php get_footer();