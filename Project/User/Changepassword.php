<?php
session_start();
  include("../Assets/Template/Guest/header.php");
	
	include("../Assets/Connection/Connection.php");
	
	$selQuery="select user_password from tbl_user where user_id='".$_SESSION['uid']."'";
	$data=$conn->query($selQuery);
	$row=$data->fetch_assoc();
	$pass=$row['user_password'];
	
	if(isset($_POST['btn_submit']))
	{
		$currpass=$_POST['txt_curr_pass'];
		$newpass=$_POST['txt_new_pass'];
		$confirmpass=$_POST['txt_confirm_pass'];
		if($pass==$currpass)
		{
			if($newpass==$confirmpass)
			{
				$updateQry="update tbl_user set user_password='".$newpass."' where user_id='".$_SESSION['uid']."'";
				if($conn->query($updateQry))
				{
					?>
                    <script>
					 alert('updated');
					 window.location="HomePage.php";
					</script>	
                    <?php
				}
			}
			else
			{
				echo "passwords are not matching";
			}
		}
		else
		{
			echo "Password Is wrong";
		}	
	}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
</head>

<body>
<div align="center">
<h1 class="text-center my-4">Change Password</h1>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <form id="form1" name="form1" method="post" action="" class="card shadow-lg p-4">

        <div class="mb-3">
          <label for="txt_curr_pass" class="form-label">Current Password</label>
          <input type="password" class="form-control" name="txt_curr_pass" id="txt_curr_pass" required>
        </div>

        <div class="mb-3">
          <label for="txt_new_pass" class="form-label">New Password</label>
          <input type="password" class="form-control" name="txt_new_pass" id="txt_new_pass" required>
        </div>

        <div class="mb-3">
          <label for="txt_confirm_pass" class="form-label">Confirm Password</label>
          <input type="password" class="form-control" name="txt_confirm_pass" id="txt_confirm_pass" required>
        </div>

        <div class="d-flex justify-content-between">
          <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary w-50 me-2">Change Password</button>
          <button type="reset" name="btn_clear" id="btn_clear" class="btn btn-secondary w-50 ms-2">Clear</button>
        </div>

      </form>

    </div>
  </div>
</div>

</div>

</body>
<?php  include("../Assets/Template/Guest/footer.php");?>
</html>