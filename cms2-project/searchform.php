<?php
$search_id = wp_unique_id( 'search-form-' );

?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form__label" for="<?php echo esc_attr( $search_id ); ?>">
		<?php esc_html_e( 'Search this site', 'cms2-project' ); ?>
	</label>
	<div class="search-form__row">
		<input
			type="search"
			id="<?php echo esc_attr( $search_id ); ?>"
			class="search-form__input"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php esc_attr_e( 'e.g. boat tours', 'cms2-project' ); ?>"
			required
		>
		<button type="submit" class="search-form__button">
			<?php esc_html_e( 'Search', 'cms2-project' ); ?>
		</button>
	</div>
</form>

