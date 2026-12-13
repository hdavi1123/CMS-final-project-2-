<?php
/*
 * What this file does in the WordPress template hierarchy?
 * functions.php is not a part of the template hierarchy. WordPress loads
 * it automatically on every request, before any template file, to set up
 * the site's theme features.
 *
 * Why this file needs to exist as a separate file?
 * It keeps the setup (loading styles, registering menus, enabling
 * features) in one place that is separate from the HTML layout in the
 * template files.
 *
 * How this file connects to other template files in this theme?
 * It pushes the style.css that header.php outputs through wp_head(), it
 * registers the main menu and Header widget area displayed in
 * header.php, the three footer menus displayed in footer.php, and it
 * enables the featured images used by page.php.
 */

// Set up theme features
function cms2_project_setup() {
    // Lets WordPress manage the title tag
    add_theme_support('title-tag');

    // Enables featured images for pages
    add_theme_support('post-thumbnails');

    // Registers the menu locations: one for the header and
    // three for the footer columns, so the content manager can
    // control each footer column separately in Appearance > Menus
    register_nav_menus(array(
        'primary'       => 'Primary Menu',
        'footer-menu-1' => 'Footer Column 1',
        'footer-menu-2' => 'Footer Column 2',
        'footer-menu-3' => 'Footer Column 3',
    ));
}
// Runs when WordPress loads the theme, so the features are ready
// before any page displays
add_action('after_setup_theme', 'cms2_project_setup');

// Load fonts, Bootstrap, icons, and the theme stylesheet
function cms2_project_styles() {

    /*
     * FONTS: Fraunces (headings) and Karla (body text) from Google Fonts.
     * Why: I chose Frauces and karla because I felt they fit the 
     * soft vibe of the site
     * body text easy to read against the navy and lavender palette.]
     * How: loaded from the Google Fonts CDN with wp_enqueue_style()
     * instead of @import in style.css, so WordPress manages the
     * loading order. The fonts are applied in style.css through the
     * --font-heading and --font-body custom properties.
     */
    wp_enqueue_style(
        'cms2-project-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Karla:wght@400;600&display=swap',
        array(),
        null
    );

    // Bootstrap CSS from the jsDelivr CDN
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    // Font Awesome: font icon library used for the social
    // media icons in header.php
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
        array(),
        '6.5.2'
    );

    // get_stylesheet_uri() returns the URL of the theme's style.css
    // Depends on the files above so it loads last and can override them
    wp_enqueue_style(
        'cms2-project-style',
        get_stylesheet_uri(),
        array('bootstrap', 'cms2-project-fonts', 'font-awesome')
    );

    // Bootstrap JS (needed for interactive parts like the
    // mobile navbar toggle). "true" loads it in the footer
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );
}
// Runs when WordPress is loading styles and scripts for the page
add_action('wp_enqueue_scripts', 'cms2_project_styles');

// Register the "Header" widget area
function cms2_project_widgets_init() {
    register_sidebar(array(
        'name'          => __('Header', 'cms2-project'),
        'id'            => 'header-widget-area',
        'description'   => __('Appears at the very top of the site header, above all other header content.', 'cms2-project'),
        // %1$s = unique widget ID, %2$s = widget type class
        'before_widget' => '<div id="%1$s" class="header-widget %2$s">',
        'after_widget'  => '</div>',
        // h2 keeps the heading order correct (the header comes
        // before the page's h1). Block widgets print their own
        // headings; these apply to classic widgets
        'before_title'  => '<h2 class="header-widget-title">',
        'after_title'   => '</h2>',
    ));
}
// widgets_init is the hook WordPress uses to register widget areas
add_action('widgets_init', 'cms2_project_widgets_init');




/*  Theme Contact Info settings page  */

function niagara_contact_menu() {
    add_options_page( 'Theme Contact Info', 'Theme Contact Info', 'manage_options', 'theme-contact-info', 'niagara_contact_page_html' );
}
add_action( 'admin_menu', 'niagara_contact_menu' );

function niagara_hours_choices() {
    return array(
        'mon-fri'     => 'Mon–Fri',
        'seven-days'  => '7 days a week',
        'appointment' => 'By appointment',
    );
}

