<?php
session_start();  // statement 30
$_SESSION['beneficiary']=$_POST['beneficiary'];  // statement 31
$_SESSION['producttype']=$_POST['producttype'];  // statement 32
$_SESSION['productname']=strtolower($_POST['productname']);  // statement 33


echo "<center>"."Searching..."."</center>";  // statement 34

header("refresh:1.5;url=gethelp.php");  // statement 35


// statement 36 ?>