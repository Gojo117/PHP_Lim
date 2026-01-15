<?php
    $user = [
        [
            "name" => "Sok Dara",
            "gender" => "male",
            "age" => 18,
            "salary" => 1000
        ],
        [
            "name" => "Chanthy Mey",
            "gender" => "female",
            "age" => 20,
            "salary" => 1200
        ],
        [
            "name" => "Rith Sopheak",
            "gender" => "male",
            "age" => 22,
            "salary" => 1500
        ],
        [
            "name" => "Kanha Rina",
            "gender" => "female",
            "age" => 19,
            "salary" => 1100
        ],
        [
            "name" => "Piseth Dara",
            "gender" => "male",
            "age" => 25,
            "salary" => 2000
        ]
    ];
   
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
        <table class="table table-hover text-center">
            <thead class="table-dark">
                <th>Name</th>
                <th>Gender</th>
                <th>age</th>
                <th>Salary</th>
                <th>Action</th>
    
            </thead>
            <tbody>
                <tr>
                <?php 
                foreach ($user as $buser) {
                    
                    echo'
                        <tr>
                            <td>'.$buser["name"].'</td>
                            <td>'.$buser["gender"].'</td>
                            <td>'.$buser["age"].'</td>
                            <td>'.$buser["salary"].'</td>
                            <td>
                                <button class="btn btn-outline-danger">Delete</button>
                                <button class="btn btn-outline-success">Update</button>

                            </td>
                         </tr>
                    ';

               }?> 
                </tr>
            </tbody>
           
        </table>

    </div>
</body>
</html>