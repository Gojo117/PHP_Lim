<?php   
    // session_start();
    // session_unset();
    // session_destroy();
    // header('location: ../index.php');
    setcookie("role","",time() -60 , "/");
    header("location: ../index.php");