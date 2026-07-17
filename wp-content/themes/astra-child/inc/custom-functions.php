<?php

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Add your custom helper functions here.
 */

function gateway_brand_listing_shortcode()
{

	$query = new WP_Query([
		'post_type'      => 'brand',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC'
	]);

	ob_start();

	if ($query->have_posts()) :

		echo '<div class="brand-grid">';

		while ($query->have_posts()) :
			$query->the_post();

			$logo = get_field('brand_logo');

?>

			<div class="brand-card">

				<?php if ($logo): ?>
					<a href="<?php echo get_permalink(); ?>">
						<img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title(); ?>" />
					</a>
				<?php endif; ?>

			</div>

	<?php

		endwhile;

		echo '</div>';

		wp_reset_postdata();

	endif;

	return ob_get_clean();
}

add_shortcode('brand_listing', 'gateway_brand_listing_shortcode');

/*****
 * 
 */

function astra_brand_locations_shortcode()
{

	if (! is_singular('brand')) {
		return '';
	}

	ob_start();
	$locations = new WP_Query(
		array(
			'post_type'      => 'location',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'     => 'brand',
					'value'   => get_the_ID(),
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
	if (! $locations->have_posts()) {
		return;
	}
	?>

	<section class="brand-locations">

		<div class="ast-container">

			<div class="location-grid">

				<?php while ($locations->have_posts()) : $locations->the_post();

					$address = get_field('address');
					$phone   = get_field('phone');
					$email   = get_field('email');
					$google_map_link   = get_field('google_map_link');

				?>

					<article class="location-card">

						<h3>

							<?php the_title(); ?>

						</h3>

						<?php if ($address) : ?>

							<div class="location-row">

								<i class="fa-solid fa-location-dot"></i> &nbsp;&nbsp;<span><?php echo esc_html($address); ?></span>

							</div>

						<?php endif; ?>

						<?php if ($phone) : ?>

							<div class="location-row">

								<i class="fa-solid fa-phone"></i>&nbsp;&nbsp;

								<a href="tel:<?php echo esc_attr($phone); ?>">

									<?php echo esc_html($phone); ?>

								</a>

							</div>

						<?php endif; ?>

						<?php if ($email) : ?>

							<div class="location-row">

								<i class="fa-solid fa-envelope"></i>&nbsp;&nbsp;

								<a href="mailto:<?php echo esc_attr($email); ?>">

									<?php echo esc_html($email); ?>

								</a>

							</div>

						<?php endif; ?>

						<?php if ($google_map_link) : ?>

							<div class="location-row">

								<i class="fa-solid fa-map-pin"></i>&nbsp;&nbsp;

								<a href="<?php echo esc_url($google_map_link); ?>" target="_blank">
									View on Google Maps
								</a>

							</div>

						<?php endif; ?>
						<div class="contact-button-location">

							<a href="<?php echo get_permalink(); ?>" class="fl-button">
								Contact Us
							</a>

						</div>
					</article>

				<?php endwhile; ?>

			</div>

		</div>

	</section>

<?php wp_reset_postdata();

	return ob_get_clean();
}

add_shortcode(
	'brand_locations',
	'astra_brand_locations_shortcode'
);


/**
 * Brand Services
 *
 * Usage:
 * [brand_services]
 */

function astra_brand_services_shortcode()
{

	if (! is_singular('brand')) {
		return '';
	}

	ob_start();

	$service_ids = get_field('services');

	if (empty($service_ids)) {
		return;
	}

	$services = new WP_Query(
		array(
			'post_type'      => 'service',
			'post__in'       => $service_ids,
			'orderby'        => 'post__in',
			'posts_per_page' => -1,
		)
	);
?>

	<section class="service-grid">

		<?php while ($services->have_posts()) : $services->the_post();

			$image = get_the_post_thumbnail_url(
				get_the_ID(),
				'large'
			);

			$excerpt = get_the_excerpt();

		?>

			<article class="service-card">

				<?php if ($image) : ?>

					<div class="service-image">

						<img
							src="<?php echo esc_url($image); ?>"
							alt="<?php the_title_attribute(); ?>">

					</div>

				<?php endif; ?>

				<div class="service-content">

					<h3>

						<?php the_title(); ?>

					</h3>

					<p>

						<?php echo esc_html($excerpt); ?>

					</p>

				</div>

			</article>

		<?php endwhile; ?>

	</section>

<?php wp_reset_postdata();

	return ob_get_clean();
}

add_shortcode(
	'brand_services',
	'astra_brand_services_shortcode'
);


/**
 * Location Contact Shortcode
 *
 * Usage:
 * [location_contact]
 */

function astra_location_contact_shortcode()
{

	if (! is_singular('location')) {
		return '';
	}

	ob_start();


	defined('ABSPATH') || exit;

	$address = get_field('address');
	$phone   = get_field('phone');
	$email   = get_field('email');
?>

	<div class="location-contact-single">

		<h1><?php the_title(); ?></h1>

		<?php if ($address) : ?>

			<div class="location-item address">

				<i class="fa-solid fa-location-dot"></i>

				<span><?php echo esc_html($address); ?></span>

			</div>

		<?php endif; ?>

		<?php if ($phone) : ?>

			<div class="location-item phone">

				<i class="fa-solid fa-phone"></i>

				<strong>Phone:</strong>

				<a href="tel:<?php echo esc_attr($phone); ?>">
					<?php echo esc_html($phone); ?>
				</a>

			</div>

		<?php endif; ?>

		<?php if ($email) : ?>

			<div class="location-item email">

				<i class="fa-solid fa-envelope"></i>

				<strong>Email:</strong>

				<a href="mailto:<?php echo esc_attr($email); ?>">
					<?php echo esc_html($email); ?>
				</a>

			</div>

		<?php endif; ?>

	</div>
<?php
	return ob_get_clean();
}

add_shortcode(
	'location_contact',
	'astra_location_contact_shortcode'
);


/**
 * Location Brand Services
 *
 * Usage:
 * [location_brand_services]
 */

function astra_location_brand_services_shortcode()
{

	if (! is_singular('location')) {
		return '';
	}

	// Get Brand ID from current Location
	$brand_id = get_field('brand');

	if (empty($brand_id)) {
		return '';
	}

	// If ACF returns a WP_Post object
	if (is_object($brand_id)) {
		$brand_id = $brand_id->ID;
	}

	// Get Services from Brand
	$service_ids = get_field(
		'services',
		$brand_id
	);

	if (empty($service_ids)) {
		return '';
	}

	ob_start();

	$services = new WP_Query(
		array(
			'post_type'      => 'service',
			'post__in'       => $service_ids,
			'orderby'        => 'post__in',
			'posts_per_page' => -1,
		)
	);
?>

	<section class="service-grid">

		<?php while ($services->have_posts()) : $services->the_post();

			$image   = get_the_post_thumbnail_url(
				get_the_ID(),
				'large'
			);

			$excerpt = get_the_excerpt();
		?>

			<article class="service-card">

				<?php if ($image) : ?>

					<div class="service-image">

						<img
							src="<?php echo esc_url($image); ?>"
							alt="<?php the_title_attribute(); ?>">

					</div>

				<?php endif; ?>

				<div class="service-content">

					<h3><?php the_title(); ?></h3>

					<p><?php echo esc_html($excerpt); ?></p>

				</div>

			</article>

		<?php endwhile; ?>

	</section>

<?php

	wp_reset_postdata();

	return ob_get_clean();
}

add_shortcode(
	'location_brand_services',
	'astra_location_brand_services_shortcode'
);

/**
 * Location Map Shortcode
 *
 * Usage:
 * [location_map]
 * [location_map zoom="16" height="500" maptype="satellite"]
 */

function astra_location_map_shortcode($atts)
{

	if (! is_singular('location')) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'zoom'     => 15,
			'height'   => 500,
			'width'    => '100%',
			'maptype'  => 'roadmap', // roadmap | satellite
			'loading'  => 'lazy',
			'class'    => '',
		),
		$atts,
		'location_map'
	);

	$lat = get_field('latitude');
	$lng = get_field('longitude');

	if (empty($lat) || empty($lng)) {
		return '';
	}

	$src = sprintf(
		'https://www.google.com/maps?q=%1$s,%2$s&z=%3$d&t=%4$s&output=embed',
		rawurlencode($lat),
		rawurlencode($lng),
		(int) $atts['zoom'],
		$atts['maptype'] === 'satellite' ? 'k' : 'm'
	);

	ob_start();
?>

	<div class="location-map <?php echo esc_attr($atts['class']); ?>">

		<iframe
			src="<?php echo esc_url($src); ?>"
			width="<?php echo esc_attr($atts['width']); ?>"
			height="<?php echo esc_attr($atts['height']); ?>"
			style="border:0;"
			allowfullscreen
			loading="<?php echo esc_attr($atts['loading']); ?>"
			referrerpolicy="no-referrer-when-downgrade">
		</iframe>

	</div>

<?php

	return ob_get_clean();
}

