<?php

require_once __DIR__ . '/config/config.php';


spl_autoload_register(function($class){
    if (file_exists(__DIR__.'/controllers/'.$class.'.php')) {
        require_once __DIR__.'/controllers/'.$class.'.php';
    } elseif (file_exists(__DIR__.'/models/'.$class.'.php')) {
        require_once __DIR__.'/models/'.$class.'.php';
    }
});


$controller = isset($_GET['controller']) ? ucfirst($_GET['controller']).'Controller' : 'CostumbreController';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if (class_exists($controller)) {
    $c = new $controller();
    if (method_exists($c, $action)) {
        $c->$action();
    } else {
        echo "Action not found";
    }
} else {
    echo "Controller not found";
}
?>