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
<h3 align="center"><I><marquee bgcolor="#3399FF">Applicant Screening  Form</marquee></I></h3>
<table ><tr><td width=560 align="center" bgcolor="#999999">
<h4 align="center">Search and Delete</h4>
<form action="searchscreen.php" method="post">
Search with JOA_Number:<input type="text" name="ID" onkeypress="return isNumberKey(event)"> <input type="submit"value="search"></form>
<form action="deletescreen.php" method="post">Delete with JOA_Number:<input type="text" name="ID" onkeypress="return isNumberKey(event)"><input type="submit"value="Delete "></form>
</td></tr>
<table bgcolor="#999999"><tr>
<td><table align="center"><tr><td>
<table align="center"><tr>
<td><table  bgcolor="#999999" >
<tr><td>
<form action="screened.php" method="post">
</td></tr>
<h4 align="center">Please fill the following form to To show Result of screen to the applicant</h4>
<tr>
<td>JOA-Number: </td><td><input type="text" name="joa" onkeypress="return isNumberKey(event)"></td><td> Date:</td><td> <input type="text" name="date"></td></tr>
<td>screeninig Type:</td><td><input type="text" name="screen" onkeypress="return alpha(event)"></td>
<td>Select The option:</td><td><select name="pass"><option>Passed</option>
                                           <option>Failed</option>
										   </sect></td></tr>
<tr><td>Applicant Full name:</td><td><input type="text" name="fullname" onkeypress="return alpha(event)"></td>
</tr>

</table></td></tr><td align="center" bgcolor="#666666" >
<input type="submit"value="save "> 
<input type="submit"value="Update "> 
<input type="reset"value="Reset"> 
</td></tr></table>
</tr>
</form>
</tr></tr></table>
</table>
</td><td>
</td></tr>
</table>
<?php
$JOA_Number=$_POST['joa'];
$Screening_Type=$_POST['screen'];
$Name=$_POST['fullname'];
$Option=$_POST['pass'];
$Date=$_POST['date'];
if(!$JOA_Number || !$Screening_Type || !$Name || !$Option || !$Date)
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
$query="insert into screened values
('".$JOA_Number."','".$Screening_Type."','".$Name."','".$Option."','".$Date."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' screened applicant is inserted into the database.';
}
else
{
echo 'Congragulation!!! You have sreened succesfully the The Applicant.';
}
?>







</body>

</html>
