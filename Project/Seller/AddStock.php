<?php
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])) {
    $product_id = $_GET['aid']; 
    $stock = $_POST['txt_stock'];
    $checkQuery = "SELECT * FROM tbl_stock WHERE product_id = '$product_id'";
    $result = $conn->query($checkQuery);

    if ($result->num_rows > 0) {
    
    $updateQuery = "UPDATE tbl_stock SET stock_quantity = '$stock' WHERE product_id = '$product_id'";
    if ($conn->query($updateQuery)) {
        echo "<script>alert('Stock Updated'); window.location='ViewProduct.php';</script>";
    }
    } else {
  
    $insertQuery = "INSERT INTO tbl_stock(stock_quantity, product_id) VALUES ('$stock', '$product_id')";
    if ($conn->query($insertQuery)) {
        echo "<script>alert('Stock Inserted'); window.location='ViewProduct.php';</script>";
    }
}
  
}
?>


<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <h2 class="text-center mb-4">Add Stock</h2>
      <form method="post">
        <div class="mb-3">
          <label for="txt_stock" class="form-label">Stock Quantity</label>
          <input type="number" class="form-control" name="txt_stock" id="txt_stock" required min="1">
         
          
        </div>
        <div class="text-center">
    
            
              <button type="submit" name="btn_submit" class="btn btn-primary me-2">Submit</button>
             
          
          
          <button type="reset" name="btn_reset" class="btn btn-secondary">Clear</button>
        </div>
      </form>

    </div>
  </div>

  <hr class="my-5">

  <div class="row justify-content-center">
    <div class="col-md-8">
      <h2 class="text-center mb-4">Stock List</h2>
      <div class="table-responsive">
        <div class="table-wrapper" style="max-height: 500px; overflow: auto;">
        <table class="table table-bordered table-hover text-center">
          <thead class="table-dark">
            <tr>
              <th>Product Name</th>
              <th>Stock</th>
            </tr>
          </thead>
          <tbody>
            <?php
            
              $selQuery = "SELECT * FROM tbl_stock s 
                           INNER JOIN tbl_products p ON s.product_id = p.product_id 
                           WHERE s.product_id = '".$_GET['aid']."'";
              $data = $conn->query($selQuery);
              while($row = $data->fetch_assoc()) {
            ?>
            <tr>
              <td><?php echo $row['product_name'] ?></td>
              <td><?php echo $row['stock_quantity'] ?></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>


