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
$dir     = $_GET['dir'];
$diretorio = base64_decode($dir);
$dicom = getenv('dicom');



$mod     = '';
$exam    = substr($study,0,2);

if($exam == 'CR' or $exam == 'DX' or $exam == 'RX'){
    $mod = 'CR';
}else{
    $mod= 'US';
}

//$ip     = preg_replace('/[^0-9A-Za-z.]/', '', $ip);
$portal = preg_replace('/[^0-9A-Za-z.]/', '', $portal);
$year   = preg_replace('/[^0-9A-Za-z.]/', '', $year);
$month  = preg_replace('/[^0-9A-Za-z.]/', '', $month);
$study  = preg_replace('/[^0-9A-Za-z.]/', '', $study);

$array  = array('ip' => $ip, 'portal' => $portal, 'year' => $year, 'month' => $month, 'study' => $study, 'dir' => $dir);

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $ip.'/'.$portal.'/select_img/fdp.php');
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt(
    $curl,
    CURLOPT_POSTFIELDS,
    http_build_query($array)
);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$return = curl_exec($curl);

curl_close($curl);



$obj = json_decode($return);


$imgs  =  $obj->Dados[0]->imgs;
$dir   =  $obj->Dados[0]->dir;
$year  =  $obj->Dados[0]->year;
$month =  $obj->Dados[0]->month;
$study =  $obj->Dados[0]->study;
if(isset($obj->Dados[0]->ordem)){
    $ordem =  $obj->Dados[0]->ordem;
    
}


$imgn  =  count($imgs);
$pulo  = 0;
$top   = '';

/*if($mod == 'CR'){
    if($imgn == 2 or $imgn == 3){
        $pulo = 1;
    }elseif($imgn == 4 or $imgn == 5 or $imgn == 6){
        $pulo = 2;
    }elseif($imgn == 1){
        $pulo = 3;
    }
}else{
    $pulo = 2;
}*/

$resto =  $imgn % 3;

if(isset($_GET['padrao'])){
    $html = '<table class="table table-image" width="100%;" style="text-align:center;background-color:black;"><tr>';
}else{
    $html = '<table class="table table-image" width="100%;" style="text-align:center;"><tr>';
}

$i = 0;
$imagm = '';
$imagem= '';
$diferenca = 0;
$aqui = 0;
$x = 0;
$t = 0;

if(isset($ordem)){
    $imagens = $ordem;
}else{
    $imagens = $imgs;
}

if(is_string($imagens) == 1){
    $imgx   = explode('|', $imagens);
    $empty  = array_search("", $imgx);
    if($empty!==false){
        unset($imgx[$empty]);
    }
    $imagens = $imgx;

}

