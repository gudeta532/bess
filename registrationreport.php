<HTML>
<body bgcolor="#999933">
<br>
<h3>General Report Of The Employee: </h3>
<br>
<form  action="deleteemployee.php" method="post">
Delete Employee by their ID<input type="text" name="employe">
<input type="submit"value="Delete">
</form>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM regestration",$db);
echo '<center><table bgcolor="#cccccc">';
echo'<TR><TD  bgcolor="pink" width="60"><B>Applicant_ID</B><TD bgcolor="pink"  width="60"><B>First_Name</B><TD bgcolor="pink"  width="60"><B>Middle_Name</B><TD bgcolor="pink"  width="60"><B>Last_Name</B><TD  bgcolor="pink" width="60"><B>Age</B><TD bgcolor="pink"  width="60">
<B>Nationality</B><TD bgcolor="pink"  width="60"><B>Marital_Status</B><TD bgcolor="pink"  width="60"><B>sex</B><TD bgcolor="pink"  width="60"><B>Registration_Date</B><TD bgcolor="pink"  width="60"><B>Birth_Date</B>
<TD bgcolor="pink"  width="60"><B>JOA_Number</B><TD bgcolor="pink"  width="60"><B>Country</B><TD  bgcolor="pink" width="60"><B>state</B><TD  bgcolor="pink" width="60"><B>zone</B><TD  bgcolor="pink" width="60"><B>city</B><TD  bgcolor="pink" width="60"><B>woreda</B><TD  bgcolor="pink" width="60"><B>kebele</B><TD  bgcolor="pink" width="60"><B>Home_Phone</B>
<TD  bgcolor="pink" width="60"><B>office_Phone</B><TD  bgcolor="pink" width="60"><B>Mobile_Phone</B><TD  bgcolor="pink" width="60"><B>Postal_Address</B><TD  bgcolor="pink" width="60"><B>Type_Of_Education</B><TD  bgcolor="pink" width="60"><B>Department</B>
<TD  bgcolor="pink" width="60"><B>Previous_Employee</B><TD  bgcolor="pink" width="60"><B>Position_Title</B><TD  bgcolor="pink" width="60"><B>Level_Of_Education</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Applicants_ID"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["First_Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Middle_Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Last_Name"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Age"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Nationality"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Marital_Status"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Sex"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Registration_Date"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Birth_Date"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["JOA_Number"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Country"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["State"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Zone"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["City"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Woreda"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Kebele"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Home_Phone"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Office_Phone"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Mobile_Phone"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Postal_Address"];
echo '</td>';

echo '<td bgcolor="white" width="60">';
echo $myrow["Type_Of_Education"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Department"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Previous_Employee"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Position_Title"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Level_Of_Education"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
<input type="button" value="Print this page" onClick="window.print()" align="left" style="margin-left:-420px"  /><br>
</body>
</HTML>

