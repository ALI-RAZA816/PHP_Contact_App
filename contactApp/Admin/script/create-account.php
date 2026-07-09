<?php 

    header('Content-Type: application/json');
    include "../config/config.php";

    try{
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
    
            if(!is_array($data)){
                throw new Exception('Invalid JSON data');
            }
        
            $name = $data['name'];
            $email = $data['email'];
            $password = $data['password'];
            $date = date('F j, Y');
            
            if(!$name || !$email || !$password){
                throw new Exception('Field are required');
            }

            $sql1 = $conn->prepare("SELECT * FROM user WHERE name = ? OR email = ?");
            $result = $sql1->execute([$name, $email]);
            if($result && $sql1->rowCount() > 0){
                echo json_encode([
                    'status'=>'error',
                    'message'=>'Email or name already exists'
                ]);  
                exit; 
            }
        
            $hassPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = $conn->prepare("INSERT INTO user (name, email, password, date) VALUES(?, ?, ?,?)");
            $result = $sql->execute([$name, $email, $hassPassword, $date]);
            if($result){
                // header("Location: http://localhost/contactApp/Admin/index.php");
                echo json_encode([
                    'status'=>'success',
                    'message'=>'Account Created'
                ]);
            }else{
                echo json_encode([
                    'status'=>'error',
                    'message'=>'Account cannot created'
                ]);
            }
        }else{
            header('Location: http://localhost/contactApp/not-found.php');
            die();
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