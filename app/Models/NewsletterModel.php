<?php
require_once __DIR__ . '/../../config/Database.php';

class NewsletterModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function subscribe($email) {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'invalid';
        }

        $stmtCheck = $this->db->prepare("SELECT id FROM newsletter_subscribers WHERE email = :email LIMIT 1");
        $stmtCheck->execute([':email' => $email]);
        if ($stmtCheck->fetch()) {
            return 'exists';
        }

        $stmt = $this->db->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)");
        return $stmt->execute([':email' => $email]) ? 'success' : 'error';
    }

    public function getAllSubscribers() {
        $stmt = $this->db->query("SELECT * FROM newsletter_subscribers ORDER BY id DESC");
        return $stmt->fetchAll();
    }
}