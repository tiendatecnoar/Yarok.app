<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#00A884">
    <link rel="manifest" href="public/manifest.json">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Términos y Condiciones - Yarok.app</title>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('public/service-worker.js');
        }

        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
            },
        };
    </script>

    <style>
        .transition { transition: all 0.3s ease; }
        .hover-scale:hover { transform: scale(1.02); }
        .fade-in { animation: fadeIn 0.5s ease-in; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-900 text-white font-sans min-h-screen">
    <!-- Header -->
    <header class="bg-gray-800 shadow-sm p-4 border-b border-gray-700">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="landing.php" class="text-gray-400 hover:text-gray-200 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-emerald-400">Términos y Condiciones</h1>
            <div class="w-6"></div> <!-- Espaciador para centrar título -->
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto p-4 pb-24 space-y-8">
        <!-- Introducción -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-emerald-400 mb-2">Yarok.app</h2>
                <p class="text-gray-300">Plataforma de intercambio P2P de dólares</p>
                <p class="text-sm text-gray-400 mt-2">Última actualización: <?php echo date('d/m/Y'); ?></p>
            </div>

            <div class="bg-blue-900 border-l-4 border-blue-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-300">
                            <strong>Importante:</strong> Lee estos términos detenidamente antes de usar la plataforma.
                            El uso de Yarok.app implica la aceptación plena de estas condiciones.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Términos y Condiciones -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">📋</span>
                1. TÉRMINOS Y CONDICIONES DE USO
            </h2>

            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.1 Objeto de la Plataforma</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Yarok.app es una plataforma digital de tipo Progressive Web App (PWA) que facilita el intercambio peer-to-peer (P2P) de dólares estadounidenses entre usuarios verificados de una comunidad cerrada. La plataforma permite:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Publicar ofertas de compra y venta de dólares</li>
                        <li>Coordinar entregas directas entre usuarios</li>
                        <li>Gestionar un sistema de reputación basado en calificaciones</li>
                        <li>Acceder a un exchange interno de proyectos comunitarios</li>
                        <li>Participar en una comunidad de usuarios verificados</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.2 Naturaleza P2P y Limitación de Responsabilidad</h3>
                    <div class="bg-red-900 border-l-4 border-red-400 p-4 mb-4">
                        <p class="text-red-300 font-medium">⚠️ Importante:</p>
                        <p class="text-red-300">Yarok.app actúa únicamente como intermediario tecnológico que conecta a compradores y vendedores. <strong>No somos una casa de cambio, no custodiamos dinero ni garantizamos la ejecución de operaciones.</strong></p>
                    </div>
                    <p class="text-gray-300 leading-relaxed">
                        Todas las transacciones se realizan directamente entre usuarios, asumiendo cada parte los riesgos inherentes al intercambio de dinero en efectivo.
                    </p>
                    <p class="text-gray-300 leading-relaxed mt-2">
                        La plataforma no se hace responsable por:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Incumplimientos en las entregas acordadas</li>
                        <li>Pérdidas o robos durante el encuentro</li>
                        <li>Calidad o autenticidad del dinero intercambiado</li>
                        <li>Conflictos entre usuarios</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.3 Registro y Verificación</h3>
                    <p class="text-gray-300 leading-relaxed">
                        El acceso a Yarok.app requiere verificación previa mediante código de invitación proporcionado por un miembro existente de la comunidad. Este sistema garantiza que solo personas conocidas y de confianza puedan participar.
                    </p>
                    <p class="text-gray-300 leading-relaxed mt-2">
                        Para registrarse, el usuario debe:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Proporcionar datos personales verídicos</li>
                        <li>Verificar su identidad mediante documentación</li>
                        <li>Aceptar estos términos y condiciones</li>
                        <li>Mantener actualizada su información</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.4 Reglas de Conducta y Uso Responsable</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Los usuarios se comprometen a:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Actuar de buena fe en todas las operaciones</li>
                        <li>No publicar ofertas fraudulentas o engañosas</li>
                        <li>Respetar los horarios y lugares acordados</li>
                        <li>No compartir información sensible de otros usuarios</li>
                        <li>No utilizar la plataforma para actividades ilegales</li>
                    </ul>
                    <div class="bg-red-900 border border-red-700 rounded-lg p-4 mt-4">
                        <p class="text-red-300 font-medium mb-2">Prohibiciones expresas:</p>
                        <ul class="list-disc list-inside text-red-300 space-y-1">
                            <li>Fraude, estafa o engaño</li>
                            <li>Violencia, amenazas o acoso</li>
                            <li>Difusión de información falsa</li>
                            <li>Uso de lenguaje ofensivo o discriminatorio</li>
                            <li>Manipulación del sistema de calificaciones</li>
                        </ul>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.5 Sistema de Reputación y Consecuencias</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Cada operación completada permite calificar al otro usuario (1-5 estrellas) y dejar comentarios. Estas calificaciones generan un ranking de reputación que incluye:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Calificación promedio</li>
                        <li>Total de operaciones completadas</li>
                        <li>Monto total comprado/vendido</li>
                    </ul>
                    <p class="text-gray-300 leading-relaxed mt-2">
                        <strong>Consecuencias de mal uso:</strong>
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Calificaciones falsas o injustas pueden resultar en suspensión temporal</li>
                        <li>Usuarios con baja reputación tendrán restricciones en operaciones</li>
                        <li>Casos graves pueden derivar en eliminación permanente de la cuenta</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.6 Comisiones y Forma de Cobro</h3>
                    <div class="bg-green-900 border border-green-700 rounded-lg p-4">
                        <p class="text-green-300 font-medium">💰 Comisiones de Yarok.app:</p>
                        <p class="text-green-300 mt-1">0.15% por cada lado en operaciones de cambio de dólares:</p>
                        <ul class="list-disc list-inside text-green-300 mt-2 space-y-1">
                            <li>0.15% al comprador</li>
                            <li>0.15% al vendedor</li>
                        </ul>
                        <p class="text-green-300 mt-2">Las comisiones se aplican automáticamente al concretar la transacción.</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.7 Derechos y Obligaciones del Usuario</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-blue-900 border border-blue-700 rounded-lg p-4">
                            <p class="text-blue-300 font-medium mb-2">✅ Derechos:</p>
                            <ul class="list-disc list-inside text-blue-300 space-y-1 text-sm">
                                <li>Acceder a la plataforma según su plan</li>
                                <li>Recibir soporte técnico básico</li>
                                <li>Participar en la comunidad</li>
                                <li>Solicitar eliminación de datos</li>
                            </ul>
                        </div>
                        <div class="bg-orange-900 border border-orange-700 rounded-lg p-4">
                            <p class="text-orange-300 font-medium mb-2">📋 Obligaciones:</p>
                            <ul class="list-disc list-inside text-orange-300 space-y-1 text-sm">
                                <li>Mantener información actualizada</li>
                                <li>Respetar límites de operaciones</li>
                                <li>Reportar incidentes</li>
                                <li>Cumplir con leyes aplicables</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.8 Política de Privacidad y Protección de Datos</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Recopilamos y procesamos datos personales únicamente para:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-gray-300 space-y-1">
                        <li>Verificar identidad</li>
                        <li>Facilitar operaciones seguras</li>
                        <li>Mejorar la plataforma</li>
                        <li>Cumplir obligaciones legales</li>
                    </ul>
                    <p class="text-gray-300 leading-relaxed mt-2">
                        Los datos se almacenan de forma segura y no se comparten con terceros sin consentimiento expreso, salvo requerimiento judicial.
                    </p>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.9 Riesgos de Operar con Dinero</h3>
                    <div class="bg-yellow-900 border border-yellow-700 rounded-lg p-4">
                        <p class="text-yellow-300 font-medium mb-2">⚠️ Riesgos inherentes al intercambio de dinero en efectivo:</p>
                        <ul class="list-disc list-inside text-yellow-300 space-y-1">
                            <li>Riesgo de pérdida o robo durante la entrega</li>
                            <li>Posibilidad de recibir dinero falso</li>
                            <li>Incumplimiento del acuerdo por parte del otro usuario</li>
                            <li>Fluctuaciones en el tipo de cambio</li>
                        </ul>
                        <p class="text-yellow-300 mt-2 font-medium">Recomendación: Extremar precauciones y operar solo con personas conocidas.</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">1.10 Aceptación de los Términos</h3>
                    <p class="text-gray-300 leading-relaxed">
                        El uso de Yarok.app implica aceptación plena de estos términos. Los mismos pueden actualizarse con notificación previa a los usuarios.
                    </p>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">❓</span>
                2. PREGUNTAS FRECUENTES (FAQ)
            </h2>

            <div class="space-y-4">
                <div class="border border-gray-600 rounded-lg p-4">
                    <h4 class="font-semibold text-white mb-2">¿Cómo me registro en Yarok.app?</h4>
                    <p class="text-gray-300 text-sm">Necesitas un código de invitación de un miembro existente. Una vez obtenido, crea tu cuenta con email y datos personales, luego verifica tu identidad con documentación.</p>
                </div>

                <div class="border border-gray-600 rounded-lg p-4">
                    <h4 class="font-semibold text-white mb-2">¿Por qué es una comunidad cerrada?</h4>
                    <p class="text-gray-300 text-sm">Para garantizar seguridad y confianza. Solo personas conocidas pueden unirse, reduciendo riesgos de fraude.</p>
                </div>

                <div class="border border-gray-600 rounded-lg p-4">
                    <h4 class="font-semibold text-white mb-2">¿Cuánto cobra Yarok.app?</h4>
                    <p class="text-gray-300 text-sm">0.15% por cada lado en operaciones de dólares (comprador y vendedor pagan 0.15% cada uno).</p>
                </div>

                <div class="border border-gray-600 rounded-lg p-4">
                    <h4 class="font-semibold text-white mb-2">¿Cómo funciona el sistema de calificaciones?</h4>
                    <p class="text-gray-300 text-sm">Después de cada operación completada, calificás al otro usuario del 1 al 5 y dejás un comentario.</p>
                </div>
            </div>
        </div>

        <!-- Exchange y Comunidad -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">📈</span>
                3. EXCHANGE Y COMUNIDAD
            </h2>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Exchange de Proyectos</h3>
                    <p class="text-gray-300 text-sm leading-relaxed mb-3">
                        Mercado interno donde los miembros pueden invertir en proyectos comunitarios a través de "shares" denominadas en pesos argentinos.
                    </p>
                    <div class="bg-green-900 border border-green-700 rounded-lg p-3">
                        <p class="text-green-300 font-medium text-sm">💡 Beneficios:</p>
                        <ul class="list-disc list-inside text-green-300 text-sm mt-1 space-y-1">
                            <li>Financiamiento de proyectos locales</li>
                            <li>Desarrollo económico interno</li>
                            <li>Innovación comunitaria</li>
                        </ul>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Comunidad y Gamificación</h3>
                    <p class="text-gray-300 text-sm leading-relaxed mb-3">
                        Espacio seguro para compartir experiencias y ganar insignias por participación activa.
                    </p>
                    <div class="bg-purple-900 border border-purple-700 rounded-lg p-3">
                        <p class="text-purple-300 font-medium text-sm">🏆 Insignias disponibles:</p>
                        <ul class="list-disc list-inside text-purple-300 text-sm mt-1 space-y-1">
                            <li>Pionero, Trader Activo, Confiable</li>
                            <li>Embajador, Inversor, Community Manager</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer con acción -->
        <div class="bg-emerald-900 border border-emerald-700 rounded-2xl p-6 text-center fade-in">
            <h3 class="text-lg font-semibold text-emerald-300 mb-2">¿Todo claro?</h3>
            <p class="text-emerald-300 mb-4">Si tienes alguna duda sobre estos términos, contacta a soporte.</p>
            <a href="landing.php" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition inline-block">
                Volver al Inicio
            </a>
        </div>
    </main>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>