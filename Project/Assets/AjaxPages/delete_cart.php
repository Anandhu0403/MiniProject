<?php 
include("../Connection/Connection.php");

session_start();
if(!isset($_SESSION["uid"])){
    ?>
    <script>
        alert("Please Login First ");
        window.location="../Guest/Login.php";
    </script>
    <?php
}
if(isset($_GET['did'])){
    $deleteQuery="delete from tbl_cart where cart_id= '".$_GET['did']."' and user_id='".$_SESSION['uid']."'";
    if($res=$conn->query($deleteQuery))
    {
      echo "deleted";  
    }
    else
    {
          echo "error: " . $conn->error;
    }
}
else{

    ?>
    <script>
        window.location="Cart.php";
    </script>
    <?php
}


?>