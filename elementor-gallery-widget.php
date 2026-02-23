<?php
/**
 * Plugin Name: Elementor Custom Gallery Widgets
 * Description: Custom Gallery and Tabbed Portfolio widgets for Elementor.
 * Version: 1.0.0
 * Author: BestBrandify
 * Text Domain: elementor-gallery-widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

final class Elementor_Custom_Gallery_Widgets {

	const VERSION = '1.0.0';
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';
	const MINIMUM_PHP_VERSION = '7.0';

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct() {
		add_action( 'init', [ $this, 'i18n' ] );
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	public function i18n() {
		load_plugin_textdomain( 'elementor-gallery-widget' );
	}

	public function init() {
		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		// Add Widget Category
		add_action( 'elementor/elements/categories_registered', [ $this, 'add_widget_categories' ] );

		// Register Widgets
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function admin_notice_missing_main_plugin() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'elementor-gallery-widget' ),
			'<strong>' . esc_html__( 'Elementor Custom Gallery Widgets', 'elementor-gallery-widget' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'elementor-gallery-widget' ) . '</strong>'
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-gallery-widget' ),
			'<strong>' . esc_html__( 'Elementor Custom Gallery Widgets', 'elementor-gallery-widget' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'elementor-gallery-widget' ) . '</strong>',
			self::MINIMUM_ELEMENTOR_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-gallery-widget' ),
			'<strong>' . esc_html__( 'Elementor Custom Gallery Widgets', 'elementor-gallery-widget' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'elementor-gallery-widget' ) . '</strong>',
			self::MINIMUM_PHP_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function add_widget_categories( $elements_manager ) {
		$elements_manager->add_category(
			'bestbrandify',
			[
				'title' => esc_html__( 'Mohit Widgets', 'elementor-gallery-widget' ),
				'icon' => 'fa fa-plug',
			]
		);
	}

	public function register_widgets( $widgets_manager ) {
		require_once( __DIR__ . '/widgets/fanned-gallery-widget.php' );
		require_once( __DIR__ . '/widgets/tabbed-gallery-widget.php' );
		require_once( __DIR__ . '/widgets/project-card-widget.php' );
		require_once( __DIR__ . '/widgets/section-tabs-widget.php' );
		require_once( __DIR__ . '/widgets/smooth-carousel-widget.php' );
		require_once( __DIR__ . '/widgets/portfolio-list-widget.php' );
		require_once( __DIR__ . '/widgets/testimonials-carousel-widget.php' );
		require_once( __DIR__ . '/widgets/rotating-text-widget.php' );

		$widgets_manager->register( new \Elementor_Fanned_Gallery_Widget() );
		$widgets_manager->register( new \Elementor_Tabbed_Gallery_Widget() );
		$widgets_manager->register( new \Elementor_Project_Card_Widget() );
		$widgets_manager->register( new \Elementor_Section_Tabs_Widget() );
		$widgets_manager->register( new \Elementor_Smooth_Carousel_Widget() );
		$widgets_manager->register( new \Elementor_Portfolio_List_Widget() );
		$widgets_manager->register( new \Elementor_Testimonials_Carousel_Widget() );
		$widgets_manager->register( new \Elementor_Rotating_Text_Widget() );
		
		require_once( __DIR__ . '/widgets/lightbox-carousel-widget.php' );
		$widgets_manager->register( new \Elementor_Lightbox_Carousel_Widget() );
	}
}

Elementor_Custom_Gallery_Widgets::instance();
