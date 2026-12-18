<?php get_header(); ?>

<main class="main">
    <div class="intro-section">
        <div class="intro-section-slider">
            <div class="container">
                <div class="intro-slider-container slider-container-ratio mb-0">
                    <?php
                        $args = array(
                            'posts_per_page' => 3, 
                            'post_type'      => 'sliders',
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                            'post_status'    => 'publish'
                        );
                        $sliders_query = new WP_Query($args);

                    if ($sliders_query->have_posts()) : ?>                            
                    <div class="intro-slider owl-carousel owl-simple owl-light" data-toggle="owl" 
                        data-owl-options='{
                            "nav": false, 
                            "dots": true,
                            "responsive": {
                                "1200": {
                                    "nav": true,
                                    "dots": false
                                }
                            }
                        }'>
                        
                        <?php while ($sliders_query->have_posts()) : $sliders_query->the_post();
                            $slider_badge = get_field('slider_badge');
                            $slider_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            $button_link  = get_field('button_link');
                            $button_text  = get_field('button_text');
                            $year         = get_field('year');
                        ?>
                            <div class="intro-slide">
                                <?php if ($slider_image) : ?>
                                    <figure class="slide-image">
                                        <picture>
                                            <img src="<?php echo esc_url($slider_image); ?>" alt="<?php the_title_attribute(); ?>">
                                        </picture>
                                    </figure>
                                <?php endif; ?>

                                <div class="intro-content">
                                    <?php if ($slider_badge) : ?>
                                        <h3 class="intro-subtitle"><?php echo esc_html($slider_badge); ?></h3>
                                    <?php endif; ?>

                                    <h1 class="intro-title text-white"><?php the_title(); ?></h1>

                                    <?php if ($year) : ?>
                                        <div class="intro-text text-white"><?php echo esc_html($year); ?></div>
                                    <?php endif; ?>

                                    <?php if ($button_link) : ?>
                                        <a href="<?php echo esc_url($button_link); ?>" class="btn btn-primary">
                                            <span><?php echo esc_html($button_text ? $button_text : 'DISCOVER NOW'); ?></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; wp_reset_postdata(); ?>

                    </div>
                    <?php endif; ?>
                            
                    <span class="slider-loader"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-3 pb-3">
        <div class="container">
            <?php
            $args = array(
                'post_type'      => 'banner',
                'posts_per_page' => 3, 
                'orderby'        => 'id',
                'order'          => 'DESC',
                'post_status'    => 'publish'
            );
            $banners = new WP_Query($args);

            if($banners->have_posts()) : 
                while($banners->have_posts()) : $banners->the_post();
                    $banner_badge       = get_field('badge');
                    $banner_price       = get_field('price');
                    $banner_button_link = get_field('button_link');
                    $banner_image       = get_the_post_thumbnail_url(get_the_ID(), 'full');

                    if (!$banner_image) {
                        $banner_image = get_stylesheet_directory_uri() . '/assets/images/demos/demo-9/banners/banner-1.jpg';
                    }
            ?>
            <div class="banner-group">
                <div class="row">
                    <div class="col-12">
                        <div class="banner banner-overlay" style="max-height: 280px; overflow: hidden;">
                            <a href="<?php echo esc_url($banner_button_link); ?>">
                                <img src="<?php echo esc_url($banner_image); ?>" alt="<?php the_title_attribute(); ?>" style="height: 280px; object-fit: cover; width: 100%;">
                            </a>

                            <div class="banner-content banner-content-bottom">
                                <?php if ($banner_badge) : ?>
                                    <h4 class="banner-subtitle text-white"><a href="<?php echo esc_url($banner_button_link); ?>"><?php echo esc_html($banner_badge); ?></a></h4>
                                <?php endif; ?>

                                <h3 class="banner-title text-white"><a href="<?php echo esc_url($banner_button_link); ?>"><?php the_title(); ?></a></h3>

                                <?php if ($banner_price) : ?>
                                    <div class="banner-text text-white">From <a href="<?php echo esc_url($banner_button_link); ?>"><?php echo esc_html($banner_price); ?></a></div>
                                <?php endif; ?>

                                <?php if ($banner_button_link) : ?>
                                    <a href="<?php echo esc_url($banner_button_link); ?>" class="btn btn-outline-white banner-link">Discover Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
                wp_reset_postdata();
            endif; 
            ?>

            <div class="bg-lighter pt-6">
                <div class="container">
                    <div class="heading heading-flex mb-3">
                        <div class="heading-left">
                            <h2 class="title">Trending Now</h2>
                        </div>

                        <div class="heading-right">
                            <ul class="nav nav-pills nav-border-anim justify-content-center" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="trending-women-link" data-toggle="tab" href="#trending-women-tab" role="tab" aria-controls="trending-women-tab" aria-selected="true">Women's Clothing</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="trending-men-link" data-toggle="tab" href="#trending-men-tab" role="tab" aria-controls="trending-men-tab" aria-selected="false">Men's Clothing</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="tab-content tab-content-carousel">
                        <!-- Women's Clothing Tab -->
                        <div class="tab-pane p-0 fade show active" id="trending-women-tab" role="tabpanel" aria-labelledby="trending-women-link">
                            <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                data-owl-options='{
                                    "nav": false, 
                                    "dots": true,
                                    "margin": 20,
                                    "loop": false,
                                    "responsive": {
                                        "0": { "items": 2 },
                                        "480": { "items": 2 },
                                        "768": { "items": 3 },
                                        "992": { "items": 4 },
                                        "1200": { "items": 4, "dots": false }
                                    }
                                }'>

                                <?php
                                $women_products = wc_get_products(array(
                                    'limit'    => 8,
                                    'status'   => 'publish',
                                    'category' => array('womens', 'womens-clothing', 'women-clothing'),
                                    'orderby'  => 'date',
                                    'order'    => 'DESC',
                                ));

                                if (!empty($women_products)) :
                                    foreach ($women_products as $product) :
                                        $product_id        = $product->get_id();
                                        $product_title     = $product->get_name();
                                        $product_link      = get_permalink($product_id);
                                        $image_id          = $product->get_image_id();
                                        $attachment_ids    = $product->get_gallery_image_ids();
                                        
                                        if ($image_id) {
                                            $main_image = wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail');
                                        } elseif (!empty($attachment_ids)) {
                                            $main_image = wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail');
                                        } else {
                                            $main_image = wc_placeholder_img_src();
                                        }

                                        $hover_image = !empty($attachment_ids) ? wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail') : $main_image;
                                        $review_count      = $product->get_review_count();
                                        $average_rating    = $product->get_average_rating();
                                        $rating_percentage = ($average_rating / 5) * 100;
                                ?>
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                            <?php if ($product->is_on_sale()) : ?>
                                                <span class="product-label label-sale">Sale</span>
                                            <?php endif; ?>

                                            <a href="<?php echo esc_url($product_link); ?>">
                                                <img src="<?php echo esc_url($main_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image">
                                                <img src="<?php echo esc_url($hover_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image-hover">
                                            </a>

                                            <div class="product-action-vertical">
                                                <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                <a href="#" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                            </div>

                                            <div class="product-action">
                                                <a href="?add-to-cart=<?php echo $product_id; ?>" class="btn-product btn-cart"><span>add to cart</span></a>
                                            </div>
                                        </figure>

                                        <div class="product-body">
                                            <h3 class="product-title"><a href="<?php echo esc_url($product_link); ?>"><?php echo esc_html($product_title); ?></a></h3>
                                            
                                            <div class="product-price">
                                                <?php echo $product->get_price_html(); ?>
                                            </div>

                                            <div class="ratings-container">
                                                <div class="ratings">
                                                    <div class="ratings-val" style="width: <?php echo esc_attr($rating_percentage); ?>%;"></div>
                                                </div>
                                                <span class="ratings-text">( <?php echo esc_html($review_count); ?> Reviews )</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php 
                                    endforeach;
                                else :
                                    echo '<p class="p-3">No products found in this category.</p>';
                                endif; 
                                ?>

                            </div>
                        </div>

                        <!-- Men's Clothing Tab -->
                        <div class="tab-pane p-0 fade" id="trending-men-tab" role="tabpanel" aria-labelledby="trending-men-link">
                            <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                data-owl-options='{
                                    "nav": false, 
                                    "dots": true,
                                    "margin": 20,
                                    "loop": false,
                                    "responsive": {
                                        "0": { "items": 2 },
                                        "480": { "items": 2 },
                                        "768": { "items": 3 },
                                        "992": { "items": 4 },
                                        "1200": { "items": 4, "dots": false }
                                    }
                                }'>

                                <?php
                                $men_products = wc_get_products(array(
                                    'limit'    => 8,
                                    'status'   => 'publish',
                                    'category' => array('mens', 'mens-clothing', 'men-clothing'),
                                    'orderby'  => 'date',
                                    'order'    => 'DESC',
                                ));

                                if (!empty($men_products)) :
                                    foreach ($men_products as $product) :
                                        $product_id        = $product->get_id();
                                        $product_title     = $product->get_name();
                                        $product_link      = get_permalink($product_id);
                                        $review_count      = $product->get_review_count();
                                        $average_rating    = $product->get_average_rating();
                                        $rating_percentage = ($average_rating / 5) * 100;
                                        $image_id          = $product->get_image_id();
                                        $attachment_ids    = $product->get_gallery_image_ids();

                                        if ($image_id) {
                                            $main_image = wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail');
                                        } elseif (!empty($attachment_ids)) {
                                            $main_image = wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail');
                                        } else {
                                            $main_image = wc_placeholder_img_src();
                                        }

                                        $hover_image = !empty($attachment_ids) ? wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail') : $main_image;
                                ?>

                                <div class="product product-7 text-center">
                                    <figure class="product-media">
                                        <?php if ($product->is_on_sale()) : ?>
                                            <span class="product-label label-sale">Sale</span>
                                        <?php endif; ?>
                                            
                                        <a href="<?php echo esc_url($product_link); ?>">
                                            <img src="<?php echo esc_url($main_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image">
                                            <img src="<?php echo esc_url($hover_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image-hover">
                                        </a>

                                        <div class="product-action-vertical">
                                            <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                            <a href="#" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                        </div>

                                        <div class="product-action">
                                            <a href="?add-to-cart=<?php echo $product_id; ?>" class="btn-product btn-cart"><span>add to cart</span></a>
                                        </div>
                                    </figure>

                                    <div class="product-body">
                                        <h3 class="product-title"><a href="<?php echo esc_url($product_link); ?>"><?php echo esc_html($product_title); ?></a></h3>
                                        
                                        <div class="product-price">
                                            <?php echo $product->get_price_html(); ?>
                                        </div>

                                        <div class="ratings-container">
                                            <div class="ratings">
                                                <div class="ratings-val" style="width: <?php echo esc_attr($rating_percentage); ?>%;"></div>
                                            </div>
                                            <span class="ratings-text">( <?php echo esc_html($review_count); ?> Reviews )</span>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                    endforeach;
                                else :
                                    echo '<p class="p-3">No products found in this category.</p>';
                                endif; 
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Footwear Section (Dynamic) -->
            <div class="container featured mt-4 pb-2">
                <div class="heading heading-flex mb-3">
                    <div class="heading-left">
                        <h2 class="title">Featured Footwear</h2>
                    </div>

                   <div class="heading-right">
                        <ul class="nav nav-pills nav-border-anim justify-content-center" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="featured-women-link" data-toggle="tab" href="#featured-women-tab" role="tab" aria-controls="featured-women-tab" aria-selected="true">Women's Shoes</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="featured-men-link" data-toggle="tab" href="#featured-men-tab" role="tab" aria-controls="featured-men-tab" aria-selected="false">Men's Shoes</a>
                            </li>
                        </ul>
                   </div>
                </div>

                <div class="row">
                    <div class="col-lg-3">
                        <div class="banner banner-overlay product-banner">
                            <a href="#">
                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/banners/banner-5.jpg" alt="banner image">
                            </a>
                            <div class="banner-content">
                                <div class="banner-top">
                                    <div class="banner-title text-white text-center">
                                        <i class="la la-star-o"></i><h3 class="text-white">Our Experts<br>Recommend</h3>
                                    </div>
                                </div>
                                <div class="banner-bottom">
                                    <div class="product-cat">
                                        <h4 class="text-white">Sale</h4>
                                    </div>
                                    <div class="product-price">
                                        <h4 class="text-white">$29.99</h4>
                                    </div>
                                    <div class="product-txt">
                                        <p class="text-white">Wedge-heel sandals</p>
                                    </div>
                                    <a href="#" class="btn btn-outline-white banner-link">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-9">
                        <div class="tab-content tab-content-carousel">
                            <!-- Women's Shoes Tab -->
                            <div class="tab-pane p-0 fade show active" id="featured-women-tab" role="tabpanel" aria-labelledby="featured-women-link">
                                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": false, 
                                        "dots": true,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": { "items": 2 },
                                            "480": { "items": 2 },
                                            "768": { "items": 3 },
                                            "992": { "items": 3, "nav": true, "dots": false }
                                        }
                                    }'>
                                    <?php
                                    $women_shoes = wc_get_products(array(
                                        'limit'    => 8,
                                        'status'   => 'publish',
                                        'category' => array('women-shoes', 'womens-shoes', 'women-footwear'),
                                        'orderby'  => 'date',
                                        'order'    => 'DESC',
                                    ));

                                    if (!empty($women_shoes)) :
                                        foreach ($women_shoes as $product) :
                                            $product_id        = $product->get_id();
                                            $product_title     = $product->get_name();
                                            $product_link      = get_permalink($product_id);
                                            $review_count      = $product->get_review_count();
                                            $average_rating    = $product->get_average_rating();
                                            $rating_percentage = ($average_rating / 5) * 100;
                                            $image_id          = $product->get_image_id();
                                            $attachment_ids    = $product->get_gallery_image_ids();

                                            if ($image_id) {
                                                $main_image = wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail');
                                            } elseif (!empty($attachment_ids)) {
                                                $main_image = wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail');
                                            } else {
                                                $main_image = wc_placeholder_img_src();
                                            }

                                            $hover_image = !empty($attachment_ids) ? wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail') : $main_image;
                                    ?>
                                        <div class="product product-7 text-center">
                                            <figure class="product-media">
                                                <?php if ($product->is_on_sale()) : ?>
                                                    <span class="product-label label-sale">Sale</span>
                                                <?php endif; ?>

                                                <a href="<?php echo esc_url($product_link); ?>">
                                                    <img src="<?php echo esc_url($main_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image">
                                                    <img src="<?php echo esc_url($hover_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image-hover">
                                                </a>

                                                <div class="product-action-vertical">
                                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                    <a href="#" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                                </div>

                                                <div class="product-action">
                                                    <a href="?add-to-cart=<?php echo $product_id; ?>" class="btn-product btn-cart"><span>add to cart</span></a>
                                                </div>
                                            </figure>

                                            <div class="product-body">
                                                <h3 class="product-title"><a href="<?php echo esc_url($product_link); ?>"><?php echo esc_html($product_title); ?></a></h3>
                                                
                                                <div class="product-price">
                                                    <?php echo $product->get_price_html(); ?>
                                                </div>

                                                <div class="ratings-container">
                                                    <div class="ratings">
                                                        <div class="ratings-val" style="width: <?php echo esc_attr($rating_percentage); ?>%;"></div>
                                                    </div>
                                                    <span class="ratings-text">( <?php echo esc_html($review_count); ?> Reviews )</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php 
                                        endforeach;
                                    else :
                                        echo '<p class="p-3">No products found in this category.</p>';
                                    endif; 
                                    ?>
                                </div>
                            </div>

                            <!-- Men's Shoes Tab -->
                            <div class="tab-pane p-0 fade" id="featured-men-tab" role="tabpanel" aria-labelledby="featured-men-link">
                                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": false, 
                                        "dots": true,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": { "items": 2 },
                                            "480": { "items": 2 },
                                            "768": { "items": 3 },
                                            "992": { "items": 3, "dots": false }
                                        }
                                    }'>
                                    <?php
                                    $men_shoes = wc_get_products(array(
                                        'limit'    => 8,
                                        'status'   => 'publish',
                                        'category' => array('mens-shoes', 'men-shoes', 'men-footwear'),
                                        'orderby'  => 'date',
                                        'order'    => 'DESC',
                                    ));

                                    if (!empty($men_shoes)) :
                                        foreach ($men_shoes as $product) :
                                            $product_id        = $product->get_id();
                                            $product_title     = $product->get_name();
                                            $product_link      = get_permalink($product_id);
                                            $review_count      = $product->get_review_count();
                                            $average_rating    = $product->get_average_rating();
                                            $rating_percentage = ($average_rating / 5) * 100;
                                            $image_id          = $product->get_image_id();
                                            $attachment_ids    = $product->get_gallery_image_ids();

                                            if ($image_id) {
                                                $main_image = wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail');
                                            } elseif (!empty($attachment_ids)) {
                                                $main_image = wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail');
                                            } else {
                                                $main_image = wc_placeholder_img_src();
                                            }

                                            $hover_image = !empty($attachment_ids) ? wp_get_attachment_image_url($attachment_ids[0], 'woocommerce_thumbnail') : $main_image;
                                    ?>
                                        <div class="product product-7 text-center">
                                            <figure class="product-media">
                                                <?php if ($product->is_on_sale()) : ?>
                                                    <span class="product-label label-sale">Sale</span>
                                                <?php endif; ?>

                                                <a href="<?php echo esc_url($product_link); ?>">
                                                    <img src="<?php echo esc_url($main_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image">
                                                    <img src="<?php echo esc_url($hover_image); ?>" alt="<?php echo esc_attr($product_title); ?>" class="product-image-hover">
                                                </a>

                                                <div class="product-action-vertical">
                                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                    <a href="#" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                                </div>

                                                <div class="product-action">
                                                    <a href="?add-to-cart=<?php echo $product_id; ?>" class="btn-product btn-cart"><span>add to cart</span></a>
                                                </div>
                                            </figure>

                                            <div class="product-body">
                                                <h3 class="product-title"><a href="<?php echo esc_url($product_link); ?>"><?php echo esc_html($product_title); ?></a></h3>
                                                
                                                <div class="product-price">
                                                    <?php echo $product->get_price_html(); ?>
                                                </div>

                                                <div class="ratings-container">
                                                    <div class="ratings">
                                                        <div class="ratings-val" style="width: <?php echo esc_attr($rating_percentage); ?>%;"></div>
                                                    </div>
                                                    <span class="ratings-text">( <?php echo esc_html($review_count); ?> Reviews )</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php 
                                        endforeach;
                                    else :
                                        echo '<p class="p-3">No products found in this category.</p>';
                                    endif; 
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <hr class="mt-3 mb-4">
            </div>

            <div class="container pb-2">
                <div class="heading heading-flex mb-3">
                    <div class="heading-left">
                        <h2 class="title">Bags & Accessories</h2>
                    </div>

                   <div class="heading-right">
                        <ul class="nav nav-pills nav-border-anim justify-content-center" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="bags-women-link" data-toggle="tab" href="#bags-women-tab" role="tab" aria-controls="bags-women-tab" aria-selected="true">Women's</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="bags-men-link" data-toggle="tab" href="#bags-men-tab" role="tab" aria-controls="bags-men-tab" aria-selected="false">Men's</a>
                            </li>
                        </ul>
                   </div>
                </div>

                <div class="row">
                    <div class="col-lg-3">
                        <div class="banner banner-overlay product-banner">
                            <a href="#">
                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/banners/banner-6.jpg" alt="banner image">
                            </a>
                            <div class="banner-content">
                                <div class="banner-top">
                                    <div class="banner-title text-white text-center">
                                        <i class="la la-star-o"></i><h3 class="text-white">Our Experts<br>Recommend</h3>
                                    </div>
                                </div>
                                <div class="banner-bottom">
                                    <div class="product-cat">
                                        <h4 class="text-white">Sale</h4>
                                    </div>
                                    <div class="product-price">
                                        <h4 class="text-white">$129.99</h4>
                                    </div>
                                    <div class="product-txt">
                                        <p class="text-white">Cross Body Bag</p>
                                    </div>
                                    <a href="#" class="btn btn-outline-white banner-link">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-9">
                        <div class="tab-content tab-content-carousel">
                            <div class="tab-pane p-0 fade show active" id="bags-women-tab" role="tabpanel" aria-labelledby="bags-women-link">
                                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": false, 
                                        "dots": true,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": { "items":2 },
                                            "480": { "items":2 },
                                            "768": { "items":3 },
                                            "1200": { "items":3, "nav": true, "dots": false }
                                        }
                                    }'>
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                            <a href="product.html">
                                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-8-1.jpg" alt="Product image" class="product-image">
                                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-8-2.jpg" alt="Product image" class="product-image-hover">
                                            </a>

                                            <div class="product-action-vertical">
                                                <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                <a href="popup/quickView.html" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                            </div>

                                            <div class="product-action">
                                                <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                            </div>
                                        </figure>

                                        <div class="product-body">
                                            <h3 class="product-title"><a href="product.html">Small shoulder bag</a></h3>
                                            <div class="product-price">
                                                $14.99
                                            </div>

                                            <div class="ratings-container">
                                                <div class="ratings">
                                                    <div class="ratings-val" style="width: 100%;"></div>
                                                </div>
                                                <span class="ratings-text">( 2 Reviews )</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                            <a href="product.html">
                                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-9-1.jpg" alt="Product image" class="product-image">
                                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-9-2.jpg" alt="Product image" class="product-image-hover">
                                            </a>

                                            <div class="product-action-vertical">
                                                <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                <a href="popup/quickView.html" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                            </div>

                                            <div class="product-action">
                                                <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                            </div>
                                        </figure>

                                        <div class="product-body">
                                            <h3 class="product-title"><a href="product.html">Loafers</a></h3>
                                            <div class="product-price">
                                                $9.99
                                            </div>

                                            <div class="ratings-container">
                                                <div class="ratings">
                                                    <div class="ratings-val" style="width: 40%;"></div>
                                                </div>
                                                <span class="ratings-text">( 1 Reviews )</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                            <a href="product.html">
                                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-10-1.jpg" alt="Product image" class="product-image">
                                                <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-10-2.jpg" alt="Product image" class="product-image-hover">
                                            </a>

                                            <div class="product-action-vertical">
                                                <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                <a href="popup/quickView.html" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                            </div>

                                            <div class="product-action">
                                                <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                            </div>
                                        </figure>

                                        <div class="product-body">
                                            <h3 class="product-title"><a href="product.html">Small bucket bag</a></h3>
                                            <div class="product-price">
                                                $14.99
                                            </div>

                                            <div class="ratings-container">
                                                <div class="ratings">
                                                    <div class="ratings-val" style="width: 80%;"></div>
                                                </div>
                                                <span class="ratings-text">( 3 Reviews )</span>
                                            </div>
                                            <div class="product-nav product-nav-thumbs">
                                                <a href="#" class="active">
                                                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-10-thumb.jpg" alt="product desc">
                                                </a>
                                                <a href="#">
                                                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/products/product-10-2-thumb.jpg" alt="product desc">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0 fade" id="bags-men-tab" role="tabpanel" aria-labelledby="bags-men-link">
                                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": false, 
                                        "dots": true,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": { "items": 2 },
                                            "480": { "items": 2 },
                                            "768": { "items": 3 },
                                            "992": { "items": 4 },
                                            "1200": { "items": 4, "nav": true, "dots": false }
                                        }
                                    }'>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <hr class="mt-3 mt-xl-1 mb-0">
            </div>

            <div class="cta pt-4 pt-lg-6 pb-5 pb-lg-7 mb-0">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-sm-10 col-md-8 col-lg-6">
                            <div class="cta-heading text-center">
                                <h3 class="cta-title">Sign Up for updates from Molla</h3>
                                <p class="cta-desc">and receive <span class="font-weight-normal">$20 coupon</span> for first shopping</p>
                            </div>
                        
                            <form action="#">
                                <div class="input-group">
                                    <input type="email" class="form-control" placeholder="Enter your Email Address" aria-label="Email Adress" required>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit" title="Sing up"><i class="icon-long-arrow-right"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="owl-carousel owl-simple" data-toggle="owl" 
                data-owl-options='{
                    "nav": false, 
                    "dots": false,
                    "items": 6,
                    "margin": 0,
                    "loop": false,
                    "responsive": {
                        "0": { "items": 2 },
                        "360": { "items": 2 },
                        "600": { "items": 3 },
                        "992": { "items": 4 },
                        "1200": { "items": 5 },
                        "1500": { "items": 6 }
                    }
                }'>
                <div class="instagram-feed">
                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/instagram/1.jpg" alt="img">

                    <div class="instagram-feed-content">
                        <a href="#"><i class="icon-heart-o"></i>466</a>
                        <a href="#"><i class="icon-comments"></i>65</a>
                    </div>
                </div>

                <div class="instagram-feed">
                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/instagram/2.jpg" alt="img">

                    <div class="instagram-feed-content">
                        <a href="#"><i class="icon-heart-o"></i>39</a>
                        <a href="#"><i class="icon-comments"></i>78</a>
                    </div>
                </div>

                <div class="instagram-feed">
                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/instagram/3.jpg" alt="img">

                    <div class="instagram-feed-content">
                        <a href="#"><i class="icon-heart-o"></i>691</a>
                        <a href="#"><i class="icon-comments"></i>87</a>
                    </div>
                </div>

                <div class="instagram-feed">
                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/instagram/4.jpg" alt="img">

                    <div class="instagram-feed-content">
                        <a href="#"><i class="icon-heart-o"></i>508</a>
                        <a href="#"><i class="icon-comments"></i>124</a>
                    </div>
                </div>

                <div class="instagram-feed">
                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/instagram/5.jpg" alt="img">

                    <div class="instagram-feed-content">
                        <a href="#"><i class="icon-heart-o"></i>433</a>
                        <a href="#"><i class="icon-comments"></i>27</a>
                    </div>
                </div>

                <div class="instagram-feed">
                    <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/demos/demo-9/instagram/6.jpg" alt="img">

                    <div class="instagram-feed-content">
                        <a href="#"><i class="icon-heart-o"></i>122</a>
                        <a href="#"><i class="icon-comments"></i>55</a>
                    </div>
                </div>
            </div>
        </main>

<?php get_footer(); ?>