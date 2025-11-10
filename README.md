# Event Talenta WordPress Theme

A modern, responsive WordPress theme designed specifically for event management and promotion. Built on the Underscores (\_s) starter theme framework with custom event functionality and a clean, professional design.

## Features

### 🎯 Core Functionality

- **Custom Event Post Type** support with archive and single templates
- **Event Management** with custom fields for:
  - Event banners/featured images
  - Event dates and times
  - Location information
  - Pricing details
- **Upcoming Events Shortcode** `[upcoming_events]` to display events anywhere
- **Responsive Design** optimized for all devices
- **Modern Header** with site branding and navigation menu
- **Sticky Footer** that stays at the bottom of the screen

### 🎨 Design Features

- Professional event card layout with hover effects
- Grid-based event archive display
- Mobile-responsive hamburger menu
- Clean typography and modern color scheme
- Accessible design with proper ARIA labels

### 🛠 Technical Features

- Translation ready with textdomain `event-talenta`
- WordPress Coding Standards compliant
- Modern CSS with flexbox and grid layouts
- SASS/SCSS compilation support
- RTL language support
- SEO-friendly markup

## Requirements

Before installing this WordPress theme, ensure you have:

- **WordPress 4.5 or higher**
- **PHP 5.6 or higher** (PHP 7.4+ recommended)

## Installation

### Option 2: WordPress Admin Installation

1. Create a zip file of the theme
2. Go to **WordPress Admin → Appearance → Themes**
3. Click **Add New → Upload Theme**
4. Choose the zip file and click **Install Now**
5. Click **Activate** to enable the theme

## Setup and Configuration

### 1. Basic Theme Setup

1. **Activate the Theme**

   - Go to **Appearance → Themes**
   - Click **Activate** on Event Talenta

2. **Configure Site Identity**
   - Go to **Appearance → Customize → Site Identity**
   - Set your site title, tagline, and logo

### 2. Menu Configuration

1. **Create Navigation Menu**
   - Go to **Appearance → Menus**
   - Create a new menu and add your pages
   - Assign it to the "Primary" location

### 3. Event Management Setup

#### Creating Event Posts

1. **Add New Event**

   - Go to **Events → Add New** (if Events post type is registered)
   - Or use regular **Posts → Add New** and set up custom fields

2. **Required Custom Fields**
   - `event_date` - Event date (YYYY-MM-DD format)
   - `event_datetime` - Event date and time
   - `event_banner` - Featured image/banner ID
   - `event_location` - Event location text
   - `event_price` - Event price (numeric)

#### Using the Upcoming Events Shortcode

1. **Basic Usage**

   ```
   [upcoming_events]
   ```

2. **With Custom Count**

   ```
   [upcoming_events count="5"]
   ```

3. **Add to Pages/Posts**
   - Edit any page or post
   - Insert the shortcode in the content editor
   - Or use in a Custom HTML widget

### 4. Page Templates

#### Upcoming Events Page

1. **Create the Page**

   - Go to **Pages → Add New**
   - Title: "Upcoming Events"
   - **Template:** Select "Upcoming Events" from the template dropdown

2. **Alternative Method**
   - Create a page with slug `upcoming-events`
   - The theme will automatically use `page-upcoming-events.php`

## Development

### Development Commands

```bash
# Watch SASS files and compile to CSS (development)
npm run watch

# Compile SASS to CSS (production)
npm run compile:css

# Generate RTL stylesheet
npm run compile:rtl

# Lint SCSS files
npm run lint:scss

# Lint JavaScript files
npm run lint:js

# Create distribution bundle
npm run bundle
```

### PHP Development

```bash
# Check PHP code against WordPress Coding Standards
composer lint:wpcs

# Check PHP files for syntax errors
composer lint:php

# Generate translation POT file
composer make-pot
```

### File Structure

```
event-talenta/
├── archive-event.php          # Event archive template
├── page-upcoming-events.php   # Upcoming events page template
├── functions.php              # Theme functions and shortcodes
├── header.php                 # Site header
├── footer.php                 # Site footer
├── style.css                  # Main stylesheet
├── inc/                       # Theme functionality
│   ├── template-tags.php      # Custom template functions
│   ├── template-functions.php # Theme enhancements
│   └── customizer.php         # WordPress Customizer
├── template-parts/            # Reusable template parts
├── js/                        # JavaScript files
└── languages/                 # Translation files
```

## Customization

### Adding Custom Styles

1. **Child Theme (Recommended)**

   ```css
   /* In child theme's style.css */
   @import url("../event-talenta/style.css");

   /* Your custom styles here */
   ```

2. **Direct Customization**
   - Edit `style.css` directly
   - Use **Appearance → Customize → Additional CSS**

### Modifying Event Display

1. **Event Card Styling**

   - Edit CSS classes: `.event-card`, `.event-card-inner`, etc.
   - Modify `archive-event.php` template

2. **Shortcode Customization**
   - Edit `event_talenta_upcoming_events_shortcode()` in `functions.php`
   - Add custom parameters and styling

## Troubleshooting

### Common Issues

1. **Events Not Displaying**

   - Ensure custom fields are properly set
   - Check event dates are in correct format (YYYY-MM-DD)
   - Verify Events post type is registered

2. **Shortcode Not Working**

   - Check shortcode syntax: `[upcoming_events]`
   - Ensure functions.php loads properly
   - Clear any caching plugins

3. **Styling Issues**
   - Run `npm run compile:css` to rebuild styles
   - Clear browser cache
   - Check for CSS conflicts

### Getting Help

- Check WordPress error logs
- Enable WordPress debugging: `define('WP_DEBUG', true);`
- Verify all dependencies are installed

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests: `composer lint:wpcs && npm run lint:scss`
5. Submit a pull request

## License

This theme is licensed under the GPL v2 or later.

- **Theme:** Event Talenta
- **Based on:** Underscores (https://underscores.me/)
- **License:** GNU General Public License v2 or later

## Credits

- Built on [Underscores](https://underscores.me/) starter theme
- Uses [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- Icons from [Heroicons](https://heroicons.com/)

---

**Need help?** Check the [WordPress Codex](https://codex.wordpress.org/) or [WordPress Support Forums](https://wordpress.org/support/).
