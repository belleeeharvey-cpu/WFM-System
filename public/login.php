<?php
require_once("../config/config.php");

if(isset($_SESSION['user_id'])){
    switch($_SESSION['role']){
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'manager':
            header("Location: manager/dashboard.php");
            break;
        case 'staff':
            header("Location: staff/dashboard.php");
            break;
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Workforce Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/login.css">

</head>

<body>

<div class="container-fluid">

<div class="row vh-100">

<!-- LEFT PANEL -->

<div class="col-lg-7 d-none d-lg-flex login-left">

<div class="overlay">

<h1>Workforce Management</h1>

<p>
Cloud-Based AI Workforce Management System
</p>

<ul>

<li>✔ QR Attendance</li>

<li>✔ Face ID / Fingerprint Login</li>

<li>✔ Workforce Analytics</li>

<li>✔ Weather Notifications</li>

<li>✔ AI Company Chatbot</li>

</ul>

</div>

</div>

<!-- RIGHT PANEL -->

<div class="col-lg-5 col-12 login-right">

<div class="login-card">

<img src="assets/images/logo.png"
class="logo">

<h3>Welcome Back</h3>

<p>Please login to continue</p>

<form action="login_process.php"
method="POST">

<div class="mb-3">

<label>

Username

</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Password

</label>

<div class="input-group">

<input
type="password"
name="password"
id="password"
class="form-control"
required>

<button
class="btn btn-outline-secondary"
type="button"
id="togglePassword">

<i class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="d-flex justify-content-between">

<div>

<input
type="checkbox"
name="remember">

Remember this device

</div>

<a href="forgot-password.php">

Forgot Password?

</a>

</div>

<button
class="btn btn-primary w-100 mt-4">

Login

</button>

</form>

<hr>

<button
id="biometricLogin"
class="btn btn-outline-dark w-100">

<i class="bi bi-fingerprint"></i>

Login with Face ID / Fingerprint

</button>

</div>

</div>

</div>

</div>

<script src="assets/js/login.js"></script>

</body>

</html>