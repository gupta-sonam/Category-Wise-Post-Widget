<?php
/**
 * Plugin Name: Category Wise Post Widget with block
 * Description: This Plugin adds a custom widget to display latest posts from a selected category.
 * Version: 1.0.0
 * Author: Sonam Gupta
 * Text Domain: category-wise-post-widget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if (!defined('CWPW_PLUGIN_URL')) {
	if(is_ssl()){
		define('CWPW_PLUGIN_URL', str_replace('http://', 'https://', plugin_dir_url(__FILE__)));
	}else{
		define('CWPW_PLUGIN_URL', plugin_dir_url(__FILE__));
	}
}
if (!defined('CWPW_PLUGIN_DIR')) {
	define('CWPW_PLUGIN_DIR', plugin_dir_path(__FILE__));
}

if(!defined('CWPW_PLUGIN_VERSION')){
    define( 'CWPW_PLUGIN_VERSION', '1.0.0' );
}

global $category_wise_post_widget; 

require_once CWPW_PLUGIN_DIR . 'includes/class/class-cwpw-widget.php';
require_once CWPW_PLUGIN_DIR . 'includes/cwpw-functions-widget-output.php';
require_once CWPW_PLUGIN_DIR . 'src/render.php';

class Category_Wise_Post_Widget_Plugin {

    public function __construct() {
        add_action( 'widgets_init', array( $this, 'cwpw_register_category_widget' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'cwpw_enqueue_styles' ) );
        add_action( 'init', array( $this, 'cwpw_register_block_type' ) );
        add_action( 'enqueue_block_assets', array( $this, 'enqueue_block_assets' ) );
        add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_assets' ) );
        add_shortcode( 'latest_posts_from_category', array( $this, 'cwpw_shortcode_handler' ) );
    }

    public function cwpw_register_category_widget() {
        register_sidebar(array(
            'name'          => 'CWPW Footer Widget',
            'id'            => 'cwpw_sidebar',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));

        register_widget( 'CWPW_Category_Wise_Post_Widget' );
    }

    public function cwpw_enqueue_styles() {
        wp_enqueue_style( 'cwpw-style', CWPW_PLUGIN_URL . 'assets/css/style.css' );
    }

    public function cwpw_register_block_type() {
        if (!function_exists('register_block_type')) return;

        // Verify the build folder exists
        if (!file_exists(__DIR__ . '/build/block.json')) {
            error_log('Block build files not found!');
            return;
        }

        $result = register_block_type(__DIR__ . '/build', array(
            'render_callback' => 'cwpw_render_block',
            'attributes' => array( 
                'title' => array('type' => 'string'),
                'number' => array('type' => 'number', 'default' => 5),
                'category' => array('type' => 'number', 'default' => 0),
                'show_excerpt' => array('type' => 'boolean', 'default' => false),
                'show_image' => array('type' => 'boolean', 'default' => false),
                'layout' => array('type' => 'string', 'default' => 'list')
            )
        ));
        
        if (is_wp_error($result)) {
            error_log('Block registration failed: ' . $result->get_error_message());
        }

    }

    public function enqueue_block_assets() {
        wp_enqueue_style( 'cwpw-block-style', CWPW_PLUGIN_URL . 'src/style.css', array(), CWPW_PLUGIN_VERSION);
    }

    public function enqueue_block_editor_assets() {
        $asset_file = include(__DIR__ . '/build/index.asset.php');
    
        wp_enqueue_script( 'cwpw-block-editor', CWPW_PLUGIN_URL . 'build/index.js', $asset_file['dependencies'], $asset_file['version'] );
        wp_enqueue_style( 'cwpw-block-editor', CWPW_PLUGIN_URL . 'css/editor.css', array(), $asset_file['version'] );
    }

     public function cwpw_shortcode_handler($atts = array()) {
        $atts = shortcode_atts(array(
            'title'        => '',
            'category'     => 0,
            'number'       => 5,
            'show_excerpt' => false,
            'show_image'   => false,
            'layout'       => 'list'
        ), $atts, 'category_posts');

        $atts['show_excerpt'] = filter_var($atts['show_excerpt'], FILTER_VALIDATE_BOOLEAN);
        $atts['show_image'] = filter_var($atts['show_image'], FILTER_VALIDATE_BOOLEAN);

        $widget = new CWPW_Category_Wise_Post_Widget();
        return $widget->shortcode_render($atts);
    }
}

$category_wise_post_widget = new Category_Wise_Post_Widget_Plugin();