add_shortcode(
	'location_map',
	'astra_location_map_shortcode'
);

/***** Location Search Shortcode *****/
add_shortcode(
	'location_search',
	'astra_location_search_shortcode'
);

function astra_location_search_shortcode()
{

	ob_start();

?>
	<section class="location-search">

		<h2>Search Locations</h2>

		<form id="location-search-form">

			<div class="search-grid">

				<div>

					<label>Brand</label>

					<?php

					$brands = get_posts([
						'post_type' => 'brand',
						'posts_per_page' => -1,
						'orderby' => 'title',
						'order' => 'ASC'
					]);

					?>

					<select name="brand">

						<option value="">All Brands</option>

						<?php

						foreach ($brands as $brand) {

						?>

							<option value="<?php echo $brand->ID; ?>">

								<?php echo esc_html($brand->post_title); ?>

							</option>

						<?php

						}

						?>

					</select>

				</div>

				<div>

					<label>Zip Code</label>

					<input
						type="text"
						name="zip_code"
						placeholder="Enter Zip Code">

				</div>

				<div>

					<label>Address</label>

					<input
						type="text"
						name="address"
						placeholder="Street Address">

				</div>

				<div class="location-search-actions">

					<button type="submit">

						Search

					</button>
					<button type="button"
						id="clear-location-filter"
						class="location-clear-btn">
						Clear
					</button>

				</div>

			</div>

		</form>
		<?php
		$paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;

		$args = array(
			'post_type'      => 'location',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'paged'          => $paged,
			'orderby'        => 'title',
			'order'          => 'ASC',
		);

		$locations = new WP_Query($args);
		?>

		<div id="location-results">

			<?php


			if ($locations->have_posts()) :

				//echo '<div class="location-grid">';

				while ($locations->have_posts()) :

					$locations->the_post();

			?>
					<?php

					$brand = get_field('brand');
					$address = get_field('address');
					$phone = get_field('phone');
					$email = get_field('email');
					$google_map_link = get_field('google_map_link');

					?>

					<article class="location-card">

						<h3>

							<?php the_title(); ?>

						</h3>

						<?php if ($address) : ?>

							<div class="location-row">

								<i class="fa-solid fa-location-dot"></i> &nbsp;&nbsp;<span><?php echo esc_html($address); ?></span>

							</div>

						<?php endif; ?>

						<?php if ($phone) : ?>

							<div class="location-row">

								<i class="fa-solid fa-phone"></i>&nbsp;&nbsp;

								<a href="tel:<?php echo esc_attr($phone); ?>">

									<?php echo esc_html($phone); ?>

								</a>

							</div>

						<?php endif; ?>

						<?php if ($email) : ?>

							<div class="location-row">

								<i class="fa-solid fa-envelope"></i>&nbsp;&nbsp;

								<a href="mailto:<?php echo esc_attr($email); ?>">

									<?php echo esc_html($email); ?>

								</a>

							</div>

						<?php endif; ?>

						<?php if ($google_map_link) : ?>

							<div class="location-row">

								<i class="fa-solid fa-map-pin"></i>&nbsp;&nbsp;

								<a href="<?php echo esc_url($google_map_link); ?>" target="_blank">
									View on Google Maps
								</a>

							</div>

						<?php endif; ?>
						<div class="contact-button-location">

							<a href="<?php echo get_permalink(); ?>" class="fl-button">
								Contact Us
							</a>

						</div>
					</article>
			<?php

				endwhile;

				//echo '</div>';

				// if ( $locations->max_num_pages > 1 ) :

				// 	astra_location_pagination($locations);

				// endif;

				wp_reset_postdata();

			else :

				echo '<p>No locations found.</p>';

			endif;

			?>

		</div>


	</section>
	<?php

	return ob_get_clean();
}


