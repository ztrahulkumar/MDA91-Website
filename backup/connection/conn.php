<?php
error_reporting(0);
define("DB_USERNAME", "root");
define("DB_PASS", "Mildain@123!");
define("DB_HOST", "localhost");
define("DB_NAME", "mildainus_mda");


$site_url='http://103.127.29.123/newmda/';
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASS, DB_NAME);

$thank_url='http://103.127.29.123/newmda/thankyou';
$sender_email = 'amit.mildain@gmail.com';
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$date = date('Y-m-d H:i:s');
function encrypt_input($data) {
    $data = trim($data);
    $data = filter_var($data, FILTER_SANITIZE_STRING);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }

  function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
$adresseip = getRealIpAddr();

if($adresseip !=''){
    $url = 'http://ip-api.com/php/'.$adresseip;
    $ch = curl_init();
    curl_setopt ($ch, CURLOPT_URL, $url);
    curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
    $Gcontents = curl_exec($ch);
    if (curl_errno($ch)) {
    $Gcontents = '';
    } else {
    curl_close($ch);
    }
    if (!is_string($Gcontents) || !strlen($Gcontents)) {
    $Gcontents = '';
    }
    $geoquery = unserialize($Gcontents);
}

$geocity = $geoquery['city'];
$geostate = $geoquery['region'];
$geocountry = $geoquery['country'];
?>