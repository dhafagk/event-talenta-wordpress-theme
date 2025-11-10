<?php
/**
 * Template Name: Upcoming Events
 * The template for displaying the upcoming events page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package event-talenta
 */

get_header();
?>

<main id="primary" class="site-main events-archive">

  <div class="page-header">
    <h1 class="page-title"><?php esc_html_e( 'Upcoming Events', 'event-talenta' ); ?></h1>
    <div class="page-description">
      <span><?php esc_html_e( 'Discover amazing events and experiences.', 'event-talenta' ); ?></span>
    </div>
  </div>

  <?php		
		echo do_shortcode( '[upcoming_events]' );
		?>

</main>

<?php
get_footer();