<?php
/**
 * State Dropdown (Only Child Terms)
 */
function gateway_region_state_dropdown() {

	$terms = get_terms(
		array(
			'taxonomy'   => 'region',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	$output  = '<select name="region_state" required>';
	$output .= '<option value="">Select State</option>';

	foreach ( $terms as $term ) {

		// Skip parent terms (Countries)
		if ( $term->parent == 0 ) {
			continue;
		}

		$output .= sprintf(
			'<option value="%s">%s</option>',
			esc_attr( $term->term_id ),
			esc_html( $term->name )
		);
	}

	$output .= '</select>';

	return $output;
}

add_shortcode(
	'state_dropdown',
	'gateway_region_state_dropdown'
);