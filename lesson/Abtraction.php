<?php

    abstract  class Animal{
        abstract function sound();
    }
    class cat extends Animal{
        public function  sound()
        {
            echo" Nice to meet you  ";
        }
    }
    $cat= new cat();
    $cat->sound();

?>