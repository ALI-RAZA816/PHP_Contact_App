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

        $deleteId = $_GET['id'];

        if(!is_numeric($deleteId)){
            echo json_encode([
                'status'  => 'error',
                'message' => 'ID must be a number'
            ]);
            exit;
        }
    
        $sql = $conn->prepare("DELETE FROM message WHERE id = ?");
        $result = $sql->execute([$deleteId]);
    
        if($result){
            echo json_encode([
                'status'=> 'success',
                'message'=>'delete'
            ]);
        }else{
            echo json_encode([
                'status'=> 'error',
                'message'=>"can't deleted"
            ]);    
        }
    }catch(PDOException $e){
         echo json_encode([
                'status'=> 'error',
                'message'=>$e->getMessage()
            ]);
    }


?>