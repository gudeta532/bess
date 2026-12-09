<?php

  
  $con = mysql_connect('localhost','root','');
  
  if(!$con)
  {
  
     die('Could Not Connect:'.mysql_error());
  
  }
  
  /*
  $createdb = "CREATE DATABASE HUSCS";
  
  if(mysql_query($createdb))
  
    echo 'db created';
  else
    echo 'not created';
	
	mysql_close($con)
   */
   
   MYSQL_SELECT_DB('HUSCS',$con);
   
   $tbcreate = "CREATE TABLE CreateAccount(
                 UserName varchar(20),
				 Password varchar(20),
				 ConfirmPassword varchar(20)
				  )";
				  
	if(mysql_query($tbcreate))
	   
	    echo 'table created';
		
	else
	  
	  echo 'not created';
	  
	  mysql_close($con);
?>