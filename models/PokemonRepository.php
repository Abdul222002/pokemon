<?php

class PokemonRepository {

    public static function getAllPokemons(){
        $db = Connection::connect();
        $pokemons = [];
        $result = $db->query("SELECT * FROM pokemon");
        while($row = $result->fetch_assoc()){
            $pokemons[] = new Pokemon(
                $row['pokemon_id'], 
                $row['name'], 
                $row['type'], 
                $row['photo'], 
                $row['created_by']
            );
        }
        return $pokemons;
    }

    public static function getPokemonById($id){
        $db = Connection::connect();
        $stmt = $db->prepare("SELECT * FROM pokemon WHERE pokemon_id = ?");
        if (!$stmt) {
            error_log('DB prepare error: ' . $db->error);
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($row = $result->fetch_assoc()){
            return new Pokemon(
                $row['pokemon_id'], 
                $row['name'], 
                $row['type'], 
                $row['photo'], 
                $row['created_by']
            );
        }
        return null;
    }

    public static function addPokemon($name, $type, $photo, $created_by){
        $db = Connection::connect();
        // Mejor usar SELECT para evitar cargar todos los Pokémon
        $stmtCheck = $db->prepare("SELECT pokemon_id FROM pokemon WHERE name = ?");
        $stmtCheck->bind_param('s', $name);
        $stmtCheck->execute();
        $stmtCheck->store_result();
        if($stmtCheck->num_rows > 0){
            return false; // Ya existe
        }

        $stmt = $db->prepare("INSERT INTO pokemon (name, type, photo, created_by) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            error_log('DB prepare error: ' . $db->error);
            return false;
        }
        $stmt->bind_param('sssi', $name, $type, $photo, $created_by);
        if($stmt->execute()){
            return $db->insert_id;
        } else {
            return false;
        }
    }

    public static function deletePokemon($id){
        $db = Connection::connect();
        $stmt = $db->prepare("DELETE FROM pokemon WHERE pokemon_id = ?");
        if (!$stmt) {
            error_log('DB prepare error: ' . $db->error);
            return false;
        }
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public static function getPokemonsCountByUser(){
    $db = Connection::connect();
    $stmt = $db->prepare(
        "SELECT u.username, COUNT(p.pokemon_id) as pokemon_count
         FROM pokemon p
         JOIN users u ON u.id = p.created_by
         GROUP BY u.id"
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $counts = [];
    while($row = $result->fetch_assoc()){
        $counts[] = [
            'username' => $row['username'],
            'pokemon_count' => $row['pokemon_count']
        ];
    }
    return $counts;
    }

    public static function getTopPokemonCreator($limit = 1){
        $db = Connection::connect();
        $stmt = $db->prepare(
            "SELECT u.username, COUNT(p.pokemon_id) as pokemon_count
             FROM pokemon p
             JOIN users u ON u.id = p.created_by
             GROUP BY u.id
             ORDER BY pokemon_count DESC
             LIMIT ?"
        );
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $topCreators = [];
        while($row = $result->fetch_assoc()){
            $topCreators[] = [
                'username' => $row['username'],
                'pokemon_count' => $row['pokemon_count']
            ];
        }
        return $topCreators;
    }

}

?>