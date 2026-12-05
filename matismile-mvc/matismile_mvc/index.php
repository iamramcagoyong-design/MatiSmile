<?php
// FRONT CONTROLLER: every page request comes through here.
// URL pattern: index.php?r=controller/action  (example: index.php?r=clinic/index)
define('BASE_PATH', __DIR__);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require BASE_PATH . '/config/app.php';
require BASE_PATH . '/app/core/helpers.php';
spl_autoload_register(function ($class) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});

[$c, $a] = array_pad(explode('/', trim($_GET['r'] ?? 'home/index', '/'), 2), 2, 'index');
$class = ucfirst(preg_replace('/[^a-z]/i', '', $c)) . 'Controller';
$action = preg_replace('/[^a-z]/i', '', $a) ?: 'index';

$ok = false;
if (class_exists($class)) {
    $ref = new ReflectionClass($class);
    if (!$ref->isAbstract() && $ref->hasMethod($action)) {
        $m = $ref->getMethod($action);
        $ok = $m->isPublic() && $m->getDeclaringClass()->getName() === $class;
    }
}
if (!$ok) { http_response_code(404); exit('Page not found.'); }
(new $class)->$action();
