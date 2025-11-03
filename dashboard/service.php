<?php 

include("./extends/header.php");

// including db
include('../config/db.php');

$services_select = "SELECT * FROM services";

$services = mysqli_query($db_connect,$services_select);
$serial = 0;

?>


<div class="row">
<div class="col">
<div class="page-description">
<h1>Services</h1>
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


  <?php foreach($services as $service) : ?>

    <tr>
      <td scope="row"><?= ++$serial ?></td>
      <td ><i class="<?= $service['icon'] ?>"></i></td>
      <td ><?= $service['title'] ?></td>
      <td ><?= $service['description'] ?></td>

      <td>
      <?php if($service == 'active') : ?>
       <a href="service_post.php?change_status=<?= $service['id'] ?>" class="badge bg-danger"><?= $service['status'] ?></a>
       <?php else : ?>
       <a href="service_post.php?change_status=<?= $service['id'] ?>" class="badge bg-success"><?= $service['status'] ?></a> 
       <?php endif; ?>
      </td>

      <td>

      <a class="btn btn-primary" href="service_edit.php?service_edit=<?= $service['id'] ?>">Edit</a>
      <a class="btn btn-danger" href="service_post.php?delete_id=<?= $service['id'] ?>">Delete</a>

      </td>

    </tr>
    
    <?php endforeach; ?>


  </tbody>
</table>
  </div>
</div>






























































<?php

include('./extends/footer.php');


?>