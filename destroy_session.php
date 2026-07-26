<?php
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to the add student page
header("Location: add_student.php");
exit();
?>