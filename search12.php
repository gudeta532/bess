<html>
<head>
<title></title>
<link rel="stylesheet" href="style.css">
</head>
<body bgcolor="yellow">
<a href="customer info.html"> Go back </a>
<h1>  Search Results Are</h1>
<?php
$searchtype=$_POST['searchtype'];
$searchterm=$_POST['searchterm'];
$searchterm=trim($searchterm);
if(empty($searchtype) || empty($searchterm))
{
	echo'Please enter search details.';
	exit;
}
@ $db= mysql_pconnect('localhost','root','');
if(!$db)
{
	echo 'Error';
	exit;
}
mysql_select_db('applicant');
$query="select * from register where ".$searchtype." like '%".$searchterm."%'";
$result=mysql_query($query);
$num_results=mysql_num_rows($result);
if($num_results)
echo '<p> Number of Employee found: '.$num_results.'</p>';

for($i=0;$i<$num_results;$i++)
{
$row=mysql_fetch_array($result);
echo '<p><strong>'.($i+1).'. First Name:>>';
echo $row['first'];
echo '<br/>&nbsp;&nbsp;&nbsp;&nbsp;Last Name:>> ';
echo $row['last'];
echo '<strong><br />&nbsp;&nbsp;&nbsp;&nbsp;Mother Name:>> ';
echo $row['mother'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;ID:>> ';
echo $row['ID'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Nationality:>> ';
echo $row['nation'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Address:>> ';
echo $row['address'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Telephone:>> ';
echo $row['telephone'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;status:>> ';
echo $row['status'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Profession:>> ';
echo $row['profession'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Gender:>> ';
echo $row['sex'];

echo '<p>';
}
?>
</body>
</html>
