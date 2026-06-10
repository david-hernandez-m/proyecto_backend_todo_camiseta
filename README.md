# TodoCamisetas

## 1. Descripción del proyecto

Este proyecto corresponde al desarrollo de una API RESTful en PHP puro, sin frameworks, para la empresa TodoCamisetas, proveedor mayorista de camisetas de fútbol ubicado en Santiago, Chile.

La API permite gestionar el inventario de camisetas, clientes B2B, tallas disponibles y precios de oferta personalizados según el cliente que realiza la consulta.

El sistema fue desarrollado utilizando PHP puro, MySQL, Docker, Postman y Swagger.

---

## 2. Tecnologías utilizadas

- PHP 8.2
- MySQL 8.0
- Docker
- Docker Compose
- phpMyAdmin
- Swagger UI
- Postman
- VSCode
- PowerShell

---

## 3. Arquitectura del backend

El proyecto utiliza una arquitectura simple basada en separación de responsabilidades:

- `public/index.php`: punto de entrada de la API.
- `routes/api.php`: archivo encargado de recibir las solicitudes HTTP y dirigirlas al controlador correspondiente mediante expresiones regulares.
- `controllers/`: contiene la lógica de control para cada recurso.
- `models/`: contiene la lógica de acceso a datos y consultas SQL.
- `config/database.php`: gestiona la conexión con MySQL mediante PDO.
- `database/`: contiene los scripts SQL para crear y poblar la base de datos.
- `docs/swagger.yaml`: documentación OpenAPI/Swagger.
- `postman/`: colección Postman para probar los endpoints.

---

## 4. Estructura de directorios

```text
TodoCamisetas/
│
├── public/
│   └── index.php
│
├── config/
│   └── database.php
│
├── routes/
│   └── api.php
│
├── controllers/
│   ├── CamisetaController.php
│   ├── ClienteController.php
│   ├── TallaController.php
│   └── PrecioController.php
│
├── models/
│   ├── Camiseta.php
│   ├── Cliente.php
│   ├── Talla.php
│   └── Oferta.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── docs/
│   └── swagger.yaml
│
├── postman/
│   └── TodoCamisetas.postman_collection.json
│
├── Dockerfile
├── docker-compose.yml
└── README.md
```

---

## 5. Modelo de datos

La base de datos se llama:

```text
todocamisetas_db
```

### Tabla `clientes`

Almacena los clientes B2B de TodoCamisetas.

Campos principales:

- `id`
- `nombre_comercial`
- `rut`
- `direccion`
- `categoria`
- `contacto_nombre`
- `contacto_correo`
- `porcentaje_oferta`

### Tabla `camisetas`

Almacena los productos disponibles.

Campos principales:

- `id`
- `titulo`
- `club`
- `pais`
- `tipo`
- `color`
- `precio`
- `detalles`
- `sku`

### Tabla `tallas`

Almacena las tallas disponibles.

Campos principales:

- `id`
- `nombre`

### Tabla `camiseta_tallas`

Tabla intermedia para la relación muchos a muchos entre camisetas y tallas.

Además de relacionar una camiseta con una talla, esta tabla almacena el campo `stock`, que representa la cantidad disponible de esa camiseta en una talla específica.

Esto permite controlar el inventario real por talla, por ejemplo:

- Camiseta Selección Chilena talla S: 10 unidades.
- Camiseta Selección Chilena talla M: 15 unidades.
- Camiseta Selección Chilena talla L: 20 unidades.

Campos principales:

- `id`
- `camiseta_id`
- `talla_id`
- `stock`

### Tabla `ofertas`

Almacena precios especiales por cliente y camiseta.

Campos principales:

- `id`
- `cliente_id`
- `camiseta_id`
- `precio_oferta`

---

## 6. Relaciones del modelo de datos

```text
Clientes 1 ─── N Ofertas N ─── 1 Camisetas

Camisetas N ─── N Tallas
```

Explicación:

- Un cliente puede tener varias ofertas.
- Una camiseta puede tener ofertas diferentes según el cliente.
- Una camiseta puede estar disponible en varias tallas.
- Una talla puede estar asociada a varias camisetas.
- La tabla `camiseta_tallas` guarda además el stock por talla.
- La cantidad disponible no se guarda directamente en la tabla `camisetas`, porque una misma camiseta puede tener distintas cantidades según su talla. Por esta razón, el stock se almacena en la tabla `camiseta_tallas`.

