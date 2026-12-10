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
$dir      = $_POST['dir'];
$dir      = base64_decode($dir);

$imgdrive = getenv('IMGDRIVE');

$strJsonFileContents = file_get_contents($dir."\images.json");

echo $strJsonFileContents;