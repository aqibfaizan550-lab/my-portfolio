<div class="widget">
    <div class="widget-title">
        <h4>Latest Laptops</h4>
        <hr>
    </div>
    <!-- end widget-title -->

    <div class="reviewlist review-posts row m30">
        <?php
            $recent_posts = wp_get_recent_posts(array(
                'numberposts' => 6, 
                'post_status' => 'publish' 
            ));
            foreach( $recent_posts as $post_item ) : ?>
        <div class="post-review col-md-4 col-sm-12">
            <div class="post-media entry">
                <a href="#" title="">
                <?php if(has_post_thumbnail() ) : ?>
                    <?php get_the_post_thumbnail($post_item['ID'],  'full'); ?>
                    <?php else: ?>
                        <?php get_template_part( 'templates/content-none' );?>
                    <?php endif;?>
                    <div class="magnifier">
                    </div>
                </a>
            </div>
            <!-- end media -->
            <div class="post-title">
                <h3><a href="<?php echo get_permalink($post_item['ID']) ?>"><?php echo $post_item['post_title']?></a>
            </h3>
            </div>
            <!-- end post-title -->
        </div>
                <?php endforeach; ?>
        

    </div>

</div>