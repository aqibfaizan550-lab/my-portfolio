<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package wootheme
 */

get_header();
?>

<main class="main">
    <div class="page-header text-center" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title"><?php echo get_the_title(); ?><span>Blog</span></h1>
        </div>
    </div><div class="page-content">
        <div class="container">
            <div class="row">
                
                <div class="col-lg-9">
                    <?php
                    while ( have_posts() ) :
                        the_post();

                        get_template_part( 'template-parts/content', get_post_type() );

                        the_post_navigation(
                            array(
                                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'wootheme' ) . '</span> <span class="nav-title">%title</span>',
                                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'wootheme' ) . '</span> <span class="nav-title">%title</span>',
                            )
                        );

                        // If comments are open or we have at least one comment, load up the comment template.
                        if ( comments_open() || get_comments_number() ) :
                            comments_template();
                        endif;

                    endwhile; // End of the loop.
                    ?>
                </div><aside class="col-lg-3">
                    <?php 
                    get_sidebar(); 
                    ?>
                </aside></div></div></div></main><?php
get_footer();