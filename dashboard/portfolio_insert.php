<?php 

include("./extends/header.php");
include("./extends/icons.php");

?>


<div class="row">
<div class="col">
<div class="page-description">
<h1>Portfolio Insert</h1>
</div>
</div>
</div>   


<!-- service insert area -->


<div class="row">
  <div class="col  px-5 py-5">
    <form action="portfolio_post.php" method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Portfolio Title</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="title">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Portfolio Description</label>
   <textarea class="form-control" placeholder="here are services" id="floatingTextarea" name="description"></textarea>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Portfolio Image</label>
    <input type="file" class="form-control" id="inconinput" name="image">
  </div>

  <button type="submit" class="btn btn-primary" name="portfolio_insert">Insert</button>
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