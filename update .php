<html>
<body>
<a href="customer info.html"> Go back </a><br>
<?php
$db = mysql_connect('localhost','root','');

if(!$db)
{

  die('Not Connect:'.mysql_error());
}

mysql_select_db("applicant",$db);
$fir=$_POST['first'];
$las=$_POST['last'];
$mot=$_POST['mother'];
$nat=$_POST['nation'];
$ad=$_POST['add'];
$tel=$_POST['tele'];
$sta=$_POST['stat'];
$ID=$_POST['id'];
$pro=$_POST['prof'];
$sex=$_POST['sex'];

if(empty($fir) || empty($las) || empty($mot) || empty($nat) || empty($ad)||empty($tel) ||
 empty($sta) || empty($ID) || empty($pro) || empty($sex))
{

  echo "Please Fill all the Information";

}
else
{

   $insert = "UPDATE register set first = '$fir',last = '$las' ,mother = '$mot',nation = '$nat',add = '$ad',tele = '$tel' ,
              stat='$sta',id = '$ID', prof = '$pro' ,sex = '$sex' where first = $fir";
   
   if(mysql_query( $insert,$db))
   {
     echo mysql_affected_rows()."row is UPDATED";
   
   }
   else
   {
   
     echo "NoT Updated";
   }
   

}
mysql_close($db);
?>

</body>
</html>