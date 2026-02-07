<?php
/**
 * login.php - User login page
 * Fields: email, password
 * Validates input, authenticates with password_verify(), role-based redirect to dashboard
 */

session_start();

// If user is already logged in, redirect to their dashboard
if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
    if ($_SESSION['role'] === 'student') {
        header('Location: student_dashboard.php');
    } else {
        header('Location: teacher_dashboard.php');
    }
    exit;
}

require_once 'db.php';

$email = '';
$errors = [];

// Process form when submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate - both fields required
    if (empty($email)) {
        $errors[] = 'Email is required.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {

        // Find user by email
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password using password_verify (secure comparison with stored hash)
            if (password_verify($password, $user['password'])) {

                // Store user info in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['last_login'] = date('Y-m-d H:i:s');

                // Role-based redirect
                if ($user['role'] === 'student') {
                    header('Location: student_dashboard.php');
                } else {
                    header('Location: teacher_dashboard.php');
                }
                exit;
            }
        }

        // If we reach here: wrong email or wrong password (don't reveal which)
        $errors[] = 'Invalid email or password.';
        $stmt->close();
    }
}

$page_title = 'Login';
require_once 'auth_header.php';
?>

<div class="auth-box">
    <h1>Login</h1>
    <p class="subtitle">Sign in to your account</p>

    <?php
    // Show success message after signup redirect
    if (!empty($_GET['registered'])) {
        echo '<div class="alert alert-success">Account created. Please login.</div>';
    }
    if (!empty($errors)) {
        echo '<div class="alert alert-error"><ul>';
        foreach ($errors as $err) {
            echo '<li>' . htmlspecialchars($err) . '</li>';
        }
        echo '</ul></div>';
    }
    ?>

    <form method="POST" action="login.php" class="auth-form">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required placeholder="your@email.com">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Your password">

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="auth-link">Don't have an account? <a href="signup.php">Sign up</a></p>
</div>

<?php require_once 'auth_footer.php'; ?>
