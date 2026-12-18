<?php 
    $args = [
        'post_type' => 'slider', 'post_per_page' => '-1', 'order' => 'ASC', 'orderby' => 'ID'  
    ];
    $slider = new WP_Query( $args );
?>
<?php if( $slider->have_posts() ) :?>
<div id="property-slider" class="clearfix">
            <div class="flexslider">
                <ul class="slides">
                     <?php while( $slider->have_posts() ) : $slider->the_post(); ?>
                    <li>
                        <?php if(has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( '', ['class' => 'img-responsive', 'alt' => ''] ); ?>
                        <?php else: ?>
                            <?php get_template_part( 'templates/content-none' );?>
                        <?php endif;?>
                    </li>
                    <?php endwhile ?>
                </ul>
            </div>
    </div>
<?php endif; ?>