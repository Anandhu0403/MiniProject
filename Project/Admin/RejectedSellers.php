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

?>


<div class="container-fluid">
  <h1 class="text-center mb-4">Rejected Seller List</h1>

  <form method="post" action="">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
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
            <th>Password</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            $i = 0;
            $selQuery = "SELECT * FROM tbl_seller s 
                         INNER JOIN tbl_place p ON s.seller_place_id = p.place_id 
                         WHERE seller_status = 2";
            $data = $conn->query($selQuery);
            while($row = $data->fetch_assoc()) {
              $i++;
          ?>
          <tr class="text-center">
            <td><?php echo $i ?></td>
            <td>
              <img src="../Assets/Files/User/<?php echo $row['seller_photo']?>" 
                   class="img-thumbnail" style="width: 100px; height: 100px;" alt="Seller Photo">
            </td>
            <td><?php echo $row['seller_name'] ?></td>
            <td><?php echo $row['seller_email'] ?></td>
            <td><?php echo $row['seller_contact'] ?></td>
            <td><?php echo $row['seller_address'] ?></td>
            <td><?php echo $row['seller_gender'] ?></td>
            <td><?php echo $row['seller_dob'] ?></td>
            <td><?php echo $row['place_name'] ?></td>
            <td><?php echo $row['seller_password'] ?></td>
            <td>
              <a href="SellerList.php?aid=<?php echo $row['seller_id']?>" class="btn btn-success btn-sm">
                Unblock
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </form>
</div>

</html>