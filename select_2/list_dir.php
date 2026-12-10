<?php
ini_set('error_reporting', E_STRICT);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: X-Requested-With,content-type');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json');


chdir('G:\\2020\\ago\\US.teste\\1\\');
$arquivos = glob("{*.jpg}", GLOB_BRACE);
foreach($arquivos as $img) echo $img;

