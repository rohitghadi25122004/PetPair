<?php

header("Content-Type: application/json");
require __DIR__ . "/../config/database.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (empty($_POST)) {
        echo json_encode(["status" => "error", "message" => "No form data received"]);
        exit();
    }

    // Assign form data
    $name = $_POST["name"] ?? null;
    $breed = $_POST['breed'] ?? null;
    $age = $_POST['age'] ?? null;
    $type = $_POST['category_id'] ?? null;
    $price = $_POST['price'] ?? null;
    $des = $_POST['des'] ?? null;
    $environment = $_POST['environment'] ?? null;
    $food = $_POST['food'] ?? null;

    // Validate required fields
    if (!$name || !$breed || !$age || !$type || !$price || !$des) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit();
    }

    // Handling file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $target_dir = __DIR__ . "/uploads/";

        // Ensure the directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowed_types)) {
            echo json_encode(["status" => "error", "message" => "Invalid file type. Allowed: JPG, JPEG, PNG, GIF"]);
            exit();
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $relative_path ="postpages/uploads/" . $image_name;

            $stmt = $conn->prepare("INSERT INTO pets (name, breed, age, category_id, price, description, image,img_status, environment,food) VALUES (?, ?, ?, ?, ?, ?, ?,1,?,?)");
            $stmt->bind_param("ssissssss", $name, $breed, $age, $type, $price, $des, $relative_path, $environment,$food);

            if ($stmt->execute()) {
                echo json_encode([
                    "status" => "success",
                    "message" => "Pet Added Successfully",
                    "image_path" => $relative_path
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Database error"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to upload image"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Image is required"]);
    }
}
?>
