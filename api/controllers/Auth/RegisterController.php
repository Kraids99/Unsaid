<?php

require_once __DIR__ . '/../../models/User.php';

// 200 = OK
// 201 = create
// 400 = bad request
// 401 = unAuth
// 404 = not Found
// 405 = Method not allow
// 500 = Internal server error

class RegisterController
{
    private $user;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
    }

    public function register()
    {
        header('Content-Type: application/json');

        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([ "status" => "error", "message" => "Method harus POST!"]);
            return;
        }
    
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // cek isian
        if(!$username || !$email || !$password)
        {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Username, email, dan password harus diisi!"]);
            return;
        }

        // cek password
        if(strlen($password) < 6)
        {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Password minimal 6 karakter!"]);   
            return;
        }

        // cek username unique
        $haveUser = $this->user->getUserbyUsername($username);
        if($haveUser)
        {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Username sudah digunakan!"]);
            return;
        }

        // cek email unique
        $haveEmail = $this->user->getUserbyEmail($email);
        if($haveEmail)
        {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Email sudah digunakan!"]);
            return;
        }

    }



}
