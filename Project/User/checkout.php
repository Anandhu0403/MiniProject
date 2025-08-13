<?php
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Guest/header.php");
if (!isset($_SESSION['uid'])) {
  header("Location:../Guest/Login.php");
  exit();
}

$user_id = $_SESSION['uid'];

$user_query = mysqli_query($conn, "SELECT * FROM tbl_user WHERE user_id = $user_id");
$user = mysqli_fetch_assoc($user_query);

$booking_query = mysqli_query($conn, "SELECT * FROM tbl_booking WHERE user_id = $user_id AND booking_status = 0");
$booking = mysqli_fetch_assoc($booking_query);
$booking_id = $booking['booking_id'];
$cart_query = mysqli_query($conn, "SELECT c.*, p.product_price, p.product_name FROM tbl_cart c JOIN tbl_products p ON c.product_id = p.product_id WHERE c.booking_id = $booking_id AND c.user_id = $user_id AND c.cart_status = 1");

$cart = [];
$subtotal = 0;

while ($row = mysqli_fetch_assoc($cart_query)) {
  $cart[] = $row;
  $subtotal += $row['cart_quantity'] * $row['product_price'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $use_alt = isset($_POST['use_alt']);

  if ($use_alt) {
    $full_name = $_POST['altFullName'];
    $contact = $_POST['altContact'];
    $email = $_POST['altEmail'];
    $address = $_POST['altAddress'];
    $place_id = $_POST['altPlace'];
    $zip_code = $_POST['altZip'];
  } else {
    $full_name = $user['user_name'];
    $contact = $user['user_contact'];
    $email = $user['user_email'];
    $address = $user['user_address'];
    $place_id = $user['user_place_id'];
    $zip_code = $user['user_pincode'];
  }

  foreach ($cart as $item) {
    $product_id = $item['product_id'];
    $quantity = $item['cart_quantity'];
    $price = $item['product_price'];
    $total_price = $quantity * $price;
    $selOrders="select * from tbl_orderdetails where product_id=$product_id and user_id=$user_id and payment_status='pending' and booking_id=$booking_id ";
    $orderrow=$conn->query($selOrders);
    if($orderrow->num_rows>0){

    }
    else{
        $query = "INSERT INTO tbl_orderdetails (
    user_id, booking_id, product_id,product_quantity, total_price, fullname, email, pincode, contact, shipping_address, place_id, delivery_status, payment_status, order_date
) VALUES (
    $user_id, $booking_id, $product_id,$quantity,$total_price, 
    '$full_name', '$email', '$zip_code', '$contact', '$address', $place_id, 
    'pending', 'pending', CURDATE()
)";
  $conn->query($query);
    }
  
  }



  $grand_total = $subtotal + 30;
  mysqli_query($conn, "UPDATE tbl_booking SET booking_grandtotal = $grand_total WHERE booking_id = $booking_id");

 ?>
 <<script>
    window.location="Payment.php";
 </script>
 <?php
}
?>

