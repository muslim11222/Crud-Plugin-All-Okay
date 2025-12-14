<?php 




class Admin_menu{
     public function __construct(){
          

          add_action('admin_menu', array($this, 'admin_menu'));
     }


     //admin_menu
     public function admin_menu() {
           // Main Menu
    add_menu_page(
        'Simple Crude',
        'Simple Crud',
        'manage_options',
        'simple-crud', // main slug
        array($this, 'admin_menu_callback')
    );

    // Submenu 1: List
    add_submenu_page(
        'simple-crud',          // parent slug
        'Simple Crud List',
        'Simple Crud List',
        'manage_options',
        'simple-crud-list',     // submenu slug (must be unique)
        array($this, 'admin_menu_callback_crud_list')
    );

    // Submenu 2: Add
    add_submenu_page(
        'simple-crud',          // parent slug
        'Simple Crud Add',
        'Simple Crud Add',
        'manage_options',
        'simple-crud-add',      // submenu slug (must be unique)
        array($this, 'admin_menu_callback_add_crud')
    );

    add_submenu_page(
        'null',          // parent slug
        'Simple Crud Add',
        'Simple Crud Add',
        'manage_options',
        'update-emp',      // submenu slug (must be unique)
        array($this, 'admin_menu_callback_update_crud')
    );


     add_submenu_page(
        'null',          // parent slug
        'Simple Crud Add',
        'Simple Crud Add',
        'manage_options',
        'delete-emp',      // submenu slug (must be unique)
        array($this, 'admin_menu_callback_delete_crud')
    );
     }

     //admin_menu_callback
     public function admin_menu_callback() {
          require_once CRUD_PLUGIN_PATH . './template/crud-all-list.php';
     }


     public function admin_menu_callback_crud_list() {
  
         require_once CRUD_PLUGIN_PATH . './template/crud-all-list.php';
         
     }


     //add crud
     public function admin_menu_callback_add_crud() {
          require_once CRUD_PLUGIN_PATH . '/template/crud-all-add.php';
     }


     //update callback function 
     public function admin_menu_callback_update_crud() {
          require_once CRUD_PLUGIN_PATH . '/template/update.php';
     }

     //delete callback function 
     public function admin_menu_callback_delete_crud() {
         

    if ( isset($_POST['delete']) ) {

        global $wpdb;
        $table = $wpdb->prefix . 'simple_crud';

        $id   = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $conf = isset($_POST['conf']) ? sanitize_text_field($_POST['conf']) : '';

        if ( $conf === 'yes' && $id > 0 ) {
            $wpdb->delete(
                $table,
                array( 'id' => $id ),
                array( '%d' )
            );
        }

        ?>
        <script>
               location.href = "<?php echo site_url() ?>/wp-admin/admin.php?page=simple-crud";
        </script>
          
        <?php
    }

    require_once CRUD_PLUGIN_PATH . 'template/delete.php';
}

     }

?>