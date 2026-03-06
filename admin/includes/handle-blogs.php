<?php
require 'config.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION)) session_start();
header('Content-Type: application/json');

$uploadDir = "../../uploads/blog/";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
// ========== ADD BLOG POST ==========
if (isset($_POST['title'], $_POST['category'], $_POST['summary'], $_POST['detail'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $summary = trim($_POST['summary']);
    $detail = trim($_POST['detail']);    
    $poster = $_SESSION['admin_name'] . ' ' . $_SESSION['admin_other_names'];

    // Upload media
    $fileName = time() . "_" . basename($_FILES['media']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
        $stmt = $pdo->prepare("INSERT INTO blogs (title, category, summary, detail, postBy, media) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $summary, $detail, $poster, $fileName]);

        echo json_encode(["status" => "success", "message" => "Blog post added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Media upload failed"]);
    }
    exit;
}
// ========== FETCH BLOG POSTS ==========
if (isset($_POST['action']) && $_POST['action'] == "fetch") {

    $search = isset($_POST['search']) ? trim($_POST['search']) : "";

    if ($search !== "") {
        $stmt = $pdo->prepare("SELECT * FROM blogs 
                               WHERE title LIKE :search OR category LIKE :search 
                               ORDER BY id DESC");
        $stmt->execute(["search" => "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
    }

    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $blogs
    ]);
    exit;
}
// ========== GET SINGLE BLOG POST ==========
if (isset($_POST['action']) && $_POST['action'] == "get" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($blog) {
        echo json_encode([
            "status" => "success",
            "data" => $blog
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Blog post not found"]);
    }
    exit;
}
// ========== UPDATE BLOG POST ==========
if (isset($_POST['action']) && $_POST['action'] == "update" && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $summary = trim($_POST['summary']);
    $detail = trim($_POST['detail']);

    $fileName = null;
    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        // Upload new media
        $fileName = time() . "_" . basename($_FILES['media']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
            // Update media filename in database
            $stmt = $pdo->prepare("UPDATE blogs SET media = ? WHERE id = ?");
            $stmt->execute([$fileName, $id]);
        } else {
            echo json_encode(["status" => "error", "message" => "Media upload failed"]);
            exit;
        }
    }

    // Update other blog details
    $stmt = $pdo->prepare("UPDATE blogs SET title = ?, category = ?, summary = ?, detail = ? WHERE id = ?");
    $stmt->execute([$title, $category, $summary, $detail, $id]);

    echo json_encode(["status" => "success", "message" => "Blog post updated successfully"]);
    exit;
}
// ========== DELETE BLOG POST ==========
if (isset($_POST['action']) && $_POST['action'] == "delete" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Fetch media filename to delete the file
    $stmt = $pdo->prepare("SELECT media FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $media = $stmt->fetchColumn();

    // Delete blog post from database
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->execute([$id]);

    // Delete media file
    if ($media && file_exists($uploadDir . $media)) {
        unlink($uploadDir . $media);
    }

    echo json_encode(["status" => "success", "message" => "Blog post deleted successfully"]);
    exit;
}