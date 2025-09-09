<?php
require_once 'config.php';

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // LOGIN
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Debugging output (uncomment to debug)
            // var_dump($password, $user['password'], password_verify($password, $user['password']));
            // exit;

            if (password_verify($password, $user['password'])) {
                $_SESSION['admin'] = $user['username'];
                return true;
            }
        }
        return false;
    }

    // REGISTER
    public function register($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) return false;

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        return $stmt->execute([$username, $hashed]);
    }

    // LOGOUT
    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit;
    }
}
?>
