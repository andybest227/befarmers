<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ========== UPDATE PROFILE ==========
    if ($action === 'update_profile') {
        $fullName = trim($_POST['full_name']);
        [$firstName, $otherNames] = explode(' ', $fullName, 2) + [null, null];
        $adminId = $_SESSION['admin_id'];

        $stmt = $pdo->prepare("UPDATE admins SET first_name=?, other_names=? WHERE id=?");
        $updated = $stmt->execute([$firstName, $otherNames, $adminId]);

        echo json_encode([
            "status" => $updated ? "success" : "error",
            "message" => $updated ? "Profile updated successfully!" : "Failed to update profile."
        ]);
        exit;
    }

    // ========== CHANGE PASSWORD ==========
    if ($action === 'change_password') {
        $adminId = $_SESSION['admin_id'];
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        $stmt = $pdo->prepare("SELECT password FROM admins WHERE id=?");
        $stmt->execute([$adminId]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($current, $admin['password'])) {
            echo json_encode(["status" => "error", "message" => "Current password is incorrect."]);
            exit;
        }

        if ($new !== $confirm) {
            echo json_encode(["status" => "error", "message" => "New passwords do not match."]);
            exit;
        }

        $hashed = password_hash($new, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE admins SET password=? WHERE id=?");
        $updated = $stmt->execute([$hashed, $adminId]);

        echo json_encode([
            "status" => $updated ? "success" : "error",
            "message" => $updated ? "Password changed successfully!" : "Failed to change password."
        ]);
        exit;
    }
}