<?php

session_start();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $number = $_POST["number"];

    $new_student =[
        'name' => $name,
        'email' => $email,
        'number' => $number
    ];

    $students = $_SESSION['students'] ?? [];
    $students[]=$new_student;
    $_SESSION['students']=$students;

    header("Location: view_student.php");
    exit();
}

?>