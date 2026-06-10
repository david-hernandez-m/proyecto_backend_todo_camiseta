<?php

require_once __DIR__ . '/../config/database.php';

class Oferta
{
    public static function findByClienteAndCamiseta(int $clienteId, int $camisetaId): ?array
    {
        $db = Database::connect();

        $sql = "SELECT * FROM ofertas 
                WHERE cliente_id = :cliente_id 
                AND camiseta_id = :camiseta_id
                LIMIT 1";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'cliente_id' => $clienteId,
            'camiseta_id' => $camisetaId
        ]);

        $oferta = $stmt->fetch();

        return $oferta ?: null;
    }

    public static function camisetasConPrecioPorCliente(int $clienteId): array
    {
        $db = Database::connect();

        $sql = "SELECT 
                    c.id,
                    c.titulo,
                    c.club,
                    c.pais,
                    c.tipo,
                    c.color,
                    c.precio AS precio_base,
                    c.detalles,
                    c.sku,
                    cl.nombre_comercial AS cliente,
                    cl.categoria,
                    o.precio_oferta,
                    CASE 
                        WHEN cl.categoria = 'Preferencial' AND o.precio_oferta IS NOT NULL 
                            THEN o.precio_oferta
                        ELSE c.precio
                    END AS precio_final
                FROM camisetas c
                CROSS JOIN clientes cl
                LEFT JOIN ofertas o 
                    ON o.camiseta_id = c.id 
                    AND o.cliente_id = cl.id
                WHERE cl.id = :cliente_id
                ORDER BY c.id ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute(['cliente_id' => $clienteId]);

        return $stmt->fetchAll();
    }
}