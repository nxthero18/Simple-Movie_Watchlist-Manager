<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

class User {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getConnection();
    }
    
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateUser($id, $data) {
        if (!empty($data['phone_number'])) {
            $validPhone = validatePhone($data['phone_number']);
            if ($validPhone === false) return false;
            $data['phone_number'] = $validPhone;
        }
        
        $sql = "UPDATE users SET full_name = ?, phone_number = ?, course = ?";
        $params = [$data['full_name'], $data['phone_number'], $data['course']];
        
        if (!empty($data['profile_photo'])) {
            $sql .= ", profile_photo = ?";
            $params[] = $data['profile_photo'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function deleteUser($id) {
        try {
            $user = $this->getUserById($id);
            if ($user && $user['profile_photo'] && $user['profile_photo'] !== 'default-avatar.png') {
                $photoPath = "uploads/" . $user['profile_photo'];
                if (file_exists($photoPath)) unlink($photoPath);
            }
            
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function uploadProfilePhoto($file, $userId) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
        
        $fileExtension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $fileName = "profile_" . $userId . "_" . time() . "." . $fileExtension;
        $targetFile = $targetDir . $fileName;
        
        if (getimagesize($file["tmp_name"]) === false) return false;
        if (!in_array($fileExtension, ["jpg", "jpeg", "png", "gif"])) return false;
        
        return move_uploaded_file($file["tmp_name"], $targetFile) ? $fileName : false;
    }

    public function updateUserWithEmail($id, $data) {
        if (!empty($data['phone_number'])) {
            $validPhone = validatePhone($data['phone_number']);
            if ($validPhone === false) return ['success' => false, 'message' => 'Invalid phone number format'];
            $data['phone_number'] = $validPhone;
        }
        
        // Check if email already exists (excluding current user)
        if (!empty($data['email'])) {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$data['email'], $id]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Email address already exists'];
            }
        }
        
        $sql = "UPDATE users SET full_name = ?, phone_number = ?, course = ?";
        $params = [$data['full_name'], $data['phone_number'], $data['course']];
        
       
        if (!empty($data['email'])) {
            $sql .= ", email = ?";
            $params[] = $data['email'];
        }
        
        if (!empty($data['profile_photo'])) {
            $sql .= ", profile_photo = ?";
            $params[] = $data['profile_photo'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        if ($stmt->execute($params)) {
            return ['success' => true, 'message' => 'Profile updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update profile'];
    }
}
?>
