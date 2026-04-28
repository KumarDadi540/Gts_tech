<?php



/* $filename=$_FILES['fileUpload']['name'];



$path="./resumes/";



$file=$path.$filename;



//echo $file;



//exit; */



$mail_to="lsrathore@goldensuntechnology.com";

//$mail_to="santoshkumarpotala572@gmail.com";





//$cc="santoshkumarpotala572@gmail.com";



$from_name=$_POST['name'];





$from_mail=$_POST['email_Id'];



$replyto=$_POST['email_Id'];

$contactName=$_POST['contactname'];

$landline=$_POST['landline'];

$phoneNumber=$_POST['phoneNumber'];

$position=$_POST['service'];



$address=$_POST['address'];

$description=$_POST['description'];





$subject="REQUEST FOR PROPOSAL from ".$contactName;



$body="<b>Name of the Company/Business :</b>".$from_name."<br><b>E-Mail :</b>".$from_mail."<br><b>Name of of contact person & Designation :</b>".$contactName.

		"<br><b>Phone number (landline) :</b>".$landline."<br><b>Mobile No :</b>".$phoneNumber."<br><b>Please choose the service you are looking for :</b>".$position.

		"<br><b>Address :</b>".$address."<br><b>A brief description of the proposed project :</b>".$description;



/* move_uploaded_file($_FILES['fileUpload']['tmp_name'],$file);



$file_size=filesize($file);



$handle=fopen($file, "r");



$content=fread($handle, $file_size);



fclose($handle);

 */





$content = chunk_split(base64_encode($content));



$uid = md5(uniqid(time()));



$name = basename($file);







$eol = PHP_EOL;







// Basic headers



$header = "From: ".$from_name." <".$from_mail.">".$eol;



//$header .= "Cc: ".$c." <".$from_mail.">".$eol;

//$header .= 'From: <hr@goldensuntechnology.com>' . "\r\n";

//$header .= 'Cc: hr@goldensuntechnology.com' . "\r\n";

//$header .= 'Cc: hr@goldensuntechnology.com' . "\r\n";



//echo($header);



$header .= "Reply-To: ".$replyto.$eol;





$header .= "MIME-Version: 1.0\r\n";



$header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"";



// Put everything else in $message



$message = "--".$uid.$eol;



$message .= "Content-Type: text/html; charset=ISO-8859-1".$eol;



$message .= "Content-Transfer-Encoding: 8bit".$eol.$eol;



$message .= $body.$eol;



/* $message .= "--".$uid.$eol;



$message .= "Content-Type: application/pdf; name=\"".$filename."\"".$eol;



$message .= "Content-Transfer-Encoding: base64".$eol;



$message .= "Content-Disposition: attachment; filename=\"".$filename."\"".$eol;



$message .= $content.$eol;



$message .= "--".$uid."--"; */







if (mail($mail_to, $subject, $message, $header))



{

	//echo("hai");

  header('Location: home.html');

}



else



{



    echo "fail";



}



?>