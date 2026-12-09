<HTML>
<body bgcolor="silver">
<br>
<h3>placement Report For Section Head Or Manager: </h3>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM announcement",$db);
echo '<center><table bgcolor="white">';
echo'<TR><TD bgcolor="pink"  width="60"><B>Job_Number</B><TD bgcolor="pink"  width="60"><B>Announced_By</B>
<TD bgcolor="pink"  width="60"><B>Announcement_Type</B><TD  bgcolor="pink" width="60"><B>Job_Title</B>
<TD bgcolor="pink"  width="60"><B>From_Date</B><TD bgcolor="pink"  width="60"><B>To_Date</B>
<TD bgcolor="pink"  width="60"><B>Responsibility</B><TD bgcolor="pink"  width="60"><B>Qualification</B>


<TD bgcolor="pink"  width="60"><B>Exprience</B><TD bgcolor="pink"  width="60"><B>Salary</B>
<TD bgcolor="pink"  width="60"><B>Minimum_GPA</B><TD  bgcolor="pink" width="60"><B>Quantity</B>
<TD bgcolor="pink"  width="60"><B>Terms_Of_Employee</B><TD bgcolor="pink"  width="60"><B>Gender</B>
<TD bgcolor="pink"  width="60"><B>Announcement_Date</B><TD bgcolor="pink"  width="60"><B>Registration_Start</B>
<TD bgcolor="pink"  width="60"><B>Registration_End</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Job_Number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Announced_By"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Announcement_Type"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Job_Title"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["From_Date"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["To_Date"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Responsibility"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Qualification"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Exprience"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Salary"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Minimum_GPA"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Quantity"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Terms_Of_Employee"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Gender"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Announcement_Date"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Registration_Start"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Registration_End"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
<input type="button" value="Print this page" onClick="window.print()" align="left" style="margin-left:-420px"  /><br>
</body>
</HTML>

