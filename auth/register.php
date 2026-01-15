<?php
include '../pages/header.php'
?>
<a href="../User/user.php">

    <i class="fa-solid fa-arrow-left p-3"></i>
</a>
<div class="container w-50 shadow p-5 rounded-2 ">
    <h1>Form Register</h1>
    <form action="insert.php" method="post">
        <div class="mt-3">
            <label for="Username" class="form-lable">Username</label>
            <input id="username" type="text" name="username" class="form-control" placeholder="Enter your username...">
        </div>
        <div class="mt-3">
            <label for="email" class="form-lable">Email</label>
            <input id="email" type="email" name="email" class="form-control" placeholder="Enter your email...">
        </div>
        <div class="mt-4">
            <label for="password" class="form-lable">Password</label>
            <input id="password" type="password" name="pass" class="form-control" placeholder="Enter your password...">
        </div>
        <p class="text-center mt-4">Already have an account? <a href="login.php">Login</a></p>
        <button type="submit" name="register" class=" d-block mx-auto rounded-4 p-3 w-25 btn btn-secondary  text-white">Register</button>
    </form>
</div>
<?php
include '../pages/footer.php'
?>