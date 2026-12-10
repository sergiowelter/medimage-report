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

$ip     = preg_replace('/[^0-9A-Za-z.]/', '', $ip);
$portal = preg_replace('/[^0-9A-Za-z.]/', '', $portal);
$year   = preg_replace('/[^0-9A-Za-z.]/', '', $year);
$month  = preg_replace('/[^0-9A-Za-z.]/', '', $month);
$study  = preg_replace('/[^0-9A-Za-z.]/', '', $study);


$array  = array('ip' => $ip, 'portal' => $portal, 'year' => $year, 'month' => $month, 'study' => $study);

$curl = curl_init();  
curl_setopt($curl, CURLOPT_URL, 'http://'.$ip.'/'.$portal.'/select_img/fdp.php');  
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, 
http_build_query($array));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$return = curl_exec($curl);

curl_close($curl);

$obj = json_decode($return);

$imgs  =  $obj->Dados[0]->imgs;
$dir   =  $obj->Dados[0]->dir;
$year  =  $obj->Dados[0]->year;
$month =  $obj->Dados[0]->month;
$study =  $obj->Dados[0]->study;


$imgn  =  count($imgs);
$resto =  $imgn % 3;

$html = '<table class="table table-image"><tr>';
$i = 0;
foreach ($imgs as $img){
   $i++;
   $html .= "<td><img src='http://localhost/" . $year . "/" . $month . "/" . $study ."/1/".$img."' width='300px;'></td>";
   if($i===3){
       $html .= "</tr>";
       $html .= "<tr>";
       $i = 0;
   }

}
$html .= "</tr>";
$html .='</table>';











$imgs = $obj->Dados[0]->imgs;

$study_array = array('study' => $study);

$curl2 = curl_init();
curl_setopt($curl2, CURLOPT_URL, 'http://'.$ip.'/'.$portal.'/select_img/pdf_data.php');
curl_setopt($curl2, CURLOPT_POST, true);
curl_setopt($curl2, CURLOPT_POSTFIELDS, 
http_build_query($study_array));
curl_setopt($curl2, CURLOPT_RETURNTRANSFER, true);

$return2 = curl_exec($curl2);

$obj2 = json_decode($return2);

$accnum      = $obj2->Data[0]->accnum;
$pacname      = $obj2->Data[0]->pacname;
$idade        = $obj2->Data[0]->idade;
$medname      = $obj2->Data[0]->medico;
$dataexm      = $obj2->Data[0]->dataexm;
$dtnascimento = $obj2->Data[0]->dtnascimento;


$logo = 'http://'.$ip.'/'.$portal.'/img/logo.png';
function get_http_response_code($logo)
{
    $headers = get_headers($logo);
    return substr($headers[0], 9, 3);
}
$rodape = 'http://'.$ip.'/'.$portal.'/img/logoRodape.png';
function get_http_response_code_2($rodape)
{
    $pes = get_headers($rodape);
    return substr($pes[0], 9, 3);
}

$get_http_response_code = get_http_response_code($logo);
$get_http_response_code_2 = get_http_response_code_2($rodape);

