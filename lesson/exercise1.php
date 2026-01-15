<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-4 p-5 shadow w-50">
        <form action="" method="post">
            <h1>Form</h1>
            <div class="mb-2">
                <label for="" class="form-lable">Name</label>
                <input type="text"  name="name" class="form-control" >
            </div>
            <div class="mb-2">
                <label for="" class="form-lable">Sex</label>
                <select name="sex" id="" class="form-control">
                    <option value="female" disabled selected>-----other-----</option> 
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="" class="form-lable">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email...">
            </div>
            <div class="mb-2">
                <label for="" class="form-lable">Phone Number</label>
                <input type="text" name="phone_number" class="form-control" placeholder="Enter your phone number...">
            </div>
            <div class="d-flex justify-content-end">
                <button name="btnSubmit" class="btn btn-success" >
                    Submit
                </button>
            </div>
        </form>
    </div>
    <?php
        class form {
            private $name;
            private $sex;
            private $email;
            private $phone_number;

            public function setdata($name,$sex,$email,$phone_number){
                $this->name=$name;
                $this->sex=$sex;
                $this->email=$email;
                $this->phone_number=$phone_number;
            }
            
         public function getName() {
            return $this->name;
             }
         public function getSex() {
            return $this->sex;
        }
        public function getEmail() {
            return $this->email;
        }
         public function getPhoneNumber() {
            return $this->phone_number;
         }
}

    $form = new form();

 if(isset($_POST['btnSubmit'])){
    $form->setdata(

        $name=$_POST['name'],
        $sex=$_POST['sex'],
        $email=$_POST['email'],
        $phone_number=$_POST['phone_number']
    );
}


        

       
    ?>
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
                    <td><?php  echo $form->getName();   ?></td>
                    <td><?php echo $form->getSex() ;  ?></td>
                    <td><?php echo $form->getEmail() ;  ?></td>
                    <td><?php echo $form->getPhoneNumber();  ?></td>
                    
                </tr>
            </tbody>
    </table>
</body>
</html>