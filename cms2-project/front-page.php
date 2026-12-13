<?php
/*
 * What this file does in the WordPress template hierarchy?
 * front-page.php is the highest priority template for the
 * site's homepage. WordPress uses it for the front page of
 * the site before checking page.php or index.php.
 *
 * Why this file needs to exist as a separate file?
 * front-page.php exists as a separate file because it needs
 * its own template instead of using page.php. This is
 * because the homepage has a unique layout with hero
 * banners, testimonials, and other sections that the inner
 * pages don't share.
 *
 * How this file connects to other template files in this theme?
 * It calls get_header() and get_footer() to load header.php
 * and footer.php, loads the hero and testimonials sections
 * from the template-parts folder with get_template_part(),
 * and uses styles loaded through functions.php.
 */

get_header();

// The location of the theme's images folder
$image_path = get_template_directory_uri() . '/images/';

// Highlight cards: each one has an image, title, and short
// description. Displayed as 6 Bootstrap cards.
$highlights = array(
    array(
        'image' => 'highlight-1.jpg',
        'title' => 'Boat Tours',
        'text'  => 'Feel the mist as you sail right up to the base of the Horseshoe Falls.',
    ),
    array(
        'image' => 'highlight-2.jpg',
        'title' => 'Clifton Hill',
        'text'  => 'Arcades, rides, and bright lights just steps from the falls.',
    ),
    array(
        'image' => 'highlight-3.jpg',
        'title' => 'Wine Country',
        'text'  => 'Award-winning wineries a short drive away in Niagara-on-the-Lake.',
    ),
    array(
        'image' => 'highlight-4.jpg',
        'title' => 'Skylon Tower',
        'text'  => 'Ride the glass elevator up for a bird\'s-eye view of both falls.',
    ),
    array(
        'image' => 'highlight-5.jpg',
        'title' => 'Journey Behind the Falls',
        'text'  => 'Walk through tunnels carved into the rock to stand behind the rushing water.',
    ),
    array(
        'image' => 'highlight-6.jpg',
        'title' => 'Whirlpool Aero Car',
        'text'  => 'Glide above the swirling Niagara Whirlpool in a historic cable car.',
    ),
);
?>

<main class="site-main">

    <?php // Hero banner (template-parts/hero.php) ?>
    <?php get_template_part('template-parts/hero'); ?>

    <!-- Intro: text comes from the Home page editor -->
    <section class="intro">
        <div class="intro-text">
            <?php while (have_posts()) : the_post(); ?>
                <?php the_content(); ?>
            <?php endwhile; ?>
        </div>
        <div class="intro-image">
            <img src="<?php echo esc_url($image_path . 'intro.jpg'); ?>"
                 alt="View of the Niagara River">
        </div>
    </section>

    <!-- Highlights: six Bootstrap cards in a responsive grid.
         1 column on mobile, 2 on tablets, 3 on desktop -->
    <section class="highlights">
        <h2 class="section-title">Top Highlights</h2>
        <div class="row g-4">
            <?php foreach ($highlights as $highlight) : ?>
                <?php $img = $image_path . $highlight['image']; ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card h-100">
                        <img class="card-img-top"
                             src="<?php echo esc_url($img); ?>"
                             alt="<?php echo esc_attr($highlight['title']); ?>">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?php echo esc_html($highlight['title']); ?>
                            </h3>
                            <p class="card-text">
                                <?php echo esc_html($highlight['text']); ?>
                            </p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php // Testimonials (template-parts/testimonials.php) ?>
    <?php get_template_part('template-parts/testimonials'); ?>

</main>

<?php get_footer(); ?>