if ($get_http_response_code == 200){
    $header1 = "<!--mpdf
                <htmlpageheader name='letterheader'>
                <table width='100%' style=' font-family: Helvetica, sans-serif;  font-size: 10pt;'>
                    <tr>
                        
                        <td width='50%'>
                            <img src='http://".$ip.'/'.$portal."/img/logo2.png'>
                            
                        </td>
                
                
                        <td>
                    
                            &nbsp;&nbsp;
                        </td>
                        <td>
                        <span style='font-family: sans-serif;'><b>" . $pacname . "</b></span><br />
                            " . $idade . "<br /> 
                            " . $medname . "<br />
                            " . $accnum . "<br />
                            " . $dtnascimento . "<br />
                            " . $dataexm . "
                        </td>
                    </tr>
                </table>
                </htmlpageheader>
                <htmlpagefooter name='letterfooter'>
                    <div style='padding-top: 2cm;'><table width='100%' style='font-family:  Helvetica, sans-serif; margin-top: 5cm;'>
                    ";
    if ($get_http_response_code_2 == 200) {

        $header1 .= "<tr><td style='width:40%;'>&nbsp;</td><td style='font-size: 9pt; width:20%;'>Pagina <b>{PAGENO}</b> de <b>{nbpg}</b></td><td style='width:40%;'>&nbsp;</td></tr>";
        $header1 .= "<tr style='width:100%;'><td colspan='3'><img src='http://".$ip.'/'.$portal."/img/logoRodape.png' style='width:100%;'></td></tr>";
    } else {


        $header1 .= "<tr><td style='width:40%;'>&nbsp;</td><td><td style='width:40%;'>&nbsp;</td><td style='width:20%;'></td></tr>";


        $header1 .= "<tr><td></td><td></td><td style='font-size: 9pt;'>Página <b>{PAGENO}</b> de <b>{nbpg}</b></td></tr>";
    }

    $header1 .= "
                   </table></div>
                </htmlpagefooter>
                mpdf-->
                
                <style>
                @page {
                    margin-top: 5cm;
                    margin-bottom: 3cm;
                    margin-left: 2cm;
                    margin-right: 2cm;
                    header: html_letterheader;
                    footer: html_letterfooter;
                }
                footer{
                    margin-top: 5cm;
                }
                </style>";

}else{
    $header1 = "<!--mpdf
                <htmlpageheader name='letterheader'>
                    <table width='100%' style=' font-family: Helvetica, sans-serif;  font-size: 10pt;'>
                        <tr>
                            
                            <td width='50%'>
                                &nbsp;
                                
                            </td>
                    
                    
                            <td>
                                <span style='font-family: sans-serif;'><b>" . $pacname . "</b></span><br />
                                " . $idade . "<br /> 
                                " . $medname . "<br />
                                " . $accnum . "<br />
                                " . $dtnascimento . "<br />
                                " . $dataexm . "
                            </td>
                        </tr>
                    </table>
                </htmlpageheader>
                <htmlpagefooter name='letterfooter'>
                    <div style='padding-top: 2cm;'><table width='100%' style='font-family:  Helvetica, sans-serif; margin-top: 5cm;'>
                    ";
    if ($get_http_response_code_2 == 200) {
        $header1 .= "<tr><td style='width:40%;'>&nbsp;</td><td style='font-size: 9pt; width:20%;'></td><td style='width:40%;'>&nbsp;</td></tr>";
        $header1 .= "<tr style='width:100%;'><td colspan='3'><img src='http://".$ip.'/'.$portal."/portal10/img/logoRodape.png' style='width:100%;'></td></tr>";
    } else {
         
        $header1 .= "<tr><td><td style='width:40%;'>&nbsp;</td><td style='width:20%;'></td>";
    }



    $header1 .= "<td style='width:40%;'>&nbsp;</td></tr><tr><td style='width:40%;'>&nbsp;</td><td style='font-size: 9pt;'>Pagina <b>{PAGENO}</b> de <b>{nbpg}</b></td><td style='width:40%;'>&nbsp;</td></tr>";
    
    $header1 .= "
                </table></div>
                </htmlpagefooter>
                mpdf-->
                
                <style>
                @page {
                    margin-top: 5cm;
                    margin-bottom: 2.5cm;
                    margin-left: 2cm;
                    margin-right: 2cm;
                    header: html_letterheader;
                    footer: html_letterfooter;
                }
                footer{
                    margin-top: 5cm;
                }
                </style>";
}

include('mpdf/mpdf.php');
$mpdf = new mPDF();

$mpdf->allow_charset_convertion = true;
$mpdf->charset_in = 'UTF-8';
$mpdf->SetTitle($pacname);
$mpdf->WriteHTML($header1);
$mpdf->WriteHTML($html);
$mpdf->Output("docs/" . $dirname . '.pdf', 'I');





