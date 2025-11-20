<?php

require_once('views/pokemons.phtml');


// Añadir pokemon a la pokedex del usuario (cualquier usuario logueado)
if (isset($_GET['addPokemonPokedex']) && isset($_SESSION['user']) && $_SESSION['user'] !== false) {
    $pokemonId = (int)$_GET['addPokemonPokedex'];
    if ($pokemonId > 0) {
        PokedexRepository::addPokemonToPokedex($_SESSION['user']->getId(), $pokemonId);
        $_SESSION['message'] = 'Pokémon añadido a tu Pokédex correctamente.';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'ID de Pokémon inválido.';
        $_SESSION['message_type'] = 'error';
    }
    header('Location: index.php?c=pokemon');
    exit();
}


//Añdir pokemon a la base de datos solo si el usuario es administrador o maestro 
if (isset($_GET['addPokemon']) && ($_SESSION['user']->getRole() === 'admin' || $_SESSION['user']->getRole() === 'maestro')) {
    if (!empty($_POST['addPokemon']) && !empty($_POST['name']) && !empty($_POST['type']) && !empty($_FILES['photo'])){
        $name = $_POST['name'];
        $type = $_POST['type'];
        $fileName = $_FILES['photo']['name'];
        
        // Intentar subir la imagen
        if(!FileHelper::fileHandler($_FILES['photo']['tmp_name'], 'public/img/'.$fileName)){
            $fileName = '';
            $_SESSION['message'] = 'Error al subir la imagen. Inténtalo de nuevo.';
            $_SESSION['message_type'] = 'error';
            require_once('views/addPokemon.phtml');
            exit();
        }

        $id=PokemonRepository::addPokemon($name, $type, $fileName, $_SESSION['user']->getId());
        $_SESSION['message'] = 'Pokémon agregado correctamente.';
        $_SESSION['message_type'] = 'success';
        
        //Cuando lo agrega se le agrega a su pokedex automaticamente
        PokedexRepository::addPokemonToPokedex($_SESSION['user']->getId(), $id);
        
        header('Location: index.php?c=pokemon');
        exit();
    }
    require_once('views/addPokemon.phtml');
}
?>