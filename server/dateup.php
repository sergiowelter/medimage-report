<?php
    include 'conn.php';
    ini_set('error_reporting', E_STRICT);
    

    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST');
    header('Access-Control-Allow-Headers: X-Requested-With,content-type');
    header('Access-Control-Allow-Credentials: true');
    header('Content-Type: application/json');



    $study    = $_POST['study'];

    $obj = new stdclass;
    $obj->Resposta[0]->status = "NOT";

    try{
        $sql = "update study_done set selecao = 1 where STD_INSTANCEUID =  '{$study}'";

        $result = odbc_exec($conn, $sql);
    
        if(!odbc_error($result)){
            $obj->Resposta[0]->status = "OK";
        }else{
            $obj->Resposta[0]->status = $sql;
        }

    } catch (Exception $e){
        $obj->Resposta[0]->status = "FAIL";
    }
    $conn = null;

    echo json_encode($obj);

?>