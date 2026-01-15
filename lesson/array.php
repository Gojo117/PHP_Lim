<?php

    // $arr = ["Dara",true,"Pich",200,false];

    $array =[
        [
            "name"=> "john",
            "Sex"=>"male",
            "age"=>19
        ],
        [
            "name"=> "luffy",
            "Sex"=>"female",
            "age"=>20
        ],
        [
            "name"=> "xiao",
            "Sex"=>"male",
            "age"=>19
        ]
        ];
    foreach($array as $value ){
        foreach($value as $key => $boy){
            echo $key,':',$boy,"</br>";
        }
    }
    ?>