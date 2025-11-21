<?php 
include 'config.php';

$id = $_GET['id'];
$query = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h2 class="mb-4">✏ Edit Student</h2>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" value="<?php echo $row['course']; ?>" required>
                </div>

                <button type="submit" name="update" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>

            <?php
            if (isset($_POST['update'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $course = $_POST['course'];

                $query = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
                mysqli_query($conn, $query);

                echo "<script>alert('Student Updated Successfully'); window.location='index.php';</script>";
            }
            ?>

        </div>
    </div>

</div>

</body>
</html>
