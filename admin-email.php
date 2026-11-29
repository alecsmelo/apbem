<?php
session_start();

if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

header('Location: https://webmail.apbem.org.br');
exit;