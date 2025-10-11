<?php

$server = 'mysql';
$username = 'student';
$password = 'student';

$schema = 'news';
$pdo = new PDO('mysql:host=' . $server . ';dbname=' . $schema . ';charset=utf8', $username, $password);

?>