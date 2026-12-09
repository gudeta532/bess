<HTML>
<body bgcolor="#999933">
<br>
<h3>New Announcements For Applicant: </h3>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM announcement",$db);
//echo '<center><table bgcolor="#cccccc">';
//echo'<TR><TD bgcolor="pink"  width="60"><B>Job Number</B></TR><TD bgcolor="pink"  width="60"><B>Announced By</B>
//</TR><TD bgcolor="pink"  width="60"><B>Announcement Type</B></TR><TD  bgcolor="pink" width="60"><B>Job Title</B>
//</TR><TD bgcolor="pink"  width="60"><B>From Date</B></TR><TD bgcolor="pink"  width="60"><B>To Date</B></TR>
//<TD bgcolor="pink"  width="60"><B>Responsibility</B></TR><TD bgcolor="pink"  width="60"><B>Qualification</B>
//</TR><TD bgcolor="pink"  width="60"><B>Exprience</B></TR><TD bgcolor="pink"  width="60"><B>Salary</B></TR>
//<TD  bgcolor="pink" width="60"><B>Minimum GPA</B></TR><TD  bgcolor="pink" width="60"><B>Quantity</B></TR>
//<TD  bgcolor="pink" width="60"><B>Terms Of Employee</B></TR><TD  bgcolor="pink" width="60"><B>Gender</B></TR>
//<TD  bgcolor="pink" width="60"><B>Announcement Date</B></TR><TD  bgcolor="pink" width="60"><B>Registration Start</B>
//</TR><TD  bgcolor="pink" width="60"><B>Registration End</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<center><table bgcolor="#cccccc" width=600>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Job Number</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Job_Number"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Announced By</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Announced_By"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Announcement Type</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Announcement_Type"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Job Title</B>';
echo '<td bgcolor="white" width="90">';
echo $myrow["Job_Title"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>From Date</B>';
echo '<td bgcolor="white" width="120">';
echo $myrow["From_Date"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>To Date</B>';
echo '<td bgcolor="white" width="70">';
echo $myrow["To_Date"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Responsibility</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Responsibility"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Qualification</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Qualification"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Exprience</B>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Exprience"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD bgcolor="pink"  width="60"><B>Salary</B>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Salary"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Minimum GPA</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Minimum_GPA"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Quantity</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Quantity"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Terms Of Employee</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Terms_Of_Employee"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Gender</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Gender"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Announcement Date</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Announcement_Date"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Registration Start</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Registration_Start"];
echo '</td>';
echo '</tr>';
echo '<tr>';
echo '<TD  bgcolor="pink" width="60"><B>Registration End</B>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Registration_End"];
echo '</td>';
echo"</tr>";
echo "</TABLE>";
}

echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
</body>
</HTML>

