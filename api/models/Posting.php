<?php

class Posting
{
    private $db;
    private $table = 'posting';

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    // create Posting
    public function createPosting($user_id, $content, $photo_posting)
    {
        $query = "INSERT INTO {$this->table} (user_id, content, photo_posting, created_at) VALUES (?, ?, ?, NOW())";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$user_id, $content, $photo_posting]);
    }

    // update Posting
    public function updatePosting($id, $content, $photo_posting)
    {
        $query = "UPDATE {$this->table} SET content = ?, photo_posting = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$content, $photo_posting, $id]);
    }

    // get Posting by id
    public function getPostingById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // get Posting by user_id
    public function getPostingByUserId($user_id)
    {
        $query = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // get All Postings
    public function getAllPostings()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // delete Posting by id
    public function deletePosting($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }
}
