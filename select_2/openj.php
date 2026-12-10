<?php
ini_set('error_reporting', E_STRICT);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: X-Requested-With,content-type');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json');


$tkn     = $_GET['tkn'];
$dir     = $_GET['dir'];
$tkn     = base64_decode($tkn);
$gf5     = 'gf5FgSrfr4f4ZH';
$gfln    = strlen($gf5);
$tkn     = substr($tkn, $gfln);
$tkn     = base64_decode($tkn);
$dtr     = 'dtr';
$dtrln   = strlen($dtr);
$tkn     = substr($tkn, $dtrln);
$token   = base64_decode($tkn);
$tokx    = explode('/', $token);
$ip      = $tokx[0];
$portal  = $tokx[1];
$year    = $tokx[2];
$month   = $tokx[3];
$study   = $tokx[4];

$url = $ip.'/'.$portal.'/select_img/jnepo.php';
$data = array('year' => $year, 'month' => $month, 'study' => $study, 'dir' => $dir);

//url-ify the data for the POST
$fields_string = http_build_query($data);

//open connection
$ch = curl_init();
//set the url, number of POST vars, POST data
curl_setopt($ch,CURLOPT_URL, $url);
curl_setopt($ch,CURLOPT_POST, true);
curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);

curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
echo $result;
