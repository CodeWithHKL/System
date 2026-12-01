<?php

if($_POST["helpername"]!="" && $_POST["phoneno"]!="" && $_POST["productname"]!="" && $_POST["producttype"]!="" && $_POST["country"]!="" && $_POST['specificlocation']!=""){  // statement 3
$helpername=strtolower($_POST["helpername"]);  // statement 4
$phoneno=$_POST["phoneno"];  // statement 5
$productname=strtolower($_POST["productname"]);  // statement 6
$producttype=$_POST["producttype"];  // statement 7
$country=$_POST["country"];  // statement 8
$specificlocation=$_POST["specificlocation"];  // statement 9
$onetimeno=rand(0,1000000);  // statement 10
date_default_timezone_set("Asia/Singapore");  // statement 11
$date=date("Ymd");  // statement 12
$time=date("H:i:s");  // statement 13
$con=mysqli_connect("localhost","root","","donationdb");  // statement 14
$sql_retrieve="select * from helpinfo";  // statement 15
$res=mysqli_query($con,$sql_retrieve);  // statement 16
	
	while($row=mysqli_fetch_array($res)){  // statement 17
        	if(($row[0]==$helpername && $row[1]==$phoneno && $row[2]==$producttype && $row				[3]==$productname && $row[7]==$country && $row[8]==$specificlocation) || ($row[4]==$onetimeno)) {  // statement 18
 		echo "<center>"."product already exist..you will be rediected to main page back in 3 				seconds.."."<center>";  // statement 19
		header("refresh:3;url=main.php");  // statement 20
                exit;  // statement 21


                       }
		
		}




	
$sql_insert="insert into helpinfo values			        ('$helpername','$phoneno','$producttype','$productname','$onetimeno','$date','$time','$country','$specificlocation')";  // statement 22
mysqli_query($con,$sql_insert);  // statement 23

echo "done...Please remember this one-time number to delete your help in the future<br>";  // statement 24
echo "$onetimeno";  // statement 25
header("refresh:10;url=main.php");  // statement 26


}

else{ 
echo "<center>"."Please fill in all fields...wait a moment..."."<center>";   // statement 27
header("refresh:1;url=main.php");  // statement 28
}



// statement 29 ?>