add_action(
	'wp_ajax_location_search',
	'astra_ajax_location_search'
);

add_action(
	'wp_ajax_nopriv_location_search',
	'astra_ajax_location_search'
);

function astra_ajax_location_search()
{

	$meta_query = [
		'relation' => 'AND'
	];

	if (!empty($_POST['brand'])) {

		$meta_query[] = [
			'key' => 'brand',
			'value' => intval($_POST['brand']),
			'compare' => '='
		];
	}

	if (!empty($_POST['zip_code'])) {

		$meta_query[] = [
			'key' => 'zip_code',
			'value' => sanitize_text_field($_POST['zip_code']),
			'compare' => 'LIKE'
		];
	}

	if (!empty($_POST['address'])) {

		$meta_query[] = [
			'key' => 'address',
			'value' => sanitize_text_field($_POST['address']),
			'compare' => 'LIKE'
		];
	}

	$query = new WP_Query([

		'post_type' => 'location',

		'posts_per_page' => -1,

		'meta_query' => $meta_query

	]);

	if ($query->have_posts()) {

		while ($query->have_posts()) {

			$query->the_post();

			$address = get_field('address');
			$phone   = get_field('phone');
			$email   = get_field('email');
			$google_map_link   = get_field('google_map_link');

	?>

			<article class="location-card">

				<h3>

					<?php the_title(); ?>

				</h3>

				<?php if ($address) : ?>

					<div class="location-row">

						<i class="fa-solid fa-location-dot"></i> &nbsp;&nbsp;<span><?php echo esc_html($address); ?></span>

					</div>

				<?php endif; ?>

				<?php if ($phone) : ?>

					<div class="location-row">

						<i class="fa-solid fa-phone"></i>&nbsp;&nbsp;

						<a href="tel:<?php echo esc_attr($phone); ?>">

							<?php echo esc_html($phone); ?>

						</a>

					</div>

				<?php endif; ?>

				<?php if ($email) : ?>

					<div class="location-row">

						<i class="fa-solid fa-envelope"></i>&nbsp;&nbsp;

						<a href="mailto:<?php echo esc_attr($email); ?>">

							<?php echo esc_html($email); ?>

						</a>

					</div>

				<?php endif; ?>

				<?php if ($google_map_link) : ?>

					<div class="location-row">

						<i class="fa-solid fa-map-pin"></i>&nbsp;&nbsp;

						<a href="<?php echo esc_url($google_map_link); ?>" target="_blank">
							View on Google Maps
						</a>

					</div>

				<?php endif; ?>
				<div class="contact-button-location">

					<a href="<?php echo get_permalink(); ?>" class="fl-button">
						Contact Us
					</a>

				</div>
			</article>
	<?php
		}
	} else {

		echo '<p>No locations found.</p>';
	}

	wp_reset_postdata();

	wp_die();
}


