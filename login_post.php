<?php 
// db connect
include('./config/db.php');

// session start
session_start();


// main script here


$email = $_POST['email'];
$password = md5($_POST['password']);


if($email && $password){

  $select_query = "SELECT COUNT(*) AS result FROM users WHERE email='$email' AND password='$password' ";

  $connect = mysqli_query($db_connect,$select_query);

  if(mysqli_fetch_assoc($connect)['result'] == 1){

    $select_query = "SELECT * FROM users WHERE email='$email'";
    $user_connect = mysqli_query($db_connect,$select_query);
    $user = mysqli_fetch_assoc($user_connect);

    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_email'] = $user['email'];
    $_SESSION['admin_image'] = $user['image'];

    header('location: ./dashboard/home.php');
  }else{
    $_SESSION['login_error'] = "user can't register";
     header("Location: login.php");
  }


}








?>