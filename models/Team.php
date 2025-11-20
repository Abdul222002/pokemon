<?php

use PgSql\Lob;

class Team{

    private $id;
    private $name;
    private $created_by;
    private $pokemons = [];

    public function __construct($id, $name, $created_by){
        $this->id = $id;
        $this->name = $name;
        $this->created_by = $created_by;
        $this->pokemons = TeamRepository::getPokemonsByTeamId($this->id);
    }

    public function getId(){
        return $this->id;
    }

    public function getName(){
        return $this->name;
    }

    public function getCreatedBy(){
        return LoginRepository::getUserById($this->created_by);
    }
    public function getPokemons(){
        return $this->pokemons;
    }
}

?>