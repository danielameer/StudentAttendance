<?php
require_once 'config/database.php';

// Total Students
$totalStudents = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")
)['total'];

// Present Today
$today = date('Y-m-d');

$present = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM attendance 
    WHERE attendance_date = '$today' AND status = 'Present'")
)['total'];

// Absent Today
$absent = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM attendance 
    WHERE attendance_date = '$today' AND status = 'Absent'")
)['total'];

// Attendance Rate
$rate = $totalStudents > 0
    ? round(($present / $totalStudents) * 100)
    : 0;

// Recent Attendance
$recentQuery = mysqli_query($conn, "
    SELECT students.name, students.matric_no,
           attendance.status, attendance.attendance_date
    FROM attendance
    JOIN students ON attendance.student_id = students.id
    ORDER BY attendance.id DESC
    LIMIT 5
");
// Attendance Analytics - Last 7 Days

$chartQuery = mysqli_query($conn, "
    SELECT 
        attendance_date,
        COUNT(*) AS total_present
    FROM attendance
    WHERE status = 'Present'
    AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    AND attendance_date <= CURDATE()
    GROUP BY attendance_date
    ORDER BY attendance_date ASC
");

$attendanceData = [];

while ($row = mysqli_fetch_assoc($chartQuery)) {
    $attendanceData[$row['attendance_date']] = $row['total_present'];
}

$chartLabels = [];
$chartValues = [];

for ($i = 6; $i >= 0; $i--) {

    $date = date('Y-m-d', strtotime("-$i days"));

    $chartLabels[] = date('D', strtotime($date));

    $chartValues[] = $attendanceData[$date] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Attendance Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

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

<div class="main-content">

    <header>
        <div>
            <h2>Dashboard</h2>
            <p>Welcome to Student Attendance Management System</p>
        </div>

        <div class="admin-profile">
            <div class="avatar">A</div>
            <div>
                <strong>Administrator</strong>
                <small>Admin Account</small>
            </div>
        </div>
    </header>

    <section class="welcome">
        <div>
            <h1>Good Day! 👋</h1>
            <p>Here's what's happening with your students today.</p>
        </div>

        <div class="date">
            <?php echo date('d M Y'); ?>
        </div>
    </section>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">👨‍🎓</div>
            <p>Total Students</p>
            <h2><?php echo $totalStudents; ?></h2>
            <small>Registered students</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <p>Present Today</p>
            <h2><?php echo $present; ?></h2>
            <small>Students present</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✕</div>
            <p>Absent Today</p>
            <h2><?php echo $absent; ?></h2>
            <small>Students absent</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">%</div>
            <p>Attendance Rate</p>
            <h2><?php echo $rate; ?>%</h2>
            <small>Today's attendance</small>
        </div>

    </section>
<!-- ATTENDANCE ANALYTICS -->

<section class="records-section">

    <div class="section-header">

        <div>
            <h2>Attendance Analytics</h2>
            <p>Student attendance overview for the last 7 days</p>
        </div>

    </div>

    <div class="chart-container">

        <canvas id="attendanceChart"></canvas>

    </div>

</section>
    <section class="records-section">

        <div class="section-header">
            <div>
                <h2>Recent Attendance</h2>
                <p>Latest student attendance records</p>
            </div>

            <a href="records.php" class="view-btn">View All</a>
        </div>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Matric Number</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($recentQuery) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($recentQuery)): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>

                        <td><?php echo htmlspecialchars($row['matric_no']); ?></td>

                        <td>
                            <?php echo date('d M Y', strtotime($row['attendance_date'])); ?>
                        </td>

                        <td>
                            <span class="badge <?php echo strtolower($row['status']); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty">
                            No attendance records available yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

</div>
<script>

const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: <?= json_encode($chartLabels); ?>,

        datasets: [{

            label: 'Students Present',

            data: <?= json_encode($chartValues); ?>,

            backgroundColor: '#EE777B',

            borderRadius: 8,

            barThickness: 35

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            }

        },

        scales: {

            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            },

            x: {
                grid: {
                    display: false
                }
            }

        }

    }

});

</script>
</body>
</html>