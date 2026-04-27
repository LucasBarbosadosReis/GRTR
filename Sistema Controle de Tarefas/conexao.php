<?php

$host     = "127.0.0.1";
$user     = "root";
$porta    = "3306";
$password = "123456";
$db       = "tarefas";

$pdo = new PDO(
    'mysql:host=' . $host . ';port=' . $porta . ';dbname=' . $db . ';charset=utf8',
    $user,
    $password
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
