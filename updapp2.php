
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
         <div title="Go back to selet term"><a href="updapp3.html">Go Back</a></div>
      <body bgcolor="silver">
      <?php 
      $searchtype=$_POST['searchtype'];
			 $searchterm=$_POST['searchterm'];
			 $searchterm=trim($searchterm);
			 
			 if(empty($searchtype) || empty($searchterm))
			 {
			 echo '<form action="updapp.php" method="post">';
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
			 echo '<form action="updapp.php" method="post">';
			 echo'<b>Are you sure you want to update this information?</b> ';
            	   echo'
	      <table bgcolor="silver">
              <tr>
               <td width="216" height="400" bgcolor="silver">&nbsp;</td> ';
               echo'<td width="775" valign="top" bgcolor="silver">
                  <table width="305" bordercolor="silver" bgcolor="#669966">';
				  mysql_select_db('personnel');
                 $query="select* from approval where Approval_Number='$searchterm'";
				  $result=mysql_query($query);
                   $num_results=mysql_num_rows($result);
				  if($num_results)
						for($i=0;$i<$num_results;$i++)
						{
					 $row=mysql_fetch_array($result);
                    echo'<tr>
                      <td width="170"><div align=""><strong>Approval_Number </strong></div></td>';
                     echo' <td width="125" bgcolor="silver">';
					 echo' 
                       <div align="">';
					 echo'<input type="text" name="number" value='.$row['Approval_Number'].' />';
					    $FirstName=$row['Approval_Number'];
					echo' </div></td> </tr>
                       <tr>
                      <td><div align="">Requisition_Number </div></td>';
                     echo'  <td bgcolor="silver"><div align="">';
                        echo'  <input type="text" name="numbers" value='.$row['Requisition_Number'].' />';
						 $LastName=$row['Requisition_Number'];

                        echo' </div></td>
                    </tr>
                    <tr>
                      <td><div align="">Requisition_section</div></td>
                      <td bgcolor="silver"><div align="">';
                          echo' <input type="text" name="section" value='.$row['Requisition_Section'].' />';
						  $P_O_Box=$row['Requisition_Section'];
                     echo' </div></td>
                    </tr>
                    <tr>
                      <td><div align="">Quantity</div></td>
                      <td bgcolor="silver"><div align="">';
                           echo'<input type="text" name="quantity" value='.$row['Quantity'].' />';
						  $Sex=$row['Quantity'];
                      echo'</div></td>
                    </tr>
                    <tr>
                      <td><div align="">Requisition_Type</div></td>
                      <td bgcolor="silver"><div align="">';
                          echo' <input type="text" name="type" value='.$row['Requisition_Type'].' />';
						  $Town=$row['Requisition_Type'];
                      echo'</div></td>
                    </tr>
                    <tr>
                      <td><div align="">Requisition_Date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="date1" value='.$row['Requisition_Date'].' />';
						  $Phone_Number=$row['Requisition_Date'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Approved</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="approve" value='.$row['Approved'].' />';
						  $Email=$row['Approved'];
                     echo'</div></td>
                    </tr>
					 <tr>
                      <td><div align="">Approved_date</div></td>
                      <td bgcolor="silver"><div align="">';
	                    echo' <input type="text" name="date" value='.$row['Approved_Date'].' />';
						  $ID=$row['Approved_Date'];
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
