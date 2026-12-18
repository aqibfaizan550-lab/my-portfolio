<?php 
/*
* functions.php
*/


    /*************************************************************
        1.0 DEFINE CONSTANTS.
    *************************************************************/ 
    define( 'THEMEROOT', get_stylesheet_directory_uri() );
    define( 'STYLES', THEMEROOT . '/assets/css');
    define( 'SCRIPTS', THEMEROOT . '/assets/js');
    define( 'IMAGES', THEMEROOT . '/assets/images');

    /*************************************************************
        2.0 LOAD THE CUSTOM STYLES & SCRIPTS.
    *************************************************************/ 
    if ( !function_exists( 'notifylaptops_scripts' ) ) {
        function notifylaptops_scripts() {
            // load the stylesheets.
            wp_enqueue_style( 'fontawesome', STYLES . '/font-awesome.min.css', null, null, null );
            wp_enqueue_style( 'bootstrap', STYLES . '/bootstrap.css', null, null, null );
            wp_enqueue_style( 'flexslider', STYLES . '/flexslider.css', null, null, null );
            wp_enqueue_style( 'main', STYLES . '/main.css', null, null, null );
            wp_enqueue_style( 'custom', STYLES . '/custom.css', null, null, null );
            
            // load the scripts.
            wp_enqueue_script( 'bootstrap', SCRIPTS .'/bootstrap.js', [ 'jquery' ], null, true );
            wp_enqueue_script( 'plugins', SCRIPTS .'/plugins.js', [ 'jquery' ], null, true );
            wp_enqueue_script( 'flexslider', SCRIPTS .'/jquery.flexslider.js', [ 'jquery' ], null, true );

            // The Comment Reply Script
            if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
                wp_enqueue_script( 'comment-reply' );
            }
        }
        add_action( 'wp_enqueue_scripts', 'notifylaptops_scripts' );
    }

    /**************************************************************************
        3.0 SET UP THEME DEFAULT AND REGISTER VARIOUS SUPPORTED FEATURES.
    **************************************************************************/
    if ( !function_exists( 'notifylaptops_setup' ) ) {
        function notifylaptops_setup() {
            // make the theme available for translation.
            $lang_dir = THEMEROOT . '/assets/language';
            load_theme_textdomain( 'notifylaptops', $lang_dir );

            // add support for automatic feed links.
            add_theme_support( 'automatic_feed_links' );

            // add support for post thumbnails.
            add_theme_support( 'post-thumbnails' );

            // add support for post formats.
            add_theme_support( 'post-formats', [
                'image', 'gallery', 'audio', 'video', 'quote'
            ] );

            // register nav menu.
            register_nav_menus( [
                'top-menu' => __( 'Top Navigation', 'notifylaptops'),
                'footer-menu' => __( 'Footer Navigation', 'notifylaptops')
            ] );
        }

        add_action('after_setup_theme', 'notifylaptops_setup');
    }
        
    /**************************************************************************
        4.0 DISPLAY SPECIFIC POST META INFORMATION.
    **************************************************************************/
    if ( !function_exists('notifylaptops_post_meta') ) {
        function notifylaptops_post_meta() {
            echo '<div class="large-post-meta">';
            if ( get_post_type() === 'post') {
                // if the post is sticky, pin it.
                if ( is_sticky ()) {
                    echo '<span><i class="fa fa-sticky-note-o"></i> ' . __( 'Sticky', 'notifylaptops' ) . '</span>';
                    echo '<small class="hidden-xs">&#124;</small>';
                }

                // get the post date.
                echo '<span><i class="fa fa-clock-o"></i> ' . get_the_date() . '</span>';
                echo '<small class="hidden-xs">&#124;</small>';
                
                // get the post author.
                printf(
                    '<span><i class="fa fa-user"> <a href="%1$s">%2$s</a></i></span>',
                    esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
                    get_the_author()
                );
                echo '<small class="hidden-xs">&#124;</small>';

                // get the post tags.
                $tag_list = get_the_tag_list( '', ', ' );
                if ($tag_list) {
                    echo '<span><i class="fa fa-tags"></i> ' . $tag_list . '</span>';
                    echo '<small class="hidden-xs">&#124;</small>';
                }
                
                // comments link.
                if ( comments_open()) {
                    echo '<span class="hidden-xs"><i class="fa fa-comments-o"></i> ';
                    comments_popup_link( 
                        __( 'No comment', 'notifylaptops'), 
                        __( 'One comment', 'notifylaptops'), 
                        __( 'View all % comments', 'notifylaptops')
                    );
                    echo '</span>';
                    echo '<small class="hidden-xs">&#124;</small>';
                }
                
                // edit link.
                if ( is_user_logged_in() ) {
                    echo '<span><i class="fa fa-pencil"></i> ';
                    edit_post_link( __( 'Edit Laptop', 'notifylaptops' ), '<span>', '</span>' );
                    echo '</span>';
                }
            }
            echo '</div>';
        }
    }

    /**************************************************************************
        5.0 REGISTER WIDGET AREAS.
    **************************************************************************/
    if ( !function_exists( 'notifylaptops_widget_init' )) {
        function notifylaptops_widget_init() {
            register_sidebar( array(
                'name'          => __( 'Footer Column One', 'notifylaptops' ),
                'id'            => 'footer-1',
                'description'   => __( 'Appears in footer column one', 'notifylaptops' ),
                'before_widget' => '<ul class="check">',
                'after_widget'  => '</ul>',
                'before_title'  => '<div class="widget-title"><h4>',
                'after_title'   => '</h4><hr></div>',
            ) );

            register_sidebar( array(
                'name'          => __( 'Footer Column Two', 'notifylaptops' ),
                'id'            => 'footer-2',
                'description'   => __( 'Appears in footer column two', 'notifylaptops' ),
                'before_widget' => '<ul class="check">',
                'after_widget'  => '</ul>',
                'before_title'  => '<div class="widget-title"><h4>',
                'after_title'   => '</h4><hr></div>',
            ) );
        }
        add_action( 'widgets_init', 'notifylaptops_widget_init' );
    }

    /**************************************************************************
        6.0 DISPLAY NAVIGATION TO THE NEXT/PREVIOUS SET OF POST.
    **************************************************************************/
    if ( !function_exists( 'notifylaptops_paging_nav' )) {
        function notifylaptops_paging_nav() {
            echo '<ul>';
            if ( get_previous_posts_link()) {
                echo '<li class="next">' . previous_posts_link( __( 'Newer Post &rarr;', 'notifylaptops' ) ) . '</li>';
            }
            if ( get_next_posts_link()) {
                echo '<li class="previous">' . next_posts_link( __( '&larr; Older Post', 'notifylaptops' ) ) . '</li>';
            }
            echo '</ul>';
        }
    }

    /**************************************************************************
        7.0 NUMBERED PAGINATION.
    **************************************************************************/
    if ( !function_exists( 'notifylaptops_numbered_pagination' )) {
        function notifylaptops_numbered_pagination() {
            echo '<div class="pagination-wrapper">';
            $args = [
                'prev_next' => false,
                'type' => 'array'
            ];
            $paginates = paginate_links( $args );
            if ( is_array( $paginates )) {
                echo '<nav><ul class="pagination">';
                foreach ($paginates as $paginate) {
                    if (strpos($paginate, 'current'))
                        echo '<li><a href="#">' . $paginate . '</a></li>';
                    else
                        echo '<li>' . $paginate . '</li>';
                }
                echo '</ul></nav>';
            }
            echo '</div>';
        }
    }

