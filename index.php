<?php
require_once 'includes/functions.php';
if (estaAutenticado()) {
    redirigir('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fortress Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 30px rgba(0, 0, 0, 0.3); }
            50% { box-shadow: 0 0 50px rgba(0, 0, 0, 0.5); }
        }
        .float-animation { animation: float 6s ease-in-out infinite; }
        .glow-animation { animation: glow 3s ease-in-out infinite; }
        .glass-effect {
            background: rgba(250, 247, 240, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(210, 180, 140, 0.3);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 via-stone-100 to-neutral-200 relative overflow-hidden">
    <!-- Background decorative elements -->
    <div class="absolute top-20 left-20 w-72 h-72 bg-amber-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute top-40 right-20 w-72 h-72 bg-stone-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-40 w-72 h-72 bg-neutral-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse animation-delay-4000"></div>
    
    <div class="relative min-h-screen flex items-center justify-center p-6">
        <div class="max-w-5xl w-full">
            <div class="glass-effect rounded-3xl p-12 text-center relative shadow-2xl">
                <!-- Logo -->
                <div class="w-32 h-32 bg-gradient-to-br from-stone-900 to-neutral-800 rounded-3xl mx-auto mb-8 flex items-center justify-center shadow-2xl glow-animation float-animation">
                    <svg class="w-20 h-20 text-amber-100" fill="currentColor" viewBox="0 0 64 64">
                        <!-- Castillo medieval francés -->
                        <!-- Base del castillo -->
                        <rect x="12" y="35" width="40" height="24" fill="currentColor"/>
                        <!-- Torre izquierda -->
                        <rect x="8" y="20" width="12" height="39" fill="currentColor"/>
                        <!-- Torre derecha -->
                        <rect x="44" y="20" width="12" height="39" fill="currentColor"/>
                        <!-- Torre central -->
                        <rect x="26" y="15" width="12" height="20" fill="currentColor"/>
                        <!-- Almenas torre izquierda -->
                        <rect x="8" y="18" width="3" height="4" fill="currentColor"/>
                        <rect x="13" y="18" width="3" height="4" fill="currentColor"/>
                        <rect x="17" y="18" width="3" height="4" fill="currentColor"/>
                        <!-- Almenas torre derecha -->
                        <rect x="44" y="18" width="3" height="4" fill="currentColor"/>
                        <rect x="49" y="18" width="3" height="4" fill="currentColor"/>
                        <rect x="53" y="18" width="3" height="4" fill="currentColor"/>
                        <!-- Almenas torre central -->
                        <rect x="26" y="13" width="3" height="4" fill="currentColor"/>
                        <rect x="31" y="13" width="3" height="4" fill="currentColor"/>
                        <rect x="35" y="13" width="3" height="4" fill="currentColor"/>
                        <!-- Almenas base -->
                        <rect x="12" y="33" width="3" height="4" fill="currentColor"/>
                        <rect x="18" y="33" width="3" height="4" fill="currentColor"/>
                        <rect x="24" y="33" width="3" height="4" fill="currentColor"/>
                        <rect x="30" y="33" width="3" height="4" fill="currentColor"/>
                        <rect x="37" y="33" width="3" height="4" fill="currentColor"/>
                        <rect x="43" y="33" width="3" height="4" fill="currentColor"/>
                        <rect x="49" y="33" width="3" height="4" fill="currentColor"/>
                        <!-- Puerta -->
                        <rect x="28" y="45" width="8" height="14" fill="#78350f" opacity="0.8"/>
                        <!-- Ventanas torre izquierda -->
                        <rect x="11" y="26" width="6" height="4" fill="#78350f" opacity="0.6"/>
                        <rect x="11" y="38" width="6" height="4" fill="#78350f" opacity="0.6"/>
                        <!-- Ventanas torre derecha -->
                        <rect x="47" y="26" width="6" height="4" fill="#78350f" opacity="0.6"/>
                        <rect x="47" y="38" width="6" height="4" fill="#78350f" opacity="0.6"/>
                        <!-- Ventana torre central -->
                        <rect x="29" y="22" width="6" height="4" fill="#78350f" opacity="0.6"/>
                    </svg>
                </div>

                <h1 class="text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-stone-900 via-neutral-800 to-stone-700 mb-4">
                    Fortress Auth
                </h1>
                <p class="text-2xl text-stone-700 mb-2 font-light">Sistema de Autenticacion Avanzada</p>
                <p class="text-sm text-neutral-600 mb-3">Proyecto Academico - Desarrollo Web</p>
                <p class="text-sm font-semibold text-amber-700 mb-12">Universidad Tecnica Particular de Loja</p>

                <!-- Botones -->
                <div class="flex gap-6 justify-center mb-16 max-w-xl mx-auto">
                    <a href="login.php" class="flex-1 group relative bg-gradient-to-r from-stone-900 to-neutral-800 text-amber-50 px-10 py-5 rounded-2xl font-bold text-lg hover:from-stone-800 hover:to-neutral-700 transition-all shadow-2xl hover:shadow-stone-500/50 hover:scale-105 transform">
                        <span class="relative z-10">Iniciar Sesion</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-600 to-yellow-700 opacity-0 group-hover:opacity-20 rounded-2xl transition-opacity"></div>
                    </a>
                    <a href="register.php" class="flex-1 group glass-effect text-stone-900 border-2 border-stone-400 px-10 py-5 rounded-2xl font-bold text-lg hover:bg-stone-200/50 transition-all hover:scale-105 transform">
                        Registrarse
                    </a>
                </div>

                <!-- Features Grid -->
                <div class="grid md:grid-cols-3 gap-6 mb-12">
                    <div class="bg-gradient-to-br from-amber-50 to-stone-100 p-8 rounded-2xl hover:shadow-xl transition-all group transform hover:scale-105 border border-stone-200">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-600 to-yellow-700 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform shadow-lg">
                            <svg class="w-8 h-8 text-amber-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-stone-900 text-xl mb-3">Registro Seguro</h3>
                        <p class="text-neutral-700 text-sm">Validacion completa y contrasenas robustas con hash bcrypt</p>
                    </div>

                    <div class="bg-gradient-to-br from-amber-50 to-stone-100 p-8 rounded-2xl hover:shadow-xl transition-all group transform hover:scale-105 border border-stone-200">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-600 to-yellow-700 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform shadow-lg">
                            <svg class="w-8 h-8 text-amber-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-stone-900 text-xl mb-3">Sesiones PHP</h3>
                        <p class="text-neutral-700 text-sm">Autenticacion con regeneracion de ID y timeout inteligente</p>
                    </div>

                    <div class="bg-gradient-to-br from-amber-50 to-stone-100 p-8 rounded-2xl hover:shadow-xl transition-all group transform hover:scale-105 border border-stone-200">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-600 to-yellow-700 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform shadow-lg">
                            <svg class="w-8 h-8 text-amber-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-stone-900 text-xl mb-3">Control de Acceso</h3>
                        <p class="text-neutral-700 text-sm">Proteccion de rutas y verificacion de permisos en tiempo real</p>
                    </div>
                </div>

                <!-- Tech Stack -->
                <div class="pt-8 border-t border-stone-300">
                    <p class="text-sm text-neutral-600 mb-4 font-semibold">Stack Tecnologico</p>
                    <div class="flex flex-wrap gap-3 justify-center">
                        <span class="px-5 py-2 bg-gradient-to-r from-stone-800 to-neutral-700 text-amber-50 rounded-full text-sm font-bold shadow-md">PHP 8.1</span>
                        <span class="px-5 py-2 bg-gradient-to-r from-stone-800 to-neutral-700 text-amber-50 rounded-full text-sm font-bold shadow-md">MySQL 8.0</span>
                        <span class="px-5 py-2 bg-gradient-to-r from-stone-800 to-neutral-700 text-amber-50 rounded-full text-sm font-bold shadow-md">PDO</span>
                        <span class="px-5 py-2 bg-gradient-to-r from-stone-800 to-neutral-700 text-amber-50 rounded-full text-sm font-bold shadow-md">Tailwind CSS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
