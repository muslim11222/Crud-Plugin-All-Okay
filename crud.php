<?php 



/**
 * Plugin Name: Simple Crud Applycation
 * Description: this is a simple crud plugin 
 * Version: 1.0.0
 * Author: Muslim khan
 */

 if(!defined('ABSPATH')) {
     exit;
 }
define( 'CRUD_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'CRUD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );


require_once CRUD_PLUGIN_PATH . 'include/admin-menu.php';
require_once CRUD_PLUGIN_PATH . 'include/database.php';



// register activation hook
register_activation_hook( __FILE__, array( 'Database', 'activate' ) );

//ini
new Admin_menu();



?>