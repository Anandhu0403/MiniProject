<?php 
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");
?>
<style>
  <style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 20px;
  }

  h1 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 28px;
    color: #333;
  }

  .profile-container {
    max-width: 90%;
    margin: auto;
    overflow-x: auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }

  table {
    width: 100%;
    min-width: 600px;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  table td {
    padding: 12px 16px;
    border: 1px solid #ddd;
  }

  table tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  img {
    border-radius: 8px;
    margin-top: 10px;
  }

  .actions a {
    display: inline-block;
    margin: 0 10px;
    text-decoration: none;
    color: #fff;
    background-color: #007BFF;
    padding: 8px 16px;
    border-radius: 6px;
    transition: background-color 0.2s ease-in-out;
  }

  .actions a:hover {
    background-color: #0056b3;
  }
</style>
<div class="container-fluid">
<div align="center">

<form id="form1" name="form1" method="post" action="">
<?php
	$selQuery="select * from tbl_seller s inner join tbl_place p ON s.seller_place_id=p.place_id inner join tbl_district d ON d.district_id = p.district_id where s.seller_id='".$_SESSION['sid']."'";
	$data=$conn->query($selQuery);
	if($row=$data->fetch_assoc())
	{

?>



<div class="profile-container">
  <h1>Seller Profile</h1>
  <form id="form1" name="form1" method="post" action="">
    <?php
      $selQuery="select * from tbl_seller s 
                inner join tbl_place p ON s.seller_place_id=p.place_id 
                inner join tbl_district d ON d.district_id = p.district_id 
                where s.seller_id='".$_SESSION['sid']."'";
      $data=$conn->query($selQuery);
      if($row=$data->fetch_assoc())
      {
    ?>
    <table>
      <tr>
        <td colspan="2" align="center">
          <img src="../Assets/Files/User/<?php echo $row['seller_photo'] ?>" width="100" height="100"/>
        </td>
      </tr>
      <tr><td>Name</td><td><?php echo $row['seller_name'] ?></td></tr>
      <tr><td>Email</td><td><?php echo $row['seller_email'] ?></td></tr>
      <tr><td>Contact</td><td><?php echo $row['seller_contact'] ?></td></tr>
      <tr><td>Address</td><td><?php echo $row['seller_address'] ?></td></tr>
      <tr><td>District</td><td><?php echo $row['district_name'] ?></td></tr>
      <tr><td>Place</td><td><?php echo $row['place_name'] ?></td></tr>
      <tr><td>Pincode</td><td><?php echo $row['seller_pincode'] ?></td></tr>
      <tr>
        <td colspan="2" align="center" class="actions">
          <a href="../Seller/EditProfile.php">Edit Profile</a>
          <a href="../Seller/ChangePassword.php">Change Password</a>
        </td>
      </tr>
    </table>
    <?php } ?>
  </form>
</div>
</div>

  <?php
	}
  ?>
</form>

</div>

