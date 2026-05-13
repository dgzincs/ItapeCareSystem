<?php

namespace App\Models;

class UserModel extends Model
{
    protected $table = 'users';

    public static function findByEmail(string $email): ?object
    {
        return static::where('email', $email)->first();
    }

    public static function verify(string $email, string $password): object|false
    {
        $user = static::findByEmail($email);

        if (!$user) return false;

        return password_verify($password, $user->password) ? $user : false;
    }
}
