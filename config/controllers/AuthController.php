<?php
// File: controllers/AuthController.php - Pure PHP Authentication & Registration (No Framework)
require_once __DIR__ . '/../config/db.php';

class AuthController {
    private mysqli $conn;

    public function __construct(mysqli $dbConnection) {
        $this->conn = $dbConnection;
    }

    /**
     * Registers a new Client account using prepared statements and bcrypt hashing.
     */
    public function registerClient(string $fullName, string $company, string $email, string $password): array {
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ["success" => false, "message" => "Email is already registered."];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $role = "client";

        $insert = $this->conn->prepare(
            "INSERT INTO users (full_name, company_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)"
        );
        $insert->bind_param("sssss", $fullName, $company, $email, $hash, $role);

        if ($insert->execute()) {
            return ["success" => true, "message" => "Registration successful! Please log in."];
        }
        return ["success" => false, "message" => "Database error during registration."];
    }

    /**
     * Authenticates user credentials and initializes session state.
     */
    public function loginUser(string $email, string $password): array {
        $stmt = $this->conn->prepare("SELECT user_id, full_name, password_hash, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            return ["success" => true, "role" => $user['role']];
        }
        return ["success" => false, "message" => "Invalid email or password."];
    }
}
?>
