<?php
    class Student {
        private $name;
        private $phone;
        private $email;
        private $address;
        private $country;
        private $code;
        private $con;

        public function __construct($name,$email,$phone,$address,$country,$code){
            $this->name = $name;
            $this->email= $email;
            $this->phone = $phone;
            $this->address = $address;
            $this->country = $country;
            $this->code = $code;
            try{
                $servername="mysql:host=localhost;dbname=app";
                $username="root";
                $password="";

                $this->con = new PDO($servername,$username,$password);
                $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "success!";
                
            }
            catch(PDOException $e){
                echo "Connection failed: ". $e->getMessage();
            }
            
        }

        public function addStudent(){
            $query = "INSERT INTO STUDENTS(NAME,EMAIL,PHONE,ADDRESS,COUNTRY,CODE)
            VALUES(:NAME,:EMAIL,:PHONE,:ADDRESS,:COUNTRY,:CODE);";
            $stmt = $this->con -> prepare($query);
            $stmt->bindParam(':NAME',$this->name);
            $stmt->bindParam(':EMAIL',$this->email);
            $stmt->bindParam(':PHONE',$this->phone);
            $stmt->bindParam(':ADDRESS',$this->address);
            $stmt->bindParam(':COUNTRY',$this->country);
            $stmt->bindParam(':CODE',$this->code);
            $stmt ->execute();
            
        }
        public function updateStudent(){
            $query = "UPDATE  STUDENTS(NAME,EMAIL,PHONE,ADDRESS,COUNTRY,CODE)
            VALUES(:NAME,:EMAIL,:PHONE,:ADDRESS,:COUNTRY,:CODE);";
            $stmt = $con -> prepare($query);
            $stmt->bindParam(':NAME',$this->name);
            $stmt->bindParam(':EMAIL',$this->email);
            $stmt->bindParam(':PHONE',$this->phone);
            $stmt->bindParam(':ADDRESS',$this->address);
            $stmt->bindParam(':COUNTRY',$this->country);
            $stmt->bindParam(':CODE',$this->code);
            $stmt ->execute();
        }
        public function deleteStudent(){

        }
        public function getAllStudents(){
            $query = "SELECT * FROM STUDENTS;";
            $stmt = $this->con -> prepare($query);
            
            $stmt ->execute();

        }
        public function getStudent(){

        }
        
    }