/*=============================================
	= WORDPRESS ADMIN PANEL CUSTOMIZATION =
=============================================*/
	function edit_wp_menu() {
		// https://developer.wordpress.org/reference/functions/remove_menu_page/
        // remove menu
		remove_menu_page( 'edit-comments.php' );

        // https://developer.wordpress.org/reference/functions/add_menu_page/
		// add menu
        add_menu_page( 
            __( 'Feedback', 'notifylaptops' ), 
            'Feedback', 
            'manage_options', 
            'edit-comments.php', 
            '', 
            '', 
            6 
        );

        // change the menu order
        function change_menu_order()
		{
            // https://developer.wordpress.org/reference/functions/remove_menu_page/
            return [
				'index.php',
				'themes.php',
				'edit.php',
				'edit.php?post_type=page',
				'upload.php'
			];
        }
        add_filter( 'menu_order', 'change_menu_order' );
        add_filter( 'custom_menu_order', '__return_true' );

        // rename posts to laptop | your any brand name
        global $menu;
		global $submenu;
        // print_r($submenu);
        $menu[5][0] = 'Laptops';
        $submenu['edit.php'][5][0] = 'All Laptops';
		$submenu['edit.php'][10][0] = 'Add New Laptop';
		$submenu['edit.php'][15][0] = 'Brands';
		$submenu['edit.php'][16][0] = 'Keywords';
	}
    // rename posts to laptop into post section | your any brand name into post section.
    function change_post_labels() {
        global $wp_post_types;
        // print_r($wp_post_types);
        $labels = $wp_post_types['post']->labels;
        $labels->name = 'Laptops';
        $labels->singular_name = 'Laptop';
        $labels->add_new = 'Add New';
        $labels->add_new_item = 'Add New Laptop';
        $labels->edit_item = 'Edit Laptop';
        $labels->new_item = 'New Laptop';
        $labels->view_item = 'View Laptop';
        $labels->view_items = 'View Laptops';
        $labels->search_items = 'Search Laptops';
        $labels->not_found = 'No Laptops found.';
        $labels->not_found_in_trash = 'No Laptops found in Trash.';
        $labels->all_items = 'All Laptops';
        $labels->archives = 'Laptop Archives';
        $labels->attributes = 'Laptop Attributes';
        $labels->insert_into_item = 'Insert into Laptop';
        $labels->uploaded_to_this_item = 'Uploaded to this Laptop';
        $labels->filter_items_list = 'Filter Laptops list';
        $labels->items_list_navigation = 'Laptops list navigation';
        $labels->items_list = 'Laptops list';
        $labels->item_published = 'Laptop published.';
        $labels->item_published_privately = 'Laptop published privately.';
        $labels->item_reverted_to_draft = 'Laptop reverted to draft.';
        $labels->item_scheduled = 'Laptop scheduled.';
        $labels->item_updated = 'Laptop updated.';
        $labels->item_link = 'Laptop Link';
        $labels->item_link_description = 'A link to a Laptop.';
        $labels->menu_name = 'Laptops';
        $labels->name_admin_bar = 'Laptop';
    }
    add_action( 'init', 'change_post_labels' );
	add_action( 'admin_menu', 'edit_wp_menu' );

    /*----------  2.0 THE DASHBOARD.  ----------*/
    function customize_dashboard() {
        // remove meta box and welcome panel
        // https://wordpress.stackexchange.com/questions/373482/removing-the-standard-dashboard-widgets-in-wp-so-i-can-replace-with-custom
        remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );

        // add meta box
        wp_add_dashboard_widget( 
             'date_dashboard_widget', 
             'Today', 
             'date_dashboard_widget_function'
        );

        function date_dashboard_widget_function() {
			echo 'Hi, Today is ' . date( 'l\, F jS Y');
		}
    }

    add_action( 'wp_dashboard_setup', 'customize_dashboard' );
    
     /*----------  3.0 THE COLUMNS.  ----------*/
     function customize_post_listing_cols( $columns )
	{
		unset($columns['tags']);
		unset($columns['comments']);
		return $columns;
	}
    function customize_page_listing_cols( $columns )
	{
		unset($columns['tags']);
		unset($columns['comments']);
		return $columns;
	}
    add_action( 'manage_posts_columns', 'customize_post_listing_cols' );
	add_action( 'manage_pages_columns', 'customize_page_listing_cols' );

    /*----------  4.0 THE SMALLER CHANGES.  ----------*/
    function change_admin_footer()
	{
		echo 'Copyrights &copy; All rights reserved 2026 by Students of AFA';
	}
	add_action( 'admin_footer_text', 'change_admin_footer' );

    function remove_footer_version()
	{
		remove_filter( 'update_footer', 'core_update_footer' );
	}

	add_action( 'admin_menu', 'remove_footer_version' );

    /*----------  5.0 CHANGE YOUR COLOR SCHEME.  ----------*/
    function add_color_schemes()
	{
		$dir = THEMEROOT;
        wp_admin_css_color( 
            'notifylaptops', 
            __( 'Notify Laptops'), 
            $dir . '/assets/css/color.min.css', 
            array(
                '#f8fafc', 
                '#0f172a', 
                '#4f46e5', 
                '#10b981'  
            )
        );
    }
    add_action( 'admin_init', 'add_color_schemes' );

     /*----------  6.0 CHANGE WP LOGIN LOGO.  ----------*/
     function my_login_logo() { ?>
<style type="text/css">
#login h1 a {
    background-image: url(<?php echo IMAGES ?>/logo.png);
    height: 65px;
    width: 320px;
    background-size: 320px 65px;
    background-repeat: no-repeat;
    padding-bottom: 30px;

}
</style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_logo' );

