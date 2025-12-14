<form action="" method="post">
<?php

global $wpdb;
$table   = $wpdb->prefix . 'simple_crud';
$message = '';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ( isset($_POST['update']) && $id > 0 ) {

    $wpdb->update(
        $table,
        [
            'name'  => sanitize_text_field($_POST['emp_name']),
            'email' => sanitize_email($_POST['emp_email']),
        ],
        [
            'id' => $id
        ]
    );

    $message = 'Data Update Successfully';
}

$employee_details = null;

if ( $id > 0 ) {
    $employee_details = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM $table WHERE id = %d",
            $id
        ),
        ARRAY_A
    );
}
?>
<h4><?php echo esc_html($message); ?></h4>

<?php if ( $employee_details ) : ?>

<p>
    <label>Crud ID</label>
    <input type="text" value="<?php echo esc_attr($employee_details['id']); ?>" readonly>
</p>

<p>
    <label>Name</label>
    <input type="text" name="emp_name" value="<?php echo esc_attr($employee_details['name']); ?>" required>
</p>

<p>
    <label>Email</label>
    <input type="email" name="emp_email" value="<?php echo esc_attr($employee_details['email']); ?>" required>
</p>

<p>
    <button type="submit" name="update">Update</button>
</p>

<?php endif; ?>
</form>
