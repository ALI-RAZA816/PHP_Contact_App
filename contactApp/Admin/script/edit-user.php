<?php 

    header('Content-Type: application/json');
    include "../config/config.php";

    try{
        $id = $_POST['id'];
        $name = $_POST['name'];
        $oldImage = $_POST['oldImage'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $role = $_POST['role'];
        $status = $_POST['status'];

        if(!$id || !$name || !$oldImage || !$email || !$phone || !$role || !$status){
            echo json_encode([
                'status'=>'error',
                'message'=>"field is required"
            ]) ;
            exit;
        }

        if(empty($_FILES['profileImg']['name'])){
            $NEW_IMG_1 = $oldImage;
        }else{
            $IMAGE_1_NAME = $_FILES['profileImg']['name'];
            $IMAGE_1_TYPE = $_FILES['profileImg']['type'];
            $IMAGE_1_TMP = $_FILES['profileImg']['tmp_name'];
            $IMAGE_1_SIZE = $_FILES['profileImg']['size'];
    
            $IMAGE_1_EXPLODE = explode('.',$IMAGE_1_NAME);
            $IMAGE_1_END = end($IMAGE_1_EXPLODE);
            $IMAGE_1_EXT = strtolower($IMAGE_1_END);
            $EXTENSIONS = array("png","jpeg","jpg");
            if(!in_array($IMAGE_1_EXT, $EXTENSIONS)){
                echo json_encode([
                    'status'=>'error',
                    'message'=>"Choose PNG or JPEG file format"
                ]) ;
                die();
            }
    
            if($IMAGE_1_SIZE > 3145728){
                echo json_encode([
                    'status'=>'error',
                    'message'=>"File size must be 3MB or less"
                ]) ;
                die();
            }
    
            $NEW_IMG_1 = time()."-".basename($IMAGE_1_NAME);
            $ACTUAL_IMAGE_1 = "../images/".$NEW_IMG_1;
            if(!move_uploaded_file($IMAGE_1_TMP, $ACTUAL_IMAGE_1)){
                 echo json_encode([
                    'status'=>'error',
                    'message'=>"Cannot upload image"
                ]) ;
                die();
            }
            
        }
       
        if($NEW_IMG_1 !== null){
    
            $sql = $conn->prepare("UPDATE user SET name = ?, email = ?, prof_img = ?, phone = ?, role = ?, account_status = ? WHERE id = ?");
            $result = $sql->execute([$name, $email, $NEW_IMG_1, $phone, $role, $status, $id]);
        }else{
             $sql = $conn->prepare("UPDATE user SET name = ?, email = ?, phone = ?, role = ?, account_status = ? WHERE id = ?");
            $result = $sql->execute([$name, $email, $phone, $role, $status, $id]);
        }
        
        if($result){
            echo json_encode([
                "status"=>'success',
                "message"=>"Updated"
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