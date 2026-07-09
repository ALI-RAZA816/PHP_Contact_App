<?php 

    include "../config/config.php";
    try{
        if(!isset($_GET['search']) || $_GET['search'] === ''){
            echo json_encode([
            'status'  => 'error',
            'message' => 'Missing or empty parameter'
            ]);
            exit;
        }
    
        $search = $_GET['search'];
        if(!is_string($search)){
            echo json_encode([
                'status'  => 'error',
                'message' => 'Search must be a string'
            ]);
                exit;
        }
    
        $sql = $conn->prepare("SELECT * FROM message WHERE sender LIKE ? OR email LIKE ? OR subject LIKE ? ");
    
        $newSearch = '%' . $search . '%';
        $sql->execute([$newSearch, $newSearch, $newSearch]);
        $result = $sql->fetchAll(PDO::FETCH_ASSOC);
        if($result && $sql->rowCount() > 0){
            echo json_encode($result);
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