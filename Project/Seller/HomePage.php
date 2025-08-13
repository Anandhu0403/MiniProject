<?php 
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");
echo "Hello Seller", $_SESSION["sname"];

?>
<body>

<div class="container-fluid">
        <!--  Row 1 -->
   
        <div class="row">
         
          <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-4">Recent Transactions</h5>
                <div class="table-responsive">
                 <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-light">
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
          <th>Info</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 0;	
          $selQuer = "SELECT * FROM tbl_orderdetails o inner join tbl_products p on o.product_id=p.product_id inner join tbl_booking b on b.booking_id=o.booking_id inner join tbl_user u on o.user_id=u.user_id where p.seller_id='".$_SESSION['sid']."' LIMIT 5";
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
           <span class="badge bg-secondary"><?php echo  $row['delivery_status'] ?></span>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
                </div>
              </div>
            </div>
          </div>
        </div>
 
       
      </div>
    </div>
  </div>
</body>
</html>