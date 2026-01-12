<?php

class Comments
{
    private $db;
    private $table = 'comments';

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    // create Comment
    public function createComment($posting_id, $user_id, $content)
    {
        $query = "INSERT INTO {$this->table} (posting_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$posting_id, $user_id, $content]);
    }

    // update Comment
    public function updateComment($posting_id, $user_id, $content)
    {
        $query = "UPDATE {$this->table} SET content = ?, created_at = NOW() WHERE posting_id = ? AND user_id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$content, $posting_id, $user_id]);
    }

    // get Comments by posting_id
    public function getCommentsByPostingId($posting_id)
    {
        $query = "SELECT * FROM {$this->table} WHERE posting_id = ? ORDER BY created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$posting_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // delete Comment by id
    public function deleteComment($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }
}