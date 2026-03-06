<?php session_start(); 

require "includes/config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | BFarmer Agro Connect</title>
<link href="../assets/img/logo.png" rel="icon">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/login.css">
</head>

<body>
    <?php
        $password = password_hash("Admin@2025", PASSWORD_DEFAULT);
//echo $password; EK0sy4u7Nj3* 185.230.63.107
     ?>

<div class="login-box text-center">

    <div class="logo-box">
        <img src="../assets/img/logo.png" alt="Logo">
    </div>

    <h4 class="login-title mb-4">Admin Login</h4>

    <form id="loginForm">
        <div class="mb-3 input-group">
            <span class="input-group-text bg-success text-light"><i class="fa fa-user"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
        </div>

        <div class="mb-3 input-group">
            <span class="input-group-text bg-success text-light"><i class="fa fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button class="btn btn-success btn-login" type="submit">
            <i class="fa fa-sign-in-alt"></i> Login
        </button>
    </form>
</div>

<!-- Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
    <div id="toast" class="toast align-items-center text-white bg-danger border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMsg"></div>
            <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<?php 
    include 'admin-footer.php';
?>
