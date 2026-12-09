<html>
<body>

<?php

	if(strlen($_POST['position']) && strlen($_POST['dept']) && strlen($_POST['type']) && strlen($_POST['term']) && strlen($_POST['id1']))
	{
		$con = mysql_connect('localhost','root','');
		mysql_select_db("perdonnel",$con);

		mysql_query("UPDATE placement SET Position='$_POST[position]',Department='$_POST[dept]',Type='$_POST[type]',Term='$_POST[term]' WHERE Id='$_POST[id1]'") or die(mysql_error());
		print "1 record is succesfully updated";
	}

	else
	{
		
		include("updateplaced1.html");
	
	}

?>
</body>
</html>