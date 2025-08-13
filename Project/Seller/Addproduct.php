<?php 
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $description = $_POST['txt_description'];	
    $price = $_POST['txt_price'];
    $subcat_id = $_POST['sel_subcategory'];
    $brand_id = $_POST['sel_brand'];
    $photo = $_FILES["file_photo"]["name"];
    $temp = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($temp, '../Assets/Files/Seller/'.$photo);
    
    $insertQuery = "INSERT INTO tbl_products(product_name, product_price, product_description, brand_id, product_image, seller_id, subcat_id) 
                    VALUES('$name', '$price', '$description', '$brand_id', '$photo', '".$_SESSION['sid']."', '$subcat_id')";
    
    if($conn->query($insertQuery)) {
        echo "<script>alert('Inserted'); window.location='ViewProduct.php';</script>";
    }
}
?>



<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <h2 class="mb-4 text-center">Add Product</h2>
      <form method="post" enctype="multipart/form-data" class="border p-4 rounded shadow bg-light">
        
        <div class="mb-3">
          <label for="txt_name" class="form-label">Product Name</label>
          <input type="text" class="form-control" name="txt_name" id="txt_name" required>
        </div>

        <div class="mb-3">
          <label for="txt_description" class="form-label">Product Description</label>
          <textarea class="form-control" name="txt_description" id="txt_description" rows="4" required></textarea>
        </div>

        <div class="mb-3">
          <label for="txt_price" class="form-label">Product Price</label>
          <input type="number" class="form-control" name="txt_price" id="txt_price" required>
        </div>

        <div class="mb-3">
          <label for="file_photo" class="form-label">Product Image</label>
          <input type="file" class="form-control" name="file_photo" id="file_photo" required>
        </div>

        <div class="mb-3">
          <label for="sel_brand" class="form-label">Brand</label>
          <select class="form-select" name="sel_brand" id="sel_brand" required>
            <option value="">-- Select --</option>
            <?php 
              $selQuery = "SELECT * FROM tbl_brand";
              $data = $conn->query($selQuery);
              while($row = $data->fetch_assoc()) {
                echo "<option value='{$row['brand_id']}'>{$row['brand_name']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="sel_category" class="form-label">Category</label>
          <select class="form-select" name="sel_category" id="sel_category" onchange="getSubcategory(this.value)" required>
            <option value="">-- Select --</option>
            <?php 
              $selQuery = "SELECT * FROM tbl_category";
              $data = $conn->query($selQuery);
              while($row = $data->fetch_assoc()) {
                echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-4">
          <label for="sel_subcategory" class="form-label">Subcategory</label>
          <select class="form-select" name="sel_subcategory" id="sel_subcategory" required>
            <option value="">-- Select --</option>
          </select>
        </div>

        <div class="text-center">
          <button type="submit" name="btn_submit" class="btn btn-primary me-2">Submit</button>
          <button type="reset" name="btn_reset" class="btn btn-secondary">Clear</button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- jQuery & Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function getSubcategory(did) {
  $.ajax({
    url: "../Assets/AjaxPages/AjaxSubCategory.php?did=" + did,
    success: function(html) {
      $("#sel_subcategory").html(html);
    }
  });
}
</script>
