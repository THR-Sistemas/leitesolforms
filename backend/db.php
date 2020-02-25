<?php

phpinfo();
// function connect() {
//     $pdo = new \PDO("sqlite:" . "forms.db");

//     return $pdo;
// }

// function createUsersTable($pdo) {
//     $command = "CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, name TEXT NOT NULL, password TEXT NOT NULL)";

//     $pdo->exec($command);
// }

// function getUsers($pdo) {
//     $query = $pdo->query('SELECT id, name FROM users');
//     $users = [];

//     while ($row = $query->fetch(\PDO::FETCH_ASSOC)) {
//         $users[] = [
//             'id' => $row['id'],
//             'name' => $row['name']
//         ];
//     }

//     return $projects;
// }