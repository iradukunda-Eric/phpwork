<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
    <div class="form">
    <form action="" method="POST">
     <label for=""><b>Enter Email</b></label><br><br>
     <input type="email" name="email" value="" placeholder="Enter Email"><br><br>
     <label for=""><b>Enter Password</b></label><br><br>
     <input type="password" name="password" value="" placeholder="Enter Password"><br><br>
     <button type="submit" class="button" name="sub"><b>LOGIN</b></button>
    </form>
    </center>
    </div>
</body>
</html>
<?php
include('conn.php');
session_start();
 if(isset($_POST['sub'])){
    $a=$_POST['email'];
    $b=$_POST['password'];
   // $c=$_POST['account_type'];
    $select=mysqli_query($conn,"SELECT*FROM user WHERE email='$a' AND password='$b' AND account_type='Admin'");
    if($row=mysqli_num_rows($select)>0){
     $_SESSION['email']=$a;
     $_SESSION['password']=$b;
    echo"<script>
     alert('well logged in successfull');
     window.location.href='admin.php';
      </script>";
    }else{
     echo"<script>
     alert('please there is no account registered');
     window.location.href='dashboard.php';
     </script>";  
    }
    }
 
?>