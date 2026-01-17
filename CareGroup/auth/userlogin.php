<?php
session_start();
include ('../db/dbconnect.php');

$user = $_POST['uname'];
$pas = $_POST['pas'];

$qry ="select * from users where Username='$user' and Paswords='$pas'";
$result = mysqli_query($con, $qry);
$row = mysqli_fetch_array($result);

if($row['Username']==$user && $row['Paswords']==$pas){

$_SESSION['fname']=$row['Full_name'];
header('location:table.php');
    
}else{
    echo"<script>alert('Your Username and Password in incorrect')</script>";
}

?>