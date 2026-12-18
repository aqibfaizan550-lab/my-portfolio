<?php
/*
Template Name: Homepage
*/
get_header();
?>

<main class="main">
    <div class="intro-slider-container mb-5">
        <div class="intro-slider owl-carousel owl-theme owl-nav-inside owl-light" data-toggle="owl" 
            data-owl-options='{
                "dots": true,
                "nav": false, 
                "responsive": { 
                    "1200": {
                        "nav": true,
                        "dots": false
                    }
                }
            }'>
            <?php
            $args = [
                'post_type'      => 'slider',
                'posts_per_page' => 3,
                'order'          => 'ASC',
                'orderby'        => 'ID',
            ];

            $slider_query = new WP_Query($args); 
            ?>
            
            <?php if ( $slider_query->have_posts() ) : ?>
                <?php while ( $slider_query->have_posts() ) : $slider_query->the_post(); 
                    $slide_image      = get_the_post_thumbnail_url( get_the_ID(), 'full' ); 
                    $slide_title      = get_the_title();
                    $slide_subtitle   = get_field('slider_subtitle');
                    $slider_paragraph = get_field('slider_paragraph');
                    $old_price        = get_field('old_price');
                    $new_price        = get_field('new_price');
                    $button_link      = get_field('button_link');
                ?>
                    <div class="intro-slide" style="background-image: url(<?php echo esc_url($slide_image); ?>) !important; background-size: contain !important; background-position: right center !important; background-repeat: no-repeat !important; background-color: #f4f4f4;">
                        <div class="container intro-content">
                            <div class="row justify-content-end">
                                <div class="col-auto col-sm-7 col-md-6 col-lg-5">
                                    
                                    <?php if( $slide_title ) : ?>
                                        <h3 class="intro-subtitle text-third"><?php echo esc_html($slide_title); ?></h3>
                                    <?php endif; ?>
                                    
                                    <h1 class="intro-title">Beats by</h1>
                                    
                                    <?php if( $slide_subtitle ) : ?>
                                        <h1 class="intro-title"><?php echo esc_html($slide_subtitle); ?></h1>
                                    <?php endif; ?>

                                    <div class="intro-price">
                                        <?php if( $old_price ) : ?>
                                            <sup class="intro-old-price"><?php echo esc_html($old_price); ?></sup>
                                        <?php endif; ?>
                                        
                                        <?php if( $new_price ) : ?>
                                            <span class="text-third">
                                                <?php echo esc_html($new_price); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <a href="<?php echo esc_url($button_link); ?>" class="btn btn-primary btn-round">
                                        <span>Shop More</span>
                                        <i class="icon-long-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <span class="slider-loader"></span>
    </div>

    <div class="container">
        <h2 class="title text-center mb-4"><?php echo ot_get_option('heading'); ?></h2>
        <div class="cat-blocks-container">
            <?php echo do_shortcode('[product_categories number="6" ids="33,36,37,38,39,40" orderby="name" order="ASC" columns="6" limit="6" hide_empty="0"]'); ?>
        </div>
    </div>

    <div class="mb-4"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="banner banner-overlay banner-overlay-light">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_1'); ?>" alt="Banner">
                    </a>
                    <div class="banner-content">
                        <h4 class="banner-subtitle"><a href="#">Smart Offer</a></h4>
                        <h3 class="banner-title"><a href="#">Save $150 <strong>on Samsung <br>Galaxy Note9</strong></a></h3>
                        <a href="#" class="banner-link">Shop Now<i class="icon-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="banner banner-overlay banner-overlay-light">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_2'); ?>" alt="Banner">
                    </a>
                    <div class="banner-content">
                        <h4 class="banner-subtitle"><a href="#">Time Deals</a></h4>
                        <h3 class="banner-title"><a href="#"><strong>Bose SoundSport</strong> <br>Time Deal -30%</a></h3>
                        <a href="#" class="banner-link">Shop Now<i class="icon-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="banner banner-overlay banner-overlay-light">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_3'); ?>" alt="Banner">
                    </a>
                    <div class="banner-content">
                        <h4 class="banner-subtitle"><a href="#">Clearance</a></h4>
                        <h3 class="banner-title"><a href="#"><strong>GoPro - Fusion 360</strong> <br>Save $70</a></h3>
                        <a href="#" class="banner-link">Shop Now<i class="icon-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3"></div>

    <div class="container new-arrivals">
        <div class="heading heading-flex mb-3">
            <div class="heading-left">
                <h2 class="title">New Arrivals</h2>
            </div>
        </div>
        <?php echo do_shortcode('[child_category_tabs_all parent="popular-categories" limit="6" columns="6"]'); ?>
    </div>

    <div class="mb-6"></div>

    <div class="container">
        <div class="cta cta-border mb-5" style="background-image: url(<?php echo ot_get_option('background_image')?>);">
            <img src="<?php echo ot_get_option('banner_image'); ?>" alt="camera" class="cta-img">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="cta-content">
                        <div class="cta-text text-right text-white">
                            <p><?php echo ot_get_option('banner_heading'); ?> <br><strong><?php echo ot_get_option('banner_paragraph'); ?></strong></p>
                        </div>
                        <a href="<?php echo ot_get_option('banner_button_link'); ?>" class="btn btn-primary btn-round"><span><?php echo ot_get_option('button_text'); ?></span><i class="icon-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="heading text-center mb-3">
            <h2 class="title">Deals & Outlet</h2>
            <p class="title-desc">Today’s deal and more</p>
        </div>

        <div class="row">
            <div class="col-lg-6 deal-col">
                <div class="deal" style="background-image: url(<?php echo ot_get_option('deal_image'); ?>);">
                    <div class="deal-top">
                        <h2><?php echo ot_get_option('deal_title'); ?></h2>
                        <h4><?php echo ot_get_option('deal_tagline'); ?></h4>
                    </div>
                    <div class="deal-content">
                        <h3 class="product-title"><a href="product.html"><?php echo ot_get_option('deal_paragraph');?></a></h3>
                        <div class="product-price">
                            <span class="new-price"><?php echo ot_get_option('deal_price'); ?></span>
                        </div>
                        <a href="<?php echo ot_get_option('deal_link'); ?>" class="btn btn-link"><span><?php echo ot_get_option('go_text'); ?></span><i class="icon-long-arrow-right"></i></a>
                    </div>
                    <div class="deal-bottom">
                        <div class="deal-countdown daily-deal-countdown" data-until="+10h"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 deal-col">
                <div class="deal" style="background-image: url(<?php echo ot_get_option('deal_2_image'); ?>);">
                    <div class="deal-top">
                        <h2><?php echo ot_get_option('deal_2_title'); ?></h2>
                        <h4><?php echo ot_get_option('deal_2_tagline'); ?></h4>
                    </div>
                    <div class="deal-content">
                        <h3 class="product-title"><a href="product.html"><?php echo ot_get_option('deal_2_paragraph');?></a></h3>
                        <div class="product-price">
                            <span class="new-price"><?php echo ot_get_option('deal_2_price'); ?></span>
                        </div>
                        <a href="<?php echo ot_get_option('deal_2_link'); ?>" class="btn btn-link"><span><?php echo ot_get_option('go_text'); ?></span><i class="icon-long-arrow-right"></i></a>
                    </div>
                    <div class="deal-bottom">
                        <div class="deal-countdown daily-deal-countdown" data-until="+10h"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="more-container text-center mt-1 mb-5">
            <a href="#" class="btn btn-outline-dark-2 btn-round btn-more"><span>Shop more Outlet deals</span><i class="icon-long-arrow-right"></i></a>
        </div>
    </div>

    <div class="container brands-slider-wrapper">
    <div class="mt-2 owl-carousel owl-simple brands-carousel" 
         data-toggle="owl" 
         data-owl-options='{
            "nav": false, 
            "dots": false,
            "margin": 30,
            "loop": true,
            "autoplay": true,
            "autoplayTimeout": 3000,
            "responsive": {
                "0": {"items":2},
                "420": {"items":3},
                "600": {"items":4},
                "900": {"items":5},
                "1024": {"items":6}
            }
         }'>
        <a href="#" class="brand"><img src="<?php echo ot_get_option('image_1'); ?>" alt="Brand Name"></a>
        <a href="#" class="brand"><img src="<?php echo ot_get_option('image_2'); ?>" alt="Brand Name"></a>
        <a href="#" class="brand"><img src="<?php echo ot_get_option('image_3'); ?>" alt="Brand Name"></a>
        <a href="#" class="brand"><img src="<?php echo ot_get_option('image_4'); ?>" alt="Brand Name"></a>
        <a href="#" class="brand"><img src="<?php echo ot_get_option('image_5'); ?>" alt="Brand Name"></a>
        <a href="#" class="brand"><img src="<?php echo ot_get_option('image_6'); ?>" alt="Brand Name"></a>
    </div>
