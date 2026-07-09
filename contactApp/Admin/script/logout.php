<?php 

    session_start();
    if(isset($_SESSION['user_id'])  || isset($_SESSION['user_name']) || isset($_SESSION['user_role'])){
        session_unset();
        session_destroy();
        echo json_encode([
            'status'=>'success',
            'message'=>'You logout'
        ]);
    }else{
        echo json_encode([
            'status'=>'error',
            'message'=>'Login to your account'
        ]);
    }

?>