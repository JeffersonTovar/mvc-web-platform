<?php
require_once '../app/models/ItemsModel.php';

class ItemsController extends Controller {

  public function index() {
    require '../app/views/items.php';
  }

  public function list() {
    $config = require '../config/config.php';
    $db = new Database($config['db']);
    $model = new ItemsModel($db);
    $this->json($model->all());
  }

  public function store() {
    if (empty($_POST['name']) || empty($_POST['price'])) {
      http_response_code(400);
      $this->json(['error' => 'Name and price are required']);
    }
    $config = require '../config/config.php';
    $db = new Database($config['db']);
    $model = new ItemsModel($db);
    $model->create([
      'name' => $_POST['name'],
      'price' => $_POST['price']
    ]);
    $this->json(['status' => 'created']);
  }

  public function delete() {
    if (empty($_POST['id'])) {
      http_response_code(400);
      $this->json(['error' => 'ID required']);
    }
    $config = require '../config/config.php';
    $db = new Database($config['db']);
    $model = new ItemsModel($db);
    $model->delete($_POST['id']);
    $this->json(['status' => 'deleted']);
  }

  public function update() {
    if (empty($_POST['id']) || empty($_POST['name']) || empty($_POST['price'])) {
      http_response_code(400);
      $this->json(['error' => 'All fields required']);
    }
    $config = require '../config/config.php';
    $db = new Database($config['db']);
    $model = new ItemsModel($db);
    $model->update([
      'id' => $_POST['id'],
      'name' => $_POST['name'],
      'price' => $_POST['price']
    ]);
    $this->json(['status' => 'updated']);
  }


}
