<?php

try{

    $host = "localhost";
    $dbname = "myblog_2026";
    $dbuser = "root";
    $dbpassword = "";

    //dsn = data source name//
    $dsn = "mysql:host=$host;dbname=$dbname";

    $conn = new PDO($dsn,$dbuser,$dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connection Successful";

}catch(PDOException $e){

    die("Connection Fail:".$e->getMessage());

}

?>