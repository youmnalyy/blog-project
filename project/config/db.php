<?php


try {
    $conn =mysqli_connect(hostname:"localhost",username:"root",password:"",database:"blog_app_330");
    if(!$conn){
        header(header:"Location: ../views/maintenance.php");
        exit;
    }

} catch (\Throwable $th) {
    header(header:"Location: ../views/maintenance.php");
        exit;
}
