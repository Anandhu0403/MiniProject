<?php
include("../Connection/Connection.php");

?>

<option value="">---select---</option>

<?php

$sel="select * from tbl_subcat where category_id='".$_GET["did"]."'";
$data=$conn->query($sel);
		while($row=$data->fetch_assoc())
		{
			?>
            <option value="<?php echo $row["subcat_id"];?>"><?php echo $row["subcat_name"];?></option>
            <?php
		}
	



?>