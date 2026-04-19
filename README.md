# Cristian Barrera Tamayo
DESARROLLO BACKEND 

# 🚀 Evaluación Unidad 1 - Backend Laravel

## 📌 Proyecto: Sistema CRUD de Contactos + API Health
**Framework:** Laravel 12  
**Entorno:** Docker / Localhost  
**Base de datos:** SQLite  
**Autor:** Estudiante (Sprint 0 - Evaluación Unidad 1)

---

# 🧠 1. Arquitectura del Sistema

## 🏗️ Patrón MVC (Modelo - Vista - Controlador)

Este proyecto utiliza el patrón **MVC**, el cual separa la lógica en tres capas:

### 📦 Modelo (Model)
- Representa la estructura de la base de datos.
- En este proyecto: `Contacto.php`
- Gestiona la tabla `contactos`.

### 🎨 Vista (View)
- Interfaz de usuario (HTML con Blade).
- Ubicación: `resources/views`
- Archivos:
  - home.blade.php
  - contacto.blade.php
  - ver-contactos.blade.php

### 🎮 Controlador (Controller)
- Maneja la lógica del sistema.
- Archivo: `ContactoController.php`
- Procesa:
  - Guardado de datos
  - Eliminación de registros

---

## 🔄 Flujo de una petición HTTP

1. El usuario entra desde el navegador
2. La petición llega a Laravel (router)
3. El router define la ruta correspondiente
4. Se ejecuta el controlador o closure
5. Se consulta la base de datos (si aplica)
6. Se retorna una vista o JSON

---

## 🌐 Arquitectura del sistema


Navegador → Nginx → PHP-FPM → Laravel → MVC → Base de datos SQLite


---

# ⚙️ 2. Calidad del desarrollo (Sprint 0)

## 📌 Modularidad
- Separación clara entre rutas, controladores y modelos.

## 📌 Mantenibilidad
- Uso de Laravel MVC permite escalar el proyecto fácilmente.

## 📌 Separación de responsabilidades
- Controlador maneja lógica
- Modelo maneja datos
- Vista maneja interfaz

## 📌 Trazabilidad de errores
- Uso de `php artisan route:list`
- Validaciones en controlador

## 📌 Portabilidad
- Uso de SQLite permite ejecutar sin configuración compleja.

---

# 🌐 3. API RESTful

## 📍 Endpoint de salud


GET /api/health


## 📥 Respuesta:

```json
{
  "status": "online",
  "version": "1.0.0",
  "environment": "docker"
}
📌 Controlador API

Ubicación:

app/Http/Controllers/Api/HealthController.php
🗄️ 4. Base de datos
📌 Motor: SQLite

Archivo:

database/database.sqlite
📌 Tabla: contactos
CREATE TABLE contactos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255),
    email VARCHAR(255),
    mensaje TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
📌 Migración Laravel
Schema::create('contactos', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');
    $table->string('email');
    $table->text('mensaje')->nullable();
    $table->timestamps();
});
🔧 5. Funcionalidades CRUD
✅ Create (Crear)

Formulario:

/contacto

Guarda datos en:

POST /enviar
📖 Read (Leer)

Listado:

/ver-contactos
❌ Delete (Eliminar)

Eliminar contacto:

/contactos/{id}
📂 6. Estructura del proyecto
app/
 ├── Http/
 │    ├── Controllers/
 │    │     └── ContactoController.php
 ├── Models/
 │    └── Contacto.php

resources/
 ├── views/
 │    ├── home.blade.php
 │    ├── contacto.blade.php
 │    └── ver-contactos.blade.php

routes/
 ├── web.php
 └── api.php

database/
 ├── migrations/
 └── database.sqlite
🚀 7. Cómo ejecutar el proyecto
php artisan serve

URL:

http://localhost:8000
🔥 8. Pruebas realizadas

✔ Migraciones ejecutadas correctamente
✔ CRUD funcionando
✔ Base de datos SQLite conectada
✔ API health activa
✔ Rutas verificadas con artisan

🧾 9. Conclusión

Este proyecto demuestra:

Uso de Laravel como framework backend
Implementación de arquitectura MVC
Desarrollo de API REST básica
Manejo de base de datos con ORM Eloquent
Operaciones CRUD completas
Buenas prácticas de separación de responsabilidades
📌 FIN DEL PROYECTO

---

# 🚀 LISTO