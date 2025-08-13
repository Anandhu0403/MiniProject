<?php
session_start();
include("../Assets/Template/Seller/header.php"); 
include("../Assets/Connection/Connection.php");

$selQuery = "SELECT seller_password FROM tbl_seller WHERE seller_id='" . $_SESSION['sid'] . "'";
$data = $conn->query($selQuery);
if ($row = $data->fetch_assoc()) {
    $pass = $row['seller_password'];
}

if (isset($_POST['btn_submit'])) {
    $currpass = $_POST['txt_curr_pass'];
    $newpass = $_POST['txt_new_pass'];
    $confirmpass = $_POST['txt_confirm_pass'];

    if ($pass == $currpass) {
        if ($newpass == $confirmpass) {
            $updateQry = "UPDATE tbl_seller SET seller_password='$newpass' WHERE seller_id='" . $_SESSION['sid'] . "'";
            if ($conn->query($updateQry)) {
                echo "<script>alert('Password updated successfully');</script>";
            }
        } else {
            echo "<script>alert('New passwords do not match');</script>";
        }
    } else {
        echo "<script>alert('Current password is incorrect');</script>";
    }
}
?>



<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow p-4">
                <h4 class="text-center mb-4">Change Password</h4>
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="txt_curr_pass" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="txt_curr_pass" name="txt_curr_pass" required>
                    </div>
                    <div class="mb-3">
                        <label for="txt_new_pass" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="txt_new_pass" name="txt_new_pass" required>
                    </div>
                    <div class="mb-3">
                        <label for="txt_confirm_pass" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="txt_confirm_pass" name="txt_confirm_pass" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="btn_submit" class="btn btn-primary">Change Password</button>
                        <button type="reset" class="btn btn-secondary">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
