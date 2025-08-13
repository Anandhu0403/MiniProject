<?php 
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $description = $_POST['txt_description'];

    $photo = $_FILES["file_photo"]["name"];
    $temp = $_FILES["file_photo"]["tmp_name"];

    if(!empty($photo)) {
        move_uploaded_file($temp, '../Assets/Files/Seller/'.$photo);
        $updateQuery = "UPDATE tbl_products 
                        SET product_name = '$name', 
                            product_description = '$description', 
                            product_image = '$photo'  
                        WHERE product_id = '".$_GET['eid']."'";
    } else {
        $updateQuery = "UPDATE tbl_products 
                        SET product_name = '$name', 
                            product_description = '$description'  
                        WHERE product_id = '".$_GET['eid']."'";
    }

    if($conn->query($updateQuery)) {
        echo "<script>alert('Updated'); window.location='ViewProduct.php';</script>";
    }
}
?>



<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <h2 class="mb-4 text-center">Edit Product</h2>

      <form method="post" enctype="multipart/form-data" class="border p-4 rounded shadow bg-light">
        <?php 
          $selQuery = "SELECT * FROM tbl_products WHERE product_id = '".$_GET['eid']."'";
          $data = $conn->query($selQuery);
          if($row = $data->fetch_assoc()) {
        ?>

        <div class="mb-3">
          <label for="txt_name" class="form-label">Product Name</label>
          <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo $row['product_name'] ?>" required>
        </div>

        <div class="mb-3">
          <label for="txt_description" class="form-label">Description</label>
          <textarea class="form-control" name="txt_description" id="txt_description" rows="4" required><?php echo $row['product_description'] ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Current Image</label><br>
          <img src="../Assets/Files/Seller/<?php echo $row['product_image'] ?>" width="120" height="120" class="img-thumbnail">
        </div>

        <div class="mb-3">
          <label for="file_photo" class="form-label">Upload New Image (mandatory)</label>
          <input type="file" class="form-control" name="file_photo" id="file_photo" required>
        </div>

        <div class="text-center">
          <button type="submit" name="btn_submit" class="btn btn-primary me-2">Update</button>
          <button type="reset" name="btn_reset" class="btn btn-secondary">Clear</button>
        </div>

        <?php } ?>
      </form>

    </div>
  </div>
</div>


