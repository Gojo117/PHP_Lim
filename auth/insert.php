<?php
    require 'connection.php';
    if(isset($_POST['register'])){
        $name = $_POST['username'];
        $email = $_POST['email'];
        $password = md5($_POST['pass']);
        $register = "INSERT INTO tbl_user (name,email,password) VALUES ('$name','$email','$password')";
        $rs=mysqli_query($conn,$register);
        if($rs){
            header('location: login.php');

        }else{
            header('location: register.php');
        }
    }