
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
$FirstName=$_POST['joa'];
$LastName=$_POST['screen'];
$fulname=$_POST['fullname'];
$P_O_Box=$_POST['pass'];
$City=$_POST['date'];


if($FirstName)
{
	$username = 'root';
	$password = '';
	$hostname = 'localhost'; 
	//connection to the database
	$dbhandle = mysql_connect($hostname, $username, $password);
	$selected = mysql_select_db("personnel",$dbhandle);
	$query=("update screened set JOA_Number='".$FirstName."',screening_Type ='".$LastName."',Applicant_Full_Name='".$fulname."',Passed/Failed='".$P_O_Box."', Date='".$City."' WHERE JOA_Number='".$FirstName."'");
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
