<?php
/**
 * wootheme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package wootheme
 */

if ( ! defined( '_S_VERSION' ) ) {
    define( '_S_VERSION', '1.0.0' );
}

function wootheme_setup() {
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus(
        array(
            'menu-1' => esc_html__( 'Primary', 'wootheme' ),
            'Footer Menu' => esc_html__( 'Footer Menu', 'wootheme' ),
        )
    );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    add_theme_support(
        'custom-background',
        apply_filters(
            'wootheme_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}
add_action( 'after_setup_theme', 'wootheme_setup' );

function wootheme_scripts() {
    // Stylesheets
 	// Stylesheets Enqueue
	wp_enqueue_style( 'wootheme-style', get_stylesheet_uri(), array(), _S_VERSION );

	// Is line ko check karein aur exact is se replace karein	:
	wp_enqueue_style( 'line-awesome', get_template_directory_uri() . '/assets/css/line-awesome.min.css', array(), _S_VERSION );

	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), _S_VERSION );
    wp_enqueue_style( 'owl-carousel', get_template_directory_uri() . '/assets/css/plugins/owl-carousel/owl.carousel.css', array(), _S_VERSION );
    wp_enqueue_style( 'magnific-popup', get_template_directory_uri() . '/assets/css/plugins/magnific-popup/magnific-popup.css', array(), _S_VERSION );
    wp_enqueue_style( 'jquery-countdown', get_template_directory_uri() . '/assets/css/plugins/jquery.countdown.css', array(), _S_VERSION );
    wp_enqueue_style( 'main-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION );
    wp_enqueue_style( 'skin-demo-4', get_template_directory_uri() . '/assets/css/skins/skin-demo-4.css', array(), _S_VERSION );
    wp_enqueue_style( 'demo-4-style', get_template_directory_uri() . '/assets/css/demos/demo-4.css', array(), _S_VERSION );

    // Core jQuery 
    wp_enqueue_script( 'jquery' ); 
    
    // Core Plugins Enqueue
    wp_enqueue_script( 'bootstrap-bundle', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery-hoverintent', get_template_directory_uri() . '/assets/js/jquery.hoverIntent.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery-waypoints', get_template_directory_uri() . '/assets/js/jquery.waypoints.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'superfish', get_template_directory_uri() . '/assets/js/superfish.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'owl-carousel-js', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'bootstrap-input-spinner', get_template_directory_uri() . '/assets/js/bootstrap-input-spinner.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery-plugin-min', get_template_directory_uri() . '/assets/js/jquery.plugin.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery-magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery-countdown-js', get_template_directory_uri() . '/assets/js/jquery.countdown.min.js', array('jquery'), _S_VERSION, true );
    
    // Primary Scripts Template Execution
    wp_enqueue_script( 'main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery', 'owl-carousel-js'), _S_VERSION, true );
    wp_enqueue_script( 'demo-4-js', get_template_directory_uri() . '/assets/js/demos/demo-4.js', array('jquery', 'main-js'), _S_VERSION, true );

    // Force script execution window override logic to remove infinite loading safely
    $custom_slider_init = "
        jQuery(document).ready(function($) {
            if ($.fn.owlCarousel) {
                $('.intro-slider').each(function () {
                    var \$this = $(this);
                    if(!\$this.hasClass('owl-loaded')) {
                        \$this.owlCarousel({
                            items: 1,
                            loop: true,
                            nav: false,
                            dots: true,
                            responsive: {
                                1200: {
                                    nav: true,
                                    dots: false
                                }
                            }
                        });
                    }
                });
                $('.slider-loader').fadeOut('slow', function() { $(this).remove(); });
            }
        });
    ";
    wp_add_inline_script('main-js', $custom_slider_init);

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'wootheme_scripts' );



require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';

if ( defined( 'JETPACK__VERSION' ) ) {
    require get_template_directory() . '/inc/jetpack.php';
}


add_shortcode('child_category_tabs_all', 'dynamic_child_categories_tabs_with_all_shortcode');

function dynamic_child_categories_tabs_with_all_shortcode($atts) {

    $atts = shortcode_atts(array(
        'parent' => '',
        'limit'  => 6,
        'columns' => 3,
    ), $atts);

    $parent_category = is_numeric($atts['parent'])
        ? get_term_by('id', $atts['parent'], 'product_cat')
        : get_term_by('slug', $atts['parent'], 'product_cat');

    if (!$parent_category) {
        return '<p>Parent category not found.</p>';
    }

    $child_categories = get_terms(array(
        'taxonomy'   => 'product_cat',
        'parent'     => $parent_category->term_id,
        'hide_empty' => true,
    ));

    if (empty($child_categories)) {
        return '<p>No child categories found.</p>';
    }

    ob_start();
    ?>

    <ul class="nav nav-pills nav-border-anim justify-content-center mb-3" role="tablist">

        <li class="nav-item">
            <a class="nav-link active"
               id="tab-all-link"
               data-toggle="tab"
               href="#tab-all"
               role="tab">
                All
            </a>
        </li>

        <?php foreach ($child_categories as $child_category) : ?>

            <li class="nav-item">
                <a class="nav-link"
                   id="tab-<?php echo esc_attr($child_category->slug); ?>-link"
                   data-toggle="tab"
                   href="#tab-<?php echo esc_attr($child_category->slug); ?>"
                   role="tab">
                    <?php echo esc_html($child_category->name); ?>
                </a>
            </li>

        <?php endforeach; ?>

    </ul>

    <div class="tab-content">

        <div class="tab-pane fade show active"
             id="tab-all"
             role="tabpanel">

            <?php
            echo do_shortcode(
                '[products limit="' . intval($atts['limit']) . '" columns="4"]'
            );
            ?>
        </div>

        <?php foreach ($child_categories as $child_category) : ?>

            <div class="tab-pane fade"
                 id="tab-<?php echo esc_attr($child_category->slug); ?>"
                 role="tabpanel">

                <?php
                echo do_shortcode(
                    '[products category="' . esc_attr($child_category->slug) . '" limit="' . intval($atts['limit']) . '" columns="4"]'
                );
                ?>

            </div>

        <?php endforeach; ?>

    </div>

    <?php
    return ob_get_clean();
}

