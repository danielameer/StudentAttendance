<?php
require_once 'config/database.php';

// Search and filter
$search = trim($_GET['search'] ?? '');
$date = $_GET['date'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "
    SELECT 
        students.matric_no,
        students.name,
        students.course,
        attendance.attendance_date,
        attendance.status
    FROM attendance
    JOIN students ON attendance.student_id = students.id
    WHERE 1=1
";

$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (students.name LIKE ? OR students.matric_no LIKE ?)";
    $keyword = "%$search%";

    $params[] = $keyword;
    $params[] = $keyword;
    $types .= "ss";
}

if ($date !== '') {
    $sql .= " AND attendance.attendance_date = ?";
    $params[] = $date;
    $types .= "s";
}

if (in_array($status, ['Present', 'Absent'], true)) {
    $sql .= " AND attendance.status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY attendance.attendance_date DESC, students.name ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$records = $stmt->get_result();

$totalRecords = $records->num_rows;

function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance Records</title>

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
            <h2>Attendance Records</h2>
            <p>View and manage attendance history</p>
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

            <h1>Attendance History</h1>

            <p>All recorded student attendance.</p>

        </div>

        <div class="date">
            <?= date('d M Y'); ?>
        </div>

    </section>


    <!-- STATISTICS -->

    <section class="stats">

        <div class="stat-card">

            <div class="stat-icon">📋</div>

            <p>Total Records</p>

            <h2><?= $totalRecords; ?></h2>

            <small>Filtered records</small>

        </div>

    </section>


    <!-- FILTER SECTION -->

    <section class="records-section">

        <div class="section-header">

            <div>

                <h2>Search & Filter</h2>

                <p>Find attendance records easily.</p>

            </div>

        </div>


        <form method="GET" class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Search student..."
                value="<?= clean($search); ?>"
            >

            <input
                type="date"
                name="date"
                value="<?= clean($date); ?>"
            >

            <select name="status">

                <option value="">All Status</option>

                <option value="Present"
                    <?= $status === 'Present' ? 'selected' : ''; ?>>

                    Present

                </option>

                <option value="Absent"
                    <?= $status === 'Absent' ? 'selected' : ''; ?>>

                    Absent

                </option>

            </select>

            <button type="submit" class="primary-btn">
                Search
            </button>

            <a href="records.php" class="cancel-btn">
                Reset
            </a>

        </form>

    </section>


    <!-- RECORDS TABLE -->

    <section class="records-section">

        <div class="section-header">

            <div>

                <h2>Attendance List</h2>

                <p>
                    Showing <?= $totalRecords; ?> records.
                </p>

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

                        <th>Date</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    <?php $count = 1; ?>

                    <?php if ($totalRecords > 0): ?>

                        <?php while ($row = $records->fetch_assoc()): ?>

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
                                    <?= date('d M Y', strtotime($row['attendance_date'])); ?>
                                </td>

                                <td>

                                    <span class="badge <?= strtolower($row['status']); ?>">

                                        <?= clean($row['status']); ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="empty">

                                No attendance records found.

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