<?php
//   class animal{
//     private $id;
//     private $name;
//     private $sex;
//     public function __construct()
//     {
//        $this->id=0;
//        $this->name="dog";
//        $this->sex="Female";

//     }
//     public function output(){
//         echo "<h1>".$this->id."</h1>";
//         echo "<h1>".$this->name."</h1>";
//         echo "<h1>".$this->sex."</h1>";
        
//     }
//   }

//   $animal = new animal();
//   $animal->output();
  class animal{
    private $id;
    private $name;
    private $sex;
    public function __construct($id,$name,$sex)
    {
       $this->id=$id;
       $this->name=$name;
       $this->sex=$sex;

    }
    public function output(){
       echo "<h1>".$this->id."</h1>";
        echo "<h1>".$this->name."</h1>";
        echo "<h1>".$this->sex."</h1>";
    }
  }

  $animal = new animal(1,"puppy","male");
  $animal->output();

?>