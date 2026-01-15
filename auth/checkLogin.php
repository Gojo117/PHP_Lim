<?php
require 'connection.php';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = md5($_POST['pass']);
    $select = "SELECT password,role FROM tbl_user WHERE email='$email'";
    $rs = mysqli_query($conn, $select);
    $row = mysqli_fetch_assoc($rs); {
        if ($password == $row['password']) {
            if ($row['role'] == 1) {
                if ($row['role'] == 1) {
                    setcookie(
                        'role',
                        $row['role'],
                        time() + (60),
                        "/",
                    );
                    header('location: ../admin/admin.php');
                };
            } else {
                setcookie(
                    'role',
                    $row['role'],
                    time() + (60),
                    "/",
                );
                header('location: ../User/user.php');
            }
        } else {
            echo '<script>alert("wrong passsword")</script>';
        }
    }
}
