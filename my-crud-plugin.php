<?php

/**
 * Plugin Name: My CRUD Plugin
 * Description: A simple Wordpress plugin with CRUD and Database integration.
 * Version: 1.0
 * Author: Nazmul Alam
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', 'my_curd_plugin_menu');

function my_curd_plugin_menu()
{
    add_menu_page(
        // page title
        'CURD System',
        //Menu Title
        'CURD Plugin',
        // Capability
        'manage_options',
        // Slug
        'my-crud-plugin',
        //call back function 
        'my_curd_plugin_admin_page',
        //Icon
        'dashicons-database',
        //position
        26
    );
}

function my_curd_plugin_admin_page()
{
    global $wpdb;

    // For Delete Code
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $table_name = $wpdb->prefix . 'my_crud_data';
        $id = intval($_GET['id']);
        $deleted = $wpdb->delete($table_name, ['id' => $id]);

        if ($deleted) {
            echo '<div class = "updated"><p><strong> Record deleted successfully !</strong></p></div>';
        } else {
            echo '<div class = "updated"><p><strong> Failed to Delete !</strong></p></div>';
        }
    }
    // Handle form submission
    if (isset(
        $_POST['my_curd_submit']
    )) {
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_text_field($_POST['email']);
        $table = $wpdb->prefix . 'my_crud_data';
        $wpdb->insert(
            $table,
            [
                'name' => $name,
                'email' => $email
            ]
        );
        echo '<div class="updated"><p><strong> Record added successfully !</strong></p> </div>';
    }

?>
    <div class="wrap">
        <h1> My CRUD Plugin</h1>
        <form method="post" action="">
            <table class="form-data">
                <tr>
                    <th>
                        <label for name="name">Name</label>
                    </th>
                    <td>
                        <input name="name" type="text" id="name" required class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th>
                        <label for name="email">Email</label>
                    </th>
                    <td>
                        <input name="email" type="text" id="email" required class="regular-text">
                    </td>
                </tr>

            </table>
            <input type="submit" name="my_curd_submit" class="button button-primary" value="Add Record">
        </form>
    </div>
<?php

    // Fetch data is ASC Order

    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}my_crud_data ORDER BY id ASC");

    if ($results) {
        echo '<h2> Saved Records</h2>';
        echo '<table class="widefat fixed striped">';
        echo '<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Date</th><th>Actions</th></tr></thead>';
        echo '<tbody>';
        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->name) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '<td>';
            echo '<a href="?page=my-crud-plugin&action=edit&id=' . $row->id . '" class = "button">Edit</a>';
            echo '<a href="?page=my-crud-plugin&action=delete&id=' . $row->id . '" class = "button button-danger" onclick = "return confirm(\'Are You Sure?\')">Delete</a>';

            echo '</td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<p> No Records found. </p>';
    }
}



register_activation_hook(__FILE__, 'my_crud_plugin_create_table');

function my_crud_plugin_create_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'my_crud_data';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table_name(
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    name  varchar(100) NOT NULL,
    email varchar(100) NOT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
