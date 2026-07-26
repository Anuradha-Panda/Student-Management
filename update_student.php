<?php
session_start();

$id = $_POST['id'];
// echo($id);

$_SESSION['students'][$id] = [

    'name'   => $_POST['name'],
    'email'  => $_POST['email'],
    'number' => $_POST['number']

];

header("Location: view_student.php");
exit();
