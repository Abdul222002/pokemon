<?php
//Mostrar la vista de los pokemons que tiene ese equipo

if (isset($_GET['teamId']) && isset($_GET['c']) && $_GET['c'] === 'team') {
    $teamId = (int)$_GET['teamId'];
    $team = TeamRepository::getTeamById($teamId);
    if ($team) {
        $pokemons = $team->getPokemons();
        require_once('views/teamPokemon.phtml');
        exit();
    } else {
        $_SESSION['message'] = 'Equipo no encontrado.';
        $_SESSION['message_type'] = 'error';
        header('Location: index.php?c=team');
        exit();
    }
}
// Modo constructor de equipo (selección temporal en sesión)
if (isset($_GET['teamBuilder'])) {
    if (!isset($_SESSION['team_builder'])) {
        $_SESSION['team_builder'] = [];
    }

    // Agregar Pokémon a la selección temporal (máx. 5, sin duplicados)
    if (isset($_GET['add'])) {
        $pid = (int)$_GET['add'];
        if (!in_array($pid, $_SESSION['team_builder'], true)) {
            if (count($_SESSION['team_builder']) < 5) {
                $_SESSION['team_builder'][] = $pid;
                $_SESSION['message'] = 'Pokémon seleccionado para el nuevo equipo.';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Máximo 5 Pokémon por equipo.';
                $_SESSION['message_type'] = 'error';
            }
        } else {
            $_SESSION['message'] = 'Este Pokémon ya está seleccionado.';
            $_SESSION['message_type'] = 'error';
        }
        header('Location: index.php?c=team&addTeam=1');
        exit();
    }

    // Quitar Pokémon de la selección temporal
    if (isset($_GET['remove'])) {
        $pid = (int)$_GET['remove'];
        $_SESSION['team_builder'] = array_values(array_filter(
            $_SESSION['team_builder'],
            function ($v) use ($pid) { return (int)$v !== $pid; }
        ));
        $_SESSION['message'] = 'Pokémon eliminado de la selección.';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php?c=team&addTeam=1');
        exit();
    }

    // Vaciar selección
    if (isset($_GET['clear'])) {
        $_SESSION['team_builder'] = [];
        $_SESSION['message'] = 'Selección vaciada.';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php?c=team&addTeam=1');
        exit();
    }
}


// Añadir Pokémon directamente al equipo existente (flujo antiguo desde Mis Pokémon)
if (isset($_GET['addPokemonToTeam']) && isset($_GET['userId']) && ($_SESSION['user']->getRole() === 'admin' || $_SESSION['user']->getRole() === 'maestro')) {
    $userId = (int)$_GET['userId'];
    $pokemonId = (int)$_GET['addPokemonToTeam'];

    $team = TeamRepository::getTeamByUserId($userId); // Devuelve un solo equipo del usuario
    if (!$team) {
        // Si no tiene equipo, crea uno por defecto
        $teamId = TeamRepository::addTeam($userId, 'Equipo de ' . $_SESSION['user']->getUsername());
        $team = TeamRepository::getTeamById($teamId);
    }

    if (count($team->getPokemons()) < 5) {
        TeamRepository::addPokemonToTeam($team->getId(), $pokemonId);
        $_SESSION['message'] = 'Pokémon añadido al equipo correctamente.';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'No puedes añadir más de 5 Pokémon a un equipo.';
        $_SESSION['message_type'] = 'error';
    }

    header('Location: index.php?c=myPokemons');
    exit();
}

// Crear nuevo equipo y asociar la selección temporal
if (isset($_GET['addTeam']) && ($_SESSION['user']->getRole() === 'admin' || $_SESSION['user']->getRole() === 'maestro')) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['teamName'])) {
        $teamName = trim($_POST['teamName']);
        $teamId = TeamRepository::addTeam($_SESSION['user']->getId(), $teamName);

        // Asociar pokémon seleccionados temporalmente
        if (!empty($_SESSION['team_builder'])) {
            foreach ($_SESSION['team_builder'] as $pid) {
                TeamRepository::addPokemonToTeam($teamId, (int)$pid);
            }
            $_SESSION['team_builder'] = [];
        }

        $_SESSION['message'] = 'Equipo creado correctamente.';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php?c=team');
        exit();
    }
    // Mostrar la vista de creación
    require_once('views/addTeam.phtml');
    exit();
}

// Mostrar equipos del usuario
require_once('views/teams.phtml');
?>
