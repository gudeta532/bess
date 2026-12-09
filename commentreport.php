<HTML>
<body bgcolor="#99CC99">
<br>
<h3>Applicant Feedback </h3>
<br>
<html>
<head>
<link rel="stylesheet" href="stee.css">
<title>Personnel Deletion Form</title>
<link rel="stylesheet" href="style.css">
</head>
<form  action="deletecoment.php" method="post">
Enter name to delete title<input type="text" name="numbers">
<input type="submit"value="Delete">
</form>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM commement",$db);
echo '<center><table bgcolor="white" border=1>';
echo'<TR><TD bgcolor="pink"  width="60"><B>Name</B><TD bgcolor="pink"  width="60"><B>email</B><TD bgcolor="pink"  width="60"><B>country</B><TD  bgcolor="pink" width="60"><B>phone Number</B><TD bgcolor="pink"  width="60"><B>comment</B>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["user_name"];
echo '</td>';

echo '<td bgcolor="white" width="60">';
echo $myrow["E_mail"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["country"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["phone_Number"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["comment"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
</body>
</HTML>

