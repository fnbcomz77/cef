<?php
header('Access-Control-Allow-Origin: *');
include("config.php");
// From URL to get webpage contents. $_REQUEST['ou']
$url = $Endpoint."OTP2?".base64_decode($_REQUEST['data']);
// Initialize a CURL session.
$ch = curl_init();
// Return Page contents.
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
 
//grab URL and pass it to the variable.
curl_setopt($ch, CURLOPT_URL, $url);
$result = curl_exec($ch);
echo $result;
?>