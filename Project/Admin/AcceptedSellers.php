<?php
include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Admin/header.php");

if (isset($_GET['rid'])) {
    $updateQuery = "UPDATE tbl_seller SET seller_status = 2 WHERE seller_id = '" . $_GET['rid'] . "'";
    if ($conn->query($updateQuery)) {
        echo "<script>
            alert('Seller Blocked');
            window.location='RejectedSellers.php';
        </script>";
    }
}
?>
<div class="container-fluid">
    <h2 class="text-center mb-4">Accepted Seller List</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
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
                $i = 0;
                $selQuery = "SELECT * FROM tbl_seller s 
                             INNER JOIN tbl_place p ON s.seller_place_id = p.place_id 
                             WHERE seller_status = 1";
                $data = $conn->query($selQuery);
                while ($row = $data->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><img src="../Assets/Files/User/<?php echo $row['seller_photo'] ?>" width="80" height="80" class="img-thumbnail"/></td>
                    <td><?php echo $row['seller_name'] ?></td>
                    <td><?php echo $row['seller_email'] ?></td>
                    <td><?php echo $row['seller_contact'] ?></td>
                    <td><?php echo $row['seller_address'] ?></td>
                    <td><?php echo $row['seller_gender'] ?></td>
                    <td><?php echo $row['seller_dob'] ?></td>
                    <td><?php echo $row['place_name'] ?></td>
                    <td><?php echo $row['seller_password'] ?></td>
                    <td>
                        <a href="SellerList.php?rid=<?php echo $row['seller_id'] ?>" class="btn btn-danger btn-sm">Block</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>


