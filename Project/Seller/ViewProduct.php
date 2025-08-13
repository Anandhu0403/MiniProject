<?php 
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_GET['did'])) {
    $DelQuery = "DELETE FROM tbl_products WHERE product_id='".$_GET['did']."'";
    if($conn->query($DelQuery)) {
        echo "<script>alert('Deleted'); window.location='ViewProduct.php';</script>";
    }
}
?>



<div class="container-fluid">
  <h2 class="text-center mb-4">Your Products</h2>

  <div class="table-responsive">
    <div class="table-wrapper" style="max-height: 500px; overflow: auto;">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>S.I No</th>
          <th>Image</th>
          <th>Name</th>
          <th>Description</th>
          <th>Price</th>
          <th>Brand</th>
          <th>Category</th>
          <th>Subcategory</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 0;	
          $selQuer = "SELECT * FROM tbl_products p 
                      INNER JOIN tbl_brand b ON p.brand_id = b.brand_id  
                      INNER JOIN tbl_subcat s ON p.subcat_id = s.subcat_id 
                      INNER JOIN tbl_category c ON s.category_id = c.category_id 
                      WHERE p.seller_id = '".$_SESSION['sid']."'";
          $data = $conn->query($selQuer);
          while($row = $data->fetch_assoc()) {
              $i++;
        ?>
        <tr>
          <td><?php echo $i ?></td>
          <td><img src="../Assets/Files/Seller/<?php echo $row['product_image']?>" class="img-thumbnail" style="width: 250px; height: 100px;"></td>
          <td><?php echo $row['product_name'] ?></td>
          <td style="max-width: 200px;"><?php echo $row['product_description'] ?></td>
          <td>₹<?php echo $row['product_price'] ?></td>
          <td><?php echo $row['brand_name'] ?></td>
          <td><?php echo $row['category_name'] ?></td>
          <td><?php echo $row['subcat_name'] ?></td>
          <td>
            <div class="d-grid gap-2">
              <a href="EditProduct.php?eid=<?php echo $row['product_id']?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="AddStock.php?aid=<?php echo $row['product_id']?>" class="btn btn-sm btn-info">Add Stock</a>
              <a href="ViewProduct.php?did=<?php echo $row['product_id']?>" onclick="return confirm('Are you sure to delete this product?')" class="btn btn-sm btn-danger">Delete</a>
            </div>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
    </div>
  </div>
</div>


