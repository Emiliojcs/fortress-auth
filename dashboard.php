<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

protegerPagina();

$nombreUsuario = $_SESSION['user_nombre'] ?? 'Usuario';
$correoUsuario = $_SESSION['user_correo'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Fortress Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass-effect {
            background: rgba(250, 247, 240, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(210, 180, 140, 0.3);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 via-stone-100 to-neutral-200 relative overflow-hidden p-6">
    <div class="absolute top-0 left-0 w-full h-full">
        <div class="absolute top-20 left-20 w-96 h-96 bg-amber-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute top-40 right-20 w-96 h-96 bg-stone-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-20 left-40 w-96 h-96 bg-neutral-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto">
        <!-- Header -->
        <div class="glass-effect rounded-3xl p-8 mb-8 shadow-2xl">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-stone-900 to-neutral-800 mb-2">
                        Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?>!
                    </h1>
                    <p class="text-stone-700 text-lg">Panel de Control - Area Protegida</p>
                </div>
                <a href="logout.php" class="bg-gradient-to-r from-red-700 to-red-800 text-red-50 px-8 py-4 rounded-xl font-bold hover:from-red-600 hover:to-red-700 transition-all shadow-2xl hover:shadow-red-500/50 hover:scale-105 transform">
                    Cerrar Sesion
                </a>
            </div>
        </div>

        <!-- Grid de tarjetas -->
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
            <!-- Informacion de cuenta -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl">
                <div class="flex items-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-stone-900 to-neutral-800 rounded-2xl flex items-center justify-center mr-5 shadow-lg">
                        <svg class="w-8 h-8 text-amber-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black text-stone-900">Tu Cuenta</h2>
                </div>

                <div class="space-y-5">
                    <div class="bg-white p-5 rounded-2xl border-2 border-stone-200 shadow-sm">
                        <p class="text-sm font-bold text-neutral-600 mb-2">NOMBRE</p>
                        <p class="text-xl text-stone-900 font-semibold"><?php echo htmlspecialchars($nombreUsuario); ?></p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border-2 border-stone-200 shadow-sm">
                        <p class="text-sm font-bold text-neutral-600 mb-2">CORREO</p>
                        <p class="text-xl text-stone-900 font-semibold"><?php echo htmlspecialchars($correoUsuario); ?></p>
                    </div>
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-5 rounded-2xl border-2 border-green-300 shadow-sm">
                        <p class="text-sm font-bold text-green-700 mb-2">ESTADO</p>
                        <p class="text-xl text-green-700 font-bold">● SESION ACTIVA</p>
                    </div>
                </div>
            </div>

            <!-- Medidas de seguridad -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl">
                <div class="flex items-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-stone-900 to-neutral-800 rounded-2xl flex items-center justify-center mr-5 shadow-lg">
                        <svg class="w-10 h-10 text-amber-100" fill="currentColor" viewBox="0 0 64 64">
                            <!-- Castillo medieval -->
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
                    <h2 class="text-3xl font-black text-stone-900">Seguridad</h2>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start group hover:bg-white/60 p-4 rounded-xl transition">
                        <svg class="w-6 h-6 text-green-600 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-bold text-stone-900 text-lg">Hashing bcrypt</p>
                            <p class="text-sm text-neutral-700">password_hash() cost 12</p>
                        </div>
                    </div>
                    <div class="flex items-start group hover:bg-white/60 p-4 rounded-xl transition">
                        <svg class="w-6 h-6 text-green-600 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-bold text-stone-900 text-lg">Prepared Statements</p>
                            <p class="text-sm text-neutral-700">PDO anti SQL Injection</p>
                        </div>
                    </div>
                    <div class="flex items-start group hover:bg-white/60 p-4 rounded-xl transition">
                        <svg class="w-6 h-6 text-green-600 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-bold text-stone-900 text-lg">Sanitizacion XSS</p>
                            <p class="text-sm text-neutral-700">htmlspecialchars() en inputs</p>
                        </div>
                    </div>
                    <div class="flex items-start group hover:bg-white/60 p-4 rounded-xl transition">
                        <svg class="w-6 h-6 text-green-600 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-bold text-stone-900 text-lg">Regeneracion de sesion</p>
                            <p class="text-sm text-neutral-700">session_regenerate_id()</p>
                        </div>
                    </div>
                    <div class="flex items-start group hover:bg-white/60 p-4 rounded-xl transition">
                        <svg class="w-6 h-6 text-green-600 mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="font-bold text-stone-900 text-lg">Timeout de sesion</p>
                            <p class="text-sm text-neutral-700">30 minutos de inactividad</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informacion adicional -->
        <div class="glass-effect rounded-3xl p-8 shadow-2xl">
            <div class="flex items-start">
                <svg class="w-8 h-8 text-amber-600 mr-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-bold text-stone-900 text-xl mb-2">Pagina Protegida</p>
                    <p class="text-neutral-700">Esta pagina solo es accesible para usuarios autenticados. Tu sesion expirara automaticamente despues de 30 minutos de inactividad por tu seguridad.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
