<?php
ini_set('error_reporting', E_STRICT);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: X-Requested-With,content-type');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json');

$tkn     = $_POST['tkn'];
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
$imgs    = $_POST['imgs'];
$fls     = $_POST['fls'];
$exm     = $_POST['exm'];
$dir     = $_POST['dir'];
$ord     = $_POST['ord'];
$prfx    = $_POST['prfx'];
$ordem   = '';
if($ord == ''){
    $ordem = $imgs;
}else{
    $ordem = $ord;
}

$portal = preg_replace('/[^0-9A-Za-z.]/', '', $portal);
$year   = preg_replace('/[^0-9A-Za-z.]/', '', $year);
$month  = preg_replace('/[^0-9A-Za-z.]/', '', $month);
$study  = preg_replace('/[^0-9A-Za-z.]/', '', $study);
//$imgs   = preg_replace('/[^0-9A-Za-z.]/', '', $imgs);
$fls    = preg_replace('/[^0-9A-Za-z.]/', '', $fls);
$exm    = preg_replace('/[^0-9A-Za-z.]/', '', $exm);

$array  = array('year' => $year, 'month' => $month, 'study' => $study, 'imgs' => $imgs, 'fls' => $fls, 'exm' => $exm, 'dir' => $dir, 'ord' => $ordem, 'prfx' => $prfx);

$curl = curl_init();  
curl_setopt($curl, CURLOPT_URL, 'http://'.$ip.'/'.$portal.'/select_img/evas.php');  
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, 
http_build_query($array));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$return = curl_exec($curl);

curl_close($curl);

echo $return; 

