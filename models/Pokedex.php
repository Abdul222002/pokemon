<?php

    class Pokedex {

        private $userId;
        private $pokemonId;

        public function __construct($userId, $pokemonId) {
            $this->userId = $userId;
            $this->pokemonId = $pokemonId;
        }

        public function getUserId() {
            return LoginRepository::getUserById($this->userId);
        }   
        
        public function getPokemonId() {
            return PokemonRepository::getPokemonById($this->pokemonId);
        }
    
    }


?>