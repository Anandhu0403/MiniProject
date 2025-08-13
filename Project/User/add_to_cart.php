<?php 
session_start();
include("../Assets/Connection/Connection.php");

if(!isset($_SESSION["uid"])){
    ?>
    <script>
        alert("Please Login First ");
        window.location="../Guest/Login.php";
    </script>
    <?php
}
$user_id=$_SESSION["uid"];
$product_id=$_POST["product_id"];
$bookingQuery="select * from tbl_booking where user_id=$user_id and booking_status=0";
$bookingResult = mysqli_query($conn, $bookingQuery); 
if(mysqli_num_rows($bookingResult) > 0){
    $data=$conn->query($bookingQuery);
    while($row=$data->fetch_assoc()){
        $booking_id=$row["booking_id"];
    }
}
else{
    $insertQuery="insert into tbl_booking(user_id,booking_grandtotal,booking_status,booking_date) VALUES('".$user_id."',0,0,CURDATE()) ";
    $data=$conn->query($insertQuery);
    $booking_id = mysqli_insert_id($conn);

}

$checkCart="select * from tbl_cart where booking_id=$booking_id AND product_id=$product_id";
$CartResult=mysqli_query($conn, $checkCart); 
if(mysqli_num_rows($CartResult) > 0){
    
    echo "<script>;window.location='../User/Cart.php';</script>";

}
else{
    $insertQry="insert into tbl_cart(user_id, product_id, booking_id, cart_date, cart_status) VALUES($user_id, $product_id, $booking_id, CURDATE(),1)";
    if($row=$conn->query($insertQry)){
        echo"<script> window.location='../User/Cart.php';</script>";
    }
}





?>