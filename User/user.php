<?php
include '../pages/header.php'
?>

<h1>welcome to our website</h1>
    <?php
    if(!isset($_COOKIE['role'])){
        echo'
        
        <div class="d-flex gap-2 p-5">
        
            <a href="../auth/login.php" class="btn btn-outline-info">Login</a>
            <a href="../auth/register.php" class="btn btn-outline-info">Register</a>
        </div>
        ';
        } else{
            echo'<a href="../auth/logout.php" class="btn btn-outline-info">Logout</a>';
        }
        ?>
<?php
include '../pages/footer.php'
?>