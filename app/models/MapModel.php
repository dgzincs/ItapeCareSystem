<?php

namespace App\Models;

class MapModel extends Model
{
     /**
     * 🔹 Buscar todos os focos
     */
    public static function all()
    {
        return db()->select("SELECT * FROM focos");
    }

    /**
     * 🔹 Buscar focos por tipo (Dengue, COVID, etc)
     */
    public static function byType($tipo)
    {
        return db()->select(
            "SELECT * FROM focos WHERE tipo = ?",
            [$tipo]
        );
    }

    /**
     * 🔹 Buscar focos por período
     */
    public static function byDateRange($start, $end)
    {
        return db()->select(
            "SELECT * FROM focos WHERE data BETWEEN ? AND ?",
            [$start, $end]
        );
    }

    /**
     * 🔹 Buscar focos próximos (pra futuro uso com raio)
     */
    public static function byLocation($lat, $lng, $radius = 5)
    {
        return db()->select(
            "SELECT *,
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )) AS distance
            FROM focos
            HAVING distance < ?
            ORDER BY distance",
            [$lat, $lng, $lat, $radius]
        );
    }

    /**
     * 🔹 Criar novo foco
     */
    public static function create($data)
    {
        return db()->insert("focos", [
            "latitude" => $data["latitude"],
            "longitude" => $data["longitude"],
            "tipo" => $data["tipo"],
            "data" => $data["data"] ?? date("Y-m-d H:i:s")
        ]);
    }

    /**
     * 🔹 Atualizar foco
     */
    public static function update($id, $data)
    {
        return db()->update("focos", $data, [
            "id" => $id
        ]);
    }

    /**
     * 🔹 Deletar foco
     */
    public static function delete($id)
    {
        return db()->delete("focos", [
            "id" => $id
        ]);
    }

    /**
     * 🔹 Contagem por tipo (pra dashboard)
     */
    public static function countByType()
    {
        return db()->select("
            SELECT tipo, COUNT(*) as total
            FROM focos
            GROUP BY tipo
        ");
    }

    /**
     * 🔹 Últimos focos (recentes)
     */
    public static function latest($limit = 10)
    {
        return db()->select(
            "SELECT * FROM focos ORDER BY data DESC LIMIT ?",
            [$limit]
        );
    }
}
