<?php
session_start();
require '../src/database.php';
require '../src/functions.php';
require '../classes/databaseTable.php';
require '../classes/publicController.php';
require '../classes/adminController.php';

$articleTable = new databaseTable($pdo, 'article', 'id');

$categoryTable = new databaseTable($pdo, 'category', 'id');

$contactTable = new databaseTable($pdo, 'contact', 'id');

$staffTable = new databaseTable($pdo, 'staff', 'id');

$userTable = new databaseTable($pdo, 'user', 'id');

$commentTable = new databaseTable($pdo, 'user_comments', 'id');

$controllers = [];
$controllers['admin'] = new adminController($articleTable, $categoryTable, $contactTable, $staffTable);
$controllers['public'] = new publicController($articleTable, $categoryTable,$contactTable, $staffTable, $userTable,$commentTable);

$route = ltrim(explode('?', $_SERVER['REQUEST_URI'])[0], '/');
if ($route == '') {
    $page = $controllers['public']->home();
    $template = 'publicTemplate';
} 
elseif ($route == 'admin/') {
    $page = $controllers['admin']->home();
    $template = 'adminTemplate';
}
else {
    if (str_contains($_SERVER['REQUEST_URI'] , '/admin')) {
        $template = 'adminTemplate';
    }
    else {
        $template = 'publicTemplate';
    }
    list($controllerName, $functionName) = explode('/', $route);
    $controller = $controllers[$controllerName];
    $functionName = explode('&', $functionName)[0];
    $page = $controller->$functionName();
}
$title = $page['title'];


if($template === 'publicTemplate'){
$sidebar = $page['sidebar'];
}
$content = $page['content'];

$content .= loadTemplate($page['templateName'], $page['templateVars']);

$categories = $pdo ->prepare('SELECT * FROM category');
$categories->execute();

require '../'.$template.'/layout.html.php';


