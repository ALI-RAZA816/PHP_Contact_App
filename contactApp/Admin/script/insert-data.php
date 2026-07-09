<?php 

    header('Content-Type: application/json');
    include "../config/config.php";

    try{
        $input = file_get_contents('php://input');
        $output = json_decode($input, true);

        if($output === null){
            throw new Exception("Not valid data");
            die();
        }

        $fullName = $output['name'];
        $email = $output['email'];
        $phone = $output['phone'];
        $subject = $output['subject'];
        $message = $output['message']; 
        $date = date('F j, Y');     

        if(!$fullName || !$email || !$phone || !$subject || !$message){
            echo json_encode([
                "status" => 'error',
                'message' => 'Field is required'
            ]);
            die();
        }

        $sql = $conn->prepare("INSERT INTO message (sender, email, phone, subject, message, date) VALUES (?, ?, ?, ?, ?, ?)");
        $result = $sql->execute([$fullName, $email, $phone, $subject, $message, $date ]);
        if($result){
            echo json_encode([
                'status'=>'success',
                'message'=>'Record Successfully Added'
            ]);
        }
    }catch(PDOException $e){
        echo json_encode([
            'status'=>'error',
            'message'=>$e->getMessage()
        ]);
    }catch(Exception $e){
        echo json_encode([
            'status'=>'error',
            'message'=>$e->getMessage()
        ]);
    }


?>