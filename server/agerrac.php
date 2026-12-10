<?php

ini_set('error_reporting', E_STRICT);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: X-Requested-With,content-type');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json');

$ip       = $_POST['ip'];
$portal   = $_POST['portal'];
$year     = $_POST['year'];
$month    = $_POST['month'];
$study    = $_POST['study'];
$imgdrive = getenv('IMGDRIVE');

$obj = new stdclass;

$obj->Infos[0]->status = "NOT";

$mes = '';

$exam = substr($study, 0, 2);


try {
    $obj->Infos[0]->status    = "OK";
    $obj->Infos[0]->ip        = $ip;
    $obj->Infos[0]->portal    = $portal;
    $obj->Infos[0]->year      = $year;

    $obj->Infos[0]->exam      = $exam;
    $obj->Infos[0]->study     = $study;
    $obj->Infos[0]->imgdrive  = $imgdrive;


    $obj->Infos[0]->foi  = $foi;


    $ch = curl_init($ip."/".$portal."/select_img/teste_count.asp?estudo=" . $study . "&ano=" . $year . "&mes=" . $month);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $files = curl_exec($ch);
    curl_close($ch);

    $xfiles = explode("|", $files);
    $i = 0;
    $x = 0;
    $j = 0;
    $imgs = '';

    //$directory = "http://localhost/".$year."/".$month."/".$study."//1/";
    $directory = $xfiles[0];



    


    $dir = base64_encode($directory);

    $obj->Infos[0]->dir  = $dir;
    $k = 0;
    $kk= 0;
    $contador = [];
    if($exam == 'MR' or $exam == 'CT'){
        if (strpos($xfiles[0], '.jpg') !== false){
            $imgs = $xfiles[0];
        }
        $roww = '';
        $g = 0;
        foreach ($xfiles as $row){

            $linha = substr($row, 0, 2);
            if($x>= 1){
                if (strpos($row, '.jpg') !== false){
                    $k++;
                    $kk++;
                    $counts = '';

                    if($roww != $linha){

                        /*if($roww != $linha){
                            $imgs .= $imgg . '|';
                            $g = 0;

                        }*/

                        
                        $kk = 0;
                        

                        array_push($contador, $k);
                        $k = 0;
                        $img = substr($row, -10);
                        $imgs .= $img . '|';
                        $j++;
                    }else{
                        $kk++;
                    }
                    /*if($k>50){
                        $g++;
                    }*/

                    
                    $i++;
                }

            }
            $imgg = $img;
            $roww = $linha;
            $x++;

        }

    }else{
        foreach ($xfiles as $row) {
            if (strpos($row, '.jpg') !== false) {
                $img = substr($row, -10);
                $imgs .= $img . '|';
                $i++;
            }
        }
    }
    array_push($contador, $k);
    $obj->Infos[0]->contador       = $contador;
    if($exam == 'MR' or $exam == 'CT'){
        $obj->Infos[0]->file       = $j;
        $obj->Infos[0]->all        = $i;
        $all_imgs = '';
        foreach ($xfiles as $row){
            if (strpos($row, '.jpg') !== false) {
                $imgll = substr($row, -10);
                $all_imgs .= $imgll . '|';
            }
        }
    }else{
        $obj->Infos[0]->file       = $i;
    }



    $perc = 1000 / $i;
    $perc = round($perc);
    $obj->Infos[0]->perc       = $perc;

    if($i === 0){
        if (strcmp($month, "Jan") == 0) {
            $mes = "01";
        } else if (strcmp($month, "Fev") == 0) {
            $mes = "02";
        } else if (strcmp($month, "Mar") == 0) {
            $mes = "03";
        } else if (strcmp($month, "Abr") == 0) {
            $mes = "04";
        } else if (strcmp($month, "Mai") == 0) {
            $mes = "05";
        } else if (strcmp($month, "Jun") == 0) {
            $mes = "06";
        } else if (strcmp($month, "Jul") == 0) {
            $mes = "07";
        } else if (strcmp($month, "Ago") == 0) {
            $mes = "08";
        } else if (strcmp($month, "Set") == 0) {
            $mes = "09";
        } else if (strcmp($month, "Out") == 0) {
            $mes = "10";
        } else if (strcmp($month, "Nov") == 0) {
            $mes = "11";
        } else if (strcmp($month, "Dez") == 0) {
            $mes = "12";
        }


        $month = $mes;
    }

    $obj->Infos[0]->month     = $month;

    $obj->Infos[0]->imgs  = $imgs;
    if($exam == 'MR' or $exam == 'CT'){
        $obj->Infos[0]->all_imgs  = $all_imgs;
    }

    $handle = fopen($directory . "\images.json", "r");
    if ($handle) {
        $obj->Infos[0]->sel  = 1;
    } else {
        $obj->Infos[0]->sel  = 0;
    }
} catch (Exception $e) {
    $obj->Infos[0]->status = "NOT";
}

$json = json_encode($obj);




/*$file = fopen('data.json','w');

fwrite($file,$json);*/

echo $json;
