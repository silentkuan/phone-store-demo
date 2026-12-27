<?php
if (isset($_GET['delete_product']) && csrf_ok($_GET['csrf'] ?? '')) {
    $delete_id = id_in($_GET['delete_product']);
    $row = mysqli_fetch_assoc(mysqli_query($con, "select product_img1, product_img2, product_img3 from products where product_id='$delete_id'"));
    if ($row && mysqli_query($con, "delete from products where product_id='$delete_id'")) {
        foreach ($row as $picture) delete_picture($picture);
        echo "<script>alert('One of your product has been Deleted')</script>";
    }
}
echo "<script>window.open('index.php?manage_product','_self')</script>";
