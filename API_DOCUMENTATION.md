# 📚 Documentación de la API - Order Service

## 🔗 Base URL
```
http://localhost/api
```

---

## 📋 Endpoints Disponibles

### 1️⃣ Listar todos los pedidos
**GET** `/api/orders`

Obtiene la lista completa de pedidos registrados en el sistema.

#### Request
```bash
curl -X GET http://localhost/api/orders \
  -H "Accept: application/json"
```

#### Response (200 OK)
```json
{
  "data": [
    {
      "id": 1,
      "customer_name": "Juan Pérez",
      "customer_email": "juan.perez@example.com",
      "product_name": "Laptop Dell XPS 15",
      "total_amount": "1299.99",
      "status": "processed",
      "external_username": "Bret",
      "created_at": "2024-02-06T10:30:00.000000Z",
      "updated_at": "2024-02-06T10:30:15.000000Z"
    }
  ],
  "meta": {
    "total": 1
  }
}
```

---

### 2️⃣ Crear nuevo pedido
**POST** `/api/orders`

Crea un nuevo pedido. El pedido se crea con estado `pending` y se encola automáticamente para procesamiento en segundo plano.

#### Request Body
```json
{
  "customer_name": "Juan Pérez",
  "customer_email": "juan.perez@example.com",
  "product_name": "Laptop Dell XPS 15",
  "total_amount": 1299.99
}
```

#### Validaciones
- `customer_name`: requerido, string, máximo 255 caracteres
- `customer_email`: requerido, email válido, máximo 255 caracteres
- `product_name`: requerido, string, máximo 255 caracteres
- `total_amount`: requerido, numérico, mínimo 0.01, máximo 999999.99

#### Request
```bash
curl -X POST http://localhost/api/orders \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "customer_name": "Juan Pérez",
    "customer_email": "juan.perez@example.com",
    "product_name": "Laptop Dell XPS 15",
    "total_amount": 1299.99
  }'
```

#### Response (201 Created)
```json
{
  "data": {
    "id": 1,
    "customer_name": "Juan Pérez",
    "customer_email": "juan.perez@example.com",
    "product_name": "Laptop Dell XPS 15",
    "total_amount": "1299.99",
    "status": "pending",
    "external_username": null,
    "created_at": "2024-02-06T10:30:00.000000Z",
    "updated_at": "2024-02-06T10:30:00.000000Z"
  }
}
```

#### Response de Error (422 Unprocessable Entity)
```json
{
  "message": "El email debe ser una dirección válida. (and 2 more errors)",
  "errors": {
    "customer_email": [
      "El email debe ser una dirección válida."
    ],
    "product_name": [
      "El nombre del producto es obligatorio."
    ],
    "total_amount": [
      "El monto total debe ser mayor a 0."
    ]
  }
}
```

---

### 3️⃣ Ver detalle de un pedido
**GET** `/api/orders/{id}`

Obtiene el detalle de un pedido específico por su ID.

#### Request
```bash
curl -X GET http://localhost/api/orders/1 \
  -H "Accept: application/json"
```

#### Response (200 OK)
```json
{
  "data": {
    "id": 1,
    "customer_name": "Juan Pérez",
    "customer_email": "juan.perez@example.com",
    "product_name": "Laptop Dell XPS 15",
    "total_amount": "1299.99",
    "status": "processed",
    "external_username": "Bret",
    "created_at": "2024-02-06T10:30:00.000000Z",
    "updated_at": "2024-02-06T10:30:15.000000Z"
  }
}
```

#### Response de Error (404 Not Found)
```json
{
  "message": "Pedido no encontrado"
}
```

---

## 📊 Estados de Pedidos

| Estado | Descripción |
|--------|-------------|
| `pending` | Pedido creado, esperando procesamiento |
| `processed` | Pedido procesado exitosamente con datos externos |
| `failed` | Error al procesar el pedido |

---

## 🔄 Flujo de Procesamiento

1. **Cliente crea pedido** → Estado: `pending`
2. **Job en cola se ejecuta** → Llama a JSONPlaceholder API
3. **Si éxito** → Estado: `processed` + `external_username` guardado
4. **Si falla** → Estado: `failed`

---

## 🧪 Ejemplos de Prueba

### Crear múltiples pedidos
```bash
# Pedido 1
curl -X POST http://localhost/api/orders \
  -H "Content-Type: application/json" \
  -d '{"customer_name":"Juan Pérez","customer_email":"juan@example.com","product_name":"Laptop Dell","total_amount":1299.99}'

# Pedido 2
curl -X POST http://localhost/api/orders \
  -H "Content-Type: application/json" \
  -d '{"customer_name":"María García","customer_email":"maria@example.com","product_name":"iPhone 15","total_amount":999.00}'

# Pedido 3
curl -X POST http://localhost/api/orders \
  -H "Content-Type: application/json" \
  -d '{"customer_name":"Carlos López","customer_email":"carlos@example.com","product_name":"MacBook Pro","total_amount":2499.00}'
```

### Probar validación de errores
```bash
curl -X POST http://localhost/api/orders \
  -H "Content-Type: application/json" \
  -d '{"customer_name":"","customer_email":"email-invalido","product_name":"","total_amount":-10}'
```

---

## 🌐 Vista Web

Además de la API REST, puedes visualizar los pedidos en el navegador:

```
http://localhost/orders
```

Esta vista muestra todos los pedidos en un formato visual con cards y badges de estado.

---

## 📦 Colecciones para Testing

### Postman
Importa el archivo: `postman_collection.json`

### Insomnia
Importa el archivo: `insomnia_collection.json`

Ambos archivos incluyen:
- ✅ Todos los endpoints configurados
- ✅ Ejemplos de requests válidos
- ✅ Ejemplos de validación de errores
- ✅ Variable de entorno `base_url` configurable
