<?php
ini_set('error_reporting', E_STRICT);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: X-Requested-With,content-type');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json');

$tkn     = $_GET['tkn'];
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

$portal = preg_replace('/[^0-9A-Za-z.]/', '', $portal);
$year   = preg_replace('/[^0-9A-Za-z.]/', '', $year);
$month  = preg_replace('/[^0-9A-Za-z.]/', '', $month);
$study  = preg_replace('/[^0-9A-Za-z.]/', '', $study);

$array  = array('ip' => $ip, 'portal' => $portal, 'year' => $year, 'month' => $month, 'study' => $study);

$curl = curl_init();  
curl_setopt($curl, CURLOPT_URL, 'http://'.$ip.'/'.$portal.'/select_img/agerrac.php');  
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, 
http_build_query($array));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$return = curl_exec($curl);

curl_close($curl);


echo $return; 

/*$directory = $token.'/1/';

$obj = new stdclass;

$obj->Infos[0]->status = "NOT";



try {
    $obj->Infos[0]->status    = "OK";
    $obj->Infos[0]->ip        = $ip;
    $obj->Infos[0]->year      = $year;
    $obj->Infos[0]->month     = $month;
    $obj->Infos[0]->study     = $study;


} catch (Exception $e) {
    $obj->Infos[0]->status = "NOT";
}

$json = json_encode($obj);

$file =fopen('http://177.85.117.244/portal10/data.json','w');
fwrite($file,$json);

echo $json;*/

?>
