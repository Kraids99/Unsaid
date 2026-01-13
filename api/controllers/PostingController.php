<?php

require_once __DIR__ . '/../../models/Posting.php';
require_once __DIR__ . '/../../helpers/Auth.php';
require_once __DIR__ . '/../../helpers/Storage.php';

class PostingController
{
    private $posting;

    public function __construct($pdo)
    {
        $this->posting = new Posting($pdo);
    }

    // show all posting
    public function showPosting()
    {
        header("Content-Type: application/json");

        $read = $this->posting->getAllPostings();

        echo json_encode(["status" => "success", "data" => $read]);
    }

    // create posting
    public function createPosting()
    {
        header("Content-Type: application/json");

        // cek login
        $user_id = Auth::isLogin();

        if (!$user_id) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Unauthorized"]);
            return;
        }

        // cek method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Method harus POST!"]);
            return;
        }

        // cek isian
        $content = trim($_POST['content'] ?? '');
        $photo_posting = $_FILES['photo_posting'] ?? null;

        if ($content === '' && empty($photo_posting['name'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Content atau photo posting harus diisi!"]);
            return;
        }

        // cek posting photo
        $photoPath = Storage::create($photo_posting, 'posting');

        if ($photoPath === false) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal upload foto"]);
            return;
        }

        // simpan ke DB
        $create = $this->posting->createPosting($user_id, $content, $photoPath);

        if ($create) {
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "Posting berhasil dibuat!"]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Posting gagal dibuat!"]);
        }
    }

    // update posting
    public function updatePosting($post_id)
    {
        header('Content-Type: application/json');

        // cek login
        $user_id = Auth::isLogin();

        if (!$user_id) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Unauthorized"]);
            return;
        }

        // cek method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Method harus POST!"]);
            return;
        }

        // cek posting
        $post = $this->posting->getPostingById($post_id);

        if (!$post || $post['user_id'] != $user_id) {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Gagal mengedit posting"]);
            return;
        }

        // cek isian
        $content = trim($_POST['content'] ?? '');
        $photo_posting = $_FILES['photo_posting'] ?? null;

        if ($content === '' && empty($photo_posting['name'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Content atau photo posting harus diisi!"]);
            return;
        }

        // cek posting photo
        $photoPath = Storage::update($post['photo_posting'], $photo_posting, 'posting');

        if ($photoPath === false) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal upload foto"]);
            return;
        }

        // update ke DB
        $update = $this->posting->updatePosting($post_id, $content, $photoPath);

        if ($update) {
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "Posting berhasil diupdate!"]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Posting gagal diupdate!"]);
        }
    }

    // delete posting
    public function deletePosting($post_id)
    {
        header('Content-Type: application/json');

        // cek login
        $user_id = Auth::isLogin();

        if (!$user_id) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Unauthorized"]);
            return;
        }

        // cek method
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Method harus DELETE!"]);
            return;
        }

        // cek posting
        $post = $this->posting->getPostingById($post_id);

        if (!$post || $post['user_id'] != $user_id) {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Gagal menghapus posting"]);
            return;
        }

        // hapus file
        Storage::delete($post['photo_posting']);

        // hapus dari DB
        $this->posting->deletePosting($post_id);

        echo json_encode(["status" => "success", "message" => "Posting berhasil dihapus"]);
    }
}
