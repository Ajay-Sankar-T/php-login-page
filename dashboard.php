<?php
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Login App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <span class="navbar-brand h1 mb-0">
                <i class="bi bi-house-door me-2"></i>Dashboard
            </span>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?>!</strong>
                </span>
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-check-circle-fill display-1 text-success mb-4"></i>
                        <h2 class="display-5 fw-bold mb-3">Welcome to Dashboard!</h2>
                        <p class="lead text-muted mb-4">You are successfully logged in.</p>
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="card h-100 border-primary border-2">
                                    <div class="card-body text-center">
                                        <i class="bi bi-person-check display-6 text-primary mb-2"></i>
                                        <h5>Account Active</h5>
                                        <p class="text-muted">User ID: <?php echo $_SESSION['user_id']; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100 border-success border-2">
                                    <div class="card-body text-center">
                                        <i class="bi bi-shield-check display-6 text-success mb-2"></i>
                                        <h5>Secure Login</h5>
                                        <p class="text-muted">Password protected</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100 border-info border-2">
                                    <div class="card-body text-center">
                                        <i class="bi bi-clock-history display-6 text-info mb-2"></i>
                                        <h5>Session Active</h5>
                                        <p class="text-muted">PHP Sessions</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
