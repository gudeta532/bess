<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>
<body>
<table><tr><td bgcolor="yellow">
<a href="placement.html">back</a>
</td><td></td><td></td><td></td><td></td>
<td bgcolor="xxfff">
<a href="customer.html">Back to homepage</a>
</td></tr>
</table>
<?php
$id=$_POST['id1'];
$position=$_POST['position'];
$depart=$_POST['dept'];
$type=$_POST['type'];
$term=$_POST['term'];

if(!$id || !$position || !$depart || !$type || !$term )
{
echo 'you have not entered search details';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("perdonnel",$dbhandle);
$query="insert into placement values
('".$id."','".$position."','".$depart."','".$type."','".$term."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Employee is placed in the database.';
}
else
{
echo 'error try again';
}
?>
</body>
</html>
