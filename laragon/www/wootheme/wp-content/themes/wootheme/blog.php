<?php
/*
Template Name: blog
*/
get_header();
?>

<?php
    $args = [
        'post_type'      => 'post',
        'posts_per_page' => -1,
        'order'          => 'DESC',
        'orderby'        => 'ID',
    ];
    $blog_query = new WP_Query( $args );
?>

<main class="main">
<div class="page-header text-center" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
    <div class="container">
        <h1 class="page-title">Blog Classic<span>Blog</span></h1>
    </div></div><nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Blog</a></li>
            <li class="breadcrumb-item active" aria-current="page">Classic</li>
        </ol>
    </div></nav><div class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <?php if ( $blog_query->have_posts() ) : ?>
                <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
                <article class="entry">
                    <figure class="entry-media">
                        <a href="<?php the_permalink(); ?>">
                            <img src="<?php if(has_post_thumbnail()){
                                the_post_thumbnail('full', ['class' => 'post-thumbnail']);
                            } ?>">
                        </a>
                    </figure><div class="entry-body">
                        <div class="entry-meta">
                            <span class="entry-author">
                                by <a href="#"><?php the_author(); ?></a>
                            </span>
                            <span class="meta-separator">|</span>
                            <a href="#"><?php echo get_the_date(); ?></a>
                            <span class="meta-separator">|</span>
                            <a href="#"><?php comments_number( '0 Comments', '1 Comment', '% Comments' ); ?></a>
                        </div><h2 class="entry-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2><div class="entry-cats">
                            in <?php the_category(', '); ?>
                        </div><div class="entry-content">
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>" class="read-more">Continue Reading</a>
                        </div></div></article><?php endwhile; ?>
                <?php wp_reset_postdata(); ?> <?php endif; ?>

                <nav aria-label="Page navigation">
                    <?php
                        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                        $args = [
                            'post_type'      => 'post',
                            'posts_per_page' => 5,
                            'paged'          => $paged,
                            'order'          => 'DESC',
                            'orderby'        => 'ID',
                        ];
                        $blog_query = new WP_Query( $args );
                    ?>
                <ul class="pagination">
                    <?php
                    $big = 999999999;
                    $pages = paginate_links([
                        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                        'format'    => '?paged=%#%',
                        'current'   => max(1, get_query_var('paged')),
                        'total'     => $blog_query->max_num_pages,
                        'type'      => 'array',
                        'prev_text' => '<span aria-hidden="true"><i class="icon-long-arrow-left"></i></span>Prev',
                        'next_text' => 'Next <span aria-hidden="true"><i class="icon-long-arrow-right"></i></span>',
                    ]);

                    if (is_array($pages)) {
                        foreach ($pages as $page) {
                            if (strpos($page, 'current') !== false) {
                                echo '<li class="page-item active" aria-current="page">' . str_replace('page-numbers current', 'page-link', $page) . '</li>';
                            } else {
                                echo '<li class="page-item">' . str_replace('page-numbers', 'page-link', $page) . '</li>';
                            }
                        }
                    }
                    ?>
                </ul>
            </nav>
            </div>
            <aside class="col-lg-3">
                <div class="sidebar">
                    <div class="widget widget-search">
                        <h3 class="widget-title">Search</h3>
                        <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                            <label for="ws" class="sr-only">Search in blog</label>
                            <input type="search" class="form-control" name="s" id="ws" placeholder="Search in blog" value="<?php echo get_search_query(); ?>" required>
                            <button type="submit" class="btn"><i class="icon-search"></i><span class="sr-only">Search</span></button>
                        </form>
                    </div>

                    <div class="widget widget-cats">
                        <h3 class="widget-title">Categories</h3>
                        <ul>
                            <?php 
                            $categories = get_categories();
                            foreach($categories as $category) : ?>
                                <li><a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"><?php echo esc_html($category->name); ?><span><?php echo intval($category->count); ?></span></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="widget">
                        <h3 class="widget-title">Popular Posts</h3>
                        <ul class="posts-list">
                            <?php
                            $args = [
                                'post_type'      => 'post',
                                'posts_per_page' => 1,
                                'orderby'        => 'rand',
                            ];
                            $popular = new WP_Query($args);

                            if ($popular->have_posts()) : 
                                while ($popular->have_posts()) : $popular->the_post(); ?>
                                    <li>
                                        <?php if (has_post_thumbnail()) : ?>
                                            <figure>
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php the_post_thumbnail('full', ['class' => 'post-thumbnail']); ?>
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
                        </ul>
                    </div>
                    
                    <div class="widget">
                        <h3 class="widget-title">Browse Tags</h3>
                        <div class="tagcloud">
                            <?php
                            $all_tags = get_tags([
                                'hide_empty' => true
                            ]);

                            if ($all_tags) :
                                foreach ($all_tags as $tag) : ?>
                                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
                                        <?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach;
                            else :
                                echo '<span>No tags found.</span>';
                            endif;
                            ?>
                        </div>
                    </div>

                </div>
            </aside>
        </div></div></div></main>
<?php get_footer(); ?>