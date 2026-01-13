<?php

require_once __DIR__ . '/../../models/Comment.php';

class CommentController
{
    private $user;
    private $comment;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
        $this->comment = new Comments($pdo);
    }

    public function showMethod()
    {

    }

}