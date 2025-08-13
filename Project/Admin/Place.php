<?php 
 include("../Assets/Connection/Connection.php");
 session_start();
include("../Assets/Template/Admin/header.php");
	if(isset($_POST['btn_siubmit']))
	{
		$place_name=$_POST['txt_place'];
		$district_id=$_POST['sel_district'];
		$hid=$_POST['txtHidden'];
		if($hid=="")
		{
			$insertQuery="insert into tbl_place(place_name,district_id) VALUES('".$place_name."','".$district_id."')";
			if($conn->query($insertQuery))
			{
				?>
            	<script>
				alert("Inserted");
				window.location="Place.php";
				</script>
            	<?php
			}
		}
		else
		{
			$updateQuery="update tbl_place 
						  SET place_name='".$place_name."',
						  district_id = '".$district_id."'
						  where place_id='".$hid."'";
			if($conn->query($updateQuery))
			{
				?>
                <script>
					alert("Updated");
					window.location="Place.php";
				</script>
                <?php
			}
		}
		
	}
	
	if(isset($_GET['did']))
	{
		$delQuery="delete from tbl_place where place_id='".$_GET['did']."'";
		if($conn->query($delQuery))
		{
			?>
            <script>
			alert("Deleted");
			window.location="Place.php";
			</script>
            <?Php
		}
	}
	$place_name="";
	$place_id="";
	$district="";
	if(isset($_GET['eid']))
	{
		$selQuery="select * from tbl_place where place_id='".$_GET['eid']."'";
		$data=$conn->query($selQuery);
		while($row=$data->fetch_assoc())
		{
			$place_id=$row['place_id'];
			$place_name=$row['place_name'];
			$district=$row['district_id'];
		}		
	}
?>


<div class="container-fluid">
  <form id="form1" name="form1" method="post" action="">
    <h2 class="mb-4">Place</h2>

    <div class="row mb-3">
      <label for="sel_district" class="col-sm-2 col-form-label">District</label>
      <div class="col-sm-10">
        <select class="form-select" name="sel_district" id="sel_district">
          <option>District</option>
          <?php 
            $selQuery = "SELECT * FROM tbl_district";
            $data = $conn->query($selQuery);
            while($row = $data->fetch_assoc()) {
          ?>
            <option value="<?php echo $row['district_id'] ?>" <?php if($district == $row["district_id"]) echo "selected"; ?>>
              <?php echo $row['district_name'] ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <label for="txt_place" class="col-sm-2 col-form-label">Place</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="txt_place" id="txt_place" value="<?php echo $place_name ?>" />
        <input type="hidden" name="txtHidden" value="<?php echo $place_id ?>" />
      </div>
    </div>

    <div class="row mb-4">
      <div class="col text-center">
        <input type="submit" name="btn_siubmit" class="btn btn-primary me-2" value="Submit" />
        <input type="reset" name="btn_reset" class="btn btn-secondary" value="Reset" />
      </div>
    </div>

    <h3 class="mb-3">List of Places</h3>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>S.I</th>
          <th>District</th>
          <th>Place</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php 
          $i = 0;
          $selQuery = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
          $data = $conn->query($selQuery);
          while($row = $data->fetch_assoc()) {
            $i++;
        ?>
        <tr>
          <td><?php echo $i ?></td>
          <td><?php echo $row['district_name'] ?></td>
          <td><?php echo $row['place_name'] ?></td>
          <td>
            <a class="btn btn-sm btn-warning me-1" href="Place.php?eid=<?php echo $row['place_id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="Place.php?did=<?php echo $row['place_id'] ?>">Delete</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </form>
</div>