---

## 7. Enrutamiento en PHP puro

El proyecto implementa rutas mediante expresiones regulares usando `preg_match`.

Ejemplo:

```php
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && preg_match('#^/api/camisetas$#', $uri)) {
    CamisetaController::index();
    exit;
}

if ($method === 'GET' && preg_match('#^/api/camisetas/([0-9]+)$#', $uri, $matches)) {
    CamisetaController::show((int)$matches[1]);
    exit;
}
```

---

## 8. Rutas documentadas

### Estado API

| Método | Ruta | Expresión regular | Propósito |
|---|---|---|---|
| GET | `/` | `/` | Verificar funcionamiento de la API |

### Camisetas

| Método | Ruta | Expresión regular | Propósito |
|---|---|---|---|
| GET | `/api/camisetas` | `#^/api/camisetas$#` | Listar camisetas |
| GET | `/api/camisetas/{id}` | `#^/api/camisetas/([0-9]+)$#` | Obtener camiseta por ID |
| POST | `/api/camisetas` | `#^/api/camisetas$#` | Crear camiseta |
| PUT | `/api/camisetas/{id}` | `#^/api/camisetas/([0-9]+)$#` | Actualizar camiseta |
| DELETE | `/api/camisetas/{id}` | `#^/api/camisetas/([0-9]+)$#` | Eliminar camiseta |

### Clientes

| Método | Ruta | Expresión regular | Propósito |
|---|---|---|---|
| GET | `/api/clientes` | `#^/api/clientes$#` | Listar clientes |
| GET | `/api/clientes/{id}` | `#^/api/clientes/([0-9]+)$#` | Obtener cliente por ID |
| POST | `/api/clientes` | `#^/api/clientes$#` | Crear cliente |
| PUT | `/api/clientes/{id}` | `#^/api/clientes/([0-9]+)$#` | Actualizar cliente |
| DELETE | `/api/clientes/{id}` | `#^/api/clientes/([0-9]+)$#` | Eliminar cliente |

### Tallas

| Método | Ruta | Expresión regular | Propósito |
|---|---|---|---|
| GET | `/api/tallas` | `#^/api/tallas$#` | Listar tallas |
| GET | `/api/tallas/{id}` | `#^/api/tallas/([0-9]+)$#` | Obtener talla por ID |
| POST | `/api/tallas` | `#^/api/tallas$#` | Crear talla |
| PUT | `/api/tallas/{id}` | `#^/api/tallas/([0-9]+)$#` | Actualizar talla |
| DELETE | `/api/tallas/{id}` | `#^/api/tallas/([0-9]+)$#` | Eliminar talla |

### Camisetas - Tallas

| Método | Ruta | Expresión regular | Propósito |
|---|---|---|---|
| GET | `/api/camisetas/{id}/tallas` | `#^/api/camisetas/([0-9]+)/tallas$#` | Listar tallas de una camiseta |
| POST | `/api/camisetas/{id}/tallas` | `#^/api/camisetas/([0-9]+)/tallas$#` | Asignar talla a camiseta |
| DELETE | `/api/camisetas/{id}/tallas/{talla_id}` | `#^/api/camisetas/([0-9]+)/tallas/([0-9]+)$#` | Quitar talla de camiseta |

### Precios

| Método | Ruta | Expresión regular | Propósito |
|---|---|---|---|
| GET | `/api/camisetas/{id}/precio?cliente_id=1` | `#^/api/camisetas/([0-9]+)/precio$#` | Obtener precio final de camiseta según cliente |
| GET | `/api/clientes/{id}/camisetas` | `#^/api/clientes/([0-9]+)/camisetas$#` | Listar camisetas con precio final por cliente |

---

## 9. Validaciones implementadas

### Camisetas

- El título es obligatorio.
- El club es obligatorio.
- El país es obligatorio.
- El tipo es obligatorio.
- El color es obligatorio.
- El precio debe ser numérico y mayor a 0.
- El SKU es obligatorio y único.

### Clientes

