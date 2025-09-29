<?php
// includes/auth.php
session_start();
if (!isset($_SESSION['usuario'])) {
    // redirecioan o login
    header('Location: login.html');
    exit;
}
?>
