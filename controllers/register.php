<?php
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $name= $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $country = $_POST['country'];
        $address = $_POST['address'];
        $code = $_POST['code'];
        
        require_once '../models/Student.php';
        $student = new Student($name,$email,$phone,$address,$country,$code);
        $student->addStudent();

    }
    else{
        header('Location: ../views/register_form.html');
        die();
    }