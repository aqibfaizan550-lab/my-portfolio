<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package wootheme
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
    return;
}
?>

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