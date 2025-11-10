<?php
/**
 * event-talenta functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package event-talenta
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function event_talenta_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on event-talenta, use a find and replace
		* to change 'event-talenta' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'event-talenta', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'event-talenta' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'event_talenta_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'event_talenta_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function event_talenta_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'event_talenta_content_width', 640 );
}
add_action( 'after_setup_theme', 'event_talenta_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function event_talenta_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'event-talenta' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'event-talenta' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'event_talenta_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function event_talenta_scripts() {
	wp_enqueue_style( 'event-talenta-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'event-talenta-style', 'rtl', 'replace' );

	wp_enqueue_script( 'event-talenta-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'event_talenta_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Shortcode to display upcoming events.
 */
function event_talenta_upcoming_events_shortcode( $atts ) {
	$atts = shortcode_atts( array(
		'count' => 3,
	), $atts, 'upcoming_events' );

	$args = array(
		'post_type'      => 'event',
		'posts_per_page' => intval( $atts['count'] ),
		'meta_key'       => 'event_datetime',
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
		'meta_query'     => array(
			array(
				'key'     => 'event_datetime',
				'value'   => date( 'Y-m-d' ),
				'compare' => '>=',
				'type'    => 'DATE',
			),
		),
	);

	$events = new WP_Query( $args );

	if ( ! $events->have_posts() ) {
		return '<p>' . esc_html__( 'No upcoming events found.', 'event-talenta' ) . '</p>';
	}

	$output = '<div class="events-grid">';
	
	while ( $events->have_posts() ) {
		$events->the_post();
		$event_datetime = get_post_meta( get_the_ID(), 'event_datetime', true );
		$event_banner = get_post_meta( get_the_ID(), 'event_banner', true );
		$event_location = get_post_meta( get_the_ID(), 'event_location', true );
		$event_price = get_post_meta( get_the_ID(), 'event_price', true );
		
		$output .= '<article id="post-' . get_the_ID() . '" class="' . implode( ' ', get_post_class( 'event-card' ) ) . '">';
		$output .= '<div class="event-card-inner">';
		
		// Event banner and date badge
		if ( $event_banner ) {
			$output .= '<div class="event-card-image">';
			$output .= '<a href="' . esc_url( get_permalink() ) . '">';
			$output .= '<img src="' . esc_url( wp_get_attachment_image_url( $event_banner, 'large' ) ) . '" />';
			$output .= '</a>';
			
			if ( $event_datetime ) {
				$output .= '<div class="event-date-badge">';
				$date_parts = date_parse( $event_datetime );
				if ( $date_parts['day'] ) {
					$output .= '<span class="date-day">' . date( 'j', strtotime( $event_datetime ) ) . '</span>';
					$output .= '<span class="date-month">' . date( 'M', strtotime( $event_datetime ) ) . '</span>';
				} else {
					$output .= '<span class="date-text">' . esc_html( $event_datetime ) . '</span>';
				}
				$output .= '</div>';
			}
			
			$output .= '</div>';
		}
		
		// Event content
		$output .= '<div class="event-card-content">';
		$output .= '<div class="event-card-header">';
		$output .= '<h3 class="event-card-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . get_the_title() . '</a></h3>';
		
		if ( $event_location ) {
			$output .= '<div class="event-location">';
			$output .= '<svg class="location-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">';
			$output .= '<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>';
			$output .= '</svg>';
			$output .= esc_html( $event_location );
			$output .= '</div>';
		}
		
		$output .= '</div>';
		
		$output .= '<div class="event-card-footer">';
		if ( $event_price ) {
			$output .= '<div class="event-price">';
			$output .= 'Rp ' . number_format( (float) $event_price, 0, ',', '.' );
			$output .= '</div>';
		}
		$output .= '</div>';
		
		$output .= '</div>';
		$output .= '</div>';
		$output .= '</article>';
	}
	
	$output .= '</div>';
	
	wp_reset_postdata();
	
	return $output;
}
add_shortcode( 'upcoming_events', 'event_talenta_upcoming_events_shortcode' );