<?php
include('conn.php');
echo"<table border='1' cellspacing='0' padding=''>
    <tr>
    <td>ID</td>
    <td>FIRST_NAME</td>
    <td>LASTNAME</td>
    <td>EMAIL</td>
    <td>POSITION</td>
    <td>DATE</td>
    <td>SALARY</td>
    <td colspan='2'>ACTION</td>
    </tr>
    ";
$select=mysqli_query($conn,"SELECT*FROM employee ");
while($row=mysqli_fetch_array($select)){
    echo"<tr>";
    echo"<td>".$row['id']."</td>";
    echo"<td>".$row['firstname']."</td>";
    echo"<td>".$row['lastname']."</td>";
    echo"<td>".$row['email']."</td>";
    echo"<td>".$row['position']."</td>";
    echo"<td>".$row['U_DATE']."</td>";
    echo"<td>".$row['salary']."</td>";
    echo"<td><a href='update.php?id=".$row['id']."'><button>UPDATE</button></a></b>";
    echo"<td><a href='delete.php?id=".$row['id']."'><button>DELETE</button></a></b>";
    echo"</tr>";
}
echo"</table>";
?>