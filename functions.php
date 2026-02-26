<?php
/**
 * functions.php — Gravewrought WordPress Theme
 */

// ---------------------------------------------------------------------------
// Setup del tema
// ---------------------------------------------------------------------------
function gravewrought_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus( [
        'primary' => __( 'Menu principale', 'gravewrought' ),
    ] );
}
add_action( 'after_setup_theme', 'gravewrought_setup' );


// ---------------------------------------------------------------------------
// Assets
// ---------------------------------------------------------------------------
function gravewrought_assets() {
    wp_enqueue_style(
        'gravewrought-style',
        get_stylesheet_uri(),
        [],
        '1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'gravewrought_assets' );


// ---------------------------------------------------------------------------
// Custom Post Type: Show
// ---------------------------------------------------------------------------
function gravewrought_register_cpt() {
    register_post_type( 'show', [
        'labels' => [
            'name'               => __( 'Show', 'gravewrought' ),
            'singular_name'      => __( 'Show', 'gravewrought' ),
            'add_new_item'       => __( 'Aggiungi show', 'gravewrought' ),
            'edit_item'          => __( 'Modifica show', 'gravewrought' ),
            'new_item'           => __( 'Nuovo show', 'gravewrought' ),
            'view_item'          => __( 'Visualizza show', 'gravewrought' ),
            'search_items'       => __( 'Cerca show', 'gravewrought' ),
            'not_found'          => __( 'Nessuno show trovato', 'gravewrought' ),
            'not_found_in_trash' => __( 'Nessuno show nel cestino', 'gravewrought' ),
        ],
        'public'            => true,
        'has_archive'       => true,
        'show_in_rest'      => true,        // abilita blocchi Gutenberg
        'menu_icon'         => 'dashicons-calendar-alt',
        'supports'          => [ 'title', 'editor', 'thumbnail' ],
        'rewrite'           => [ 'slug' => 'tour' ],
    ] );
}
add_action( 'init', 'gravewrought_register_cpt' );


// ---------------------------------------------------------------------------
// Query: prossimi show
// ---------------------------------------------------------------------------

/**
 * Restituisce un WP_Query con i prossimi show ordinati per data.
 *
 * @param int $limit Numero massimo di show da restituire.
 * @return WP_Query
 */
function gravewrought_get_shows( int $limit = 8 ): WP_Query {
    return new WP_Query( [
        'post_type'      => 'show',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'meta_key'       => 'show_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => [ [
            'key'     => 'show_date',
            'value'   => date( 'Ymd' ),     // solo date future o di oggi
            'compare' => '>=',
            'type'    => 'DATE',
        ] ],
    ] );
}


// ---------------------------------------------------------------------------
// Helper: legge e sanifica un meta field dello show
// ---------------------------------------------------------------------------

/**
 * Restituisce il valore di un post meta come stringa già sanificata,
 * oppure una stringa vuota se il campo non esiste.
 *
 * @param string $key     Nome del meta field.
 * @param int    $post_id ID del post.
 * @return string
 */
function gravewrought_show_meta( string $key, int $post_id ): string {
    return sanitize_text_field( (string) get_post_meta( $post_id, $key, true ) );
}


// ---------------------------------------------------------------------------
// Template: card singolo show
// ---------------------------------------------------------------------------

/**
 * Restituisce l'HTML di una card per uno show.
 *
 * @param int $post_id ID del post show.
 * @return string
 */
function gravewrought_show_card( int $post_id ): string {
    $date  = get_post_meta( $post_id, 'show_date', true );
    $venue = esc_html( get_post_meta( $post_id, 'show_venue', true ) );
    $city  = esc_html( get_post_meta( $post_id, 'show_city', true ) );
    $link  = esc_url( get_permalink( $post_id ) );
    $title = esc_html( get_the_title( $post_id ) );

    $date_display  = $date ? esc_html( date_i18n( 'j M Y', strtotime( $date ) ) ) : '';
    $date_attr     = $date ? esc_attr( date( 'Y-m-d', strtotime( $date ) ) ) : '';
    $location_line = implode( ' — ', array_filter( [ $venue, $city ] ) );

    ob_start(); ?>
    <article class="card show-card">
      <a href="<?php echo $link; ?>" class="pad">
        <?php if ( $date_display ) : ?>
          <time class="chip" datetime="<?php echo $date_attr; ?>">
            <?php echo $date_display; ?>
          </time>
        <?php endif; ?>
        <h3><?php echo $title; ?></h3>
        <?php if ( $location_line ) : ?>
          <p class="muted"><?php echo esc_html( $location_line ); ?></p>
        <?php endif; ?>
      </a>
    </article>
    <?php return ob_get_clean();
}