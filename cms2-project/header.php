<?php
/*
 * What this file does in the WordPress template hierarchy?
 * header.php is not chosen by the hierarchy on its own. It is a
 * template part that holds the top of every page (the document head,
 * the contact phone bar, the Header widget area, the site title, the
 * main nav menu, the social media icons, and the search form).
 *
 * Why this file needs to exist as a separate file?
 * header.php needs its own file because every page needs the same
 * header, so keeping it in one file avoids duplicate code and keeps
 * updates consistent throughout the whole site.
 *
 * How this file connects to other template files in this theme?
 * header.php is loaded when index.php, page.php, and front-page.php
 * call get_header(). It calls wp_head() so the styles enqueued in
 * functions.php load, wp_nav_menu() to display the menu registered in
 * functions.php, and dynamic_sidebar() to display the Header widget
 * area registered in functions.php. It also uses get_option() to read
 * the phone number and checkbox saved on the Theme Contact Info
 * settings page (registered in functions.php).
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

    <?php
    // Contact phone bar: PHP only prints this markup when the
    // "Display phone in header" checkbox is checked AND a phone number
    // has been saved. If unchecked, nothing is sent to the browser at all.
    $niagara_phone = get_option('niagara_phone');
    if ('1' === get_option('niagara_show_phone', '1') && ! empty($niagara_phone)) : ?>
        <div class="top-bar">
            <a class="header-phone" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $niagara_phone)); ?>">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <?php echo esc_html($niagara_phone); ?>
            </a>
        </div>
    <?php endif; ?>

    <?php // Header widget area: only prints if the content manager has added widgets ?>
    <?php if (is_active_sidebar('header-widget-area')) : ?>
        <div class="header-widgets">
            <?php dynamic_sidebar('header-widget-area'); ?>
        </div>
    <?php endif; ?>

    <!-- Main header row: title, menu, and tools (flex row on desktop) -->
    <div class="header-main">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-title">
                <?php bloginfo('name'); ?>
            </a>
        </div>

        <nav class="main-nav" aria-label="Main navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
            ));
            ?>
        </nav>

        <div class="header-tools">
            <!-- Social media icons (Font Awesome). aria-hidden hides the icon from
                 screen readers; the screen-reader-text span gives each link a name -->
            <ul class="social-links" aria-label="Social media">
                <li>
                    <a href="https://www.instagram.com/niagarafallstourismcanada/" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        <span class="screen-reader-text">Instagram (opens in a new tab)</span>
                    </a>
                </li>
                <li>
                    <a href="https://www.facebook.com/NiagaraFallsTourismCanada" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                        <span class="screen-reader-text">Facebook (opens in a new tab)</span>
                    </a>
                </li>
                <li>
                    <a href="https://www.tiktok.com/@niagarafallstourism" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
                        <span class="screen-reader-text">TikTok (opens in a new tab)</span>
                    </a>
                </li>
                <li>
                    <a href="https://www.youtube.com/user/NiagaraFallsTourism" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                        <span class="screen-reader-text">YouTube (opens in a new tab)</span>
                    </a>
                </li>
            </ul>

            <div class="site-search">
                <?php get_search_form(); ?>
            </div>
        </div>
    </div>
</header>