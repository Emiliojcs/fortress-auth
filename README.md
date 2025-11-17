# 🏰 Fortress Auth - Sistema de Autenticación Seguro

Sistema completo de autenticación de usuarios desarrollado con PHP y MySQL que implementa las mejores prácticas de seguridad web según OWASP.

---

## 📋 Descripción del Proyecto

**Fortress Auth** es un sistema robusto de registro, login y gestión de sesiones que demuestra la implementación correcta de medidas de seguridad en aplicaciones web. El proyecto combina backend seguro con un diseño moderno inspirado en tonos café desierto.

### ✨ Características Principales

- ✅ Registro de usuarios con validación completa
- ✅ Sistema de login con sesiones PHP seguras
- ✅ Panel de control (dashboard) protegido
- ✅ Cierre de sesión seguro
- ✅ 8 capas de seguridad implementadas
- ✅ Diseño responsive con glassmorphism
- ✅ Validación de contraseñas fuertes
- ✅ Timeout automático de sesión

---

## 🎓 Objetivo Académico

Proyecto desarrollado para la asignatura de **Desarrollo Web** de la **Universidad Técnica Particular de Loja (UTPL)**, que demuestra el dominio de:

- Programación en PHP orientado a seguridad
- Manejo de bases de datos MySQL con PDO
- Gestión de sesiones y autenticación
- Implementación de medidas de seguridad web (OWASP Top 10)
- Control de acceso basado en roles
- Arquitectura MVC simplificada

---

## 🛠️ Stack Tecnológico

| Tecnología | Versión | Uso |
|------------|---------|-----|
| **PHP** | 8.1+ | Backend y lógica de negocio |
| **MySQL** | 8.0+ | Sistema de base de datos |
| **PDO** | Nativo | Capa de abstracción de BD |
| **HTML5** | - | Estructura semántica |
| **Tailwind CSS** | 3.x (CDN) | Framework CSS utility-first |
| **JavaScript** | ES6+ | Efectos y validaciones |
| **Git** | - | Control de versiones |

---

## 📁 Estructura del Proyecto

```
fortress-auth/
│
├── config/
│   └── db.php                  # Configuración PDO y conexión MySQL
│
├── includes/
│   └── functions.php           # 8 funciones de seguridad + helpers
│
├── index.php                   # Página de inicio (landing)
├── register.php                # Formulario de registro
├── login.php                   # Formulario de login
├── dashboard.php               # Panel protegido (requiere sesión)
├── logout.php                  # Cierre de sesión
│
├── database.sql                # Script SQL (estructura + usuario)
├── README.md                   # Esta documentación
└── .gitignore                  # Archivos ignorados por Git
```

---

## 🚀 Instalación y Configuración

### Requisitos Previos

- PHP 8.1 o superior
- MySQL 8.0 o superior
- Apache 2.4+ o servidor PHP integrado
- Navegador web moderno
- Git (opcional)

### Paso 1: Clonar el Repositorio

```bash
git clone https://github.com/Emiliojcs/fortress-auth.git
cd fortress-auth
```

### Paso 2: Configurar Base de Datos

**Opción A - Desde terminal MySQL:**

```bash
# Acceder a MySQL
mysql -u root -p

# Ejecutar el script
source database.sql

# O ejecutar manualmente:
CREATE DATABASE IF NOT EXISTS login_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE login_system;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

# Crear usuario dedicado
CREATE USER 'fortress_user'@'localhost' IDENTIFIED BY 'fortress_password_2025';
GRANT ALL PRIVILEGES ON login_system.* TO 'fortress_user'@'localhost';
FLUSH PRIVILEGES;
```

**Opción B - Desde phpMyAdmin:**
1. Importar `database.sql`
2. Crear usuario `fortress_user` con contraseña `fortress_password_2025`

### Paso 3: Configurar Conexión a Base de Datos

**IMPORTANTE:** El archivo `config/db.php` NO está en el repositorio por seguridad (contiene contraseñas).

1. **Copiar archivo de ejemplo:**
   ```bash
   cp config/db.example.php config/db.php
   ```

2. **Editar `config/db.php` con tus credenciales:**

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'login_system');
define('DB_USER', 'fortress_user');
define('DB_PASS', 'fortress_password_2025');
define('DB_CHARSET', 'utf8mb4');
```

### Paso 4: Iniciar Servidor

**Opción A - Servidor PHP integrado (Recomendado para desarrollo):**

```bash
php -S localhost:8000
```

**Opción B - Apache:**

```bash
# Copiar proyecto
sudo cp -r fortress-auth /var/www/html/

# Acceder a:
http://localhost/fortress-auth/
```

### Paso 5: Probar el Sistema

1. Abrir navegador en `http://localhost:8000`
2. Hacer clic en "Registrarse"
3. Crear usuario con contraseña fuerte (ej: `Test1234`)
4. Iniciar sesión
5. ¡Listo! 🎉

