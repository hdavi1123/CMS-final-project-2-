<?php
/*
 * What this file does in the WordPress template hierarchy?
 * 404.php is used automatically when a visitor goes to a URL that
 * doesn't match any page, post, or archive. Without it, WordPress
 * falls back to index.php.
 *
 * Why this file needs to exist as a separate file?
 * A broken link should not feel like a dead end. This template keeps
 * the visitor inside the theme and gives them ways to find what they
 * were looking for: a search form, a home link, and popular pages.
 *
 * How this file connects to other template files in this theme?
 * It calls get_header() and get_footer() so the page has the same
 * header and footer as the rest of the site, and get_search_form()
 * which loads searchform.php. It reuses the .page-banner, .page-title
 * and .button styles from style.css.
 */

get_header();
?>

<main id="main" class="site-main error-404">

    <section class="page-banner">
        <p class="error-404__code" aria-hidden="true">404</p>
        <h1 class="page-title">This page went over the Falls</h1>
    </section>

    <div class="page-content error-404__content">
        <p class="error-404__lead">
            We couldn’t find the page you were looking for. It may have been moved,
            or the link might be mistyped.
        </p>

        <div class="error-404__search">
            <?php get_search_form(); ?>
        </div>

        <p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="button">Back to the home page</a>
        </p>

        <?php
        // Show the main menu pages as quick links, so the visitor has somewhere to go
        if (has_nav_menu('primary')) : ?>
            <h2 class="error-404__subtitle">Popular pages</h2>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'error-404__links',
                'depth'          => 1,
                'fallback_cb'    => false,
            ));
            ?>
        <?php endif; ?>
    </div>

</main>

<?php
get_footer();