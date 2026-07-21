<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function login($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $password = $data['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $payload = ["id" => $user['id'], "exp" => time() + 3600];
        $jwt = JWT::encode($payload, "my_super_secret_key_12345678901234567890", "HS256");
        echo json_encode(["token" => $jwt]);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Invalid credentials"]);
    }
}

function requireAuth() {
    $headers = getallheaders();
    if (!isset($headers['Authorization'])) {
        http_response_code(401);
        exit(json_encode(["error" => "No token provided"]));
    }
    $token = str_replace("Bearer ", "", $headers['Authorization']);
    try {
        $decoded = JWT::decode($token, new Key("my_super_secret_key_12345678901234567890", "HS256"));
    } catch (Exception $e) {
        http_response_code(401);
        exit(json_encode(["error" => "Invalid token"]));
    }
}
