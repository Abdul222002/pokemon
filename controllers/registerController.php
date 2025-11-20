<?php

// The main controller already required the models and started the session

// Handle registration POST
if (isset($_POST['Registrarse'])) {
    $username = isset($_POST['newUsername']) ? trim($_POST['newUsername']) : '';
    $email = isset($_POST['newEmail']) ? trim($_POST['newEmail']) : '';
    $password = isset($_POST['newPassword']) ? $_POST['newPassword'] : '';
    $confirmPassword = isset($_POST['confirmPassword']) ? $_POST['confirmPassword'] : '';

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $_SESSION['message'] = 'Todos los campos son obligatorios.';
        $_SESSION['message_type'] = 'error';
    } else {
        $created = LoginRepository::createUser($username, $password, $confirmPassword, $email);
        if ($created) {
            $_SESSION['message'] = 'Registro exitoso. Ya puedes iniciar sesión.';
            $_SESSION['message_type'] = 'success';
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['message'] = 'Error al registrar  — revisa las contraseñas o intenta con otro usuario.';
            $_SESSION['message_type'] = 'error';
        }
    }
}

require_once('views/registro.phtml');