<!DOCTYPE html
  PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Product Detail</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-3 mb-3">
    <main>
      <div class="row g-5">
        <!-- Cart Summary -->


        <div class="col-md-5 col-lg-4 order-md-last">
          <h4 class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-primary">Your cart</span>

          </h4>

          <ul class="list-group mb-3">
            <?php
            if (!isset($_SESSION["uid"])) {
              echo "<sript>alert('Login Required') window.location='../Guest/Login.php'</script>";
            }
            $user_id = $_SESSION['uid'];
            $bookingQuery = "select booking_id from tbl_booking where user_id=$user_id and booking_status=0";
            $data = $conn->query($bookingQuery);
            if (mysqli_num_rows($data) > 0) {
              while ($row = $data->fetch_assoc()) {
                $booking_id = $row['booking_id'];
              }
              $cartQuery = "select c.*,p.product_name,p.product_price,p.product_image, ca.category_name from tbl_cart c inner join tbl_products p on c.product_id=p.product_id inner join tbl_subcat s on p.subcat_id=s.subcat_id inner join tbl_category ca on s.category_id=ca.category_id where c.booking_id=$booking_id and c.cart_status=1";
              $data = $conn->query($cartQuery);
              while ($row = $data->fetch_assoc()) {

                ?>
                <li class="list-group-item d-flex justify-content-between lh-sm">
                  <div>
                    <h6 class="my-0"><?php echo $row['product_name'] ?></h6>
                    <small>Quantity:</small><small class="text-muted"><?php echo $row['cart_quantity'] ?></small>
                  </div>
                  <span class="text-muted"><?php echo $row['product_price'] ?></span>
                </li>
                <?php
              }
            } else {
              ?>
              <h1>'Cart is empty'</h1>
              <?php
            }
            ?>
            <?php
            $firstorder = false;
            $available_coupon = false;
            $discount = 0;

        
            $selQuery = "SELECT * FROM tbl_orderdetails WHERE user_id = $user_id AND payment_status = 'completed'";
            $data = $conn->query($selQuery);

            if (mysqli_num_rows($data) == 0) {
              $firstorder = true;

        
              $selCoupon = "SELECT * FROM tbl_coupon 
                  WHERE is_active = 'True'
                  AND valid_from <= CURDATE() 
                  AND valid_to >= CURDATE() 
                  LIMIT 1";

              $couponResult = $conn->query($selCoupon);

              if ($couponResult && mysqli_num_rows($couponResult) > 0) {
                $row = $couponResult->fetch_assoc();
                $available_coupon = $row['coupon_code'];
                $discount = $row['discount_percentage'];
              }
            }
            ?>
            <li class="list-group-item d-flex justify-content-between bg-light">
              <div class="text-success">
                <?php
                 if ($firstorder && $available_coupon)
                  { 
                    ?>
                  <div class="alert alert-info mt-3">
                    <strong>Welcome Offer!</strong> Use coupon
                    <strong><?php echo htmlspecialchars($available_coupon); ?></strong> to get
                    <strong><?php echo htmlspecialchars($discount); ?>%</strong>
                    off your first order.
                  </div>
                <?php
               } else if (!$firstorder) 
               { ?>
                    <div class="alert alert-warning mt-3">
                      🚫 Coupon is only available for first-time users.
                    </div>
                <?php } else { ?>
                    <div class="text-muted">No coupon available at this time.</div>
                <?php } ?>
              </div>
            </li>


            <?php
            $total = 0;
            $selQuery = "SELECT c.cart_quantity, p.product_price 
                                    FROM tbl_cart c 
                                    JOIN tbl_products p ON c.product_id = p.product_id 
                                    WHERE c.user_id = $user_id";
            $data = $conn->query($selQuery);
            while ($row = $data->fetch_assoc()) {
              $total += $row['product_price'] * $row['cart_quantity'];
            }

            ?>
            <li class="list-group-item lh-sm">
              <div class="d-flex justify-content-between mb-3">
                <span>Subtotal</span>
                <span id="cart-total" class="cart-total">₹<?php echo number_format((float) $total, 2); ?></span>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <span>Shipping</span>
                <span>₹10.00</span>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <span>Tax</span>
                <span>₹20.00</span>
              </div>
              <div id="discount-row" style="display: none">
                <div class="d-flex justify-content-between mb-3">
                  <span>Coupon Discount</span>
                  <span id="discount-value">-₹0.00</span>
                </div>
              </div>
              <hr>
              <div class="d-flex justify-content-between mb-4">
                <strong>Grand Total</strong>
                <strong id="grand-total-value"
                  class="cart-total">₹<?php echo number_format((float) $total + 30, 2); ?></strong>
              </div>
            </li>
          </ul>


          <form class="card p-2" id="ajax-coupon-form">
            <div class="input-group">
              <input type="text" class="form-control"  id="coupon_code" placeholder="Promo code" value="<?php echo $available_coupon?>" />
              <button type="submit" class="btn btn-secondary">Redeem</button>
            </div>
          </form>
          <div id="coupon-message" class="mt-2"></div>


          
        </div>

        <!-- Billing and Alternative Address -->
        <div class="col-md-7 col-lg-8">
          <form class="needs-validation" novalidate method="post">
            <?php
            $select = "select * from tbl_user u inner join tbl_place p on u.user_place_id=p.place_id inner join tbl_district d on d.district_id=p.district_id where u.user_id='" . $_SESSION['uid'] . "'";
            $data = mysqli_query($conn, $select);
            while ($row = mysqli_fetch_array($data)) {

              ?>
              <!-- Billing Address -->
              <h4 class="mb-3">Billing Address</h4>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label for="billingFullName" class="form-label">Full Name</label>
                  <input type="text" value="<?php echo $row['user_name'] ?>" readonly class="form-control"
                    id="billingFullName" name="billingFullName" />
                  <div class="invalid-feedback">Full name is required.</div>
                </div>
                <div class="col-sm-6">
                  <label for="billingContact" class="form-label">Contact</label>
                  <div class="input-group">
                    <span class="input-group-text">+91</span>
                    <input type="text" value="<?php echo $row['user_contact'] ?>" class="form-control" id="billingContact"
                      required name="billingContact" />
                  </div>
                  <div class="invalid-feedback">
                    Contact number is required.
                  </div>
                </div>
                <div class="col-12">
                  <label for="billingEmail" class="form-label">Email</label>
                  <div class="input-group">
                    <span class="input-group-text">@</span>
                    <input type="email" class="form-control" id="billingEmail" placeholder="you@example.com" readonly
                      name="billingEmail" value="<?php echo $row['user_email'] ?>" />
                  </div>
                  <div class="invalid-feedback">Valid email is required.</div>
                </div>
                <div class="col-12">
                  <label for="billingAddress" class="form-label">Address</label>
                  <textarea class="form-control" id="billingAddress" readonly
                    name="billingAddress"><?php echo $row['user_address'] ?></textarea>
                  <div class="invalid-feedback">Address is required.</div>
                </div>
                <div class="col-md-5">
                  <label for="billingDistrict" class="form-label">District</label>
                  <input type="text" value="<?php echo $row['district_name'] ?>" readonly class="form-control"
                    id="billingdistrict" name="billingdistrict" />
                </div>
                <div class="col-md-4">
                  <label for="billingPlace" class="form-label">Place</label>
                  <input type="text" value="<?php echo $row['place_name'] ?>" readonly class="form-control"
                    id="billingPlace" name="billingPlace" />
                  <div class="invalid-feedback">Please select a place.</div>
                </div>
                <div class="col-md-3">
                  <label for="billingZip" class="form-label">Zip</label>
                  <input type="text" class="form-control" id="billingZip" name="billingZip" placeholder="please input"
                    readonly value="<?php echo $row['user_pincode'] ?>" />
                  <div class="invalid-feedback">Zip code is required.</div>
                </div>
              </div>
              <?php
            }
            ?>


            <!-- Toggle Alternative -->
            <hr class="my-4" />
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="toggleAlt" name="use_alt" />
              <label class="form-check-label" for="toggleAlt">Add Alternative Shipping Address</label>
            </div>

            <!-- Alternative Address -->
            <div id="alt-address-form" class="mt-4" style="display: none">
              <h4 class="mb-3">Alternative Address</h4>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label for="altFullName" class="form-label">Full Name</label>
                  <input type="text" class="form-control" id="altFullName" name="altFullName" />
                </div>
                <div class="col-sm-6">
                  <label for="altContact" class="form-label">Contact</label>
                  <div class="input-group">
                    <span class="input-group-text">+91</span>
                    <input type="text" class="form-control" id="altContact" name="altContact" />
                  </div>
                </div>
                <div class="col-12">
                  <label for="altEmail" class="form-label">Email</span></label>
                  <div class="input-group">
                    <span class="input-group-text">@</span>
                    <input type="email" class="form-control" id="altEmail" name="altEmail"
                      placeholder="you@example.com" />
                  </div>
                </div>
                <div class="col-12">
                  <label for="altAddress" class="form-label">Address</label>
                  <textarea class="form-control" id="altAddress" name="altAddress"></textarea>
                </div>
                <div class="col-md-5">
                  <label for="altDistrict" class="form-label">District</label>
                  <select class="form-select" id="altDistrict" onchange="getPlace(this.value)" name="altDistrict">
                    <option value="">--select--</option>
                    <?php
                    $selQuery = "select * from tbl_district";
                    $data = $conn->query($selQuery);
                    while ($row = $data->fetch_assoc()) {
                      ?>
                      <option value="<?php echo $row['district_id'] ?>"><?php echo $row['district_name'] ?></option>
                      <?php
                    }
                    ?>
                  </select>
                </div>
                <div class="col-md-4">
                  <label for="altPlace" class="form-label">Place</label>
                  <select class="form-select" id="altPlace" name="altPlace">
                    <option value="">--select--</option>
                    <option></option>

                  </select>
                </div>
                <div class="col-md-3">
                  <label for="altZip" class="form-label">Zip</label>
                  <input type="text" class="form-control" id="altZip" name="altZip" />
                </div>
              </div>
            </div>

            <hr class="my-4" />
            <button class="w-100 btn btn-primary btn-lg" type="submit">
              Continue to checkout
            </button>
          </form>
        </div>
      </div>
    </main>
  </div>

  <!-- Validation Script -->
  <script>
    (function () {
      "use strict";
      const forms = document.querySelectorAll(".needs-validation");
      Array.from(forms).forEach(function (form) {
        form.addEventListener(
          "submit",
          function (event) {
            if (!form.checkValidity()) {
              event.preventDefault();
              event.stopPropagation();
            }
            form.classList.add("was-validated");
          },
          false
        );
      });
    })();

    document
      .getElementById("toggleAlt")
      .addEventListener("change", function () {
        document.getElementById("alt-address-form").style.display = this.checked ? "block" : "none";
      });
  </script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    function getPlace(did) {

      $.ajax({
        url: "../Assets/AjaxPages/Ajaxplace.php?did=" + did,
        success: function (html) {
          $("#altPlace").html(html);
        }
      });
    }
  </script>
  <script>
     $(document).ready(function () {

    $("#ajax-coupon-form").on("submit", function (event) {
      event.preventDefault();

      const code = $("#coupon_code").val();
      const url = "../Assets/AjaxPages/AjaxApplyCoupon.php";

      $.ajax({
        url: url,
        type: "POST",
        data: {
          coupon_code: code,
        },
        success: function (data) {
          if (data.status === "success") {
            $("#coupon-message").html(
              `<div class="alert alert-success">Coupon '${data.code}' applied. Discount: ₹${data.discount}</div>`
            );
            $("#discount-row").show();
            $("#discount-value").text(`-₹${data.discount}`);
            $("#grand-total-value").text(`₹${data.grand_total}`);
          } else {
            $("#coupon-message").html(
              `<div class="alert alert-danger">${data.message}</div>`
            );
            $("#discount-row").hide();
          }
        },
      });
    });
  });
</script>

</body>
<?php  include("../Assets/Template/Guest/footer.php");?>
ob_end_flush();
</html>