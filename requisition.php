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
<table width=690 bgcolor="#CCCCCC">
<form action="requisition.php" method="post">
<tr><td> Job Number </td><td> <input type="text" name="number" onkeypress="return isNumberKey(event)"></td>
<td>Approval Number</td><td> <input type="text" name="numbers" onkeypress="return isNumberKey(event)"></td><br>
</tr>
<tr><td>
Requisition Number:  </td><td>  <input type="text" name="requisition" onkeypress="return isNumberKey(event)"><br></td>
<td>position:</td><td><input type="text" name="position" onkeypress="return alpha(event)"></td></tr>
<tr><td>
Requisition section:  </td><td>  <input type="text" name="section" onkeypress="return alpha(event)"><br></td>
<td>qualification:</td><td><input type="text" name="quality" onkeypress="return alpha(event)"></td></tr>
<tr><td>
Quantity: </td><td> <input type="text" name="quantity" onkeypress="return isNumberKey(event)"><br>
</td><td>Terms of Employee</td><td><select name="terms"><br>
                  <option >Temporary</option>
                  <option >Permenent</option>
                   <option >Contrat</option>
                  </select></td></tr>
<tr><td>
Requisition type: </td><td><input type="text" name="type" onkeypress="return alpha(event)"><br></td><td>
Requisition Date: </td><td><input type="text" name="date"> </td></tr>
<tr><td>Type of Job </td><td> <select name="job">
                  <option >Administration</option>
                  <option >Acadamic</option>
                
                  </select></td></tr>
</td></tr>
<tr><td align="center" bgcolor="#666666">
<input type="submit" value="Register"> 
<input type="reset"value="Reset"> 
</td></tr></form></table>
<?php
$Job_Number=$_POST['number'];
$Approval_Number=$_POST['numbers'];
$Type_of_Job=$_POST['job'];
$Requisition_Number=$_POST['requisition'];
$position=$_POST['position'];
$Requisition_section=$_POST['section'];
$qualification=$_POST['quality'];
$Quantity=$_POST['quantity'];
$Terms_of_Employee=$_POST['terms'];
$Requisition_Type=$_POST['type'];
$Requisition_Date=$_POST['date'];

if(!$Job_Number || !$Approval_Number || !$Type_of_Job || !$Requisition_Number || !$position || !$Requisition_section || !$qualification || !$Quantity|| !$Terms_of_Employee || !$Requisition_Type || !$Requisition_Date )
{
echo '<h3>You have not entered all information..please try again.</h3>';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("personnel",$dbhandle);
$query="insert into Requisition values
('".$Job_Number."','".$Approval_Number."','".$Type_of_Job."','".$Requisition_Number."','".$position."','".$Requisition_section."','".$qualification."','".$Quantity."','".$Terms_of_Employee."','".$Requisition_Type."','".$Requisition_Date."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Personnel inserted into the database.';
}
else
{
echo 'Congragulation!!! You are registered succesfully into the database';
}
?>







</body>

</html>
