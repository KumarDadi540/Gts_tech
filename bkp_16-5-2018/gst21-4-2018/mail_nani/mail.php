<?php 
      
                      
       $strname=ucfirst($_REQUEST["strname"]); 
    $straddress=ucfirst($_REQUEST["straddress"]); 
    $strcity=ucfirst($_REQUEST["strcity"]); 
    $strstate=ucfirst($_REQUEST["strstate"]);        
        
       $phone=$_REQUEST["strno"]; 
       if($phone != ""){ $strno=$phone; } else { $strno="-"; }    
        
    $stremail=$_REQUEST["stremail"];    
    $strcomments=ucfirst($_REQUEST["strcomments"]); 

    
    $filename=$_FILES["strresume"]["name"]; 
    $filetype=$_FILES["strresume"]["type"]; 
    $filesize=$_FILES["strresume"]["size"]; 
    $filetemp=$_FILES["strresume"]["tmp_name"]; 


        
    if($filetype=="application/octet-stream" or $filetype=="text/plain" or $filetype=="application/msword") 
    { 
    
        $message= ' 
    
    
            <table cellspacing="0" cellpadding="8" border="0" width="400"> 
            <tr> 
                <td colspan="2"></td> 
            </tr> 
            <tr> 
                <td><strong>Name</strong></td> 
                <td>'.$strname.'</td> 
            </tr> 
            <tr> 
              <td><strong>Address</strong></td> 
              <td>'.$straddress.'</td> 
              </tr> 
            <tr> 
              <td><strong>City</strong></td> 
              <td>'.$strcity.'</td> 
              </tr> 
             <tr> 
              <td><strong>State</strong></td> 
              <td>'.$strstate.'</td> 
              </tr> 
               <tr> 
              <td><strong>Contact No.</strong></td> 
              <td>'.$strno.'</td> 
              </tr> 
             <tr> 
                <td><strong>Email</strong></td> 
                <td>'.$stremail.'</td> 
            </tr> 
'; 

    // MAIL SUBJECT 

    $subject = "Mail with doc file attachment"; 
    
    // TO MAIL ADDRESS 
    
    
    $to="pnani197@gmail.com"; 
    $fp = fopen($strresume, "rb"); 
    $file1 = fread($fp, $strresume_size); 
    $file = chunk_split(base64_encode($file1)); 
    $num = md5(time()); 
    
        //Normal headers 

    $headers  = "From: Name<name@name.com>\r\n"; 
       $headers  .= "MIME-Version: 1.0\r\n"; 
       $headers  .= "Content-Type: multipart/mixed; "; 
       $headers  .= "boundary=".$num."\r\n"; 
       $headers  .= "--$num\r\n";  

    $headers .= "Message-ID: <".$now." TheSystem@".$_SERVER['SERVER_NAME'].">\r\n"; 
    $headers .= "X-Mailer: PHP v".phpversion()."\r\n";          

       
    $headers .= "Content-Type: text/html; charset=iso-8859-1\r\n"; 
       $headers .= "Content-Transfer-Encoding: 8bit\r\n"; 
       $headers .= "".$message."\n"; 
       $headers .= "--".$num."\n";  

        // Attachment headers 

    $headers  .= "Content-Type:".$strresume_type." "; 
       $headers  .= "name=uploads\"".$strresume_name."\"r\n"; 
       $headers  .= "Content-Transfer-Encoding: base64\r\n"; 
       $headers  .= "Content-Disposition: attachment; "; 
       $headers  .= "filename=\"".$strresume_name."\"\r\n\n"; 
       $headers  .= "".$file."\r\n"; 
       $headers  .= "--".$num."--"; 

    
    
    // SEND MAIL 
        
       @mail($to, $subject, $message, $headers); 
    

     fclose($fp); 

    echo "alert('Attachment has been sent Successfully')"; 
} 
else 
    { 
        echo "alert('Attachment has not been sent ')"; 
        //echo "<script>window.location.href='careers.html';</script>"; 
    } 

?>

<form action="<?php echo $_SERVER['PHP_SELF'];?>" name="WebToLeadForm" method="post" id="WebToLeadForm" onsubmit="javascript: return form_validation();" >
               <tr>
                 <td colspan="2" class="required" style="height: 14px"><strong>Please fill this form:</strong> <span class="required" style="color:#64a34f;">* marked Fields are compulsory.</span></td>
               </tr>
               <tr>
                 <td >Job Title<span class="required" style="color:#64a34f;">*</span>: </td>
                 <td ><span sugar="slot">
                   <input id="job_title" name="job_title" type="text" style="width:150px;" value="<?php echo htmlentities($job_title) ?>" />
                   </span> </td>
               </tr>
               <tr>
                 <td width="48%" >First Name<span class="required" style="color:#64a34f;">*</span>:</td>
                 <td width="52%" ><input id="first_name" name="first_name" type="text" style="width:150px;" value="<?php echo htmlentities($first_name) ?>" />
                 </td>
               </tr>
               <tr>
                 <td width="48%" >Last Name<span class="required" style="color:#64a34f;">*</span>:</td>
                 <td width="52%" ><input id="last_name" name="last_name" type="text" style="width:150px;" value="<?php echo htmlentities($last_name)?>" />
                 </td>
               </tr>
               <tr>
                 <td >Email Address<span class="required" style="color:#64a34f;">*</span> : </td>
                 <td ><input id="email" name="email" type="text" style="width:150px;" value="<?php echo htmlentities($email) ?>" />
                 </td>
               </tr>
               <tr>
                 <td ><span sugar="slot">Current Company Name</span> <span class="required" style="color:#64a34f;">*</span>: </td>
                 <td ><span sugar="slot">
                   <input id="current_company" name="current_company" type="text" style="width:150px;" value="<?php echo htmlentities($current_company) ?>"/>
                   </span> </td>
               </tr>
               <tr>
                 <td >Contact Number<span class="required" style="color:#64a34f;">*</span>: </td>
                 <td ><span sugar="slot">
                   <input id="mobile" name="mobile" type="text" style="width:150px;" value="<?php echo htmlentities($mobile) ?>" />
                   </span> </td>
               </tr>
               <tr>
                 <td >Upload your Resume <span class="required" style="color:#64a34f;">*</span>:</td>
                 <td valign="top">
                 <input name="resume" id="resume"  type="file" style="width:180px;"/>
                 </td>
                  </tr>
                <tr>
                     <td height="30" valign="top" > </td>
                    <td valign="top"><img id="imgid" name="img" src="CaptchaSecurityImages.php?width=100&height=40&characters=5" />                                  </td>
                 </tr>
                 
                 
 
               <tr>
                 <td height="30" valign="top" > </td>
                 <td valign="top"><input class="button" name="Submit" value="Send" type="submit" /></td>
               </tr>
             </form>
           </table>