
<html>
<head>
<title>update form</title>
<style type="text/css">
<!--
body,td,th {
	color: blueblack;
	font-size: 16px;
}
body {
	background-color:blueblack;
}
.style8 {font-size: 30px}
-->
</style></head>

<body bgcolor="blueblack">
<blockquote>
  <blockquote>
    <blockquote>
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
if($Applicant_ID)
{
	$username = 'root';
	$password = '';
	$hostname = 'localhost'; 
	//connection to the database
	$dbhandle = mysql_connect($hostname, $username, $password);
	$selected = mysql_select_db("personnel",$dbhandle);
	$query=("update  regestration set Applicants_ID='".$Applicant_ID."',First_Name ='".$First_Name."',Middle_Name='".$Middle_Name."',Last_Name='".$Last_Name."', Age='".$Age."', Nationality='".$Nationality."',Marital_Status = '".$Marital_Status."',Sex = '".$Sex."' ,Registration_Date='".$Registration_Date."', Birth_Date= '".$Birth_Date."',JOA_Number = '".$JOA_Number."' ,Country='".$Country."',State = '".$State."',Zone = '".$Zone."' ,City='".$City."',Woreda= '".$Woreda."',Kebele = '".$Kebele."',Home_Phone = '".$Home_Phone."',Office_Phone = '".$Office_Phone."',Mobile_Phone = '".$Mobile_Phone."',Postal_Address = '".$Postal_Address."',Type_Of_Education = '".$Type_Of_Education."',Department = '".$Department."',Previous_Employee = '".$Previous_Employee."',Position_Title = '".$Position_Title."',Level_Of_Education = '".$Level_Of_Education."'	WHERE Applicants_ID='".$Applicant_ID."'");
	$result=mysql_query($query);
	if($result)
	{
		echo mysql_affected_rows().'  Information is updated.';
	}
	else
	{
		echo 'The Information is not updated try again';
	}
}
else
		echo 'you have not entered search details';
		//}
?>
</body>
</html>
