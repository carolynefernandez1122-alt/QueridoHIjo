# 📝 Blog Module - Guía de Configuración Completa

Esta guía te ayudará a configurar el módulo de blog automatizado con IA para QueridoHijo.

## 📋 Tabla de Contenidos

1. [Requisitos Previos](#requisitos-previos)
2. [Configuración OpenAI](#1-configuración-openai)
3. [Configuración Telegram Bot](#2-configuración-telegram-bot)
4. [Configuración Facebook API](#3-configuración-facebook-api)
5. [Configuración Variables de Entorno](#4-configuración-variables-de-entorno)
6. [Configuración CRON Jobs](#5-configuración-cron-jobs)
7. [Pruebas del Sistema](#6-pruebas-del-sistema)
8. [Resolución de Problemas](#7-resolución-de-problemas)

---

## Requisitos Previos

- PHP 8.3+
- Composer instalado
- Symfony CLI
- MySQL/MariaDB configurado
- Acceso al servidor para configurar CRON jobs
- Una cuenta de Facebook con una página de empresa creada

---

## 1. Configuración OpenAI

### 1.1. Crear cuenta y obtener API Key

1. Ve a https://platform.openai.com/signup
2. Crea una cuenta o inicia sesión
3. Ve a **API Keys**: https://platform.openai.com/api-keys
4. Haz clic en **"Create new secret key"**
5. Dale un nombre descriptivo: "QueridoHijo Blog"
6. **¡IMPORTANTE!** Copia la clave inmediatamente (solo se muestra una vez)
7. Guarda la clave en un lugar seguro

### 1.2. Configurar límites de uso (recomendado)

1. Ve a **Settings** → **Limits**: https://platform.openai.com/settings/organization/limits
2. Configura un límite mensual para controlar gastos
3. Ejemplo: $10-20/mes es suficiente para 30 artículos/mes

### 1.3. Estimación de costos

**Por artículo generado:**
- GPT-5-nano (texto): ~$0.05-0.10 por artículo (1500-2000 tokens)
- DALL-E 3 (imagen): ~$0.04-0.08 por imagen (1024x1024)
- **Total estimado**: ~$0.10-0.20 por artículo
- **Costo mensual (30 artículos)**: ~$3-6

---

## 2. Configuración Telegram Bot

### 2.1. Crear el bot con BotFather

1. Abre Telegram en tu teléfono o desktop
2. Busca **@BotFather** (verificado con check azul)
3. Inicia una conversación con `/start`
4. Crea un nuevo bot con el comando:
   ```
   /newbot
   ```
5. BotFather te preguntará:
   - **Nombre del bot**: "QueridoHijo Blog Manager" (puede ser cualquier nombre)
   - **Username del bot**: "queridohijo_blog_bot" (debe terminar en `_bot` y ser único)

6. **¡Guarda el token!** BotFather te dará un token como:
   ```
   123456789:ABCdefGHIjklMNOpqrsTUVwxyz1234567890
   ```

### 2.2. Configurar el bot

1. Configura una descripción:
   ```
   /setdescription
   ```
   Texto sugerido: "Bot para gestionar la validación de artículos del blog de QueridoHijo"

2. Configura los comandos:
   ```
   /setcommands
   ```
   Lista de comandos:
   ```
   start - Iniciar el bot
   help - Ver ayuda
   ```

### 2.3. Obtener tu Chat ID

1. Inicia una conversación con tu bot (busca el username que creaste)
2. Envía cualquier mensaje al bot (ej: "/start")
3. Abre en tu navegador:
   ```
   https://api.telegram.org/bot<TU_TOKEN>/getUpdates
   ```
   Reemplaza `<TU_TOKEN>` con el token que te dio BotFather

4. Busca el campo `"chat":{"id":` - ese número es tu CHAT_ID
   Ejemplo de respuesta:
   ```json
   {
     "ok": true,
     "result": [{
       "update_id": 123456789,
       "message": {
         "message_id": 1,
         "from": {"id": 987654321, ...},
         "chat": {"id": 987654321, ...},  <-- Este es tu CHAT_ID
         "text": "/start"
       }
     }]
   }
   ```

### 2.4. Configurar Webhook (opcional - para producción)

Si quieres respuestas instantáneas a los botones, configura un webhook:

```bash
curl -F "url=https://tudominio.com/api/blog/telegram/webhook" \
     https://api.telegram.org/bot<TU_TOKEN>/setWebhook
```

**Nota**: Para desarrollo local, puedes probar sin webhook. Los botones funcionarán, pero sin respuesta instantánea.

---

## 3. Configuración Facebook API

### 3.1. Crear una aplicación en Meta Developers

1. Ve a https://developers.facebook.com/
2. Inicia sesión con tu cuenta de Facebook
3. Haz clic en **"Mis aplicaciones"** → **"Crear aplicación"**
4. Selecciona **"Empresa"** como tipo de aplicación
5. Nombre de la app: "QueridoHijo Blog Manager"
6. Email de contacto: tu email
7. Haz clic en **"Crear aplicación"**

### 3.2. Añadir el producto "Facebook Login"

1. En el panel de tu aplicación, busca **"Facebook Login"**
2. Haz clic en **"Configurar"**
3. Selecciona **"Web"**
4. URL del sitio: `https://tudominio.com` (o `http://localhost:8001` para desarrollo)

### 3.3. Obtener el Page Access Token

1. Ve a **Herramientas** → **Explorador de la Graph API**
2. Selecciona tu aplicación en el menú desplegable
3. Haz clic en **"Obtener token de usuario"**
4. Marca estos permisos:
   - `pages_show_list`
   - `pages_read_engagement`
   - `pages_manage_posts`
   - `publish_to_groups` (opcional)

5. Haz clic en **"Generar token de acceso"**
6. Copia el **User Access Token** (temporal)

### 3.4. Convertir a Page Access Token (permanente)

1. Ve a https://developers.facebook.com/tools/explorer/
2. En "User or Page", selecciona **tu página de Facebook**
3. El token que aparece ahora es tu **Page Access Token**
4. **Copia este token** - este es el que necesitas para `.env`

### 3.5. Obtener el Page ID

**Opción 1 - Desde Facebook:**
1. Ve a tu página de Facebook
2. Haz clic en **"Configuración"**
3. En la barra lateral izquierda, haz clic en **"Acerca de"**
4. El **Page ID** aparece en la parte inferior

**Opción 2 - Desde Graph API Explorer:**
1. Ve a https://developers.facebook.com/tools/explorer/
2. Escribe en el campo de consulta: `me/accounts`
3. Haz clic en **"Enviar"**
4. Busca tu página en la respuesta - el campo `"id"` es tu Page ID

### 3.6. Configurar permisos de la app (para producción)

**⚠️ IMPORTANTE para producción:**

1. Tu app estará en **"Modo de desarrollo"** por defecto
2. En modo desarrollo, solo tú puedes usar la app
3. Para publicar en producción:
   - Ve a **Configuración** → **Básica**
   - Completa la **Política de privacidad** (URL)
   - Solicita revisión de permisos: `pages_manage_posts`
   - Una vez aprobado, cambia a **"Modo activo"**

**Para desarrollo/testing:**
- Puedes dejar la app en modo desarrollo
- Funcionará solo para tu cuenta

---

## 4. Configuración Variables de Entorno

### 4.1. Configurar el archivo `.env`

Abre el archivo `.env` en la raíz de tu proyecto y actualiza estas variables:

```env
###> blog module - openai, telegram, facebook ###
# OpenAI API Configuration
OPENAI_API_KEY=sk-proj-TU_CLAVE_OPENAI_AQUI
OPENAI_MODEL=gpt-5-nano
OPENAI_IMAGE_MODEL=dall-e-3

# Telegram Bot Configuration
TELEGRAM_BOT_TOKEN=123456789:ABCdefGHIjklMNOpqrsTUVwxyz1234567890
TELEGRAM_CHAT_ID=987654321

# Facebook Graph API Configuration
FACEBOOK_PAGE_ID=123456789012345
FACEBOOK_ACCESS_TOKEN=EAABsbCS1iHgBO7ZC8wequi8FZAn...
FACEBOOK_API_VERSION=v21.0

# Blog Base URL (usado para links en notificaciones y Facebook)
BLOG_BASE_URL=https://tudominio.com
# Para desarrollo local:
# BLOG_BASE_URL=http://127.0.0.1:8001
###< blog module - openai, telegram, facebook ###
```

### 4.2. Variables explicadas

| Variable | Descripción | Ejemplo |
|----------|-------------|---------|
| `OPENAI_API_KEY` | Tu clave API de OpenAI | `sk-proj-...` |
| `OPENAI_MODEL` | Modelo de texto a usar | `gpt-5-nano` |
| `OPENAI_IMAGE_MODEL` | Modelo de imagen a usar | `dall-e-3` |
| `TELEGRAM_BOT_TOKEN` | Token de tu bot de Telegram | `123456:ABC...` |
| `TELEGRAM_CHAT_ID` | Tu Chat ID de Telegram | `987654321` |
| `FACEBOOK_PAGE_ID` | ID de tu página de Facebook | `123456789012345` |
| `FACEBOOK_ACCESS_TOKEN` | Page Access Token de Facebook | `EAAB...` |
| `FACEBOOK_API_VERSION` | Versión de la API (generalmente v21.0) | `v21.0` |
| `BLOG_BASE_URL` | URL base de tu sitio | `https://queridohijo.es` |

### 4.3. Verificar configuración de services.yaml

El archivo `config/services.yaml` debe tener estos bindings (ya están configurados):

```yaml
services:
    App\Service\OpenAIService:
        arguments:
            $apiKey: '%env(OPENAI_API_KEY)%'
            $model: '%env(OPENAI_MODEL)%'
            $imageModel: '%env(OPENAI_IMAGE_MODEL)%'

    App\Service\TelegramService:
        arguments:
            $botToken: '%env(TELEGRAM_BOT_TOKEN)%'
            $chatId: '%env(TELEGRAM_CHAT_ID)%'

    App\Service\FacebookService:
        arguments:
            $pageId: '%env(FACEBOOK_PAGE_ID)%'
            $accessToken: '%env(FACEBOOK_ACCESS_TOKEN)%'
            $apiVersion: '%env(FACEBOOK_API_VERSION)%'
            $blogBaseUrl: '%env(BLOG_BASE_URL)%'
```

---

## 5. Configuración CRON Jobs

Los CRON jobs son tareas programadas que ejecutan comandos automáticamente.

### 5.1. Acceder a la configuración de CRON

**En Linux/Ubuntu:**
```bash
crontab -e
```

**En hosting compartido:**
- Ve al panel de control (cPanel, Plesk, etc.)
- Busca la sección "CRON Jobs" o "Tareas programadas"

### 5.2. Añadir los CRON jobs

Añade estas dos líneas al final del archivo:

```cron
# Generar artículo de blog todos los días a las 22:00
0 22 * * * cd /ruta/completa/a/tu/proyecto && php bin/console app:blog:generate >> /var/log/queridohijo/blog-generate.log 2>&1

# Publicar artículos aprobados todos los días a las 10:00
0 10 * * * cd /ruta/completa/a/tu/proyecto && php bin/console app:blog:publish >> /var/log/queridohijo/blog-publish.log 2>&1
```

**⚠️ Importante**: Reemplaza `/ruta/completa/a/tu/proyecto` con la ruta absoluta a tu proyecto.

**Ejemplo real:**
```cron
0 22 * * * cd /home/usuario/queridoHijo && php bin/console app:blog:generate >> /var/log/queridohijo/blog-generate.log 2>&1
0 10 * * * cd /home/usuario/queridoHijo && php bin/console app:blog:publish >> /var/log/queridohijo/blog-publish.log 2>&1
```

### 5.3. Crear directorio de logs

```bash
sudo mkdir -p /var/log/queridohijo
sudo chown www-data:www-data /var/log/queridohijo
# O si usas tu usuario:
sudo chown tu_usuario:tu_usuario /var/log/queridohijo
```

### 5.4. Explicación del formato CRON

```
┌───────────── minuto (0 - 59)
│ ┌─────────── hora (0 - 23)
│ │ ┌───────── día del mes (1 - 31)
│ │ │ ┌─────── mes (1 - 12)
│ │ │ │ ┌───── día de la semana (0 - 7) (0 y 7 = domingo)
│ │ │ │ │
* * * * * comando a ejecutar
```

**Ejemplos útiles:**
```cron
# Cada día a las 22:00
0 22 * * *

# Cada día a las 10:00
0 10 * * *

# Lunes a viernes a las 14:30
30 14 * * 1-5

# Cada 2 horas
0 */2 * * *
```

### 5.5. Verificar que los CRON funcionan

```bash
# Ver logs de generación
tail -f /var/log/queridohijo/blog-generate.log

# Ver logs de publicación
tail -f /var/log/queridohijo/blog-publish.log

# Listar CRON jobs activos
crontab -l
```

### 5.6. Testing manual de los comandos

Antes de confiar en los CRON, prueba los comandos manualmente:

```bash
# Generar un artículo
php bin/console app:blog:generate

# Con categoría específica
php bin/console app:blog:generate --category="Consejos para Familias"

# Sin notificación Telegram (útil para testing)
php bin/console app:blog:generate --no-notification

# Publicar artículos aprobados
php bin/console app:blog:publish

# Publicar un artículo específico (útil para testing)
php bin/console app:blog:publish --force-id=1
```

---

## 6. Pruebas del Sistema

### 6.1. Workflow completo de prueba

#### Paso 1: Generar un artículo manualmente

```bash
php bin/console app:blog:generate --category="Consejos para Familias"
```

**Resultado esperado:**
- ✅ Artículo creado en base de datos con status `draft`
- ✅ Imagen generada y guardada en `/public/uploads/blog/`
- ✅ Notificación enviada a Telegram con botones

#### Paso 2: Revisar en Telegram

1. Abre Telegram
2. Busca tu bot
3. Deberías ver un mensaje con:
   - Título del artículo
   - Categoría
   - Extracto
   - Link para preview
   - Botones: ✅ Publier y ❌ Rejeter

#### Paso 3: Ver preview del artículo

1. Haz clic en el link de preview en Telegram
2. Se abrirá en tu navegador
3. Verifica:
   - Contenido del artículo
   - Imagen generada
   - Meta información SEO
   - Preview del post de Facebook

#### Paso 4: Aprobar el artículo

1. En Telegram, haz clic en **✅ Publier**
2. Verifica en la base de datos que el status cambió a `approved`:
   ```bash
   mysql -u admin -p queridohijo -e "SELECT id, title, status FROM blog_post ORDER BY id DESC LIMIT 1;"
   ```

#### Paso 5: Publicar el artículo

```bash
php bin/console app:blog:publish --force-id=1
```

**Resultado esperado:**
- ✅ Status cambia a `published`
- ✅ Se establece `publishedAt` a fecha actual
- ✅ Se publica en Facebook
- ✅ Se guarda `facebookPostId`
- ✅ Notificación de éxito en Telegram

#### Paso 6: Verificar en el sitio web

1. Ve a `http://127.0.0.1:8001/blog`
2. El artículo debe aparecer en la lista
3. Haz clic para ver el artículo completo
4. Verifica:
   - Título, imagen, contenido
   - Meta tags (ver fuente HTML)
   - Botones de compartir funcionan

#### Paso 7: Verificar en Facebook

1. Ve a tu página de Facebook
2. Verifica que se publicó el post con:
   - Imagen generada
   - Texto del post (facebookPostContent)
   - Link al artículo

### 6.2. Verificar sitemap

```bash
# Ver el sitemap generado
curl http://127.0.0.1:8001/sitemap.xml
```

Verifica que el artículo aparece en el sitemap.

### 6.3. Testing de búsqueda

1. Ve a `http://127.0.0.1:8001/blog`
2. Usa la barra de búsqueda
3. Busca palabras clave del artículo
4. Verifica que aparece en los resultados

---

## 7. Resolución de Problemas

### 7.1. Error: "OpenAI API Key is invalid"

**Causa**: La clave API de OpenAI no es válida o no está configurada

**Solución:**
1. Verifica que copiaste la clave completa (comienza con `sk-proj-`)
2. Verifica que no hay espacios extra en `.env`
3. Prueba la clave manualmente:
   ```bash
   curl https://api.openai.com/v1/models \
     -H "Authorization: Bearer TU_CLAVE_OPENAI"
   ```
4. Si no funciona, genera una nueva clave en OpenAI

### 7.2. Error: "Telegram Bot Token is invalid"

**Causa**: El token del bot de Telegram no es válido

**Solución:**
1. Verifica que copiaste el token completo de @BotFather
2. Prueba el token manualmente:
   ```bash
   curl https://api.telegram.org/botTU_TOKEN/getMe
   ```
3. Si no funciona, revoca el token viejo y crea uno nuevo con `/revoke` en @BotFather

### 7.3. No recibo notificaciones en Telegram

**Causa**: Chat ID incorrecto o bot no iniciado

**Solución:**
1. Verifica que iniciaste una conversación con el bot (envía `/start`)
2. Obtén el Chat ID correcto siguiendo el paso 2.3
3. Verifica en logs:
   ```bash
   tail -f var/log/dev.log | grep Telegram
   ```

### 7.4. Error al publicar en Facebook

**Posibles causas:**
- Token expirado
- Permisos insuficientes
- App en modo desarrollo

**Solución:**
1. Verifica que el token es un **Page Access Token**, no un User Token
2. Verifica los permisos (debe tener `pages_manage_posts`)
3. Prueba manualmente con Graph API Explorer
4. Verifica los logs:
   ```bash
   tail -f var/log/dev.log | grep Facebook
   ```

### 7.5. Imagen no se genera

**Causa**: Error en DALL-E o prompt muy restrictivo

**Solución:**
1. Verifica que tienes créditos en OpenAI
2. Los prompts de DALL-E tienen restricciones - evita contenido sensible
3. Verifica logs:
   ```bash
   tail -f var/log/dev.log | grep DALL-E
   ```
4. Puedes probar con una imagen local temporalmente

### 7.6. CRON job no se ejecuta

**Causa**: Ruta incorrecta o permisos insuficientes

**Solución:**
1. Verifica que la ruta es absoluta:
   ```bash
   pwd  # Desde el directorio del proyecto
   ```
2. Verifica que el usuario CRON tiene permisos:
   ```bash
   ls -la bin/console
   chmod +x bin/console  # Si es necesario
   ```
3. Verifica los logs del sistema:
   ```bash
   sudo grep CRON /var/log/syslog
   ```
4. Prueba el comando manualmente con la misma ruta que usaste en CRON

### 7.7. Comandos útiles de debugging

```bash
# Ver logs de Symfony
tail -f var/log/dev.log

# Limpiar caché
php bin/console cache:clear

# Verificar configuración de servicios
php bin/console debug:container OpenAIService
php bin/console debug:container TelegramService
php bin/console debug:container FacebookService

# Ver todas las rutas
php bin/console debug:router | grep blog

# Ver estructura de base de datos
php bin/console doctrine:schema:validate

# Ver entidades
php bin/console doctrine:mapping:info
```

---

## 8. Checklist Final de Configuración

Antes de poner en producción, verifica:

- [ ] `.env` configurado con todas las API keys
- [ ] OpenAI API Key válida y con créditos
- [ ] Telegram Bot creado y Chat ID obtenido
- [ ] Facebook App creada con Page Access Token permanente
- [ ] Permisos de Facebook verificados (`pages_manage_posts`)
- [ ] CRON jobs configurados (22h y 10h)
- [ ] Directorio de logs creado con permisos correctos
- [ ] Directorio de uploads (`public/uploads/blog/`) con permisos de escritura
- [ ] Prueba manual de generación exitosa
- [ ] Prueba manual de publicación exitosa
- [ ] Verificación de notificaciones Telegram
- [ ] Verificación de publicación en Facebook
- [ ] Sitemap incluye artículos del blog
- [ ] Meta tags y Open Graph funcionando
- [ ] Búsqueda de artículos funciona

---

## 9. Mantenimiento y Monitoreo

### 9.1. Monitoreo diario

```bash
# Ver últimos artículos generados
mysql -u admin -p queridohijo -e "SELECT id, title, status, created_at FROM blog_post ORDER BY id DESC LIMIT 10;"

# Ver logs de generación de hoy
tail -100 /var/log/queridohijo/blog-generate.log

# Ver logs de publicación de hoy
tail -100 /var/log/queridohijo/blog-publish.log
```

### 9.2. Estadísticas

```bash
# Contar artículos por estado
mysql -u admin -p queridohijo -e "SELECT status, COUNT(*) as total FROM blog_post GROUP BY status;"

# Ver artículos más vistos
mysql -u admin -p queridohijo -e "SELECT title, views, published_at FROM blog_post WHERE status='published' ORDER BY views DESC LIMIT 10;"
```

### 9.3. Backup

Configura un backup diario de:
1. Base de datos (`queridohijo`)
2. Imágenes generadas (`public/uploads/blog/`)
3. Logs (`/var/log/queridohijo/`)

---

## 10. Contacto y Soporte

Si tienes problemas o dudas:

1. **Revisa la documentación técnica**: `BLOG_MODULE_SPECS.md`
2. **Verifica los logs**: `var/log/dev.log` y `/var/log/queridohijo/`
3. **Consulta la documentación oficial**:
   - OpenAI: https://platform.openai.com/docs
   - Telegram Bots: https://core.telegram.org/bots
   - Facebook Graph API: https://developers.facebook.com/docs/graph-api

---

**¡Felicidades! Tu módulo de blog automatizado con IA está listo para funcionar. 🎉**
