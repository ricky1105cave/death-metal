<?php
/**
 * single-show.php — Pagina singola evento (URL: /tour/nome-show/)
 * Gravewrought WordPress Theme
 */

get_header();

while ( have_posts() ) : the_post();

    $post_id    = get_the_ID();
    $city       = gravewrought_show_meta( 'show_city',      $post_id );
    $venue      = gravewrought_show_meta( 'show_venue',     $post_id );
    $day_label  = gravewrought_show_meta( 'show_day_label', $post_id );
    $doors      = gravewrought_show_meta( 'show_doors',     $post_id );
    $start      = gravewrought_show_meta( 'show_start',     $post_id );
    $support    = gravewrought_show_meta( 'show_support',   $post_id );
    $tickets    = gravewrought_show_meta( 'show_tickets',   $post_id );
    $ticket_url = get_post_meta( $post_id, 'show_ticket_url', true );
    $age        = gravewrought_show_meta( 'show_age',       $post_id );

    // Fallback URL contatti senza get_page_by_path() (deprecata da WP 6.3)
    $contatti_page = get_posts( [ 'name' => 'contatti', 'post_type' => 'page', 'numberposts' => 1 ] );
    $contatti_url  = $contatti_page ? get_permalink( $contatti_page[0]->ID ) : home_url( '/contatti/' );

?>

  <main class="container">

    <div class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
      <span>›</span>
      <a href="<?php echo esc_url( get_post_type_archive_link( 'show' ) ); ?>">Tour</a>
      <span>›</span>
      <span><?php the_title(); ?></span>
    </div>

    <section class="show" aria-label="Dettagli show">

      <div class="head">
        <?php if ( has_post_thumbnail() ) : ?>
          <?php the_post_thumbnail( 'full', [ 'alt' => 'Poster ' . esc_attr( get_the_title() ) ] ); ?>
        <?php else : ?>
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/poster.svg"
               alt="Poster tour" />
        <?php endif; ?>

        <div class="label">
          <?php if ( $city )      : ?><span class="pill">📍 <?php echo esc_html( $city );      ?></span><?php endif; ?>
          <?php if ( $venue )     : ?><span class="pill">🏚️ <?php echo esc_html( $venue );     ?></span><?php endif; ?>
          <?php if ( $day_label ) : ?><span class="pill">📅 <?php echo esc_html( $day_label ); ?></span><?php endif; ?>
        </div>
      </div>

      <div class="content">

        <h2><?php the_title(); ?></h2>

        <?php if ( $support ) : ?>
          <p class="muted support-note">Support: <?php echo esc_html( $support ); ?></p>
        <?php endif; ?>

        <div class="meta">
          <?php if ( $doors || $start ) : ?>
            <span class="chip">
              🕒 Apertura porte: <?php echo esc_html( $doors ); ?> · Inizio show: <?php echo esc_html( $start ); ?>
            </span>
          <?php endif; ?>
          <?php if ( $tickets ) : ?>
            <span class="chip">🎟️ Biglietti: <?php echo esc_html( $tickets ); ?></span>
          <?php endif; ?>
          <?php if ( $age ) : ?>
            <span class="chip">🔞 Ingresso: <?php echo esc_html( $age ); ?></span>
          <?php endif; ?>
        </div>

        <hr class="hr" />

        <?php if ( get_the_content() ) : ?>
          <div class="show-body">
            <?php the_content(); ?>
          </div>
        <?php endif; ?>

        <div class="show-actions">
          <a class="btn" href="<?php echo esc_url( get_post_type_archive_link( 'show' ) ); ?>">← Tutte le date</a>
          <?php if ( $ticket_url ) : ?>
            <a class="btn primary"
               href="<?php echo esc_url( $ticket_url ); ?>"
               target="_blank"
               rel="noopener noreferrer">
              Acquista biglietti →
            </a>
          <?php else : ?>
            <a class="btn primary" href="<?php echo esc_url( $contatti_url ); ?>">
              Contatti →
            </a>
          <?php endif; ?>
        </div>

      </div>
    </section>

    <?php
    // — Altre date (tutti gli show tranne quello corrente) —
    $other_shows = new WP_Query( [
        'post_type'      => 'show',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'post__not_in'   => [ $post_id ],
        'meta_key'       => 'show_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
    ] );

    if ( $other_shows->have_posts() ) : ?>
      <h2 class="section-title">Altre date</h2>
      <div class="grid" aria-label="Altre date">
        <?php while ( $other_shows->have_posts() ) : $other_shows->the_post();
            echo gravewrought_show_card( get_the_ID() );
        endwhile;
        wp_reset_postdata(); ?>
      </div>
    <?php endif; ?>

  </main>

<?php
endwhile;
get_footer();