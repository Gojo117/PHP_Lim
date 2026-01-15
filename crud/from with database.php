<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
      <div class="container w-50 shadow mt-4 p-5">
        <h1>Form</h1>
        <form action="insert.php"  method="post">
            <div class="mb-2">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter ur username..." >
            </div>
            <div class="mb-2">
                <label for="gender" class="form-label">gender</label>
                <select name="gender" id="gender" class="form-select">
                    <option value="" disabled selected>----other---</option>
                    <option value="male" >Male</option>
                    <option value="Female" >Female</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="email" class="form-label">email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter ur email..." >
            </div>
            <button name="btnSubmit" class="btn btn-success float-end">Submit</button>
        </form>
      </div>
</body>
</html>