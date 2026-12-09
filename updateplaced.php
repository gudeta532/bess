<html>
<body bgcolor="#55555555">

<?php

	if(strlen($_POST['position']) && strlen($_POST['dept']) && strlen($_POST['type']) && strlen($_POST['term']) && strlen($_POST['id1']))
	{
		$con = mysql_connect('localhost','root','');
		mysql_select_db("perdonnel",$con);

		mysql_query("UPDATE TABLE placement SET Position='$_POST[position]',Department='$_POST[dept]','Type Of Employee'='$_POST[type]','Employee Term'='$_POST[term]' WHERE Id='$_POST[id1]'") or die(mysql_error());
	}

	else
	{
		print "Error: please refill all parts of the form";
``		include("updateplaced1.html");
	}

}
mysql_close($con);
?>
</body>
</html