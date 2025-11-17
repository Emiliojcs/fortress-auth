<?php
/**
 * Funciones de seguridad y utilidades para el sistema de login
 */

// Iniciar sesión al cargar este archivo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * SEGURIDAD 1: Limpiar y sanitizar datos de entrada
 * Previene XSS (Cross-Site Scripting)
 */
function limpiar($dato) {
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato, ENT_QUOTES, 'UTF-8');
    return $dato;
}

/**
 * SEGURIDAD 2: Validar formato de email
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * SEGURIDAD 3: Validar contraseña fuerte
 * Requisitos: Mínimo 8 caracteres, 1 mayúscula, 1 minúscula, 1 número
 */
function validarPassword($pass) {
    if (strlen($pass) < 8) {
        return false;
    }
    if (!preg_match('/[A-Z]/', $pass)) {
        return false;
    }
    if (!preg_match('/[a-z]/', $pass)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $pass)) {
        return false;
    }
    return true;
}

/**
 * SEGURIDAD 4: Iniciar sesión segura con datos del usuario
 * Implementa session_regenerate_id() para prevenir session fixation
 */
function iniciarSesionSegura($usuario) {
    // Regenerar ID de sesión para prevenir ataques de fijación de sesión
    session_regenerate_id(true);

    // Guardar datos del usuario en la sesión
    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['user_nombre'] = $usuario['nombre'];
    $_SESSION['user_correo'] = $usuario['correo'];
    $_SESSION['last_activity'] = time();
    $_SESSION['created_at'] = time();
}

/**
 * SEGURIDAD 5: Verificar si el usuario está autenticado
 */
function estaAutenticado() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_correo']);
}

/**
 * SEGURIDAD 6: Proteger páginas que requieren autenticación
 */
function protegerPagina() {
    if (!estaAutenticado()) {
        header("Location: login.php?error=acceso_denegado");
        exit();
    }

    // Verificar timeout de inactividad
    verificarTimeout();
}

/**
 * SEGURIDAD 7: Verificar timeout de sesión (30 minutos de inactividad)
 */
function verificarTimeout() {
    $timeout = 1800; // 30 minutos en segundos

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

/**
 * SEGURIDAD 8: Cerrar sesión de forma segura
 * Destruye todas las variables de sesión y la cookie
 */
function cerrarSesion() {
    // Limpiar todas las variables de sesión
    $_SESSION = array();

    // Destruir la cookie de sesión
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Destruir la sesión
    session_destroy();
}

/**
 * Redirigir a una URL
 */
function redirigir($url) {
    header("Location: $url");
    exit();
}

/**
 * Registrar un nuevo usuario en la base de datos
 * IMPORTANTE: Hashea la contraseña con password_hash()
 */
function registrarUsuario($pdo, $nombre, $correo, $password) {
    try {
        // Verificar si el correo ya existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);

        if ($stmt->rowCount() > 0) {
            return ['exito' => false, 'mensaje' => 'El correo ya está registrado'];
        }

        // Hash de la contraseña con bcrypt
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        // Insertar usuario con prepared statement
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $correo, $passwordHash]);

        return ['exito' => true, 'mensaje' => 'Usuario registrado exitosamente'];

    } catch (PDOException $e) {
        error_log("Error al registrar usuario: " . $e->getMessage());
        return ['exito' => false, 'mensaje' => 'Error al registrar el usuario'];
    }
}

/**
 * Validar credenciales de login
 * IMPORTANTE: Verifica el hash con password_verify()
 */
function validarLogin($pdo, $correo, $password) {
    try {
        // Buscar usuario por correo
        $stmt = $pdo->prepare("SELECT id, nombre, correo, contrasena FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);

        if ($stmt->rowCount() === 0) {
            return ['exito' => false, 'mensaje' => 'Credenciales incorrectas'];
        }

        $usuario = $stmt->fetch();

        // Verificar contraseña con password_verify
        if (password_verify($password, $usuario['contrasena'])) {
            // Actualizar último acceso
            $stmtUpdate = $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
            $stmtUpdate->execute([$usuario['id']]);

            // No devolver el hash de la contraseña
            unset($usuario['contrasena']);

            return ['exito' => true, 'mensaje' => 'Login exitoso', 'usuario' => $usuario];
        } else {
            return ['exito' => false, 'mensaje' => 'Credenciales incorrectas'];
        }

    } catch (PDOException $e) {
        error_log("Error en login: " . $e->getMessage());
        return ['exito' => false, 'mensaje' => 'Error al procesar el login'];
    }
}
?>
