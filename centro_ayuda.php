<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#00A884">
    <link rel="manifest" href="public/manifest.json">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php require_once __DIR__ . '/includes/messages_system.php'; includeSweetAlert2(); ?>
    <title>Centro de Ayuda - Yarok.app</title>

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

        .faq-item {
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            transform: translateY(-2px);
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
            <h1 class="text-2xl font-bold text-emerald-400">Centro de Ayuda</h1>
            <div class="w-6"></div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto p-4 pb-24 space-y-8">
        <!-- Introducción -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-emerald-400 mb-2">¿Necesitas Ayuda?</h2>
                <p class="text-gray-300">Encuentra respuestas a las preguntas más frecuentes o contacta con nuestro equipo</p>
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                <div class="bg-blue-900 border border-blue-700 rounded-lg p-4 text-center">
                    <div class="text-3xl mb-2">❓</div>
                    <h3 class="font-semibold text-blue-300">FAQ</h3>
                    <p class="text-blue-300 text-sm">Preguntas frecuentes</p>
                </div>
                <div class="bg-green-900 border border-green-700 rounded-lg p-4 text-center">
                    <div class="text-3xl mb-2">💬</div>
                    <h3 class="font-semibold text-green-300">Contacto</h3>
                    <p class="text-green-300 text-sm">Envíanos un mensaje</p>
                </div>
                <div class="bg-red-900 border border-red-700 rounded-lg p-4 text-center">
                    <div class="text-3xl mb-2">🚨</div>
                    <h3 class="font-semibold text-red-300">Reportar</h3>
                    <p class="text-red-300 text-sm">Problemas o incidentes</p>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">❓</span>
                Preguntas Frecuentes
            </h2>

            <div class="space-y-4">
                <!-- Categoría: Registro y Verificación -->
                <div class="border-b border-gray-600 pb-4">
                    <h3 class="text-lg font-semibold text-emerald-400 mb-4">📝 Registro y Verificación</h3>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cómo me registro en Yarok.app?</h4>
                        <p class="text-gray-300 text-sm">Necesitas un código de invitación de un miembro existente de la comunidad. Una vez obtenido, crea tu cuenta con email y datos personales, luego verifica tu identidad con documentación válida (DNI, pasaporte, etc.).</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Por qué es una comunidad cerrada?</h4>
                        <p class="text-gray-300 text-sm">Para garantizar seguridad y confianza. Solo personas conocidas pueden unirse, reduciendo significativamente los riesgos de fraude y estafa.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cuánto tiempo tarda la verificación?</h4>
                        <p class="text-gray-300 text-sm">La verificación inicial puede tomar entre 24-48 horas. Una vez aprobado, tendrás acceso completo a la plataforma.</p>
                    </div>
                </div>

                <!-- Categoría: Operaciones -->
                <div class="border-b border-gray-600 pb-4">
                    <h3 class="text-lg font-semibold text-emerald-400 mb-4">💱 Operaciones y Trading</h3>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cómo publicar una oferta?</h4>
                        <p class="text-gray-300 text-sm">En la sección "Crear Oferta", selecciona si quieres comprar o vender, indica el monto en USD, precio en ARS, ubicación y horario disponible. La oferta se publicará inmediatamente.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cuánto cobra Yarok.app por comisión?</h4>
                        <p class="text-gray-300 text-sm">0.15% por cada lado en operaciones de dólares (comprador y vendedor pagan 0.15% cada uno). Las comisiones se aplican automáticamente al concretar la transacción.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cómo coordino la entrega?</h4>
                        <p class="text-gray-300 text-sm">Una vez aceptada la oferta, usa el chat integrado para acordar lugar, horario y condiciones de entrega. Siempre prioriza lugares públicos y conocidos.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Qué pasa si no recibo el pago/dinero?</h4>
                        <p class="text-gray-300 text-sm">Reporta inmediatamente la disputa desde la operación. Un moderador revisará el caso y tomará una decisión basada en las evidencias proporcionadas.</p>
                    </div>
                </div>

                <!-- Categoría: Seguridad -->
                <div class="border-b border-gray-600 pb-4">
                    <h3 class="text-lg font-semibold text-emerald-400 mb-4">🔒 Seguridad y Confianza</h3>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cómo funciona el sistema de calificaciones?</h4>
                        <p class="text-gray-300 text-sm">Después de cada operación completada, calificás al otro usuario del 1 al 5 estrellas y dejás un comentario. Estas calificaciones construyen la reputación del usuario.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Qué hago si sospecho de un usuario?</h4>
                        <p class="text-gray-300 text-sm">No procedas con la operación. Reporta al usuario desde su perfil o contacta inmediatamente al soporte. Mejor prevenir que lamentar.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Es seguro operar con extraños?</h4>
                        <p class="text-gray-300 text-sm">Recomendamos operar solo con personas conocidas. Aunque tenemos verificaciones, el intercambio de dinero en efectivo siempre tiene riesgos inherentes.</p>
                    </div>
                </div>

                <!-- Categoría: Técnico -->
                <div>
                    <h3 class="text-lg font-semibold text-emerald-400 mb-4">⚙️ Soporte Técnico</h3>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cómo instalo la app en mi teléfono?</h4>
                        <p class="text-gray-300 text-sm">Yarok.app es una PWA (Progressive Web App). En Chrome/Safari, toca el menú (tres puntos) y selecciona "Agregar a pantalla de inicio".</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Funciona sin conexión a internet?</h4>
                        <p class="text-gray-300 text-sm">La app se puede usar offline para ver información ya cargada, pero necesitas conexión para publicar ofertas, chatear o completar operaciones.</p>
                    </div>

                    <div class="faq-item bg-gray-700 border border-gray-600 rounded-lg p-4 mb-3">
                        <h4 class="font-semibold text-white mb-2">¿Cómo recupero mi contraseña?</h4>
                        <p class="text-gray-300 text-sm">En la pantalla de login, toca "Olvidé mi contraseña" e ingresa tu email. Recibirás instrucciones para crear una nueva contraseña.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">💬</span>
                ¿No encontraste lo que buscas?
            </h2>

            <div class="bg-blue-900 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-blue-300">
                    Si tu pregunta no está en las FAQ anteriores, envíanos un mensaje y te responderemos lo antes posible.
                </p>
            </div>

            <form id="contactForm" onsubmit="submitContact(event)" class="space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nombre *</label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                        <input type="email" name="email" required
                               class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Categoría *</label>
                    <select name="category" required
                            class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">Seleccionar categoría</option>
                        <option value="registro">Registro y verificación</option>
                        <option value="operaciones">Operaciones y trading</option>
                        <option value="seguridad">Seguridad y confianza</option>
                        <option value="tecnico">Soporte técnico</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Asunto *</label>
                    <input type="text" name="subject" required
                           class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Mensaje *</label>
                    <textarea name="message" rows="5" required
                              class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                              placeholder="Describe tu consulta o problema..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition">
                        📤 Enviar Mensaje
                    </button>
                    <a href="reportar_problema.php" class="bg-red-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-red-700 transition">
                        🚨 Reportar Problema
                    </a>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="bg-emerald-900 border border-emerald-700 rounded-2xl p-6 text-center fade-in">
            <h3 class="text-lg font-semibold text-emerald-300 mb-2">¿Necesitas ayuda urgente?</h3>
            <p class="text-emerald-300 mb-4">Para casos urgentes o disputas activas, contacta directamente al soporte.</p>
            <a href="contacto.php" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition inline-block">
                Contactar Soporte
            </a>
        </div>
    </main>

    <script>
        // Fallback definition of YarokMessages in case include fails
        if (typeof YarokMessages === 'undefined') {
            class YarokMessages {
                static success(title, text = "", callback = null) {
                    alert(title + (text ? '\n' + text : ''));
                    if (callback) callback();
                }
                static error(title, text = "", callback = null) {
                    alert('Error: ' + title + (text ? '\n' + text : ''));
                    if (callback) callback();
                }
                static warning(title, text = "", callback = null) {
                    alert('Advertencia: ' + title + (text ? '\n' + text : ''));
                    if (callback) callback();
                }
                static info(title, text = "", callback = null) {
                    alert('Info: ' + title + (text ? '\n' + text : ''));
                    if (callback) callback();
                }
            }
        }

        function submitContact(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                category: formData.get('category'),
                subject: formData.get('subject'),
                message: formData.get('message')
            };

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
                    YarokMessages.success('Mensaje enviado exitosamente', 'Te responderemos pronto.');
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

        // Expandir/colapsar FAQ items
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.toggle('expanded');
            });
        });
    </script>
</body>
</html>