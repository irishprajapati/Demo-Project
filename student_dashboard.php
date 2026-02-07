<?php
/**
 * student_dashboard.php - Dashboard for logged-in students
 * Protected: only accessible when session role is 'student'
 */

// Start session and check if user is logged in
session_start();

// Protect dashboard: allow only students
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

$name = $_SESSION['name'] ?? 'Student';
$page_title = 'Student Dashboard';

// Pull email and registration date from users table (or session if available)
$userId = (int)($_SESSION['user_id'] ?? 0);
$email = $_SESSION['email'] ?? '';
$registrationDate = '';

if ($userId > 0) {
    $stmtUser = $conn->prepare("SELECT email, created_at FROM users WHERE id = ?");
    if ($stmtUser) {
        $stmtUser->bind_param("i", $userId);
        $stmtUser->execute();
        $resUser = $stmtUser->get_result();
        if ($resUser && $resUser->num_rows === 1) {
            $userRow = $resUser->fetch_assoc();
            $email = $email ?: ($userRow['email'] ?? '');
            $registrationDate = $userRow['created_at'] ?? '';
        }
        $stmtUser->close();
    }
}

// Find assigned course by matching email in students table
$course = '';
if (!empty($email)) {
    $stmtCourse = $conn->prepare("SELECT course FROM students WHERE email = ? LIMIT 1");
    if ($stmtCourse) {
        $stmtCourse->bind_param("s", $email);
        $stmtCourse->execute();
        $resCourse = $stmtCourse->get_result();
        if ($resCourse && $resCourse->num_rows === 1) {
            $courseRow = $resCourse->fetch_assoc();
            $course = $courseRow['course'] ?? '';
        }
        $stmtCourse->close();
    }
}

// Stats
$totalCourses = !empty($course) ? 1 : 0; // simple system: one course per student record
$lastLogin = $_SESSION['last_login'] ?? '';

// Close connection if open
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Student Management</title>
    <link rel="stylesheet" href="auth_style.css">
    <style>
        /* Minimal styles for student dashboard menu and cards */
        .nav-menu { margin: 0 0 16px 0; font-size: 0.95rem; }
        .nav-menu a { color: #0f3460; text-decoration: none; font-weight: 600; margin: 0 8px; }
        .nav-menu a:hover { text-decoration: underline; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 16px 0; }
        .card { background: #f7f9fc; border: 1px solid #e3e6eb; border-radius: 12px; padding: 16px; text-align: center; }
        .card .number { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 12px; }
        .info-item { background: #fff; border-radius: 10px; padding: 12px; border: 1px solid #eee; }
        .section-title { margin: 24px 0 8px 0; font-size: 1.2rem; color: #1a1a2e; }
        .actions .btn { margin-right: 8px; }
    </style>
    </head>
<body>
    <div class="auth-wrapper">
        <div class="dashboard-box dashboard-teacher">
            <h1>Welcome, <?php echo htmlspecialchars($name); ?></h1>
            <p class="role-badge student">You are logged in as <strong>Student</strong>.</p>

            <!-- Navigation menu -->
            <div class="nav-menu">
                <a href="student_dashboard.php">Home</a> |
                <a href="#" onclick="alert('Profile page coming soon'); return false;">Profile</a> |
                <a href="#" onclick="alert('Courses page coming soon'); return false;">Courses</a> |
                <a href="logout.php">Logout</a>
            </div>

            <!-- Personal info -->
            <div class="info-grid">
                <div class="info-item"><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></div>
                <div class="info-item"><strong>Email:</strong> <?php echo htmlspecialchars($email ?: 'Not available'); ?></div>
                <div class="info-item"><strong>Course:</strong> <?php echo htmlspecialchars($course ?: 'Not assigned'); ?></div>
                <div class="info-item"><strong>Registered:</strong> <?php echo htmlspecialchars($registrationDate ?: 'N/A'); ?></div>
            </div>

            <!-- Stats cards -->
            <div class="stats">
                <div class="card">
                    <div class="number"><?php echo (int)$totalCourses; ?></div>
                    <div>Courses Enrolled</div>
                </div>
                <div class="card">
                    <div class="number"><?php echo htmlspecialchars($lastLogin ?: 'N/A'); ?></div>
                    <div>Last Login</div>
                </div>
                <div class="card">
                    <div class="number">No new messages</div>
                    <div>Notifications</div>
                </div>
            </div>

            <!-- Quick actions -->
            <div class="actions">
                <a href="#" class="btn btn-primary" onclick="alert('Edit profile coming soon'); return false;">Edit Profile</a>
                <a href="#" class="btn btn-secondary" onclick="alert('Change password coming soon'); return false;">Change Password</a>
                <a href="#" class="btn btn-secondary" onclick="alert('Assignments page coming soon'); return false;">View Assignments</a>
            </div>

            <!-- Sample assignments table -->
            <h2 class="section-title">Assignments</h2>
            <div class="table-wrap">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Course Name</th>
                            <th>Teacher</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo htmlspecialchars($course ?: 'Intro to CS'); ?></td>
                            <td>Dr. Smith</td>
                            <td>Assigned</td>
                        </tr>
                        <tr>
                            <td>Mathematics I</td>
                            <td>Prof. Lee</td>
                            <td>Submitted</td>
                        </tr>
                        <tr>
                            <td>Communication Skills</td>
                            <td>Ms. Patel</td>
                            <td>Pending</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>
