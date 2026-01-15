<?php
 $id = "007";
 $name = "Jonh";
 $gender = "Male";
 $address = "PP";
 $email = "Seaklim@gmail.com";
 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
 </head>
 <body>
    <div class="container mt-4 p-5 shadow">
        <table class="table table-hover">
            <thead >
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Address</th>
                    <th>email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $id?></td>
                    <td><?php echo $name ?></td>
                    <td><?php echo $gender ?></td>
                    <td><?php echo $address ?></td>
                    <td><?php echo $email ?></td>
                    <td>
                        <button class="btn btn-outline-danger">Delete</button>
                        <button class="btn btn-outline-warning">Edit</button>
                    </td>
                </tr>
            </tbody>
            <tbody>
                <tr>
                    <td><?php echo $id?></td>
                    <td><?php
                    echo $name
                     ?></td>
                    <td><?php echo
                    $gender
                     ?></td>
                    <td><?php
                    echo $address
                     ?></td>
                    <td><?php
                     echo $email ?></td>
                    <td>
                        <button class="btn btn-outline-danger">delete</button>
                        <button class="btn btn-outline-warning">edit</button>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
 </body>
 </html>