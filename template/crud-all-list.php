




<?php
global $wpdb;
$table = $wpdb->prefix . 'simple_crud';

$employee_list = $wpdb->get_results(
     $wpdb->prepare(
          "SELECT * FROM $table", ""
     ), ARRAY_A
);
//print_r($employee_list);
?>

<?php if(count($employee_list) > 0): ?>
<div>
     <table border="1" cellpadding="10">
               <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
               </tr>

               <?php $i = 1;
                    foreach ( $employee_list as $index => $employee): ?>
               <tr>
                    <td><?php echo $i++ ?></td>
                    <td> <?php echo $employee['name'] ?> </td>
                    <td><?php echo $employee['email'] ?></td>

                    <td>
                         <a href="admin.php?page=update-emp&id=<?php echo $employee['id'] ?>">Edit</a>
                         <a href="admin.php?page=delete-emp&id=<?php echo $employee['id'] ?>">Delete</a>
                    </td>
               </tr>

               <?php endforeach; ?>
     </table>
</div>

<?php 
endif;
?>