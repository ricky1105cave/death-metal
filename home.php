<?php get_header(); ?>

  <main class="container">
    <div class="breadcrumb">
      <a href="index.html">Home</a> <span>›</span> <span>Tour</span>
    </div>

    <h2 class="section-title">European Descent Tour 2026</h2>
    <p class="muted" style="margin-top:0">Ogni data ha la sua pagina con dettagli evento (orari, support, info).</p>

    <div class="grid" aria-label="Date tour">
  <?php if (have_posts()): ?>
        

          <?php 
          while ( have_posts() ) : the_post(); 
            get_template_part('partials/post');
          endwhile; 
          ?>
      
      <?php else : ?>
        <p>Nessun articolo pubblicato.</p>
      <?php endif; ?>
    </div>
  </main>

  <?php get_footer(); ?>
