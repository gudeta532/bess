<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link rel="stylesheet" href="stee.css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>
<body bgcolor="silver">
<h2 align="center"><i><marquee bgcolor="#CC9900">Haramaya University Personnel requiritment and placement subsystems</marquee></i></h2>
<table ><tr><td width=500>
 <h2 align="center" ><I>Please Fill This Applicant Screening Form </I></h2>
<table  align="center">
<table bgcolor="silver" align="center"><tr>
<td><table align="center"  ><tr><td>
<table ><tr>
<td><table  bgcolor="#999999" align="center">
<tr><td>
<form action="screening.php" method="post">
</td></tr>
<tr><td>JOA-Number:</td><td><input type="text" name="joa"></td><td>score:</td><td><input type="text" name="number"></td></tr>
<tr><td>Announcement Type:</td><td><input type="text" name="type"></td>
<td>screeninig Type:</td><td><input type="text" name="screen"></td></tr>
<tr><td>Applicant Full name:</td><td><input type="text" name="fullname"></td>
<td>weigt(CGPA):</td><td><input type="text" name="gpa"></td><tr><td>Applicant_ID:</td><td><input type="text" name="applicant"></td>
<td>Date:</td><td> <input type="text" name="date"></td></tr>
</tr>

</table></td></tr><td align="center" bgcolor="#666666">
<input type="submit"value="save "> 
<input type="reset"value="Reset"> 
</td></tr></table>
</tr>
</tr></tr></table>
</table>
</td><td>

</table>
<?php
$Applicant_ID=$_POST['applicant'];
$Announcement_Type = $_POST['type'];
$Applicant_Full_name=$_POST['fullname'];
$Date=$_POST['date'];
$JOA_Number=$_POST['joa'];
$screeninig_Type=$_POST['screen'];
$weigt_CGPA=$_POST['gpa'];
$score=$_POST['number'];

if(!$Applicant_ID || !$Announcement_Type || !$Applicant_Full_name || !$Date || !$JOA_Number || !$screeninig_Type || !$weigt_CGPA || !$score)
{
echo '<h3>You have not entered details..please try again.</h3>';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("personnel",$dbhandle);
$query="insert into screening values
('".$Applicant_ID."','".$Announcement_Type."','".$Applicant_Full_name."','".$Date."','".$JOA_Number."','".$screeninig_Type."','".$weigt_CGPA."','".$score."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Screening is inserted into the database.';
}
else
{
echo 'Error try again.';
}
?>







</body>

</html>