---

## 🔒 Medidas de Seguridad Implementadas

### 1️⃣ Hashing de Contraseñas con Bcrypt

**Código:**
```php
// Al registrar
$passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Al validar login
if (password_verify($password, $usuario['contrasena'])) {
    // Login exitoso
}
```

**Seguridad:**
- ✅ Algoritmo: **bcrypt** (resistente a fuerza bruta)
- ✅ Cost factor: **12** (2^12 = 4096 iteraciones)
- ✅ Salt aleatorio generado automáticamente
- ✅ Contraseñas NUNCA se almacenan en texto plano

---

### 2️⃣ Prepared Statements (PDO)

**Código:**
```php
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->execute([$correo]);
```

**Seguridad:**
- ✅ **Previene SQL Injection al 100%**
- ✅ Separa datos de la lógica SQL
- ✅ Escapado automático de caracteres especiales
- ✅ PDO con emulación de prepared statements deshabilitada

---

### 3️⃣ Sanitización XSS

**Código:**
```php
function limpiar($dato) {
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato, ENT_QUOTES, 'UTF-8');
    return $dato;
}
```

**Seguridad:**
- ✅ **Previene XSS (Cross-Site Scripting)**
- ✅ Escapa HTML, comillas simples y dobles
- ✅ Codificación UTF-8 segura

---

### 4️⃣ Regeneración de ID de Sesión

**Código:**
```php
function iniciarSesionSegura($usuario) {
    session_regenerate_id(true); // Previene session fixation
    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['last_activity'] = time();
}
```

**Seguridad:**
- ✅ **Previene Session Fixation**
- ✅ Nuevo ID en cada login
- ✅ Invalida sesión anterior

---

### 5️⃣ Validación de Email

**Código:**
```php
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
```

**Seguridad:**
- ✅ Filtro nativo PHP (RFC 5322)
- ✅ Verifica formato correcto
- ✅ Rechaza emails malformados

---

### 6️⃣ Validación de Contraseñas Fuertes

**Código:**
```php
function validarPassword($pass) {
    if (strlen($pass) < 8) return false;
    if (!preg_match('/[A-Z]/', $pass)) return false;  // Mayúscula
    if (!preg_match('/[a-z]/', $pass)) return false;  // Minúscula
    if (!preg_match('/[0-9]/', $pass)) return false;  // Número
    return true;
}
```

**Requisitos:**
- ✅ Mínimo 8 caracteres
- ✅ Al menos 1 mayúscula
- ✅ Al menos 1 minúscula
- ✅ Al menos 1 número

---

### 7️⃣ Timeout de Sesión

**Código:**
```php
function verificarTimeout() {
    $timeout = 1800; // 30 minutos
    if (isset($_SESSION['last_activity'])) {
        $inactive = time() - $_SESSION['last_activity'];
        if ($inactive >= $timeout) {
            cerrarSesion();
            header("Location: login.php?error=sesion_expirada");
            exit();
        }
    }
    $_SESSION['last_activity'] = time();
}
```

**Seguridad:**
- ✅ **30 minutos de inactividad**
- ✅ Cierre automático por seguridad
- ✅ Actualización en cada acción

---

### 8️⃣ Protección de Páginas

**Código:**
```php
function protegerPagina() {
    if (!estaAutenticado()) {
        header("Location: login.php?error=acceso_denegado");
        exit();
    }
    verificarTimeout();
}
```

**Seguridad:**
- ✅ Verificación obligatoria en páginas sensibles
- ✅ Redirección automática sin sesión
- ✅ Doble verificación (autenticación + timeout)

---

## 📊 Base de Datos

### Tabla: usuarios

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | INT AUTO_INCREMENT | Clave primaria |
| `nombre` | VARCHAR(100) | Nombre completo del usuario |
| `correo` | VARCHAR(100) UNIQUE | Email (único) |
| `contrasena` | VARCHAR(255) | Hash bcrypt (60 caracteres) |
| `fecha_registro` | TIMESTAMP | Fecha de creación automática |
| `ultimo_acceso` | TIMESTAMP NULL | Última vez que inició sesión |

**Índices:**
- `PRIMARY KEY (id)`
- `UNIQUE KEY (correo)`
- `INDEX idx_correo (correo)` - Para búsquedas rápidas

---

## 🎯 Funcionalidades Detalladas

### 🔐 Registro de Usuarios (`register.php`)

**Flujo:**
1. Usuario completa formulario (nombre, correo, contraseña, confirmación)
2. Sistema valida en backend:
   - Campos no vacíos
   - Email válido y único
   - Contraseña cumple requisitos
   - Contraseñas coinciden
