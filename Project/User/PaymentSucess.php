<?php
    include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Guest/header.php");

$selQuery="select * from tbl_booking where booking_id='".$_GET['bid']."' ";
$data=$conn->query($selQuery);
$row=$data->fetch_assoc();


?>

<body>
    <div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm border-0 rounded-4 p-4 text-center animate-fadein">
        <div class="mx-auto mb-4 checkmark-circle">
          <span class="checkmark"></span>
        </div>
        <h2 class="text-success fw-bold">Payment Successful</h2>
        <p class="text-muted">Your payment has been processed successfully.</p>

        <div class="bg-light rounded-3 p-3 text-start mb-4 small">
          <div><strong>Order ID:</strong> <?php echo $row['order_id']?></div>
          <div><strong>Amount Paid:</strong> <?php echo $row['booking_grandtotal'] ?></div>
          <div><strong>Payment Mode:</strong> Online</div>
        
        </div>

        <a href="YourOrders.php" class="btn btn-success w-100 mb-2">View My Orders</a>
        <a href="HomePage.php" class="btn btn-outline-secondary w-100">Go to Home</a>
      </div>
    </div>
  </div>
</div>
<?php  include("../Assets/Template/Guest/footer.php");?>