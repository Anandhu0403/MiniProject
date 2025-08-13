<?php
session_start();
include("../Connection/Connection.php");

$cart_id = $_GET['cart_id'];
$cart_sum=0;
$result = mysqli_query($conn, "SELECT cart_quantity FROM tbl_cart WHERE cart_id = $cart_id");
$row = mysqli_fetch_assoc($result);
$quantity = $row['cart_quantity'];

if ($quantity > 1) {
    $query = "UPDATE tbl_cart SET cart_quantity = cart_quantity - 1 WHERE cart_id = $cart_id";
    mysqli_query($conn, $query);

    $result = mysqli_query($conn, "SELECT cart_quantity FROM tbl_cart WHERE cart_id = $cart_id");
    $qty = mysqli_fetch_assoc($result);
    $cart_sum_query="select * from tbl_cart c inner join tbl_products p on p.product_id=c.product_id where c.user_id='".$_SESSION['uid']."'";
    $data=mysqli_query($conn, $cart_sum_query);
    while($row = mysqli_fetch_assoc($data)){
        $cart_sum+=$row['product_price']*$row['cart_quantity'];
    }
   
    echo json_encode(['quantity' => $qty['cart_quantity'],'cart_total'=>$cart_sum]);
} else {
    // Optional: Delete if quantity is 1 and user clicks decrease
    mysqli_query($conn, "DELETE FROM tbl_cart WHERE cart_id = $cart_id");
    echo json_encode(['removed' => true]);
}
?>
