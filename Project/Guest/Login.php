<?php
ini_set('display_errors', 1);
session_start();
ob_start(); 
include("../Assets/Template/Guest/header.php");
include("../Assets/Connection/Connection.php");


 if(isset($_POST['btn_submit']))
 {
		$email=$_POST['txt_email'];
		$password=$_POST['txt_password'];
		
		$selectUser= "select * from tbl_user where user_email = '".$email."' and user_password = '".$password."'";
		$selectSeller="select * from tbl_seller where seller_email='".$email."' and seller_password='".$password."'";
		$selectAdmin="select * from tbl_admin where admin_email = '".$email."' and admin_password = '".$password."'";

		$result1 = $conn -> query($selectUser);
		$result2 = $conn -> query($selectSeller);
		$result3 = $conn -> query($selectAdmin);
		if($dataUser = $result1 -> fetch_assoc())
		{
			$_SESSION["uid"] = $dataUser["user_id"];
			$_SESSION["uname"] = $dataUser["user_name"];
			header("Location:../User/HomePage.php");
		}
		
		else if($dataSeller = $result2 -> fetch_assoc())
		{
			
			if($dataSeller["seller_status"]==1)
			{
				$_SESSION["sid"] = $dataSeller["seller_id"];
				$_SESSION["sname"] = $dataSeller["seller_name"];
				header("Location:../Seller/HomePage.php");
				
			}
			else
			{
				echo "Account not verified or banned Contact admin";
			}
			
			
		}
		else if($dataAdmin = $result3 -> fetch_assoc())
		{
			$_SESSION["aid"] = $dataAdmin["admin_id"];
			$_SESSION["aname"] = $dataAdmin["admin_name"];
			header("Location:../Admin/HomePage.php");
		}
		else
		{
			 echo "Invalid Login";
			
		}
		
 }
 
?>


<body>
<div align="center">
	
<div class="container mt-2 mb-1">
	<div class="card p-3 bg-light" style="max-width:600px">
		<h1 class="mb-4 mt-4">Login</h1>
		<form method="post" enctype="multipart/form-data">
  <!-- Email input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input type="email" class="form-control"  name="txt_email" id="txt_email" placeholder="Enter Email" required/>
    <label class="form-label" for="txt_email">Email address</label>
  </div>

  <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input type="password" name="txt_password" id="txt_password" class="form-control" placeholder="Enter Password" required />
    <label class="form-label" for="txt_password">Password</label>
  </div>

  <!-- 2 column grid layout for inline styling -->
  <div class="row mb-4">
    <div class="col d-flex justify-content-center">
      <!-- Checkbox -->
    
    </div>

    <div class="col">
      <!-- Simple link -->
      <a href="#!">Forgot password?</a>
    </div>
  </div>

  <!-- Submit button --> 
  <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4"  name="btn_submit" id="btn_submit">Sign in</button>

  <!-- Register buttons -->
  <div class="text-center">
    <p>Not a member? <a href="UserRegistration.php">Register</a></p>
    <p>Are You a Seller?<a href="SellerRegistration.php">Register here</a></p>
   
  </div>
</form>

	</div>

</div>
</body>
</html>
<?php  
include("../Assets/Template/Guest/footer.php");
ob_end_flush();
?>