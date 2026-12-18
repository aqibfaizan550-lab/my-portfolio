<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package wootheme
 */

get_header();
?>

<main class="main">
    <div class="page-header text-center" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title"><?php the_archive_title(); ?><span></span></h1>
        </div>
    </div>
    
    <div class="page-content">
        <div class="container">
            <div class="row">
                
                <div class="col-lg-9 col-md-8">
                    <?php if ( have_posts() ) : ?>

                        <?php
                        /* Start the Loop */
                        while ( have_posts() ) :
                            the_post();

                            /*
                             * Include the Post-Type-specific template for the content.
                             */
                            get_template_part( 'template-parts/content', get_post_type() );

						endwhile;
                        
                        the_posts_navigation();

                    else :

                        get_template_part( 'template-parts/content', 'none' );

                    endif;
					if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;


					
                    ?>
                </div><div class="col-lg-3 col-md-4">
                    <?php get_sidebar(); ?>
                </div></div></div></div></main><?php
get_footer();