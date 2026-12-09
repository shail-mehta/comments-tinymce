<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://profiles.wordpress.org/shailu25
 * @since      1.0.0
 *
 * @package    Comments_Tinymce
 * @subpackage Comments_Tinymce/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Comments_Tinymce
 * @subpackage Comments_Tinymce/admin
 *
 */
class Comments_Tinymce_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Comments_Tinymce_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Comments_Tinymce_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/comments-tinymce-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Comments_Tinymce_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Comments_Tinymce_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/comments-tinymce-admin.js', array( 'jquery' ), $this->version, false );

	}

	public function comment_tinymce_admin_menu() {
		add_menu_page(
			__( 'Comment Tinymce Settings', 'comments-tinymce' ),
			'Comment Form Editor with TinyMCE',
			'manage_options',
			'comment-tinymce',
			array($this, 'comment_tinymce_options'),
			'dashicons-admin-comments',
			30
		);
	}

	/**
	 * Plugin settings link
	 * 
	 * @since    1.0.0
	 */
	public function comment_tinymce_settings_link( array $links ) {
	    $url = get_admin_url() . "admin.php?page=comment-tinymce";
		$settings_link = '<a href="' . $url . '">' . __('Settings', 'comments-tinymce') . '</a>';
		  	$links[] = $settings_link;
		return $links;
	}

	public function comment_tinymce_options() {

		// HTML Form inside this file
		include plugin_dir_path( dirname( __FILE__ ) ).'admin/partials/comments-tinymce-admin-display.php';
	
	}
	

	public function comment_tinymce_update_settings(){

		if ( ! current_user_can( 'manage_options' ) )  {
			wp_die( __( 'You do not have sufficient permissions to access this page.', 'comments-tinymce' ) );
		}

		if ( empty( $_POST ) || ! check_admin_referer( 'save_comment_tinymce_options', 'comment_tinymce_nonce' ) ) {
			wp_die( __( 'Invalid request.', 'comments-tinymce' ) );
		}

		$option_keys = array(
			'comment_tinymce_heading_one',
			'comment_tinymce_heading_two',
			'comment_tinymce_heading_three',
			'comment_tinymce_heading_four',
			'comment_tinymce_heading_five',
			'comment_tinymce_heading_six',
			'comment_tinymce_media_btn',
			'comment_tinymce_pre_tag',
			'comment_tinymce_blockquote',
			'comment_tinymce_code_text_tab',
			'comment_tinymce_in_edit_comment',
			'comment_tinymce_fullscreen',
			'comment_tinymce_extended_toolbar',
			'comment_tinymce_strip_paste',
		);

		foreach ( $option_keys as $option_key ) {
			$value = isset( $_POST[ $option_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $option_key ] ) ) : '';
			update_option( $option_key, $value );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=comment-tinymce&update-status=true' ) );
		exit;
	}
}
