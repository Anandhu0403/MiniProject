<?php 
include("../Assets/Connection/Connection.php");
session_start();
if(!isset($_SESSION['uid'])){
  header("location:../Guest/Login.php");
}
include("../Assets/Template/Guest/header.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

<style>
.cart-item img {
     max-width: 100px;
     height: auto;
 }

.quantity-input {
     width: 50px;
 }

 .cart-summary {
     background-color: #f8f9fa;
     border-radius: 10px;
 }
</style>
</head>
<body>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">

<div class="container py-5">
    <h1 class="mb-5">Your Shopping Cart</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Cart Items -->
             <div class="card mb-4">
             <?php 
             $outOfStock = false;
    if(!isset($_SESSION["uid"])){
        echo"<sript>alert('Login Required') window.location='../Guest/Login.php'</script>";
    }
    $user_id=$_SESSION['uid'];
    $bookingQuery="select booking_id from tbl_booking where user_id=$user_id and booking_status=0";
    $data=$conn->query($bookingQuery);
    if(mysqli_num_rows($data)> 0){
        while($row=$data->fetch_assoc()){
            $booking_id=$row['booking_id'];
        }   
            
            $cartQuery="select c.*,p.product_name,p.product_price,p.product_image,st.stock_quantity, ca.category_name from tbl_cart c inner join tbl_products p on c.product_id=p.product_id LEFT JOIN tbl_stock st ON st.product_id = p.product_id    inner join tbl_subcat s on p.subcat_id=s.subcat_id inner join tbl_category ca on s.category_id=ca.category_id where c.booking_id=$booking_id and c.cart_status=1";
            $data=$conn->query($cartQuery);
            if(mysqli_num_rows($data)> 0){
            while($row=$data->fetch_assoc()){
                  $stock = (int)$row['stock_quantity'];  
                  if ($stock <= 0) {
                    $outOfStock = true;
                    }
                ?>


         
            
                <div class="card-body">
                    <div class="row cart-item">
                        <div class="col-md-3">
                            <img src="../Assets/Files/Seller/<?php echo $row['product_image']; ?>" alt="Product 2" class="img-fluid rounded">
                        </div>
                        <div class="col-md-5">
                            <h5 class="card-title"><?php echo $row['product_name'] ?></h5>
                            <p class="text-muted">Category: <?php echo $row['category_name']?></p>
                        </div>
                        <div class="col-md-2">
                            <div class="input-group">
                             <button class="btn btn-outline-secondary btn-sm decrement-btn" type="button"  onclick="updateQuantity(<?php echo $row['cart_id']?>, 'decrease')">-</button>
                            <input style="max-width:100px" type="text" class="form-control form-control-sm text-center quantity-input"id="qty-<?php echo $row['cart_id']; ?>" value="<?php echo $row['cart_quantity']; ?>">
                            <button class="btn btn-outline-secondary btn-sm increment-btn" type="button"  onclick="updateQuantity(<?php echo $row['cart_id']?>, 'increase')" >+</button>


                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <p class="fw-bold">₹<?php echo $row['product_price']?></p>
                            
                            <button class="btn btn-sm btn-outline-danger" onclick="deletecart(<?php echo $row['cart_id'] ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            
                        </div>
                    </div>
                    <hr>
                </div>
            
            <?php
               }
            }
            else{
                ?>
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="bi bi-bag-x display-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">No Items in cart </h3>
                    <p class="text-muted mb-4">You havn't added any items in cart yet </p>
                    <a href="search.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-shop me-2"></i>Start Shopping
                    </a>
                </div>
            </div>
            <?php
            }
    }
   
?>  
            </div>
            <!-- Continue Shopping Button -->
            <div class="text-start mb-4">
                <a href="search.php" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <!-- Cart Summary -->
            <div class="card cart-summary">
                <div class="card-body">
                    <h5 class="card-title mb-4">Order Summary</h5>
                    
                   <?php if ($outOfStock): ?>
                  <p class="text-danger text-center mb-2">Some items in your cart are unavailable or exceed stock.</p>
                <?php endif; ?>
                    <hr>
                    <?php
                        $total=0;
                        $selQuery="SELECT c.cart_quantity, p.product_price 
                                    FROM tbl_cart c 
                                    JOIN tbl_products p ON c.product_id = p.product_id 
                                    WHERE c.user_id = $user_id AND cart_status=1";
                        $data=$conn->query($selQuery);
                        while($row=$data->fetch_assoc())
                        {
                            $total+=$row['product_price']*$row['cart_quantity'] ;
                        }
                       
                    ?>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong id="cart-total">₹<?php echo number_format((float)$total,2); ?></strong>
                    </div>
                    <?php
                    if ($total > 0 && !$outOfStock) {
                     ?>
                    <a class="btn btn-primary w-100" href="checkout.php">Proceed to Checkout</a>
                        <?php
                    } else {
                        ?>
                        <button class="btn btn-primary w-100" disabled>
                        <?php echo ($outOfStock) ? "Some items out of stock" : "Proceed to Checkout"; ?>
                         </button>
                        <?php
                    }
                    ?>
                   
                </div>
            </div>
            <!-- Promo Code -->
        </div>
    </div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<script>
function updateQuantity(cartId, action) {
    $.get(`../Assets/AjaxPages/${action}_quantity.php?cart_id=${cartId}`, function(data) {
        const res = JSON.parse(data);

        if (res.status === 'error') {
            alert(res.message || "Something went wrong.");
            return;
        }

        if (res.removed) {
            location.reload(); 
        } else {
            if (res.quantity !== undefined) {
                $(`#qty-${cartId}`).val(res.quantity); 
            }
            if (res.cart_total !== undefined) {
                $(`#cart-total`).text(`₹${res.cart_total.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })}`);
            }
        }
    }).fail(function() {
        alert("An error occurred while updating the cart.");
    });
}

</script>

<script src="../Assets/JQ/jQuery.js"></script> 
<script >
function deletecart(did)
{

	$.ajax({
	  url:"../Assets/AjaxPages/delete_cart.php?did="+did,
	  success: function() {
        alert("Item deleted")
        location.reload();
        },
        error: function(xhr, status, error) {
        console.error("AJAX error:", error); 
        alert("Failed to delete item. Please try again.");
    }
    
    });
}

</script>
<?php  include("../Assets/Template/Guest/footer.php");?>
</html>