<?php


header("Content-Type:application/json");

require __DIR__ . "/../../config/database.php";


if($_SERVER['REQUEST_METHOD'] == "POST"){
    $data = json_decode(file_get_contents("php://input"), true);

    $full_name = $data['first_name'] . " " . $data['last_name'];
    $password = $data['password'];
    $email = $data['email'];
    $password = password_hash($password, PASSWORD_DEFAULT);

    //checking if email exists in users table
    $stmt = $conn->prepare('SELECT uid FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){
        echo json_encode(
            [
                "status" => "success",
                "message" => "User Already Exists"
            ]
            );

            exit();
    }

    // if dont exists in users table create new users

    $stmt = $conn->prepare("INSERT INTO users (uname, email, Password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $full_name,$email,$password);
    

  
    if($stmt->execute()){
        echo json_encode(
            [
                "status" => "success",
                "message" => "User Registered"
            ]
            );
        exit();
    }
    else{
        echo json_encode(
            [
                "status" => "error",
                "message" => "Something went wrong"
            ]
            );

            exit();
    }



}