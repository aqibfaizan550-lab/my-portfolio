<div id="post-<?php the_ID(); ?>" <?php post_class( 'large-widget m30' ); ?>>
    <div class="post row clearfix">
        <div class="col-md-5">
            <div class="post-media">
                <?php if(has_post_thumbnail() && !post_password_required() ) : ?>
                    <?php the_post_thumbnail( '', ['class' => 'img-responsive img-thumbnail', 'alt' => ''] ); ?>
                    <?php else: ?>
                        <?php get_template_part( 'templates/content-none' );?>
                    <?php endif;?>

            </div>
        </div>

            <div class="col-md-7">
                <div class="title-area">
                    <?php $category_list = get_the_category_list( ' | ' );?>
                    <?php if($category_list) : ?>
                    <div class="colorfulcats">
                        <span class="label label-info" style="color:white;"><?php echo $category_list;?></span>
                    </div>
                    <?php endif;?>
                    <?php if(is_single() ) :?>
                    <h3><?php the_title(); ?></h3>
                    <?php else :?>
                        <h3><a href="<?php echo permalink_link(); ?>"><?php the_title();?></a></h3>
                    <?php endif;?>

                        <?php if( is_search()) :?>
                            <p><?php the_excerpt(); ?></p>
                        <?php else: ?>
                            <?php the_excerpt(); ?>
                        <?php endif; ?>

                            <?php notifylaptops_post_meta(); ?>
                    <!-- end meta -->
                </div>
                <!-- /.pull-right -->
            </div>
        </div>
        <!-- end post -->
    </div>