</div>

    <div class="bg-light pt-5 mt-3 pb-6">
        <div class="container trending-products">
            <div class="heading heading-flex mb-3">
                <div class="heading-left">
                    <h2 class="title"><?php echo ot_get_option('trending_heading'); ?></h2>
                </div>
                <div class="heading-right">
                    <ul class="nav nav-pills nav-border-anim justify-content-center" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="trending-top-link" data-toggle="tab" href="#trending-top-tab" role="tab" aria-controls="trending-top-tab" aria-selected="true">Top Rated</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="trending-best-link" data-toggle="tab" href="#trending-best-tab" role="tab" aria-controls="trending-best-tab" aria-selected="false">Best Selling</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="trending-sale-link" data-toggle="tab" href="#trending-sale-tab" role="tab" aria-controls="trending-sale-tab" aria-selected="false">On Sale</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-1-5col d-none d-xl-block">
                    <div class="banner">
                        <a href="#">
                            <img src="<?php echo ot_get_option('trending_image'); ?>" alt="banner">
                        </a>
                    </div>
                </div>

                <div class="col-xl-4-5col">
<div class="tab-content tab-content-carousel just-action-icons-sm">

    <div class="tab-pane p-0 fade show active" id="trending-top-tab" role="tabpanel">
        <div class="owl-carousel owl-full carousel-equal-height carousel-with-shadow products" data-toggle="owl"
             data-owl-options='{"nav": true, "dots": false, "margin": 20, "loop": false, "responsive": {"0": {"items":2}, "480": {"items":2}, "768": {"items":3}, "992": {"items":4}}}'>
            <?php
            $args = array(
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => 8,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => 'top-rated',
                    ),
                ),
            );
            $top_rated = new WP_Query( $args );
            if ( $top_rated->have_posts() ) :
             while ( $top_rated->have_posts() ) : $top_rated->the_post();
             $product = wc_get_product( get_the_ID() );
             global $product;
            if ( ! $product ) continue;
                    ?>
                    <div class="product product-2">
                        <figure class="product-media">
                            <a href="<?php echo esc_url( get_permalink() ); ?>">
                                <?php echo $product->get_image('woocommerce_thumbnail', array('class' => 'product-image')); ?>
                            </a>
                            <div class="product-action-vertical">
                                <a href="#" class="btn-product-icon btn-wishlist" title="Add to wishlist"></a>
                            </div>
                            <div class="product-action">
                                <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="btn-product btn-cart" title="Add to cart"><span>add to cart</span></a>
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn-product btn-quickview" title="Quick view"><span>quick view</span></a>
                            </div>
                        </figure>
                        <div class="product-body">
                            <div class="product-cat"><?php echo wc_get_product_category_list( $product->get_id() ); ?></div>
                            <h3 class="product-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h3>
                            <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                        </div>
                    </div>
                <?php
                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>

    <div class="tab-pane p-0 fade" id="trending-best-tab" role="tabpanel">
        <div class="owl-carousel owl-full carousel-equal-height carousel-with-shadow products" data-toggle="owl"
             data-owl-options='{"nav": true, "dots": false, "margin": 20, "loop": false, "responsive": {"0": {"items":2}, "480": {"items":2}, "768": {"items":3}, "992": {"items":4}}}'>
            <?php
            $args = array(
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => 8,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => 'best-selling',
                    ),
                ),
            );
            $best_selling = new WP_Query( $args );
            if ( $best_selling->have_posts() ) :
                while ( $best_selling->have_posts() ) : $best_selling->the_post();
                global $product;
                $product = wc_get_product( get_the_ID() );
                    if ( ! $product ) continue;
                    ?>
                    <div class="product product-2">
                        <figure class="product-media">
                            <a href="<?php echo esc_url( get_permalink() ); ?>">
                                <?php echo $product->get_image('woocommerce_thumbnail', array('class' => 'product-image')); ?>
                            </a>
                            <div class="product-action-vertical">
                                <a href="#" class="btn-product-icon btn-wishlist" title="Add to wishlist"></a>
                            </div>
                            <div class="product-action">
                                <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="btn-product btn-cart" title="Add to cart"><span>add to cart</span></a>
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn-product btn-quickview" title="Quick view"><span>quick view</span></a>
                            </div>
                        </figure>
                        <div class="product-body">
                            <div class="product-cat"><?php echo wc_get_product_category_list( $product->get_id() ); ?></div>
                            <h3 class="product-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h3>
                            <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                        </div>
                    </div>
                <?php
                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>

    <div class="tab-pane p-0 fade" id="trending-sale-tab" role="tabpanel">
        <div class="owl-carousel owl-full carousel-equal-height carousel-with-shadow products" data-toggle="owl"
             data-owl-options='{"nav": true, "dots": false, "margin": 20, "loop": false, "responsive": {"0": {"items":2}, "480": {"items":2}, "768": {"items":3}, "992": {"items":4}}}'>
            <?php
            $args = array(
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => 8,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => 'on-sale',
                    ),
                ),
            );
            $loop = new WP_Query( $args );
            if ( $loop->have_posts() ) :
                while ( $loop->have_posts() ) : $loop->the_post();
                global $product;
                $product = wc_get_product( get_the_ID() );
                    if ( ! $product ) continue;
                    ?>
                    <div class="product product-2">
                        <figure class="product-media">
                            <a href="<?php echo esc_url( get_permalink() ); ?>">
                                <?php echo $product->get_image('woocommerce_thumbnail', array('class' => 'product-image')); ?>
                            </a>
                            <div class="product-action-vertical">
                                <a href="#" class="btn-product-icon btn-wishlist" title="Add to wishlist"></a>
                            </div>
                            <div class="product-action">
                                <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="btn-product btn-cart" title="Add to cart"><span>add to cart</span></a>
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn-product btn-quickview" title="Quick view"><span>quick view</span></a>
                            </div>
                        </figure>
                        <div class="product-body">
                            <div class="product-cat"><?php echo wc_get_product_category_list( $product->get_id() ); ?></div>
                            <h3 class="product-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h3>
                            <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                        </div>
                    </div>
                <?php
                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>

