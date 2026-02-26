# 🎯 Cómo configurar Face++ - Guía paso a paso (5 minutos)

## ¿Qué es Face++?

Face++ es un servicio que compara automáticamente si dos fotos son de la misma persona. Lo usaremos para verificar que la foto del DNI y la selfie correspondan a la misma persona.

---

## 📋 Paso 1: Registrarte en Face++ (2 minutos)

### 1.1 Ir a la página de registro

Abre tu navegador y ve a: **https://www.faceplusplus.com/**

### 1.2 Crear cuenta

1. Click en **"Sign Up"** o **"Get API Key"** (botón naranja en la parte superior)
2. Rellena el formulario:
   - **Email**: Tu email
   - **Password**: Una contraseña segura
   - **Nombre de empresa** (opcional): Puedes poner "QueridoHijo" o tu nombre
3. Click en **"Sign Up"**
4. **Revisa tu email** y confirma la cuenta (click en el link que te envían)

**💡 Nota**: Es GRATIS, no te piden tarjeta de crédito. Tienes 1,000 verificaciones gratis al mes.

---

## 🔑 Paso 2: Obtener tus credenciales (1 minuto)

### 2.1 Iniciar sesión

1. Vuelve a https://www.faceplusplus.com/
2. Click en **"Sign In"** (arriba a la derecha)
3. Introduce tu email y contraseña

### 2.2 Ir a la consola

1. Una vez dentro, click en **"Console"** en el menú superior
2. O ve directamente a: https://console.faceplusplus.com/

### 2.3 Copiar tus credenciales

Verás una página con algo así:

```
API Key: xxxxxxxxxxxxxxxxxxxxxxxxxx
API Secret: yyyyyyyyyyyyyyyyyyyyyyyyyyyy
```

**✅ COPIA ESTOS DOS VALORES** - Los necesitarás en el siguiente paso.

---

## ⚙️ Paso 3: Configurar en tu proyecto (2 minutos)

### 3.1 Abrir el archivo .env

En tu proyecto, abre el archivo `.env` (está en la raíz del proyecto: `/home/carolynefernandez/Projects/queridoHijo/.env`)

Puedes abrirlo con cualquier editor de texto o con el comando:
```bash
nano /home/carolynefernandez/Projects/queridoHijo/.env
```

### 3.2 Buscar la sección de Face++

Busca estas líneas (están al final del archivo):

```env
###> face++ api ###
# Obtén tus credenciales en https://www.faceplusplus.com/
FACEPP_API_KEY=your_api_key_here
FACEPP_API_SECRET=your_api_secret_here
###< face++ api ###
```

### 3.3 Reemplazar con tus credenciales

**Reemplaza** `your_api_key_here` y `your_api_secret_here` con los valores que copiaste:

**EJEMPLO** (estos son valores de ejemplo, usa los tuyos):
```env
###> face++ api ###
# Obtén tus credenciales en https://www.faceplusplus.com/
FACEPP_API_KEY=AbCdEfGh123456789
FACEPP_API_SECRET=XyZ987654321OpQrSt
###< face++ api ###
```

### 3.4 Guardar el archivo

- Si usas nano: `Ctrl+X`, luego `Y`, luego `Enter`
- Si usas otro editor: `Guardar` o `Save`

**⚠️ IMPORTANTE**:
- NO pongas espacios antes o después de las credenciales
- NO pongas comillas alrededor de las credenciales
- NO subas este archivo a GitHub (ya está en .gitignore)

---

## 🧪 Paso 4: Limpiar caché y probar (30 segundos)

### 4.1 Limpiar caché de Symfony

Ejecuta este comando en tu terminal:

```bash
cd /home/carolynefernandez/Projects/queridoHijo
php bin/console cache:clear
```

Deberías ver: `[OK] Cache for the "dev" environment (debug=true) was successfully cleared.`

### 4.2 Probar la verificación

1. Abre tu navegador y ve a: http://localhost:8001/cuidador/dashboard
2. Click en la pestaña **"Perfil"**
3. Baja hasta **"✓ Verificación de Identidad"**
4. Click en **"Tomar Foto del DNI"** → Toma una foto de tu DNI
5. Click en **"Abrir Cámara para Selfie"** → Toma un selfie
6. Click en **"Enviar para Verificación"**

---

## ✅ Resultados esperados

### Si todo está bien configurado:

**Opción A - Verificación exitosa (confianza >= 80%):**
```
✅ ¡Identidad verificada automáticamente! Nivel de confianza: 95.23%
```
El badge de verificación aparecerá inmediatamente.

**Opción B - Confianza baja (< 80%):**
```
⏳ La verificación automática no alcanzó el nivel de confianza requerido (65.45%).
   Tu solicitud será revisada manualmente.
```
Los archivos se guardarán para revisión manual.

### Si las credenciales están mal:

```
❌ Error de conexión con el servicio de verificación
```

**Solución**: Revisa que hayas copiado bien el API Key y API Secret en el `.env`

---

## 🔍 Verificar que está funcionando

### Opción 1: Revisar los logs

```bash
tail -f /home/carolynefernandez/Projects/queridoHijo/var/log/dev.log
```

Busca mensajes como:
- `cURL error en Face++ API` → Problema de conexión o credenciales
- `Face++ API error` → API Key inválido

### Opción 2: Ver tu uso en Face++

1. Ve a https://console.faceplusplus.com/
2. Verás un dashboard con:
   - **Llamadas realizadas hoy**: Debería incrementarse
   - **Llamadas restantes este mes**: 1000 - (llamadas realizadas)

---

## ❓ Problemas comunes

### "No se pudo extraer la imagen del DNI"
**Ya no aplica** - Ahora tomas foto directamente, no subes PDF

### "Error de conexión con el servicio de verificación"
**Solución:**
1. Verifica que las credenciales estén bien copiadas en `.env`
2. Verifica que no haya espacios extras
3. Ejecuta `php bin/console cache:clear`
4. Intenta de nuevo

### "API Key inválida"
**Solución:**
1. Inicia sesión en https://console.faceplusplus.com/
2. Copia de nuevo el API Key y API Secret
3. Pégalos en `.env`
4. Ejecuta `php bin/console cache:clear`

### No pasa nada al enviar
**Solución:**
1. Abre la consola del navegador (F12)
2. Ve a la pestaña "Network" o "Red"
3. Envía de nuevo la verificación
4. Busca el request a `/api/caregiver/identity-verification`
5. Ve la respuesta y mándame el error

---

## 📊 Límites del plan gratuito

- ✅ **1,000 verificaciones/mes** completamente gratis
- ✅ No caduca
- ✅ No requiere tarjeta de crédito
- ✅ Suficiente para desarrollo y primeras etapas

Cuando necesites más:
- **Plan Pro**: $0.0002 por verificación (muy barato)

---

## 🎉 ¡Listo!

Una vez configurado, la verificación de identidad es **100% automática**:

1. Usuario toma foto del DNI
2. Usuario toma selfie
3. Face++ compara en segundos
4. Si coinciden >= 80%, verificado automáticamente
5. Si no, revisión manual

**¿Necesitas ayuda?** Dime en qué paso te quedaste y te ayudo.
