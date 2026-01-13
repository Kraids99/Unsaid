<?php

require_once __DIR__ . '/../../models/User.php';

// 200 = OK
// 201 = create
// 400 = bad request
// 401 = unAuth
// 404 = not Found
// 405 = Method not allow
// 500 = Internal server error

class LogoutController
{
    private $user;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
    }

    // logout
    public function logout()
    {
        header("Content-Type: application/json");

        // cek method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Method harus POST!"]);
            return;
        }

        session_start();
        session_unset();
        session_destroy();

        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Logout berhasil!"]);
    }
}
