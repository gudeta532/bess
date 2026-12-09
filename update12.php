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

mysql_select_db("applicant",$con);
$fname=$_POST['first'];
$lname=$_POST['last'];
$mname=$_POST['mother'];
$nation=$_POST['nation'];
$address=$_POST['add'];
$telephone=$_POST['tele'];
$status=$_POST['stat'];
$ID=$_POST['id'];
$profession=$_POST['prof'];
$sex=$_POST['sex'];
if(empty($fname)||empty($lname)||empty($mname)||empty($nation)||empty($address)||empty($telephone)||empty($status)||empty($ID)||empty($profession)||empty($sex))
{

  echo "Please Fill all the Information";


}
else
{
 
   $insert = "UPDATE register set first='$fname', last= '$lname' ,mother='$mname',nation= '$nation' ,address= '$address' ,telephone= '$telephone' ,status= '$status' ,profession= '$profession',sex='$sex' WHERE ID=$ID";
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