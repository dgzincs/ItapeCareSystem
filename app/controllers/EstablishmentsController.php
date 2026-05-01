<?php

namespace App\Controllers;

class EstablishmentsController extends Controller
{
    public static function all()
    {
        return db()->select("SELECT * FROM estabelecimentos");
    }

    public static function find($id)
    {
        return db()->select(
            "SELECT * FROM estabelecimentos WHERE id = ?",
            [$id]
        )[0] ?? null;
    }

    public static function create($data)
    {
        return db()->insert("estabelecimentos", $data);
    }

    public static function withRelations($id)
    {
        return [
            "estabelecimento" => self::find($id),
            "profissionais" => db()->select("SELECT * FROM profissionais WHERE estabelecimento_id = ?", [$id]),
            "atendimentos" => db()->select("SELECT * FROM atendimentos WHERE estabelecimento_id = ?", [$id]),
            "instalacoes" => db()->select("SELECT * FROM instalacoes WHERE estabelecimento_id = ?", [$id]),
        ];
    }

    
}
