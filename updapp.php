
<html>
<head>
<title>update form</title>
<style type="text/css">
<!--
body,td,th {
	color: blueblack;
	font-size: 16px;
}
body {
	background-color:blueblack;
}
.style8 {font-size: 30px}
-->
</style></head>

<body bgcolor="blueblack">
<blockquote>
  <blockquote>
    <blockquote>
   <?php
$FirstName=$_POST['number'];
$LastName=$_POST['numbers'];
$P_O_Box=$_POST['section'];
$City=$_POST['quantity'];
$Town=$_POST['type'];
$Phone_Number=$_POST['date1'];
$Email=$_POST['approve'];
$ID=$_POST['date'];

if($FirstName)
{
	$username = 'root';
	$password = '';
	$hostname = 'localhost'; 
	//connection to the database
	$dbhandle = mysql_connect($hostname, $username, $password);
	$selected = mysql_select_db("personnel",$dbhandle);
	$query=("update approval set Approval_Number='".$FirstName."',Requisition_Number ='".$LastName."',Requisition_Section='".$P_O_Box."',Quantity='".$City."', Requisition_Type='".$Town."', Requisition_Date='".$Phone_Number."',Approved = '".$Email."',Approved_Date = '".$ID."' WHERE Approval_Number='".$FirstName."'");
	$result=mysql_query($query);
	if($result)
	{
		echo mysql_affected_rows().'  Information is updated.';
	}
	else
	{
		echo 'The Information is not updated into the database pls try again';
	}
}
else
		echo 'you have not entered search details';
		//}
?>
</body>
</html>