3. Hash de contraseña con bcrypt
4. Inserción en BD con prepared statement
5. Mensaje de éxito con enlace a login

**Validaciones:**
- ✅ Nombre: obligatorio, máx 100 caracteres
- ✅ Email: formato válido, no duplicado
- ✅ Contraseña: 8+ chars, mayúscula, minúscula, número
- ✅ Confirmación: debe coincidir exactamente

---

### 🔑 Login (`login.php`)

**Flujo:**
1. Usuario ingresa correo y contraseña
2. Sistema busca usuario por correo (prepared statement)
3. Verifica hash con `password_verify()`
4. Si correcto:
   - Regenera ID de sesión
   - Guarda datos en `$_SESSION`
   - Actualiza `ultimo_acceso` en BD
   - Redirige a dashboard
5. Si incorrecto: mensaje genérico "Credenciales incorrectas"

**Características:**
- ✅ Mensajes de error genéricos (no revela si el email existe)
- ✅ Manejo de sesión expirada
- ✅ Manejo de acceso denegado

---

### 🏠 Dashboard (`dashboard.php`)

**Flujo:**
1. Llama a `protegerPagina()` al inicio
2. Verifica autenticación y timeout
3. Muestra información del usuario desde `$_SESSION`
4. Lista las 8 medidas de seguridad implementadas

**Protección:**
- ✅ Acceso solo con sesión activa
- ✅ Redirección automática si no hay sesión
- ✅ Verificación de timeout en cada carga

---

### 🚪 Logout (`logout.php`)

**Flujo:**
1. Limpia array `$_SESSION`
2. Destruye cookie de sesión
3. Llama a `session_destroy()`
4. Redirige a login

**Seguridad:**
- ✅ Destrucción completa de sesión
- ✅ Limpieza de cookies
- ✅ No deja rastro de sesión activa

---

## 🧪 Cómo Probar el Sistema

### Test 1: Registro con Validación

```
1. Ir a register.php
2. Intentar contraseña débil: "test" → ❌ Error
3. Intentar sin mayúscula: "test1234" → ❌ Error
4. Usar contraseña fuerte: "Test1234" → ✅ Éxito
5. Verificar en BD que contraseña está hasheada
```

### Test 2: Login Correcto e Incorrecto

```
1. Login con email inexistente → ❌ "Credenciales incorrectas"
2. Login con contraseña incorrecta → ❌ "Credenciales incorrectas"
3. Login correcto → ✅ Redirige a dashboard
4. Verificar datos en dashboard
```

### Test 3: Protección de Páginas

```
1. Abrir ventana incógnita
2. Intentar acceder directamente a dashboard.php
3. Debe redirigir automáticamente a login.php
4. Parámetro en URL: ?error=acceso_denegado
```

### Test 4: Timeout de Sesión

```
1. Iniciar sesión
2. Esperar 31 minutos sin actividad
3. Intentar navegar → Redirige a login
4. Mensaje: "Tu sesión ha expirado por inactividad"
```

### Test 5: Logout y Seguridad

```
1. Iniciar sesión
2. Cerrar sesión
3. Clic en "Atrás" del navegador
4. No debe permitir acceso al dashboard
5. Debe redirigir a login
```

---

## 🎥 Video Demostrativo

