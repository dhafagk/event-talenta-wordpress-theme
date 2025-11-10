<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package event-talenta
 */

?>

<footer id="colophon" class="site-footer">
  <div class="footer-content">
    <div class="footer-info">
      <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
        <?php esc_html_e( 'All rights reserved.', 'event-talenta' ); ?></p>
      <p><?php esc_html_e( 'Created by Dhafa Gustiadi Kurniawan', 'event-talenta' ); ?></p>
    </div>
  </div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>