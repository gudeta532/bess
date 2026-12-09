<html>
<head>
<link rel="stylesheet" href="stee.css">
<title></title>

</head>
<body bgcolor="silver">
<h6>  </h6>
<?php
//$searchtype=$_POST['searchtype'];
$searchterm=$_POST['searchterm'];
$searchterm=trim($searchterm);
if(empty($searchterm))
{
	echo'<h3>Please enter search details.<h3>';
	exit;
}
@ $db= mysql_pconnect('localhost','root','');
if(!$db)
{
	echo 'Error';
	exit;
}
mysql_select_db('personnel');
$query="select * from requisi where requisition='$searchterm'";
$result=mysql_query($query);
$num_results=mysql_num_rows($result);
if($num_results)
//echo '<p> Number of Employee found: '.$num_results.'</p>';
for($i=0;$i<$num_results;$i++)
{
$row=mysql_fetch_array($result);
echo '<p>';
//echo '<p>'.($i+1).'. Read the following information to understand more:.';
echo $row['suggetion'];

}
else
{
echo '<h3>There is no such result XX</h3>';

}
?>
</body>
</html>

