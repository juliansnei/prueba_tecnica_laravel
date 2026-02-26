# Backend API – Gestión de Entidades y Contactos

API REST desarrollada en Laravel para la gestión de entidades y contactos, implementando arquitectura por servicios, manejo centralizado de excepciones y respuestas estandarizadas.

## Tecnologías

⚙️ Laravel 10+

🐘 PHP 8+

🗄️ MySQL

🧩 Eloquent ORM

🔐 Validaciones con Form Request

📦 Arquitectura basada en Services

🎯 Manejo global de excepciones

📡 API RESTful

## Arquitectura

El proyecto sigue una estructura desacoplada:

Controllers
Services
Models
Exceptions
Traits (ApiResponse)
### Services

Contienen la lógica de negocio.

### ApiResponse Trait

Estandariza todas las respuestas JSON:

{
  "status": "success",
  "message": "Mensaje descriptivo",
  "data": {}
}
 
 ### Excepciones Personalizadas

EntidadNotFoundException

ContactoNotFoundException

Manejadas globalmente en Handler.php.

## Funcionalidades
### Entidades

Crear entidad

Listar entidades

Ver entidad por ID

Actualizar entidad

Eliminar entidad

Eliminación múltiple

### Contactos

Crear contacto

Listar contactos

Ver contacto por ID

Actualizar contacto

Eliminar contacto

Eliminación múltiple

Relación:

Entidad (1) ---- (N) Contactos
## Endpoints Principales
### Entidades
GET    /api/entidades
POST   /api/entidades
GET    /api/entidades/{id}
PUT    /api/entidades/{id}
DELETE /api/entidades/{id}
DELETE /api/entidades/delete (múltiple)
### Contactos
GET    /api/contactos
POST   /api/contactos
PUT    /api/contactos/{id}
DELETE /api/contactos/{id}
DELETE /api/contactos/delete (múltiple)
## Instalación
git clone <repo>
cd proyecto
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
## Buenas Prácticas Implementadas

Separación de responsabilidades

Manejo centralizado de errores

Validaciones robustas

Eliminación segura con whereIn

Respuestas JSON uniformes

Código documentado

## Autor

Julian Alvarez Valencia - Desarrollado como parte de prueba técnica y proyecto de portafolio.
