<?php 

include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MyProfile|Admin</title>
</head>

<body>
<div class="container-fluid">
  <h1 class="text-center mb-4">My Profile | Admin</h1>
  <form id="form1" name="form1" method="post" action="">
    <?php
      $selQuery = "SELECT * FROM tbl_admin WHERE admin_id='" . $_SESSION['aid'] . "'";
      $data = $conn->query($selQuery);
      if ($row = $data->fetch_assoc()) {
    ?>

    <table class="table table-bordered w-50 mx-auto">
      <tr>
        <th>Name</th>
        <td><?php echo $row['admin_name'] ?></td>
      </tr>
      <tr>
        <th>Email</th>
        <td><?php echo $row['admin_email'] ?></td>
      </tr>
      <tr>
        <td colspan="2" class="text-center">
          <a href="../Admin/EditProfile.php" class="btn btn-primary me-2">Edit Profile</a>
          <a href="../Admin/ChangePassword.php" class="btn btn-secondary">Change Password</a>
        </td>
      </tr>
    </table>

    <?php } ?>
  </form>
</div>

</body>
</html>