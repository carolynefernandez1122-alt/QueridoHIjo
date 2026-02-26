# Integración de API de Verificación Facial

Este documento describe cómo integrar servicios de verificación facial automática para validar que el DNI y la selfie correspondan a la misma persona.

## Opciones de APIs Disponibles

### 1. **AWS Rekognition** ⭐ (Recomendada)

**Ventajas:**
- Muy precisa y robusta
- Escala automáticamente
- Integrada con ecosistema AWS
- Buena documentación

**Desventajas:**
- Requiere cuenta AWS
- Costos variables según uso

**Precio:**
- Primeros 1,000 comparaciones/mes: GRATIS
- Luego: $0.001 por comparación

**Implementación:**

```bash
# 1. Instalar SDK de AWS
composer require aws/aws-sdk-php

# 2. Configurar credenciales en .env
AWS_ACCESS_KEY_ID=tu_access_key
AWS_SECRET_ACCESS_KEY=tu_secret_key
AWS_REGION=eu-west-1
```

```php
// 3. Implementar en CaregiverDashboardController.php
use Aws\Rekognition\RekognitionClient;

$client = new RekognitionClient([
    'region' => $_ENV['AWS_REGION'],
    'version' => 'latest',
    'credentials' => [
        'key' => $_ENV['AWS_ACCESS_KEY_ID'],
        'secret' => $_ENV['AWS_SECRET_ACCESS_KEY']
    ]
]);

// Extraer foto del DNI del PDF primero (requiere pdf2image o Imagick)
// Luego comparar:
$result = $client->compareFaces([
    'SourceImage' => ['Bytes' => file_get_contents($dniPhotoPath)],
    'TargetImage' => ['Bytes' => file_get_contents($selfiePath)],
    'SimilarityThreshold' => 90
]);

if (!empty($result['FaceMatches'])) {
    $similarity = $result['FaceMatches'][0]['Similarity'];
    if ($similarity >= 90) {
        $user->setIsIdentityVerified(true);
        $entityManager->flush();
    }
}
```

**Registro:**
1. Ir a https://aws.amazon.com/
2. Crear cuenta AWS (gratis)
3. Ir a IAM → Crear usuario con permisos Rekognition
4. Generar Access Key y Secret Key

---

### 2. **Face++ (Megvii)** ⭐

**Ventajas:**
- Muy precisa (usada por Alipay, Lenovo)
- API gratuita con buenos límites
- Fácil de usar
- No requiere infraestructura

**Desventajas:**
- Límites en plan gratuito (1000 llamadas/mes)

**Precio:**
- Plan Free: 1000 llamadas/mes GRATIS
- Plan Pro: $0.0002 por llamada

**Implementación:**

```bash
# Configurar en .env
FACEPP_API_KEY=tu_api_key
FACEPP_API_SECRET=tu_api_secret
```

```php
// Implementar en CaregiverDashboardController.php

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api-us.faceplusplus.com/facepp/v3/compare');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    'api_key' => $_ENV['FACEPP_API_KEY'],
    'api_secret' => $_ENV['FACEPP_API_SECRET'],
    'image_file1' => new \CURLFile($dniPhotoPath), // Foto extraída del DNI
    'image_file2' => new \CURLFile($selfiePath)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($ch), true);
curl_close($ch);

if (isset($response['confidence']) && $response['confidence'] >= 85) {
    $user->setIsIdentityVerified(true);
    $entityManager->flush();
}
```

**Registro:**
1. Ir a https://www.faceplusplus.com/
2. Crear cuenta gratuita
3. Ir a Console → Get API Key
4. Copiar API Key y API Secret

---

### 3. **Microsoft Azure Face API**

**Ventajas:**
- Muy precisa
- Buena documentación de Microsoft
- Integración con Azure

**Desventajas:**
- Requiere cuenta Azure (tarjeta de crédito)
- Más complejo de configurar

