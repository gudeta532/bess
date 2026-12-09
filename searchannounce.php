<html>
<head>
<link rel="stylesheet" href="stee.css">
<title></title>
</head>
<body bgcolor="silver">
<form action="searchannounce.php" method="post">
Search with Job number:<input type="text" name="announ"> <input type="submit"value="search"></form>
<form action="deleteannounce.php" method="post">
Delete with Job number:<input type="text" name="announ"><input type="submit"value="Delete"></form>
<?php
//$searchtype=$_POST['a'];
$searchterm=$_POST['announ'];
$searchterm=trim($searchterm);
if(empty($searchterm))
{
	echo'<h3>Please enter search details.</h3>';
	exit;
}
@$db= mysql_pconnect('localhost','root','');
if(!$db)
{
	echo 'Error';
	exit;
}
mysql_select_db('Personnel',$db);
$query="select * from announcement where Job_Number='$searchterm'";
$result=mysql_query($query);
$num_results= mysql_num_rows($result);
if($num_results)
echo '<center><table bgcolor="white" >';
/*echo'<TR><TD bgcolor="pink"  width="60"><B>Job_Number</B><TD bgcolor="pink"  width="60"><B>Announced_By</B>
<TD  bgcolor="pink" width="60"><B>Announcement_Type</B><TD bgcolor="pink"  width="60"><B>Job_Title</B>
<TD bgcolor="pink"  width="60"><B>From_Date</B><TD bgcolor="pink"  width="60"><B>To_Date</B>
<TD  bgcolor="pink" width="60"><B>Responsibility</B><TD bgcolor="pink"  width="60"><B>Qualification</B>
<TD  bgcolor="pink" width="60"><B>Exprience</B><TD bgcolor="pink"  width="60"><B>Salary</B>
<TD  bgcolor="pink" width="60"><B>Minimum_GPA</B><TD bgcolor="pink"  width="60"><B>Quantity</B>
<TD  bgcolor="pink" width="60"><B>Terms Of Employee</B><TD bgcolor="pink"  width="60"><B>Gender</B>
<TD  bgcolor="pink" width="60"><B>Announcement Date</B><TD bgcolor="pink"  width="60"><B>Registration Strat</B>
<TD  bgcolor="pink" width="60"><B>Registration End</B></TR>';*/
//echo '<p>The Announcement message found: </p>';


for($i=0;$i<$num_results;$i++)
{
echo'<TR><TD bgcolor="pink"  width="60"><B>Job_Number</B><TD bgcolor="pink"  width="60"><B>Announced_By</B>
<TD  bgcolor="pink" width="60"><B>Announcement_Type</B><TD bgcolor="pink"  width="60"><B>Job_Title</B>
<TD bgcolor="pink"  width="60"><B>From_Date</B><TD bgcolor="pink"  width="60"><B>To_Date</B>
<TD  bgcolor="pink" width="60"><B>Responsibility</B><TD bgcolor="pink"  width="60"><B>Qualification</B>
<TD  bgcolor="pink" width="60"><B>Exprience</B><TD bgcolor="pink"  width="60"><B>Salary</B>
<TD  bgcolor="pink" width="60"><B>Minimum_GPA</B><TD bgcolor="pink"  width="60"><B>Quantity</B>
<TD  bgcolor="pink" width="60"><B>Terms Of Employee</B><TD bgcolor="pink"  width="60"><B>Gender</B>
<TD  bgcolor="pink" width="60"><B>Announcement Date</B><TD bgcolor="pink"  width="60"><B>Registration Strat</B>
<TD  bgcolor="pink" width="60"><B>Registration End</B></TR>';
$row=mysql_fetch_array($result);
echo '<tr>';
echo '<td bgcolor="white" width="60">';
//echo '<p><strong>'.($i+1).'. Job Number:';
echo $row['Job_Number'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br/>&nbsp;&nbsp;&nbsp;&nbsp;Requisition Number:';
echo $row['Announced_By'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<strong><br />&nbsp;&nbsp;&nbsp;&nbsp;Requisition Section:';
echo $row['Announcement_Type'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Quantity:';
echo $row['Job_Title'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Requisition Type:';
echo $row['From_Date'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Requisition Date:';
echo $row['To_Date'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Responsibility'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Qualification'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Exprience'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Salary'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Minimum_GPA'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Quantity'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Terms_Of_Employee'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Gender'];
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Announcement_Date'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Registration_Start'];
echo '</td>';
echo '<td bgcolor="white" width="60">';
//echo '<br />&nbsp;&nbsp;&nbsp;&nbsp;Approved Date: ';
echo $row['Registration_End'];
echo '</td>';
echo '<tr>';
echo '<p>';
}
if(!$num_results)
{
echo '<h3>does not exist try with another<h3>';
}
echo "</TABLE>";
?>
</body>
</html>
