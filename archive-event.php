<?php
/**
 * The template for displaying event pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package event-talenta
 */

get_header();
?>

<main id="primary" class="site-main events-archive">
  <?php if ( have_posts() ) : ?>

  <div class="page-header">
    <h1 class="page-title"><?php esc_html_e( 'Events', 'event-talenta' ); ?></h1>
    <div class="page-description">
      <span><?php esc_html_e( 'Discover amazing events and experiences.', 'event-talenta' ); ?></span>
    </div>
  </div>

  <div class="events-grid">
    <?php
				while ( have_posts() ) :
					the_post();
					?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('event-card'); ?>>
      <div class="event-card-inner">
        <?php if ( get_post_meta( get_the_ID(), 'event_banner', true) ) : ?>
        <div class="event-card-image">
          <a href="<?php the_permalink(); ?>">
            <img src="
                    <?php
                    $banner = get_post_meta( get_the_ID(), 'event_banner', true);
                    echo wp_get_attachment_image_url( $banner, 'large')
                     ?>" />
          </a>
          <?php if ( get_post_meta( get_the_ID(), 'event_date', true ) ) : ?>
          <div class="event-date-badge">
            <?php 
											$event_date = get_post_meta( get_the_ID(), 'event_date', true );
											$date_parts = date_parse($event_date);
											if ($date_parts['day']) {
												echo '<span class="date-day">' . date('j', strtotime($event_date)) . '</span>';
												echo '<span class="date-month">' . date('M', strtotime($event_date)) . '</span>';
											} else {
												echo '<span class="date-text">' . esc_html($event_date) . '</span>';
											}
											?>
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="event-card-content">
          <div class="event-card-header">
            <?php the_title( '<h3 class="event-card-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' ); ?>

            <?php if ( get_post_meta( get_the_ID(), 'event_location', true ) ) : ?>
            <div class="event-location">
              <svg class="location-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
              </svg>
              <?php echo esc_html( get_post_meta( get_the_ID(), 'event_location', true ) ); ?>
            </div>
            <?php endif; ?>
          </div>

          <div class="event-card-footer">
            <?php if ( get_post_meta( get_the_ID(), 'event_price', true ) ) : ?>
            <div class="event-price">
              <?php 
											$price = get_post_meta( get_the_ID(), 'event_price', true );
											echo 'Rp ' . number_format( (float)$price, 0, ',', '.' );
											?>
            </div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </article>
    <?php
				endwhile;
				?>
  </div>

  <?php the_posts_navigation(); ?>

  <?php else : ?>

  <?php get_template_part( 'template-parts/content', 'none' ); ?>

  <?php endif; ?>

</main><!-- #main -->

<?php
get_footer();