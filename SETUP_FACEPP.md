# Configuración de Face++ API

## Pasos para activar la verificación automática

### 1. Registrarse en Face++

1. Ir a https://www.faceplusplus.com/
2. Click en **"Sign Up"** o **"Get API Key"**
3. Crear una cuenta gratuita (no requiere tarjeta de crédito)
4. Confirmar el email

### 2. Obtener API Key y API Secret

1. Iniciar sesión en Face++ Console
2. Ir a **Console** → **Get API Key**
3. Copiar:
   - **API Key**
   - **API Secret**

### 3. Configurar en el proyecto

Editar el archivo `.env` y reemplazar:

```env
FACEPP_API_KEY=your_api_key_here
FACEPP_API_SECRET=your_api_secret_here
```

Por tus credenciales reales:

```env
FACEPP_API_KEY=tu_api_key_copiada
FACEPP_API_SECRET=tu_api_secret_copiada
```

### 4. Instalar ImageMagick (necesario para extraer imagen del PDF)

Ejecutar en tu terminal:

```bash
sudo apt-get update
sudo apt-get install imagemagick ghostscript
```

### 5. Limpiar caché de Symfony

```bash
php bin/console cache:clear
```

### 6. Probar la verificación

1. Ir al dashboard de cuidador: http://localhost:8001/cuidador/dashboard
2. Click en pestaña **Perfil**
3. Sección **✓ Verificación de Identidad**
4. Subir un DNI en PDF
5. Tomar una selfie
6. Click en **Enviar para Verificación**

### 7. Resultados esperados

**Si la verificación es exitosa (confianza >= 80%):**
- ✅ Mensaje: "¡Identidad verificada automáticamente! Nivel de confianza: XX%"
- El badge de verificación aparecerá inmediatamente
- `isIdentityVerified` se marca como `true`

**Si la confianza es baja (< 80%):**
- ⏳ Mensaje: "La verificación automática no alcanzó el nivel de confianza requerido (XX%). Tu solicitud será revisada manualmente."
- Los archivos se guardan en `/var/uploads/verification/{userId}/` para revisión manual
- `isIdentityVerified` permanece en `false`

**Si hay error:**
- ❌ Mensaje con el error específico (ej: "No se detectó un rostro claro en una o ambas imágenes")

## Límites del plan gratuito

- **1,000 llamadas/mes** completamente gratis
- No caduca
- Suficiente para empezar y probar el sistema

## Actualización a plan de pago (opcional)

Si necesitas más llamadas:
- Plan Pro: $0.0002 por llamada
- Plan de pago según uso

## Troubleshooting

### Error: "No se pudo extraer la imagen del DNI"

Solución:
```bash
# Verificar que ImageMagick esté instalado
convert --version

# Si no está instalado:
sudo apt-get install imagemagick ghostscript
```

### Error: "Error de conexión con el servicio de verificación"

Solución:
- Verificar que las credenciales en `.env` sean correctas
- Verificar conexión a internet
- Verificar que curl esté habilitado en PHP (`php -m | grep curl`)

### Error: "API Key inválida"

Solución:
- Revisar que hayas copiado correctamente el API Key y API Secret
- No debe haber espacios al principio o final
- Limpiar caché: `php bin/console cache:clear`

## Monitoreo

Puedes ver el uso de tu API en:
https://console.faceplusplus.com/

Ahí verás:
- Llamadas realizadas este mes
- Llamadas restantes
- Historial de uso

## Seguridad

⚠️ **IMPORTANTE:**
- Nunca subir el archivo `.env` a git
- Ya está incluido en `.gitignore`
- Las credenciales son secretas y personales
- Los archivos de verificación se eliminan automáticamente después de verificación exitosa
- Los archivos para revisión manual se guardan de forma segura en `/var/uploads/verification/`

## Próximos pasos

Una vez configurado y probado Face++, puedes:
1. Ajustar el umbral de confianza en `FaceVerificationService.php` línea 102 (actualmente 80%)
2. Configurar notificaciones por email cuando se complete la verificación
3. Crear un panel admin para revisar verificaciones manuales