**Precio:**
- 0-1M transacciones: $1 por 1000 llamadas
- Free tier: 30,000 llamadas/mes

**Implementación:**

```bash
# Configurar en .env
AZURE_FACE_ENDPOINT=https://tu-recurso.cognitiveservices.azure.com/
AZURE_FACE_KEY=tu_subscription_key
```

```php
// Primero detectar caras
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $_ENV['AZURE_FACE_ENDPOINT'] . '/face/v1.0/detect');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'url' => $imageUrl // o usar 'data' con base64
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Ocp-Apim-Subscription-Key: ' . $_ENV['AZURE_FACE_KEY']
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$faces = json_decode(curl_exec($ch), true);

// Luego verificar
$verifyData = [
    'faceId1' => $faces1[0]['faceId'],
    'faceId2' => $faces2[0]['faceId']
];

curl_setopt($ch, CURLOPT_URL, $_ENV['AZURE_FACE_ENDPOINT'] . '/face/v1.0/verify');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($verifyData));
$result = json_decode(curl_exec($ch), true);
curl_close($ch);

if ($result['isIdentical'] && $result['confidence'] >= 0.85) {
    $user->setIsIdentityVerified(true);
    $entityManager->flush();
}
```

**Registro:**
1. Ir a https://portal.azure.com/
2. Crear recurso Face API
3. Obtener endpoint y subscription key

---

### 4. **Luxand Cloud** (Económica)

**Ventajas:**
- Más barata
- API simple
- Plan gratuito generoso

**Precio:**
- 100 llamadas/día GRATIS
- Planes desde $9/mes

**Registro:**
https://luxand.cloud/

---

## Proceso Completo Recomendado

### Paso 1: Extraer Foto del DNI PDF

El DNI viene en PDF, necesitas extraer la foto primero:

```bash
# Opción 1: Usar Imagick (más completo)
composer require ext-imagick

# Opción 2: Usar pdf2image
sudo apt-get install poppler-utils
```

```php
// Con Imagick
$imagick = new \Imagick();
$imagick->setResolution(300, 300);
$imagick->readImage($dniPath . '[0]'); // Primera página
$imagick->setImageFormat('jpg');
$imagick->writeImage($dniPhotoPath);
$imagick->clear();
```

### Paso 2: Comparar con API Facial

Usar una de las opciones arriba.

### Paso 3: Actualizar Estado

```php
if ($similarity >= 90) {
    $user->setIsIdentityVerified(true);
    $entityManager->flush();

    return new JsonResponse([
        'success' => true,
        'verified' => true,
        'similarity' => $similarity,
        'message' => '¡Identidad verificada automáticamente!'
    ]);
} else {
    return new JsonResponse([
        'success' => true,
        'verified' => false,
        'similarity' => $similarity,
        'message' => 'No se pudo verificar automáticamente. Será revisado manualmente.'
    ]);
}
```

---

## Recomendación Final

**Para empezar:** Face++ (Megvii)
- Fácil de implementar
- 1000 llamadas/mes gratis
- No requiere tarjeta de crédito
- Muy precisa

**Para escalar:** AWS Rekognition
- Más robusta
- Mejor integración
- Escalable
- Costos predecibles

---

## Notas Importantes

1. **Extracción del DNI:** El mayor desafío es extraer la foto del PDF del DNI. Opciones:
   - Imagick/ImageMagick
   - OCR + detección de rostro
   - Pedir al usuario que también tome foto del DNI (más simple)

2. **Seguridad:**
   - Eliminar archivos después de procesar
   - Encriptar datos sensibles
   - Cumplir con RGPD/LOPD

3. **Tasa de Éxito:**
   - Umbral recomendado: 85-90% de similitud
   - Siempre tener opción de revisión manual como fallback

4. **Testing:**
   - Probar con diferentes calidades de selfies
   - Probar con diferentes tipos de DNI
   - Manejar casos de error (sin rostro detectado, etc.)
