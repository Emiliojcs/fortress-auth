<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (estaAutenticado()) {
    redirigir('dashboard.php');
}

$error = '';
$mensaje = '';

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'sesion_expirada':
            $mensaje = 'Tu sesion ha expirado por inactividad. Inicia sesion nuevamente.';
            break;
        case 'acceso_denegado':
            $mensaje = 'Debes iniciar sesion para acceder a esa pagina.';
            break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = limpiar($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($correo) || empty($password)) {
        $error = "Completa todos los campos";
    } else {
        $pdo = getDB();
        $resultado = validarLogin($pdo, $correo, $password);

        if ($resultado['exito']) {
            iniciarSesionSegura($resultado['usuario']);
            redirigir('dashboard.php');
        } else {
            $error = $resultado['mensaje'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesion - Fortress Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass-effect {
            background: rgba(250, 247, 240, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(210, 180, 140, 0.3);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 via-stone-100 to-neutral-200 relative overflow-hidden flex items-center justify-center p-6">
    <div class="absolute top-20 left-20 w-96 h-96 bg-amber-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-20 right-20 w-96 h-96 bg-stone-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
    
    <div class="relative max-w-md w-full">
        <div class="text-center mb-8">
            <div class="w-24 h-24 bg-gradient-to-br from-stone-900 to-neutral-800 rounded-3xl mx-auto mb-6 flex items-center justify-center shadow-2xl">
                <svg class="w-16 h-16 text-amber-100" fill="currentColor" viewBox="0 0 64 64">
                    <!-- Castillo medieval francés -->
                    <rect x="12" y="35" width="40" height="24" fill="currentColor"/>
                    <rect x="8" y="20" width="12" height="39" fill="currentColor"/>
                    <rect x="44" y="20" width="12" height="39" fill="currentColor"/>
                    <rect x="26" y="15" width="12" height="20" fill="currentColor"/>
                    <rect x="8" y="18" width="3" height="4" fill="currentColor"/>
                    <rect x="13" y="18" width="3" height="4" fill="currentColor"/>
                    <rect x="17" y="18" width="3" height="4" fill="currentColor"/>
                    <rect x="44" y="18" width="3" height="4" fill="currentColor"/>
                    <rect x="49" y="18" width="3" height="4" fill="currentColor"/>
                    <rect x="53" y="18" width="3" height="4" fill="currentColor"/>
                    <rect x="26" y="13" width="3" height="4" fill="currentColor"/>
                    <rect x="31" y="13" width="3" height="4" fill="currentColor"/>
                    <rect x="35" y="13" width="3" height="4" fill="currentColor"/>
                    <rect x="12" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="18" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="24" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="30" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="37" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="43" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="49" y="33" width="3" height="4" fill="currentColor"/>
                    <rect x="28" y="45" width="8" height="14" fill="#78350f" opacity="0.8"/>
                    <rect x="11" y="26" width="6" height="4" fill="#78350f" opacity="0.6"/>
                    <rect x="11" y="38" width="6" height="4" fill="#78350f" opacity="0.6"/>
                    <rect x="47" y="26" width="6" height="4" fill="#78350f" opacity="0.6"/>
                    <rect x="47" y="38" width="6" height="4" fill="#78350f" opacity="0.6"/>
                    <rect x="29" y="22" width="6" height="4" fill="#78350f" opacity="0.6"/>
                </svg>
            </div>
            <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-stone-900 to-neutral-800 mb-2">Iniciar Sesion</h1>
            <p class="text-stone-700">Fortress Auth</p>
        </div>

        <div class="glass-effect rounded-3xl p-8 shadow-2xl">
            <?php if (!empty($mensaje)): ?>
                <div class="bg-amber-100 border-l-4 border-amber-600 text-amber-900 p-4 rounded-xl mb-6">
                    <p class="text-sm font-semibold"><?php echo htmlspecialchars($mensaje); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border-l-4 border-red-600 text-red-900 p-4 rounded-xl mb-6">
                    <p class="text-sm font-semibold"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-6">
                <div>
                    <label for="correo" class="block text-sm font-bold text-stone-800 mb-2">Correo electronico</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>"
                        required
                        autofocus
                        placeholder="correo@ejemplo.com"
                        class="w-full px-5 py-4 bg-white border-2 border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:ring-2 focus:ring-stone-600 focus:border-transparent transition shadow-sm"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-stone-800 mb-2">Contrasena</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Tu contrasena"
                        class="w-full px-5 py-4 bg-white border-2 border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:ring-2 focus:ring-stone-600 focus:border-transparent transition shadow-sm"
                    >
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-stone-900 to-neutral-800 text-amber-50 py-5 rounded-xl font-bold text-lg hover:from-stone-800 hover:to-neutral-700 transition-all shadow-2xl hover:shadow-stone-500/50 hover:scale-105 transform">
                    Acceder
                </button>
            </form>

            <p class="text-center text-sm text-neutral-700 mt-6">
                ¿No tienes cuenta? <a href="register.php" class="text-amber-700 font-bold hover:text-amber-800">Registrate</a>
            </p>
        </div>

        <div class="text-center mt-6">
            <a href="index.php" class="text-sm text-neutral-600 hover:text-stone-900 transition">&larr; Volver al inicio</a>
        </div>
    </div>
</body>
</html>
