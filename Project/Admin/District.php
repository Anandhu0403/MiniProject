<?php 
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");
if(isset($_POST['btn_submit']))
{
	$district=$_POST['txt_district'];
	$hid=$_POST['txtHiiden'];
	
	if($hid=="")
	{
		$insertQuery = "insert into tbl_district(district_name) values('".$district."')";
		if($conn->query(query: $insertQuery))
		{
		?>
			<script>
			alert("Inserted");
			window.location="District.php";
        	</script>
        <?php
		
		}
	}
	else
	{
		$updateQuery="update tbl_district
					   set district_name='".$district."'
					   where district_id='".$hid."'	";
		if($conn->query($updateQuery))
		{
			?>
			<script>
				alert("Updated");
				window.location="District.php";
			</script>
			
			<?php
		}
	}
	
}
$district_id="";
$district_name="";
if(isset($_GET['eid']))
{
	 $selectDistrict = "select * from tbl_district where district_id = '".$_GET["eid"]."'";
		 $data_Cat = $conn -> query(query: $selectDistrict);
		while( $row=$data_Cat->fetch_assoc())
		{
			$district_id=$row['district_id'];
			$district_name=$row['district_name'];
		}
			
}


if(isset($_GET["did"]))
{
	$deleteQuery = "delete from tbl_district where district_id  = '".$_GET["did"]."'";
	if($conn->query($deleteQuery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="District.php";
        </script>
        <?php
		
	}
	
	
	}

?>


  <div class="container-fluid">
    <form id="form1" name="form1" method="post" action="">
      <h2 class="mb-4 text-center">District</h2>

      <div class="mb-3">
        <label for="txt_district" class="form-label">District Name</label>
        <input type="hidden" name="txtHiiden" value="<?php echo $district_id ?>">
        <input type="text" name="txt_district" id="txt_district" value="<?php echo $district_name ?>" class="form-control" required />
      </div>

      <div class="mb-4 text-center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-primary me-2" />
        <input type="reset" name="btn_reset" id="btn_reset" value="Reset" class="btn btn-secondary" />
      </div>

      <h2 class="mb-3 text-center">District List</h2>
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th scope="col">S.I NO</th>
            <th scope="col">District</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $i=0;
          $select = "select * from tbl_district";
          $data = $conn->query($select);
          while($row = $data->fetch_assoc()) {
            $i++;
          ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $row["district_name"] ?></td>
            <td>
              <a href="District.php?eid=<?php echo $row['district_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="District.php?did=<?php echo $row["district_id"] ?>" class="btn btn-sm btn-danger">Delete</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </form>
  </div>
