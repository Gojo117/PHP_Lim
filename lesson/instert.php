 <?php
    // $name="";
    // $sex="";
    // $email="";
    // $phone_number="";
    if(isset($_POST['btnSubmit'])){
        $name=$_POST['name'];
        $sex=$_POST['sex'];
        $email=$_POST['email'];
        $phone_number=$_POST['phone_number'];
    }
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
         <table class="table table-hover  text-center mt-5">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Sex</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $name  ?></td>
                    <td><?php echo $sex  ?></td>
                    <td><?php echo $email  ?></td>
                    <td><?php echo $phone_number  ?></td>
                    
                </tr>
            </tbody>
    </table>
    </body>
    </html>