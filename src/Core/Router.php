<?php
declare(strict_types=1);
namespace App\Core;
final class Router {
 private array $routes=[];
 public function get(string $path, array $handler): void {$this->routes['GET'][$path]=$handler;}
 public function post(string $path, array $handler): void {$this->routes['POST'][$path]=$handler;}
 public function dispatch(string $method,string $path): void {
  $handler=$this->routes[strtoupper($method)][$path]??null;
  if (!$handler) { if(isset($this->routes['GET'][$path])) {http_response_code(405); echo 'Method Not Allowed'; return;} http_response_code(404); (new \App\Controllers\ErrorController())->notFound(); return; }
  try { [$class,$action]=$handler; $controller=new $class(); $controller->$action(); }
  catch (\Throwable $e) { error_log((string)$e); http_response_code(500); echo 'Внутренняя ошибка приложения.'; }
 }
}
