<?php
/**
 * auth_header.php - Common HTML head and start of body for auth pages (login, signup)
 * Includes auth_style.css for clean styling
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Auth'; ?> - Student Management</title>
    <link rel="stylesheet" href="auth_style.css">
</head>
<body>
    <div class="auth-wrapper">
