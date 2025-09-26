<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>View</title>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        Confirm Delete
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="text-danger" style="font-size: 3rem;">⚠️</div>
                    </div>
                    <p class="text-center mb-3">Are you sure you want to delete this student record?</p>
                    <div class="card border-danger">
                        <div class="card-body">
                            <h6 class="card-title text-danger mb-2">Student Information:</h6>
                            <p class="mb-1"><strong>Name:</strong> <span id="studentName"></span></p>
                            <p class="mb-0"><strong>Email:</strong> <span id="studentEmail"></span></p>
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 mb-0" role="alert">
                        <small>⚠️ This action cannot be undone.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        🗑️ Delete Student
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script>
        let deleteStudentId = null;

        function confirmDelete(id, name, email) {
            deleteStudentId = id;
            document.getElementById('studentName').textContent = name;
            document.getElementById('studentEmail').textContent = email;

            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (deleteStudentId) {
                window.location.href = 'delete.php?id=' + deleteStudentId;
            }
        });
    </script>
    </body>

</html>s</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0 text-center">Student Records</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        // Handle delete feedback messages
                        if (isset($_GET['deleted'])) {
                            if ($_GET['deleted'] == 'success') {
                                echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>";
                                echo "Student record deleted successfully!";
                                echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
                                echo "</div>";
                            } elseif ($_GET['deleted'] == 'error') {
                                echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
                                echo "Error deleting record: " . htmlspecialchars($_GET['message'] ?? 'Unknown error');
                                echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
                                echo "</div>";
                            }
                        }
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="insert.php" class="btn btn-primary">
                                Add New Student
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>ID</th>
                                        <th><a href="?sort=name" class="text-decoration-none text-dark">Name</a></th>
                                        <th><a href="?sort=email" class="text-decoration-none text-dark">Email</a></th>
                                        <th>Course</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $orderBy = "id";
                                    if (isset($_GET['sort'])) {
                                        if ($_GET['sort'] == "name")
                                            $orderBy = "name";
                                        if ($_GET['sort'] == "email")
                                            $orderBy = "email";
                                    }
                                    $sql = "SELECT * FROM students ORDER BY $orderBy ASC";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>
      <td>{$row['id']}</td>
      <td>{$row['name']}</td>
      <td>{$row['email']}</td>
      <td>{$row['course']}</td>
      <td class='text-center'>
        <a href='udpate.php?id={$row['id']}' class='btn btn-outline-primary btn-sm me-1'>Edit</a>
        <button class='btn btn-outline-danger btn-sm' onclick='confirmDelete({$row['id']}, \"{$row['name']}\", \"{$row['email']}\")'>Delete</button>
      </td>
    </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>