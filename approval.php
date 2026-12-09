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
<table >
<tr>

<td width=580>
<table bgcolor="#999999" width=700>
<tr><td>

<I><h2 align="center"><marquee bgcolor="#3366FF">Requisition Approval</marquee></h2></I>
<table border=1 align="center">
<tr><td>
<table bgcolor="#666666" align="center" >
<form action="searchapprov.php" method="post">
<tr><td> search with Approval Number</td><td><input type="text" name="approval">
<input type="submit"value="search"></td></tr></form>
<form action="deleteapprov.php" method="post">
<tr><td>Delete with Approval Number </td><td><input type="text" name="approval">
<input type="submit"value="Delete approved"></td></tr>
</form>
</table>
</td></tr>
</table>
<table  align="center" bgcolor="#CCCCCC" ><tr><td>
<form action="approval.php" method="post">
<table width=500>
<tr><td>
Approval Number:  </td><td>  <input type="text" name="number" onkeypress="return isNumberKey(event)"><br></td></tr>
<tr><td>
Requisition Number:  </td><td>  <input type="text" name="numbers" onkeypress="return isNumberKey(event)"><br></td></tr>
<tr><td>
Requisition section:  </td><td>  <input type="text" name="section" onkeypress="return alpha(event)"><br></td></tr>
<tr><td>
Quantity: </td><td> <input type="text" name="quantity" onkeypress="return isNumberKey(event)"><br></td></tr>
<tr><td>
Requisition type: </td><td><input type="text" name="type" onkeypress="return alpha(event)"><br></td></tr>
<tr><td>
Requisition Date: </td><td><input type="text" name="date1"> </td></tr>
<tr><td>
Approved:  </td><td><select name="approve"><br>
                  <option >Approved </option>
                  <option >Not Approved</option>
                  </select> <br> </td></tr>
<tr><td>
Approved Date: </td><td><input type="text" name="date">  </td></tr>
</td></tr></table>
</table>
</td>
</tr>
<tr><td bgcolor="#666600" align="center">
<input type="submit"value="Insert approved"> 
<input type="button"value="update approved"> 
<input type="reset"value="Reset"> </td></tr>
</td>
</tr>
</form>
</table>
<?php
$Approval_Number=$_POST['number'];
$Requisition_Number=$_POST['numbers'];
$Requisition_section=$_POST['section'];

$Quantity=$_POST['quantity'];
$Requisition_Type=$_POST['type'];
$Requisition_Date=$_POST['date'];
$Approved=$_POST['approve'];
$Approved_Date=$_POST['date1'];
if(!$Approval_Number || !$Requisition_Number || !$Requisition_section || !$Quantity || !$Requisition_Type || !$Requisition_Date || !$Approved|| !$Approved_Date)
{
echo '<h3>You have not entered details..please try again. </h3>';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("personnel",$dbhandle);
$query="insert into Approval values
('".$Approval_Number."','".$Requisition_Number."','".$Requisition_section."','".$Quantity."','".$Requisition_Type."','".$Requisition_Date."','".$Approved."','".$Approved_Date."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().' Approval is inserted into the database.';
}
else
{
echo 'Error try again.';
}
?>







</body>

</html>
