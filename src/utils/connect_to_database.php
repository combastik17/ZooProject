<?php

function connectToDatabase(){
    $databaseName = 'ZooProjDB';
    $host = 'mysql';
    $password = '123';
    $port = 3306;
    $username = 'root';
    $dsn = "mysql:host={$host};port={$port};dbname={$databaseName};charset=utf8mb4";
    return new PDO($dsn, $username, $password);
}