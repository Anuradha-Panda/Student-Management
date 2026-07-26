<?php
session_start();
include_once 'includes/header.php';
?>

<div class="container mt-5">

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center">
            <h3 class="mb-0">View Student Details</h3>
        </div>

        <div class="card-body">

            <?php
            $students = $_SESSION['students'] ?? [];

            if (!empty($students)) {
            ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Sl No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($students as $i => $s) { ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($s['name']) ?></td>
                                    <td><?= htmlspecialchars($s['email']) ?></td>
                                    <td><?= htmlspecialchars($s['number']) ?></td>

                                    <td>
                                        <a href="edit_student.php?id=<?= $i ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="delete_student.php?id=<?= $i ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            <?php
            } else {
                echo "<div class='alert alert-warning text-center'>
                        <h5>No students found.</h5>
                      </div>";
            }
            ?>

        </div>

        <div class="card-footer text-end">
            <a href="add_student.php" class="btn btn-success">
                + Add New Student
            </a>
            <a href="index.php" class="btn btn-success">
                Home
            </a>
        </div>

    </div>

</div>

<?php
include_once 'includes/footer.php';
?>