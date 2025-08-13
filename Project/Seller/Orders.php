<?php 
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_GET['did'])) {
    $update = "UPDATE tbl_orderdetails SET delivery_status='cancelled',payment_status='refunded' WHERE orderdetails_id='".$_GET['did']."'";
    if($conn->query($update)) {
        echo "<script>alert('Order Cancelled'); window.location='Cancelled.php';</script>";
    }
}
if(isset($_GET['sid'])) {
    $update = "UPDATE tbl_orderdetails SET delivery_status='shipped' WHERE orderdetails_id='".$_GET['sid']."'";
    if($conn->query($update)) {
        echo "<script>alert('Order Shipped'); window.location='Shipped.php';</script>";
    }
}
?>



<div class="container-fluid">
  <h2 class="text-center mb-4">Your Orders</h2>

  <div class="table-responsive">
    <div class="table-wrapper" style="max-height: 500px; overflow: auto;">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>S.I No</th>
          <th>Image</th>
          <th>Product Name</th>
          <th>User name</th>
          <th>Shipping Address</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Order Id </th>
          <th>Contact No</th>
          <th>Payment Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 0;	
          $selQuer = "SELECT * FROM tbl_orderdetails o inner join tbl_products p on o.product_id=p.product_id inner join tbl_booking b on b.booking_id=o.booking_id inner join tbl_user u on o.user_id=u.user_id where o.payment_status='completed' AND o.delivery_status='pending' AND p.seller_id='".$_SESSION['sid']."'";
          $data = $conn->query($selQuer); 
          while($row = $data->fetch_assoc()) {
              $i++;
        ?>
        <tr>
          <td><?php echo $i ?></td>
          <td><img src="../Assets/Files/Seller/<?php echo $row['product_image']?>" class="img-thumbnail" style="width: 450px; height: 100px;"></td>
          <td><?php echo $row['product_name'] ?></td>
           <td><?php echo $row['user_name'] ?></td>
          <td style="max-width: 200px;"><?php echo $row['shipping_address'] ?></td>
          <td>₹<?php echo $row['total_price'] ?></td>
          <td><?php echo $row['product_quantity'] ?></td>
          <td><?php echo $row['order_id'] ?></td>
         
          <td><?php echo $row['contact'] ?></td>
          <td><?php echo $row['payment_status'] ?></td>
          <td>
            <div class="d-grid gap-2">
              <a href="Orders.php?sid=<?php echo $row['orderdetails_id']?>" class="btn btn-sm btn-info">Mark as shipped</a>
              <a href="Orders.php?did=<?php echo $row['orderdetails_id']?>" onclick="return confirm('Are you sure to Cancel this product?')" class="btn btn-sm btn-danger">Cancel Order</a>
            </div>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
    </div>
  </div>
</div>


