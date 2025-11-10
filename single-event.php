<?php
/**
 * The template for displaying event detail
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package event-talenta
 */

get_header();
?>

<main id="primary" class="site-main event-detail">
  <?php while ( have_posts() ) : the_post(); ?>
  <div class="event-detail-container">

    <?php if ( get_post_meta( get_the_ID(), 'event_banner', true ) ) : ?>
    <div class="event-detail-banner">
      <?php 
					$banner = get_post_meta( get_the_ID(), 'event_banner', true );
					echo wp_get_attachment_image( $banner, 'full', false, array('class' => 'event-banner-image') );
					?>
      <div class="event-banner-overlay">
        <div class="event-banner-content">
          <h1 class="event-detail-title"><?php the_title(); ?></h1>
          <?php if ( get_post_meta( get_the_ID(), 'event_price', true ) ) : ?>
          <div class="event-detail-price">
            <?php 
									$price = get_post_meta( get_the_ID(), 'event_price', true );
									echo 'Rp ' . number_format( (float)$price, 0, ',', '.' );
									?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php else : ?>
    <div class="event-detail-header">
      <h1 class="event-detail-title"><?php the_title(); ?></h1>
      <?php if ( get_post_meta( get_the_ID(), 'event_price', true ) ) : ?>
      <div class="event-detail-price">
        <?php 
							$price = get_post_meta( get_the_ID(), 'event_price', true );
							echo 'Rp ' . number_format( (float)$price, 0, ',', '.' );
							?>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="event-detail-content">
      <div class="event-detail-main">

        <?php if ( get_post_meta( get_the_ID(), 'event_datetime', true ) ) : ?>
        <div class="countdown-section">
          <h2 class="countdown-title">Event Starts In</h2>
          <div class="countdown-timer"
            data-event-date="<?php echo esc_attr( get_post_meta( get_the_ID(), 'event_datetime', true ) ); ?>">
            <div class="countdown-item">
              <span class="countdown-number" id="days">00</span>
              <span class="countdown-label">Hari</span>
            </div>
            <span class="countdown-separator">:</span>
            <div class="countdown-item">
              <span class="countdown-number" id="hours">00</span>
              <span class="countdown-label">Jam</span>
            </div>
            <span class="countdown-separator">:</span>
            <div class="countdown-item">
              <span class="countdown-number" id="minutes">00</span>
              <span class="countdown-label">Menit</span>
            </div>
            <span class="countdown-separator">:</span>
            <div class="countdown-item">
              <span class="countdown-number" id="seconds">00</span>
              <span class="countdown-label">Detik</span>
            </div>
          </div>
          <div class="countdown-expired" id="countdown-expired" style="display: none;">
            <h3>This event has started!</h3>
          </div>
        </div>
        <?php endif; ?>

        <div class="event-meta-section">
          <?php if ( get_post_meta( get_the_ID(), 'event_datetime', true ) ) : ?>
          <div class="event-meta-item">
            <div class="event-meta-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z" />
              </svg>
            </div>
            <div class="event-meta-content">
              <span class="event-meta-label">Date & Time</span>
              <span
                class="event-meta-value"><?php echo esc_html( get_post_meta( get_the_ID(), 'event_datetime', true ) ); ?></span>
            </div>
          </div>
          <?php endif; ?>

          <?php if ( get_post_meta( get_the_ID(), 'event_location', true ) ) : ?>
          <div class="event-meta-item">
            <div class="event-meta-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
              </svg>
            </div>
            <div class="event-meta-content">
              <span class="event-meta-label">Location</span>
              <span
                class="event-meta-value"><?php echo esc_html( get_post_meta( get_the_ID(), 'event_location', true ) ); ?></span>
            </div>
          </div>
          <?php endif; ?>

          <?php if ( get_post_meta( get_the_ID(), 'event_price', true ) && !get_post_meta( get_the_ID(), 'event_banner', true ) ) : ?>
          <div class="event-meta-item">
            <div class="event-meta-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z" />
              </svg>
            </div>
            <div class="event-meta-content">
              <span class="event-meta-label">Price</span>
              <span class="event-meta-value event-price-value">
                <?php 
										$price = get_post_meta( get_the_ID(), 'event_price', true );
										echo 'Rp ' . number_format( (float)$price, 0, ',', '.' );
										?>
              </span>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <div class="event-description-section">
          <h2 class="event-section-title">About This Event</h2>
          <div class="event-description-content">
            <?php 
							$description = get_post_meta( get_the_ID(), 'description', true );
							if ( $description ) {
								echo wpautop( wp_kses_post( $description ) );
							} else {
								the_content();
							}
							?>
          </div>
        </div>

        <div class="event-booking-section">
          <button class="event-book-button">
            Book This Event
          </button>
        </div>
      </div>
    </div>
  </div>
  <?php endwhile; ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const countdownTimer = document.querySelector('.countdown-timer');
  if (!countdownTimer) return;

  const eventDate = countdownTimer.getAttribute('data-event-date');
  if (!eventDate) return;

  let targetDate;
  try {
    targetDate = new Date(eventDate);

    if (isNaN(targetDate.getTime())) {
      const cleanDate = eventDate.replace(/[^\d\-\/\:\s]/g, '');
      targetDate = new Date(cleanDate);
    }

    if (isNaN(targetDate.getTime())) {
      console.warn('Invalid event date format:', eventDate);
      return;
    }
  } catch (error) {
    console.error('Error parsing event date:', error);
    return;
  }

  const daysElement = document.getElementById('days');
  const hoursElement = document.getElementById('hours');
  const minutesElement = document.getElementById('minutes');
  const secondsElement = document.getElementById('seconds');
  const expiredElement = document.getElementById('countdown-expired');

  function updateCountdown() {
    const now = new Date().getTime();
    const distance = targetDate.getTime() - now;

    if (distance < 0) {
      countdownTimer.style.display = 'none';
      expiredElement.style.display = 'block';
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    animateNumber(daysElement, days);
    animateNumber(hoursElement, hours);
    animateNumber(minutesElement, minutes);
    animateNumber(secondsElement, seconds);
  }

  function animateNumber(element, newValue) {
    const currentValue = parseInt(element.textContent) || 0;
    const formattedValue = newValue.toString().padStart(2, '0');

    if (currentValue !== newValue) {
      setTimeout(() => {
        element.textContent = formattedValue;
      }, 150);
    }
  }

  updateCountdown();
  const interval = setInterval(updateCountdown, 1000);

  window.addEventListener('beforeunload', function() {
    clearInterval(interval);
  });
});
</script>

<?php get_footer();