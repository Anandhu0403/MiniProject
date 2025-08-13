<?php

include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$updateQry="update tbl_admin set admin_name='".$name."',admin_email='".$email."' where admin_id='".$_SESSION['aid']."'";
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
  <h1 class="text-center mb-4">Edit Profile | Admin</h1>
  <form id="form1" name="form1" method="post" action="" class="w-50 mx-auto border rounded p-4 shadow-sm bg-light">
    <?php 
      $selectQuery = "SELECT * FROM tbl_admin WHERE admin_id = '" . $_SESSION['aid'] . "'";
      $data = $conn->query($selectQuery);
      if ($row = $data->fetch_assoc()) {
    ?>

    <div class="mb-3">
      <label for="txt_name" class="form-label">Name</label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $row['admin_name'] ?>" class="form-control" required />
    </div>

    <div class="mb-3">
      <label for="txt_email" class="form-label">Email</label>
      <input type="email" name="txt_email" id="txt_email" value="<?php echo $row['admin_email'] ?>" class="form-control" required />
    </div>

    <div class="text-center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Update Profile" class="btn btn-primary me-2" />
      <input type="reset" name="btn_change_pass" id="btn_change_pass" value="Clear" class="btn btn-secondary" />
    </div>

    <?php } ?>
  </form>
</div>

