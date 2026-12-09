<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link rel="stylesheet" href="stee.css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script type="text/javascript">
<!--
function alpha(e) {
var k;
document.all ? k = e.keyCode : k = e.which;
return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8);
alert('not char');
}
// -->
</script>
<SCRIPT language=Javascript>
      <!--
      function isNumberKey(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

         return true;
      }
      //-->
   </SCRIPT>
</head>
<body bgcolor="silver">
<h2><marquee bgcolor="#33CCFF">Vacance announcement form</marquee></h2>
<table  bgcolor="#CCCCCC">
<tr>
<td bgcolor="green" align="center">
<form action="searchannounce.php" method="post">
Search with Job number:<input type="text" name="announ"> <input type="submit"value="search"></form>
<form action="deleteannounce.php" method="post">
Delete with Job number:<input type="text" name="announ"><input type="submit"value="Delete"></form>
</td></tr>
<tr><td>
<table align="center"><tr><td>
<table ><tr>

<td><table width=100 height=100 bgcolor="#CCCCCC">

<tr><td>
<form action="announcement.php" method="post">
<I><h4>INFORMATION ANNOUNCEMENT FORM</h4></I></td></tr>
<tr><td>Job number:</td><td><input type="text" name="number" onkeypress="return isNumberKey(event)"></td></tr>
<tr><td>Announced by:</td><td><input type="text" name="announ" onkeypress="return alpha(event)"></td></tr>
<tr><td>Announcement type:             </td><td> <input type="text" name="type" onkeypress="return alpha(event)"></td></tr>
<tr><td>Job title:           </td><td><input type="text" name="title" onkeypress="return alpha(event)"></td></tr>



</table></td></tr></table>
</td>

<td><table  bgcolor="#CCCCCC"><tr><td><table width=100 height=100 ><tr><td>
<tr><td><h2><i>Registration schedule</i><h2></td></tr>
<tr><td>From date:</td><td><input type="text" name="start"></td></tr>
<tr><td>To date:             </td><td> <input type="text" name="end"></td></tr>
 
</td></tr></table></td></tr></table></td>
</tr>

<tr><td><table  bgcolor="#CCCCCC"><tr><td>
<table><tr><td>
<tr><td>Duities and responsibilities:</td><td><input type="text" name="responsible" onkeypress="return alpha(event)"></td></tr>
<tr><td>Qualification:</td><td><input type="text" name="qualification" onkeypress="return alpha(event)"></td></tr>
<tr><td>Exprience:             </td><td> <input type="text" name="exprience" onkeypress="return alpha(event)"></td></tr>
<tr><td>Salary:           </td><td><input type="text" name="salar" onkeypress="return isNumberKey(event)"></td></tr>
<tr><td>minimum GPA:   </td><td> <input type="text" name="gpa" onkeypress="return isNumberKey(event)"></td></tr>
<tr><td>Quantity:       </td><td><input type="text" name="quantity" onkeypress="return isNumberKey(event)"></td></tr>
<tr><td>Terms of Employee:</td><td><select name="term">
            <option >Permenent</option>
            <option >Temporary</option>
	    <option >Contract</option>
</select></td></tr> 
<tr><td>Gender:</td><td><select name="sex">
            <option >Male</option>
            <option >Female</option>
</select></td></tr>  
</td></tr></table></td></tr></table></td>

<td><table  bgcolor="#CCCCCC"><tr><td><table ><tr><td>

<tr><td>Announcement date:</td><td><input type="text" name="Announcemet_date"></td></tr>
<tr><td>Registration Start:             </td><td> <input type="text" name="Rstart"></td></tr>
<tr><td>Registration End:           </td><td><input type="text" name="Rend"></td></tr>
 
<tr>
<tr><td>           </td></tr>
<tr><td>             </td></tr>
<tr><td>            </td></tr>
<tr bgcolor="green">
<td align="center">
</td></tr></tr>
</table><td>

</td></td></tr></tr>

</table>
</table>
</table>
<table><tr><td bgcolor="#3399FF">
<td><input type="submit"value="Insert"> </td> 
<td><input type="reset"value="Reset"> </td></form></td></tr></table>
<?php
$Job_Number=$_POST['number'];
$Announced_By=$_POST['announ'];
$Announcement_Type=$_POST['type'];
$Job_Title=$_POST['title'];
$From_Date=$_POST['start'];
$To_Date=$_POST['end'];
$Responsibilities=$_POST['responsible'];
$Qualification=$_POST['qualification'];

$Exprience=$_POST['exprience'];
$Salary=$_POST['salar'];
$Minimum_GPA=$_POST['gpa'];
$Quantity=$_POST['quantity'];
$Terms_Of_Employee=$_POST['term'];
$Gender=$_POST['sex'];
$Announcement_Date=$_POST['Announcemet_date'];
$Registration_start=$_POST['Rstart'];
$Registration_End=$_POST['Rend'];
if(!$Job_Number || !$Announced_By || !$Announcement_Type || !$Job_Title || !$From_Date || !$To_Date || !$Responsibilities|| !$Qualification  || !$Exprience || !$Salary || !$Minimum_GPA || !$Quantity || !$Terms_Of_Employee|| !$Gender || !$Announcement_Date || !$Registration_start || !$Registration_End)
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
$query="insert into announcement values
('".$Job_Number."','".$Announced_By."','".$Announcement_Type."','".$Job_Title."','".$From_Date."','".$To_Date."','".$Responsibilities."','".$Qualification."','".$Exprience."','".$Salary."','".$Minimum_GPA."','".$Quantity."','".$Terms_Of_Employee."','".$Gender."','".$Announcement_Date."','".$Registration_start."','".$Registration_End."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Announcement is inserted into the database.';
}
else
{
echo '<h3>Announcement is not Inserted to Database Successfully: <h3>.';
}
?>
</body>

</html>
