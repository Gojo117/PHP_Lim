<?php
    if($_COOKIE['role']!=1){
        header('location: ../index.php');
        exit;
     }

     include '../pages/header.php';
     ?>

<h1>welcome to dashboard</h1>
<a href="../auth/logout.php" class="btn btn-outline-info">Logout</a>
<?php 
    include '../pages/footer.php';
 ?>