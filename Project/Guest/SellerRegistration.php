<?php 
include("../Assets/Template/Guest/header.php");
	 include("../Assets/Connection/Connection.php");
	 if(isset($_POST['btn_submit']))
	 {
		$name=$_POST['txt_name'];
		$email=$_POST['txt_email'];
		$contact=$_POST['txt_contact'];
		$address=$_POST['txt_address'];
		$gender=$_POST['radio'];
		$dob=$_POST['txt_date'];
		$place_id=$_POST['sel_place'];
    $pincode=$_POST['txt_pincode'];
		$password=$_POST['txt_password'];
		$password_confirm=$_POST['txt_password_conf'];
		$photo=$_FILES["file_photo"]["name"];
		$temp=$_FILES["file_photo"]["tmp_name"];
		move_uploaded_file($temp,'../Assets/Files/User/'.$photo);
    $selUser="select * from tbl_seller where seller_email='".$email."'";
    $data=$conn->query($selUser);
    if($row=$data->fetch_assoc())
    {
      ?>
      <script>
        alert("Seller already exists");
        window.location="SellerRegistration.php";
      </script>
    <?php
    }
		if($password==$password_confirm)
		{
				$insertQuery="insert into tbl_seller(seller_name, seller_email, seller_contact, seller_address, seller_gender, seller_dob, seller_place_id,seller_pincode, seller_photo, seller_password)
VALUES ('".$name."', '".$email."', '".$contact."', '".$address."', '".$gender."', '".$dob."', '".$place_id."','".$pincode."' ,'".$photo."', '".$password."')";
					if($conn->query($insertQuery))
					{
						?>
                        <script>
							alert("inserted");
							window.location="SellerRegistration.php";
						</script>
                        <?php
					}
		}
		
		
		
	}
?>


