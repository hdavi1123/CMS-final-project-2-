<?php
/*
 * What this file does in the WordPress template hierarchy?
 * footer.php is a template part, so it is not chosen by the
 * hierarchy itself. It holds the bottom of every page,
 * including the Footer widget area (Destination Quick Info),
 * three columns of footer menus, the contact email and
 * business hours, and the closing HTML tags.
 *
 * Why this file needs to exist as a separate file?
 * footer.php needs its own file because the footer is the
 * same on every page, so keeping it in one file avoids
 * duplicate code and makes it easy to update.
 *
 * How this file connects to other template files in this theme?
 * It is loaded by get_footer() in index.php, page.php, and
 * front-page.php. It displays the Footer widget area with
 * dynamic_sidebar() and the three footer menus with
 * wp_nav_menu(), both registered in functions.php. It reads
 * the email and business hours saved on the Theme Contact
 * Info settings page with get_option(), and calls wp_footer()
 * so WordPress and plugins can add scripts before the
 * closing body tag.
 */

// The three footer menu locations registered in functions.php.
// Each one has a default heading, used if the menu has no name.
$footer_menus = array(
    'footer-menu-1' => 'Attractions',
    'footer-menu-2' => 'Food & Drink',
    'footer-menu-3' => 'Travel Resources',
);

// Contact info saved on the Theme Contact Info settings page
$niagara_email = get_option('niagara_email');
$niagara_hours = niagara_hours_label();
?>

<footer class="site-footer" role="contentinfo">

    <?php // Footer widget area: shown above the menus, only if widgets were added ?>
    <?php if (is_active_sidebar('footer')) : ?>
        <div class="footer-widgets">
            <?php dynamic_sidebar('footer'); ?>
        </div>
    <?php endif; ?>

    <nav class="footer-nav" aria-label="Footer links">
        <div class="footer-columns">

            <?php
            $count = 1;
            foreach ($footer_menus as $location => $default_title) :

                // Skip a column if no menu is assigned to it
                if (!has_nav_menu($location)) {
                    continue;
                }

                // Use the menu's name from WP Admin as the
                // heading, so the content manager controls it
                $title = wp_get_nav_menu_name($location);
                if (!$title) {
                    $title = $default_title;
                }

                $heading_id = 'footer-heading-' . $count;
                $count++;
            ?>

                <section class="footer-column"
                         aria-labelledby="<?php echo esc_attr($heading_id); ?>">
                    <h2 id="<?php echo esc_attr($heading_id); ?>"
                        class="footer-heading">
                        <?php echo esc_html($title); ?>
                    </h2>
                    <?php
                    wp_nav_menu(array(
                        // Which registered location to display
                        'theme_location' => $location,
                        // No extra wrapper div around the list
                        'container'      => false,
                        // Reuse the existing footer link styles
                        'menu_class'     => 'footer-links',
                        // Only top-level links (no dropdowns)
                        'depth'          => 1,
                        // Show nothing if no menu is assigned
                        'fallback_cb'    => false,
                    ));
                    ?>
                </section>

            <?php endforeach; ?>

        </div>
    </nav>

    <?php // Contact line: each part only prints if a value was saved ?>
    <?php if ($niagara_email || $niagara_hours) : ?>
        <div class="footer-contact">
            <?php if ($niagara_email) : ?>
                <a href="mailto:<?php echo esc_attr(antispambot($niagara_email)); ?>">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <?php echo esc_html(antispambot($niagara_email)); ?>
                </a>
            <?php endif; ?>

            <?php if ($niagara_hours) : ?>
                <span>
                    <i class="fa-solid fa-clock" aria-hidden="true"></i>
                    Open <?php echo esc_html($niagara_hours); ?>
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <p class="footer-copyright">
        &copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>