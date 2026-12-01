<?php
session_start();  // statement 37
$beneficiary=$_SESSION['beneficiary'];  // statement 38
$producttype=$_SESSION['producttype'];  // statement 39
$productname=$_SESSION['productname'];  // statement 40
if($beneficiary!="" && $producttype!="" && $productname!=""){  // statement 41

$con=mysqli_connect("localhost","root","","donationdb");  // statement 42
$sql_listhelper="select * from helpinfo";  // statement 43

$res=mysqli_query($con,$sql_listhelper);  // statement 44
	echo "<center>"."<table>"."<tr>"."<td>"."Name"."</td>"."<td>"."Contact NO"."</td>"."<td>"."Type"."</td>"."<td>"."Item"."</td>"."<td>"."Date posted"."</td>"."<td>"."Time posted"."</td>"."<td>"."</td>"."<td>"."</td>"."</tr>"."</table>"."</center>";  // statement 45
		while($row=mysqli_fetch_array($res)){  // statement 46
     
              if($check=preg_match("/$productname/",strtolower($row[3]))){  // statement 47

echo "<center><b>"."<table>"."<tr>"."<td>".$row[0]."</td>"."<td>".$row[1]."</td>"."<td>".$row[2]."</td>"."<td>".$row[3]."</td>"."<td>".$row[5]."</td>"."<td>".$row[6]."</td>"."<td>".$row[7]."</td>"."<td>".$row[8]."</td>"."</tr>"."</table>"."</b></center>"."<br>"; }  // statement 48
		
		
  	}
	echo "<center>"."<br>"."If nothing appeared, or you wanna make a new search, then you may try to find again.."."<br>"."<a href='main.php'>Find again</a>"."</center>";  // statement 49
}


else{
echo "<center>"."Opppsss!    "."Plese fill all fields"."</center>";  // statement 50
header("refresh:2;url=main.php");  // statement 51


}


// statement 52 ?>