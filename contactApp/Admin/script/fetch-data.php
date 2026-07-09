<?php 

    include "../config/config.php";
    try{
        $sql = $conn->prepare("SELECT * FROM message");
        $sql->execute();
        $result = $sql->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($result);

    }catch(PDOException $e){
        echo json_encode([
            'status'=>'error',
            'message'=>'Database error:' . $e->getMessage()
        ]);
    }catch(Exception $e){
        echo json_encode([
            'status'=>'error',
            'message'=>$e->getMessage()
        ]);
    }

    
?>