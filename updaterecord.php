<html>
<head>
<style type="text/css">
<!--
.style1 {color: blueblack}
body {
	background-color: blueblack,align="center";
}
.style4 {color: blueblack; font-weight: bold;}
-->
</style>
<link rel="stylesheet" href="stee.css">
</head>
<blockquote>
  <blockquote>
    <blockquote>
      <blockquote>
         <div title="Go back to selet term"><a href="updaterecord.html">Go Back</a></div>
      <body bgcolor="silver">
      <?php 
             $searchtype=$_POST['searchtype'];
			 $searchterm=$_POST['searchterm'];
			 $searchterm=trim($searchterm);
			 
			 if(empty($searchtype) || empty($searchterm))
			 {
			 echo '<form action="updaterecord1.php" method="post">';
			 echo'
		     	     
		     <table width="502" height="14" border="0" bgcolor="silver">
              <tr>
                <td width="618" height="8" bgcolor="silver"><p>&nbsp;</p>
                  <p align="center">&nbsp;</p>
					<b>Please enter update value!!</b>
                    </tr>
                    <tr>
                     </td>
                      </td>
                    </tr>
                    <tr>
                      <td height="53">&nbsp;</td>
                      <td>
                     </td>
                    </tr>
                  </table>
                 
                  <p>&nbsp;</p>
                <p>&nbsp;</p></td>
              </tr>
          </table>
               </form>';
				exit;
			 }
      
			
			 @ $db= mysql_pconnect('localhost','root','');
			 if(!$db)
			 {
				echo 'Error';
				exit;
			 }
			 echo '<form action="updaterecord1.php" method="post">';
			 echo'<b>Please Enter the correct Key To update the Record</b> ';
            	   echo'
	      <table bgcolor="silver">
              <tr>
               <td width="216" height="400" bgcolor="silver">&nbsp;</td> ';
               echo'<td width="775" valign="top" bgcolor="silver">
                  <table width="305" bordercolor="silver" bgcolor="#669966">';
				  mysql_select_db('personnel');
                 $query="select* from  regestration where Applicants_ID='$searchterm'";
				  $result=mysql_query($query);
                   $num_results=mysql_num_rows($result);
				  if($num_results)
						for($i=0;$i<$num_results;$i++)
						{
					 $row=mysql_fetch_array($result);
                    echo'<tr>
                      <td width="170"><div align=""><strong>Applicants_ID </strong></div></td>';
                     echo' <td width="125" bgcolor="silver">';
					 echo' 
                       <div align="">';
					 echo'<input type="text" name="applicant" value='.$row['Applicants_ID'].' />';
					    $Applicant_ID=$row['Applicants_ID'];
					echo' </div></td> </tr>
                       <tr>
                      <td><div align="">First_Name </div></td>';
                     echo'  <td bgcolor="silver"><div align="">';
                        echo'  <input type="text" name="name" value='.$row['First_Name'].' />';
						$First_Name=$row['First_Name'];

                        echo' </div></td>
                    </tr>
                    <tr>
                      <td><div align="">Middle_Name</div></td>
                      <td bgcolor="silver"><div align="">';
                          echo' <input type="text" name="midle" value='.$row['Middle_Name'].' />';
						  $Middle_Name=$row['Middle_Name'];
                     echo' </div></td>
                    </tr>
                    <tr>
                      <td><div align="">Last_Name</div></td>
                      <td bgcolor="silver"><div align="">';
                           echo'<input type="text" name="last" value='.$row['Last_Name'].' />';
						  $Last_Name=$row['Last_Name'];
                      echo'</div></td>
                    </tr>
                    <tr>
                      <td><div align="">Age</div></td>
                      <td bgcolor="silver"><div align="">';
                          echo' <input type="text" name="age" value='.$row['Age'].' />';
						  $Age=$row['Age'];
                      echo'</div></td>
                    </tr>
                    <tr>
                      <td><div align="">Nationality</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="nation" value='.$row['Nationality'].' />';
						 $Nationality=$row['Nationality'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Marital_Status</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="status" value='.$row['Marital_Status'].' />';
						  $Marital_Status=$row['Marital_Status'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Sex</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="sex" value='.$row['Sex'].' />';
						 $Sex=$row['Sex'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Registration_Date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="date" value='.$row['Registration_Date'].' />';
						  $Registration_Date=$row['Registration_Date'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Birth_Date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="birth" value='.$row['Birth_Date'].' />';
						  $Birth_Date=$row['Birth_Date'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">JOA_Number</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="job" value='.$row['JOA_Number'].' />';
						  $JOA_Number=$row['JOA_Number'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Country</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="term" value='.$row['Country'].' />';
						 $Country=$row['Country'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">State</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="state" value='.$row['State'].' />';
						  $State=$row['State'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Zone</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="zone" value='.$row['Zone'].' />';
						  $Zone=$row['Zone'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">City</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="city" value='.$row['City'].' />';
						  $City=$row['City'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Woredae</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="woreda" value='.$row['Woreda'].' />';
						  $Woreda=$row['Woreda'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Registration_End</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="kebele" value='.$row['Kebele'].' />';
						  $Kebele=$row['Kebele'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Home_Phone</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="phone" value='.$row['Home_Phone'].' />';
						  $Home_Phone=$row['Home_Phone'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Office_Phone</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="office" value='.$row['Office_Phone'].' />';
						  $Office_Phone=$row['Office_Phone'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Mobile_Phone</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="mobile" value='.$row['Mobile_Phone'].' />';
						  $Mobile_Phone=$row['Mobile_Phone'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Postal_Address</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="postal" value='.$row['Postal_Address'].' />';
						 $Postal_Address=$row['Postal_Address'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Type_Of_Education</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="education" value='.$row['Type_Of_Education'].' />';
						 $Type_Of_Education=$row['Type_Of_Education'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Department</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="department" value='.$row['Department'].' />';
						  $Department=$row['Department'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Previous_Employee</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="employee" value='.$row['Previous_Employee'].' />';
						 $Previous_Employee=$row['Previous_Employee'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Position_Title</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="position" value='.$row['Position_Title'].' />';
						 $Position_Title=$row['Position_Title'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Level_Of_Education</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="level" value='.$row['Level_Of_Education'].' />';
						$Level_Of_Education=$row['Level_Of_Education'];
                     echo'</div></td>
                    </tr>
					 <tr>
	               </table>';
                  echo'
                  <table width="304" border="0">
                      <th width="137" scope="col"><input type="submit" name="update" value="Update" /></th>
	      </table>
                  </td>
              </tr>
</table>
</form>';
		   exit; 
		  }
		  
		?>
	     
</body>
</html>
