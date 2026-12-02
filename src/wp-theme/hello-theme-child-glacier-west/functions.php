<?php
/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0' );

/**
 * Glacier West services, projects & testimonials (post types, taxonomy and fields load from acf-json/; needs ACF).
 */
$gw_cpt_file = get_stylesheet_directory() . '/inc/glacier-west-cpt.php';
if ( class_exists( 'ACF' ) && file_exists( $gw_cpt_file ) ) {
	require_once $gw_cpt_file;
}

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles() {

	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		HELLO_ELEMENTOR_CHILD_VERSION
	);

	// Site-wide template & component CSS (copied from Elementor Pro custom_css). Version = file time, so edits bust the cache.
	$gw_templates_css = get_stylesheet_directory() . '/assets/css/glacier-west-templates.css';
	if ( file_exists( $gw_templates_css ) ) {
		wp_enqueue_style(
			'hello-elementor-child-glacier-west-templates',
			get_stylesheet_directory_uri() . '/assets/css/glacier-west-templates.css',
			[
				'hello-elementor-child-style',
			],
			(string) filemtime( $gw_templates_css )
		);
	}

	// Button hover sweep (.gw-btn-sweep), site-wide. Version = file time, so edits bust the cache.
	$gw_buttons_css = get_stylesheet_directory() . '/assets/css/glacier-west-buttons.css';
	if ( file_exists( $gw_buttons_css ) ) {
		wp_enqueue_style(
			'hello-elementor-child-glacier-west-buttons',
			get_stylesheet_directory_uri() . '/assets/css/glacier-west-buttons.css',
			[
				'hello-elementor-child-style',
			],
			(string) filemtime( $gw_buttons_css )
		);
	}

	wp_enqueue_script(
		'hello-elementor-child-header-scroll',
		get_stylesheet_directory_uri() . '/assets/js/header-scroll.js',
		[],
		HELLO_ELEMENTOR_CHILD_VERSION,
		true
	);

}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20 );


// add smooth scrolling lenis
function add_lenis_script_to_footer()
{
    // Enqueue Lenis
    wp_enqueue_script(
        'lenis',
        'https://unpkg.com/lenis@1.1.2/dist/lenis.min.js',
        array('jquery'),
        null,
        true // load in footer
    );
?>

    <script>
        jQuery(function($) {
            window.lenis = new Lenis({
                smooth: true,
                prevent: function(node) {
                    return $(node).closest(
                        '.elementor-popup-modal, .dialog-message, .submenu-container, .bottom_menu'
                    ).length;
                }
            });

            // RAF loop
            function raf(time) {
                window.lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

        });
    </script>

    <style>
        html.lenis,
        html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        .elementor-popup-modal,
        .dialog-message {
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch;
        }
    </style>

<?php
}
add_action('wp_footer', 'add_lenis_script_to_footer');

add_filter('script_loader_tag', function ($tag, $handle, $src) {

    if ($handle === 'lenis') {
        return '<script src="' . esc_url($src) . '" defer></script>';
    }

    return $tag;
}, 10, 3);


// Disable comments and trackbacks completely
add_action('admin_init', function () {
    // Disable comments support for all post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments and pings globally
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments from admin menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments from admin bar
add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('comments');
});

// Remove comments dashboard widget
add_action('wp_dashboard_setup', function () {
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
});

// Disable comments REST API support
add_filter('rest_endpoints', function ($endpoints) {
    unset($endpoints['/wp/v2/comments']);
    return $endpoints;
});