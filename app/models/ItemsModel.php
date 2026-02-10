<?php

class ItemsModel {
  private $db;

  public function __construct($db) {
    $this->db = $db;
  }

  public function all() {
    return $this->db->query("SELECT * FROM items")->fetchAll(PDO::FETCH_ASSOC);
  }

  public function create($data) {
    $sql = "INSERT INTO items (name, price) VALUES (:name, :price)";
    $this->db->query($sql, $data);
  }

  public function delete($id) {
    $this->db->query(
      "DELETE FROM items WHERE id = :id",
      ['id' => $id]
    );
  }

  public function update($data) {
    $this->db->query(
      "UPDATE items SET name = :name, price = :price WHERE id = :id",
      $data
    );
  }

}
