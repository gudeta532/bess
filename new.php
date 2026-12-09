<html>
<title>login</title>
<body>
<?php
session_start();
include("home.html");
if(isset($_SESSION['login']))
{

}
else
{
if(isset($_POST['login']))
{
$username=strip_tags(trim(mysql_real_escape_string($_POST['username'])));
$password=strip_tags(trim(mysql_real_escape_string($_POST['password'])))
if(!$username || !$password)
{
echo "empty fields.<a href='ll.php'>back</a>";
}
else{
$find=" select username,passward from login where username='$username'";
$query=mysql_fetch_assoc(mysql_query($find) or die(mysql_error()));
 $query_username=$query['username'];
$query_passward=$query['password'];
if($username=="$query_username" && $password=="$query_passward" )
{
$_SESSSION['login']=$username;
echo "you sucess".$_SESSION['login'];
}
else
{
echo "invalid";
}
}
}
else
{
echo "<form action="ll.php" method="post">
<input type="text" name="username">
<input type="password" name="password">
<input type="submit" name="login" value="login">
</form>";
}
}
</body>
</html>