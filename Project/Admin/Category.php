<?php 
	include("../Assets/Connection/Connection.php");
	session_start();
	include("../Assets/Template/Admin/header.php");

	if(isset($_POST['btn_submit'])) {
		$category = mysqli_real_escape_string($conn, $_POST['txt_category']);

		
		$hid = $_POST['txtHiiden'];

		if($hid == "") {
			$insertQuery = "insert into tbl_category(category_name) values('$category')";
			if($conn->query($insertQuery)) {
				echo "<script>alert('Inserted'); window.location='Category.php';</script>";
			}
		} else {
			$updateQuery = "update tbl_category set category_name='$category' where category_id='$hid'";
			if($conn->query($updateQuery)) {
				echo "<script>alert('Updated'); window.location='Category.php';</script>";
			}
		}
	}

	if(isset($_GET['did'])) {
		$delete = "delete from tbl_category where category_id='".$_GET["did"]."'";	
		if($conn->query($delete)) {
			echo "<script>alert('Deleted'); window.location='Category.php';</script>";
		}
	}

	$category_id = "";
	$category_name = "";

	if(isset($_GET['eid'])) {
		$selectCat = "select * from tbl_category where category_id='".$_GET["eid"]."'";
		$data_Cat = $conn->query($selectCat);
		if($row = $data_Cat->fetch_assoc()) {
			$category_id = $row['category_id'];
			$category_name = $row['category_name'];
		}
	}
?>



<div class="container-fluid">
	<h2 class="mb-4">Category</h2>
	<form method="post" action="">
		<input type="hidden" name="txtHiiden" value="<?php echo $category_id; ?>"/>

		<div class="mb-3">
			<label for="txt_category" class="form-label">Category Name</label>
			<input type="text" class="form-control" id="txt_category" name="txt_category" value="<?php echo $category_name; ?>" required>
		</div>

		<div class="mb-3">
			<button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
			<button type="reset" name="btn_reset" class="btn btn-secondary">Reset</button>
		</div>
	</form>

	<hr>

	<h4>Category List</h4>
	<table class="table table-bordered mt-3">
		<thead class="table-dark">
			<tr>
				<th>S.I</th>
				<th>Name</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
		<?php 
			$i = 0;
			$select = "select * from tbl_category";
			$data = $conn->query($select);
			while($row = $data->fetch_assoc()) {
				$i++;
		?>
			<tr>
				<td><?php echo $i; ?></td>
				<td><?php echo $row['category_name']; ?></td>
				<td>
					<a href="Category.php?eid=<?php echo $row['category_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
					<a href="Category.php?did=<?php echo $row['category_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
				</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>


</body>
</html>
