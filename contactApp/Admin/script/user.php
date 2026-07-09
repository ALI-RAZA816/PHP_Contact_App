<?php 

    include "../config/config.php";

    $sql = $conn->prepare("SELECT * FROM user");
    $sql->execute();
    $result = $sql->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($result);
    
?>