<?php

class Database {
  private $pdo;
  public function __construct($config) {
    $dsn = "mysql:host={$config['host']};dbname={$config['name']}";
    $this->pdo = new PDO($dsn, $config['user'], $config['pass']);
    $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  }
  public function query($sql, $params = []) {
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
  }
}
