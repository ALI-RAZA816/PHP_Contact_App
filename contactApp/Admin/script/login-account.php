<?php 

    header('Content-Type: application/json');
    include "../config/config.php";
    
    try{
        session_start();
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if(!is_array($data)){
            throw new Exception('Invalid Json Data');
        }
    
        $login_email = $data['l_email'];
        $login_password = $data['l_password'];

        if(!$login_email || !$login_password){
            throw new Exception("Field are required");
        }
    
        $sql = $conn->prepare("SELECT * FROM user WHERE email = ?");
        $sql->execute([$login_email]);
        $result = $sql->fetch(PDO::FETCH_ASSOC);
    
        if(!$result && $sql->rowCount() == 0){
            echo json_encode([
                'status'=>'error',
                'message'=>'Email does not exists'
            ]);
            exit;
        }
            
        if(!password_verify($login_password,$result['password'])){
            echo json_encode([
                'status'=>'error',
                'message'=>'Password does not match'
            ]);
            exit; 
        }
    
        if($result && $sql->rowCount() > 0){
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['user_name'] = $result['name'];
            $_SESSION['user_email'] = $result['email'];
            $_SESSION['user_role'] = $result['role'];
            echo json_encode([
                'status'=>'success',
                'message'=>'Login Successful'
            ]);
        }

    }catch(PDOException $e){
        echo json_encode([
            'status'=>'success',
            'message'=>'Database error:' . $e->getMessage()
        ]);
    }    



?>