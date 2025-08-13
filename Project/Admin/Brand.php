<?php 
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");

if (isset($_POST['btn_submit'])) {
    $brand = $_POST['txt_brand'];
    $hid = $_POST['txtHiiden'];

    if ($hid == "") {
        $insertQuery = "INSERT INTO tbl_brand(brand_name) VALUES('$brand')";
        if ($conn->query($insertQuery)) {
            echo "<script>alert('Inserted'); window.location='Brand.php';</script>";
        }
    } else {
        $updateQuery = "UPDATE tbl_brand SET brand_name='$brand' WHERE brand_id='$hid'";
        if ($conn->query($updateQuery)) {
            echo "<script>alert('Updated'); window.location='Brand.php';</script>";
        }
    }
}

$brand_id = $brand_name = "";

if (isset($_GET['eid'])) {
    $selectBrand = "SELECT * FROM tbl_brand WHERE brand_id = '" . $_GET["eid"] . "'";
    $data_Cat = $conn->query($selectBrand);
    if ($row = $data_Cat->fetch_assoc()) {
        $brand_id = $row['brand_id'];
        $brand_name = $row['brand_name'];
    }
}

if (isset($_GET["did"])) {
    $deleteQuery = "DELETE FROM tbl_brand WHERE brand_id = '" . $_GET["did"] . "'";
    if ($conn->query($deleteQuery)) {
        echo "<script>alert('Deleted'); window.location='Brand.php';</script>";
    }
}
?>


<div class="container-fluid">

    <!-- Brand Form -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Brand</h4>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="txtHiiden" value="<?php echo $brand_id ?>">

                <div class="mb-3">
                    <label for="txt_brand" class="form-label">Brand Name</label>
                    <input type="text" class="form-control" name="txt_brand" id="txt_brand" value="<?php echo $brand_name ?>" required>
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
                    <button type="reset" name="btn_reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Brand List -->
    <h4 class="mb-3">Brand List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>S.I NO</th>
                    <th>Brand Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 0;
                $select = "SELECT * FROM tbl_brand";
                $data = $conn->query($select);
                while ($row = $data->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $row["brand_name"] ?></td>
                    <td>
                        <a href="Brand.php?eid=<?php echo $row['brand_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="Brand.php?did=<?php echo $row['brand_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this brand?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>


