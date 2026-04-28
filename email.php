<?php
$to="sivajitc@gmail.com";
$from="sivajitemp@gmail.com";
$sub="Testing Email functionality";
$body="Hi <br>All Email Functionality testing check it once";
$header="From:".$from."\r\n";
//deliminter 
$header.="Cc:challakalpana@gmail.com";
$header.= "MIME-Version: 1.0\r\n";
$header.= "Content-Type: text/html; charset=UTF-8\r\n";
if(mail($to,$sub,$body,$header))
{
	echo "Email Sent";
}
else
{
	echo "Email not sent";
}
?>