foreach ($imagens as $img) {
    $imagm = $dir. "\\" . $img ;
    list($largura, $altura) = getimagesize($imagm);
    if(isset($_GET['padrao'])){
        $padrao = $_GET['padrao'];
        $padx   = explode('x', $padrao);
        $pad =  $padx[0];
        $pad = (int)$pad;
        $padd = $padx[1];
        $padd = (int)$padd;
        $pulo = $pad;
        if($pad == 2 and $padd == 3){
            $aqui = 12345;
            $imagem = "width:450px;";
        }elseif($pad == 2 and $padd == 4){
            $imagem = "width:350px;";
            $aqui = 123456;
        }elseif($pad == 3 and $padd == 1){
            $imagem = "width:100%;";
        }
        elseif($pad == 3 and $padd == 2){
            $imagem = "width:600px;";
        }
        elseif($pad == 3 and $padd == 3){
            $imagem = "width:600px;";
        }
        elseif($pad == 3 and $padd == 4){
            $imagem = "width:350px;";
        }
        elseif($pad == 3 and $padd == 5){
            $imagem = "width:250px;";
        }
        elseif($pad == 4 and $padd == 3){
            $imagem = "width:400px;";
        }
        elseif($pad == 4 and $padd == 4){
            $imagem = "width:600px;";
        }
        elseif($pad == 4 and $padd == 5){
            $imagem = "width:600px;";
        }
        elseif($pad == 4 and $padd == 6){
            $imagem = "width:230px;";
        }
        elseif($pad == 5 and $padd == 3){
            $imagem = "width:300px;";
        }
        elseif($pad == 5 and $padd == 4){
            $imagem = "width:400px;";
        }
        elseif($pad == 5 and $padd == 5){
            $imagem = "width:600px;";
        }
        elseif($pad == 5 and $padd == 6){
            $imagem = "width:600px;";
        }
        elseif($pad == 5 and $padd == 7){
            $imagem = "width:190px;";
        }
        $top  = '4cm';

    }else{
        if($mod == 'CR'){
            if($height > $altura and $x >= 1){
                $diferenca = 2; 
            }elseif($height < $altura and $x >= 1){
                $diferenca = 3;
            }elseif($height == $altura and $x >= 1){
                $diferenca = 1;
            }
    
            if($imgn == 1){
                $imagem = "width: 100%;";
                $top  = '4cm';
                $pulo = 2;
                $aqui = 1;
    
            }else{
                if($altura > $largura){
                    /*if($diferenca <=1){
                        $imagem = "width: 85%;";
                        $top  = '4cm';
                        $pulo = 1;
                        $aqui = 2;
                    }else*/
                    if($imgn == 2 or $imgn == 3){
                        $imagem = "width: 600px;";
                        $top  = '4cm';
                        $pulo = 1;
                        $aqui = 3;
                    }elseif($imgn >= 4){
                        $imagem = "width: 400px;height: 470px;";
                        $top  = '4cm';
                        $aqui = 8;
                        $pulo = 2;
                    }
                    //$imagem = "width: 470px;-webkit-transform: rotate(90deg); -ms-transform: rotate(90deg); transform: rotate(90deg); margin-left: 30%; margin-top:-100px;"
                }elseif($imgn == 2 or $imgn == 3){
                    if($diferenca == 2){
                        $imagem = "width: 470px; height: 400px;";
                        $top  = '4cm';
                        $pulo = 2;
                        $aqui = 4;
                    }else{
                        $imagem = "width: 550px;height: 450px;";
                        $pulo   = 1;
                        $top  = '4cm';
                        $aqui = 5;
                    }
                }elseif($imgn >= 4){
                    $imagem = "width: 300px;";
                    $top  = '4cm';
                    $pulo = 2;
                    $aqui = 6;
                }
            }
    
    
            /*($altura < $largura and $pulo === 2){
                $imagem = "width:100%;";
            }elseif($altura < $largura and $pulo === 1){
                $imagem = "width: 350px;";
            }elseif($pulo ===3){
                $imagem = "width:100%;";
            }*/
        }else{
            if($imgn == 2 or $imgn == 3){
                $pulo = 1;
                $imagem = "width:80%;";
            }else{
                $pulo = 2;
                $imagem = "width:100%;";
            }
           
            $top  = '4cm';
            $aqui = 7;
        }
    }

    $i++;
    $x++;

    $subst = substr($img ,0, 2);
    if(isset($_GET['prfx'])){
        $prfx = $_GET['prfx'];
        if($subst === $prfx){
            $html .= "<td style='background-color:black;'><p><img src='".$dir."\\" . $img . "'  style='".$imagem."'></p></td>";
            $t++;
        }
    }else{
        $html .= "<td style='background-color:black;'><p><img src='".$dir."\\" . $img . "'  style='".$imagem."'></p></td>";
    }
    if(isset($_GET['prfx'])){
        if ($t === $pulo) {
            $html .= "</tr>";
            $html .= "<tr style='height: 300px;'>";
            $t=0;
        }
    }else{
        if ($i === $pulo) {
            $html .= "</tr>";
            $html .= "<tr style='height: 300px;'>";
            $i=0;
        }
    }

    $height = $altura;
    $width  = $largura;
}
$html .= "</tr>";
$html .= '</table>';



$imgs = $obj->Dados[0]->imgs;

if(isset($obj->Dados[0]->ordem)){
    $ordem =  $obj->Dados[0]->ordem;
    
}


$study_array = array('study' => $study);

$curl2 = curl_init();
curl_setopt($curl2, CURLOPT_URL, $ip.'/'.$portal.'/select_img/pdf_data.php');
curl_setopt($curl2, CURLOPT_POST, true);
curl_setopt(
    $curl2,
    CURLOPT_POSTFIELDS,
    http_build_query($study_array)
);
curl_setopt($curl2, CURLOPT_RETURNTRANSFER, true);

$return2 = curl_exec($curl2);

$obj2 = json_decode($return2);

$accnum      = $obj2->Data[0]->accnum;
$pacname      = $obj2->Data[0]->pacname;
$idade        = $obj2->Data[0]->idade;
$medname      = $obj2->Data[0]->medico;
$dataexm      = $obj2->Data[0]->dataexm;
$dtnascimento = $obj2->Data[0]->dtnascimento;


$logo = $ip.'/'.$portal.'/img/logo.png';
function get_http_response_code($logo)
{
    $headers = get_headers($logo);
    return substr($headers[0], 9, 3);
}
$rodape = $ip.'/'.$portal.'/img/logoRodape.png';
function get_http_response_code_2($rodape)
{
    $pes = get_headers($rodape);
    return substr($pes[0], 9, 3);
}

