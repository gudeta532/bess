<html>
<head><link rel="stylesheet" href="stee.css"></head>
<body>
<?php
$usernames=$_POST['name'];
$email=$_POST['email'];
$country=$_POST['country'];
$phone=$_POST['phone'];
$comment=$_POST['texts'];
if(!$usernames || !$email || !$country || !$phone || !$comment)
{
echo '<h3>You have not entered details..please try again. </h3>';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("personnel",$dbhandle);
$query="insert into commement values('".$usernames."','".$email."','".$country."','".$phone."','".$comment."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' comment is inserted into the database.';
}
else
{
echo 'you have not inserted try again.';
}
?>
</body>

</html>

