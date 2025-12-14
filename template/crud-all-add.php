
<form action="" method="post">

<?php 

global $wpdb;
$table = $wpdb->prefix . 'simple_crud';
$message = '';

if(isset($_POST['submit'])) {
    $wpdb->insert(
        $table,
        [
            "id"    => sanitize_text_field($_POST['emp_id']),
            "name"  => sanitize_text_field($_POST['emp_name']),
            "email" => sanitize_email($_POST['emp_email']),
        ]
    );

    if($wpdb->insert_id > 0 ){
        $message = "Save Successfully";
    } else {
        $message = "Failed: " . $wpdb->last_error;
    }
}

?>
<h4> <?php  echo $message;?> </h4>

     <p>
          <label for="">Crud ID</label>
          <input type="text" name="emp_id" placeholder="Enter Your Id" required>
     </p>

     <p>
          <label for="">Name</label>
          <input type="text" name="emp_name" placeholder="Enter Your Name" required>
     </p>

     <p>
          <label for="">Email</label>
          <input type="text" name="emp_email" placeholder="Enter Your Email" required>
     </p>

     <p>
          <button type="submit" name="submit">Submit</button>
     </p>
</form>