<?php
require_once 'config/database.php';

$message = "";

// Get selected date
$selectedDate = $_GET['date'] ?? date('Y-m-d');

// Validate date
$dateObject = DateTime::createFromFormat('!Y-m-d', $selectedDate);

if (!$dateObject || $dateObject->format('Y-m-d') !== $selectedDate) {
    $selectedDate = date('Y-m-d');
}

// Save attendance
if (isset($_POST['save_attendance'])) {

    $attendanceDate = $_POST['attendance_date'];

    $dateObject = DateTime::createFromFormat('!Y-m-d', $attendanceDate);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $attendanceDate) {
        die("Invalid attendance date.");
    }

    $conn->begin_transaction();

    try {

        $stmt = $conn->prepare("
            INSERT INTO attendance
            (student_id, attendance_date, status)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)
        ");

        foreach ($_POST['status'] as $studentId => $status) {

            $studentId = (int) $studentId;

            if (!in_array($status, ['Present', 'Absent'], true)) {
                continue;
            }

            $stmt->bind_param(
                "iss",
                $studentId,
                $attendanceDate,
                $status
            );

            $stmt->execute();
        }

        $stmt->close();

        $conn->commit();

        header("Location: attendance.php?date=" . urlencode($attendanceDate) . "&success=1");
        exit;

    } catch (Throwable $e) {

        $conn->rollback();
        $message = "Unable to save attendance.";
    }
}

// Get students and attendance status
$stmt = $conn->prepare("
    SELECT 
        students.id,
        students.matric_no,
        students.name,
        students.course,
        attendance.status

    FROM students

    LEFT JOIN attendance
    ON students.id = attendance.student_id
    AND attendance.attendance_date = ?

    ORDER BY students.name ASC
");

$stmt->bind_param("s", $selectedDate);
$stmt->execute();

$students = $stmt->get_result();

function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance Management</title>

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
            <h2>Attendance Management</h2>
            <p>Manage daily student attendance</p>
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

            <h1>Attendance</h1>

            <p>Record student attendance for today.</p>

        </div>

        <div class="date">
            <?= date('d M Y'); ?>
        </div>

    </section>


    <!-- SUCCESS MESSAGE -->

    <?php if (isset($_GET['success'])): ?>

        <div class="success-message">
            Attendance successfully saved!
        </div>

    <?php endif; ?>


    <?php if ($message): ?>

        <div class="error-message">
            <?= clean($message); ?>
        </div>

    <?php endif; ?>


    <!-- DATE SELECTION -->

    <section class="records-section">

        <div class="section-header">

            <div>

                <h2>Select Attendance Date</h2>

                <p>Choose a date to manage attendance.</p>

            </div>

        </div>

        <form method="GET" class="date-form">

            <input
                type="date"
                name="date"
                value="<?= clean($selectedDate); ?>"
                required
            >

            <button type="submit" class="primary-btn">
                View Attendance
            </button>

        </form>

    </section>


    <!-- ATTENDANCE TABLE -->

    <section class="records-section">

        <div class="section-header">

            <div>

                <h2>Student Attendance List</h2>

                <p>
                    Attendance Date:
                    <?= date('d M Y', strtotime($selectedDate)); ?>
                </p>

            </div>

        </div>


        <form method="POST">

            <input
                type="hidden"
                name="attendance_date"
                value="<?= clean($selectedDate); ?>"
            >


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>No.</th>

                            <th>Matric Number</th>

                            <th>Student Name</th>

                            <th>Course</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php $count = 1; ?>

                        <?php if ($students->num_rows > 0): ?>

                            <?php while ($row = $students->fetch_assoc()): ?>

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

                                        <select
                                            name="status[<?= $row['id']; ?>]"
                                            class="attendance-select"
                                            required
                                        >

                                            <option value="Present"
                                                <?= $row['status'] === 'Present' ? 'selected' : ''; ?>>

                                                Present

                                            </option>

                                            <option value="Absent"
                                                <?= $row['status'] === 'Absent' ? 'selected' : ''; ?>>

                                                Absent

                                            </option>

                                        </select>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="5" class="empty">

                                    No students registered yet.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <?php if ($count > 1): ?>

                <div class="attendance-actions">

                    <button
                        type="submit"
                        name="save_attendance"
                        class="primary-btn"
                        onclick="return confirm('Save attendance records?')"
                    >

                        Save Attendance

                    </button>

                </div>

            <?php endif; ?>

        </form>

    </section>

</div>

</body>

</html>