function my_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'my_login_logo_url' );

function my_login_stylesheet() {
    wp_enqueue_style( 'custom-login', STYLES . '/style-login.css' );
    wp_enqueue_script( 'custom-login', SCRIPTS . '/style-login.js' );
}
add_action( 'login_enqueue_scripts', 'my_login_stylesheet' );

 function disable_reset_password()
	{
		return false;
	}
	add_filter( 'allow_password_reset', 'disable_reset_password' );

	function remove_shake()
	{
		remove_action( 'login_head', 'wp_shake_js', 12 );
	}
	add_action( 'login_head', 'remove_shake' ); 


    function remove_admin_bar_links()
	{
		global $wp_admin_bar;
		$wp_admin_bar->remove_menu('wp-logo');
	}
	add_action( 'wp_before_admin_bar_render', 'remove_admin_bar_links' );

    function add_admin_bar_links()
	{
		global $wp_admin_bar;
		$wp_admin_bar->add_menu([
			'id' => 'afa',
			'title' => 'Al-Fateem Academy',
			'href' => 'https://www.alfateemacademy.com/',
			'meta' => ['target' => '_blank']
		]);
	}
    add_action( 'admin_bar_menu', 'add_admin_bar_links' );

    function admin_bar_css() { ?>
<style>
#wpadminbar {
    background-color: #020617;
}
</style>
<?php }

	add_action( 'admin_head', 'admin_bar_css' );
?>
