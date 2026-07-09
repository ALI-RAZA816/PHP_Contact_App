<?php 

    include "../config/config.php";

    try{
        if(!isset($_GET['id']) || $_GET['id'] === ''){
            echo json_encode([
            'status'  => 'error',
            'message' => 'Missing or empty ID parameter'
            ]);
            exit;
        }
    
        $id = $_GET['id'];
    
        if(!is_numeric($id)){
            echo json_encode([
                'status'  => 'error',
                'message' => 'ID must be a number'
            ]);
            exit;
        }
    
        $sql = $conn->prepare("SELECT * FROM user WHERE id = ?");
        $sql->execute([$id]);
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