function astra_location_pagination($query)
{

	if ($query->max_num_pages <= 1) {
		return;
	}

	echo '<div class="location-pagination">';

	for ($i = 1; $i <= $query->max_num_pages; $i++) {

		echo '<a href="#" class="page-number" data-page="' . $i . '">';

		echo $i;

		echo '</a>';
	}

	echo '</div>';
}



/**
 * Location permalink
 * Example:
 * /brand-slug/location-slug
 */
function astra_location_permalink($permalink, $post)
{

	if ('location' !== $post->post_type) {
		return $permalink;
	}

	$brand = get_field('brand', $post->ID);

	if (empty($brand)) {
		return $permalink;
	}

	// ACF Post Object returning Post ID
	if (is_numeric($brand)) {
		$brand = get_post($brand);
	}

	if (! $brand instanceof WP_Post) {
		return $permalink;
	}

	return home_url('/' . $brand->post_name . '/' . $post->post_name . '/');
}

add_filter('post_type_link', 'astra_location_permalink', 10, 2);


/**
 * Rewrite:
 * /brand-slug/location-slug
 */
function astra_location_rewrite()
{

	add_rewrite_rule(
		'^([^/]+)/([^/]+)/?$',
		'index.php?post_type=location&name=$matches[2]',
		'top'
	);
}

add_action('init', 'astra_location_rewrite');

/**
 * Post Published Date Shortcode
 * Usage: [post_published_date]
 */
function astra_post_published_date_shortcode()
{

	if (! is_singular()) {
		return '';
	}

	$date = get_the_date('F j, Y');

	ob_start();
	?>

	<div class="post-published-date">
		<i class="fa-regular fa-calendar"></i>
		<span class="published-label">Published</span>
		<span class="published-date"><?php echo esc_html($date); ?></span>
	</div>

<?php
	return ob_get_clean();
}
add_shortcode('post_published_date', 'astra_post_published_date_shortcode');

