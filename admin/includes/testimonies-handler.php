<?php
require 'config.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION)) session_start();
header('Content-Type: application/json');

$uploadDir = "../../uploads/testifiers/";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ========== ADD TESTIMONY ==========
if (isset($_POST['action']) && $_POST['action'] == "add") {
    $name = $_POST['name'];
    $testimony = $_POST['testimony'];

    // Upload picture
    $fileName = time() . "_" . basename($_FILES['picture']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['picture']['tmp_name'], $targetFile)) {
        $stmt = $pdo->prepare("INSERT INTO testimonies (fullName, testimony, picture) VALUES (?, ?, ?)");
        $stmt->execute([$name, $testimony, $fileName]);

        echo json_encode(["status" => "success", "message" => "Testimony added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
    }
    exit;
}


// ========== FETCH TESTIMONIES ==========
if (isset($_POST['action']) && $_POST['action'] == "fetch") {

    $search = isset($_POST['search']) ? trim($_POST['search']) : "";

    if ($search !== "") {
        $stmt = $pdo->prepare("SELECT * FROM testimonies 
                               WHERE fullName LIKE :search 
                               ORDER BY id DESC");
        $stmt->execute(["search" => "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM testimonies ORDER BY id DESC");
    }

    $testimonies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $testimonies
    ]);
    exit;
}




// ========== GET SINGLE TESTIMONY ==========
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM testimonies WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    echo json_encode($result);
    exit;
}

// ========== UPDATE TESTIMONY ==========
if (isset($_POST['action']) && $_POST['action'] == "update") {
    $id = intval($_POST['id']);
    $fullName = trim($_POST['fullName']);
    $testimony = trim($_POST['testimony']);

    $fileName = null;

    // If a new image is uploaded
    if (!empty($_FILES['picture']['name'])) {
        $fileName = time() . "_" . basename($_FILES['picture']['name']);
        $targetFile = $uploadDir . $fileName;

        move_uploaded_file($_FILES['picture']['tmp_name'], $targetFile);

        // Fetch old picture name
        $stmt = $pdo->prepare("SELECT picture FROM testimonies WHERE id = ?");
        $stmt->execute([$id]);
        $old = $stmt->fetchColumn();

        // Delete old picture if exists
        if ($old && file_exists($uploadDir . $old)) {
            unlink($uploadDir . $old);
        }

        // Update new picture
        $stmt = $pdo->prepare("UPDATE testimonies SET picture = ? WHERE id = ?");
        $stmt->execute([$fileName, $id]);
    }

    // Update full name and testimony
    $stmt = $pdo->prepare("UPDATE testimonies SET fullName = ?, testimony = ? WHERE id = ?");
    $stmt->execute([$fullName, $testimony, $id]);

    echo json_encode(["status" => "success", "message" => "Testimony updated successfully"]);
    exit;
}


// ========== DELETE MEMBER ==========
if (isset($_POST['action']) && $_POST['action'] == "delete") {
    $id = $_POST['id'];

    // Fetch old image
    $stmt = $pdo->prepare("SELECT picture FROM testimonies WHERE id = ?");
    $stmt->execute([$id]);
    $old = $stmt->fetchColumn();

    // Delete old image if exists
    if ($old && file_exists($uploadDir . $old)) {
        unlink($uploadDir . $old);
    }

    // Delete record
    $delete = $pdo->prepare("DELETE FROM testimonies WHERE id = ?");
    $delete->execute([$id]);

    echo json_encode(["status" => "success", "message" => "Testimony deleted successfully"]);
    exit;
}
?>