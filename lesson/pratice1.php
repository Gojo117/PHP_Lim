<?php

    $code = 1;
    $name = "sting";
    $qty = 50;
    $price = 2;
    $dis=0;
    $total = $qty * $price;

        if($total<=10){
            $dis=10;
        }else if ($total <=20){
            $dis=20;
        }else if($total <=30) {
            $dis=30;
        }else if($total<=40){
            $dis=40;
        }
        else if($total<=50){
            $dis=50;
        }
        else if($total<=60){
            $dis=60;
        }else{
            $dis=70;
        }

        $payment = $total -($total*$dis/100);
            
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
            <thead class="table-dark">
                <tr>
                    <th>code</th>
                    <th>Name</th>
                    <th>qty</th>
                    <th>price</th>
                    <th>Total</th>
                    <th>discount</th>
                    <th>payment</th>
                    
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $code?></td>
                    <td><?php echo $name ?></td>
                    <td><?php echo $qty ?></td>
                    <td><?php echo  '$',$price ?></td>
                    <td><?php echo '$', $total ?></td>
                    <td><?php echo $dis ,'%' ?></td>
                    <td><?php echo '$', $payment ?></td>
                </tr>
            </tbody>
           
        </table>

    </div>
</body>
</html>