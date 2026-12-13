<?php
/**
 * Search results template.
 * Uses the main query: WordPress has already run the search
 * (from the ?s= in the URL) before this file loads.
 *
 * The results list uses "search-results-list" (not "search-results")
 * because WordPress adds "search-results" to the <body> on search pages.
 */

get_header();

global $wp_query;
$result_count = (int) $wp_query->found_posts;
?>

<main id="main" class="site-main search-results-page">

	<header class="search-header">
		<h1 class="search-header__title">
			<?php
			printf(
				esc_html__( 'Search results for “%s”', 'cms2-project' ),
				'<span class="search-header__term">' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>

		<?php if ( have_posts() ) : ?>
			<p class="search-header__count">
				<?php
				printf(
					esc_html( _n( '%d result found.', '%d results found.', $result_count, 'cms2-project' ) ),
					$result_count
				);
				?>
			</p>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>

		<ol class="search-results-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li id="post-<?php the_ID(); ?>" <?php post_class( 'search-result' ); ?>>
					<h2 class="search-result__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<p class="search-result__meta">
						<?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?>
						<?php if ( 'post' === get_post_type() ) : ?>
							· <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php endif; ?>
					</p>

					<div class="search-result__excerpt">
						<?php the_excerpt(); ?>
					</div>
				</li>
			<?php endwhile; ?>
		</ol>

		<?php
		the_posts_pagination(
			array(
				'mid_size'           => 1,
				'prev_text'          => __( '← Previous', 'cms2-project' ),
				'next_text'          => __( 'Next →', 'cms2-project' ),
				'screen_reader_text' => __( 'Search results navigation', 'cms2-project' ),
			)
		);
		?>

	<?php else : ?>

		<section class="search-empty" aria-labelledby="search-empty-title">
			<h2 id="search-empty-title" class="search-empty__title">
				<?php esc_html_e( 'No matches found', 'cms2-project' ); ?>
			</h2>
			<p><?php esc_html_e( 'Nothing on this site matched your search. Try one of these:', 'cms2-project' ); ?></p>
			<ul class="search-empty__tips">
				<li><?php esc_html_e( 'Check the spelling.', 'cms2-project' ); ?></li>
				<li><?php esc_html_e( 'Try a shorter or more general word, like "falls" or "food".', 'cms2-project' ); ?></li>
				<li><?php esc_html_e( 'Use a different word with a similar meaning.', 'cms2-project' ); ?></li>
			</ul>

			<?php get_search_form(); ?>

			<p class="search-empty__home">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Or go back to the home page', 'cms2-project' ); ?></a>
			</p>
		</section>

	<?php endif; ?>

</main>

<?php
get_footer();