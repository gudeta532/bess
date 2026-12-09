<HTML>
<body bgcolor="silver">
<br>
<h3>screening Report For Section Head Or Manager: </h3>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM screened",$db);
echo '<center><table bgcolor="#cccccc">';
echo'<TR><TD bgcolor="pink"  width="60"><B>JOA_Number</B><TD bgcolor="pink"  width="60"><B>Screening Type</B><TD bgcolor="pink"  width="100"><B>Applicant Full Nmae</B><TD  bgcolor="pink" width="60"><B>Passed/Failed</B><TD bgcolor="pink"  width="60">Date</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["JOA_number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Screening_Type"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Applicant_Full_Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Passed/Failed"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Date"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
<input type="button" value="Print this page" onClick="window.print()" align="left" style="margin-left:-420px"  /><br>
</body>
</HTML>

