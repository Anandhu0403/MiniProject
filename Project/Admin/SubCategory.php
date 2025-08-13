<?php 
	
 include("../Assets/Connection/Connection.php");
 session_start();
include("../Assets/Template/Admin/header.php");
 	if(isset($_POST['btn_submit']))
	{
		$category=$_POST['sel_category'];
		$subcat=$_POST['txt_subcat'];
		$hid=$_POST["txtHidden"];
		if($hid=="")
		{
			$insertQry=" insert into tbl_subcat(subcat_name,category_id) VALUES ('".$subcat."','".$category."')";                         $category."')";
			if($conn->query($insertQry))
			{
			?>
				<script>
					alert("Inserted");
					window.location="SubCategory.php";
				</script>	
            <?php
			}
		}
		else
		{
			$updateQuery="update tbl_subcat 
						  set subcat_name='".$subcat."',category_id='".$category."'
						  where subcat_id='".$hid."'";
			if($conn->query($updateQuery))
			{
				?>
				<script>
					alert("updated");
					window.location="SubCategory.php";
				
				</script>
                <?php
			}
		}
	}
	if(isset($_GET['did']))
	{
		$delQuery="delete from tbl_subcat where subcat_id='".$_GET['did']."'";
		if($conn->query($delQuery))
		{
			?>
			<script>
			alert("deleted");
			window.location="SubCategory.php"
			</script>
            <?php	
		}
	}
	$subcat_id="";
	$subcat_name="";
	$category_id="";
	if(isset($_GET["eid"]))
	 {
		 $selectAdmin = "select * from tbl_subcat where subcat_id = '".$_GET["eid"]."'";
		 $data_admin = $conn -> query($selectAdmin);
		while( $row=$data_admin->fetch_assoc())
		{
			$subcat_id=$row['subcat_id'];
			$subcat_name=$row['subcat_name'];
			$category_id=$row['category_id'];
		}
					 
	}

?>

<div class="container-fluid">
  <h2 class="text-center mb-4">Manage Subcategory</h2>

  <form method="post" action="">
    <div class="card p-4 mb-4 shadow-sm">
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Category</label>
        <div class="col-sm-10">
          <select class="form-select" name="sel_category" id="sel_category" required>
            <option value="">-- Select --</option>
            <?php 
              $selectQry = "select * from tbl_category";
              $data = $conn->query($selectQry);
              while($row = $data->fetch_assoc()) {
            ?>
            <option value="<?php echo $row['category_id']?>"
              <?php if($category_id == $row['category_id']) echo "selected"; ?>>
              <?php echo $row['category_name']?>
            </option>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Subcategory</label>
        <div class="col-sm-10">
          <input type="text" class="form-control" name="txt_subcat" id="txt_subcat" value="<?php echo $subcat_name ?? '' ?>" required>
          <input type="hidden" name="txtHidden" id="txtHidden" value="<?php echo $subcat_id ?? '' ?>" />
        </div>
      </div>

      <div class="text-center">
        <button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
        <button type="reset" name="btn_reset" class="btn btn-secondary">Reset</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
          <tr>
            <th>SI</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            $i = 0;
            $selectQry = "SELECT * FROM tbl_subcat INNER JOIN tbl_category ON tbl_subcat.category_id = tbl_category.category_id";
            $data = $conn->query($selectQry);
            while($row = $data->fetch_assoc()) {
              $i++;
          ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $row['category_name'] ?></td>
            <td><?php echo $row['subcat_name'] ?></td>
            <td>
              <a href="SubCategory.php?did=<?php echo $row['subcat_id']?>" class="btn btn-danger btn-sm">Delete</a>
              <a href="SubCategory.php?eid=<?php echo $row['subcat_id']?>" class="btn btn-warning btn-sm">Edit</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </form>
</div>
