
<?php
class PokedexRepository {
    public static function addPokemonToPokedex($userId, $pokemonId) {
    if (!$pokemonId) return false;

    $db = Connection::connect();

    // Evitar duplicados
    $stmtCheck = $db->prepare("SELECT * FROM pokedex WHERE user_id = ? AND pokemon_id = ?");
    $stmtCheck->bind_param("ii", $userId, $pokemonId);
    $stmtCheck->execute();
    $stmtCheck->store_result();
    if($stmtCheck->num_rows > 0){
        return false; // Ya está en la pokedex
    }

    $stmt = $db->prepare("INSERT INTO pokedex (user_id, pokemon_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $userId, $pokemonId);
    return $stmt->execute();
    }



    public static function getPokedexByUserId($userId) {
        $db = Connection::connect();
        $stmt = $db->prepare("SELECT p.pokemon_id, p.name, p.type, p.photo, p.created_by 
                              FROM pokemon p 
                              JOIN pokedex pk ON p.pokemon_id = pk.pokemon_id 
                              WHERE pk.user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $pokemons = [];
        while ($row = $result->fetch_assoc()) {
            $pokemons[] = new Pokemon($row['pokemon_id'], $row['name'], $row['type'], $row['photo'], $row['created_by']);
        }
        return $pokemons;
    }

   
}