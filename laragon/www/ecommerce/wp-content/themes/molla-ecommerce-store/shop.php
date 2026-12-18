<?php
/*
    Template Name: Shop
 */
get_header();
?>

        <main class="main">
        	<div class="page-header text-center" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
        		<div class="container-fluid">
        			<h1 class="page-title">Fullwidth No Sidebar<span>Shop</span></h1>
        		</div><!-- End .container-fluid -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
                <div class="container-fluid">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Fullwidth</li>
                    </ol>
                </div><!-- End .container-fluid -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container-fluid">

                    <div class="products">
                        <div class="row">
                            <?php
                            $paged = (get_query_var('paged')) ? get_query_var('paged' ) : 1;
                            $args = array(
                                'post_type'      => 'product',
                                'posts_per_page' => 12, // Ek page par 12 products
                                'paged'          => $paged,
                                'post_status'    => 'publish'
                            );

                            $shop_query = new WP_Query($args);

                            if ($shop_query->have_posts()) :
                                while ($shop_query->have_posts()) : $shop_query->the_post();
                                    global $product;
                            ?>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-3 col-xxl-2">
                                    <div class="product">
                                        <figure class="product-media">
                                            <?php if ( $product->is_on_sale() ) : ?>
                                                <span class="product-label label-sale">Sale</span>
                                            <?php endif; ?>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php 
                                                if (has_post_thumbnail()) {
                                                    echo '<img src="' . esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')) . '" alt="Product image" class="product-image">';
                                                } else {
                                                    echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder" class="product-image">';
                                                }
                                                ?>
                                            </a>

                                            <div class="product-action action-icon-top">
                                                <?php echo apply_filters( 'woocommerce_loop_add_to_cart_link', sprintf( '<a href="%s" rel="nofollow" data-product_id="%s" data-product_sku="%s" class="btn-product btn-cart %s"><span>%s</span></a>',
                                                    esc_url( $product->add_to_cart_url() ),
                                                    esc_attr( $product->get_id() ),
                                                    esc_attr( $product->get_sku() ),
                                                    $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                                                    esc_html( $product->add_to_cart_text() )
                                                ), $product ); ?>
                                            </div><!-- End .product-action -->
                                        </figure><!-- End .product-media -->

                                        <div class="product-body">
                                            <div class="product-cat">
                                                <?php echo wc_get_product_category_list( $product->get_id(), ', ' ); ?>
                                            </div><!-- End .product-cat -->
                                            <h3 class="product-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><!-- End .product-title -->
                                            <div class="product-price">
                                                <?php echo $product->get_price_html(); ?>
                                            </div><!-- End .product-price -->
                                        </div><!-- End .product-body -->
                                    </div><!-- End .product -->
                                </div><!-- End .col-6 -->
                            <?php 
                                endwhile;
                                wp_reset_postdata();
                            else:
                                echo '<p class="text-center">No products found.</p>';
                            endif;
                            ?>
                        </div><!-- End .row -->

                        <!-- Perfectly Styled Pagination for Shop Page -->
                        <nav aria-label="Page navigation" class="mt-4 mb-4">
                            <?php
                            $big = 999999999;
                            $pagination = paginate_links( array(
                                'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                                'format'    => '?paged=%#%',
                                'current'   => max( 1, get_query_var('paged') ),
                                'total'     => $shop_query->max_num_pages,
                                'prev_text' => '<i class="icon-angle-left"></i><span>Prev</span>',
                                'next_text' => '<span>Next</span><i class="icon-angle-right"></i>',
                                'type'      => 'array',
                            ) );

                            if ( ! empty( $pagination ) ) {
                                echo '<ul class="pagination justify-content-center">';
                                foreach ( $pagination as $page ) {
                                    $page = str_replace( 'page-numbers', 'page-link', $page );
                                    if ( strpos( $page, 'current' ) !== false ) {
                                        echo '<li class="page-item active">' . str_replace( 'current', '', $page ) . '</li>';
                                    } else {
                                        echo '<li class="page-item">' . $page . '</li>';
                                    }
                                }
                                echo '</ul>';
                            }
                            ?>
                        </nav>

                    </div><!-- End .products -->

                    <div class="sidebar-filter-overlay"></div><!-- End .sidebar-filter-overlay -->

                </div><!-- End .container-fluid -->
            </div><!-- End .page-content -->
        </main>

<?php get_footer(); ?>