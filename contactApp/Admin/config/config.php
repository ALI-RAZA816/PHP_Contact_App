<?php 

    $db_name = "mysql:host=localhost;dbname=contactapp";
    $username = 'root';
    $password = '';

    try{
        $conn = new PDO($db_name, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
        die("Connection error".$e->getMessage());
    }

?>