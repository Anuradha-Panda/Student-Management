<?php
include_once 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-0">Add Student Details</h3>
                </div>

                <div class="card-body p-4">

                    <form action="action_student.php" method="post">

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">
                                Full Name
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                placeholder="Enter student's full name"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                Email Address
                            </label>
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="Enter email address"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="number" class="form-label fw-bold">
                                Phone Number
                            </label>
                            <input
                                type="tel"
                                class="form-control"
                                id="number"
                                name="number"
                                placeholder="Enter phone number"
                                required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Save Student
                            </button>
                        </div>

                    </form>

                </div>

                <div class="card-footer text-center bg-light">
                    <a href="view_student.php" class="btn btn-outline-success">
                         View Students
                    </a>
                    <a href="index.php" class="btn btn-outline-success">
                        View Home
                    </a>
                </div>

            </div>

        </div>

    </div>
</div>

<?php
include_once 'includes/footer.php';
?>