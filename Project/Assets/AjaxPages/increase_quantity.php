<?php
session_start();
include("../Connection/Connection.php");
$cart_id = $_GET['cart_id'];
$selproduct="select product_id,cart_quantity from tbl_cart where cart_id=$cart_id";
$proddata=$conn->query($selproduct);
$row=$proddata->fetch_assoc();
$product_id=$row['product_id'];
$cartQuanity=$row['cart_quantity'];
$selStock="select * from tbl_stock where product_id='$product_id' ";
$stockdata=$conn->query($selStock);
$stockrow=$stockdata->fetch_assoc();
if (!$stockrow) {
    echo json_encode(['status' => 'error', 'message' => 'Item Out of stock']);
    exit;
}
$stockamout=isset($stockrow['stock_quantity']) ? (int)$stockrow['stock_quantity'] : 0;
$cart_sum=0;

if($stockamout>$cartQuanity){
    $query = "UPDATE tbl_cart SET cart_quantity = cart_quantity + 1 WHERE cart_id = $cart_id";
    mysqli_query($conn, $query);
}
else{
            echo json_encode(['status' => 'error', 'message' => 'Item Out of stock']);
            exit;
    
}
$qty_result = mysqli_query($conn, "SELECT cart_quantity FROM tbl_cart WHERE cart_id = $cart_id");
$qty_row = mysqli_fetch_assoc($qty_result);
$cart_sum_query="select * from tbl_cart c inner join tbl_products p on p.product_id=c.product_id where c.user_id='".$_SESSION['uid']."'";
$data=mysqli_query($conn, $cart_sum_query);
while($row = mysqli_fetch_assoc($data)){
    $cart_sum+=$row['product_price']*$row['cart_quantity'];
}
echo json_encode(['quantity' => $qty_row['cart_quantity'],'cart_total'=>$cart_sum]);
?>
