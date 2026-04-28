<?php
 
$Url="https://www.payumoney.com/payment/chkMerchantTxnStatus?merchantKey=sKRvVl&merchantTransactionIds=1";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$Url);
curl_setopt($ch, CURLOPT_POST, 1);
//curl_setopt($ch, CURLOPT_POSTFIELDS,$vars);  //Post Fields
//curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  
$headers=["Content-Type: application/json"];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$server_output = curl_exec ($ch);

curl_close ($ch);

var_dump($server_output);
?>