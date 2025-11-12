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
    <title>Reportar Problema - Yarok.app</title>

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
            <h1 class="text-2xl font-bold text-red-400">Reportar Problema</h1>
            <div class="w-6"></div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto p-4 pb-24 space-y-8">
        <!-- Introducción -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-red-400 mb-2">🚨 Reportar un Problema</h2>
                <p class="text-gray-300">Ayúdanos a mantener la plataforma segura reportando incidentes, fraudes o problemas técnicos.</p>
            </div>

            <div class="bg-red-900 border-l-4 border-red-400 p-4 mb-6">
                <p class="text-red-300 font-medium mb-2">⚠️ Información Importante:</p>
                <ul class="list-disc list-inside text-red-300 space-y-1">
                    <li>Proporciona toda la información posible para investigar el caso</li>
                    <li>Los reportes falsos pueden resultar en suspensión de cuenta</li>
                    <li>Los casos se revisan en un plazo de 24-48 horas</li>
                    <li>Para disputas activas, también puedes reportar desde la operación</li>
                </ul>
            </div>
        </div>

        <!-- Report Form -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="text-2xl mr-2">📝</span>
                Detalles del Reporte
            </h2>

            <form id="reportForm" onsubmit="submitReport(event)" class="space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nombre *</label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                               placeholder="Tu nombre completo">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                        <input type="email" name="email" required
                               class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                               placeholder="tu@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Tipo de Problema *</label>
                    <select name="problem_type" required
                            class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="">Seleccionar tipo de problema</option>
                        <option value="fraud">Posible Fraude o Estafa</option>
                        <option value="security">Problema de Seguridad</option>
                        <option value="harassment">Acoso o Comportamiento Inapropiado</option>
                        <option value="technical">Problema Técnico</option>
                        <option value="payment">Problema con Pago/Entrega</option>
                        <option value="account">Problema con Cuenta</option>
                        <option value="dispute">Disputa en Operación</option>
                        <option value="other">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">ID de Operación (si aplica)</label>
                    <input type="text" name="operation_id"
                           class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                           placeholder="ID de la operación involucrada (opcional)">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Usuario Reportado (si aplica)</label>
                    <input type="text" name="reported_user"
                           class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                           placeholder="Nombre o ID del usuario involucrado (opcional)">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Asunto *</label>
                    <input type="text" name="subject" required
                           class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                           placeholder="Breve descripción del problema">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Descripción Detallada *</label>
                    <textarea name="description" rows="6" required
                              class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                              placeholder="Describe el problema con el mayor detalle posible. Incluye fechas, horarios, conversaciones, montos, etc."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Evidencia (opcional)</label>
                    <textarea name="evidence" rows="3"
                              class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500"
                              placeholder="Enlaces a capturas de pantalla, conversaciones, comprobantes, etc."></textarea>
                </div>

                <div class="bg-gray-700 border border-gray-600 rounded-lg p-4">
                    <label class="flex items-start">
                        <input type="checkbox" name="accuracy" required class="mt-1 mr-3">
                        <span class="text-sm text-gray-300">
                            Confirmo que la información proporcionada es veraz y precisa. Los reportes falsos pueden resultar en suspensión de mi cuenta.
                        </span>
                    </label>
                </div>

                <div class="bg-yellow-900 border border-yellow-700 rounded-lg p-4">
                    <h4 class="font-medium text-yellow-300 mb-2">📞 Contacto de Seguimiento</h4>
                    <p class="text-yellow-300 text-sm">
                        Un moderador puede contactarte para solicitar información adicional. Asegúrate de que tu email esté correcto.
                    </p>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-red-700 transition">
                        🚨 Enviar Reporte
                    </button>
                    <a href="centro_ayuda.php" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-blue-700 transition">
                        ❓ Centro de Ayuda
                    </a>
                    <a href="contacto.php" class="bg-green-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-green-700 transition">
                        💬 Contacto General
                    </a>
                </div>
            </form>
        </div>

        <!-- Información Adicional -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Qué Reportar -->
            <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <span class="text-xl mr-2">🔍</span>
                    Qué Debes Reportar
                </h3>
                <div class="space-y-3">
                    <div class="flex items-start p-3 bg-red-900 border border-red-700 rounded-lg">
                        <span class="text-lg mr-3">💰</span>
                        <div>
                            <div class="font-medium text-red-300">Fraude o Estafa</div>
                            <div class="text-red-300 text-sm">Ofertas falsas, no entrega de dinero</div>
                        </div>
                    </div>
                    <div class="flex items-start p-3 bg-orange-900 border border-orange-700 rounded-lg">
                        <span class="text-lg mr-3">👤</span>
                        <div>
                            <div class="font-medium text-orange-300">Comportamiento</div>
                            <div class="text-orange-300 text-sm">Acoso, amenazas, lenguaje ofensivo</div>
                        </div>
                    </div>
                    <div class="flex items-start p-3 bg-yellow-900 border border-yellow-700 rounded-lg">
                        <span class="text-lg mr-3">🔧</span>
                        <div>
                            <div class="font-medium text-yellow-300">Técnico</div>
                            <div class="text-yellow-300 text-sm">Bugs, errores, problemas de funcionamiento</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Proceso de Revisión -->
            <div class="bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-700 fade-in">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <span class="text-xl mr-2">⚖️</span>
                    Proceso de Revisión
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">1</div>
                        <div>
                            <div class="font-medium text-white">Recepción</div>
                            <div class="text-gray-300 text-sm">Tu reporte es registrado</div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">2</div>
                        <div>
                            <div class="font-medium text-white">Análisis</div>
                            <div class="text-gray-300 text-sm">Moderadores revisan el caso</div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">3</div>
                        <div>
                            <div class="font-medium text-white">Investigación</div>
                            <div class="text-gray-300 text-sm">Se recopila evidencia adicional</div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">4</div>
                        <div>
                            <div class="font-medium text-white">Resolución</div>
                            <div class="text-gray-300 text-sm">Se toma una decisión y se informa</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-red-900 border border-red-700 rounded-2xl p-6 text-center fade-in">
            <h3 class="text-lg font-semibold text-red-300 mb-2">¿Es una emergencia?</h3>
            <p class="text-red-300 mb-4">Si hay riesgo inminente de pérdida de dinero o seguridad personal, contacta inmediatamente a las autoridades locales.</p>
            <div class="text-red-300 text-sm">
                <p>Recuerda: Yarok.app es una plataforma tecnológica y no custodiamos fondos.</p>
            </div>
        </div>
    </main>

    <script>
        function submitReport(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                problem_type: formData.get('problem_type'),
                operation_id: formData.get('operation_id'),
                reported_user: formData.get('reported_user'),
                subject: formData.get('subject'),
                description: formData.get('description'),
                evidence: formData.get('evidence'),
                accuracy: formData.get('accuracy') ? true : false
            };

            // Validar confirmación de veracidad
            if (!data.accuracy) {
                YarokMessages.warning('Debes confirmar que la información es veraz para enviar el reporte.');
                return;
            }

            // Mostrar loading
            const submitBtn = event.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = '⏳ Enviando reporte...';

            fetch('api/report_problem.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    YarokMessages.success('Reporte enviado exitosamente', 'ID del reporte: ' + data.report_id + '. Te contactaremos pronto.');
                    event.target.reset();
                } else {
                    YarokMessages.error('Error al enviar reporte', data.message || 'Error desconocido');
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