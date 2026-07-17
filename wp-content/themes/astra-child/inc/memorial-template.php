<?php
$search = isset($search) ? $search : '';
//$brand = isset($brand) ? $brand : '';
$paged  = isset($paged) ? $paged : 1;
if (isset($_GET['brand'])) {
    $brand = absint($_GET['brand']);
} elseif (isset($brand)) {
    $brand = absint($brand);
} else {
    $brand = '';
}
$args = array(

    'post_type'      => 'memorial',
    'post_status'    => 'publish',
    'posts_per_page' => 16,
    'paged'          => $paged,

    'meta_query' => array(

        array(
            'key'     => 'front_end_display',
            'value'   => '1',
            'compare' => '='
        )

    )

);

if (!empty($search)) {

    $args['meta_query'][] = array(

        'key'     => 'pet_name',
        'value'   => $search,
        'compare' => 'LIKE'

    );
}

if (!empty($brand)) {

    $args['meta_query'][] = array(

        'key'     => 'brand_name',
        'value'   => '"' . $brand . '"',
        'compare' => 'LIKE'

    );
}

$query = new WP_Query($args);

?>

<div class="gateway-memorial-grid">

    <?php

    if ($query->have_posts()) :

        while ($query->have_posts()) :

            $query->the_post();

            $image = get_field('pet_image');

    ?>

            <div class="memorial-card">

						<a href="<?php the_permalink(); ?>">
							<div class="memorial-image-wrapper">
								<?php

								if ($image) {
									echo '<img src="' . esc_url($image['url']) . '" alt="' . esc_attr(get_the_title()) . '" class="memorial-image" /	>';
								}

								?>
							</div>

							<div class="memorial-content">

								<h3><?php the_field('pet_name'); ?></h3>

								<span class="years">
									<?php the_field('birth_year'); ?>
									-
									<?php the_field('death_year'); ?>
								</span>

								<p class="memorial-text">
									Forever in our hearts ❤️
								</p>

							</div>

						</a>

					</div>

        <?php

        endwhile;

    else:

        ?>

        <p>No memorial found.</p>

    <?php

    endif;

    ?>

</div>

<div class="memorial-pagination">

    <?php

    echo paginate_links(array(

        'base'      => '#page=%#%',
        'format'    => '',
        'current'   => $paged,
        'total'     => $query->max_num_pages,
        'prev_text' => '&laquo;',
        'next_text' => '&raquo;'

    ));

    ?>

</div>

<?php

wp_reset_postdata();
