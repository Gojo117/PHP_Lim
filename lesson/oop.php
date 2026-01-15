<?php

    class person{
        private $id;
        private $name;
        private $gender;

        public function getdata($id,$name,$gender){
            $this->id=$id;
            $this->name=$name;
            $this->gender=$gender;
        }
        public function showData(){
            echo '<h1>'.$this->id.'</h1>';
            echo '<h1>'.$this->name.'</h1>';
            echo '<h1>'.$this->gender.'</h1>';
        }
    }

    $person = new Person();
    $person->getdata(1,"sok pisey","female");
    $person->showData();
?>