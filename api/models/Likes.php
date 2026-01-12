<?php

class Likes
{
    private $db;
    private $table = 'likes';

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    // create Like
    public function createLike($posting_id, $user_id)
    {
        $query = "INSERT INTO {$this->table} (posting_id, user_id) VALUES (?, ?)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$posting_id, $user_id]);
    }

    // delete Like
    public function deleteLike($posting_id, $user_id)
    {
        $query = "DELETE FROM {$this->table} WHERE posting_id = ? AND user_id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$posting_id, $user_id]);
    }
}