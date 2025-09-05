<?php
session_start();

try{
    $pdo = new PDO("mysql:dbname=classificados;host=localhost","root","root");
}catch(PDOException $e) {
    echo "FALHOU: ".$e->getMessage();
    exit;
}

?>