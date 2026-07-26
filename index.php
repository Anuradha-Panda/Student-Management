<?php
include_once 'includes/header.php';
?>
<div class="container m-3">
    <h4 class="m-4 text-center text-info">Welcome To Student Management</h4>
    <hr />
    <div class="row">
        <div class="col-12  text-center">
            <a href="index.php" class="btn btn-info">HOME</a>
            <button class="btn btn-primary" onclick="window.location.href='add_student.php'">Add Student</button>
            <button class="btn btn-success" onclick="window.location.href='view_student.php'">View Student</button>
            <a href="destroy_session.php" class="btn btn-danger">
                Clear All Students
            </a>
        </div>
    </div>

</div>
<div class="container">
    <img src="assests/1.jpg" class="img-fluid mt-4" alt="">
</div>
<?php
include_once 'includes/footer.php';
?>