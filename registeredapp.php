<HTML>
<body bgcolor="silver">
<br>
<h3>Registered Applicant Report in to the systems: </h3>
<br>
<form  action="deleteregister.php" method="post">
Delete Employee by their ID<input type="text" name="employee">
<input type="submit"value="Delete">
</form>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM applicantregister",$db);
echo '<center><table bgcolor="white">';
echo'<TR><TD bgcolor="pink"  width="60"><B>First Name</B><TD bgcolor="pink"  width="60"><B>Last Name</B><TD bgcolor="pink"  width="60"><B>Mother Name</B><TD  bgcolor="pink" width="60"><B>Nationality</B><TD bgcolor="pink"  width="60"><B>Address</B><TD bgcolor="pink"  width="60"><B>Telephone</B><TD bgcolor="pink"  width="60"><B>Status</B><TD bgcolor="pink"  width="60"><B>Age</B><TD bgcolor="pink"  width="60"><B>Proffesional</B><TD bgcolor="pink"  width="60"><B>Sex</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["First_Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Last Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Mother Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Nationality"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Address"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Telephone"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Status"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Age"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Proffesional"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Sex"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>

</body>
</HTML>

