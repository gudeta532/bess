<html>
<body bgcolor="#999999">


<?php
$con = mysql_connect('localhost','root','');

if(!$con)
{

  die('Not Connect:'.mysql_error());
}

mysql_select_db("applicant",$con);
$id=$_POST['id1'];
$position=$_POST['position'];
$department=$_POST['dept'];
$type=$_POST['type'];
$term=$_POST['term'];
if(empty($id)||empty($position)||empty($department)||empty($type)||empty($term))
{

  echo "Please Fill all the Information";


}
else
{
 
   $insert = "UPDATE register set Position='$position', Department= '$department' ,Type='$type',Term= '$term' WHERE ID=$id";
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