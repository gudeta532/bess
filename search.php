<html>
<head>
<title>Book Search</title>
</head>
<body>
<h1> Book Search Results</h1>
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
echo '<p> Number of books found: '.$num_results.'</p>';
for($i=0;$i<$num_results;$i++)
{
$row=mysql_fetch_array($result);
echo '<p><strong>'.($i+1).'. Title: ';
echo $row['title'];
echo '</strong><br />&nbsp;&nbsp;&nbsp;&nbsp;Author: ';
echo $row['author'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;ISBN: ';
echo $row['isbn'];
echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Price: ';
echo $row['price'];
echo '<p>';
}
?>
</body>
</html>
