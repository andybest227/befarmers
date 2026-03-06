<?php
require 'config.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
header('Content-Type: application/json');

try {
    // Fetch total members
    $stmtMembers = $pdo->query("SELECT COUNT(*) FROM members");
    $totalMembers = $stmtMembers->fetchColumn();

    // Fetch total testimonies
    $stmtTestimonies = $pdo->query("SELECT COUNT(*) FROM testimonies");
    $totalTestimonies = $stmtTestimonies->fetchColumn();

    // Fetch total blog posts
    $stmtBlogs = $pdo->query("SELECT COUNT(*) FROM blogs");
    $totalBlogs = $stmtBlogs->fetchColumn();

    echo json_encode([
        "status" => "success",
        "data" => [
            "members" => $totalMembers,
            "testimonies" => $totalTestimonies,
            "blogs" => $totalBlogs
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>