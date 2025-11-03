<?php 

include("./extends/header.php");

?>

<!-- update sweet alert  -->

<?php if(isset($_SESSION['update_success'])) : ?>

<script>
const Tost = Swal.mixin({
  toast: true,
  position: "top-end",
  background : "#2269f4",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});

Tost.fire({
  icon: "success",
  title: "<?=$_SESSION['update_success']?>",
});
</script>

<?php endif;unset($_SESSION['update_success']); ?>

<!-- showing error message -->

<?php if(isset($_SESSION['update_error'])) : ?>

<script>
const Tost = Swal.mixin({
  toast: true,
  position: "top-end",
  background : "#f1c40f",
  color : "#fff",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});

Tost.fire({
  icon: "error",
  title: "<?=$_SESSION['update_error']?>",
});
</script>

<?php endif;unset($_SESSION['update_error']); ?>



                        
<div class="row">
<div class="col">
<div class="page-description">
<h1>Profile</h1>
</div>
</div>
</div>                        

<!-- name update area -->

<div class="row">

  <div class="col-6 bg-primary">
    <div class="card-header">
      <h4>Name Update</h4>
    </div>
    <div class="card-body">
  <div class="mb-3">

    <form action="profile_post.php" method="POST">
    <input type="text" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp" name="name">
    <button type="submit" name="name_update" class="btn btn-warning">update</button>
  </form>
  </div>
    </div>
  </div>

  <!-- email update area -->

<div class="col-6 bg-danger">
    <div class="card-header">
      <h4>Email Update</h4>
    </div>
    <div class="card-body">
  <div class="mb-3">

    <form action="profile_post.php" method="POST">
    <input type="email" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
    <button type="submit" name="email_update" class="btn btn-warning">update</button>
  </form>
  </div>
    </div>
  </div>

  <!-- update password -->

  <div class="col-6 mt-3">
    <div class="card">
      <div class="card-header">
        <h5>Update Password</h5>
      </div>
      <div class="card-body">

    <form action="profile_post.php" method="POST">

    <label for="form">current password</label>
    <input type="password" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp" name="current_password">
    <label for="form">new password</label>
    <input type="password" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp" name="new_password">
    <label for="form">confirm password</label>
    <input type="password" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp" name="confirm_password">
    <button type="submit" name="update_password" class="btn btn-warning">update</button>

    </form>
      </div>
    </div>
  </div>

<!-- image update part -->

<div class="col-6 mt-3">
  <div class="card">
    <div class="card-header">
      <h5>Image Update</h5>
    </div>
    <div class="card-body">
      <form action="profile_post.php" method="POST" enctype="multipart/form-data">
      <div>
        <img src="../images/profile/<?= $_SESSION['admin_image'] ?>" alt="" style="width: 50px; height: 50px; border-radious:50%">
      </div>
      
    <input type="file" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp" name="image">
    <button type="submit" name="image_update" class="btn btn-warning">update</button>
    </div>
    </form>
  </div>
</div>




</div>









<?php

include('./extends/footer.php');


?>



