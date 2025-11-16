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
     <label for=""><b>Enter fullname</b></label><br><br>
     <input type="text" name="names" value="" placeholder="Enter usernames"><br><br>
     <label for=""><b>Enter Email</b></label><br><br>
     <input type="email" name="email" value="" placeholder="Enter Email"><br><br>
     <label for=""><b>Enter Password</b></label><br><br>
     <input type="password" name="password" value="" placeholder="Enter Password"><br><br>
     <label for=""><b>Enter date</b></label><br><br>
     <input type="date" name="date" value="" placeholder="Enter date"><br><br>
     Choose Account: <select name="account_type">
        <option >===Choose users===</option>
        <option >Admin</option>
        <option >Standard</option>
        <option >Accountant</option>
     </select>
     <button type="submit" class="button" name="sub"><b>SIGNUP</b></button>
    </form>
    </center>
    </div>
</body>
</html>
<?php
include('conn.php');
if(isset($_POST['sub'])){
    $a=$_POST['names'];
    $b=$_POST['email'];
    $c=$_POST['password'];
    $d=$_POST['date'];
    $e=$_POST['account_type'];
     $signup=mysqli_query($conn,"INSERT INTO user VALUES('','$a','$b','$c','$d','$e')");
     if($signup){
        echo"<script>
        alert('well signed up');
        window.location.href='login.php';
        </script>";
     }else{
        echo"<script>
        alert('not signed up');
        window.location.href='signup.php';
        </script>";
     }
}
?>
<style>
    .form{
    background-color: rgb(166, 206, 220);
    height: 10cm;
    width: 8cm;
    box-shadow: 2px 2px 2px rgb(2, 87, 243);
    border-radius:0.5cm;
}
.form-input{
    height:1cm;
    width:5cm;
    border-radius:0.2cm;
}
</style>