<HTML>
<body bgcolor="#99CC99">
<br>
<h3>Requisition Report For Personnel Officer: </h3>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM requisition",$db);
echo '<center><table bgcolor="white" >';
echo'<TR><TD bgcolor="pink"  width="60"><B>Job Number</B><TD bgcolor="pink"  width="60"><B>Approved Number</B><TD bgcolor="pink"  width="60"><B>Type of Job</B><TD  bgcolor="pink" width="60"><B>Requisition Number</B><TD bgcolor="pink"  width="60"><B>Position</B><TD bgcolor="pink"  width="60"><B>Requisition Section</B><TD bgcolor="pink"  width="60"><B>Qualification</B><TD bgcolor="pink"  width="60"><B>Quantity</B><TD bgcolor="pink"  width="60"><B>Terms of Employee</B><TD bgcolor="pink"  width="60"><B>Requisition Type</B><TD  bgcolor="pink" width="60"><B>Requisition Date</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Job_Number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Approval_Number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Type_of_Job"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Requisition_Number"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["position"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Requisition_section"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["qualification"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Quantity"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Terms_of_Employee"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Requisition_type"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Requisition_Date"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
</body>
</HTML>

