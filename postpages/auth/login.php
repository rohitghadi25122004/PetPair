<?php
session_start();


header("Content-Type: application/json");

require __DIR__ . "/../../config/database.php"; // Database connection

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    $email = $data['email'] ?? null;
    $password = $data['password'] ?? null;

    if (!$email || !$password) {
        echo json_encode([
            "status" => "error",
            "message" => "Email and password are required"
        ]);
        exit();
    }



    // Check if user exists
    $stmt = $conn->prepare("SELECT uid, uname, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "User not found"
        ]);
        exit();
    }

    $user = $result->fetch_assoc();

    // Verify password
    if (!password_verify($password, $user['password'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid credentials"
        ]);
        exit();
    }

    // Set session
    $_SESSION['user_id'] = $user['uid'];
    $_SESSION['user_name'] = $user['uname'];
    $_SESSION['user_email'] = $user['email'];

    echo json_encode([
        "status" => "success",
        "message" => "Login successful",
        "user" => [
            "id" => $user['uid'],
            "name" => $user['uname'],
            "email" => $user['email']
        ]
    ]);
    exit();
}
