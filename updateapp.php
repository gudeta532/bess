<html>
<head><link rel="stylesheet" href="style.css"></head>
<body bgcolor="yellow">
<a href="update12.html"><i><b> Go back to form</B></i> </a><br>

<?php
$con = mysql_connect('localhost','root','');








if(!$con)
{

  die('Not Connect:'.mysql_error());
}

mysql_select_db("personnel",$con);
$fname=$_POST['number'];
$lname=$_POST['numbers'];
$mname=$_POST['section'];
$nation=$_POST['quantity'];
$address=$_POST['type'];
$telephone=$_POST['date1'];
$status=$_POST['approve'];
$ID=$_POST['date'];

if(empty($fname))
{

  echo "use key to update approval Number";


}
else
{
 
   $insert = "UPDATE approval set Requisition_Number='$lname' || Requisition_Number='Requisition_Number' , Requisition_Section= '$mname' ,Quantity='$nation' || Quantity='Quantity' ,Requisition_Type= '$address' ,Requisition_Date= '$telephone' || Requisition_Date='Requisition_Date' ,Approved= '$ID' ,Approved_Date= '$status'  WHERE Approval_Number=$fname";
   if(mysql_query($insert,$con))
   {
     echo "Your data is successfully updated";
   
   }
   else
   {
   
     echo "NoT Updated";
   }
   

}
mysql_close($con);
?>
</body>
</html>