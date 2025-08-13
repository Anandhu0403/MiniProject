<?php 
include("../Assets/Connection/Connection.php");

session_start();
if(!isset($_SESSION['uid'])){
  header("location:../Guest/Login.php");
}
include("../Assets/Template/Guest/header.php");
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Products</title>
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>




<style>
    .cart-wrap {
	padding: 40px 0;
	font-family: 'Open Sans', sans-serif;
}
.main-heading {
	font-size: 50px;
	margin-bottom: 20px;
}
.table-wishlist table {
    width: 100%;
}
.table-wishlist thead {
    border-bottom: 1px solid #e5e5e5;
    margin-bottom: 5px;
}
.table-wishlist thead tr th {
    padding: 8px 0 18px;
    color: #484848;
    font-size: 15px;
    font-weight: 400;
}
.table-wishlist tr td {
    padding: 25px 0;
    vertical-align: middle;
}
.table-wishlist tr td .img-product {
    width: 72px;
    float: left;
    margin-left: 8px;
    margin-right: 31px;
    line-height: 63px;
}
.table-wishlist tr td .img-product img {
	width: 100%;
}
.table-wishlist tr td .name-product {
    font-size: 15px;
    color: #484848;
    padding-top: 8px;
    line-height: 24px;
    width: 50%;
}
.table-wishlist tr td.price {
    font-weight: 600;
}
.table-wishlist tr td .quanlity {
    position: relative;
}

.total {
	font-size: 24px;
	font-weight: 600;
	color: #8660e9;
}
.display-flex {
	display: flex;
}
.align-center {
	align-items: center;
}
.round-black-btn {
	border-radius: 25px;
    background: #212529;
    color: #fff;
    padding: 5px 20px;
    display: inline-block;
    border: solid 2px #212529; 
    transition: all 0.5s ease-in-out 0s;
    cursor: pointer;
    font-size: 14px;
}
.round-red-btn {
    border-radius: 25px;
    background: red;
    color: #fff;
    padding: 5px 20px;
    display: inline-block;
    border: solid 2px  red; 
    transition: all 0.5s ease-in-out 0s;
    cursor: pointer;
    font-size: 14px;

}
.round-black-btn:hover,
.round-black-btn:focus
 {
	background: transparent;
	text-decoration: none;
}
.round-black-btn-disabled{
    border-radius: 25px;
    background: #212529;
    color: #fff;
    padding: 5px 20px;
    display: inline-block;
    border: solid 2px #212529; 
    transition: all 0.5s ease-in-out 0s;
    cursor: pointer;
    font-size: 14px;    
    opacity :0.6;
    cursor:not-allowed;
}
.round-red-btn:hover,
.round-red-btn:focus
{
    background: transparent;
	color: #212529;
	text-decoration: none;
}

.mb-10 {
    margin-bottom: 10px !important;
}
.mt-30 {
    margin-top: 30px !important;
}
.d-block {
    display: block;
}
.custom-form label {
    font-size: 14px;
    line-height: 14px;
}
.pretty.p-default {
    margin-bottom: 15px;
}
.pretty input:checked~.state.p-primary-o label:before, 
.pretty.p-toggle .state.p-primary-o label:before {
    border-color: #8660e9;
}
.pretty.p-default:not(.p-fill) input:checked~.state.p-primary-o label:after {
    background-color: #8660e9 !important;
}
.main-heading.border-b {
    border-bottom: solid 1px #ededed;
    padding-bottom: 15px;
    margin-bottom: 20px !important;
}
.custom-form .pretty .state label {
    padding-left: 6px;
}
.custom-form .pretty .state label:before {
    top: 1px;
}
.custom-form .pretty .state label:after {
    top: 1px;
}
.custom-form .form-control {
    font-size: 14px;
    height: 38px;
}
.custom-form .form-control:focus {
    box-shadow: none;
}
.custom-form textarea.form-control {
    height: auto;
}
.mt-40 {
    margin-top: 40px !important; 
}
.in-stock-box {
	background:green;
	font-size: 12px;
	text-align: center;
	border-radius: 25px;
	padding: 4px 15px;
	display: inline-block;  
    color: #fff;
}
.out-stock-box {
	background:gray;
	font-size: 12px;
	text-align: center;
	border-radius: 25px;
	padding: 4px 15px;
	display: inline-block;  
    color: #fff;
}
.trash-icon {
    font-size: 20px;
    color: #212529;
}
</style>
</head>

<body>

