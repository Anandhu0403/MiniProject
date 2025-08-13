<?php
session_start();
if(!isset($_SESSION['uid'])){
  header("location:../Guest/Login.php");
}
include("../Assets/Template/Guest/header.php");

include("../Assets/Connection/Connection.php");

?>
<head>
<title>My Profile</title>
</head>

<body>
<div align="center">
<h1 class="text-center my-4">My Profile</h1>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <?php 
        $selectQuery = "SELECT * FROM tbl_user u 
                        INNER JOIN tbl_place p ON u.user_place_id = p.place_id 
                        INNER JOIN tbl_district d ON d.district_id = p.district_id  
                        WHERE u.user_id = '".$_SESSION['uid']."'";
        $data = $conn->query($selectQuery);
        if ($row = $data->fetch_assoc()) {
      ?>

      <div class="card shadow-lg">
        <div class="card-header text-center bg-success text-white">
          <h4 class="mb-0">User Details</h4>
        </div>
        <div class="card-body">

          <div class="text-center mb-4">
            <img src="../Assets/Files/User/<?php echo $row['user_photo'] ?>" 
                 alt="Profile Picture" class="rounded-circle border" 
                 width="120" height="120">
          </div>

          <table class="table table-bordered">
            <tr>
              <th>Name</th>
              <td><?php echo $row['user_name'] ?></td>
            </tr>
            <tr>
              <th>Email</th>
              <td><?php echo $row['user_email'] ?></td>
            </tr>
            <tr>
              <th>Contact</th>
              <td><?php echo $row['user_contact'] ?></td>
            </tr>
            <tr>
              <th>Address</th>
              <td><?php echo $row['user_address'] ?></td>
            </tr>
            <tr>
              <th>District</th>
              <td><?php echo $row['district_name'] ?></td>
            </tr>
            <tr>
              <th>Place</th>
              <td><?php echo $row['place_name'] ?></td>
            </tr>
            <tr>
              <th>Pincode</th>
              <td><?php echo $row['user_pincode'] ?></td>
            </tr>
          </table>

          <div class="d-flex justify-content-between mt-4">
            <a href="../User/EditProfile.php" class="btn btn-outline-primary w-50 me-2">Edit Profile</a>
            <a href="Changepassword.php" class="btn btn-outline-danger w-50 ms-2">Change Password</a>
          </div>

        </div>
      </div>

      <?php } ?>

    </div>
  </div>
</div>

</div>
</body>
<?php  include("../Assets/Template/Guest/footer.php");?>
</html>