function niagara_contact_settings() {
    register_setting( 'niagara_contact_group', 'niagara_phone', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'niagara_contact_group', 'niagara_email', array( 'sanitize_callback' => 'sanitize_email' ) );
    register_setting( 'niagara_contact_group', 'niagara_show_phone', array( 'sanitize_callback' => 'niagara_sanitize_checkbox', 'default' => '1' ) );
    register_setting( 'niagara_contact_group', 'niagara_hours', array( 'sanitize_callback' => 'niagara_sanitize_hours', 'default' => 'mon-fri' ) );

    add_settings_section( 'niagara_contact_section', 'Contact Details', '__return_false', 'theme-contact-info' );

    add_settings_field( 'niagara_phone', 'Phone number', 'niagara_phone_field', 'theme-contact-info', 'niagara_contact_section' );
    add_settings_field( 'niagara_email', 'Email address', 'niagara_email_field', 'theme-contact-info', 'niagara_contact_section' );
    add_settings_field( 'niagara_show_phone', 'Display phone in header', 'niagara_show_phone_field', 'theme-contact-info', 'niagara_contact_section' );
    add_settings_field( 'niagara_hours', 'Business hours format', 'niagara_hours_field', 'theme-contact-info', 'niagara_contact_section' );
}
add_action( 'admin_init', 'niagara_contact_settings' );

function niagara_sanitize_checkbox( $value ) {
    return ( '1' === $value ) ? '1' : '0';
}
function niagara_sanitize_hours( $value ) {
    return array_key_exists( $value, niagara_hours_choices() ) ? $value : 'mon-fri';
}

function niagara_phone_field() {
    printf( '<input type="text" name="niagara_phone" value="%s" class="regular-text">', esc_attr( get_option( 'niagara_phone' ) ) );
}
function niagara_email_field() {
    printf( '<input type="email" name="niagara_email" value="%s" class="regular-text">', esc_attr( get_option( 'niagara_email' ) ) );
}
function niagara_show_phone_field() {
    printf( '<label><input type="checkbox" name="niagara_show_phone" value="1" %s> Show the phone number in the header</label>',
        checked( get_option( 'niagara_show_phone', '1' ), '1', false ) );
}
function niagara_hours_field() {
    $current = get_option( 'niagara_hours', 'mon-fri' );
    echo '<select name="niagara_hours">';
    foreach ( niagara_hours_choices() as $key => $label ) {
        printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
    }
    echo '</select>';
}

function niagara_contact_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) return;
    ?>
    <div class="wrap">
        <h1>Theme Contact Info</h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'niagara_contact_group' );
            do_settings_sections( 'theme-contact-info' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}


/* Turns the saved hours key (e.g. 'seven-days') into its label ('7 days a week') */
function niagara_hours_label() {
    $choices = niagara_hours_choices();
    $key     = get_option('niagara_hours', 'mon-fri');
    return isset($choices[$key]) ? $choices[$key] : '';
}

/* Footer widget area, displayed above the footer menus */
function niagara_footer_widget_area() {
    register_sidebar(array(
        'name'          => 'Footer',
        'id'            => 'footer',
        'description'   => 'Destination Quick Info, shown above the footer menus.',
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="footer-widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'niagara_footer_widget_area');

/*
 * [button] shortcode: displays a Bootstrap button that links to a URL.
 * Usage: [button label="Book a Boat Tour" url="https://example.com"]
 * Missing arguments fall back to the defaults ("Click here" and "#").
 */
function niagara_button_shortcode($atts) {
    // Merge the user's arguments with the defaults
    $atts = shortcode_atts(array(
        'label' => 'Click here',
        'url'   => '#',
    ), $atts, 'button');

    // esc_url() removes unsafe URLs (like javascript:) and returns ''.
    // If that happens, fall back to the safe default '#'.
    $url = esc_url($atts['url']);
    if ('' === $url) {
        $url = '#';
    }

    // esc_html() turns < > " ' & into harmless text, so HTML or
    // scripts in the label are displayed, not run.
    // Shortcodes must return their output, not echo it.
    return '<a href="' . $url . '" class="btn btn-primary">' . esc_html($atts['label']) . '</a>';
}
add_shortcode('button', 'niagara_button_shortcode');