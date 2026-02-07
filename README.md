# 📦 Order Service - Mini Servicio de Pedidos

Servicio backend para gestión de pedidos con procesamiento asíncrono mediante colas y integración con API externa.

## 🚀 Características

- ✅ API REST para gestión de pedidos
- ✅ Procesamiento asíncrono con Jobs en cola
- ✅ Integración con JSONPlaceholder API
- ✅ Validación de datos con Form Requests
- ✅ Repository Pattern con inyección de dependencias
- ✅ API Resources para transformación de respuestas
- ✅ Vista web para visualización de pedidos
- ✅ Colecciones de Postman e Insomnia incluidas

## 📋 Requisitos

- PHP 8.1+
- MySQL 8.0+
- Composer

## ⚙️ Instalación

### Opción 1: Con Laravel Sail (Recomendado)

```bash
# Instalar dependencias
composer install

# Copiar archivo de entorno (ya configurado para Sail)
cp .env.example .env

# Levantar contenedores
./vendor/bin/sail up -d

# Generar key
./vendor/bin/sail artisan key:generate

# Ejecutar migraciones
./vendor/bin/sail artisan migrate
```

### Opción 2: Instalación tradicional

```bash
# Instalar dependencias
composer install

# Configurar .env
cp .env.example .env
# Editar .env con tus credenciales de MySQL

# Generar key
php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Levantar servidor
php artisan serve
```

## 🔄 Ejecutar el Queue Worker

**Importante:** Los jobs se guardan en la base de datos (driver `database`) para facilitar las pruebas.

### Con Sail:
```bash
./vendor/bin/sail artisan queue:work
```

### Sin Sail:
```bash
php artisan queue:work
```

Para procesar un solo job (útil para testing):
```bash
./vendor/bin/sail artisan queue:work --once
```

## 🧪 Probar la API

### Endpoints disponibles:

- `GET /api/orders` - Listar todos los pedidos
- `POST /api/orders` - Crear nuevo pedido
- `GET /api/orders/{id}` - Ver detalle de pedido

### Ejemplo con cURL:

```bash
curl -X POST http://localhost/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "customer_name": "Juan Pérez",
    "customer_email": "juan@example.com",
    "product_name": "Laptop Dell XPS",
    "total_amount": 1299.99
  }'
```

### Usando Postman o Insomnia:

Importa las colecciones incluidas:
- `postman_collection.json`
- `insomnia_collection.json`

Ambas incluyen todos los endpoints configurados con ejemplos.

## 🌐 Vista Web

Visualiza los pedidos en el navegador:

```
http://localhost/orders
```

## 📊 Flujo de Procesamiento

1. **Cliente crea pedido** → Estado: `pending`
2. **Job se encola** en tabla `jobs`
3. **Queue worker procesa** → Llama a JSONPlaceholder API (usuario aleatorio 1-10)
4. **Extrae username** y actualiza pedido
5. **Estado final**: `processed` (éxito) o `failed` (error)

## 🏗️ Arquitectura

El proyecto implementa las siguientes mejores prácticas:

- **Repository Pattern**: Abstracción de acceso a datos
- **Service Layer**: Lógica de negocio encapsulada
- **Form Requests**: Validación centralizada
- **API Resources**: Transformación de respuestas
- **Dependency Injection**: Desacoplamiento de componentes
- **Jobs & Queues**: Procesamiento asíncrono

### Estructura:
```
app/
├── Http/
│   ├── Controllers/Api/     # Controllers delgados
│   ├── Requests/             # Validación
│   └── Resources/            # Transformación API
├── Services/                 # Lógica de negocio
├── Repositories/
│   ├── Contracts/            # Interfaces
│   └── Eloquent/             # Implementaciones
├── Integrations/             # Cliente API externa
├── Jobs/                     # Procesamiento en cola
└── Models/                   # Eloquent models
```

## 📖 Documentación Completa

Ver `API_DOCUMENTATION.md` para documentación detallada de la API con ejemplos de respuestas.

## 🛠️ Comandos Útiles

```bash
# Ver logs en tiempo real
./vendor/bin/sail artisan tail

# Acceder a MySQL
./vendor/bin/sail mysql

# Limpiar jobs fallidos
./vendor/bin/sail artisan queue:flush

# Reintentar jobs fallidos
./vendor/bin/sail artisan queue:retry all
```

## 🎯 Decisiones Técnicas

- **Queue driver: database** - Facilita las pruebas sin necesidad de Redis
- **API externa: JSONPlaceholder** - Servicio público confiable para testing
- **Campo guardado: username** - Dato simple y representativo del usuario externo
