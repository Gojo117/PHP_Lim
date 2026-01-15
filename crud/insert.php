<?php
include 'connection.php';

if (isset($_POST['btnSubmit'])) {

    $username = $_POST['username'];
    $gender   = $_POST['gender'];
    $email    = $_POST['email'];
    $insert = "INSERT INTO tbl_student (username, gender, email) 
               VALUES ('$username', '$gender', '$email')";

    $ex = mysqli_query($com, $insert);

    if ($ex) {
        header("Location: table.php");
       
    } else {
        header("Location: form with database.php");
       
    }
}
?>
