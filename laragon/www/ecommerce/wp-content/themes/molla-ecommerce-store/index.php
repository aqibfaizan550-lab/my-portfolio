<?php get_header(); ?>
<div class="wrap-container">   
<main class="main">
    <div class="mb-2"></div><!-- End .mb-2 -->

    <div class="container">
        <div class="row">
            <div class="col-xl-3 d-none d-xl-block">
                <nav class="side-nav">
                    <div class="sidenav-title">Browse Categories</div><!-- End .sidenav-title -->
                    <ul class="menu-vertical sf-arrows">
                        <?php
                        $categories = get_terms(array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => false,
                            'parent'     => 0,
                        ));

                        if (!empty($categories) && !is_wp_error($categories)) :
                            foreach ($categories as $category) :
                        ?>
                            <li>
                                <a href="<?php echo esc_url(get_term_link($category)); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </a>

                                <?php
                                $subcategories = get_terms(array(
                                    'taxonomy'   => 'product_cat',
                                    'hide_empty' => false,
                                    'parent'     => $category->term_id,
                                ));

                                if (!empty($subcategories) && !is_wp_error($subcategories)) :
                                ?>
                                    <ul>
                                        <?php foreach ($subcategories as $subcategory) : ?>
                                            <li>
                                                <a href="<?php echo esc_url(get_term_link($subcategory)); ?>">
                                                    <?php echo esc_html($subcategory->name); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </ul>
                </nav><!-- End .side-nav -->
            </div><!-- End .col-lg-3 -->

            <div class="col-lg-8 col-xl-6">
                <div class="banner banner-overlay banner-lg  content-left">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_1_image') ?>" alt="Banner">
                    </a>
                    <div class="banner-content">
                        <h4 class="banner-subtitle"><?php echo ot_get_option('banner_1_text'); ?></h4>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/demos/demo-19/banners/banner-1-title.png" alt="Banner 1 Title" width="217" height="54" class="mb-1">
                        <a href="<?php echo ot_get_option('button_1_link'); ?>" class="banner-link size-lg"><?php echo ot_get_option('button_1_text'); ?><i class="icon-long-arrow-right"></i></a>
                    </div>
                </div><!-- End .banner -->
            </div><!-- End .col-lg-6 -->

            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="banner banner-overlay banner-sm content-right">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_2_image'); ?>" alt="Banner">
                    </a>
                    <div class="banner-content text-right">
                        <h4 class="banner-subtitle"><?php echo ot_get_option('banner_2_text'); ?></h4>
                        <a href="<?php echo ot_get_option('button_2_link'); ?>" class="banner-link"><?php echo ot_get_option('button_2_text'); ?><i class="icon-long-arrow-right"></i></a>
                    </div>
                </div><!-- End .banner -->

                <div class="banner banner-overlay d-none d-lg-block banner-sm content-right align-center">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_3_image') ?>" alt="Banner">
                    </a>
                    <div class="banner-content text-right">
                        <h4 class="banner-subtitle"><?php echo ot_get_option('banner_3_text'); ?></h4>
                        <h4 class="banner-price"><span class="off"></span></h4>
                        <a href="<?php echo ot_get_option('button_3_link'); ?>" class="banner-link"><?php echo ot_get_option('button_3_text'); ?><i class="icon-long-arrow-right"></i></a>
                    </div>
                </div><!-- End .banner -->
            </div><!-- End .col-lg-3 -->

            <div class="col-sm-6 col-lg-3">
                <div class="banner banner-overlay banner-sm content-right align-center">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_4_image') ?>" alt="Banner">
                    </a>
                    <div class="banner-content" style="left: auto; right: 3rem; align-items: flex-start;">
                        <h4 class="banner-subtitle"><?php echo ot_get_option('banner_4_text'); ?></h4>
                        <h4 class="banner-price"><span class="off"></span></h4>
                        <a href="<?php echo ot_get_option('button_4_link'); ?>" class="banner-link"><?php echo ot_get_option('button_4_text'); ?><i class="icon-long-arrow-right"></i></a>
                    </div>
                </div><!-- End .banner -->
            </div><!-- End .col-lg-3 -->

            <div class="col-lg-9">
                <div class="banner banner-overlay banner-lg">
                    <a href="#">
                        <img src="<?php echo ot_get_option('banner_5_image'); ?>" alt="Banner">
                    </a>
                    <div class="banner-content">
                        <h4 class="banner-subtitle"><?php echo ot_get_option('banner_5_text'); ?></h4>
                        <a href="<?php echo ot_get_option('button_5_link'); ?>" class="banner-link"><?php echo ot_get_option('button_5_text'); ?><i class="icon-long-arrow-right"></i></a>
                    </div>
                </div><!-- End .banner -->
            </div><!-- End .col-lg-9 -->
        </div><!-- End .row -->
    </div><!-- End .container -->

    <div class="icon-boxes-container icon-boxes-separator bg-transparent">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon">
                            <i class="icon-rocket"></i>
                        </span>
                        <div class="icon-box-content">
                            <h3 class="icon-box-title">Free Shipping</h3><!-- End .icon-box-title -->
                            <p>Orders $50 or more</p>
                        </div><!-- End .icon-box-content -->
                    </div><!-- End .icon-box -->
                </div><!-- End .col-sm-6 col-lg-3 -->

                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon">
                            <i class="icon-rotate-left"></i>
                        </span>

                        <div class="icon-box-content">
                            <h3 class="icon-box-title">Free Returns</h3><!-- End .icon-box-title -->
                            <p>Within 30 days</p>
                        </div><!-- End .icon-box-content -->
                    </div><!-- End .icon-box -->
                </div><!-- End .col-sm-6 col-lg-3 -->

                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon">
                            <i class="icon-info-circle"></i>
                        </span>

                        <div class="icon-box-content">
                            <h3 class="icon-box-title">Get 20% Off 1 Item</h3><!-- End .icon-box-title -->
                            <p>When you sign up</p>
                        </div><!-- End .icon-box-content -->
                    </div><!-- End .icon-box -->
                </div><!-- End .col-sm-6 col-lg-3 -->

                <div class="col-sm-6 col-lg-3">
                    <div class="icon-box icon-box-side">
                        <span class="icon-box-icon">
                            <i class="icon-life-ring"></i>
                        </span>

                        <div class="icon-box-content">
                            <h3 class="icon-box-title">We Support</h3><!-- End .icon-box-title -->
                            <p>24/7 amazing services</p>
                        </div><!-- End .icon-box-content -->
                    </div><!-- End .icon-box -->
                </div><!-- End .col-sm-6 col-lg-3 -->
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .icon-boxes-container -->

    <div class="bg-light pt-3 pb-5 mb-4">
        <div class="container">
            <ul class="nav nav-pills nav-big nav-border-anim justify-content-center mb-5" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="products-trending-link" data-toggle="tab" href="#products-trending-tab" role="tab" aria-controls="products-trending-tab" aria-selected="true">Now Trending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="products-new-link" data-toggle="tab" href="#products-new-tab" role="tab" aria-controls="products-new-tab" aria-selected="false">New Releases</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="products-best-link" data-toggle="tab" href="#products-best-tab" role="tab" aria-controls="products-best-tab" aria-selected="false">Best-Rated</a>
                </li>
            </ul>
            <div class="tab-content tab-content-carousel">
                <!-- 1. Now Trending Tab -->
                <div class="tab-pane p-0 fade show active" id="products-trending-tab" role="tabpanel" aria-labelledby="products-trending-link">
                    <?php 
                    echo do_shortcode('[products category="now-trending" limit="10" columns="5" orderby="menu_order" order="ASC"]'); 
                    ?>
                </div><!-- .End .tab-pane -->

                <!-- 2. New Releases Tab -->
                <div class="tab-pane p-0 fade" id="products-new-tab" role="tabpanel" aria-labelledby="products-new-link">
                    <?php 
                    echo do_shortcode('[products category="new-releases" order="ASC" orderBy="menu_order" limit="10" columns="5"]');
                    ?>
                </div><!-- .End .tab-pane -->

                <!-- 3. Best-Rated Tab -->
                <div class="tab-pane p-0 fade" id="products-best-tab" role="tabpanel" aria-labelledby="products-best-link">
                    <?php 
                    echo do_shortcode('[products category="top-rated" limit="10" columns="5" orderby="rating" order="DESC"]'); 
                    ?>
                </div><!-- .End .tab-pane -->
            </div><!-- End .tab-content -->
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <?php
                $args = [
                    'post_type' => 'ad_advertiesment',
                    'orderby'   => 'ID',
                    'order'     => 'DESC',
                    'post_status' => 'publish'
                ];

                $ads = new WP_Query($args);
            ?>

            <?php if ( $ads->have_posts() ) : ?>
                <?php while ( $ads->have_posts() ) : $ads->the_post(); 
                    $ads_image = get_the_post_thumbnail_url( get_the_ID(), 'full' ); 
                    $ads_title = get_the_title();
                    $ads_price = get_field('price');
                    $ads_link  = get_field('button_link');
                ?>
            <div class="col-sm-6 col-md-4">
                <div class="banner banner-overlay banner-sm banner-ad content-left align-center">
                    <a href="#">
                        <img src="<?php echo esc_url($ads_image); ?>" alt="Banner">
                    </a>
                    <div class="banner-content">
                        <h4 class="banner-subtitle"><?php echo esc_html($ads_title); ?></h4>
                        <h4 class="banner-price"><span class="off" style="font-weight: 600;">Save <span class="price"><?php echo esc_html($ads_price); ?></span></span></h4>
                        <a href="<?php echo esc_url($ads_link); ?>" class="banner-link">Buy Now<i class="icon-long-arrow-right"></i></a>
                    </div>
                </div><!-- End .banner -->
            </div><!-- End .col-md-4 -->
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div><!-- End .row -->
    </div><!-- End .container -->

    <div class="container">
        <hr class="mt-0 mb-4">
    </div><!-- End .container -->
    
    <div class="container">
        <div class="heading heading-flex mb-2 mb-lg-3">
            <div class="heading-left">
                <h2 class="title mb-0">Games Coming Soon</h2><!-- End .title -->
            </div><!-- End .heading-left -->

            <div class="heading-right">
                <a href="category.html" class="title-link">View more products <i class="icon-long-arrow-right"></i></a>
            </div><!-- End .heading-right -->
        </div><!-- End .heading -->

        <div class="games-soon">
            <div class="row">
                <div class="col-lg-7">
                    <div class="products">
                        <?php 
                        echo do_shortcode('[products category="coming-soon" limit="6" columns="3" orderby="date" order="DESC"]'); 
                        ?>
                    </div><!-- End .products -->
                </div><!-- End .col-lg-7 -->

                <div class="col-lg-5 order-lg-first">
                    <div class="games-banners-slider owl-carousel owl-simple" data-toggle="owl" 
                        data-owl-options='{
                            "nav": false, 
                            "dots": true,
                            "margin": 0,
                            "loop": false,
                            "items":1
                        }'>
                        <div class="banner banner-overlay product-banner">
                            <a href="#">
                                <img src="<?php echo ot_get_option('image'); ?>" alt="Banner">
                            </a>
                            <div class="banner-content align-items-center center">
                                <img class="banner-title-img mb-1" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/demos/demo-19/banners/banner-9-title.png" alt="Banner-9">
                                <h4 class="banner-price mb-2" style="font-weight: 600;"><?php echo ot_get_option('price'); ?></h4>
                                <a href="<?php echo ot_get_option('button_link'); ?>" class="banner-link size-lg">Pre-Order Now<i class="icon-long-arrow-right"></i></a>
                            </div>
                        </div><!-- End .banner -->
                    </div><!-- End .owl-carousel -->
                </div><!-- End .col-lg-5 -->
            </div><!-- End .row -->
        </div><!-- End .games-soon -->
    </div><!-- End .container -->

    <div class="mb-3"></div><!-- End .mb-3 -->

    <div class="container">
        <div class="heading heading-flex mb-2">
            <div class="heading-left">
                <h2 class="title mb-5">Consoles & Accessories</h2><!-- End .title -->
            </div><!-- End .heading-left -->

            <div class="heading-right">
                <a href="category.html" class="title-link">View more products <i class="icon-long-arrow-right"></i></a>
            </div><!-- End .heading-right -->
        </div><!-- End .heading -->

        <?php echo do_shortcode('[products limit="6" orderby="id" order="DESC" category="gaming-accesories" visibility="visible" ]'); ?>

        <div class="mb-5"></div><!-- End .mb-4 -->
    </div><!-- End .container -->

    <div class="blog-posts bg-light pt-4 pb-5">
        <div class="container">
            <div class="heading heading-flex mb-2">
                <div class="heading-left">
                    <h2 class="title mb-0">From Our Blog</h2><!-- End .title -->
                </div><!-- End .heading-left -->

                <div class="heading-right">
                    <a href="blog.html" class="title-link">View more articles <i class="icon-long-arrow-right"></i></a>
                </div><!-- End .heading-right -->
            </div><!-- End .heading -->
            
            <div class="owl-carousel owl-simple carousel-equal-height" data-toggle="owl" 
                data-owl-options='{
                    "nav": false, 
                    "dots": true,
                    "items": 3,
                    "margin": 20,
                    "loop": false,
                    "responsive": {
                        "0": {
                            "items":1
                        },
                        "600": {
                            "items":2
                        },
                        "992": {
                            "items":3
                        },
                        "1200": {
                            "items":4,
                            "nav": true
                        }
                    }
                }'>
                <?php
                    $args = [
                        'post_type' => 'post',
                        'orderby'   => 'ID',
                        'order'     => 'DESC',
                        'post_status' => 'publish'
                    ];

                    $posts = new WP_Query($args);
                ?>

                <?php if($posts->have_posts()) : ?>
                <?php while($posts->have_posts()) : $posts->the_post(); ?>
                <article class="entry">
                    <figure class="entry-media">
                        <a href="<?php the_permalink(); ?>">
                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="image desc">
                        </a>
                    </figure><!-- End .entry-media -->

                    <div class="entry-body">
                        <div class="entry-meta">
                            <a href="<?php the_permalink(); ?>"><?php echo get_the_date(); ?></a>, 
                            <a href="<?php comments_link(); ?>"><?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></a>
                        </div><!-- End .entry-meta -->

                        <h3 class="entry-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3><!-- End .entry-title -->
                    </div><!-- End .entry-body -->
                </article><!-- End .entry -->
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div><!-- End .owl-carousel -->
        </div><!-- End .container -->
    </div><!-- End .blog-posts -->
</main><!-- End .main -->
<?php get_footer(); ?>