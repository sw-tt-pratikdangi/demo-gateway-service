<?php
/**
 * Brand filter dropdown for Memorial CPT
 */
/**
 * Admin filters
 */
function gateway_memorial_filters() {

	global $typenow;

	if ( $typenow !== 'memorial' ) {
		return;
	}

	/* Brand */

	$brands = get_posts( array(
		'post_type'      => 'brand',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC'
	) );

	?>

	<select name="brand_filter">

		<option value="">All Brands</option>

		<?php foreach ( $brands as $brand ) : ?>

			<option
				value="<?php echo esc_attr( $brand->ID ); ?>"
				<?php selected( $_GET['brand_filter'] ?? '', $brand->ID ); ?>>

				<?php echo esc_html( $brand->post_title ); ?>

			</option>

		<?php endforeach; ?>

	</select>

	<?php

	/* State */

	$states = get_terms( array(
		'taxonomy'   => 'region',
		'hide_empty' => false,
		//'parent'     => 1, // Change this if needed (see note below)
		'orderby'    => 'name'
	) );

	?>

	<select name="state_filter">

		<option value="">All States</option>

		<?php foreach ( $states as $state ) : ?>

			<option
				value="<?php echo esc_attr( $state->term_id ); ?>"
				<?php selected( $_GET['state_filter'] ?? '', $state->term_id ); ?>>

				<?php echo esc_html( $state->name ); ?>

			</option>

		<?php endforeach; ?>

	</select>

	<?php

}
add_action( 'restrict_manage_posts', 'gateway_memorial_filters' );

/**
 * Filter memorials by Brand
 */
add_action('pre_get_posts', function ($query) {

	global $pagenow;

	if (
		is_admin() &&
		$pagenow === 'edit.php' &&
		$query->is_main_query() &&
		$query->get('post_type') === 'memorial'
	) {
        $meta_query = array(); 

        if ( ! empty( $_GET['brand_filter'] ) ) {

            $meta_query[] = array(
                'key'     => 'brand_name',
                'value'   => '"' . absint($_GET['brand_filter']) . '"',
                'compare' => 'LIKE'
            );

        }


        if ( ! empty( $_GET['state_filter'] ) ) {

            $meta_query[] = array(
                'key'     => 'state',
                'value'   => absint( $_GET['state_filter'] ),
                'compare' => '='
            );

        }
        if ( ! empty( $meta_query ) ) {

            $query->set( 'meta_query', $meta_query );

        }

	}

});


/**
 * Add custom columns to memorial post type
 */
/**
 * Add Brand column to Memorial admin list
 */
function gateway_memorial_admin_columns( $columns ) {

	$new_columns = array();

	foreach ( $columns as $key => $value ) {

		$new_columns[ $key ] = $value;

		if ( 'title' === $key ) {
			$new_columns['memorial_brand'] = __( 'Brand', 'gateway' );
			$new_columns['memorial_state'] = __( 'State', 'gateway' );
            $new_columns['memorial_front_display'] = __( 'Display On Front', 'gateway' );
		}
	}

	return $new_columns;
}
add_filter( 'manage_memorial_posts_columns', 'gateway_memorial_admin_columns' );

/**
 * Display Brand and State columns
 */
function gateway_memorial_custom_columns( $column, $post_id ) {

	switch ( $column ) {

		case 'memorial_brand':

			$brands = get_field( 'brand_name', $post_id );

			if ( empty( $brands ) ) {
				echo '—';
				break;
			}

			if ( is_array( $brands ) ) {

				$names = array();

				foreach ( $brands as $brand ) {

					$names[] = is_object( $brand )
						? $brand->post_title
						: get_the_title( $brand );

				}

				echo esc_html( implode( ', ', $names ) );

			} elseif ( is_object( $brands ) ) {

				echo esc_html( $brands->post_title );

			} else {

				echo esc_html( get_the_title( $brands ) );

			}

		break;

		case 'memorial_state':

			$state = get_field( 'state', $post_id );

			if ( empty( $state ) ) {
				echo '—';
				break;
			}

			if ( is_object( $state ) ) {

				echo esc_html( $state->name );

			} elseif ( is_numeric( $state ) ) {

				$term = get_term( $state );

				echo $term ? esc_html( $term->name ) : '—';

			}

		break;

        case 'memorial_front_display':

            $front_display = get_field( 'front_end_display', $post_id );

            if ( empty( $front_display ) ) {
                echo '—';
                break;
            }

            echo $front_display ? 'Yes' : 'No';

        break;
	}
}
add_action(
	'manage_memorial_posts_custom_column',
	'gateway_memorial_custom_columns',
	10,
	2
);

/**
 * Register sortable Brand column
 */
function gateway_memorial_sortable_columns( $columns ) {

	$columns['memorial_brand'] = 'memorial_brand';
    $columns['memorial_state'] = 'memorial_state';
    $columns['memorial_front_display'] = 'memorial_front_display';

	return $columns;
}
add_filter( 'manage_edit-memorial_sortable_columns', 'gateway_memorial_sortable_columns' );
