<?php

require_once __DIR__ . '/../models/Camiseta.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Oferta.php';

class PrecioController
{
    private static function response(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public static function precioFinal(int $camisetaId): void
    {
        if (!isset($_GET['cliente_id']) || !is_numeric($_GET['cliente_id'])) {
            self::response([
                'success' => false,
                'error' => 'Debe enviar el parámetro cliente_id en la URL'
            ], 400);
            return;
        }

        $clienteId = (int)$_GET['cliente_id'];

        $camiseta = Camiseta::find($camisetaId);
        $cliente = Cliente::find($clienteId);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        if (!$cliente) {
            self::response([
                'success' => false,
                'error' => 'Cliente no encontrado'
            ], 404);
            return;
        }

        $oferta = Oferta::findByClienteAndCamiseta($clienteId, $camisetaId);

        $precioBase = (float)$camiseta['precio'];
        $precioOferta = $oferta ? (float)$oferta['precio_oferta'] : null;

        if ($cliente['categoria'] === 'Preferencial' && $precioOferta !== null) {
            $precioFinal = $precioOferta;
        } else {
            $precioFinal = $precioBase;
        }

        self::response([
            'success' => true,
            'data' => [
                'camiseta_id' => $camiseta['id'],
                'titulo' => $camiseta['titulo'],
                'club' => $camiseta['club'],
                'sku' => $camiseta['sku'],
                'cliente_id' => $cliente['id'],
                'cliente' => $cliente['nombre_comercial'],
                'categoria' => $cliente['categoria'],
                'precio_base' => $precioBase,
                'precio_oferta' => $precioOferta,
                'precio_final' => $precioFinal
            ]
        ]);
    }

    public static function camisetasPorCliente(int $clienteId): void
    {
        $cliente = Cliente::find($clienteId);

        if (!$cliente) {
            self::response([
                'success' => false,
                'error' => 'Cliente no encontrado'
            ], 404);
            return;
        }

        $camisetas = Oferta::camisetasConPrecioPorCliente($clienteId);

        self::response([
            'success' => true,
            'cliente' => [
                'id' => $cliente['id'],
                'nombre_comercial' => $cliente['nombre_comercial'],
                'categoria' => $cliente['categoria']
            ],
            'data' => $camisetas
        ]);
    }
}