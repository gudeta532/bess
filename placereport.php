<HTML>
<body bgcolor="silver">
<br>
<h3>placement Report For Section Head Or Manager: </h3>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM placement",$db);
echo '<center><table bgcolor="white">';
echo'<TR><TD bgcolor="pink"  width="60"><B>Job_Number</B><TD bgcolor="pink"  width="60"><B>Type_of_employee</B><TD bgcolor="pink"  width="60"><B>Employee_ID</B><TD  bgcolor="pink" width="60"><B>Terms_of_Employee</B><TD bgcolor="pink"  width="60"><B>Position_Title</B><TD bgcolor="pink"  width="60"><B>Department</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Job_Number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Type_of_employee"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Employee_ID"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Terms_of_Employee"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Position_Title"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Department"];
echo '</td>';

echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
<input type="button" value="Print this page" onClick="window.print()" align="left" style="margin-left:-420px"  /><br>
</body>
</HTML>

