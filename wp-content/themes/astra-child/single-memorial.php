<?php
get_header();

$image             = get_field('pet_image');
$pet_name          = get_field('pet_name');
$birth_year        = get_field('birth_year');
$death_year        = get_field('death_year');
$description       = get_field('memorial_description');
$owner             = get_field('owners_name');
$email             = get_field('email_address');
$phone             = get_field('phone_number');
?>

<section class="memorial-single">

    <div class="memorial-container">

        <div class="memorial-card">
            <div class="memorial-left">
                <!-- Left Side -->

                <!-- <div class="memorial-image">

                <?php if ($image): ?>

                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($pet_name); ?>">

                <?php endif; ?>

                </div> -->
                <?php

                $images = [];

                /*
                |--------------------------------------------------------------------------
                | Featured Image
                |--------------------------------------------------------------------------
                */

                $featured = get_field('pet_image');

                if ($featured) {

                    if (is_array($featured)) {

                        $images[] = array(
                            'full'  => $featured['url'],
                            'thumb' => $featured['sizes']['thumbnail'],
                            'alt'   => $pet_name,
                        );
                    } elseif (is_numeric($featured)) {

                        $images[] = array(
                            'full'  => wp_get_attachment_image_url($featured, 'large'),
                            'thumb' => wp_get_attachment_image_url($featured, 'thumbnail'),
                            'alt'   => $pet_name,
                        );
                    } else {

                        $images[] = array(
                            'full'  => $featured,
                            'thumb' => $featured,
                            'alt'   => $pet_name,
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Gallery Images
                |--------------------------------------------------------------------------
                */

                $gallery = get_field('gallery_images');

                if ($gallery) {

                    $gallery_ids = array_filter(
                        array_map(
                            'intval',
                            explode(',', $gallery)
                        )
                    );

                    foreach ($gallery_ids as $id) {

                        $full = wp_get_attachment_image_url($id, 'large');

                        if (!$full) {
                            continue;
                        }

                        $images[] = array(
                            'full'  => $full,
                            'thumb' => wp_get_attachment_image_url($id, 'thumbnail'),
                            'alt'   => $pet_name,
                        );
                    }
                }

                ?>

                <?php if ($images) : ?>

                    <div class="memorial-gallery">

                        <div class="memorial-slider">

                            <?php foreach ($images as $img) : ?>

                                <div class="slide-item">

                                    <img
                                        src="<?php echo esc_url($img['full']); ?>"
                                        alt="<?php echo esc_attr($img['alt']); ?>">

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="memorial-thumbnails">

                            <?php foreach ($images as $img) : ?>

                                <div>

                                    <img
                                        src="<?php echo esc_url($img['thumb']); ?>"
                                        alt="<?php echo esc_attr($img['alt']); ?>">

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

                <!-- Right Side -->

                <div class="memorial-right">

                    <span class="memorial-badge">
                        Forever Loved ❤️
                    </span>

                    <h1>
                        <?php echo esc_html($pet_name); ?>
                    </h1>

                    <div class="years">

                        <?php echo esc_html($birth_year); ?>

                        <span>—</span>

                        <?php echo esc_html($death_year); ?>

                    </div>

                    <?php if ($description): ?>

                        <div class="description">

                            <?php echo wpautop($description); ?>

                        </div>

                    <?php endif; ?>

                    <div class="divider"></div>

                    <div class="owner-box">

                        <h3>Memorial Information</h3>

                        <ul>

                            <?php if ($owner): ?>

                                <li>

                                    <strong>Owner</strong>

                                    <span><?php echo esc_html($owner); ?></span>

                                </li>

                            <?php endif; ?>

                            <?php if ($email): ?>

                                <li>

                                    <strong>Email</strong>

                                    <span><?php echo esc_html($email); ?></span>

                                </li>

                            <?php endif; ?>

                            <?php if ($phone): ?>

                                <li>

                                    <strong>Phone</strong>

                                    <span><?php echo esc_html($phone); ?></span>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </div>
                    <div class="memorial-back">

                        <a href="javascript:history.back();" class="back-btn">
                            ← Back to Memorials
                        </a>
                    </div>
                </div>
        </div>
    </div>

</section>

<?php get_footer(); ?>