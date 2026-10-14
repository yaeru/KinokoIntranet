<?php

defined('ABSPATH') || exit;

/**
 * Completely disable and remove comments from WordPress site-wide.
 */

add_action('admin_init', function () {
    // Redirect any user trying to access the comments page directly
    global $pagenow;
    if ($pagenow === 'edit-comments.php') {
        wp_safe_redirect(admin_url());
        exit;
    }

    // Remove comment support from all active post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments from showing up
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove the comments menu link from the admin sidebar
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comment links from the top admin bar
add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('comments');
});