<div align="center">
<div class="container py-5 h-100">
    <div class="row justify-content-center align-items-center h-100">
      <div class="col-12 col-lg-9 col-xl-7">
        <div class="card shadow-2-strong card-registration " style="border-radius: 15px;background-color: #f8f9fa;">
          <div class="card-body p-4 p-md-5">
            <h3 class="mb-4 pb-2 pb-md-0 mb-md-5">Seller Registration Form</h3>
            <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">

              <div class="row">
                <div class="col-md-6 mb-4">

                  <div data-mdb-input-init class="form-outline">
                    <input type="text" class="form-control form-control-lg" name="txt_name" id="txt_name" placeholder="Enter full name" pattern="[A-Za-z\s]+" title="Name must contain only letters and spaces." required/>
                    <label class="form-label" for="txt_name">Full Name</label>
                  </div>

                </div>
                <div class="col-md-6 mb-4">

                 <div data-mdb-input-init class="form-outline">
                    <input type="email"name="txt_email" id="txt_email"  class="form-control form-control-lg" placeholder="Enter Email"  pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
       title="Enter a valid email address (e.g., example@domain.com)." required />
                    <label class="form-label" for="txt_email">Email</label>
                  </div>

                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-4 d-flex align-items-center">

                  <div data-mdb-input-init class="form-outline datepicker w-100">
                    <input type="date" class="form-control form-control-lg"name="txt_date" id="txt_date" />
                    <label for="txt_date" class="form-label">DOB</label>
                  </div>

                </div>
                <div class="col-md-6 mb-4">

                  <h6 class="mb-2 pb-1">Gender: </h6>

                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="radio" id="rad_gender2" value="Female" />
                    <label class="form-check-label" for="femaleGender">Female</label>
                  </div>

                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="radio" id="rad_gender" value="Male"  />
                    <label class="form-check-label" for="rad_gender">Male</label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-4 pb-2">

                  <div data-mdb-input-init class="form-outline">
                    <input type="number" name="txt_pincode" id="txt_pincode" class="form-control form-control-lg" placeholder="Enter Pincode"  pattern="\d{6}" title="Pincode must be exactly 6 digits." required/>
                    <label class="form-label" for="txt_pincode">Pincode</label>
                  </div>

                </div>
                <div class="col-md-6 mb-4 pb-2">

                  <div data-mdb-input-init class="form-outline">
                    <input type="number" name="txt_contact" id="txt_contact"  class="form-control form-control-lg" placeholder="Enter Phone number" pattern="\d{10}" title="Contact number must be exactly 10 digits." required/>
                    <label class="form-label" for="txt_contact">Phone Number</label>
                  </div>

                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-4 pb-2">

                  <select class="select form-control-lg form-select" name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
                    <option value="" >--select--</option>
                     <?php
				          $selQuery="select * from tbl_district";
				$data=$conn->query($selQuery);
				while($row=$data->fetch_assoc())
				{
					?>
                    <option value="<?php echo $row['district_id']?>"><?php echo $row['district_name']?></option>
                    <?php
				}
			
			
			?>

                   
                  </select>
                  <label class="form-label select-label">District</label>

                </div>
                <div class="col-md-6 mb-4 pb-2">

                  <select class="select form-control-lg form-select" name="sel_place" id="sel_place" required>
                    <option value="" >--place--</option>
                   
                   
                  </select>
                  <label class="form-label select-label">Place/City</label>

                </div>

              </div>
              <div class="row">
                <div class="col-12">
                  
                    <textarea class="form-control"  name="txt_address" id="txt_address" placeholder="Enter Address" required pattern=".{5,}" title="Address must be at least 5 characters long."></textarea>
                    <label for="txt_address" class="form-label">Address</label>

                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4 pb-2">
                   <div data-mdb-input-init class="form-outline">
                    <input type="password" name="txt_password" id="txt_password"  class="form-control form-control-lg" placeholder="Enter Password" pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}"
       title="Password must be at least 6 characters, including letters and numbers." required/>
                    <label class="form-label" for="txt_password">Password</label>
                  </div>

                </div>
                 <div class="col-md-6 mb-4 pb-2">
                   <div data-mdb-input-init class="form-outline">
                    <input type="password" name="txt_password_conf" id="txt_password_conf" class="form-control form-control-lg" placeholder="Confirm Password" pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}"
       title="Password must be at least 6 characters, including letters and numbers." required />
                    <label class="form-label" for="txt_password_conf">Confirm Password</label>
                  </div>

                </div>

              </div>
              <div class="row">
                <div class="col-12">
               <div data-mdb-input-init class="form-outline">
                  
                     <input type="file" name="file_photo" id="file_photo" class="form-control form-control-lg" required/>
                    <label class="form-label" for="file_photo"> Photo</label>
                  </div>

                </div>

              </div>

              <div class="mt-4 pt-2">
                <input data-mdb-ripple-init class="btn btn-primary btn-lg" type="submit" value="Submit"  name="btn_submit" id="btn_submit" />
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="../Assets/JQ/jQuery.js"></script> 
<script >
function getPlace(did)
{

	$.ajax({
	  url:"../Assets/AjaxPages/Ajaxplace.php?did="+did,
	  success: function(html){
		$("#sel_place").html(html);
	  }
	});
}

</script>
<script>
function checkPasswordMatch(confirmField) {
  const password = document.getElementById('txt_password').value;
  if (confirmField.value !== password) {
    confirmField.setCustomValidity('Passwords do not match.');
  } else {
    confirmField.setCustomValidity('');
  }
}
</script>
<script>

  const today = new Date();

  const year = today.getFullYear() - 18;
  const month = String(today.getMonth() + 1).padStart(2, '0');
  const day = String(today.getDate()).padStart(2, '0');

  const maxDate = `${year}-${month}-${day}`;


  document.getElementById("birthdayDate").setAttribute("max", maxDate);
</script>
<?php  include("../Assets/Template/Guest/footer.php");?>
