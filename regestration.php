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
alert("not char");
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
<table  bgcolor="#999999"><tr>
<td widht=0><table >
<h3><marquee bgcolor="#669900">Haramaya University Personnel Management Form</marquee></h3><br>
<tr><td>
<table ><tr>
<td><table  bgcolor="#999999">
<tr><td>
<form action="regestration.php" name="form_name" method="post" onsubmit="return Length_TextField_Validator()">
</td></tr>
<tr><td>
First Name:</td><td><input type="text" name="name" onkeypress="return alpha(event)"></td>
<td>sex:</td>
           <td>
<select name="sex">
            <option >Male</option>
            <option >Female</option>
</select>
</td></tr>
<tr><td>Middle Name:</td><td><input type="text" name="midle" onkeypress="return alpha(event)"></td>
             <td>Registration Date:</td><td><input type="text" name="date"></td></tr>
<tr><td>Last Name:</td><td> <input type="text" name="last" onkeypress="return alpha(event)"></td>
            <td>Birth Date</td><td><input type="text" name="birth"></td></tr>
<tr><td>Age:</td><td><input type="text" name="age" onkeypress="return isNumberKey(event)"></td>
          <td>JOA-Number</td><td><input type="text" name="job" onkeypress="return isNumberKey(event)"></td></tr></tr>
<tr><td>Nationality:</td><td><input type="text" name="nation" onkeypress="return alpha(event)"></td></tr>
<tr><td>Marital Status:</td><td><input type="text" name="status" onkeypress="return alpha(event)"></td></tr>    
</table></td></tr></table>
</td>
<td><table  bgcolor="#999999"><tr><td><table ><tr><td>
<h2><i>External Information</i></h2>
<tr><td>Type of Education:</td><td><input type="text" name="education" onkeypress="return alpha(event)"></td></tr>
<tr><td>Department:             </td><td> <input type="text" name="department" onkeypress="return alpha(event)"></td></tr>
<tr><td>Previous Employee:           </td><td><input type="text" name="employee" onkeypress="return alpha(event)"></td></tr>
<tr><td>Position Title:           </td><td><input type="text" name="position" onkeypress="return alpha(event)"></td></tr>
<tr><td>Level Of Education:           </td><td><input type="text" name="level" onkeypress="return alpha(event)"></td></tr>
</td></tr></table></td></tr></table> </td>
</table>
</tr>
<tr><td><table  bgcolor="#999999"><tr><td>
<table><tr><td><h2><i>Permanet Address</i></h2></td></tr>                                                      
<tr><td>country:</td><td><select name="term">
            <option >Ethiopia</option>
            <option >Canada</option>
	    <option >India</option>
</select>
</td><td>Home Phone::</td><td><input type="text" name="phone" onkeypress="return isNumberKey(event)" ></td></tr>
<tr><td>state:</td><td><input type="text" name="state" onkeypress="return alpha(event)"></td><td>Office phone::</td><td><input type="text" name="office" onkeypress="return isNumberKey(event)"></td></tr>
<tr><td>Zone:             </td><td> <input type="text" name="zone" onkeypress="return alpha(event)"></td></tr>
<tr><td>City:           </td><td><input type="text" name="city" onkeypress="return alpha(event)"></td><td>Mobile Phone::</td><td><input type="text" name="mobile" onkeypress="return isNumberKey(event)"></td></</tr>
<tr><td>Woreda:   </td><td> <input type="text" name="woreda" onkeypress="return alpha(event)"></td><td>Postal Address::</td><td><input type="text" name="postal"></td>
</tr>
<tr><td>Kebele:       </td><td><input type="text" name="kebele"></td><td>Applicant ID::</td><td><input type="text" name="applicant"></td></tr>
</td></tr></table></td></tr></table></td>
<tr><td align="center" bgcolor="#6666FF">
<input type="submit"value="submit"> 
 <input type="reset"value="Reset"> 
  </td></tr></form> 
  <form action="updaterecord.html" name="form_name" method="post">
  <tr><td align="center" bgcolor="#6666FF"><input type="submit" value="update">   </td></tr></form>
 
</table> 

</form> 
</td></tr>
</td></tr></table></td></tr></table></td>
</tr></tr>
</table>
</td></tr></tr>
</table><br>
<table align="center"><tr><td >Enter Employee ID Search</td><td bgcolor="#6666FF">
 <form action="searchEmployee.php" method="post">
 <input type="text" name="title"><input type="submit" value="search"></form></td><tr>
 <tr><td >Enter Employee ID To Delete</td><td bgcolor="#6666FF">
 <form action="deleterEmployee.php" method="post">
 <input type="text" name="search"><input type="submit" value="delete"></form></td></tr></table>

<?php
$Applicant_ID=$_POST['applicant'];
$First_Name=$_POST['name'];
$Middle_Name=$_POST['midle'];
$Last_Name=$_POST['last'];
$Age=$_POST['age'];
$Nationality=$_POST['nation'];
$Marital_Status=$_POST['status'];
$Sex=$_POST['sex'];

$Registration_Date=$_POST['date'];
$Birth_Date=$_POST['birth'];
$JOA_Number=$_POST['job'];
$Country=$_POST['term'];
$State=$_POST['state'];

$Zone=$_POST['zone'];
$City=$_POST['city'];
$Woreda=$_POST['woreda'];
$Kebele=$_POST['kebele'];
$Home_Phone=$_POST['phone'];
$Office_Phone=$_POST['office'];
$Mobile_Phone=$_POST['mobile'];
$Postal_Address=$_POST['postal'];
$Type_Of_Education=$_POST['education'];
$Department=$_POST['department'];
$Previous_Employee=$_POST['employee'];
$Position_Title=$_POST['position'];
$Level_Of_Education=$_POST['level'];

if(!$Applicant_ID || !$First_Name || !$Middle_Name || !$Last_Name || !$Age || !$Nationality || !$Marital_Status || !$Sex|| !$Registration_Date  || !$Birth_Date || !$JOA_Number ||
 !$Country || !$State || !$Zone|| !$City || !$Woreda || !$Kebele || !$Home_Phone || !$Office_Phone || !$Mobile_Phone || !$Postal_Address ||  !$Type_Of_Education || !$Department || !$Previous_Employee || !$Position_Title || !$Level_Of_Education)
{
echo '<h3>You have not entered details..please try again.<h3>';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("personnel",$dbhandle);
$query="insert into regestration values
('".$Applicant_ID."','".$First_Name."','".$Middle_Name."','".$Last_Name."','".$Age."','".$Nationality."','".$Marital_Status."','".$Sex."',
'".$Registration_Date."','".$Birth_Date."','".$JOA_Number."','".$Country."','".$State."','".$Zone."','".$City."','".$Woreda."','".$Kebele."',
'".$Home_Phone."','".$Office_Phone."','".$Mobile_Phone."','".$Postal_Address."','".$Type_Of_Education."','".$Department."','".$Previous_Employee."','".$Position_Title."','".$Level_Of_Education."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Employee is Recorded into the database.';
}
else
{
echo 'You have not Recorded Employee try again!.';
}
?>







</body>

</html>
