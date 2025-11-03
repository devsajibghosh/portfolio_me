<?php
// include db
include('../config/db.php');
// session start
session_start();

if (isset($_POST['name_update'])) {
    $name = trim($_POST['name']); // remove extra spaces

    // check if input field is blank
    if (empty($name)) {
        $_SESSION['update_error'] = "Name cannot be empty!";
        header("Location: profile.php");
        exit;
    }

    $user_id = $_SESSION['admin_id'];
    $update_query = "UPDATE users SET name='$name' WHERE id='$user_id'";

    if (mysqli_query($db_connect, $update_query)) {
        $_SESSION['admin_name'] = $name;
        $_SESSION['update_success'] = "Update Successful";
    } else {
        $_SESSION['update_error'] = "Database update failed!";
    }

    header("Location: profile.php");
    exit;
}



// email update area



if(isset($email_update)){

$email = $email = trim($_POST['email']);
$email_update = $_POST['email_update'];


  // check empty data field

  if(empty($email)){
        $_SESSION['update_error'] = "email cannot be empty!";
        header("Location: profile.php");
        exit;
  }

    $user_id = $_SESSION['admin_id'];
    $update_query = "UPDATE users SET email='$email' WHERE id='$user_id'";


    if (mysqli_query($db_connect, $update_query)) {
        $_SESSION['admin_email'] = $email;
        $_SESSION['update_success'] = "Update Successful";
    } else {
        $_SESSION['update_error'] = "Database update failed!";
    }

    header("Location: profile.php");
    exit;

}


// password update area


if(isset($_POST['update_password'])){
    $current_password = $_POST['current_password'];
    // current password encrypt
    $encrypt = md5($current_password);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $user_id = $_SESSION['admin_id'];

    if($current_password){
        
        $select_pass_query = "SELECT COUNT(*) AS pass_check FROM users WHERE id='$user_id' AND password='$encrypt'";
        $connect = mysqli_query($db_connect,$select_pass_query);
       
       if(mysqli_fetch_assoc($connect)['pass_check'] == 1){
        if($new_password){
            if($confirm_password){
                if($confirm_password == $new_password){
                    $new_encrypt = md5($new_password);
                    $update_query = "UPDATE users SET password='$new_encrypt' WHERE id='$user_id'";
                    mysqli_query($db_connect,$update_query);
                     $_SESSION['update_success'] = "sucessfully update ur password";
                     header("Location: profile.php");
                }else{
                     $_SESSION['update_error'] = "can't match ur pass";
                     header("Location: profile.php");
                }
            }else{
                 $_SESSION['update_error'] = "plz enter ur confirm pass";
                 header("Location: profile.php");
            }
        }else{
         $_SESSION['update_error'] = "plz enter ur new password";
         header("Location: profile.php");
        }

       }else{
         $_SESSION['update_error'] = "maybe u forget ur pass";
         header("Location: profile.php");
       }

    }else{
        $_SESSION['update_error'] = "plz enter ur current pass";
        header("Location: profile.php");
    }


}


// image update area

if(isset($_POST['image_update'])){
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $explode = explode('.',$image);
    $extension = end($explode);
    // image name creat ---
    $user_id = $_SESSION['admin_id'];
    $user_name = $_SESSION['admin_name'];
    $new_name = $user_id.'-'.$user_name.'-'.date("d-m-Y").'.'.$extension;

    $local_path = "../images/profile/".$new_name;

    // start update condition

    if(move_uploaded_file($image_tmp_name,$local_path)){
        $update_query_image = "UPDATE users SET image='$new_name' WHERE id='$user_id'";
        mysqli_query($db_connect,$update_query_image);
        $_SESSION['admin_image'] = $new_name;
        // message sent
        $_SESSION['update_success'] = "Sucessfully update your image";
        header("Location: profile.php");

    }else{
        $_SESSION['update_error'] = "Plz insert your image";
        header("Location: profile.php");
    }
}









?>
