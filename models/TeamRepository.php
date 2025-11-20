<?php
class TeamRepository {

    // Devuelve el primer equipo del usuario
    public static function getTeamByUserId($userId){
        $conn = Connection::connect();
        $stmt = $conn->prepare("SELECT * FROM teams WHERE user_id = ? LIMIT 1");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $team = null;
        if($row = $result->fetch_assoc()){
            $team = new Team($row['team_id'], $row['user_id'], $row['name']);
        }
        $stmt->close();
        $conn->close();
        return $team;
    }

    // Crear un nuevo equipo
    public static function addTeam($userId, $teamName){
        $conn = Connection::connect();
        $stmt = $conn->prepare("INSERT INTO teams (user_id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $teamName);
        $stmt->execute();
        $teamId = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return $teamId;
    }

    // Añadir un Pokémon al equipo
    public static function addPokemonToTeam($teamId, $pokemonId){
        $conn = Connection::connect();
        $stmt = $conn->prepare("INSERT INTO team_pokemon (team_id, pokemon_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $teamId, $pokemonId);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }

    // Obtener Pokémon del equipo
    public static function getPokemonsByTeamId($teamId){
        $conn = Connection::connect();
        $stmt = $conn->prepare("SELECT p.* FROM pokemon p 
                                JOIN team_pokemon tp ON p.pokemon_id = tp.pokemon_id 
                                WHERE tp.team_id = ?");
        $stmt->bind_param("i", $teamId);
        $stmt->execute();
        $result = $stmt->get_result();
        $pokemons = [];
        while($row = $result->fetch_assoc()){
            $pokemons[] = new Pokemon($row['pokemon_id'], $row['name'], $row['type'], $row['photo'], $row['created_by']);
        }
        $stmt->close();
        $conn->close();
        return $pokemons;
    }

    // Obtener equipo por ID
    public static function getTeamById($teamId){
        $conn = Connection::connect();
        $stmt = $conn->prepare("SELECT * FROM teams WHERE team_id = ?");
        $stmt->bind_param("i", $teamId);
        $stmt->execute();
        $result = $stmt->get_result();
        $team = null;
        if($row = $result->fetch_assoc()){
            $team = new Team($row['team_id'], $row['user_id'], $row['name']);
        }
        $stmt->close();
        $conn->close();
        return $team;
    }


    public static function getTeamsByUserId($userId){
        $conn = Connection::connect();
        $stmt = $conn->prepare("SELECT * FROM teams WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $teams = [];
        while($row = $result->fetch_assoc()){
            $teams[] = new Team($row['team_id'], $row['name'], $row['user_id']);
        }
        $stmt->close();
        $conn->close();
        return $teams;
    }

    public static function getTopTeamsCreators($limit = 5) {
        $conn = Connection::connect();
        $stmt = $conn->prepare("SELECT u.username, COUNT(t.team_id) AS team_count 
                                FROM users u 
                                JOIN teams t ON u.id = t.user_id 
                                GROUP BY u.id 
                                ORDER BY team_count DESC 
                                LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $topCreators = [];
        while($row = $result->fetch_assoc()){
            $topCreators[] = [  'username' => $row['username'], 
                                'team_count' => $row['team_count']];
        }
        $stmt->close();
        $conn->close();
        return $topCreators;
    }
}