**📹 Ver video completo:** [Fortress Auth - Demostración en YouTube](https://youtu.be/qb9DxsofCtM)

**Duración:** 3+ minutos

### Contenido del video:

**[00:00-00:30] Introducción**
- Presentación del proyecto
- Stack tecnológico
- Objetivo académico

**[00:30-01:45] Demostración de Funcionalidades**
- Registro de usuario (validación de contraseñas)
- Login con credenciales correctas e incorrectas
- Acceso a dashboard protegido
- Prueba de protección de páginas

**[01:45-02:45] Explicación Técnica de Código**
- Hashing con Bcrypt (línea 144)
- Prepared Statements PDO (línea 165)
- Regeneración de sesión (línea 55)
- Timeout y protección (líneas 89, 75)

**[02:45-03:15] Conclusión**
- Resumen de las 8 medidas de seguridad
- Aplicabilidad en proyectos reales
- Importancia de seguir OWASP

---

## 📚 Arquitectura del Código

### Flujo de Autenticación

```
Usuario → register.php
         ↓
    validaciones (functions.php)
         ↓
    password_hash()
         ↓
    PDO prepared statement
         ↓
    INSERT INTO usuarios
         ↓
    Mensaje de éxito

Usuario → login.php
         ↓
    validarLogin() (functions.php)
         ↓
    SELECT con prepared statement
         ↓
    password_verify()
         ↓
    iniciarSesionSegura()
         ↓
    session_regenerate_id()
         ↓
    Guardar en $_SESSION
         ↓
    Redirección a dashboard.php

dashboard.php → protegerPagina()
             ↓
          estaAutenticado()?
             ↓
          verificarTimeout()
             ↓
       Mostrar contenido protegido

logout.php → cerrarSesion()
          ↓
     session_destroy()
          ↓
    Redirección a login.php
```

---

## 📖 Bibliografía

1. **Llarena Borges, E., & Pavón Puertas, J.** (2016). *Creación de un sitio web con PHP y MySQL* (5ª ed.). Bogotá: Alfaomega Colombiana S.A. ISBN: 978-958-762-517-2.

2. **PHP Group.** (2025). *PHP Manual - Session Handling*. Recuperado de https://www.php.net/manual/es/book.session.php

3. **PHP Group.** (2025). *PHP Manual - Password Hashing*. Recuperado de https://www.php.net/manual/es/book.password.php

4. **OWASP Foundation.** (2024). *OWASP Top Ten Web Application Security Risks*. Recuperado de https://owasp.org/www-project-top-ten/

5. **Mozilla Developer Network.** (2025). *Web security - MDN Web Docs*. Recuperado de https://developer.mozilla.org/es/docs/Web/Security

6. **Ramírez, R.** (2010). *Guía didáctica de Desarrollo Web*. Loja-Ecuador: Editorial UTPL.

7. **Welling, L., & Thomson, L.** (2016). *PHP and MySQL Web Development* (5th ed.). Addison-Wesley Professional. ISBN: 978-0321833891.

---

## 👨‍💻 Autor

**Emilio**
- Universidad Técnica Particular de Loja (UTPL)
- Asignatura: Desarrollo Web
- Período: Octubre 2025 - Febrero 2026
- GitHub: [@Emiliojcs](https://github.com/Emiliojcs)

---

## 📝 Licencia

Este proyecto es de carácter académico desarrollado para la UTPL. El código puede ser utilizado con fines educativos citando la fuente.

---

## ⚠️ Notas de Producción

Para usar este sistema en un entorno de producción, implementar:

- [ ] HTTPS obligatorio (certificado SSL/TLS)
- [ ] Cambiar credenciales de BD
- [ ] Implementar rate limiting (limitar intentos de login)
- [ ] Configurar logs de seguridad
- [ ] Agregar CAPTCHA en formularios
- [ ] Implementar autenticación de dos factores (2FA)
- [ ] Configurar headers de seguridad (CSP, X-Frame-Options, etc.)
- [ ] Usar variables de entorno para credenciales
- [ ] Implementar recuperación de contraseña
- [ ] Agregar verificación de email

---

## ✅ Checklist de Entrega

- [x] Base de datos creada y documentada
- [x] Registro de usuarios funcional con validación
- [x] Login con verificación de hash bcrypt
- [x] Sesiones PHP con regeneración de ID
- [x] Dashboard protegido con control de acceso
- [x] Logout seguro con destrucción completa
- [x] 8 medidas de seguridad implementadas
- [x] Código limpio y comentado
- [x] README completo con documentación detallada
- [ ] Video explicativo grabado y subido
- [ ] Repositorio público en GitHub
- [ ] Presentación/defensa del proyecto

---

## 🤝 Contribuciones

Este es un proyecto académico individual. Para sugerencias o mejoras, contactar al autor directamente.

---

## 🆘 Solución de Problemas

### Error: "Access denied for user 'root'@'localhost'"

**Solución:**
```bash
# Cambiar a 127.0.0.1 en config/db.php
define('DB_HOST', '127.0.0.1');

# O crear usuario dedicado
mysql -u root -p
CREATE USER 'fortress_user'@'localhost' IDENTIFIED BY 'fortress_password_2025';
GRANT ALL PRIVILEGES ON login_system.* TO 'fortress_user'@'localhost';
```

### Error: "Session not starting"

**Solución:**
```bash
# Verificar permisos de directorio de sesiones
sudo chmod 1733 /var/lib/php/sessions
```

### Error: Caracteres extraños (encoding)

**Solución:**
```sql
-- Verificar charset de BD
SHOW CREATE DATABASE login_system;

-- Debe ser: CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
```

---

## 📞 Contacto y Soporte

Para preguntas relacionadas con este proyecto académico:

- GitHub: [@Emiliojcs](https://github.com/Emiliojcs)
- GitHub Issues: [fortress-auth/issues](https://github.com/Emiliojcs/fortress-auth/issues)
- Universidad Técnica Particular de Loja (UTPL)

---

<div align="center">

**🏰 Fortress Auth**

*Seguridad robusta para aplicaciones web modernas*

Desarrollado con ❤️ para UTPL - 2025

[⭐ Star en GitHub](https://github.com/Emiliojcs/fortress-auth) | [📖 Documentación](README.md) | [🎥 Video Demo](https://youtu.be/qb9DxsofCtM)

</div>
