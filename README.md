https://github.com/cbarrera1992/eva2_Barrera_Cristian



# API REST - Gestión de Clientes

Proyecto desarrollado en Laravel utilizando Docker y MySQL para la gestión de clientes mediante servicios RESTful.

## Tecnologías Utilizadas

- Laravel
- PHP 8.2
- MySQL 8
- Docker
- Nginx
- Postman

---

# Levantar Contenedores Docker

Ejecutar en la raíz del proyecto:

```bash
docker compose up -d
```

---

# Ingresar al Contenedor

```bash
docker exec -it app_php bash
```

---

# Ejecutar Migraciones

Dentro del contenedor ejecutar:

```bash
php artisan migrate
```

---

# Endpoints Disponibles

## Obtener todos los clientes

```http
GET /api/clients
```

## Registrar cliente

```http
POST /api/clients
```

## Obtener cliente por ID

```http
GET /api/clients/{id}
```

## Actualizar cliente

```http
PUT /api/clients/{id}
```

## Eliminar cliente

```http
DELETE /api/clients/{id}
```

---

# Headers Requeridos

```text
Accept: application/json
Content-Type: application/json
```

---

# Ejemplo Body JSON

```json
{
  "rut": "12345678-9",
  "nombre": "Cristian",
  "apellido": "Barrera",
  "email": "cristian@test.com",
  "telefono": "999999999"
}
```

---

# Validaciones

La API valida:

- RUT único
- Email único
- Campos obligatorios
- Formato correcto de email

Errores de validación retornan:

```http
422 Unprocessable Entity
```

---

# Colección Postman

La colección exportada se encuentra en:

```text
EVA2_BARRERA.json
```

---

# Integrantes

- Cristian Barrera