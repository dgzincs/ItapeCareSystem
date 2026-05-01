<?php

namespace App\Models;

class UserModel extends Model
{
    public static function create($data)
    {
        return db()->insert("usuarios", [
            "nome" => $data["nome"],
            "email" => $data["email"],
            "senha" => password_hash($data["senha"], PASSWORD_DEFAULT),
            "role" => $data["role"] ?? "citizen",
            "created_at" => date("Y-m-d H:i:s")
        ]);
    }

    public static function findByEmail($email)
    {
        return db()->select(
            "SELECT * FROM usuarios WHERE email = ? LIMIT 1",
            [$email]
        )[0] ?? null;
    }

    public static function verify($email, $senha)
    {
        $user = self::findByEmail($email);

        if (!$user) return false;

        return password_verify($senha, $user->senha) ? $user : false;
    }
}
