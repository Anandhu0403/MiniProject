<?php
session_start();
include("../Assets/Template/Seller/header.php");
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
   $pincode=$_POST['txt_pincode'];
	$updateQry="update tbl_seller set seller_name='".$name."',seller_email='".$email."',seller_pincode='".$pincode."',seller_contact='".$contact."',seller_address='".$address."' where seller_id='".$_SESSION['sid']."'";
	if($conn->query($updateQry))
	{
		?>
        <script>
			alert('Updated');
			window.location="HomePage.php";
		</script>
        <?php
	}
	
}
?>



<div class="container-fluid">
  <h2 class="text-center mb-4">Edit Profile | Seller</h2>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <form method="post" action="">
        <?php 
          $selectQuery="SELECT * FROM tbl_seller s WHERE s.seller_id = '".$_SESSION['sid']."'";
          $data = $conn->query($selectQuery);
          if($row = $data->fetch_assoc()) {
        ?>
        <div class="card shadow rounded-4 p-4">
          <div class="text-center mb-3">
            <img src="../Assets/Files/User/<?php echo $row['seller_photo'] ?>" class="rounded-circle" width="120" height="120" />
          </div>

          <div class="mb-3">
            <label for="txt_name" class="form-label">Name</label>
            <input type="text" name="txt_name" id="txt_name" class="form-control" value="<?php echo $row['seller_name'] ?>" required />
          </div>

          <div class="mb-3">
            <label for="txt_email" class="form-label">Email</label>
            <input type="email" name="txt_email" id="txt_email" class="form-control" value="<?php echo $row['seller_email'] ?>" required />
          </div>

          <div class="mb-3">
            <label for="txt_contact" class="form-label">Contact</label>
            <input type="text" name="txt_contact" id="txt_contact" class="form-control" value="<?php echo $row['seller_contact'] ?>" required />
          </div>

          <div class="mb-3">
            <label for="txt_address" class="form-label">Address</label>
            <textarea name="txt_address" id="txt_address" rows="4" class="form-control" required><?php echo $row['seller_address'] ?></textarea>
          </div>

          <div class="mb-4">
            <label for="txt_pincode" class="form-label">Pincode</label>
            <input type="text" name="txt_pincode" id="txt_pincode" class="form-control" value="<?php echo $row['seller_pincode'] ?>" required />
          </div>

          <div class="text-center">
            <button type="submit" name="btn_submit" class="btn btn-primary me-2">Update Profile</button>
            <button type="reset" class="btn btn-secondary">Clear</button>
          </div>
        </div>
        <?php } ?>
      </form>
    </div>
  </div>
</div>

