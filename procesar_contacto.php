<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") 
    $nombre  = isset($_POST['nombre']) ? htmlspecialchars(trim($_POST['nombre'])) : '';
    $email   = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $mensaje = isset($_POST['mensaje']) ? htmlspecialchars(trim($_POST['mensaje'])) : '';
    
    $captcha_usuario = isset($_POST['captcha']) ? intval($_POST['captcha']) : 0;

    if (!isset($_SESSION['captcha_resultado']) || $captcha_usuario !== $_SESSION['captcha_resultado']) {
        header("Location: Contactanos.php?status=captcha_error");
        exit;
    }
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        die("Por favor, llena todos los campos obligatorios.");
    }
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nombre  = isset($_POST['nombre']) ? htmlspecialchars(trim($_POST['nombre'])) : '';
    $email   = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $mensaje = isset($_POST['mensaje']) ? htmlspecialchars(trim($_POST['mensaje'])) : '';

    if (empty($nombre) || empty($email) || empty($mensaje)) {
        die("Por favor, llena todos los campos obligatorios.");
    }

    $host = 'localhost';
    $db   = 'Gracof_contac';
    $user = 'root'; 
    $pass = '';     
    $charset = 'utf8mb4';


    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        $sql = "INSERT INTO contactos (nombre, email, mensaje) VALUES (:nombre, :email, :mensaje)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'  => $nombre,
            ':email'   => $email,
            ':mensaje' => $mensaje
        ]);
        header("Location: Contactanos.php?status=ok");
        exit;

    } catch (\PDOException $e) {
        die("Error al conectar o guardar en la base de datos: " . $e->getMessage());
    }

} else {
    header("Location: home_gracof.php");
    exit;
}