<?php
class Contact {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getAll($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE user_id = ? ORDER BY first_name");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
    
    public function getOne($id, $user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO contacts (user_id, first_name, last_name, phone, email, address, birthday) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['user_id'], $data['first_name'], $data['last_name'], $data['phone'], $data['email'], $data['address'], $data['birthday']]);
    }
    
    public function update($id, $user_id, $data) {
        $stmt = $this->pdo->prepare("UPDATE contacts SET first_name=?, last_name=?, phone=?, email=?, address=?, birthday=? WHERE id=? AND user_id=?");
        return $stmt->execute([$data['first_name'], $data['last_name'], $data['phone'], $data['email'], $data['address'], $data['birthday'], $id, $user_id]);
    }
    
    public function delete($id, $user_id) {
        $stmt = $this->pdo->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $user_id]);
    }
}