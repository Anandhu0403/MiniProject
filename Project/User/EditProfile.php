<?php
session_start();
include("../Assets/Template/Guest/header.php");

include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
  $pincode=$_POST['txt_pincode'];
	$photo=$_FILES["file_photo"]["name"];
	$temp=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/Files/User/'.$photo);
	$updateQry="update tbl_user set user_name='".$name."',user_email='".$email."',user_pincode='".$pincode."',user_contact='".$contact."',user_address='".$address."' ,user_photo='".$photo."' where user_id='".$_SESSION['uid']."'";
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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Edit Profile|User</title>
</head>

<body>
<div align="center">
<h1 class="text-center my-4">Edit Profile</h1>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data" class="card shadow-lg p-4">
        <?php 
          $selectQuery = "SELECT * FROM tbl_user u 
                          INNER JOIN tbl_place p ON u.user_place_id = p.place_id 
                          INNER JOIN tbl_district d ON d.district_id = p.district_id  
                          WHERE u.user_id = '".$_SESSION['uid']."'";
          $data = $conn->query($selectQuery);
          if ($row = $data->fetch_assoc()) {
        ?>

        <div class="text-center mb-4">
          <img src="../Assets/Files/User/<?php echo $row['user_photo'] ?>" 
               alt="Profile Photo" class="rounded-circle border" 
               width="120" height="120">
        </div>

        <div class="mb-3">
          <label for="txt_name" class="form-label">Name</label>
          <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo $row['user_name'] ?>" required>
        </div>

        <div class="mb-3">
          <label for="txt_email" class="form-label">Email</label>
          <input type="email" class="form-control" name="txt_email" id="txt_email" value="<?php echo $row['user_email'] ?>" required>
        </div>

        <div class="mb-3">
          <label for="txt_contact" class="form-label">Contact</label>
          <input type="text" class="form-control" name="txt_contact" id="txt_contact" value="<?php echo $row['user_contact'] ?>" required>
        </div>

        <div class="mb-3">
          <label for="txt_address" class="form-label">Address</label>
          <textarea class="form-control" name="txt_address" id="txt_address" rows="4" required><?php echo $row['user_address'] ?></textarea>
        </div>

        <div class="mb-3">
          <label for="file_photo" class="form-label">Upload New Photo</label>
          <input type="file" class="form-control" name="file_photo" id="file_photo">
        </div>

        <div class="mb-3">
          <label for="txt_pincode" class="form-label">Pincode</label>
          <input type="text" class="form-control" name="txt_pincode" id="txt_pincode" value="<?php echo $row['user_pincode'] ?>" required>
        </div>

        <div class="d-flex justify-content-between">
          <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success w-50 me-2">Update Profile</button>
          <button type="reset" name="btn_change_pass" id="btn_change_pass" class="btn btn-secondary w-50 ms-2">Clear</button>
        </div>

        <?php } ?>
      </form>

    </div>
  </div>
</div>

</div>
</body>
<?php  include("../Assets/Template/Guest/footer.php");?>
</html>