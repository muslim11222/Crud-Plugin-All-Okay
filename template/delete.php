




<form method="post">
    <p>
        <label>Are you sure want to delete?</label><br>
        <input type="radio" name="conf" value="yes"> Yes
        <input type="radio" name="conf" value="no" checked> No
    </p>

    <input type="hidden" name="id" value="<?php echo esc_attr( $_GET['id'] ); ?>">

    <p>
        <button type="submit" name="delete">Delete</button>
    </p>
</form>
