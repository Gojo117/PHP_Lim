<?php
include '../pages/header.php'
?>
<a href="../User/user.php">

    <i class="fa-solid fa-arrow-left p-3 "></i>
</a>
<div class="container w-50 shadow p-5 rounded-2 ">
    <h1>Form Login</h1>
    <form action="checkLogin.php" method="post" class="">
        <div class="mt-3">
            <label for="email" class="form-lable">Email</label>
            <input id="email" type="email" name="email" class="form-control" placeholder="Enter your email...">
        </div>
        <div class="mt-4">
            <label for="password" class="form-lable">Password</label>
            <input id="password" type="password" name="pass" class="form-control" placeholder="Enter your password...">
        </div>
        <p class="text-center mt-4">Don't have an account? <a href="register.php">register</a></p>
        <button type="submit" name="login" class=" d-block mx-auto rounded-4 p-3 w-25 btn btn-secondary  text-white">Login</button>
    </form>
</div>

<?php
include '../pages/footer.php'
?>