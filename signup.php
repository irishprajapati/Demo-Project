<?php
/**
 * signup.php - User registration page
 * Fields: name, email, password, role (student/teacher)
 * Validates input, hashes password, checks duplicate email, redirects to login on success
 */

// Start session (needed if we want to show messages after redirect - optional here)
session_start();

// Include database connection
require_once 'db.php';

// Initialize variables for form and errors
$name = $email = $password = $role = '';
$errors = [];

// Process form only when submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Get and trim input (remove extra spaces)
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    // 2. Validate - all fields required
    if (empty($name)) {
        $errors[] = 'Name is required.';
    }
    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if (empty($role) || !in_array($role, ['student', 'teacher'])) {
        $errors[] = 'Please select a role (student or teacher).';
    }

    // 3. If no validation errors, check duplicate email and insert user
    if (empty($errors)) {

        // Check if email already exists (UNIQUE column)
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if ($stmt === false) {
            $errors[] = 'Database error: users table may not exist. Run setup_auth.sql in phpMyAdmin (use database student_db first).';
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $errors[] = 'This email is already registered. Please use another or login.';
            } else {

                // Hash password using PHP's secure password_hash (bcrypt by default)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $stmtInsert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                if ($stmtInsert === false) {
                    $errors[] = 'Database error: users table may not exist. Run setup_auth.sql in phpMyAdmin (use database student_db first).';
                } else {
                    $stmtInsert->bind_param("ssss", $name, $email, $hashed_password, $role);

                    if ($stmtInsert->execute()) {
                        $stmtInsert->close();
                        $stmt->close();
                        // Success: redirect to login page
                        header('Location: login.php?registered=1');
                        exit;
                    } else {
                        $errors[] = 'Registration failed. Please try again.';
                    }
                    $stmtInsert->close();
                }
            }
            $stmt->close();
        }
    }
}

$page_title = 'Sign Up';
require_once 'auth_header.php';
?>

<div class="auth-box">
    <h1>Sign Up</h1>
    <p class="subtitle">Create your account</p>

    <?php
    // Display error messages if any
    if (!empty($errors)) {
        echo '<div class="alert alert-error"><ul>';
        foreach ($errors as $err) {
            echo '<li>' . htmlspecialchars($err) . '</li>';
        }
        echo '</ul></div>';
    }
    ?>

    <form method="POST" action="signup.php" class="auth-form">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required placeholder="Your full name">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required placeholder="your@email.com">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="At least 6 characters" minlength="6">

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="">Select role</option>
            <option value="student" <?php echo $role === 'student' ? 'selected' : ''; ?>>Student</option>
            <option value="teacher" <?php echo $role === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
        </select>

        <button type="submit" class="btn btn-primary">Sign Up</button>
    </form>

    <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
</div>

<?php require_once 'auth_footer.php'; ?>
