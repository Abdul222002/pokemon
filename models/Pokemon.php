<?php

class Pokemon {
  private $id;
  private $name;
  private $type;
  private $photo;
  private $created_by;

  public function __construct($id, $name, $type, $photo, $created_by) {
    $this->id = $id;
    $this->name = $name;
    $this->type = $type;
    $this->photo = $photo;
    $this->created_by = $created_by;
  }

  public function getId() {
    return $this->id;
  }

  public function getName() {
    return $this->name;
  }

  public function getPhoto() {
    return $this->photo;
  }

  public function getType() {
    return $this->type;
  }
  

  public function getCreatedBy() {
    return $this->created_by;
  }

  public function setPhoto($photo) {
    $this->photo = $photo;
  }


}
?>