</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5"></div>

    <div class="container for-you">
        <div class="heading heading-flex mb-3">
            <div class="heading-left">
                <h2 class="title">Recommendation For You</h2>
            </div>
            <div class="heading-right">
                <a href="#" class="title-link">View All Recommendation <i class="icon-long-arrow-right"></i></a>
            </div>
        </div>

        <div class="products">
            <?php echo do_shortcode('[products limit="9" colums="6"]') ?>

        </div>
    </div>

    <div class="mb-4"></div>

    <div class="container">
        <hr class="mb-0">
    </div>

    <div class="icon-boxes-container bg-transparent">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon text-dark"><i class="icon-rocket"></i></span>
                        <div class="icon-box-content">
                            <h3 class="icon-box-title">Free Shipping</h3>
                            <p>Orders $50 or more</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon text-dark"><i class="icon-rotate-left"></i></span>
                        <div class="icon-box-content">
                            <h3 class="icon-box-title">Free Returns</h3>
                            <p>Within 30 days</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon text-dark"><i class="icon-info-circle"></i></span>
                        <div class="icon-box-content">
                            <h3 class="icon-box-title">Get 20% Off 1 Item</h3>
                            <p>when you sign up</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon text-dark"><i class="icon-life-ring"></i></span>
                        <div class="icon-box-content">
                            <h3 class="icon-box-title">We Support</h3>
                            <p>24/7 amazing services</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
jQuery(document).ready(function($) {
    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        $('.trending-products .owl-carousel').trigger('refresh.owl.carousel');
    });
});
jQuery(document).ready(function($) {
    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target_tab = $(e.target).attr("href");
        
        $(target_tab).find('.owl-carousel').trigger('destroy.owl.carousel').owlCarousel({
            nav: true,
            dots: false,
            margin: 20,
            loop: false,
            responsive: {
                "0": {"items":2},
                "480": {"items":2},
                "768": {"items":3},
                "992": {"items":4}
            }
        });
    });
});
jQuery(document).ready(function($) {
    // Brands Carousel Manual Initialization
    if ($.fn.owlCarousel) {
        $('.brands-carousel').owlCarousel({
            nav: false,
            dots: false,
            margin: 30,
            loop: true,
            autoplay: true,
            autoplayTimeout: 3000,
            responsive: {
                "0": {"items":2},
                "420": {"items":3},
                "600": {"items":4},
                "900": {"items":5},
                "1024": {"items":6}
            }
        });
    }
});
</script>
<style>
.brands-carousel {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
}
.brand img {
    display: block !important;
    max-width: 100%;
    height: auto;
    margin: 0 auto;
}
</style>
<?php get_footer(); ?>