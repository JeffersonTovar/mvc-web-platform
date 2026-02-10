<?php

require '../core/Router.php';
require '../core/Controller.php';
require '../core/Database.php';

$config = require '../config/config.php';

$route = $_GET['route'] ?? 'items/index';

[$controller, $method] = explode('/', $route);

Router::handle(
  ucfirst($controller).'Controller',
  $method
);
