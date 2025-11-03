<?php 
// included header
include("./extends/header.php");
// including db
include('../config/db.php');
// session start
// session_start();

$portfolios = "SELECT * FROM portfolios";

$portfolios = mysqli_query($db_connect,$portfolios);
$serial = 0;

?>




<div class="row">
<div class="col">
<div class="page-description">
<h1>Portfolios</h1>
</div>
</div>
</div>   


<!-- service insert area -->


<div class="row">
  <div class="col">
    <table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Icon</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Status</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>


  <?php foreach($portfolios as $portfolio) : ?>

    <tr>
      <td scope="row"><?= ++$serial ?></td>
      <td>
        <img src="../images/portfolio/<?= $portfolio['image'] ?>" alt="img" style="width:80px; height:80px;">
      </td>
      <td ><?= $portfolio['title'] ?></td>
      <td ><?= $portfolio['description'] ?></td>

      <td>
      <?php if($portfolio == 'active') : ?>
       <a href="portfolio_post.php?change_status=<?= $portfolio['id'] ?>" class="badge bg-danger"><?= $portfolio['status'] ?></a>
       <?php else : ?>
       <a href="portfolio_post.php?change_status=<?= $portfolio['id'] ?>" class="badge bg-success"><?= $portfolio['status'] ?></a> 
       <?php endif; ?>
      </td>

      <td>

      <a class="btn btn-primary" href="portfolio_edit.php?portfolio_edit=<?= $portfolio['id'] ?>">Edit</a>

      <a class="btn btn-danger" href="portfolio_post.php?delete_id=<?= $portfolio['id'] ?>">Delete</a>

      </td>

    </tr>
    
    <?php endforeach; ?>


  </tbody>
</table>
  </div>
</div>





<!-- success message print -->

<?php if(isset($_SESSION['update_success'])) : ?>

<script>
const Tost = Swal.mixin({
  toast: true,
  position: "top-end",
  background : "#fff",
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


<!-- errror message print -->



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