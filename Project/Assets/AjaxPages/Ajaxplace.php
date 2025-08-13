<?php
include("../Connection/Connection.php");

?>

<option value="">---place---</option>

<?php

$sel="select * from tbl_place where district_id='".$_GET["did"]."'";
$data=$conn->query($sel);
		while($row=$data->fetch_assoc())
		{
			?>
            <option value="<?php echo $row["place_id"];?>"><?php echo $row["place_name"];?></option>
            <?php
		}
	



?>