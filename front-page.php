<?php get_header(); ?>
  <section class="hero" aria-label="Hero">
    <div class="container wrap">
      <div>
        <div class="kicker"><span class="sigil" aria-hidden="true"></span> European Descent Tour 2026</div>
        <h1><span class="blood">Gravewrought</span> scende in strada.</h1>
        <p class="lead">
          Death metal crudo, riff taglienti e un tour club-by-club.
          Sito <strong>demo</strong> per esercitazione: i tuoi studenti possono convertirlo in tema WordPress “classico”
          (home + archivio date + singolo evento).
        </p>
        <div class="actions">
          <a class="btn primary" href="tour.html">Vedi tutte le date</a>
          <a class="btn" href="band.html">Chi siamo</a>
          <a class="btn" href="contatti.html">Booking / Press</a>
        </div>
      </div>

      <aside class="hero-panel" aria-label="Poster tour">
        <div class="poster">
          <img src="assets/poster.svg" alt="Poster del tour Gravewrought (demo)" />
        </div>
        <div class="pad">
          <div class="pill">Nuovo album (demo): <strong>BONES UNDER SUNLIGHT</strong></div>
          <p class="muted" style="margin:10px 0 0">
            Ascolto consigliato: volume alto (ma proteggi l'udito).
          </p>
        </div>
      </aside>
    </div>
  </section>

  <main class="container">
    <h2 class="section-title">Prossime date</h2>
    <p class="muted" style="margin-top:0">Clicca su una data per la pagina evento completa.</p>

    <div class="grid" aria-label="Elenco date tour">
   <?php
      $query = new WP_Query( ['posts_per_page' => 3 ] );
      ?>

      <?php if ( $query->have_posts() ) : ?>
       
          <?php 
          while ( $query->have_posts() ): $query->the_post(); 
             get_template_part('partials/post');
          endwhile; 
          ?>
   
      <?php else : ?>
        <p>Nessun articolo pubblicato.</p>
      <?php endif; ?>
    </div>

    <h2 class="section-title">Merch & avvisi</h2>
    <div class="grid">
      <div class="card">
        <div class="pad">
          <h3>Merch</h3>
          <p class="muted">T-shirt tour, patch, poster (demo). Arriva presto: alcune taglie spariscono.</p>
          <div class="meta"><span class="chip">🧷 Patch</span><span class="chip">👕 Tee</span><span class="chip">🖤 Limited</span></div>
        </div>
      </div>
      <div class="card">
        <div class="pad">
          <h3>Sicurezza</h3>
          <p class="muted">Tappi per le orecchie consigliati. Rispetta spazio e persone nel pit.</p>
          <div class="meta"><span class="chip">🔊 Volume</span><span class="chip">🫶 Respect</span></div>
        </div>
      </div>
      <div class="card">
        <div class="pad">
          <h3>Fotografie</h3>
          <p class="muted">Alcuni club vietano flash e riprese. Controlla le regole del locale.</p>
          <div class="meta"><span class="chip">📸 No flash</span><span class="chip">🏚️ Venue rules</span></div>
        </div>
      </div>
    </div>
  </main>

  <?php get_footer(); ?>