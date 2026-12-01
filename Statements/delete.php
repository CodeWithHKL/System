<?php

if($_POST["phoneno"]!="" && $_POST["producttype"]!="" && $_POST["onetimeno"]!=""){  // statement 55

$phoneno=$_POST["phoneno"];  // statement 56
$producttype=$_POST["producttype"];  // statement 57
$onetimeno=$_POST["onetimeno"];  // statement 58


$con=mysqli_connect("localhost","root","","donationdb");  // statement 59
$sql_retrieve_fordelete="select * from helpinfo";  // statement 60
$res=mysqli_query($con,$sql_retrieve_fordelete);  // statement 61
	
	while($row=mysqli_fetch_array($res)){  // statement 62
        	if($row[1]==$phoneno && $row[2]==$producttype && $row[4]==$onetimeno) {  // statement 63
		$sqlfordelete="delete from helpinfo where phoneno='$phoneno' AND 		producttype='$producttype' AND onetimeno='$onetimeno'";  // statement 64
		mysqli_query($con,$sqlfordelete);  // statement 65
 		echo "<center>"."product deleted..you will be rediected to main page back in 3 					seconds.."."</center>";  // statement 66
		header("refresh:3;url=main.php");  // statement 67
                exit;  // statement 68


                       }
		
		}

echo "<center>"."information given not match"."<center>";  // statement 69
header("refresh:3;url=deleteform.php");  // statement 70





	

}

else{ 
echo "<center>"."Please fill in all fields...wait a moment..."."<center>";   // statement 71
header("refresh:1;url=deleteform.php");  // statement 72
}



// statement 73 ?>