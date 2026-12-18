<!-- header start here -->
<?php
get_header();
?>
<!-- header end here -->
<?php 
if( have_posts()) : the_post(); 
?>
<div class="container sitecontainer single-wrapper bgw">
<div class="row">
<div class="col-md-9 col-sm-9 col-xs-12 m22 single-post">
    <div class="widget">
        <div class="large-widget m30">
            <div class="post clearfix">
                <div class="title-area">
                    <?php $category_list = get_the_category_list( ' | ' ); ?>
                    <?php if ( $category_list ) : ?>
                    <div class="colorfulcats">
                        <span class="label label-info" style="color:white;"><?php echo $category_list; ?></span>
                    </div>
                    <?php endif; ?>
                    <h3><?php the_title(); ?></h3>

                    <?php notifylaptops_post_meta(); ?>

                </div><!-- /.pull-right -->

                <div class="post-media">
                    <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( '', ['class' => 'img-responsive', 'alt' => ''] ); ?>
                    <?php else :?>
                    <h3>No image found!</h3>
                    <?php endif; ?>
                </div>
            </div><!-- end post -->

            <div class="post-desc">
                <p><?php the_content(); ?></p>


                <div class="post-sharing">
                    <ul class="list-inline">
                        <li><a href="#" class="fb-button btn btn-primary"><i class="fa fa-facebook"></i> <span
                                    class="hidden-xs">Share on Facebook</span></a></li>
                        <li><a href="#" class="tw-button btn btn-primary"><i class="fa fa-twitter"></i> <span
                                    class="hidden-xs">Tweet on Twitter</span></a></li>
                        <li><a href="#" class="gp-button btn btn-primary"><i class="fa fa-google-plus"></i></a>
                        </li>
                    </ul>
                </div><!-- end post-sharing -->
            </div><!-- end post-desc -->

            <div class="post-bottom">
                <div class="row">
                    <div class="col-md-8">
                        <div class="tags">
                            <h4>Tags</h4>
                            <?php echo get_the_tag_list( '',' ' ); ?>
                        </div><!-- end tags -->
                    </div><!-- end col -->

                    <!-- end col -->
                </div><!-- end row -->
            </div><!-- end bottom -->

            <div class="post-bottom">
                <div class="row">
                    <div class="col-md-8">
                        <div class="tags">
                            <h4>Product Specification</h4>
                            <table class="table table-hover">
                                <tr>
                                    <th>Processor</th>
                                    <td><?php the_field('processor');?></td>
                                </tr>
                                 <tr>
                                    <th>Installed RAM</th>
                                    <td><?php the_field('installed_ram');?></td>
                                </tr>
                                 <tr>
                                    <th>Screen Size</th>
                                    <td><?php the_field('screen_size');?></td>
                                </tr>
                                 <tr>
                                    <th>Operating System</th>
                                    <td><?php the_field('operating_system');?></td>
                                </tr>
                                 <tr>
                                    <th>Storage Capacity</th>
                                    <td><?php the_field('storage_capacity');?></td>
                                </tr>
                            </table>
                    </div><!-- end tags -->
                    </div><!-- end col -->

                    <!-- end col -->
                </div><!-- end row -->
            </div>


            <?php if(get_the_author_meta( 'description' )) : ?>
            <div class="authorbox">
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                        <div class="post clearfix">
                            <div class="avatar-author">
                                <a href="author.html">
                                    <?php echo get_avatar( get_the_author_meta( 'user_email' ), '80' );?>
                                </a>
                            </div>
                            <div class="author-title desc">
                                <a href="single.html"><?php the_author_meta('display_name');?></a>
                                <a class="authorlink" href=""><?php the_author_meta('url');?></a>
                                <p><?php the_author_meta( 'description' );?></p>
                                <ul class="list-inline authorsocial">
                                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end authorbox -->
            <?php endif; ?>

            <div class="row m22 related-posts">
                <div class="col-md-12">
                    <div class="widget">
                        <div class="widget-title">
                            <h4>You May Also Like <span><a href="#">View all</a></span></h4>
                            <hr>
                        </div><!-- end widget-title -->

        <div class="review-posts row m30">
            <?php  
                $post_id = get_the_ID();
                $cat_ids = [];
                $categories = get_the_category( $post_id );

                if(!empty($categories) && !is_wp_error( $categories )) :
                    foreach ($categories as $category) :
                        array_push($cat_ids, $category->term_id);
                    endforeach;    
                endif;

                $current_post_type = get_post_type($post_id);

                $query_args = [
                    'category__in'  => $cat_ids,
                    'post_type'     => $current_post_type,
                    'post__not_in'  => array($post_id),
                    'posts_per_page' =>  6,
                ];
                $related_cats_post = new WP_Query( $query_args );

            ?>
            <?php if($related_cats_post->have_posts()) : ?>
            <?php while($related_cats_post->have_posts()) :
            $related_cats_post->the_post(); ?>
            <div class="post-review col-md-4 col-sm-12 col-xs-12">
                <div class="post-media entry">
                      <?php if(has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( '', ['class' => 'img-responsive img-thumbnail', 'alt' => ''] ); ?>
                    <?php else: ?>
                        <?php get_template_part( 'templates/content-none' );?>
                    <?php endif;?>
                    <!-- end magnifier -->
                </div><!-- end media -->
                <div class="post-title">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h3>
                </div><!-- end post-title -->
            </div><!-- end post-review -->
            <?php endwhile;?>
            <?php wp_reset_postdata();?>
            <?php endif;?>

        </div><!-- end review-post -->
                    </div><!-- end widget -->
                </div><!-- end col -->
            </div><!-- end row -->

            <!-- calling commetns here -->
            <?php comments_template();?>
        </div><!-- end large-widget -->
    </div><!-- end widget -->
</div><!-- end col -->

<?php get_sidebar(); ?>
</div><!-- end row -->
</div>
<!-- sidebar start here -->
<!-- sidebar end here -->
<?php endif;?>
<!-- footer start here -->
<?php 
get_footer();
?>
<!-- footer end here -->