$logo_img = $ip.'/'.$portal.'/img/logo_imgs.png';
function get_http_response_code_imgs($logo_img)
{
    $imgs = get_headers($logo_img);
    return substr($imgs[0], 9, 3);
}

$get_http_response_code     = get_http_response_code($logo);
$get_http_response_code_2   = get_http_response_code_2($rodape);
$get_http_response_code_imgs = get_http_response_code_imgs($logo_img);

if ($get_http_response_code_imgs == 200) {
    $header1 = "<!--mpdf
                <htmlpageheader name='letterheader'>
                <table width='100%' style=' font-family: Helvetica, sans-serif;  font-size: 10pt;'>
                    <tr>
                        
                        <td width='50%'>
                            <img src='".$ip.'/'.$portal."'/img/logo_imgs.png'>
                            
                        </td>
                
                
                        <td>
                    
                            &nbsp;&nbsp;
                        </td>
                        <td>
                        <span style='font-family: sans-serif;'>Paciente: <b>" . $pacname . "</b></span><br />";

    if (strlen($dtnascimento) > 3) {
        $header1 .=  "Nascimento:" . $dtnascimento . "<br />";
    }
    if (strlen($medname) > 3) {
        $medname . "<br />";
    }
    if (strlen($accnum) > 3) {
        $header1 .= "Exame: " . $accnum;
    }

    $header1 .= "Data do Exame: " . $dataexm . " 
                        </td>
                    </tr>
                </table>
                </htmlpageheader>
                <htmlpagefooter name='letterfooter'>
                    <div style='padding-top: 2cm;'><table width='100%' style='font-family:  Helvetica, sans-serif; margin-top: 5cm;'>
                    ";
    $header1 .= "<tr><td style='width:40%;'>&nbsp;</td><td><td style='width:40%;'>&nbsp;</td><td style='width:20%;'></td></tr>";


    $header1 .= "
                   </table></div>
                </htmlpagefooter>
                mpdf-->
                
                <style>
                @page {
                    margin-top: ".$top.";
                    margin-bottom: 0cm;
                    margin-left: 0cm;
                    margin-right: 0cm;
                    header: html_letterheader;
                    footer: html_letterfooter;
                }
                footer{
                    
                }
                </style>";
} else {
    $header1 = "<!--mpdf
                <htmlpageheader name='letterheader'>
                    <table width='100%' style=' font-family: Helvetica, sans-serif;  font-size: 10pt;'>
                        <tr>
                            
                            <td>
                        
                                &nbsp;&nbsp;
                            </td>
                            <td>
                            <span style='font-family: sans-serif;'>Paciente: <b>" . $pacname . "</b></span><br />";
    if (strlen($dtnascimento) > 3) {
        $header1 .=  "Nascimento: " . $dtnascimento . "<br />";
    }
    if (strlen($medname) > 3) {
        $header1 .= $medname . "<br />";
    }
    if (strlen($accnum) > 3) {
        $header1 .= "Exame: " . $accnum;
    }
    $header1 .= "Data do Exame: " . $dataexm . " 
                            </td>
                            <td width='50%'>
                                &nbsp;
                                
                            </td> 
                        </tr>
                    </table>
                </htmlpageheader>
                <htmlpagefooter name='letterfooter'>
                    <div style='padding-top: 2cm;'><table width='100%' style='font-family:  Helvetica, sans-serif; margin-top: 5cm;'>
                    ";
    $header1 .= "<tr><td><td style='width:40%;'>&nbsp;</td><td style='width:20%;'></td>";
    $header1 .= "<td style='width:40%;'>&nbsp;</td></tr><tr><td style='width:40%;'>&nbsp;</td><td style='font-size: 9pt;'>Pagina <b>{PAGENO}</b> de <b>{nbpg}</b></td><td style='width:40%;'>&nbsp;</td></tr>";






    $header1 .= "
                </table></div>
                </htmlpagefooter>
                mpdf-->
                
                <style>
                @page {
                    margin-top: 4cm;
                    margin-bottom: 0cm;
                    margin-left: 0cm;
                    margin-right: 0cm;
                    header: html_letterheader;
                    footer: html_letterfooter;
                }
                footer{
                    
                }
                </style>";
}

include('mpdf/mpdf.php');
if(isset($_GET['padrao'])){
    $mpdf = new mPDF('','A3');
}else{
    $mpdf = new mPDF();
}


$mpdf->allow_charset_convertion = true;
$mpdf->charset_in = 'UTF-8';
$mpdf->SetTitle($pacname);
$mpdf->WriteHTML($header1);
$mpdf->WriteHTML($html);
$mpdf->Output("docs/" . $dirname . '.pdf', 'I');
