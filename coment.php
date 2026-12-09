<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>
<body bgcolor="yellow">
<?php
$username=$_POST['name'];
$Email=$_POST['email'];
$country=$_POST['country'];
$phone_Number=$_POST['phone'];
$comment=$_POST['comment'];
if(!$username || !$email || !$country || $phone_Number || !$commnet)
{
echo 'You have not entered details..please try again.';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect('localhost','root','');
$selected = mysql_select_db("personnel",$dbhandle);
$query="insert into commement values
('".$username."','".$email."','".$country."','".$phone_Number."','".$comment."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Data is inserted into the database.';
}
else
{
echo 'Congragulation!!! You have Approved succesfully the requisition.';
}
?>
</body>
</html>
