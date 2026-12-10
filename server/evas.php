<?php

ini_set('error_reporting', E_STRICT);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: X-Requested-With,content-type');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json'); 


$year     = $_POST['year'];
$month    = $_POST['month'];
$study    = $_POST['study'];
$imgs     = $_POST['imgs'];
$fls      = $_POST['fls'];
$exm      = $_POST['exm'];
$dir      = $_POST['dir'];
$ord      = $_POST['ord'];
$dir      = base64_decode($dir);
$imgdrive = getenv('IMGDRIVE');


$mes      = '';

$obj = new stdclass;
$obj->Dados[0]->status = "NOT";

try {


    $obj->Dados[0]->status    = "OK";


    $vir = $year.'\\'.$month.'\\'.$study.'\\1';
    $obj->Dados[0]->dir       = $dir;
    $obj->Dados[0]->year      = $year;
    $obj->Dados[0]->month     = $month;
    $obj->Dados[0]->study     = $study;

    $imgx   = explode('|', $imgs);
    $empty  = array_search("", $imgx);
    if($empty!==false){
        unset($imgx[$empty]);
    }

    $obj->Dados[0]->imgs     = $imgx;

    $obj->Dados[0]->ordem  = $ord;

} catch (Exception $e) {
    $obj->Dados[0]->status = "NOT";
}

$json = json_encode($obj, JSON_UNESCAPED_SLASHES);
$json = preg_replace('/\\\"/',"\"", $json);
echo $json;
chdir($dir);
file_put_contents('images.json', $json);