/**
 * Blog Posts Shortcode
 *
 * Usage:
 * [blog_posts]
 * [blog_posts posts="6"]
 * [blog_posts category="news"]
 */

function astra_blog_posts_shortcode($atts)
{

	$atts = shortcode_atts(
		array(
			'posts'    => 3,
			'category' => '',
		),
		$atts,
		'blog_posts'
	);

	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => intval($atts['posts']),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if (! empty($atts['category'])) {
		$args['category_name'] = sanitize_text_field($atts['category']);
	}

	$query = new WP_Query($args);

	if (! $query->have_posts()) {
		return '<p>No blog posts found.</p>';
	}

	ob_start();
?>

	<div class="astra-blog-grid">

		<?php while ($query->have_posts()) : $query->the_post(); ?>

			<article class="astra-blog-card">

				<a href="<?php the_permalink(); ?>" class="astra-blog-image">

					<?php
					if (has_post_thumbnail()) {

						the_post_thumbnail(
							'large',
							array(
								'loading' => 'lazy',
							)
						);
					} else {
					?>

						<img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/placeholder.jpg'); ?>" alt="<?php the_title_attribute(); ?>">

					<?php
					}
					?>

				</a>

				<div class="astra-blog-content">

					<h3 class="astra-blog-title">

						<a href="<?php the_permalink(); ?>">

							<?php the_title(); ?>

						</a>

					</h3>

					<p class="astra-blog-excerpt">

						<?php echo wp_trim_words(get_the_excerpt(), 22); ?>

					</p>

				</div>

			</article>

		<?php endwhile; ?>

	</div>

<?php

	wp_reset_postdata();

	return ob_get_clean();
}

add_shortcode(
	'blog_posts',
	'astra_blog_posts_shortcode'
);



/**
 * Birth Year Dropdown
 */
function memorial_birth_year_dropdown()
{

	$current_year = date('Y');

	$output  = '<select name="birth_year" required>';
	$output .= '<option value="" selected disabled hidden>Select Birth Year *</option>';

	for ($year = $current_year; $year >= 1900; $year--) {
		$output .= '<option value="' . esc_attr($year) . '">' . esc_html($year) . '</option>';
	}

	$output .= '</select>';

	return $output;
}
add_shortcode('birth_year_dropdown', 'memorial_birth_year_dropdown');


/**
 * Death Year Dropdown
 */
function memorial_death_year_dropdown()
{

	$current_year = date('Y');

	$output  = '<select name="death_year" required>';
	$output .= '<option value="" selected disabled hidden>Select Death Year *</option>';

	for ($year = $current_year; $year >= 1900; $year--) {
		$output .= '<option value="' . esc_attr($year) . '">' . esc_html($year) . '</option>';
	}

	$output .= '</select>';

	return $output;
}
add_shortcode('death_year_dropdown', 'memorial_death_year_dropdown');

/*****
 * Create memorial post after contact form submission
 * wpcf7_before_send_mail
 * wpcf7_mail_sent
 * [contact-form-7 id="53adc60" title="Online Memorial"]
 */

add_action('wpcf7_before_send_mail', 'gateway_create_memorial_post');

