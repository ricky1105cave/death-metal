<?php
/**
 * page-contatti.php — Pagina Contatti (slug: contatti)
 * Gravewrought WordPress Theme
 *
 * Template Name: Pagina Contatti
 *
 * Nota: il form di contatto usa wp_mail() via AJAX per evitare
 * la dipendenza da plugin. Per produzione si consiglia Contact Form 7
 * o WPForms, oppure mantenere questo handler leggero.
 */

get_header();

// Gestione invio form (no plugin, handler inline con nonce)
$form_sent    = false;
$form_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gravewrought_contact_nonce'])) {
    if (!wp_verify_nonce($_POST['gravewrought_contact_nonce'], 'gravewrought_contact_form')) {
        $form_error = 'Errore di sicurezza. Ricarica la pagina e riprova.';
    } else {
        $nome     = sanitize_text_field($_POST['nome']     ?? '');
        $email    = sanitize_email($_POST['email']         ?? '');
        $msg      = sanitize_textarea_field($_POST['messaggio'] ?? '');

        if (empty($nome) || empty($email) || empty($msg)) {
            $form_error = 'Compila tutti i campi.';
        } elseif (!is_email($email)) {
            $form_error = 'Indirizzo email non valido.';
        } else {
            $to      = get_option('gravewrought_booking_email', 'booking@gravewrought.com');
            $subject = 'Nuovo messaggio da ' . $nome . ' — ' . get_bloginfo('name');
            $body    = "Nome: {$nome}\nEmail: {$email}\n\nMessaggio:\n{$msg}";
            $headers = ['Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $nome . ' <' . $email . '>'];

            if (wp_mail($to, $subject, $body, $headers)) {
                $form_sent = true;
            } else {
                $form_error = 'Invio non riuscito. Scrivi direttamente a ' . esc_html($to) . '.';
            }
        }
    }
}

$booking_email = esc_html(get_option('gravewrought_booking_email', 'booking@gravewrought.com'));
$press_email   = esc_html(get_option('gravewrought_press_email',   'press@gravewrought.com'));
?>

  <main class="container">

    <div class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
      <span>›</span>
      <span>Contatti</span>
    </div>

    <h2 class="section-title">Booking / Press</h2>

    <div class="grid">

      <!-- Booking -->
      <div class="card">
        <div class="pad">
          <h3>Booking</h3>
          <p class="muted">
            Per date e proposte:
            <a href="mailto:<?php echo $booking_email; ?>"><?php echo $booking_email; ?></a>
          </p>
          <div class="meta">
            <span class="chip">📍 EU/IT</span>
            <span class="chip">🗓️ 2026</span>
          </div>
        </div>
      </div>

      <!-- Press -->
      <div class="card">
        <div class="pad">
          <h3>Press</h3>
          <p class="muted">
            Interviste e recensioni:
            <a href="mailto:<?php echo $press_email; ?>"><?php echo $press_email; ?></a>
          </p>
          <div class="meta">
            <span class="chip">📰 Media</span>
            <span class="chip">📸 Foto</span>
          </div>
        </div>
      </div>

      <!-- Form di contatto -->
      <div class="card">
        <div class="pad">
          <h3>Messaggio rapido</h3>

          <?php if ($form_sent): ?>
            <div class="callout" style="border-color:rgba(183,255,0,.45); background:rgba(183,255,0,.06)">
              <strong>✅ Messaggio inviato!</strong> Ti risponderemo al più presto.
            </div>

          <?php else: ?>

            <?php if ($form_error): ?>
              <div class="callout" style="border-color:rgba(255,59,47,.55); background:rgba(255,59,47,.06); margin-bottom:14px">
                <?php echo esc_html($form_error); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="<?php the_permalink(); ?>">
              <?php wp_nonce_field('gravewrought_contact_form', 'gravewrought_contact_nonce'); ?>

              <div>
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text"
                       placeholder="Es. Venue / Promoter"
                       value="<?php echo esc_attr($_POST['nome'] ?? ''); ?>"
                       required />
              </div>

              <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email"
                       placeholder="Es. contatto@..."
                       value="<?php echo esc_attr($_POST['email'] ?? ''); ?>"
                       required />
              </div>

              <div>
                <label for="messaggio">Messaggio</label>
                <textarea id="messaggio" name="messaggio"
                          placeholder="Scrivi qui..."
                          required><?php echo esc_textarea($_POST['messaggio'] ?? ''); ?></textarea>
              </div>

              <button class="btn primary" type="submit">Invia messaggio →</button>
            </form>

          <?php endif; ?>
        </div>
      </div>

    </div>

    <?php
    // Contenuto editoriale aggiuntivo dalla pagina WP (se presente)
    while (have_posts()) : the_post();
        if (get_the_content()) : ?>
          <div class="card" style="margin-top:24px">
            <div class="pad">
              <?php the_content(); ?>
            </div>
          </div>
        <?php endif;
    endwhile;
    ?>

  </main>

<?php get_footer();