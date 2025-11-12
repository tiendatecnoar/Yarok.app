<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#00A884">
    <link rel="manifest" href="public/manifest.json">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php require_once 'includes/messages_system.php'; includeSweetAlert2(); ?>
    <title>Contacto - Yarok.app</title>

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
            <h1 class="text-2xl font-bold text-emerald-400">Contacto</h1>
            <div class="w-6"></div>
        </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto p-4 pb-24 space-y-8">
        <!-- Introducción -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-emerald-400 mb-2">¿Necesitas Ayuda?</h2>
                <p class="text-gray-300">Estamos aquí para ayudarte. Envíanos un mensaje y te responderemos lo antes posible.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                <div class="bg-blue-900 border border-blue-700 rounded-lg p-4 text-center">
                    <div class="text-3xl mb-2">📧</div>
                    <h3 class="font-semibold text-blue-300">Email</h3>
                    <p class="text-blue-300 text-sm">admin@yarok.app</p>
                </div>
                <div class="bg-green-900 border border-green-700 rounded-lg p-4 text-center">
                    <div class="text-3xl mb-2">⏰</div>
                    <h3 class="font-semibold text-green-300">Respuesta</h3>
                    <p class="text-green-300 text-sm">24-48 horas</p>
                </div>
                <div class="bg-purple-900 border border-purple-700 rounded-lg p-4 text-center">
                    <div class="text-3xl mb-2">🆘</div>
                    <h3 class="font-semibold text-purple-300">Urgente</h3>
                    <p class="text-purple-300 text-sm">Reportar problema</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">💬</span>
                Envíanos un Mensaje
            </h2>

            <div class="bg-blue-900 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-blue-300">
                    Completa el formulario a continuación y nos pondremos en contacto contigo.
                    Para casos urgentes, utiliza la opción "Reportar Problema".
                </p>
            </div>

            <form id="contactForm" onsubmit="submitContact(event)" class="space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nombre *</label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                               placeholder="Tu nombre completo">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                        <input type="email" name="email" required
                               class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                               placeholder="tu@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Categoría *</label>
                    <select name="category" required
                            class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">Seleccionar categoría</option>
                        <option value="general">Consulta General</option>
                        <option value="registro">Registro y Verificación</option>
                        <option value="operaciones">Operaciones y Trading</option>
                        <option value="seguridad">Seguridad y Confianza</option>
                        <option value="tecnico">Soporte Técnico</option>
                        <option value="sugerencias">Sugerencias</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Asunto *</label>
                    <input type="text" name="subject" required
                           class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                           placeholder="Breve descripción del motivo">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Mensaje *</label>
                    <textarea name="message" rows="6" required
                              class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                              placeholder="Describe detalladamente tu consulta, duda o sugerencia..."></textarea>
                </div>

                <div class="bg-gray-700 border border-gray-600 rounded-lg p-4">
                    <label class="flex items-start">
                        <input type="checkbox" name="privacy" required class="mt-1 mr-3">
                        <span class="text-sm text-gray-300">
                            He leído y acepto la <a href="terminos.php" class="text-emerald-400 hover:text-emerald-300">Política de Privacidad</a>
                            y autorizo el uso de mis datos para responder esta consulta.
                        </span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition">
                        📤 Enviar Mensaje
                    </button>
                    <a href="centro_ayuda.php" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-blue-700 transition">
                        ❓ Centro de Ayuda
                    </a>
                    <a href="reportar_problema.php" class="bg-red-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-red-700 transition">
                        🚨 Reportar Problema
                    </a>
                </div>
            </form>
        </div>

        <!-- Información Adicional -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Horarios de Atención -->
            <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <span class="text-xl mr-2">⏰</span>
                    Horarios de Atención
                </h3>
                <div class="space-y-2 text-gray-300">
                    <div class="flex justify-between">
                        <span>Lunes - Viernes:</span>
                        <span>9:00 - 18:00</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Sábados:</span>
                        <span>Cerrado</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Domingos:</span>
                        <span>Cerrado</span>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-yellow-900 border border-yellow-700 rounded-lg">
                    <p class="text-yellow-300 text-sm">
                        <strong>Nota:</strong> Los tiempos de respuesta pueden ser de 24-48 horas hábiles.
                    </p>
                </div>
            </div>

            <!-- Canales de Comunicación -->
            <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <span class="text-xl mr-2">📞</span>
                    Otros Canales
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center p-3 bg-gray-700 rounded-lg">
                        <div class="text-2xl mr-3">📧</div>
                        <div>
                            <div class="font-medium text-white">Email Principal</div>
                            <div class="text-gray-300 text-sm">admin@yarok.app</div>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-700 rounded-lg">
                        <div class="text-2xl mr-3">🚨</div>
                        <div>
                            <div class="font-medium text-white">Casos Urgentes</div>
                            <div class="text-gray-300 text-sm">Reportar problema directamente</div>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-700 rounded-lg">
                        <div class="text-2xl mr-3">💬</div>
                        <div>
                            <div class="font-medium text-white">Comunidad</div>
                            <div class="text-gray-300 text-sm">Preguntas en el foro comunitario</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-emerald-900 border border-emerald-700 rounded-2xl p-6 text-center fade-in">
            <h3 class="text-lg font-semibold text-emerald-300 mb-2">¿Necesitas ayuda urgente?</h3>
            <p class="text-emerald-300 mb-4">Para disputas activas o problemas de seguridad, utiliza la opción de reportar problema.</p>
            <a href="reportar_problema.php" class="bg-red-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-red-700 transition inline-block">
                🚨 Reportar Problema Urgente
            </a>
        </div>
    </main>

    <script>
        function submitContact(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                category: formData.get('category'),
                subject: formData.get('subject'),
                message: formData.get('message'),
                privacy: formData.get('privacy') ? true : false
            };

            // Validar privacidad
            if (!data.privacy) {
                YarokMessages.warning('Debes aceptar la política de privacidad para enviar el mensaje.');
                return;
            }

            // Mostrar loading
            const submitBtn = event.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = '⏳ Enviando...';

            fetch('contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    YarokMessages.success('Mensaje enviado exitosamente', 'Te responderemos en las próximas 24-48 horas.');
                    event.target.reset();
                } else {
                    YarokMessages.error('Error al enviar mensaje', data.message || 'Error desconocido');
                }
            })
            .catch(error => {
                YarokMessages.error('Error de conexión', 'Inténtalo de nuevo.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        }
    </script>
</body>
</html>