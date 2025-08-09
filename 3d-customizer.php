<?php
/**
 * Plugin Name: 3D Model Customizer
 * Plugin URI: https://github.com/your-username/3d-customizer
 * Description: A powerful 3D model customizer that allows users to upload and customize 3D models with real-time material editing, color changes, and screenshot capture.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: 3d-customizer
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * Network: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('THREE_D_CUSTOMIZER_VERSION', '1.0.0');
define('THREE_D_CUSTOMIZER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('THREE_D_CUSTOMIZER_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('THREE_D_CUSTOMIZER_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Include required files
require_once THREE_D_CUSTOMIZER_PLUGIN_PATH . 'includes/class-3d-customizer.php';
require_once THREE_D_CUSTOMIZER_PLUGIN_PATH . 'includes/class-3d-customizer-admin.php';
require_once THREE_D_CUSTOMIZER_PLUGIN_PATH . 'includes/class-3d-customizer-frontend.php';
require_once THREE_D_CUSTOMIZER_PLUGIN_PATH . 'includes/class-3d-customizer-ajax.php';

// Initialize the plugin
function three_d_customizer_init() {
    // Initialize main plugin class using singleton pattern
    $plugin = Three_D_Customizer::get_instance();
    $plugin->init();
}
add_action('plugins_loaded', 'three_d_customizer_init');

// Activation hook
register_activation_hook(__FILE__, 'three_d_customizer_activate');
function three_d_customizer_activate() {
    // Create upload directory
    $upload_dir = wp_upload_dir();
    $custom_dir = $upload_dir['basedir'] . '/3d-models/';
    
    if (!file_exists($custom_dir)) {
        wp_mkdir_p($custom_dir);
    }
    
    // Create .htaccess to protect the directory
    $htaccess_content = "Options -Indexes\n";
    $htaccess_content .= "<Files ~ \"\.(glb|gltf|obj|fbx|stl|ply)$\">\n";
    $htaccess_content .= "    Order allow,deny\n";
    $htaccess_content .= "    Allow from all\n";
    $htaccess_content .= "</Files>\n";
    
    file_put_contents($custom_dir . '.htaccess', $htaccess_content);
    
    // Set default options
    $default_options = array(
        'enable_3d_customizer' => 'yes',
        'max_file_size' => 50,
        'allowed_file_types' => array('glb', 'gltf', 'obj', 'fbx'),
        'default_background_color' => '#f0f0f0',
        'default_lighting' => 'ambient',
        'camera_position' => array('x' => 5, 'y' => 5, 'z' => 5)
    );
    
    add_option('three_d_customizer_settings', $default_options);
    
    // Flush rewrite rules
    flush_rewrite_rules();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'three_d_customizer_deactivate');
function three_d_customizer_deactivate() {
    // Flush rewrite rules
    flush_rewrite_rules();
}

// Uninstall hook
register_uninstall_hook(__FILE__, 'three_d_customizer_uninstall');
function three_d_customizer_uninstall() {
    // Remove options
    delete_option('three_d_customizer_settings');
    
    // Remove upload directory (optional - uncomment if you want to remove files)
    // $upload_dir = wp_upload_dir();
    // $custom_dir = $upload_dir['basedir'] . '/3d-models/';
    // if (file_exists($custom_dir)) {
    //     rmdir($custom_dir);
    // }
} 