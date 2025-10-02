# Sistema CRUD de Usuarios

Un sistema completo de gestión de usuarios desarrollado con PHP, MySQL, HTML5, CSS3 y JavaScript ES6+. Incluye todas las operaciones CRUD con validaciones avanzadas y diseño responsive.

## Características

### Funcionalidades Principales
- CRUD Completo: Crear, listar, editar y eliminar usuarios
- Validaciones Avanzadas: Validación en tiempo real con expresiones regulares
- Diseño Responsive: Compatible con dispositivos móviles y desktop
- Borrado Lógico: Los usuarios se marcan como inactivos en lugar de eliminarse
- Interfaz Moderna: Diseño limpio con Bootstrap 5 y Font Awesome
- API REST: Backend con endpoints RESTful en PHP

### Tecnologías Utilizadas
- Backend: PHP 7.4+ con PDO
- Frontend: HTML5, CSS3, JavaScript ES6+
- Framework CSS: Bootstrap 5.3.0
- Iconos: Font Awesome 6.0.0
- Base de Datos: MySQL 5.7+
- Arquitectura: API REST

### Campos de Usuario
- ID: Autoincremental (Primary Key)
- Nombres: Texto requerido (solo letras y espacios)
- Apellidos: Texto requerido (solo letras y espacios)
- Teléfono: Numérico (7-15 dígitos)
- Email: Único, con validación de formato
- Estado: Activo/Inactivo (para borrado lógico)
- Fecha de Registro: Automática al crear
- Fecha de Modificación: Se actualiza automáticamente

## Instalación y Configuración

### Prerrequisitos
- XAMPP, WAMP, LAMP o servidor web con PHP 7.4+
- MySQL 5.7 o superior
- Navegador web moderno

### Paso 1: Descargar el Proyecto
Descargar y extraer el proyecto en la carpeta del servidor web:
- XAMPP: C:\xampp\htdocs\crud-usuarios
- WAMP: C:\wamp64\www\crud-usuarios
- LAMP: /var/www/html/crud-usuarios

### Paso 2: Configurar la Base de Datos

1. Iniciar MySQL (desde XAMPP, WAMP, etc.)

2. Importar la base de datos:
   - Abrir phpMyAdmin (http://localhost/phpmyadmin)
   - Crear nueva base de datos llamada crud_usuarios
   - Importar el archivo db/usuarios.sql

3. Verificar la configuración en backend/config/database.php:
   - Host: localhost
   - Database: crud_usuarios
   - Username: root
   - Password: (vacía por defecto en XAMPP)

### Paso 3: Iniciar el Servidor
1. Iniciar Apache y MySQL desde el panel de control
2. Acceder a la aplicación: http://localhost/crud-usuarios/frontend/

## Estructura del Proyecto

```
crud-usuarios/
├── backend/
│   ├── api/
│   │   └── usuarios.php          # Endpoints REST para usuarios
│   ├── config/
│   │   └── database.php          # Configuración de base de datos
│   └── models/
│       └── Usuario.php           # Modelo de usuario con métodos CRUD
├── db/
│   └── usuarios.sql              # Script SQL para crear la BD
├── frontend/
│   ├── css/
│   │   └── styles.css            # Estilos personalizados
│   ├── js/
│   │   └── app.js                # Lógica JavaScript ES6+
│   └── index.html                # Interfaz principal
└── README.md                     # Este archivo
```

## Uso de la Aplicación

### Gestión de Usuarios

#### Agregar Usuario
1. Hacer clic en "Agregar Usuario"
2. Llenar todos los campos requeridos
3. El sistema valida en tiempo real
4. Hacer clic en "Guardar"

#### Editar Usuario
1. Hacer clic en el botón "Editar" del usuario
2. Modificar los campos deseados
3. Hacer clic en "Actualizar"

#### Eliminar Usuario
1. Hacer clic en el botón "Eliminar" del usuario
2. Confirmar la eliminación en el modal
3. El usuario se marca como inactivo (borrado lógico)

#### Listar Usuarios
- Los usuarios se muestran ordenados alfabéticamente
- La tabla es completamente responsive
- Muestra todos los campos y fechas formateadas

### Validaciones Implementadas

#### Frontend (JavaScript)
- Validación en tiempo real
- Expresiones regulares para formato de datos
- Feedback visual con campos verdes/rojos
- Mensajes descriptivos de errores

#### Backend (PHP)
- Sanitización de datos de entrada
- Validación de formato de email y teléfono
- Verificación de email único
- Prevención de inyección SQL con PDO

## API REST Endpoints

### Base URL
http://localhost/crud-usuarios/backend/api/usuarios.php

### Endpoints Disponibles

#### Obtener Todos los Usuarios
GET /usuarios.php

#### Obtener Usuario por ID
GET /usuarios.php?id=1

#### Crear Usuario
POST /usuarios.php
Content-Type: application/json

#### Actualizar Usuario
PUT /usuarios.php
Content-Type: application/json

#### Eliminar Usuario (Borrado Lógico)
DELETE /usuarios.php
Content-Type: application/json

## Características de Seguridad

### Backend
- PDO con Prepared Statements: Prevención de inyección SQL
- Sanitización de datos con htmlspecialchars()
- Validación de tipos de datos
- Headers CORS configurados

### Frontend
- Escape de HTML para prevenir XSS
- Validación dual (cliente y servidor)
- Sanitización automática de entrada

## Responsive Design

### Breakpoints
- Desktop: > 992px - Vista completa
- Tablet: 768px - 992px - Tabla adaptada
- Mobile: < 768px - Interfaz optimizada

## Solución de Problemas

### Error de Conexión a Base de Datos
1. Verificar que MySQL esté ejecutándose
2. Comprobar credenciales en database.php
3. Asegurar que la base de datos crud_usuarios existe

### Error 404 en API
1. Verificar que Apache esté ejecutándose
2. Comprobar la ruta del proyecto en el servidor
3. Verificar permisos de archivos

### Validaciones no Funcionan
1. Verificar que JavaScript esté habilitado
2. Comprobar consola del navegador para errores
3. Verificar que Bootstrap JS esté cargando

## Para Desarrolladores Junior

Este proyecto incluye:
- Código completamente comentado
- Buenas prácticas de programación
- Estructura organizada y clara
- Tecnologías modernas (ES6+, Bootstrap 5)
- Patrones de diseño básicos

### Estructura de Aprendizaje
1. Backend: Conexión BD, PDO, API REST
2. Frontend: DOM manipulation, Fetch API, ES6+
3. Integración: Comunicación frontend-backend
4. Validaciones: Cliente y servidor
5. UX/UI: Responsive design, accesibilidad

---

Desarrollado para la comunidad de desarrolladores junior
# crud-usuarios
