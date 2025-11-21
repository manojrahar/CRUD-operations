<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h2 class="mb-4">➕ Add New Student</h2>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" required>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Save</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $course = $_POST['course'];

                $query = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
                mysqli_query($conn, $query);

                echo "<script>alert('Student Added Successfully'); window.location='index.php';</script>";
            }
            ?>

        </div>
    </div>

</div>

</body>
</html>
