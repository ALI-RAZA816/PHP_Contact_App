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
    
        $sql = $conn->prepare("SELECT * FROM user WHERE id = ?");
        $sql->execute([$deleteId]);
        $output = $sql->fetch(PDO::FETCH_ASSOC);
    
        
        if($output['prof_img']){
            unlink("../images/{$output['prof_img']}");
        }
            
        $sql1 = $conn->prepare("DELETE FROM user WHERE id = ?");
        $result = $sql1->execute([$deleteId]);
        
        if($result){
            echo json_encode([
                'status'=>'success',
                'message'=>'User Deleted'
            ]);
        }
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