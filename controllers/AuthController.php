<?php
class AuthController {

    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login($email, $password){
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return "Usuario no encontrado";
        }

        if (!password_verify($password, $user["password"])) {
            return "Contraseña incorrecta";
        }

        $_SESSION["user"] = [
            "id"    => $user["id"],
            "name"  => $user["name"],
            "email" => $user["email"],
            "role"  => $user["role"]
        ];

        return true;
    }

    public function logout(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header("Location: login.php");
        exit;
    }

    public static function requireLogin(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION["user"])) {
            header("Location: views/auth/login.php");
            exit;
        }
    }
}
