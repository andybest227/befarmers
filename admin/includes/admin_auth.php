<?php
session_start();
require "../includes/config.php";

header('Content-Type: application/json');

if (!isset($_POST['email'], $_POST['password'])) {
    echo json_encode(["status"=>"error","message"=>"Invalid request"]);
    exit;
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

try {
    $query = $pdo->prepare("SELECT * FROM admins WHERE email = :email LIMIT 1");
    $query->bindParam(":email", $email);
    $query->execute();

    if ($query->rowCount() === 1) {
        $admin = $query->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $admin["password"])) {
            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_name"] = $admin["first_name"];
            $_SESSION["admin_other_names"] = $admin["other_names"];
            $_SESSION["admin_photo"] = $admin["photo_url"];
            $_SESSION["admin_email"] = $admin["email"];
            $_SESSION["logged_in"] = true;

            echo json_encode(["status"=>"success"]);
            exit;
        }

        echo json_encode(["status"=>"error","message"=>"Incorrect password"]);
        exit;
    }

    echo json_encode(["status"=>"error","message"=>"Admin account not found"]);
    exit;

} catch (Exception $e) {
    error_log("Admin Login Error: " . $e->getMessage());
    echo json_encode(["status"=>"error","message"=>"Server error"]);
    exit;
}
