<?php

require_once __DIR__ . '/../models/Camiseta.php';
require_once __DIR__ . '/../models/Talla.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Oferta.php';

class CamisetaController
{
    private static function jsonInput(): array
    {
        $input = json_decode(file_get_contents('php://input'), true);
        return is_array($input) ? $input : [];
    }

    private static function response(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    private static function validate(array $data): ?string
    {
        $required = ['titulo', 'club', 'pais', 'tipo', 'color', 'precio', 'sku'];

        foreach ($required as $field) {
            if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
                return "El campo {$field} es obligatorio";
            }
        }

        if (!is_numeric($data['precio']) || $data['precio'] <= 0) {
            return "El precio debe ser un número mayor a 0";
        }

        return null;
    }

    public static function index(): void
    {
        $camisetas = Camiseta::all();

        self::response([
            'success' => true,
            'data' => $camisetas
        ]);
    }

    public static function show(int $id): void
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        $camiseta['tallas'] = Camiseta::getTallas($id);

        if (isset($_GET['cliente_id']) && is_numeric($_GET['cliente_id'])) {
            $clienteId = (int)$_GET['cliente_id'];
            $cliente = Cliente::find($clienteId);

            if (!$cliente) {
                self::response([
                    'success' => false,
                    'error' => 'Cliente no encontrado'
                ], 404);
                return;
            }

            $oferta = Oferta::findByClienteAndCamiseta($clienteId, $id);
            $precioOferta = $oferta ? (float)$oferta['precio_oferta'] : null;

            $camiseta['precio_oferta'] = $precioOferta;
            $camiseta['categoria_cliente'] = $cliente['categoria'];
            $camiseta['precio_final'] = ($cliente['categoria'] === 'Preferencial' && $precioOferta !== null)
                ? $precioOferta
                : (float)$camiseta['precio'];
        }

        self::response([
            'success' => true,
            'data' => $camiseta
        ]);
    }

    public static function store(): void
    {
        $data = self::jsonInput();

        $error = self::validate($data);
        if ($error) {
            self::response([
                'success' => false,
                'error' => $error
            ], 400);
            return;
        }

        if (Camiseta::skuExists($data['sku'])) {
            self::response([
                'success' => false,
                'error' => 'El SKU ya existe'
            ], 409);
            return;
        }

        try {
            $id = Camiseta::create($data);
            $camiseta = Camiseta::find($id);

            self::response([
                'success' => true,
                'message' => 'Camiseta creada correctamente',
                'data' => $camiseta
            ], 201);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al crear camiseta',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function update(int $id): void
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        $data = self::jsonInput();

        $error = self::validate($data);
        if ($error) {
            self::response([
                'success' => false,
                'error' => $error
            ], 400);
            return;
        }

        if (Camiseta::skuExists($data['sku'], $id)) {
            self::response([
                'success' => false,
                'error' => 'El SKU ya está asociado a otra camiseta'
            ], 409);
            return;
        }

        try {
            Camiseta::update($id, $data);

            self::response([
                'success' => true,
                'message' => 'Camiseta actualizada correctamente',
                'data' => Camiseta::find($id)
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al actualizar camiseta',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function destroy(int $id): void
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        if (Camiseta::hasStock($id)) {
            self::response([
                'success' => false,
                'error' => 'No se puede eliminar la camiseta porque tiene stock disponible en alguna talla'
            ], 409);
            return;
        }

        try {
            Camiseta::delete($id);

            self::response([
                'success' => true,
                'message' => 'Camiseta eliminada correctamente'
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al eliminar camiseta',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function tallas(int $id): void
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        self::response([
            'success' => true,
            'camiseta_id' => $id,
            'data' => Camiseta::getTallas($id)
        ]);
    }

    public static function asignarTalla(int $id): void
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        $data = self::jsonInput();

        if (!isset($data['talla_id']) || !isset($data['stock'])) {
            self::response([
                'success' => false,
                'error' => 'Los campos talla_id y stock son obligatorios'
            ], 400);
            return;
        }

        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            self::response([
                'success' => false,
                'error' => 'El stock debe ser un número mayor o igual a 0'
            ], 400);
            return;
        }

        $talla = Talla::find((int)$data['talla_id']);

        if (!$talla) {
            self::response([
                'success' => false,
                'error' => 'Talla no encontrada'
            ], 404);
            return;
        }

        try {
            Camiseta::assignTalla($id, (int)$data['talla_id'], (int)$data['stock']);

            self::response([
                'success' => true,
                'message' => 'Talla asignada correctamente a la camiseta',
                'camiseta_id' => $id,
                'talla_id' => (int)$data['talla_id'],
                'stock' => (int)$data['stock']
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al asignar talla',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function quitarTalla(int $camisetaId, int $tallaId): void
    {
        $camiseta = Camiseta::find($camisetaId);

        if (!$camiseta) {
            self::response([
                'success' => false,
                'error' => 'Camiseta no encontrada'
            ], 404);
            return;
        }

        $talla = Talla::find($tallaId);

        if (!$talla) {
            self::response([
                'success' => false,
                'error' => 'Talla no encontrada'
            ], 404);
            return;
        }

        Camiseta::removeTalla($camisetaId, $tallaId);

        self::response([
            'success' => true,
            'message' => 'Talla quitada correctamente de la camiseta'
        ]);
    }
}