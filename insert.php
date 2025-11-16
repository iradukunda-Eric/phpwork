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
    <form action="display.php" method="POST">
     <label for=""><b>Enter firstname</b></label><br><br>
     <input type="text" name="firstname" value="" placeholder="Enter firstname"><br><br>
     <label for=""><b>Enter Lastname</b></label><br><br>
     <input type="text" name="lastname" value="" placeholder="Enter lastname"><br><br>
     <label for=""><b>Enter Email</b></label><br><br>
     <input type="email" name="email" value="" placeholder="Enter Email"><br><br>
     <label for=""><b>Enter Postion</b></label><br><br>
     <select name="postion" id="">
       <option >manager</option>
       <option >accountant</option>
       <option >admin</option>
       <option >secretary</option>
     </select>  <br><br>
     <label for=""><b>Enter date</b></label><br><br>
     <input type="date" name="date" value="" placeholder="Enter date"><br><br>
     <label for="">Enter salary</label><br><br>
     <input type="number" name="salary"><br><br>
     <button type="submit" class="button" name="sub"><b>SIGNUP</b></button>
    </form>
    </center>
    </div>
</body>
</html>
<?php
include('conn.php');
if(isset($_POST['sub'])){
    $a=$_POST['firstname'];
    $b=$_POST['lastname'];
    $c=$_POST['email'];
    $d=$_POST['postion'];
    $e=$_POST['date'];
    $f=$_POST['salary'];
     $signup=mysqli_query($conn,"INSERT INTO employee VALUES('','$a','$b','$c','$d','$e','$f')");
     if($signup){
        echo"<script>
     alert('well inserted successfull');
     window.location.href='display.php';
      </script>";
    }else{
     echo"<script>
     alert('not inserted');
     window.location.href='display.php';
     </script>";  
    }
}
?>
<style>
    .form{
    background-color: rgb(166, 206, 220);
    height: 13cm;
    width: 10cm;
    box-shadow: 2px 2px 2px rgb(2, 87, 243);
    border-radius:0.5cm;
}
.form-input{
    height:1cm;
    width:5cm;
    border-radius:0.2cm;
}
</style>