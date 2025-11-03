<?php 
include('../config/db.php');
session_start();

// insert into db__portfolios

if(isset($_POST['portfolio_insert'])){

  $title = $_POST['title'];
  $description = $_POST['description'];
  $image = $_FILES['image']['name'];
  $explode = explode('.',$image);
  $extension = end($explode);
  $img_new_name = $title.'-'.date('s-i-h').'.'.$extension;
  
  $tmp_name = $_FILES['image']['tmp_name'];
  $path = '../images/portfolio/'.$img_new_name ;

  if(move_uploaded_file($tmp_name,$path)){

    if($title && $description && $path){

      $insert_query = "INSERT INTO portfolios (title,description,image) VALUES ('$title','$description','$img_new_name')";
      mysqli_query($db_connect,$insert_query);

      $_SESSION['update_success'] = "Insert Successful";
      header('location: portfolio.php');
    }

  }
  else{
      $_SESSION['error_message'] = "Please Insert";
      header('location: portfolio_insert.php');
      }

}

// change status portfolios


  if(isset($_GET['change_status'])){

    $id = $_GET['change_status'];
    $status_query = "SELECT * FROM portfolios WHERE id='$id'";

    $connect = mysqli_query($db_connect,$status_query);
    $portfolio = mysqli_fetch_assoc($connect);

    if($portfolio['status'] == 'active'){
      $update_query = "UPDATE portfolios SET status='deactive' WHERE id='$id'";
      mysqli_query($db_connect,$update_query);
      $_SESSION['update_success'] = "Status: Deactive";
      header('location: portfolio.php');
      header('location: portfolio.php');
    }else{
      $update_query = "UPDATE portfolios SET status='active' WHERE id='$id'";
      mysqli_query($db_connect,$update_query);
      $_SESSION['update_success'] = "Status: Active";
      header('location: portfolio.php');
    }

  }



    // delete your post 

    if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $delete_query = "DELETE FROM portfolios WHERE id='$id'";
    mysqli_query($db_connect,$delete_query);
    $_SESSION['update_success'] = "Deleted";
    header('location: portfolio.php');
  }

  // Edit your post 


  if(isset($_POST['service_insert'])){

      $title = $_POST['title'];
  $description = $_POST['description'];
  $image = $_FILES['image']['name'];
  $explode = explode('.',$image);
  $extension = end($explode);
  $img_new_name = $title.'-'.date('s-i-h').'.'.$extension;
  
  $tmp_name = $_FILES['image']['tmp_name'];
  $path = '../images/portfolio/'.$img_new_name ;

  if($title && $description && $icon){

    $insert_query = "INSERT INTO services (title,description,icon) VALUES ('$title','$description','$icon')";

    mysqli_query($db_connect,$insert_query);
    // header('location: ')

  header('location: service.php');

  }

}


// update area


if(isset($_POST['portfolio_update'])){

  $title = $_POST['title'];
  $description = $_POST['description'];
  $image = $_FILES['image']['name'];
  $explode = explode('.',$image);
  $extension = end($explode);
  $id = $_POST['portfolio_id'];
  $img_new_name = $id.'-'.date('s-i-h').'.'.$extension;
  
  $tmp_name = $_FILES['image']['tmp_name'];
  $path = '../images/portfolio/'.$img_new_name ;

  if($title && $description){

    $update_query = "UPDATE portfolios SET title='$title',description='$description' WHERE id='$id' ";
    mysqli_query($db_connect,$update_query);
    
  }

  $select_image = "SELECT * FROM portfolios WHERE id='$id'";
  $connect = mysqli_query($db_connect,$select_image);
  $portfolio = mysqli_fetch_assoc($connect);
  $update_path = '../images/portfolio/'.$portfolio['image'] ;

  if($image){
    if(move_uploaded_file($tmp_name,$path)){
      unlink($update_path);
      $update_query = "UPDATE portfolios SET image='$img_new_name' WHERE id='$id' ";
      mysqli_query($db_connect,$update_query);
      $_SESSION['update_success'] = "Edit Updated";
      header('location: portfolio.php');
    }
  }else{
    $_SESSION['error_message'] = "Owwps Have an error!";
    header('location: portfolio.php');
  }

}




?>