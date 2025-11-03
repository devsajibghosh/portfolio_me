<?php 

include("./extends/header.php");
include("./extends/icons.php");

?>


<div class="row">
<div class="col">
<div class="page-description">
<h1>Services Insert</h1>
</div>
</div>
</div>   


<!-- service insert area -->


<div class="row">
  <div class="col  px-5 py-5">
    <form action="service_post.php" method="POST">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Service Title</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="title">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Service Description</label>
   <textarea class="form-control" placeholder="here are services" id="floatingTextarea" name="description"></textarea>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Service icon</label>
    <input type="text" class="form-control" id="inconinput" name="icon">
  </div>

  <div class="mb-3">
      <div class="card">
    <div class="card-body">
      <?php foreach($fonts as $font) : ?>
      <span class="fa-2x m-3">
        <i onclick="myFun()" class="<?= $font ?>"></i>
      </span>
      <?php endforeach; ?>
    </div>
      </div>
  </div>

   <script>
    
    let input = document.getElementById('inconinput');

    function myFun(){
      input.value = event.target.getAttribute('class');
    }


   </script>



  <button type="submit" class="btn btn-primary" name="service_insert">Insert</button>
</form>
  </div>
</div>





























































<?php

include('./extends/footer.php');


?>