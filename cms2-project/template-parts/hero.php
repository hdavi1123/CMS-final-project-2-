<?php
/*
 * Template part: Home Hero Banner
 *
 * a. What this template part contains?
 * The homepage hero banner: a full-width photo of the
 * falls, the site title, the tagline, and a button
 * linking to the Things to Do page.
 *
 * b. Why I extracted this into a template part?
 * The hero is a large, self-contained block. Moving it
 * out keeps front-page.php shorter and easier to read
 * (readability), I can edit the hero without touching
 * the other sections (maintainability), and it could be
 * reused on another page later (reusability).
 *
 * c. Where is this template part called from?
 * front-page.php, using
 * get_template_part('template-parts/hero').
 */

// Variables from front-page.php are not available
// inside a template part, so the image path is set here
$image_path = get_template_directory_uri() . '/images/';
?>

<!-- Hero banner: large image with the site title,
     tagline, and a button -->
<section class="hero">
    <img class="hero-image"
         src="<?php echo esc_url($image_path . 'hero.jpg'); ?>"
         alt="Horseshoe Falls in Niagara Falls">
    <div class="hero-content">
        <h1 class="hero-title"><?php bloginfo('name'); ?></h1>
        <p class="hero-tagline"><?php bloginfo('description'); ?></p>
        <a class="button"
           href="<?php echo esc_url(home_url('/things-to-do/')); ?>">
            Explore Things to Do
        </a>
    </div>
</section>