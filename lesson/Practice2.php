<?php
    $score1 = 20;
    $score2 = 50;
    $score3 = 70;
    $score4 =60;
    $score5 = 140;
    $Grade  ;
    $Total  = $score1 + $score2 + $score3 + $score4 + $score5;
    $avg = $Total / 5;

     if($avg>=90){
            $Grade = "A" ;   
    }else if ($avg >=80){
             $Grade = "B" ;  
        }else if($avg >=70) {
            $Grade = "C" ;  
        }else if($avg>=60){
             $Grade = "D" ; 
        }
        else if($avg>=50){
            $Grade = "E" ;  
        }
        else{
            $Grade = "F" ;  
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
    <div class="container mt-4 p-5 shadow">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Score1</th>
                    <th>Score2</th>
                    <th>Score3</th>
                    <th>Score4</th>
                    <th>Score5</th>
                    <th>Total</th>
                    <th>Average</th>
                    <th>Grade</th>
                   
                    
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $score1?></td>
                    <td><?php echo $score2?></td>
                    <td><?php echo $score3?></td>
                    <td><?php echo $score4?></td>
                    <td><?php echo $score5?></td>
                    <td><?php echo $Total?></td>
                    <td><?php echo $avg?></td>
                    <td><?php echo $Grade?></td>
                    
                </tr>
            </tbody>
           
        </table>

    </div>
</body>
</html>