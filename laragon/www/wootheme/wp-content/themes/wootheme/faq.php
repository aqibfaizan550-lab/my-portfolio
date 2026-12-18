<?php
/*
Template Name: Faq
*/
get_header();
?>

<main class="main">
    <div class="page-header text-center" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/page-header-bg.jpg')">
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
            // Humne hide_empty ko false kiya hai taake agar koi category empty bhi lage toh debug ho sake
            $categories = get_terms(array(
                'taxonomy'   => 'faq_categories',
                'hide_empty' => false, 
            ));

            if (!empty($categories) && !is_wp_error($categories)) :
                $cat_counter = 1; 
                foreach ($categories as $category) : 
                    
                    // Pehle hi check kar letay hain ke is category mein posts hain ya nahi
                    $faq_args = array(
                        'post_type'      => 'question_answer',
                        'posts_per_page' => -1, 
                        'post_status'    => 'publish',
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'faq_categories',
                                'field'    => 'term_id',
                                'terms'    => $category->term_id,
                            ),
                        ),
                    );

                    $faq_query = new WP_Query($faq_args);
                    
                    // Agar is category mein posts hain, tabhi heading aur accordion dikhao
                    if ($faq_query->have_posts()) :
                        ?>
                        <h2 class="title text-center mb-3"><?php echo esc_html($category->name); ?></h2>
                        
                        <div class="accordion accordion-rounded" id="accordion-<?php echo $cat_counter; ?>">
                            <?php
                            $post_counter = 1; 
                            
                            while ($faq_query->have_posts()) : $faq_query->the_post(); 
                                $unique_id = $cat_counter . '-' . $post_counter;
                                $is_first = ($post_counter === 1) ? true : false;

                                // ACF Fields ko fetch kar rahe hain jo aapke backend mein hain
                                $custom_question = get_field('question'); // Agar field ka slug 'question' hai
                                $custom_answer   = get_field('answer');   // Agar field ka slug 'answer' hai

                                // Agar ACF field khali ho toh fallback ke liye post title aur content use hoga
                                $display_question = !empty($custom_question) ? $custom_question : get_the_title();
                                $display_answer   = !empty($custom_answer) ? $custom_answer : get_the_content();
                                ?>
                                <div class="card card-box card-sm bg-light">
                                    <div class="card-header" id="heading-<?php echo $unique_id; ?>">
                                        <h2 class="card-title">
                                            <a class="<?php echo $is_first ? '' : 'collapsed'; ?>" 
                                               role="button" 
                                               data-toggle="collapse" 
                                               href="#collapse-<?php echo $unique_id; ?>" 
                                               aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" 
                                               aria-controls="collapse-<?php echo $unique_id; ?>">
                                                <?php echo esc_html($display_question); ?>
                                            </a>
                                        </h2>
                                    </div>
                                    <div id="collapse-<?php echo $unique_id; ?>" 
                                         class="collapse <?php echo $is_first ? 'show' : ''; ?>" 
                                         aria-labelledby="heading-<?php echo $unique_id; ?>" 
                                         data-parent="#accordion-<?php echo $cat_counter; ?>">
                                        <div class="card-body">
                                            <?php echo wp_kses_post($display_answer); ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $post_counter++;
                            endwhile;
                            wp_reset_postdata(); 
                            ?>
                        </div>
                        <?php
                        $cat_counter++;
                    endif; // end have_posts check
                endforeach;
            else :
                echo '<p class="text-center">No FAQ Categories found. Please check your Taxonomy slug.</p>';
            endif;
            ?>
        </div>
    </div>

    <div class="cta cta-display bg-image pt-4 pb-4" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/backgrounds/cta/bg-7.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-9 col-xl-7">
                    <div class="row no-gutters flex-column flex-sm-row align-items-sm-center">
                        <div class="col">
                            <h3 class="cta-title text-white">If You Have More Questions</h3>
                            <p class="cta-desc text-white">Quisque volutpat mattis eros</p>
                        </div>
                        <div class="col-auto">
                            <a href="contact.html" class="btn btn-outline-white"><span>CONTACT US</span><i class="icon-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>