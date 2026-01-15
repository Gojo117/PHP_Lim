<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container shadow mt-5 p-4">
        <table class="table table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include "connection.php";
                    $select="SELECT * FROM `tbl_student`";
                    $res= mysqli_query($com,$select);
                    while($row=mysqli_fetch_assoc($res)){
                        echo'

                        <tr>
                            <td>'.$row['id'].'</td>
                            <td>'.$row['username'].'</td>
                            <td>'.$row['gender'].'</td>
                            <td>'.$row['email'].'</td>
                            <td>
                            <div class="d-flex justify-content-center gap-2">

                            <form action="delete.php" method="post">
                            
                            <button  name="btnDelete" class="btn btn-outline-danger" onclick="return confirm(\'Are you sure??\')" value="'.$row['id'].'" >Delete</button>
                            </form>
                             <a href="formedit.php?id='.$row['id'].'">
                             
                             <button class="btn btn-outline-warning">Edit</button>
                             </a>
                            </div>
                            </td>
                        </tr>
                        ';
                    }
                 ?>
            </tbody>
            
        </table>
       
    </div>
    
</body>
</html>
