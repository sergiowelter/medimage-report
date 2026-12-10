<?php

ini_set('error_reporting', E_STRICT);

$tok     = $_GET['tkn'];
$tkn     = base64_decode($tok);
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
$dir     = $_GET['dir'];

//echo '<script>window.open("http://'.$ip.'/'.$portal.'/select_img/pdf_imgs.php?tkn='.$tok.'&dir='.$dir.'")</script>';

header('location: http://'.$ip.'/'.$portal.'/select_img/pdf_imgs.php?tkn='.$tok.'&dir='.$dir);
die();

/*if(isset($_GET['tkn'])){
    echo '<script>location.href = document.referrer</script>';
}*/