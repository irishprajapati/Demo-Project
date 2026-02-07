<?php
/**
 * teacher_dashboard.php - Dashboard for logged-in teachers
 * Shows list of students (name, email, course) and link to add student
 */

session_start();

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

// Fetch all students for teacher to see
$result = $conn->query("SELECT id, name, email, course, created_at FROM students ORDER BY created_at DESC");
$students = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
if ($result) $result->free();
$conn->close();

$name = $_SESSION['name'] ?? 'Teacher';
$page_title = 'Teacher Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Student Management</title>
    <link rel="stylesheet" href="auth_style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="dashboard-box dashboard-teacher">
            <h1>Welcome, <?php echo htmlspecialchars($name); ?></h1>
            <p class="role-badge teacher">You are logged in as <strong>Teacher</strong>.</p>

            <?php if (!empty($_GET['added'])): ?>
                <div class="alert alert-success">Student added successfully.</div>
            <?php endif; ?>

            <p class="dashboard-actions">
                <a href="add_student.php" class="btn btn-primary">+ Add Student</a>
                <a href="courses.php" class="btn btn-secondary">Manage Courses</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </p>

            <h2>Students</h2>
            <?php if (empty($students)): ?>
                <p class="empty-students">No students yet. <a href="add_student.php">Add your first student</a>.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Added</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $idx => $row): ?>
                                <tr>
                                    <td><?php echo (int)($idx + 1); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['course']); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td>
                                        <a href="delete_student.php?id=<?php echo (int)$row['id']; ?>&from=teacher" class="btn-delete" onclick="return confirm('Delete this student?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
