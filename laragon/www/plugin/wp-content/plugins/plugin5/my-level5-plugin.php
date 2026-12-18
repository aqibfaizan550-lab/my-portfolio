<?php
/**
 * Plugin Name: Level 5 - Portfolio Showcase Manager
 * Plugin URI:  https://example.com/
 * Description: Registers a custom post type 'Portfolio' with its own custom category (Taxonomy).
 * Version:     1.0.0
 * Author:      Your Name
 */

// Direct access block check (Ghair-muta'alliq access se bachane ke liye)
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Custom Post Type (Portfolio) aur Taxonomy (Portfolio Category) Register Karein
 */
function my_level5_register_portfolio_cpt() {

    // --- A. Taxonomy Labels (Category Ke Text UI Setup) ---
    $tax_labels = array(
        'name'              => 'Portfolio Categories', // Plural name (Dashboard mein jahan zaroorat ho)
        'singular_name'     => 'Portfolio Category',   // Single item ka naam
        'search_items'      => 'Search Categories',   // Search bar par text
        'all_items'         => 'All Categories',      // Sab categories list karne ka label
        'parent_item'       => 'Parent Category',     // Parent category ka text (agar nested ho)
        'parent_item_colon' => 'Parent Category:',    // Parent category label with colon
        'edit_item'         => 'Edit Category',       // Category edit karte waqt heading
        'update_item'       => 'Update Category',     // Update button ka text
        'add_new_item'      => 'Add New Category',    // Nayi category add karne ki heading
        'new_item_name'     => 'New Category Name',   // Form field ka label
        'menu_name'         => 'Categories',          // Sub-menu mein nazar aane wala naam
    );

    // --- Taxonomy Configuration Arguments ---
    $tax_args = array(
        'hierarchical'      => true,                     // true = Category jaisa (parent/child relationship), false = Tags jaisa
        'labels'            => $tax_labels,              // Upar banaye gaye text labels pass kiye
        'show_ui'           => true,                     // Admin panel mein category screen dikhaye
        'show_admin_column' => true,                     // Portfolio Posts table list mein Category ka column dikhaye
        'query_var'         => true,                     // Code aur URL query mein is taxonomy ko allow kare
        'rewrite'           => array( 'slug' => 'portfolio-category' ), // URL Structure: site.com/portfolio-category/web-design
    );

    // Taxonomy register karein aur isko 'portfolio' CPT ke sath link karein
    register_taxonomy( 'portfolio_category', array( 'portfolio' ), $tax_args );


    // --- B. Custom Post Type Labels (CPT Ke Text UI Setup) ---
    $cpt_labels = array(
        'name'               => 'Portfolios',           // General Plural naam
        'singular_name'      => 'Portfolio',            // Single item ka naam
        'menu_name'          => 'Portfolios',           // Left admin sidebar menu mein naam
        'name_admin_bar'     => 'Portfolio',            // Top admin bar ke "+ New" dropdown mein naam
        'add_new'            => 'Add New',              // Naya post add karne ka button text
        'add_new_item'       => 'Add New Portfolio',    // Add new post page ki main heading
        'new_item'           => 'New Portfolio',        // New item ka label
        'edit_item'          => 'Edit Portfolio',       // Post edit karte waqt heading
        'view_item'          => 'View Portfolio',       // Admin panel par "View" link button
        'all_items'          => 'All Portfolios',       // Sub-menu list mein sab posts ka option
        'search_items'       => 'Search Portfolios',    // Search input bar ka placeholder text
        'not_found'          => 'No portfolios found.', // Jab koi portfolio na miley toh message
    );

    // --- Custom Post Type Configuration Arguments ---
    $cpt_args = array(
        'labels'             => $cpt_labels,             // Upar banaye gaye labels array
        'public'             => true,                    // true = Visitors frontend par dekh sakte hain, search results mein aayega
        'publicly_queryable' => true,                    // Front-end queries (site.com/?portfolio=name) allow karta hai
        'show_ui'            => true,                    // Admin Dashboard mein is CPT ki management screen dikhaye
        'show_in_menu'       => true,                    // Left sidebar main menu mein icon/link dikhaye
        'query_var'          => true,                    // Custom queries (WP_Query) ke liye permit karta hai
        'rewrite'            => array( 'slug' => 'portfolio' ), // Single post ka URL structure: site.com/portfolio/project-name
        'capability_type'    => 'post',                  // Access control rules (normal blog post jitni permissions)
        'has_archive'        => true,                    // true = Entire list ka Archive URL active kare (site.com/portfolio/)
        'hierarchical'       => false,                   // false = Post ki tarah behave kare (Pages ki tarah Parent/Child hierarchy na ho)
        'menu_position'      => 5,                       // Admin menu ki jagah (5 = Posts ke theek niche)
        'menu_icon'          => 'dashicons-portfolio',   // Admin menu ke sath nazar aane wala WordPress Dashicon
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ), // Editor screen par Title, Content, Featured Image, Short text enable karta hai
    );

    // CPT register karein (Key identifier, aur Configuration array)
    register_post_type( 'portfolio', $cpt_args );

}
// Action hamesha 'init' hook par lagani hai taake WordPress load hotey hi CPT register ho jaye
add_action( 'init', 'my_level5_register_portfolio_cpt' );