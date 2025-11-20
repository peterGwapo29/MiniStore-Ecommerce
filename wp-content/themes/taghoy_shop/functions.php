<?php
/**
 * taghoy_shop functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package taghoy_shop
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function taghoy_shop_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on taghoy_shop, use a find and replace
		* to change 'taghoy_shop' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'taghoy_shop', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'taghoy_shop' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'taghoy_shop_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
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
add_action( 'after_setup_theme', 'taghoy_shop_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function taghoy_shop_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'taghoy_shop_content_width', 640 );
}
add_action( 'after_setup_theme', 'taghoy_shop_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function taghoy_shop_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'taghoy_shop' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'taghoy_shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'taghoy_shop_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function taghoy_shop_scripts() {
	wp_enqueue_style( 'taghoy_shop-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'taghoy_shop-style', 'rtl', 'replace' );

	wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/style.css');
    wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css');
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&family=Lato:wght@300;400;700&display=swap', false);

    wp_enqueue_script('modernizr', get_template_directory_uri() . '/assets/js/modernizr.js', array(), false, false);

	wp_enqueue_script( 'taghoy_shop-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	wp_enqueue_script('jquery-custom', get_template_directory_uri() . '/assets/js/jquery-1.11.0.min.js', array(), null, true);
    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery-custom'), null, true);
    wp_enqueue_script('plugins', get_template_directory_uri() . '/assets/js/plugins.js', array('jquery-custom'), null, true);
    wp_enqueue_script('main-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery-custom'), null, true);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'taghoy_shop_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

function home_shortcode($atts) {
    // Allow shortcode attributes like:
    // [home posts="6" order="DESC" orderby="title"]
    $atts = shortcode_atts(
        array(
            'posts'    => -1,
            'order'    => 'ASC',
            'orderby'  => 'date',
        ),
        $atts,
        'home'
    );

    ob_start(); // Start output buffering

    // Build the query arguments
    $args = array(
        'post_type'      => 'home',      
        'posts_per_page' => $atts['posts'],     
        'order'          => $atts['order'],     
        'orderby'        => $atts['orderby'],   
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        echo '<div class="row">'; // wrapper for columns

        while ($query->have_posts()) : $query->the_post(); ?>
        
            <div class="row d-flex align-items-center mb-5">
                <div class="col-md-6">
                    <div class="banner-content">
                        <h1 class="display-2 text-uppercase text-dark pb-5"><?php the_title(); ?></h1>
                        <a href="shop.html" class="btn btn-medium btn-dark text-uppercase btn-rounded-none"><?php the_content(); ?></a>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="image-holder">
                        <?php 
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('full', array('class' => 'img-fluid', 'alt' => get_the_title()));
                        } else {
                            // fallback image
                            echo '<img src="' . get_template_directory_uri() . '/assets/images/banner-image.png" class="img-fluid" alt="banner">';
                        }
                        ?>
                    </div>
                </div>
            </div>

        <?php endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p>No posts found.</p>';
    endif;

    return ob_get_clean(); // Return buffered content
}
add_shortcode('home', 'home_shortcode');


function services_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'posts'    => -1,
            'order'    => 'ASC',
            'orderby'  => 'date',
        ),
        $atts,
        'services'
    );

    ob_start(); // Start output buffering

    // Build the query arguments
    $args = array(
        'post_type'      => 'services',      
        'posts_per_page' => $atts['posts'],     
        'order'          => $atts['order'],     
        'orderby'        => $atts['orderby'],   
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        echo '<div class="row">'; // wrapper for columns

        while ($query->have_posts()) : $query->the_post(); ?>
        
            <div class="col-lg-3 col-md-6 pb-3">
				<div class="icon-box d-flex">
				    <div class="icon-box-icon pe-3 pb-3">
				        <?php 
				        if (has_post_thumbnail()) {
				            the_post_thumbnail('medium', array('class' => 'img-fluid', 'alt' => get_the_title()));
				        } else {
				            echo '<img src="' . get_template_directory_uri() . '/assets/images/default.png" class="img-fluid" alt="default">';
				        }
				        ?>
				    </div>
				    <div class="icon-box-content">
				        <h3 class="card-title text-uppercase text-dark"><?php the_title(); ?></h3>
				        <p><?php the_content(); ?></p>
				    </div>
				</div>
			</div>

        <?php endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p>No posts found.</p>';
    endif;

    return ob_get_clean(); // Return buffered content
}
add_shortcode('services', 'services_shortcode');
