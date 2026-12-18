
<?php 
/*
  Template Name: Faq
*/

get_header();
?>

<main class="main">
    <div class="page-header text-center" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">F.A.Q<span>Pages</span></h1>
        </div>
    </div>

    <nav aria-label="breadcrumb" class="breadcrumb-nav">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">FAQ</li>
            </ol>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">

            <?php
            $categories = get_terms(array(
                'taxonomy' => 'faq_category',
                'hide_empty' => false,
            ));

            if (!empty($categories) && !is_wp_error($categories)) :
                foreach ($categories as $cat) :
            ?>

                <h2 class="title text-center mb-3">
                    <?php echo esc_html($cat->name); ?>
                </h2>

                <?php
                $faqs = new WP_Query(array(
                    'post_type' => 'faq',
                    'posts_per_page' => -1,
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'faq_category',
                            'field' => 'term_id',
                            'terms' => $cat->term_id
                        )
                    )
                ));
                ?>

                <div class="accordion accordion-rounded">

                    <?php while ($faqs->have_posts()) : $faqs->the_post(); ?>

                        <div class="card card-box card-sm bg-light">

                            <div class="card-header">
                                <h2 class="card-title">
                                    <a role="button" data-toggle="collapse" href="#collapse-<?php the_ID(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                            </div>

                            <div id="collapse-<?php the_ID(); ?>" class="collapse">
                                <div class="card-body">
                                    <?php the_content(); ?>
                                </div>
                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

                <?php
                wp_reset_postdata();

                endforeach;
            endif;
            ?>

        </div>
    </div>

    <div class="cta cta-display bg-image pt-4 pb-4" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/backgrounds/cta/bg-7.jpg');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-9 col-xl-7">
                    <div class="row no-gutters flex-column flex-sm-row align-items-sm-center">

                        <div class="col">
                            <h3 class="cta-title text-white">If You Have More Questions</h3>
                            <p class="cta-desc text-white">Quisque volutpat mattis eros</p>
                        </div>

                        <div class="col-auto">
                            <a href="<?php echo home_url('/contact/'); ?>" class="btn btn-outline-white">
                                <span>CONTACT US</span>
                                <i class="icon-long-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
