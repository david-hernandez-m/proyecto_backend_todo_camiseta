<?php

require_once __DIR__ . '/../config/database.php';

class Cliente
{
    public static function all(): array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM clientes ORDER BY id DESC";
        $stmt = $db->query($sql);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM clientes WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $cliente = $stmt->fetch();

        return $cliente ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::connect();
        $db->beginTransaction();

        try {
            $sql = "INSERT INTO clientes
                    (nombre_comercial, rut, direccion, categoria, contacto_nombre, contacto_correo, porcentaje_oferta)
                    VALUES
                    (:nombre_comercial, :rut, :direccion, :categoria, :contacto_nombre, :contacto_correo, :porcentaje_oferta)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                'nombre_comercial' => $data['nombre_comercial'],
                'rut' => $data['rut'],
                'direccion' => $data['direccion'],
                'categoria' => $data['categoria'],
                'contacto_nombre' => $data['contacto_nombre'],
                'contacto_correo' => $data['contacto_correo'],
                'porcentaje_oferta' => $data['porcentaje_oferta'] ?? 0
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
            $sql = "UPDATE clientes SET
                        nombre_comercial = :nombre_comercial,
                        rut = :rut,
                        direccion = :direccion,
                        categoria = :categoria,
                        contacto_nombre = :contacto_nombre,
                        contacto_correo = :contacto_correo,
                        porcentaje_oferta = :porcentaje_oferta
                    WHERE id = :id";

            $stmt = $db->prepare($sql);
            $result = $stmt->execute([
                'id' => $id,
                'nombre_comercial' => $data['nombre_comercial'],
                'rut' => $data['rut'],
                'direccion' => $data['direccion'],
                'categoria' => $data['categoria'],
                'contacto_nombre' => $data['contacto_nombre'],
                'contacto_correo' => $data['contacto_correo'],
                'porcentaje_oferta' => $data['porcentaje_oferta'] ?? 0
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
            $sql = "DELETE FROM clientes WHERE id = :id";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute(['id' => $id]);

            $db->commit();

            return $result;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function rutExists(string $rut, ?int $excludeId = null): bool
    {
        $db = Database::connect();

        if ($excludeId) {
            $sql = "SELECT id FROM clientes WHERE rut = :rut AND id != :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'rut' => $rut,
                'id' => $excludeId
            ]);
        } else {
            $sql = "SELECT id FROM clientes WHERE rut = :rut";
            $stmt = $db->prepare($sql);
            $stmt->execute(['rut' => $rut]);
        }

        return $stmt->fetch() ? true : false;
    }

    public static function hasOfertas(int $clienteId): bool
    {
        $db = Database::connect();

        $sql = "SELECT id FROM ofertas WHERE cliente_id = :cliente_id LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute(['cliente_id' => $clienteId]);

        return $stmt->fetch() ? true : false;
    }
}