<?php
// Acceso al panel de administración
if (
    isset($_SESSION['user']) && $_SESSION['user'] !== false &&
    strtolower((string)$_SESSION['user']->getRole()) === 'admin' &&
    isset($_GET['admin']) && (string)$_GET['admin'] === '1'
) {
    require_once('views/adminView.phtml');
    exit();
}

// Si no es admin o falta el parámetro, volver a la vista principal
require_once('views/mainView.phtml');
?>
