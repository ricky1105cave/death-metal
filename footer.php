<footer>
    <div class="container">
      <div class="small">
        <strong><?php bloginfo('name'); ?></strong> —
        booking: <a href="mailto:<?php echo esc_attr(get_option('gravewrought_booking_email', 'booking@gravewrought.com')); ?>">
          <?php echo esc_html(get_option('gravewrought_booking_email', 'booking@gravewrought.com')); ?>
        </a> ·
        press: <a href="mailto:<?php echo esc_attr(get_option('gravewrought_press_email', 'press@gravewrought.com')); ?>">
          <?php echo esc_html(get_option('gravewrought_press_email', 'press@gravewrought.com')); ?>
        </a>
      </div>
      <div class="small" style="margin-top:8px">
        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.
        <?php esc_html_e('Tutti i diritti riservati.', 'gravewrought'); ?>
      </div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>