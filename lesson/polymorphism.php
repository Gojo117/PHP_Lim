<?php

    class Person{
        protected $id;
        protected $name;
        public function input($id,$name){
            $this->id=$id;
            $this->name=$name;

        }
        public function output(){
            echo '<h1>'.$this->id.'</h1>';
            echo '<h1>'.$this->name.'</h1>';
        }
    }

    class Teacher  extends Person{
        private $gender;
        public function input($id,$name,$gender=null){
            parent::input($id,$name);
            $this->gender=$gender;
        }
        public function output()
        {
            parent::output();
             echo '<h1>'.$this->gender.'</h1>';
        }
    }
    $teacher= new Teacher();
    $teacher->input(1,"lim","male");
    $teacher->output();
?>