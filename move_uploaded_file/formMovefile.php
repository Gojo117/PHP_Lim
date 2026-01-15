<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>

<div class="container w-50 p-3 mt-5 shadow">
    <form action="move_file.php" method="post" enctype="multipart/form-data">

        <input type="file" id="file" name="file" class="form-control mb-2">

        <img id="image"
             src="https://i.pinimg.com/1200x/21/f9/b1/21f9b15d71cf787cf10823cf2c499f53.jpg"
             width="200px"
             height="200px"
             class="rounded-circle"
             alt="">
        <div class="d-flex justify-content-end mt-2">
            <button class="btn btn-success" name="btnSubmit">Submit</button>
        </div>

        <?php
            include '../crud/connection.php';

            $select = "SELECT * FROM tbl_file";
            $res = $com->query($select);

            while($row = mysqli_fetch_assoc($res)){
                echo '<img src="uploads/'.$row['file'].'" alt="">';
            }
        ?>
    </form>
</div>

<script>
$(document).ready(function(){
    $('#file').hide();

    $('#image').click(function(){
        $('#file').click();
    });

    $('#file').change(function(){
        const file = this.files[0];
        if(file){
            const img = URL.createObjectURL(file);
            $('#image').attr('src', img);
        }
    });
});
</script>
</body>
</html>