function gateway_create_memorial_post($contact_form)
{
	// Replace with your Contact Form ID
	if ($contact_form->id() != '384') {
		return;
	}

	$submission = WPCF7_Submission::get_instance();

	if (! $submission) {
		return;
	}

	$posted_data = $submission->get_posted_data();

	// Get uploaded files
	$uploaded_files = $submission->uploaded_files();
	/*
     * Contact Form Field Names
     */

	$owner_name = sanitize_text_field($posted_data['owner-name'] ?? '');
	$pet_name   = sanitize_text_field($posted_data['pet-name'] ?? '');
	$email      = sanitize_email($posted_data['owner-email'] ?? '');
	$phone      = sanitize_text_field($posted_data['tel-92'] ?? '');
	$birth_year = sanitize_text_field($posted_data['birth_year'] ?? '');
	$death_year = sanitize_text_field($posted_data['death_year'] ?? '');
	$description = sanitize_textarea_field($posted_data['memorial-message'] ?? '');
	$brandId = sanitize_textarea_field($posted_data['brand_id'] ?? '');
	$region_state = sanitize_text_field($posted_data['region_state'] ?? '');
	/*
     * Create Memorial Post
     */

	$post_id = wp_insert_post(array(
		'post_type'   => 'memorial',
		'post_status' => 'draft',
		'post_title'  => $pet_name,
	));

	if (is_wp_error($post_id)) {
		return;
	}

	/*
     * Update ACF Fields
     */

	update_field('owners_name', $owner_name, $post_id);
	update_field('pet_name', $pet_name, $post_id);
	update_field('email_address', $email, $post_id);
	update_field('phone_number', $phone, $post_id);
	update_field('birth_year', $birth_year, $post_id);
	update_field('death_year', $death_year, $post_id);
	update_field('memorial_description', $description, $post_id);
	update_field('brand_name', $brandId, $post_id);
	update_field('state', $region_state, $post_id);

	/*
     * Front End Display
     */

	update_field('front_end_display', 0, $post_id);

	/*
     * Upload Image
     */

	if (! empty($uploaded_files['pet-photo'])) {

		$attachment_id = gateway_upload_cf7_image(
			$uploaded_files['pet-photo'][0],
			$post_id
		);

		if ($attachment_id) {
			update_field('pet_image', $attachment_id, $post_id);
		}
	}

	/*
	 * upload image gallery
	 */
	$image_urls = $submission->get_posted_data('multiple-pet-image-upload');

$gallery_ids = [];

if ( ! empty( $image_urls ) ) {

    $upload_dir = wp_upload_dir();

    foreach ( $image_urls as $image_url ) {

        // Convert URL to local file path
        $file_path = str_replace(
            $upload_dir['baseurl'],
            $upload_dir['basedir'],
            $image_url
        );

        if ( ! file_exists( $file_path ) ) {
            error_log( 'File not found: ' . $file_path );
            continue;
        }

        $attachment_id = gateway_upload_cf7_image(
            $file_path,
            $post_id
        );

        if ( $attachment_id ) {
            $gallery_ids[] = $attachment_id;
        }
    }

    if ( ! empty( $gallery_ids ) ) {
        update_field(
            'gallery_images',
            implode( ',', $gallery_ids ),
            $post_id
        );
    }
}
}

/**
 * Upload CF7 Image to Media Library
 */
function gateway_upload_cf7_image( $file_path, $post_id ) {

    if ( ! file_exists( $file_path ) ) {
        error_log( 'Missing file: ' . $file_path );
        return false;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $upload = array(
        'name'     => basename( $file_path ),
        'tmp_name' => $file_path,
    );

    $attachment_id = media_handle_sideload( $upload, $post_id );

    if ( is_wp_error( $attachment_id ) ) {
        error_log( $attachment_id->get_error_message() );
        return false;
    }

    return $attachment_id;
}

/**
 * Memorials Shortcode
 *
 * Usage:
 * [memorials]
 */



add_shortcode('memorials', 'gateway_memorials_shortcode');

function gateway_render_memorials($search = '', $paged = 1, $brand = '')
{
	ob_start();

	include ASTRA_CHILD_PATH . '/inc/memorial-template.php';

	return ob_get_clean();
}

function gateway_memorials_shortcode()
{
	ob_start();
?>

	<div class="gateway-memorial-wrapper">

		<div class="memorial-search-form">

			<input
				type="text"
				id="memorial-search"
				placeholder="Search by pet name" />

			<input
				type="hidden"
				id="brand-slug"
				value="<?php echo isset($_GET['brand']) ? esc_attr($_GET['brand']) : ''; ?>" />	

		</div>

		<div id="gateway-memorial-results">

			<?php echo gateway_render_memorials(); ?>

		</div>

	</div>

<?php

	return ob_get_clean();
}



add_action('wp_ajax_gateway_memorial_search', 'gateway_memorial_search');
add_action('wp_ajax_nopriv_gateway_memorial_search', 'gateway_memorial_search');

function gateway_memorial_search()
{

	check_ajax_referer('memorial_nonce', 'nonce');

	$search = isset($_POST['search'])
		? sanitize_text_field($_POST['search'])
		: '';

	$brand = isset($_POST['brand'])
		? sanitize_text_field($_POST['brand'])
		: '';	

	$paged = isset($_POST['page'])
		? absint($_POST['page'])
		: 1;

	echo gateway_render_memorials($search, $paged, $brand);

	wp_die();
}


add_action('wp_footer', function () {
	
    if (!is_singular('brand')) {
        return;
    }
	global $wp_query;
	$bId = $wp_query->post->ID;
    ?>
    <script>
    	jQuery('#brand_id').val(<?php echo $bId; ?>);
    </script>
    <?php

});