<?php
require_once 'config/database.php';

// ADD STUDENT
if (isset($_POST['add_student'])) {

    $matric = trim($_POST['matric_no']);
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);
    $semester = (int) $_POST['semester'];

    $stmt = $conn->prepare("
        INSERT INTO students (matric_no, name, course, semester)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("sssi", $matric, $name, $course, $semester);

    if ($stmt->execute()) {
        header("Location: students.php?success=added");
        exit;
    } else {
        $error = "Unable to add student. Matric number may already exist.";
    }
}

// DELETE STUDENT
if (isset($_POST['delete_student'])) {

    $id = (int) $_POST['student_id'];

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: students.php?success=deleted");
    exit;
}

// UPDATE STUDENT
if (isset($_POST['update_student'])) {

    $id = (int) $_POST['student_id'];
    $matric = trim($_POST['matric_no']);
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);
    $semester = (int) $_POST['semester'];

    $stmt = $conn->prepare("
        UPDATE students
        SET matric_no = ?, name = ?, course = ?, semester = ?
        WHERE id = ?
    ");

    $stmt->bind_param("sssii", $matric, $name, $course, $semester, $id);

    if ($stmt->execute()) {
        header("Location: students.php?success=updated");
        exit;
    } else {
        $error = "Unable to update student. Check the matric number.";
    }
}

// EDIT STUDENT DATA
$editStudent = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editStudent = $stmt->get_result()->fetch_assoc();
}

// GET ALL STUDENTS
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");

function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2 class="logo">
        Attendify<span>.</span>
    </h2>

    <p class="menu-label">MAIN MENU</p>

    <a href="index.php">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="students.php">
        <i class="fa-solid fa-users"></i>
        <span>Students</span>
    </a>

    <a href="attendance.php">
        <i class="fa-solid fa-calendar-check"></i>
        <span>Attendance</span>
    </a>

    <a href="records.php">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Records</span>
    </a>

    <div class="sidebar-bottom">
        <i class="fa-solid fa-graduation-cap"></i>
        <p>Student Attendance System</p>
    </div>

</div>


<!-- MAIN CONTENT -->
<div class="main-content">

    <header>

        <div>
            <h2>Student Management</h2>
            <p>Manage your student information</p>
        </div>

        <div class="admin-profile">
            <div class="avatar">A</div>

            <div>
                <strong>Administrator</strong>
                <small>Admin Account</small>
            </div>
        </div>

    </header>


    <!-- PAGE TITLE -->
    <section class="welcome">

        <div>
            <h1>Students</h1>
            <p>Manage all registered students here.</p>
        </div>

        <div class="date">
            Total Students: <?= mysqli_num_rows($students); ?>
        </div>

    </section>


    <!-- SUCCESS MESSAGE -->
    <?php if (isset($_GET['success'])): ?>

        <div class="success-message">

            <?php
            if ($_GET['success'] == 'added') {
                echo "Student successfully added!";
            } elseif ($_GET['success'] == 'updated') {
                echo "Student successfully updated!";
            } elseif ($_GET['success'] == 'deleted') {
                echo "Student successfully deleted!";
            }
            ?>

        </div>

    <?php endif; ?>


    <?php if (isset($error)): ?>

        <div class="error-message">
            <?= clean($error); ?>
        </div>

    <?php endif; ?>


    <!-- ADD / EDIT FORM -->
    <section class="records-section">

        <div class="section-header">

            <div>
                <h2>
                    <?= $editStudent ? 'Edit Student' : 'Add New Student'; ?>
                </h2>

                <p>Enter student information below.</p>
            </div>

        </div>


        <form method="POST" class="student-form">

            <?php if ($editStudent): ?>

                <input type="hidden" name="student_id"
                       value="<?= clean($editStudent['id']); ?>">

            <?php endif; ?>


            <div class="form-grid">

                <div class="form-group">

                    <label>Matric Number</label>

                    <input type="text"
                           name="matric_no"
                           placeholder="Example: 25A13G001"
                           value="<?= clean($editStudent['matric_no'] ?? ''); ?>"
                           required>

                </div>


                <div class="form-group">

                    <label>Student Name</label>

                    <input type="text"
                           name="name"
                           placeholder="Enter student name"
                           value="<?= clean($editStudent['name'] ?? ''); ?>"
                           required>

                </div>


                <div class="form-group">

                    <label>Course</label>

                    <input type="text"
                           name="course"
                           placeholder="Example: Diploma in IT"
                           value="<?= clean($editStudent['course'] ?? ''); ?>"
                           required>

                </div>


                <div class="form-group">

                    <label>Semester</label>

                    <select name="semester" required>

                        <option value="">Select Semester</option>

                        <?php for ($i = 1; $i <= 6; $i++): ?>

                            <option value="<?= $i; ?>"
                                <?= isset($editStudent['semester']) &&
                                    $editStudent['semester'] == $i
                                    ? 'selected' : ''; ?>>

                                Semester <?= $i; ?>

                            </option>

                        <?php endfor; ?>

                    </select>

                </div>

            </div>


            <div class="form-actions">

                <?php if ($editStudent): ?>

                    <button type="submit"
                            name="update_student"
                            class="primary-btn">

                        Update Student

                    </button>

                    <a href="students.php" class="active">
    <i class="fa-solid fa-users"></i>
    <span>Students</span>
</a>

                <?php else: ?>

                    <button type="submit"
                            name="add_student"
                            class="primary-btn">

                        + Add Student

                    </button>

                <?php endif; ?>

            </div>

        </form>

    </section>


    <!-- STUDENT TABLE -->
    <section class="records-section">

        <div class="section-header">

            <div>
                <h2>Student List</h2>
                <p>All registered students</p>
            </div>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Matric Number</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    <?php
                    $count = 1;
                    ?>

                    <?php if (mysqli_num_rows($students) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($students)): ?>

                            <tr>

                                <td><?= $count++; ?></td>

                                <td>
                                    <?= clean($row['matric_no']); ?>
                                </td>

                                <td>
                                    <?= clean($row['name']); ?>
                                </td>

                                <td>
                                    <?= clean($row['course']); ?>
                                </td>

                                <td>
                                    Semester <?= clean($row['semester']); ?>
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a href="students.php?edit=<?= $row['id']; ?>"
                                           class="edit-btn">

                                            Edit

                                        </a>


                                        <form method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student?');">

                                            <input type="hidden"
                                                   name="student_id"
                                                   value="<?= $row['id']; ?>">

                                            <button type="submit"
                                                    name="delete_student"
                                                    class="delete-btn">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty">
                                No students found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

</body>
</html>