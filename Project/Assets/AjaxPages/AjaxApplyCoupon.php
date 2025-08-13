<?php

session_start();
include("../Connection/Connection.php");

header('Content-Type: application/json');

if (!isset($_SESSION['uid'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['uid'];


$checkOrderQuery = "SELECT 1 FROM tbl_orderdetails WHERE user_id = $user_id AND payment_status = 'Completed' LIMIT 1";
$data = $conn->query($checkOrderQuery);
if ($data && $data->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Coupon available only for new users']);
    exit;
}


$code = $_POST['coupon_code'] ?? '';
$code = mysqli_real_escape_string($conn, $code);

$couponQuery = "SELECT * FROM tbl_coupon 
                WHERE coupon_code = '$code'
                AND is_active = 'True'
                AND valid_from <= NOW() 
                AND valid_to >= NOW()
                LIMIT 1";

$Coupondata = $conn->query($couponQuery);

if ($Coupondata && $Couponrow = $Coupondata->fetch_assoc()) {

    $bookingQuery = "SELECT * FROM tbl_booking WHERE user_id = $user_id AND booking_status = 0 LIMIT 1";
    $Bookingdata = $conn->query($bookingQuery);
    $Bookingrow = $Bookingdata->fetch_assoc();

    if (!$Bookingrow) {
        echo json_encode(['status' => 'error', 'message' => 'No active booking found']);
        exit;
    }

    $booking_id = $Bookingrow['booking_id'];

  
    $cartQuery = "SELECT c.cart_quantity, p.product_price 
                  FROM tbl_cart c 
                  JOIN tbl_products p ON c.product_id = p.product_id 
                  WHERE c.user_id = $user_id AND c.cart_status = 1";

    $Cartdata = $conn->query($cartQuery);
    $total = 0;
    while ($Cartrow = $Cartdata->fetch_assoc()) {
        $total += $Cartrow['product_price'] * $Cartrow['cart_quantity'];
    }

    $discount = ($total * floatval($Couponrow['discount_percentage'])) / 100;
    $tax = 20;
    $shipping = 10;
    $grand_total = $total + $tax + $shipping - $discount;

    
    $updateBooking = "UPDATE tbl_booking SET booking_grandtotal = $grand_total WHERE booking_id = $booking_id";
    $conn->query($updateBooking);

    echo json_encode([
        'status' => 'success',
        'code' => $Couponrow['coupon_code'],
        'discount' => round($discount, 2),
        'grand_total' => round($grand_total, 2)
    ]);
    exit;
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired coupon']);
    exit;
}

?>