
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
         <div title="Go back to selet term"><a href="upddpp.html">Go Back</a></div>
      <body bgcolor="silver">
      <?php 
             $searchtype=$_POST['searchtype'];
			 $searchterm=$_POST['searchterm'];
			 $searchterm=trim($searchterm);
			 
			 if(empty($searchtype) || empty($searchterm))
			 {
			 echo '<form action="uppann2.php" method="post">';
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
			 echo '<form action="uppann2.php" method="post">';
			 echo'<b>Are you sure you want to update this information?</b> ';
            	   echo'
	      <table bgcolor="silver">
              <tr>
               <td width="216" height="400" bgcolor="silver">&nbsp;</td> ';
               echo'<td width="775" valign="top" bgcolor="silver">
                  <table width="305" bordercolor="silver" bgcolor="#669966">';
				  mysql_select_db('personnel');
                 $query="select* from  announcement where Job_Number='$searchterm'";
				  $result=mysql_query($query);
                   $num_results=mysql_num_rows($result);
				  if($num_results)
						for($i=0;$i<$num_results;$i++)
						{
					 $row=mysql_fetch_array($result);
                    echo'<tr>
                      <td width="170"><div align=""><strong>Job_Number </strong></div></td>';
                     echo' <td width="125" bgcolor="silver">';
					 echo' 
                       <div align="">';
					 echo'<input type="text" name="number" value='.$row['Job_Number'].' />';
					    $Job_number=$row['Job_Number'];
					echo' </div></td> </tr>
                       <tr>
                      <td><div align="">Announced by </div></td>';
                     echo'  <td bgcolor="silver"><div align="">';
                        echo'  <input type="text" name="announ" value='.$row['Announced_By'].' />';
						 $announced_by=$row['Announced_By'];

                        echo' </div></td>
                    </tr>
                    <tr>
                      <td><div align="">Announcement_Type</div></td>
                      <td bgcolor="silver"><div align="">';
                          echo' <input type="text" name="type" value='.$row['Announcement_Type'].' />';
						  $announceemnt_type=$row['Announcement_Type'];
                     echo' </div></td>
                    </tr>
                    <tr>
                      <td><div align="">Job_Title</div></td>
                      <td bgcolor="silver"><div align="">';
                           echo'<input type="text" name="title" value='.$row['Job_Title'].' />';
						  $job_title=$row['Job_Title'];
                      echo'</div></td>
                    </tr>
                    <tr>
                      <td><div align="">From_Date</div></td>
                      <td bgcolor="silver"><div align="">';
                          echo' <input type="text" name="start" value='.$row['From_Date'].' />';
						  $from_date=$row['From_Date'];
                      echo'</div></td>
                    </tr>
                    <tr>
                      <td><div align="">To_Date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="end" value='.$row['To_Date'].' />';
						  $to_date=$row['To_Date'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Responsibility</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="responsible" value='.$row['Responsibility'].' />';
						  $responsibility=$row['Responsibility'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Qualification</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="qualification" value='.$row['Qualification'].' />';
						  $qualification=$row['Qualification'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Exprience</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="exprience" value='.$row['Exprience'].' />';
						  $exprience=$row['Exprience'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Salary</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="salar" value='.$row['Salary'].' />';
						  $salary=$row['Salary'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Minimum_GPA</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="gpa" value='.$row['Minimum_GPA'].' />';
						  $Minimum_GPA=$row['Minimum_GPA'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Quantity</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="quantity" value='.$row['Quantity'].' />';
						  $quantity=$row['Quantity'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Terms_Of_Employee</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="term" value='.$row['Terms_Of_Employee'].' />';
						  $Terms_Of_Employee=$row['Terms_Of_Employee'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Gender</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="sex" value='.$row['Gender'].' />';
						  $Gender=$row['Gender'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Announcement_Date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="Announcement_date" value='.$row['Announcement_Date'].' />';
						  $Announcement_Date=$row['Announcement_Date'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Registration_Date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="Rstart" value='.$row['Registration_Start'].' />';
						  $Registration_satrt=$row['Registration_Start'];
                     echo'</div></td>
                    </tr>
					<tr>
                      <td><div align="">Registration_End</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="Rend" value='.$row['Registration_End'].' />';
						  $Registration_end=$row['Registration_End'];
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
