<?php
require_once('models/User.php');
require_once('models/LoginRepository.php');
require_once('models/PokemonRepository.php');
require_once('models/Pokemon.php');
require_once('helpers/FileHelper.php');
require_once('models/PokedexRepository.php');
require_once('models/Team.php');
require_once('models/TeamRepository.php');



// Iniciamos la sesión y la conexión con la base de datos
session_start();
$db = Connection::connect();

// Router sencillo con verificación de archivo
$controller = isset($_GET['c']) ? basename($_GET['c']) : null;
if ($controller) {
    $controllerFile = 'controllers/' . $controller . 'Controller.php';
    if (file_exists($controllerFile)) {
        require_once($controllerFile);
    } else {
        // Fallback seguro a la vista principal si el controlador no existe
        require_once('views/mainView.phtml');
    }
} else {
    // Por defecto mostramos la vista principal
    require_once('views/mainView.phtml');
}
?>