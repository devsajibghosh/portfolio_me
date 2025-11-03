<?php 

include("./extends/header.php");
include('../config/db.php');



$id = $_GET['portfolio_edit'];
$portfolio_query = "SELECT * FROM portfolios WHERE id='$id'";
$connect = mysqli_query($db_connect,$portfolio_query);
$portfolio = mysqli_fetch_assoc($connect);



?>


<div class="row">
<div class="col">
<div class="page-description">
<h1>Portfolio Update</h1>
</div>
</div>
</div>   


<!-- service insert area -->


<div class="row">
  <div class="col  px-5 py-5">

  <form action="portfolio_post.php" method="POST" enctype="multipart/form-data">

  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Portfolio Title</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="title" value="<?= $portfolio['title'] ?>">
    <input type="hidden" value="<?= $portfolio['id'] ?>" name="portfolio_id">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Portfolio Description</label>
   <textarea class="form-control" placeholder="here are services" id="floatingTextarea" name="description"><?= $portfolio['description'] ?></textarea>
  </div>

    <div class="mb-3">
      <img src="../images/portfolio/<?= $portfolio['image'] ?>" alt="" style="width:60px; height: 60px; border-radious: 10%;">
    </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Portfolio Image</label>
    <input type="file" class="form-control" id="inconinput" name="image">
  </div>

  <button type="submit" class="btn btn-primary" name="portfolio_update">Update</button>
</form>

  </div>
</div>




<!-- error message -->

<?php if(isset($_SESSION['error_message'])) : ?>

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
  icon: "error",
  title: "<?=$_SESSION['error_message']?>",
});
</script>

<?php endif;unset($_SESSION['error_message']); ?>























<?php

include('./extends/footer.php');


?>