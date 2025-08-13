<?php
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $pass = $_POST['txt_password'];
    $hid = $_POST["txtHiiden"];

    if ($hid == "") {
        $insertQuery = "INSERT INTO tbl_admin(admin_name, admin_email, admin_password) 
                        VALUES ('$name', '$email', '$pass')";
        if ($conn->query($insertQuery)) {
            echo "<script>alert('Inserted'); window.location='AdminRegistration.php';</script>";
        }
    } else {
        $updateQuery = "UPDATE tbl_admin SET admin_name='$name', admin_email='$email', admin_password='$pass' 
                        WHERE admin_id='$hid'";
        if ($conn->query($updateQuery)) {
            echo "<script>alert('Updated'); window.location='AdminRegistration.php';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delete = "DELETE FROM tbl_admin WHERE admin_id='" . $_GET['did'] . "'";
    if ($conn->query($delete)) {
        echo "<script>alert('Deleted'); window.location='AdminRegistration.php';</script>";
    }
}

$admin_id = $admin_email = $admin_name = $admin_password = "";
if (isset($_GET["eid"])) {
    $selectAdmin = "SELECT * FROM tbl_admin WHERE admin_id='" . $_GET["eid"] . "'";
    $data_admin = $conn->query($selectAdmin);
    if ($row = $data_admin->fetch_assoc()) {
        $admin_id = $row['admin_id'];
        $admin_name = $row['admin_name'];
        $admin_email = $row['admin_email'];
        $admin_password = $row['admin_password'];
    }
}
?>

<div class="container-fluid">
    <!-- Form -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Admin Registration</h4>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="txtHiiden" value="<?php echo $admin_id ?>" />
                
                <div class="mb-3">
                    <label for="txt_name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo $admin_name ?>" required>
                </div>

                <div class="mb-3">
                    <label for="txt_email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="txt_email" id="txt_email" value="<?php echo $admin_email ?>" required>
                </div>

                <div class="mb-3">
                    <label for="txt_password" class="form-label">Password</label>
                    <input type="text" class="form-control" name="txt_password" id="txt_password" value="<?php echo $admin_password ?>" required>
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
                    <button type="reset" name="btn_reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin List -->
    <h4 class="mb-3">Admin List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>S.I NO</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 0;
                $select = "SELECT * FROM tbl_admin";
                $data = $conn->query($select);
                while ($row = $data->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $row['admin_name'] ?></td>
                    <td><?php echo $row['admin_email'] ?></td>
                    <td><?php echo $row['admin_password'] ?></td>
                    <td>
                        <a href="AdminRegistration.php?eid=<?php echo $row['admin_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="AdminRegistration.php?did=<?php echo $row['admin_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this admin?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
