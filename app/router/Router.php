<?php
// namespace App\router;

// class Router {
//     private array $routes = [];

//     public function add(string $path, callable $handler): void {
//         $this->routes[$path] = $handler;
//     }

//     public function dispatch(string $path) {
//         if (isset($this->routes[$path])) {
//             call_user_func($this->routes[$path]);
//         } else {
//              http_response_code(404);
//             echo "<h1>404 - Page not found</h1>";
//         }
//     }
// }
