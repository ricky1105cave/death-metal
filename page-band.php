<?php
/**
 * page-band.php — Pagina Band (slug: band)
 * Gravewrought WordPress Theme
 *
 * Template Name: Pagina Band
 */

get_header(); ?>

  <main class="container">

    <div class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
      <span>›</span>
      <span>Band</span>
    </div>

    <h2 class="section-title">Chi è <?php bloginfo('name'); ?></h2>

    <?php while (have_posts()) : the_post(); ?>

      <div class="card">
        <div class="pad">
          <h3><?php the_title(); ?></h3>

          <div class="muted">
            <?php the_content(); ?>
          </div>

          <?php
          // Membri della band (meta fields su questa pagina o opzioni tema)
          $members = get_option('gravewrought_band_members', [
              ['role' => '🎸 Chitarre', 'name' => 'Raze'],
              ['role' => '🎸 Chitarra', 'name' => 'Vex'],
              ['role' => '🎤 Voce',     'name' => 'Mara'],
              ['role' => '🥁 Drums',    'name' => 'Iron'],
              ['role' => '🎛️ Basso',   'name' => 'Kade'],
          ]);

          if (!empty($members)): ?>
            <div class="meta" style="margin-top:16px">
              <?php foreach ($members as $m): ?>
                <span class="chip">
                  <?php echo esc_html($m['role']); ?>: <?php echo esc_html($m['name']); ?>
                </span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

        </div>
      </div>

    <?php endwhile; ?>

    <h2 class="section-title">Discografia</h2>
    <div class="grid">
      <?php
      // Discografia: può essere gestita come opzione o come tassonomia/CPT dedicata.
      // Qui mostriamo dati di default facilmente sostituibili dall'admin.
      $releases = get_option('gravewrought_releases', [
          ['type' => 'Single', 'title' => '"Spine Orchard"'],
          ['type' => 'EP',     'title' => '"Ash Sermons"'],
          ['type' => 'Album',  'title' => '"Bones Under Sunlight"'],
      ]);
      foreach ($releases as $r): ?>
        <div class="card">
          <div class="pad">
            <h3><?php echo esc_html($r['type']); ?></h3>
            <p class="muted"><?php echo esc_html($r['title']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </main>

<?php get_footer();