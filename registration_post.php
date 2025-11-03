<?php 
// database connect

include('./config/db.php');

// session start
session_start();


$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_pass = $_POST['confirm_pass'];


if($name){
}else{
  $_SESSION['name_error'] = "name is missing";
  header("location: registration.php"); 
}

// email section

if($email){
  if(filter_var($email, FILTER_VALIDATE_EMAIL)){
    // Email is valid
  } else {
    $_SESSION['email_error'] = "Email is not valid";
    header("Location: registration.php");
    exit;
  }
} else {
  $_SESSION['email_error'] = "Email is missing";
  header("Location: registration.php");
  exit;
}

// password

$pattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\':"|,.<>\/?~]).{8,}$/';

if($password){
  if($pattern){

  }else{
    $_SESSION['pass_error'] = "password field must be strong";
    header("Location: registration.php");
  }
}else{
    $_SESSION['pass_error'] = "password is missing";
    header("Location: registration.php");
}

// confirm pass

if($confirm_pass){
  if($confirm_pass == $password){
  }else{
     $_SESSION['cn_error'] = "confirm pass does not match with pass";
    header("Location: registration.php");
}
}else{
   $_SESSION['cn_error'] = "confirm pass is missing";
    header("Location: registration.php");
}



// db connection

if($name && $email && $password){

  $select_query = "SELECT COUNT(*) AS email_check FROM users WHERE email='$email'";
  $connect = mysqli_query($db_connect,$select_query);

  // not insert duplicate email

  if(mysqli_fetch_assoc($connect)['email_check'] == 0){
    
    $encrypt = md5($password);
    $insert_query = "INSERT INTO users(name,email,password) VALUES ('$name','$email','$encrypt')";
    mysqli_query($db_connect,$insert_query);

    // data transfer

    $_SESSION['s_email'] = $email ;
    $_SESSION['s_password'] = $password;


    header("Location: login.php");


  }else{
     $_SESSION['email_exstis'] = "already taken this email";
     header("Location: registration.php");
  }

}else{
  $_SESSION['db_error'] = "something is wrong";
  header("Location: registration.php");
}




?>