<HTML>
<body bgcolor="silver">
<br>
<h3>placement Report For Section Head Or Manager: </h3>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("Personnel",$db);
$result = mysql_query("SELECT * FROM approval",$db);
echo '<center><table bgcolor="white">';
echo'<TR><TD bgcolor="pink"  width="60"><B>Approval_Number</B><TD bgcolor="pink"  width="60"><B>Requisition_Number</B>
<TD bgcolor="pink"  width="60"><B>Requisition_Section</B><TD  bgcolor="pink" width="60"><B>Quantity</B>
<TD bgcolor="pink"  width="60"><B>Requisition_Type</B><TD bgcolor="pink"  width="60"><B>Requisition_Date</B>
<TD bgcolor="pink"  width="60"><B>Approved</B><TD bgcolor="pink"  width="60"><B>Approved_Date</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Approval_Number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Requisition_Number"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Requisition_Section"];
echo '</td>';
echo '<td bgcolor="white" width="60">';
echo $myrow["Quantity"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Requisition_Type"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Requisition_Date"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Approved"];
echo '</td>';
echo '<td bgcolor="white" width="70">';
echo $myrow["Approved_Date"];
echo '</td>';

echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='homepage.html '><h1> </a></h1> ";

?>
<input type="button" value="Print this page" onClick="window.print()" align="left" style="margin-left:-420px"  /><br>
</body>
</HTML>

