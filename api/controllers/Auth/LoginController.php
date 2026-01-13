<?php

require_once __DIR__ . '/../../models/User.php';

// 200 = OK
// 201 = create
// 400 = bad request
// 401 = unAuth
// 404 = not Found
// 405 = Method not allow
// 500 = Internal server error
class LoginController
{
    private $user;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
    }

    // login
    public function login()
    {
        header('Content-Type: application/json');

        // cek method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Method harus POST!"]);
            return;
        }

        $identifier = $_POST['identifier'] ?? '';
        $password = $_POST['password'] ?? '';

        // cek isian
        if (!$identifier || !$password) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Username dan password harus diisi!"]);
            return;
        }

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = $this->user->getUserByEmail($identifier);
        } else {
            $user = $this->user->getUserByUsername($identifier);
        }

        if (!$user) {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Username user tidak ditemukan!"]);
            return;
        }

        // cek password
        $hashPass = hash('sha256', $password);
        if ($hashPass !== $user['password']) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Password salah!"]);
            return;
        }

        // set session
        session_start();
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Login berhasil!"]);
    }
}
