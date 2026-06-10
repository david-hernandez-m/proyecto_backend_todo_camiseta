<?php

require_once __DIR__ . '/../models/Cliente.php';

class ClienteController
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
        $required = [
            'nombre_comercial',
            'rut',
            'direccion',
            'categoria',
            'contacto_nombre',
            'contacto_correo'
        ];

        foreach ($required as $field) {
            if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
                return "El campo {$field} es obligatorio";
            }
        }

        if (!in_array($data['categoria'], ['Regular', 'Preferencial'])) {
            return "La categoría debe ser Regular o Preferencial";
        }

        if (!filter_var($data['contacto_correo'], FILTER_VALIDATE_EMAIL)) {
            return "El correo de contacto no tiene un formato válido";
        }

        if (isset($data['porcentaje_oferta']) && (!is_numeric($data['porcentaje_oferta']) || $data['porcentaje_oferta'] < 0)) {
            return "El porcentaje de oferta debe ser un número mayor o igual a 0";
        }

        return null;
    }

    public static function index(): void
    {
        self::response([
            'success' => true,
            'data' => Cliente::all()
        ]);
    }

    public static function show(int $id): void
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            self::response([
                'success' => false,
                'error' => 'Cliente no encontrado'
            ], 404);
            return;
        }

        self::response([
            'success' => true,
            'data' => $cliente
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

        if (Cliente::rutExists($data['rut'])) {
            self::response([
                'success' => false,
                'error' => 'El RUT o ID comercial ya existe'
            ], 409);
            return;
        }

        try {
            $id = Cliente::create($data);

            self::response([
                'success' => true,
                'message' => 'Cliente creado correctamente',
                'data' => Cliente::find($id)
            ], 201);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al crear cliente',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function update(int $id): void
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            self::response([
                'success' => false,
                'error' => 'Cliente no encontrado'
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

        if (Cliente::rutExists($data['rut'], $id)) {
            self::response([
                'success' => false,
                'error' => 'El RUT o ID comercial ya está asociado a otro cliente'
            ], 409);
            return;
        }

        try {
            Cliente::update($id, $data);

            self::response([
                'success' => true,
                'message' => 'Cliente actualizado correctamente',
                'data' => Cliente::find($id)
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al actualizar cliente',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public static function destroy(int $id): void
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            self::response([
                'success' => false,
                'error' => 'Cliente no encontrado'
            ], 404);
            return;
        }

        if (Cliente::hasOfertas($id)) {
            self::response([
                'success' => false,
                'error' => 'No se puede eliminar el cliente porque tiene ofertas asociadas a camisetas'
            ], 409);
            return;
        }

        try {
            Cliente::delete($id);

            self::response([
                'success' => true,
                'message' => 'Cliente eliminado correctamente'
            ]);
        } catch (Exception $e) {
            self::response([
                'success' => false,
                'error' => 'Error al eliminar cliente',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}