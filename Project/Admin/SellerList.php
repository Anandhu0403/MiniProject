<?php
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");


if(isset($_GET['aid']))
{
	$updateQuery="update tbl_seller set seller_status=1 where seller_id='".$_GET['aid']."'";
	if($conn->query($updateQuery))	
	{
		?>
		<script>
			alert('Accepted');
			window.location="AcceptedSellers.php";
			
		</script>
		
		<?php
			
		
	}
}

if(isset($_GET['rid']))
{
	$updateQuery="update tbl_seller set seller_status=2 where seller_id='".$_GET['rid']."'";
	if($conn->query($updateQuery))	
	{
		?>
		<script>
			alert('Rejected');
			window.location="RejectedSellers.php";
			
		</script>
		
		<?php
			
		
	}
}

{
	
}
?>

  <div class="container-fluid">
    <div class="text-center mb-4">
      <h1 class="text-primary">Seller List</h1>
    </div>
    <form method="post" action="">
      <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>S.I</th>
              <th>Photo</th>
              <th>Name</th>
              <th>Email</th>
              <th>Contact</th>
              <th>Address</th>
              <th>Gender</th>
              <th>DOB</th>
              <th>Place</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $i = 0;
              $selQuery = "SELECT * FROM tbl_seller s INNER JOIN tbl_place p ON s.seller_place_id = p.place_id WHERE seller_status = 0";
              $data = $conn->query($selQuery);
              while ($row = $data->fetch_assoc()) {
                $i++;
            ?>
            <tr class="text-center">
              <td><?php echo $i ?></td>
              <td>
                <img src="../Assets/Files/User/<?php echo $row['seller_photo'] ?>" class="img-thumbnail" width="100" height="100" />
              </td>
              <td><?php echo $row['seller_name'] ?></td>
              <td><?php echo $row['seller_email'] ?></td>
              <td><?php echo $row['seller_contact'] ?></td>
              <td><?php echo $row['seller_address'] ?></td>
              <td><?php echo $row['seller_gender'] ?></td>
              <td><?php echo $row['seller_dob'] ?></td>
              <td><?php echo $row['place_name'] ?></td>
              <td>
                <a href="SellerList.php?aid=<?php echo $row['seller_id'] ?>" class="btn btn-success btn-sm">Accept</a>
                <a href="SellerList.php?rid=<?php echo $row['seller_id'] ?>" class="btn btn-danger btn-sm">Reject</a>
              </td>
              <td>
                <input type="checkbox" <?php if ($row['seller_status'] == 1) echo "checked"; ?> />
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </form>
  </div>
