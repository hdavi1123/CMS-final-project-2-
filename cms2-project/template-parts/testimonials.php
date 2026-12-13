<?php
/*
 * Template part: Testimonials
 *
 * a. What this template part contains?
 * The "What Visitors Say" section. The testimonials are
 * stored in an array of arrays (each with a quote and a
 * name) and displayed with a foreach loop.
 *
 * b. Why I extracted this into a template part?
 * It holds both data (the array) and markup, so keeping
 * it separate makes front-page.php cleaner (readability).
 * Adding or editing a testimonial only means changing
 * this one file (maintainability), and the section could
 * be reused on the About page (reusability).
 *
 * c. Where is this template part called from?
 * front-page.php, using
 * get_template_part('template-parts/testimonials').
 */

// Testimonials: each one has a quote and the person's name
$testimonials = array(
    array(
        'quote' => 'Standing next to the falls at night with the lights on was unforgettable.',
        'name'  => 'Sarah, Toronto',
    ),
    array(
        'quote' => 'The boat tour was the highlight of our whole trip. Bring a raincoat!',
        'name'  => 'James, Ottawa',
    ),
    array(
        'quote' => 'We came for the falls and stayed for the wineries.',
        'name'  => 'Priya, Hamilton',
    ),
);
?>

<!-- Testimonials: quotes from visitors -->
<section class="testimonials">
    <h2 class="section-title">What Visitors Say</h2>
    <div class="testimonial-list">
        <?php foreach ($testimonials as $testimonial) : ?>
            <blockquote class="testimonial">
                <p>"<?php echo esc_html($testimonial['quote']); ?>"</p>
                <cite><?php echo esc_html($testimonial['name']); ?></cite>
            </blockquote>
        <?php endforeach; ?>
    </div>
</section>