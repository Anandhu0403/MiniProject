<?php
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");
?>


<div class="container-fluid">
  <h1 class="text-center mb-4">User Listing</h1>
  <form id="form1" name="form1" method="post" action="">
    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-dark">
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
            $i=0;
            $selQuery="select * from tbl_user u inner join tbl_place p on u.user_place_id=p.place_id";
            $data=$conn->query($selQuery);
            while($row=$data->fetch_assoc()) {
              $i++;
          ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><img src="../Assets/Files/User/<?php echo $row['user_photo']?>" class="img-thumbnail" width="100" height="100" /></td>
            <td><?php echo $row['user_name'] ?></td>
            <td><?php echo $row['user_email'] ?></td>
            <td><?php echo $row['user_contact'] ?></td>
            <td><?php echo $row['user_address'] ?></td>
            <td><?php echo $row['user_gender'] ?></td>
            <td><?php echo $row['user_dob'] ?></td>
            <td><?php echo $row['place_name'] ?></td>
            <td><?php echo $row['user_password'] ?></td>
            <td><input class="form-check-input" type="checkbox" /></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </form>
</div>


</body>
</html>