<?php
if(isset($_GET["did"]))
{
	$deleteQuery = "delete from tbl_wishlist where wishlist_id  = '".$_GET["did"]."'";
	if($conn->query($deleteQuery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="Wishlist.php";
        </script>
        <?php
		
	}
	
	
	}


?>


<?php 
    $total_stock=0;
    $sel="select * from tbl_wishlist w inner join tbl_products p on p.product_id = w.product_id  INNER JOIN tbl_stock s on p.product_id = s.product_id ";
    $data=$conn->query($sel);
    while($row=$data->fetch_assoc()){
       
    }
     
?>

<!------ Include the above in your HEAD tag ---------->


	<div class="cart-wrap">
		<div class="container">
	        <div class="row">
			    <div class="col-md-12">
			        <div class="main-heading mb-10">My wishlist</div>
			        <div class="table-wishlist">
				        <table cellpadding="0" cellspacing="0" border="0" width="100%">
                
                                    
                            
				        	<thead>
					        	<tr>
					        		<th width="45%">Product Name</th>
					        		<th width="15%">Unit Price</th>
					        		<th width="15%">Stock Status</th>
					        		<th colspan="2">Action</th>
					        		<th width=></th>
					        	</tr>
					        </thead>
					        <tbody>
					        	
					        	 <?php 
                                    $selQuery="SELECT 
                                                w.wishlist_id,
                                               p.product_id,
                                               p.product_name,
                                               p.product_price,
                                               p.product_image,
                                               SUM(s.stock_quantity) AS total_stock
                                               FROM 
                                                    tbl_wishlist w 
                                               INNER JOIN 
                                                    tbl_products p ON p.product_id = w.product_id  
                                                LEFT JOIN 
                                                     tbl_stock s ON s.product_id = p.product_id 
                                                WHERE 
                                                        w.user_id = '".$_SESSION["uid"]."'
                                                         GROUP BY 
                                                p.product_id";
                                    $data=$conn->query($selQuery);
                                    while($row=$data->fetch_assoc()){
                                    
                                        ?>
					        	<tr>
					        		<td width="45%">
					        			<div class="display-flex align-center">
		                                    <div class="img-product">
		                                        <img src="../Assets/Files/Seller/<?php echo $row['product_image']?>" alt="" class="mCS_img_loaded">
		                                    </div>
		                                    <div class="name-product">
                                               <?php echo $row["product_name"];?>
		                                    </div>
	                                    </div>
	                                </td>
					        		<td width="15%" class="price">₹ <?php echo $row['product_price'] ?></td>
                                    <td width="15%">
                                            <?php
                                               $current_stock = $row["total_stock"] ?? 0;
                                                if ($current_stock > 0) {
                                                ?>      
                                                    <span class="in-stock-box">In Stock:<?php echo $current_stock; ?></span>
                                                <?php
                                                }
                                               else{
                                                ?>
                                                    <span class="out-stock-box">Out of  Stock</span>
                                                <?php
                                               }
                                                ?>
                                        </td>
                                            <?php 
					        		   
                                                 $current_stock = $row["total_stock"] ?? 0;
                                                if ($current_stock > 0) {
                                                     $check = mysqli_query($conn, "SELECT * FROM tbl_cart WHERE product_id='".$row['product_id']."' AND user_id='".$_SESSION['uid']."'");
                                                     if (mysqli_num_rows($check) == 0) {
                                                ?>      
                                                <form method="post" action="add_to_cart.php">
                                                    <input type="hidden" name="product_id" value="<?php echo $row["product_id"]; ?>" />
                                                     <td width="15%"><button class="round-black-btn small-btn">Add to Cart</button></td>
                                                </form>
                                                <?php
                                                }
                                                else{
                                                    ?>      
                                                <form method="post" action="add_to_cart.php">
                                                    <input type="hidden" name="product_id" value="<?php echo $row["product_id"]; ?>" />
                                                     <td width="15%"><button class="round-black-btn small-btn">Go to Cart</button></td>
                                                </form>
                                                <?php
                                                }

                                            }
                                               else{
                                               
                    ?>
                                                     <td width="15%"><button class="round-black-btn-disabled small-btn" disabled >Add to Cart</button></td>
                                                <?php
                                               }
                                            
                                                ?>
                                    <form method="post">
                                    <td width="15%"><a href="Wishlist.php?did=<?php echo $row["wishlist_id"] ?>" class="round-red-btn small-btn" name="remove_btn">Remove</a></td>
					        		</form>
					        	</tr>
                                <?php
                                }
                                   ?>
				        	</tbody>
                                   
				        </table>
				    </div>
			    </div>
			</div>
		</div>
	</div>
	
</body>
<?php include("../Assets/Template/Guest/footer.php");?>
</html>