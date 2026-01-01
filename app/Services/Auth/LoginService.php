<?php

namespace App\Services\Auth;

use PDO;

final class LoginService
{
    public function __construct(private PDO $db) {}

    public function attempt(string $username, string $password): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id, password_hash FROM users WHERE username = :username'
        );

        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password_hash']);
    }
}
