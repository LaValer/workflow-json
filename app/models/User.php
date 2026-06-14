<?php

require_once __DIR__ . '/../../config/JsonDatabase.php';

class User
{
    public function login(string $usuario, string $password): ?array
    {
        $user = JsonDatabase::findUser($usuario);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }
}
