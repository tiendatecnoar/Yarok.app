# Guía de Deployment - Yarok.app

## 🚀 Despliegue en Producción

### 1. Configuración del Dominio

Cuando subas la aplicación a producción, necesitas configurar las URLs correctamente. La aplicación detecta automáticamente si está en localhost o producción, pero puedes forzar configuraciones específicas.

#### Archivo `.env` de Producción

```bash
# Configuración de Base de Datos
DB_HOST=tu-servidor-mysql.com
DB_NAME=tu_base_datos
DB_USER=tu_usuario_db
DB_PASS=tu_password_db

# Configuración SMTP
SMTP_HOST=smtp.tu-dominio.com
SMTP_USER=tu-email@tu-dominio.com
SMTP_PASS=tu-password-smtp

# Email del administrador
ADMIN_EMAIL=admin@tu-dominio.com

# Configuración de Dominio (opcional - se detecta automáticamente)
# APP_DOMAIN=tu-dominio.com
# APP_PROTOCOL=https
```

### 2. URLs que se Configuran Automáticamente

La aplicación usa la clase `AppConfig` para manejar todas las URLs:

- **URLs de verificación de email**: Se generan automáticamente según el dominio
- **URLs de referidos**: `https://tu-dominio.com/register.php?ref=ALIAS`
- **URLs de API**: `https://tu-dominio.com/api/`
- **URLs públicas**: `https://tu-dominio.com/` (sin `/public`)

### 3. Archivos que NO Necesitan Cambios

Los siguientes archivos ya están preparados para producción:

- ✅ `public/register.php` - URLs automáticas
- ✅ `public/forgot_password.php` - URLs automáticas
- ✅ `public/perfil.php` - URLs de referidos automáticas
- ✅ `includes/email_sender.php` - Todas las URLs en emails
- ✅ `api/contact.php` - Emails de contacto
- ✅ `api/report_problem.php` - Emails de reportes

### 4. Estructura de Archivos en el Servidor

```
tu-dominio.com/
├── .env                    # Configuración específica del servidor
├── .htaccess              # Reglas de reescritura
├── index.php              # Landing page
├── centro_ayuda.php       # Centro de ayuda público
├── contacto.php           # Contacto público
├── reportar_problema.php  # Reportar problemas público
├── terminos.php           # Términos y condiciones público
├── api/                   # APIs
├── public/                # App principal (requiere login)
├── includes/              # Librerías compartidas
├── vendor/                # Dependencias Composer
└── assets/                # Recursos estáticos
```

### 5. Configuración del Servidor Web

#### Apache (.htaccess)

```apache
RewriteEngine On

# Redirigir HTTP a HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Redirigir www a no-www (opcional)
RewriteCond %{HTTP_HOST} ^www\.(.*)$ [NC]
RewriteRule ^(.*)$ https://%1/$1 [R=301,L]

# Reglas de reescritura principales
RewriteRule ^api/(.*)$ api/$1 [L]
RewriteRule ^public/(.*)$ public/$1 [L]
RewriteRule ^includes/(.*)$ includes/$1 [L]

# Página por defecto
DirectoryIndex index.php
```

#### Nginx (nginx.conf)

```nginx
server {
    listen 80;
    server_name tu-dominio.com www.tu-dominio.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name tu-dominio.com www.tu-dominio.com;

    # SSL configuration
    ssl_certificate /path/to/ssl/cert.pem;
    ssl_certificate_key /path/to/ssl/private.key;

    root /var/www/html/yarok.app;
    index index.php;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

### 6. Checklist de Deployment

- [ ] Subir todos los archivos al servidor
- [ ] Configurar archivo `.env` con datos de producción
- [ ] Configurar base de datos MySQL
- [ ] Ejecutar script de creación de tablas: `scripts/create_support_tables.php`
- [ ] Configurar SSL/HTTPS
- [ ] Configurar SMTP para emails
- [ ] Probar registro de usuarios
- [ ] Probar envío de emails
- [ ] Probar APIs de contacto y reportes
- [ ] Verificar que todas las URLs funcionen correctamente

### 7. Solución de Problemas Comunes

#### URLs incorrectas en emails
- Verificar que el dominio esté configurado correctamente en `.env`
- La aplicación detecta automáticamente el dominio desde `$_SERVER['HTTP_HOST']`

#### Emails no se envían
- Verificar configuración SMTP en `.env`
- Revisar logs del servidor de email
- Probar con un servicio como SendGrid o Mailgun

#### Errores 404 en APIs
- Verificar que las rutas estén configuradas correctamente en el servidor web
- Asegurarse de que la carpeta `api/` sea accesible

#### Problemas con PWA
- Verificar que `public/manifest.json` tenga las URLs correctas
- Asegurarse de que el service worker esté registrado correctamente

### 8. Monitoreo Post-Deployment

- Monitorear logs de errores de PHP
- Verificar que los emails se envíen correctamente
- Probar todas las funcionalidades críticas
- Monitorear el rendimiento de la base de datos

---

## 📞 Soporte

Si tienes problemas durante el deployment, contacta al equipo de desarrollo o revisa los logs de error del servidor.