<?php

class Router {
  public static function handle($controller, $method) {
    require "../app/controllers/{$controller}.php";
    $instance = new $controller;
    $instance->$method();
  }
}
