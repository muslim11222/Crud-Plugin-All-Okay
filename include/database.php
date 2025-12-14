<?php
class Database {

    public static function activate() {
        global $wpdb;
        $table = $wpdb->prefix . 'simple_crud';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(20) NOT NULL,
            email varchar(50) NOT NULL,
            PRIMARY KEY (id)
        ) $charset;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }
}
