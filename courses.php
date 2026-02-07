<?php
/**
 * courses.php - Manage Courses (teachers only)
 * Allows teacher to add new courses and view the list
 */

session_start();

// Only teachers can manage courses
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

$page_title = 'Manage Courses';
$message = '';
$messageType = '';
$courseName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');

    if (empty($courseName)) {
        $message = 'Course name is required.';
        $messageType = 'error';
    } elseif (strlen($courseName) > 100) {
        $message = 'Course name must be 100 characters or fewer.';
        $messageType = 'error';
    } else {
        // Check duplicate
        $stmtCheck = $conn->prepare('SELECT id FROM courses WHERE name = ?');
        if ($stmtCheck) {
            $stmtCheck->bind_param('s', $courseName);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();
            if ($resCheck && $resCheck->num_rows > 0) {
                $message = 'This course already exists.';
                $messageType = 'error';
            } else {
                $stmtInsert = $conn->prepare('INSERT INTO courses (name) VALUES (?)');
                if ($stmtInsert) {
                    $stmtInsert->bind_param('s', $courseName);
                    if ($stmtInsert->execute()) {
                        $message = 'Course added successfully.';
                        $messageType = 'success';
                        $courseName = '';
                    } else {
                        $message = 'Failed to add course. Please try again.';
                        $messageType = 'error';
                    }
                    $stmtInsert->close();
                } else {
                    $message = 'Database error while preparing insert.';
                    $messageType = 'error';
                }
            }
            $stmtCheck->close();
        } else {
            $message = 'Database error while checking duplicates.';
            $messageType = 'error';
        }
    }
}

// Load courses list
$courses = [];
try {
    $res = $conn->query('SELECT id, name FROM courses ORDER BY name ASC');
    if ($res) {
        $courses = $res->fetch_all(MYSQLI_ASSOC);
        $res->free();
    }
} catch (mysqli_sql_exception $e) {
    $courses = [];
}

// Close connection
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
        .courses-box { max-width: 700px; text-align: left; }
        .courses-box h1 { margin-bottom: 10px; }
        .courses-actions { margin: 12px 0 20px 0; }
        .courses-actions .btn { margin-right: 10px; }
        .courses-form { margin-top: 10px; }
        .courses-form .btn { width: auto; margin-top: 12px; }
        .courses-table th:first-child, .courses-table td:first-child { width: 80px; }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="dashboard-box courses-box">
            <h1>Manage Courses</h1>
            <p class="role-badge teacher">You are logged in as <strong>Teacher</strong>.</p>

            <div class="courses-actions">
                <a href="teacher_dashboard.php" class="btn btn-secondary">&larr; Back to Dashboard</a>
                <a href="add_student.php" class="btn btn-primary">+ Add Student</a>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <h2>Add New Course</h2>
            <form method="POST" action="courses.php" class="auth-form courses-form">
                <label for="course_name">Course Name</label>
                <input type="text" id="course_name" name="course_name" value="<?php echo htmlspecialchars($courseName); ?>" required maxlength="100" placeholder="e.g. Computer Science">
                <button type="submit" class="btn btn-primary">Add Course</button>
            </form>

            <h2 style="margin-top:24px;">Existing Courses</h2>
            <div class="table-wrap">
                <table class="students-table courses-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Course Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($courses)): ?>
                            <tr><td colspan="2">No courses added yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($courses as $i => $c): ?>
                                <tr>
                                    <td><?php echo (int)($i + 1); ?></td>
                                    <td><?php echo htmlspecialchars($c['name']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>