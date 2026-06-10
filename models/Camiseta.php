<?php

require_once __DIR__ . '/../config/database.php';

class Camiseta
{
    public static function all(): array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM camisetas ORDER BY id DESC";
        $stmt = $db->query($sql);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM camisetas WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $camiseta = $stmt->fetch();

        return $camiseta ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::connect();
        $db->beginTransaction();

        try {
            $sql = "INSERT INTO camisetas
                    (titulo, club, pais, tipo, color, precio, detalles, sku)
                    VALUES
                    (:titulo, :club, :pais, :tipo, :color, :precio, :detalles, :sku)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                'titulo' => $data['titulo'],
                'club' => $data['club'],
                'pais' => $data['pais'],
                'tipo' => $data['tipo'],
                'color' => $data['color'],
                'precio' => $data['precio'],
                'detalles' => $data['detalles'] ?? null,
                'sku' => $data['sku']
            ]);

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
            $sql = "UPDATE camisetas SET
                        titulo = :titulo,
                        club = :club,
                        pais = :pais,
                        tipo = :tipo,
                        color = :color,
                        precio = :precio,
                        detalles = :detalles,
                        sku = :sku
                    WHERE id = :id";

            $stmt = $db->prepare($sql);
            $result = $stmt->execute([
                'id' => $id,
                'titulo' => $data['titulo'],
                'club' => $data['club'],
                'pais' => $data['pais'],
                'tipo' => $data['tipo'],
                'color' => $data['color'],
                'precio' => $data['precio'],
                'detalles' => $data['detalles'] ?? null,
                'sku' => $data['sku']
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
            $sql = "DELETE FROM camisetas WHERE id = :id";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute(['id' => $id]);

            $db->commit();

            return $result;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $db = Database::connect();

        if ($excludeId) {
            $sql = "SELECT id FROM camisetas WHERE sku = :sku AND id != :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'sku' => $sku,
                'id' => $excludeId
            ]);
        } else {
            $sql = "SELECT id FROM camisetas WHERE sku = :sku";
            $stmt = $db->prepare($sql);
            $stmt->execute(['sku' => $sku]);
        }

        return $stmt->fetch() ? true : false;
    }

    public static function getTallas(int $camisetaId): array
    {
        $db = Database::connect();

        $sql = "SELECT 
                    t.id,
                    t.nombre,
                    ct.stock
                FROM camiseta_tallas ct
                INNER JOIN tallas t ON t.id = ct.talla_id
                WHERE ct.camiseta_id = :camiseta_id
                ORDER BY t.id ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute(['camiseta_id' => $camisetaId]);

        return $stmt->fetchAll();
    }

    public static function hasStock(int $id): bool
    {
        $db = Database::connect();

        $sql = "SELECT id FROM camiseta_tallas WHERE camiseta_id = :id AND stock > 0 LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ? true : false;
    }

    public static function assignTalla(int $camisetaId, int $tallaId, int $stock): bool
    {
        $db = Database::connect();

        $sql = "INSERT INTO camiseta_tallas (camiseta_id, talla_id, stock)
                VALUES (:camiseta_id, :talla_id, :stock)
                ON DUPLICATE KEY UPDATE stock = :stock_update";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            'camiseta_id' => $camisetaId,
            'talla_id' => $tallaId,
            'stock' => $stock,
            'stock_update' => $stock
        ]);
    }

    public static function removeTalla(int $camisetaId, int $tallaId): bool
    {
        $db = Database::connect();

        $sql = "DELETE FROM camiseta_tallas 
                WHERE camiseta_id = :camiseta_id 
                AND talla_id = :talla_id";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            'camiseta_id' => $camisetaId,
            'talla_id' => $tallaId
        ]);
    }
}