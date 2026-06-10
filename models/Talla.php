<?php

require_once __DIR__ . '/../config/database.php';

class Talla
{
    public static function all(): array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM tallas ORDER BY id ASC";
        $stmt = $db->query($sql);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM tallas WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $talla = $stmt->fetch();

        return $talla ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::connect();
        $db->beginTransaction();

        try {
            $sql = "INSERT INTO tallas (nombre) VALUES (:nombre)";
            $stmt = $db->prepare($sql);
            $stmt->execute(['nombre' => $data['nombre']]);

            $id = (int)$db->lastInsertId();
            $db->commit();

            return $id;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();
        $db->beginTransaction();

        try {
            $sql = "UPDATE tallas SET nombre = :nombre WHERE id = :id";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([
                'id' => $id,
                'nombre' => $data['nombre']
            ]);

            $db->commit();

            return $result;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();
        $db->beginTransaction();

        try {
            $sql = "DELETE FROM tallas WHERE id = :id";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute(['id' => $id]);

            $db->commit();

            return $result;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function nombreExists(string $nombre, ?int $excludeId = null): bool
    {
        $db = Database::connect();

        if ($excludeId) {
            $sql = "SELECT id FROM tallas WHERE nombre = :nombre AND id != :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'nombre' => $nombre,
                'id' => $excludeId
            ]);
        } else {
            $sql = "SELECT id FROM tallas WHERE nombre = :nombre";
            $stmt = $db->prepare($sql);
            $stmt->execute(['nombre' => $nombre]);
        }

        return $stmt->fetch() ? true : false;
    }

    public static function isUsed(int $id): bool
    {
        $db = Database::connect();

        $sql = "SELECT id FROM camiseta_tallas WHERE talla_id = :id LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ? true : false;
    }
}