- El nombre comercial es obligatorio.
- El RUT o ID comercial es obligatorio y único.
- La dirección es obligatoria.
- La categoría debe ser `Regular` o `Preferencial`.
- El nombre de contacto es obligatorio.
- El correo debe tener formato válido.
- El porcentaje de oferta debe ser numérico y mayor o igual a 0.

### Tallas

- El nombre de la talla es obligatorio.
- El nombre de la talla debe ser único.
- No se puede eliminar una talla si está asociada a camisetas.

### Restricción de eliminación de clientes

No se puede eliminar un cliente si tiene ofertas asociadas a camisetas.

---

## 10. Regla de negocio para precio final

La API calcula dinámicamente el precio final de una camiseta según el cliente consultado.

Regla aplicada:

```text
Si el cliente es Preferencial y existe una oferta para esa camiseta:
    precio_final = precio_oferta

Si el cliente es Regular o no existe una oferta:
    precio_final = precio base de la camiseta
```

Ejemplo para cliente 90minutos:

```json
{
  "cliente": "90minutos",
  "categoria": "Preferencial",
  "precio_base": 45000,
  "precio_oferta": 39990,
  "precio_final": 39990
}
```

Ejemplo para cliente tdeportes:

```json
{
  "cliente": "tdeportes",
  "categoria": "Regular",
  "precio_base": 45000,
  "precio_oferta": null,
  "precio_final": 45000
}
```

---

## 11. Instalación y ejecución

### Requisitos

- Docker Desktop instalado.
- VSCode.
- PowerShell.
- Postman.

### Levantar el proyecto

Desde la raíz del proyecto ejecutar:

```powershell
docker compose up -d --build
```

### Verificar contenedores

```powershell
docker ps
```

Deben aparecer:

```text
todocamisetas_app
todocamisetas_db
todocamisetas_phpmyadmin
todocamisetas_swagger
```

---

## 12. URLs del sistema

```text
API:
http://localhost:8000

phpMyAdmin:
http://localhost:8081

Swagger:
http://localhost:8082
```

Acceso a phpMyAdmin:

```text
Usuario: root
Contraseña: root
```

---

## 13. Pruebas principales

### Verificar API

```http
GET http://localhost:8000/
```

### Listar camisetas

```http
GET http://localhost:8000/api/camisetas
```

### Ver camiseta por ID

```http
GET http://localhost:8000/api/camisetas/1
```

### Crear camiseta

```http
POST http://localhost:8000/api/camisetas
Content-Type: application/json
```

Body:

```json
{
  "titulo": "Camiseta Local 2026 - Universidad de Chile",
  "club": "Universidad de Chile",
  "pais": "Chile",
  "tipo": "Local",
  "color": "Azul",
  "precio": 43000,
  "detalles": "Modelo local temporada 2026",
  "sku": "UCH2026L"
}
```

### Precio final cliente preferencial

```http
GET http://localhost:8000/api/camisetas/1/precio?cliente_id=1
```

### Precio final cliente regular

```http
GET http://localhost:8000/api/camisetas/1/precio?cliente_id=2
```

---

## 14. Postman

La colección Postman se encuentra en:

```text
postman/TodoCamisetas.postman_collection.json
```

Para importarla:

1. Abrir Postman.
2. Presionar `Import`.
3. Seleccionar el archivo JSON.
4. Importar la colección.
5. Ejecutar los endpoints.

La colección utiliza la variable:

```text
base_url = http://localhost:8000
```

---

## 15. Swagger

La documentación Swagger se encuentra en:

```text
docs/swagger.yaml
```

También se puede visualizar desde el navegador en:

```text
http://localhost:8082
```

---

## 16. Códigos HTTP utilizados

| Código | Uso |
|---|---|
| 200 | Solicitud exitosa |
| 201 | Recurso creado correctamente |
| 400 | Datos inválidos o faltantes |
| 404 | Recurso no encontrado |
| 409 | Conflicto de datos, por ejemplo SKU, RUT o talla duplicada |
| 500 | Error interno del servidor |

---

## 17. Conclusión

El proyecto cumple con los requerimientos del caso TodoCamisetas, implementando una API RESTful en PHP puro, con arquitectura separada por rutas, controladores y modelos. Además, permite realizar operaciones CRUD sobre camisetas, clientes y tallas, gestionar relaciones muchos a muchos, consultar precios finales según clientes y documentar los servicios mediante Swagger y Postman.