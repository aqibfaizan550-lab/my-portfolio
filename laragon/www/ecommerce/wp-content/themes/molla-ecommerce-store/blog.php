<?php
/*
Template Name: Blog
*/
get_header();
?>

<main class="main">
    <div class="page-header text-center" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">Blog Classic<span>Blog</span></h1>
        </div><!-- End .container -->
    </div><!-- End .page-header -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Classic</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->

    <div class="page-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <?php
                    $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                    if ( ! $paged && get_query_var( 'page' ) ) {
                        $paged = get_query_var( 'page' );
                    }

                    $args = [
                        'post_type'      => 'post',
                        'orderby'        => 'ID',
                        'order'          => 'DESC',
                        'post_status'    => 'publish',
                        'posts_per_page' => 4, // Testing ke liye filhal 5 rakh lo taake 5 posts hote hi pagination show ho jaye!
                        'paged'          => $paged
                    ];
                    $posts_query = new WP_Query($args);
                    ?>

                    <?php if($posts_query->have_posts()) : ?>
                        <?php while($posts_query->have_posts()) : $posts_query->the_post(); ?>
                            <article class="entry">
                                <?php if (has_post_thumbnail()) : ?>
                                <figure class="entry-media">
                                    <a href="<?php the_permalink(); ?>">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="<?php the_title(); ?>">
                                    </a>
                                </figure><!-- End .entry-media -->
                                <?php endif; ?>

                                <div class="entry-body">
                                    <div class="entry-meta">
                                        <span class="entry-author">
                                            by <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a>
                                        </span>
                                        <span class="meta-separator">|</span>
                                        <a href="<?php the_permalink(); ?>"><?php echo get_the_date('F d, Y'); ?></a>
                                        <span class="meta-separator">|</span>
                                        <a href="<?php comments_link(); ?>"><?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></a>
                                    </div><!-- End .entry-meta -->

                                    <h2 class="entry-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2><!-- End .entry-title -->

                                    <div class="entry-cats">
                                        in <?php the_category(', '); ?>
                                    </div><!-- End .entry-cats -->

                                    <div class="entry-content">
                                        <?php the_excerpt(); ?>
                                        <a href="<?php the_permalink(); ?>" class="read-more">Continue Reading</a>
                                    </div><!-- End .entry-content -->
                                </div><!-- End .entry-body -->
                            </article><!-- End .entry -->
                        <?php endwhile; ?>

                        <!-- Styled Blog Pagination -->

                        <nav aria-label="Page navigation" class="mt-4 mb-4">
                            <?php
                            $pagination = paginate_links(array(
                                'base'      => add_query_arg('paged', '%#%', get_permalink()),
                                'format'    => '',
                                'current'   => $paged,
                                'total'     => $posts_query->max_num_pages,
                                'prev_text' => '<i class="icon-angle-left"></i><span>Prev</span>',
                                'next_text' => '<span>Next</span><i class="icon-angle-right"></i>',
                                'type'      => 'array',
                            ));

                            if ($pagination) {
                                echo '<ul class="pagination justify-content-center">';

                                foreach ($pagination as $page) {
                                    if (strpos($page, 'current') !== false) {
                                        echo '<li class="page-item active">';
                                        echo str_replace('page-numbers', 'page-link', $page);
                                        echo '</li>';
                                    } else {
                                        echo '<li class="page-item">';
                                        echo str_replace('page-numbers', 'page-link', $page);
                                        echo '</li>';
                                    }
                                }

                                echo '</ul>';
                            }
                            ?>
                        </nav>

                        <?php wp_reset_postdata(); ?>
                    <?php else : ?>
                        <p>No posts found.</p>
                    <?php endif; ?>
                    
                </div><!-- End .col-lg-9 -->

                <aside class="col-lg-3">
                    <div class="sidebar">
                        <div class="widget widget-search">
                            <h3 class="widget-title">Search</h3><!-- End .widget-title -->

                            <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
                                <label for="ws" class="sr-only">Search in blog</label>
                                <input type="search" class="form-control" name="s" id="ws" placeholder="Search in blog" required>
                                <button type="submit" class="btn"><i class="icon-search"></i><span class="sr-only">Search</span></button>
                            </form>
                        </div><!-- End .widget -->

                        <div class="widget widget-cats">
                            <h3 class="widget-title">Categories</h3><!-- End .widget-title -->
                            <ul>
                                <?php
                                wp_list_categories( array(
                                    'title_li' => '',
                                    'show_count' => true,
                                ) );
                                ?>
                            </ul>
                        </div><!-- End .widget -->

                        <div class="widget">
                            <h3 class="widget-title">Popular Posts</h3><!-- End .widget-title -->
                            <ul class="posts-list">
                                <?php
                                $pop_args = array(
                                    'posts_per_page' => 4,
                                    'orderby'        => 'comment_count',
                                    'order'          => 'DESC',
                                    'post_status'    => 'publish'
                                );
                                $pop_query = new WP_Query( $pop_args );
                                if ( $pop_query->have_posts() ) :
                                    while ( $pop_query->have_posts() ) : $pop_query->the_post();
                                ?>
                                <li>
                                    <?php if (has_post_thumbnail()) : ?>
                                    <figure>
                                        <a href="<?php the_permalink(); ?>">
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')); ?>" alt="post">
                                        </a>
                                    </figure>
                                    <?php endif; ?>
                                    <div>
                                        <span><?php echo get_the_date('M d, Y'); ?></span>
                                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    </div>
                                </li>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                endif;
                                ?>
                            </ul><!-- End .posts-list -->
                        </div><!-- End .widget -->

                        <div class="widget widget-banner-sidebar">
                            <div class="banner-sidebar-title">ad box 280 x 280</div><!-- End .ad-title -->
                            <div class="banner-sidebar banner-overlay">
                                <a href="#">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/blog/sidebar/banner.jpg" alt="banner">
                                </a>
                            </div><!-- End .banner-ad -->
                        </div><!-- End .widget -->

                        <div class="widget">
                            <h3 class="widget-title">Browse Tags</h3><!-- End .widget-title -->
                            <div class="tagcloud">
                                <?php
                                $tags = get_tags();
                                foreach ( $tags as $tag ) {
                                    echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">' . esc_html( $tag->name ) . '</a>';
                                }
                                ?>
                            </div><!-- End .tagcloud -->
                        </div><!-- End .widget -->

                        <div class="widget widget-text">
                            <h3 class="widget-title">About Blog</h3><!-- End .widget-title -->
                            <div class="widget-text-content">
                                <p>Vestibulum volutpat, lacus a ultrices sagittis, mi neque euismod dui, pulvinar nunc sapien ornare nisl.</p>
                            </div><!-- End .widget-text-content -->
                        </div><!-- End .widget -->
                    </div><!-- End .sidebar -->
                </aside><!-- End .col-lg-3 -->
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .page-content -->
</main><!-- End .main -->

<?php get_footer(); ?>