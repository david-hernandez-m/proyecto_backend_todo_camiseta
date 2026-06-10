<?php

require_once __DIR__ . '/../models/Talla.php';

class TallaController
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
        if (!isset($data['nombre']) || trim((string)$data['nombre']) === '') {
            return "El campo nombre es obligatorio";
        }

        return null;
    }

    public static function index(): void
    {
        self::response([
            'success' => true,
            'data' => Talla::all()
        ]);
    }

    public static function show(int $id): void
    {
        $talla = Talla::find($id);

        if (!$talla) {
            self::response([
                'success' => false,
                'error' => 'Talla no encontrada'
            ], 404);
            return;
        }

        self::response([
            'success' => true,
            'data' => $talla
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

        if (Talla::nombreExists($data['nombre'])) {
            self::response([
                'success' => false,
                'error' => 'La talla ya existe'
            ], 409);
            return;
        }

        try {
            $id = Talla::create($data);

            self::response([
                'success' => true,
                'message' => 'Talla creada correctamente',
                'data' => Talla::find($id)
            ], 201);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al crear talla',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function update(int $id): void
    {
        $talla = Talla::find($id);

        if (!$talla) {
            self::response([
                'success' => false,
                'error' => 'Talla no encontrada'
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

        if (Talla::nombreExists($data['nombre'], $id)) {
            self::response([
                'success' => false,
                'error' => 'La talla ya está registrada con otro ID'
            ], 409);
            return;
        }

        try {
            Talla::update($id, $data);

            self::response([
                'success' => true,
                'message' => 'Talla actualizada correctamente',
                'data' => Talla::find($id)
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al actualizar talla',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function destroy(int $id): void
    {
        $talla = Talla::find($id);

        if (!$talla) {
            self::response([
                'success' => false,
                'error' => 'Talla no encontrada'
            ], 404);
            return;
        }

        if (Talla::isUsed($id)) {
            self::response([
                'success' => false,
                'error' => 'No se puede eliminar la talla porque está asociada a una o más camisetas'
            ], 409);
            return;
        }

        try {
            Talla::delete($id);

            self::response([
                'success' => true,
                'message' => 'Talla eliminada correctamente'
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al eliminar talla',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}