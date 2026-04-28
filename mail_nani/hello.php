<?php
$to = "pnani197@gmail.com";
$subject = "My subject";
$txt = "Hello world!";
$headers = "From: pnani197@gmail.com" . "\r\n" .
"CC: santoshkumarpotala572@gmail.com";

mail($to,$subject,$txt,$headers);
?>