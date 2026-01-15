<?php

    class Animal{
        public function sound(){
            echo "wo eh eh eh hi";
        }
    }
    class Dog extends Animal {

    }
    $dog = new Dog();
    $dog->sound();
?>