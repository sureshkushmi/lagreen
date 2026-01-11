<?php
/**
 * cpn functions and definitions.
 *
 * @package WordPress
 * @subpackage smart
 * @since cpn
 */


/*=====================cpn =================== */
function custom_login_logo() { ?>
    <style type="text/css">
        #login h1 a {
            background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/img/logo.png') !important;
            background-size: contain !important;
            width: 250px !important; /* Adjust width as needed */
            height: 80px !important;
            display: block;
        }
    </style>
<?php }
add_action('login_head', 'custom_login_logo');
function custom_breadcrumb() {
    echo '<div class="breadcrumb-wrap">
            <div class="container-fluid">
                <ul class="breadcrumb">';

    // Home Link
    echo '<li class="breadcrumb-item"><a href="' . home_url() . '">Home</a></li>';

    // Page Breadcrumb
    if (is_page() && !is_front_page()) {
        global $post;
        if ($post->post_parent) {
            $parent_id = $post->post_parent;
            $breadcrumbs = [];
            while ($parent_id) {
                $page = get_post($parent_id);
                $breadcrumbs[] = '<li class="breadcrumb-item"><a href="' . get_permalink($page->ID) . '">' . get_the_title($page->ID) . '</a></li>';
                $parent_id = $page->post_parent;
            }
            $breadcrumbs = array_reverse($breadcrumbs);
            echo implode('', $breadcrumbs);
        }
        echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';
    }

    echo '</ul></div></div>';
}
function register_my_menus() {
    register_nav_menus(
        array(
            'primary' => __('Primary Menu', 'smart')
        )
    );
}
add_action('after_setup_theme', 'register_my_menus');

//require_once get_template_directory() . '/inc/class-daohang-walker.php';

add_theme_support('post-thumbnails');

add_image_size('backend_384_276', 384, 228, true); 
// true = hard crop










