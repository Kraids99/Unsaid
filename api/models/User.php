<?php

class User
{
    private $db;
    private $table = 'users';

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    // create User
    public function createUser($username, $email, $password)
    {
        $query = "INSERT INTO {$this->table} (username, email, password, role) VALUES (?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);

        return $stmt->execute([$username, $email, $password, 'user']);
    }

    // update User
    public function updateUser($id, $username, $email)
    {
        $query = "UPDATE {$this->table} SET username = ?, email = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$username, $email, $id]);
    }

    // update User Password
    public function updateUserPassword($id, $password)
    {
        $query = "UPDATE {$this->table} SET password = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$password, $id]);
    }

    // update User Profile Picture
    public function updateUserProfilePicture($id, $profile_picture)
    {
        $query = "UPDATE {$this->table} SET profile_picture = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$profile_picture, $id]);
    }

    // get User by id
    public function getUserbyId($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // get User by username
    public function getUserbyUsername($username)
    {
        $query = "SELECT * FROM {$this->table} WHERE username = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // get User by email
    public function getUserbyEmail($email)
    {
        $query = "SELECT * FROM {$this->table} WHERE email = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // get All Users
    public function getAllUsers()
    {
        $query = "SELECT * FROM {$this->table}";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // delete User by id
    public function deleteUser($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }
}