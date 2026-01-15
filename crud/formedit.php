<?php
    include 'connection.php';
    $id = $_GET['id'];
    $select = "SELECT * FROM tbl_student WHERE id='$id'";
    $res = mysqli_query($com, $select);
    $row = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container w-50 shadow mt-4 p-5">
        <h1>Form</h1>
        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <div class="mb-2">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username"
                    value="<?= $row['username'] ?>" class="form-control">
            </div>

            <div class="mb-2">
                <label for="gender" class="form-label">Gender</label>
                <select name="gender" id="gender" class="form-select">
                    <option value="male" <?= $row['gender']=='male' ? 'selected':'' ?>>Male</option>
                    <option value="Female" <?= $row['gender']=='Female' ? 'selected':'' ?>>Female</option>
                </select>
            </div>

            <div class="mb-2">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email"
                    value="<?= $row['email'] ?>" class="form-control">
            </div>

            <button name="btnSubmit" class="btn btn-success float-end">Submit</button>
        </form>
    </div>
</body>
</html>
