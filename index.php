<?php
/**
 * index.php — Homepage / fallback template
 * Gravewrought WordPress Theme
 */

get_header(); ?>

  <section class="hero" aria-label="Tour 2026">
    <div class="container wrap">
      <div>
        <div class="kicker"><span class="sigil" aria-hidden="true"></span> European Descent Tour 2026</div>
        <h1><span class="blood"><?php bloginfo('name'); ?></span> scende in strada.</h1>
        <p class="lead">
          <?php echo wp_kses_post(get_option('gravewrought_hero_text',
            'Death metal crudo, riff taglienti e un tour club-by-club attraverso l\'Europa.'
          )); ?>
        </p>
        <div class="actions">
          <a class="btn primary" href="<?php echo esc_url(get_post_type_archive_link('show')); ?>">
            Vedi tutte le date
          </a>

          <?php
          // Recupera le pagine tramite get_posts() — get_page_by_path() è deprecata da WP 6.3
          $band_page     = get_posts(['name' => 'band',     'post_type' => 'page', 'numberposts' => 1]);
          $contatti_page = get_posts(['name' => 'contatti', 'post_type' => 'page', 'numberposts' => 1]);
          $band_url      = $band_page     ? get_permalink($band_page[0]->ID)     : home_url('/band/');
          $contatti_url  = $contatti_page ? get_permalink($contatti_page[0]->ID) : home_url('/contatti/');
          ?>

          <a class="btn" href="<?php echo esc_url($band_url); ?>">
            Chi siamo
          </a>
          <a class="btn" href="<?php echo esc_url($contatti_url); ?>">
            Booking / Press
          </a>
        </div>
      </div>

      <div class="hero-panel" aria-label="Poster tour">
        <div class="poster">
          <?php
          $poster_id = get_option('gravewrought_poster_id', 0);
          if ($poster_id) {
              echo wp_get_attachment_image(
                  $poster_id,
                  'full',
                  false,
                  ['alt' => 'Poster del tour ' . esc_attr(get_bloginfo('name'))]
              );
          } else { ?>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/poster.svg"
                 alt="Poster del tour <?php echo esc_attr(get_bloginfo('name')); ?>" />
          <?php } ?>
        </div>
        <div class="pad">
          <div class="pill">
            Nuovo album:
            <strong><?php echo esc_html(get_option('gravewrought_album_title', 'BONES UNDER SUNLIGHT')); ?></strong>
          </div>
          <p class="muted listen-note">
            <?php esc_html_e('Ascolto consigliato: volume alto (ma proteggi l\'udito).', 'gravewrought'); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <main class="container">

    <h2 class="section-title">Prossime date</h2>
    <p class="muted shows-subtitle">Clicca su una data per la pagina evento completa.</p>

    <?php
    $limit = apply_filters('gravewrought_shows_limit', 8);
    $shows = gravewrought_get_shows($limit);
    if ($shows->have_posts()): ?>
      <div class="grid" aria-label="Elenco date tour">
        <?php while ($shows->have_posts()) : $shows->the_post();
            echo gravewrought_show_card(get_the_ID());
        endwhile;
        wp_reset_postdata(); ?>
      </div>
    <?php else: ?>
      <p class="muted">Nessuna data disponibile al momento.</p>
    <?php endif; ?>

    <h2 class="section-title">Merch &amp; avvisi</h2>
    <div class="grid">
      <!-- TODO: collegare a pagine/prodotti reali -->
      <div class="card">
        <div class="pad">
          <h3>Merch</h3>
          <p class="muted">T-shirt tour, patch, poster. Alcune taglie spariscono presto.</p>
          <div class="meta">
            <span class="chip">🧷 Patch</span>
            <span class="chip">👕 Tee</span>
            <span class="chip">🖤 Limited</span>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="pad">
          <h3>Sicurezza</h3>
          <p class="muted">Tappi per le orecchie consigliati. Rispetta spazio e persone nel pit.</p>
          <div class="meta">
            <span class="chip">🔊 Volume</span>
            <span class="chip">🫶 Respect</span>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="pad">
          <h3>Fotografie</h3>
          <p class="muted">Alcuni club vietano flash e riprese. Controlla le regole del locale.</p>
          <div class="meta">
            <span class="chip">📸 No flash</span>
            <span class="chip">🏚️ Venue rules</span>
          </div>
        </div>
      </div>
    </div>

  </main>

<?php get_footer();