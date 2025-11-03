<?php
// db include
include('../config/db.php');



if(isset($_POST['service_insert'])){

  $title = $_POST['title'];
  $description = $_POST['description'];
  $icon = $_POST['icon'];

  if($title && $description && $icon){

    $insert_query = "INSERT INTO services (title,description,icon) VALUES ('$title','$description','$icon')";

    mysqli_query($db_connect,$insert_query);
    // header('location: ')

  header('location: service.php');

  }

}



  // service deleted


  if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $delete_query = "DELETE FROM services WHERE id='$id'";
    mysqli_query($db_connect,$delete_query);
    header('location: service.php');
  }


  // how to change status -

  if(isset($_GET['change_status'])){

    $id = $_GET['change_status'];
    $status_query = "SELECT * FROM services WHERE id='$id'";

    $connect = mysqli_query($db_connect,$status_query);
    $service = mysqli_fetch_assoc($connect);

    if($service['status'] == 'active'){
      $update_query = "UPDATE services SET status='deactive' WHERE id='$id'";
      mysqli_query($db_connect,$update_query);
      header('location: service.php');
    }else{
      $update_query = "UPDATE services SET status='active' WHERE id='$id'";
      mysqli_query($db_connect,$update_query);
      header('location: service.php');
    }



  }

  // service edit area

  if(isset($_POST['service_update'])){

  $title = $_POST['title'];
  $description = $_POST['description'];
  $icon = $_POST['icon'];
  $id = $_POST['service_id'];

  if($title && $description && $icon){

    $update_query = "UPDATE services SET title='$title',description='$description',icon='$icon' WHERE id='$id' ";

    mysqli_query($db_connect,$update_query);
    // header('location: ')

  header('location: service.php');

  }

}









?>