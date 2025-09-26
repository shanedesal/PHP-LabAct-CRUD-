<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0 text-center">Edit Student</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM students WHERE id=$id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" class="form-control"
                                    value="<?php echo $row['name']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value="<?php echo $row['email']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="course" class="form-label">Course</label>
                                <input type="text" id="course" name="course" class="form-control"
                                    value="<?php echo $row['course']; ?>" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="update" class="btn btn-primary">Update Student</button>
                                <a href="select.php" class="btn btn-outline-secondary">Back to Records</a>
                            </div>
                        </form>

                        <?php
                        if (isset($_POST['update'])) {
                            $name = $_POST['name'];
                            $email = $_POST['email'];
                            $course = $_POST['course'];

                            $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
                            if ($conn->query($sql) === TRUE) {
                                echo "<div class='alert alert-success mt-3'>Record updated successfully!</div>";
                            } else {
                                echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>

</html>