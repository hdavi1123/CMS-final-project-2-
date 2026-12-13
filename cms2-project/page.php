<?php

/* What this file does in the WordPress template hierarchy?
page php is the default template for individual wordpress pages, wordpress uses it for any page that is not the front page and has no specific template

Why this file needs to exist as a separate file?
page php needs to be its own seperate file because the inner pages share one layout with title banners, images and other contact so one template can display them all without having to repeat the code for each page


How this file connects to other template files in this theme?
it calls get_header() and get_footer() for the header and footer php and it uses loops to pull each pages title, contact and any images from the wordpress admin. */

get_header();
?>

<main class="site-main">
    <?php while (have_posts()) : the_post(); ?>

        <section class="page-banner">
            <h1 class="page-title"><?php the_title(); ?></h1>
        </section>

        <?php if (has_post_thumbnail()) : ?>
            <div class="page-featured-image">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>

        <div class="page-content">
            <?php the_content(); ?>
        </div>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>




