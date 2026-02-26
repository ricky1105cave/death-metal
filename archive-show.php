<?php
/**
 * archive-show.php — Archivio date tour (URL: /tour/)
 * Gravewrought WordPress Theme
 */

get_header(); ?>

  <main class="container">

    <div class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
      <span>›</span>
      <span>Tour</span>
    </div>

    <h2 class="section-title">
      <?php
      $term = get_query_var('show_tour');
      echo $term ? esc_html($term) : esc_html__('European Descent Tour 2026', 'gravewrought');
      ?>
    </h2>
    <p class="muted" style="margin-top:0">
      <?php esc_html_e('Ogni data ha la sua pagina con dettagli evento (orari, support, info).', 'gravewrought'); ?>
    </p>

    <?php if (have_posts()): ?>
      <div class="grid" aria-label="Date tour">
        <?php while (have_posts()) : the_post();
            echo gravewrought_show_card(get_the_ID());
        endwhile; ?>
      </div>

      <?php
      // Paginazione
      the_posts_pagination([
          'prev_text' => '← ' . __('Precedente', 'gravewrought'),
          'next_text' => __('Successiva', 'gravewrought') . ' →',
      ]);
      ?>

    <?php else: ?>
      <p class="muted"><?php esc_html_e('Nessuna data disponibile al momento.', 'gravewrought'); ?></p>
    <?php endif; ?>

  </main>

<?php get_footer();