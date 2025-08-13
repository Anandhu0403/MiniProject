<?php include("../Assets/Connection/Connection.php") ?>
<?php session_start();
include("../Assets/Template/Admin/header.php");
?>
<body>
<?php
	session_start();
	echo $_SESSION["aname"];
?>
<br />
<div class="container-fluid">
  
<a href="MyProfile.php">MY Profile</a>
<a href="../Admin/User.php">User List</a>
<a href="../Admin/SellerList.php">SellerList</a>
        <a href="../Admin/AcceptedSellers.php">Accepted List</a>
          <a href="../Admin/RejectedSellers.php">Rejected List</a>
        <a href="../Admin/Place.php">Add Place</a>
         <a href="../Admin/District.php">Add District</a>
         <a href="../Admin/Category.php">Add Category</a>
          <a href="../Admin/SubCategory.php"> SubCategory</a>
            <a href="../Admin/Brand.php"> Brand</a>
  <a href="../Logout.php">Logout</a>
</div>
</body>
</html>