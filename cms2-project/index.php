<?php

/* What this file does in the WordPress template hierarchy?
 The index php file is the backup template. Wordpress will use it to display content when no more specific templates (ex page.php, front-page.php) are being used

Why this file needs to exist as a separate file?
index php needs its own file because every wordpress theme needs an index.php file to work. It makes sure there is always something to display if any other templates are missing

How this file connects to other template files in this theme? 
Index php connects to other files by calling get_header() to load the header php and get_footer() to load the footer php and uses loops to display other content */

get_header();
?>

<main class="site-main">
    <div class="page-content">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Sorry, nothing was found.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>