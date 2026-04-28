<html>

<body>
<?
//echo "hai";
//exit;
$strTo = $_POST["txtTo"];
$strSubject = $_POST["txtSubject"];
$strMessage = nl2br($_POST["txtDescription"]);
$strFilesName = $_FILES["fileAttach"]["name"];
//*** Uniqid Session ***//
$strSid = md5(uniqid(time()));

$strHeader = "";
$strHeader .= "From: ".$_POST["txtFormName"]."<".$_POST["txtFormEmail"].">\nReply-To: ".$_POST["txtFormEmail"]."";

$strHeader .= "MIME-Version: 1.0\n";
$strHeader .= "Content-Type: multipart/mixed; boundary=\"".$strSid."\"\n\n";
$strHeader .= "This is a multi-part message in MIME format.\n";

$strHeader .= "--".$strSid."\n";
$strHeader .= "Content-type: text/html; charset=utf-8\n";
$strHeader .= "Content-Transfer-Encoding: 7bit\n\n";
$strHeader .= $strMessage."\n\n";

$filename=$_FILES['fileAttach']['name'];
$path="./resumes/";
$file=$path.$filename;

move_uploaded_file($_FILES['fileAttach']['name'],$file);
$file_size=filesize($file);
$handle=fopen($file, "r");
$content=fread($handle, $file_size);
fclose($handle);

$content = chunk_split(base64_encode($content));
$uid = md5(uniqid(time()));
$name = basename($file);

$eol = PHP_EOL;

//*** Attachment ***//
if($_FILES["fileAttach"]["name"] != "")
{
	//echo "hello";
	//exit;
$strFilesName = $_FILES["fileAttach"]["name"];
$strContent = chunk_split(base64_encode(file_get_contents($_FILES["fileAttach"]["tmp_name"])));	
$strHeader .= "--".$strSid."\n";
$strHeader .= "Content-Type: application/octet-stream; name=\"".$strFilesName."\"\n";
$strHeader .= "Content-Transfer-Encoding: base64\n";
$strHeader .= "Content-Disposition: attachment; filename=\"".$strFilesName."\"\n\n";
$strHeader .= $strContent."\n\n";
/* echo "hello";
	exit; */
}

mail($strTo,$strFilesName,strHeader)
//$flgSend = mail($strTo,$strSubject,null,$strHeader);  // @ = No Show Error //
/* 
if($flgSend)
{
echo "Mail send completed.";
}
else
{
echo "Cannot send mail.";
} */


?>
</body>
</html>