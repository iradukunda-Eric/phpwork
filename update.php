<?php
include('conn.php');
$id=$_GET['id'];
$select=mysqli_query($conn,"SELECT * FROM employee WHERE id=$id");
while($row=mysqli_fetch_array($select)){
    ?>
    <center>
    <div class="form">
    <form action="" method="POST">
        id <input type="hidden" name ="id"><br><br>
     <label for=""><b>Enter firstname</b></label><br><br>
     <input type="text" name="firstname" value="<?php echo $row['firstname'];?>" placeholder="Enter firstname"><br><br>
     <label for=""><b>Enter Lastname</b></label><br><br>
     <input type="text" name="lastname" value="<?php echo $row['lastname'];?>" placeholder="Enter lastname"><br><br>
     <label for=""><b>Enter Email</b></label><br><br>
     <input type="email" name="email" value="<?php echo $row['email'];?>" placeholder="Enter Email"><br><br>
     <label for=""><b>Enter Postion</b></label><br><br>
     <select name="position" value="<?php echo $row['position'];?>">
       <option value="Manager"<?php if($row['position']=='Manager') echo"selected";?>>manager</option>
       <option value="Accountant"<?php if($row['position']=='Accountant') echo"selected";?>>accountant</option>
       <option value="Admin"<?php if($row['position']=='Admin') echo"selected";?>>admin</option>
       <option value="secretary"<?php if($row['position']=='secretary') echo"selected";?>>secretary</option>
     </select>  <br><br>
     <label for=""><b>Enter date</b></label><br><br>
     <input type="date" name="U_DATE" value="<?php echo $row['U_DATE'];?>" placeholder="Enter date"><br><br>
     <label for="">Enter salary</label><br><br>
     <input type="number" name="salary" value="<?php echo $row['salary'];?>"><br><br>
     <button type="submit" class="button" name="sub"><b>UPDATE</b></button>
    </form>
    </center>
    </div>
    <?php
    if(isset($_POST['sub'])){
    $a=$_POST['firstname'];
    $b=$_POST['lastname'];
    $c=$_POST['email'];
    $d=$_POST['position'];
    $e=$_POST['U_DATE'];
    $f=$_POST['salary'];
    $update=mysqli_query($conn,"UPDATE employee SET firstname='$a',lastname='$b',email='$c',position='$d',U_DATE='$e',salary= $f WHERE id=$id");
    if($update){
     echo"<script>
     alert('well updated successfull');
     window.location.href='display.php';
      </script>";
    }else{
     echo"<script>
     alert('please there is no account registered');
     window.location.href='display.php';
     </script>";  
    }
}
}
?>