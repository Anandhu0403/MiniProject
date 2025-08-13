<?php 
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");

if (isset($_POST['btn_submit'])) {
    $hid = $_POST['txtHiiden'];
    $name = $_POST['txt_coupon'];
    $discount = $_POST['txt_discount'];
    $validfrom = $_POST['txtCouponValidFrom'];
    $validto = $_POST['txtCouponValidTo'];

    if ($hid == "") {
        $insertQuery = "INSERT INTO tbl_coupon(coupon_code, discount_percentage, valid_from, valid_to) 
                        VALUES('$name', '$discount', '$validfrom', '$validto')";
        if ($conn->query($insertQuery)) {
            echo "<script>alert('Inserted'); window.location='AddCoupon.php';</script>";
        }
    } else {
        $updateQuery = "UPDATE tbl_coupon 
                        SET coupon_code='$name', discount_percentage='$discount' 
                        WHERE coupon_id='$hid'";
        if ($conn->query($updateQuery)) {
            echo "<script>alert('Updated'); window.location='AddCoupon.php';</script>";
        }
    }
}

$coupon_id = $coupon_code = $coupon_discount = "";

if (isset($_GET['eid'])) {
    $selectBrand = "SELECT * FROM tbl_coupon WHERE coupon_id = '" . $_GET["eid"] . "'";
    $data_Cat = $conn->query($selectBrand);
    if ($row = $data_Cat->fetch_assoc()) {
        $coupon_id = $row['coupon_id'];
        $coupon_code = $row['coupon_code'];
        $coupon_discount = $row['discount_percentage'];
    }
}

if (isset($_GET["did"])) {
    $deleteQuery = "DELETE FROM tbl_coupon WHERE coupon_id = '" . $_GET["did"] . "'";
    if ($conn->query($deleteQuery)) {
        echo "<script>alert('Deleted'); window.location='AddCoupon.php';</script>";
    }
}
?>


<div class="container-fluid">

    <!-- Add Coupon Form -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Coupon</h4>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="txtHiiden" value="<?php echo $coupon_id ?>">

                <div class="mb-3">
                    <label for="txt_coupon" class="form-label">Coupon Name</label>
                    <input type="text" class="form-control" name="txt_coupon" id="txt_coupon" value="<?php echo $coupon_code ?>">
                </div>

                <div class="mb-3">
                    <label for="txt_discount" class="form-label">Discount Percentage</label>
                    <input type="text" class="form-control" name="txt_discount" id="txt_discount" value="<?php echo $coupon_discount ?>">
                </div>

                <div class="mb-3">
                    <label for="txtCouponValidFrom" class="form-label">Valid From</label>
                    <input type="date" class="form-control" name="txtCouponValidFrom" id="txtCouponValidFrom">
                </div>

                <div class="mb-3">
                    <label for="txtCouponValidTo" class="form-label">Valid To</label>
                    <input type="date" class="form-control" name="txtCouponValidTo" id="txtCouponValidTo">
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
                    <button type="reset" name="btn_reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Coupon List -->
    <h4 class="mb-3">Coupon List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>S.I NO</th>
                    <th>Coupon Name</th>
                    <th>Discount (%)</th>
                    <th>Valid From</th>
                    <th>Valid To</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 0;
                $select = "SELECT * FROM tbl_coupon";
                $data = $conn->query($select);
                while ($row = $data->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $row["coupon_code"] ?></td>
                    <td><?php echo $row["discount_percentage"] ?></td>
                    <td><?php echo $row["valid_from"] ?></td>
                    <td><?php echo $row["valid_to"] ?></td>
                    <td>
                        <a href="AddCoupon.php?eid=<?php echo $row['coupon_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="AddCoupon.php?did=<?php echo $row['coupon_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this coupon?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>



