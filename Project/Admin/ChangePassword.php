<?php
	
	include("../Assets/Connection/Connection.php");
	session_start();
include("../Assets/Template/Admin/header.php");
	
	$selQuery="select admin_password from tbl_admin where admin_id='".$_SESSION['aid']."'";
	$data=$conn->query($selQuery);
	if($row=$data->fetch_assoc())
	{
		$pass=$row['admin_password'];
	}
	if(isset($_POST['btn_submit']))
	{
		$currpass=$_POST['txt_curr_pass'];
		$newpass=$_POST['txt_new_pass'];
		$confirmpass=$_POST['txt_confirm_pass'];
		if($pass==$currpass)
		{
			if($newpass==$confirmpass)
			{
				$updateQry="update tbl_admin set admin_password='".$newpass."' where admin_id='".$_SESSION['aid']."'";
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


  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h2 class="text-center mb-4">Change Password | Admin</h2>
        <form id="form1" name="form1" method="post" action="">
          <div class="mb-3">
            <label for="txt_curr_pass" class="form-label">Current Password</label>
            <input type="password" name="txt_curr_pass" id="txt_curr_pass" class="form-control" required />
          </div>

          <div class="mb-3">
            <label for="txt_new_pass" class="form-label">New Password</label>
            <input type="password" name="txt_new_pass" id="txt_new_pass" class="form-control" required />
          </div>

          <div class="mb-3">
            <label for="txt_confirm_pass" class="form-label">Confirm Password</label>
            <input type="password" name="txt_confirm_pass" id="txt_confirm_pass" class="form-control" required />
          </div>

          <div class="d-flex justify-content-between">
            <input type="submit" name="btn_submit" id="btn_submit" value="Change Password" class="btn btn-primary" />
            <input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="btn btn-secondary" />
          </div>
        </form>
      </div>
    </div>
  </div>
