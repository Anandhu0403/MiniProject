<?php
include("../Connection/Connection.php");

?>


<?php
$ids = $_GET["did"];
$sel="select * from tbl_subcat where category_id  IN ($ids)";
$data=$conn->query($sel);
		while($row=$data->fetch_assoc())
		{
            ?>
			<label>
              <input type="checkbox" value="<?php echo $row['subcat_id'] ?>"  /><?php echo $row['subcat_name']?>
            </label>
            <?php
		}
	



?>