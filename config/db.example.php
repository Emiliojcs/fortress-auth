<?php
/**
 * Configuración de conexión a la base de datos - EJEMPLO
 *
 * INSTRUCCIONES:
 * 1. Copiar este archivo como "db.php"
 * 2. Cambiar los valores de conexión según tu configuración
 * 3. NUNCA subir db.php a Git (está en .gitignore)
 */

define('DB_HOST', '127.0.0.1');           // Cambiar si usas otro host
define('DB_NAME', 'login_system');        // Nombre de tu base de datos
define('DB_USER', 'tu_usuario');          // TU usuario MySQL
define('DB_PASS', 'tu_contraseña');       // TU contraseña MySQL
define('DB_CHARSET', 'utf8mb4');

/**
 * Función para obtener conexión PDO a la base de datos
 * @return PDO Objeto de conexión
 */
function getDB() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=3306;dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;

    } catch (PDOException $e) {
        // En producción, no mostrar detalles del error
        error_log("Error de conexión: " . $e->getMessage());
        die("Error al conectar con la base de datos. Por favor contacte al administrador.");
    }
}
?>
