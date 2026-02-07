<?php
/**
 * add_student.php - Add New Student (teachers only)
 * Displays form to add student, inserts into database on POST
 */

session_start();

// Only teachers can add students
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

$message = '';
$messageType = '';
$name = $email = $course = '';

// Load courses for dropdown
$courses = [];
try {
    $res = $conn->query("SELECT id, name FROM courses ORDER BY name ASC");
    if ($res) {
        $courses = $res->fetch_all(MYSQLI_ASSOC);
        $res->free();
    }
} catch (mysqli_sql_exception $e) {
    // Courses table might not exist yet; continue with empty list
    $courses = [];
    // Attempt to auto-create and seed the courses table
    try {
        $conn->query("CREATE TABLE IF NOT EXISTS courses (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE)");
        $conn->query("INSERT IGNORE INTO courses (name) VALUES ('Computer Science'),('Mathematics I'),('Communication Skills'),('Physics I'),('Introduction to Programming')");
        // Re-query after creating/seeding
        $res2 = $conn->query("SELECT id, name FROM courses ORDER BY name ASC");
        if ($res2) {
            $courses = $res2->fetch_all(MYSQLI_ASSOC);
            $res2->free();
        }
    } catch (mysqli_sql_exception $e2) {
        // If creation also fails, keep courses empty and show fallback UI
        $courses = [];
    }
}

// If table exists but is empty, seed defaults once
if (empty($courses)) {
    try {
        $conn->query("INSERT IGNORE INTO courses (name) VALUES ('Computer Science'),('Mathematics I'),('Communication Skills'),('Physics I'),('Introduction to Programming')");
        $res3 = $conn->query("SELECT id, name FROM courses ORDER BY name ASC");
        if ($res3) {
            $courses = $res3->fetch_all(MYSQLI_ASSOC);
            $res3->free();
        }
    } catch (mysqli_sql_exception $e3) {
        // Ignore; fallback UI will handle typing manually
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $courseId = (int)($_POST['course_id'] ?? 0);
    $courseNameInput = trim($_POST['course_name'] ?? '');

    if (empty($name) || empty($email) || ($courseId <= 0 && empty($courseNameInput))) {
        $message = 'All fields are required (select a course or type one).';
        $messageType = 'error';
    } else {
        // Resolve course name from courses table
        if ($courseId > 0) {
            try {
                $stmtCourse = $conn->prepare("SELECT name FROM courses WHERE id = ?");
            } catch (mysqli_sql_exception $e) {
                $stmtCourse = false;
            }

            if ($stmtCourse) {
                $stmtCourse->bind_param("i", $courseId);
                $stmtCourse->execute();
                $resCourse = $stmtCourse->get_result();
                if ($resCourse && $resCourse->num_rows === 1) {
                    $courseRow = $resCourse->fetch_assoc();
                    $course = $courseRow['name'];
                } else {
                    $message = 'Selected course not found.';
                    $messageType = 'error';
                }
                $stmtCourse->close();
            } else {
                $message = 'Courses table is missing. Please run setup.sql.';
                $messageType = 'error';
            }
        } else {
            // Fallback to user-typed course name
            $course = $courseNameInput;
        }

        if (empty($message)) {
            $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $course);

            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header('Location: teacher_dashboard.php?added=1');
                exit;
            } else {
                $message = 'Error adding student: ' . $conn->error;
                $messageType = 'error';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Management System</title>
    <link rel="stylesheet" href="auth_style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-box add-student-box">
            <h1>Add New Student</h1>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="add_student.php" class="auth-form">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required maxlength="100" placeholder="Student full name">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required maxlength="100" placeholder="student@email.com">

                <label for="course_id">Course</label>
                <select id="course_id" name="course_id">
                    <option value="">Select a course</option>
                    <?php if (empty($courses)): ?>
                        <option value="" disabled>(No courses available; run setup.sql or type below)</option>
                    <?php else: ?>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?php echo (int)$c['id']; ?>" <?php echo ($course === $c['name']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <?php if (empty($courses)): ?>
                    <label for="course_name">Course (type manually)</label>
                    <input type="text" id="course_name" name="course_name" value="<?php echo htmlspecialchars($course); ?>" maxlength="100" placeholder="e.g. Computer Science">
                <?php endif; ?>

                <button type="submit" class="btn btn-primary">Add Student</button>
            </form>

            <p class="auth-link"><a href="teacher_dashboard.php">&larr; Back to Dashboard</a></p>
        </div>
    </div>
</body>
</html>
