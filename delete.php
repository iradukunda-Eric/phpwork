<?php
include('conn.php');
$id=$_GET['id'];
$delete=mysqli_query($conn,"DELETE FROM employee WHERE id=$id");
if($delete){
   echo"<script>
     alert('well logged in successfull');
     window.location.href='display.php';
      </script>";
    }else{
     echo"<script>
     alert('please there is no account registered');
     window.location.href='display.php';
     </script>";  
    }
?>