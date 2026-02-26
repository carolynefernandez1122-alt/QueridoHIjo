# Especificaciones: Sistema de Trabajo Interno (Interna/o)

## Estado del Documento
- **Versión:** 1.0 (Especificación Completa)
- **Fecha creación:** 11/10/2025
- **Última actualización:** 11/10/2025
- **Estado:** ✅ ESPECIFICACIÓN COMPLETA - Listo para desarrollo

## 🎯 Résumé Exécutif

### Objectif
Étendre la plateforme pour supporter le **travail interne** (live-in caregiver) en plus du travail horaire existant.

### Décisions Clés
1. **Flexibilité**: Cuidador peut offrir les 2 types, mais accepter un type bloque l'autre
2. **Exclusivité**: Trabajo interno = 100% exclusif (bloque tout le reste)
3. **Paiement**: Direct famille→cuidador, QueridoHijo prend 10% du 1er mois
4. **Simplicité**: Pas de durée structurée, pas de préavis système, champs minimaux

### Champs Ajoutés
**Caregiver** (8 nouveaux champs):
- `workMode`, `monthlyRate`, `acceptsPets` (opcional), `isSmoker`, `dietaryRegime` (opcional), `hasDriverLicense`, `availableImmediately`, `availableFrom`
- **NOTA:** Solo 4 campos obligatorios para formulario: `monthlyRate`, `isSmoker`, `hasDriverLicense`, `availableImmediately`/`availableFrom`

**WorkSchedule** (4 nouveaux champs):
- `workMode`, `agreedRate`, `daysOff`, `accommodationDetails`, `endReason`

### Développement
- **Temps estimé**: 4-5 heures (sans système de paiement intégré)
- **Phases**: 6 phases indépendantes et itératives
- **Compatibilité**: 100% rétrocompatible avec l'existant

---

## Índice
1. [Résumé Exécutif](#résumé-exécutif) ✅
2. [Contexto y Objetivos](#contexto-y-objetivos)
3. [Preguntas Pendientes](#preguntas-pendientes)
4. [Decisiones Tomadas](#decisiones-tomadas) ✅
5. [Modelo de Datos](#modelo-de-datos) ✅
6. [Flujos de Usuario](#flujos-de-usuario)
7. [Interfaz de Usuario](#interfaz-de-usuario)
8. [Lógica de Negocio](#lógica-de-negocio)
9. [Plan de Implementación](#plan-de-implementación)
10. [Pruebas y Validación](#pruebas-y-validación)

---

## Contexto y Objetivos

### Situación Actual
- La plataforma solo soporta **trabajo por horas**
- Los cuidadores especifican tarifa por hora
- Los WorkSchedules usan calendarios semanales con horarios específicos
- El pago es proporcional a las horas trabajadas

### Necesidad
Permitir que familias y cuidadores puedan acordar **trabajo interno** (24/7 con alojamiento), que tiene características muy diferentes:
- Tarifa mensual fija en vez de por hora
- Disponibilidad 24/7 (con descansos legales)
- Incluye alojamiento y manutención
- Dedicación exclusiva a una familia
- Pago mensual fijo

### Objetivos
1. Permitir a cuidadores ofrecer trabajo interno, por horas, o ambos
2. Permitir a familias buscar y filtrar por tipo de trabajo
3. Adaptar el flujo de propuesta según el tipo de trabajo
4. Visualizar claramente el tipo de contrato y sus condiciones
5. Mantener compatibilidad con el sistema actual de trabajo por horas

---

## Preguntas Pendientes

### 🔴 CRÍTICAS (Bloqueantes para el desarrollo)

#### 1. **Tipos de Trabajo - Combinaciones**
**Pregunta:** ¿Un cuidador puede ofrecer AMBOS tipos de trabajo simultáneamente?
- [ ] **Opción A:** Solo puede elegir UNO (por horas O interno, exclusivo)
- [ ] **Opción B:** Puede ofrecer AMBOS (familia elige al contratar)
- [ ] **Opción C:** Puede tener múltiples perfiles (uno por tipo)

**Impacto:** Define si necesitamos selector de tipo en la propuesta o no.

**Caso real:** Un cuidador podría trabajar por horas con Familia A (lunes-miércoles) y aceptar trabajo interno con Familia B (jueves-domingo + noches). ¿Permitimos esto?

---

#### 2. **Exclusividad del Trabajo Interno**
**Pregunta:** ¿Un cuidador con trabajo interno CONFIRMADO puede seguir aceptando trabajos por horas?
- [ ] **Opción A:** NO - Trabajo interno es exclusivo, bloquea todos los demás trabajos
- [ ] **Opción B:** SÍ - Puede combinar si tiene días libres acordados
- [ ] **Opción C:** Depende de lo acordado con la familia (campo checkbox en contrato)

**Impacto:** Define si debemos bloquear disponibilidad o permitir solapamientos.

**Escenario:** Cuidador tiene trabajo interno Lun-Vie, con fines de semana libres. ¿Puede aceptar trabajos por horas los sábados?

---

#### 3. **Sistema de Pago para Trabajo Interno**
**Pregunta:** ¿Cómo se gestiona el pago mensual del trabajo interno?

- [ ] **Opción A:** Pago directo familia-cuidador (QueridoHijo solo conecta)
  - ¿Cobramos comisión única de conexión? ¿Cuánto? €_____

- [ ] **Opción B:** Pago vía plataforma mensualmente
  - ¿Comisión mensual sobre tarifa? ____%
  - ¿Mismo % que trabajo por horas (15-20%) o diferente?

- [ ] **Opción C:** Híbrido (primer mes vía plataforma, luego directo)

**Impacto:** Define si desarrollamos integración Stripe para pagos recurrentes o no.

---

#### 4. **Duración del Contrato Interno**
**Pregunta:** ¿Cómo se maneja la duración del trabajo interno?

- [ ] **Opción A:** Siempre indefinido (hasta que una de las partes termine)
- [ ] **Opción B:** Familia elige duración al proponer (1 mes, 3 meses, 6 meses, indefinido)
- [ ] **Opción C:** Se negocia en mensajes, sin campo específico

**Campos necesarios:**
- ¿Fecha de inicio obligatoria? [ ] Sí [ ] No
- ¿Fecha de fin? [ ] Obligatoria [ ] Opcional [ ] No existe
- ¿Opción de renovación automática? [ ] Sí [ ] No

---

#### 5. **Días Libres - Estructura**
**Pregunta:** ¿Cómo se especifican los días libres en trabajo interno?

- [ ] **Opción A:** Texto libre (ej: "Domingos completos")
- [ ] **Opción B:** Selección de días + horarios (ej: checkbox días + desde/hasta)
- [ ] **Opción C:** Cantidad mínima legal (ej: "1.5 días/semana") + detalles en texto

**Legal en España:**
- Mínimo: 36 horas semanales de descanso (1.5 días)
- Preferiblemente en festivos

¿Validamos mínimos legales o es responsabilidad de las partes?

---

#### 6. **Alojamiento - Nivel de Detalle**
**Pregunta:** ¿Qué información sobre alojamiento necesitamos capturar?

- [ ] **Mínima:** Solo checkboxes básicos (habitación propia, baño privado, comidas)
- [ ] **Media:** Checkboxes + textarea descripción
- [ ] **Completa:** Formulario detallado (tamaño habitación, amenidades, etc.)

**Campos propuestos:**
- [ ] Habitación individual (checkbox)
- [ ] Baño privado (checkbox)
- [ ] Comidas incluidas (checkbox)
- [ ] Descripción adicional (textarea)
- [ ] ¿Fotos de la habitación? [ ] Sí [ ] No
- [ ] ¿WiFi incluido? (checkbox)
- [ ] ¿Otros? Especificar: __________

---

### 🟡 IMPORTANTES (Afectan UX pero no bloquean)

#### 7. **Tarifa - Flexibilidad**
**Pregunta:** ¿La tarifa mensual es fija o negociable?

- [ ] **Opción A:** Cuidador pone tarifa fija, familia la ve y decide
- [ ] **Opción B:** Cuidador pone rango (ej: 1.800-2.200€/mes)
- [ ] **Opción C:** Familia puede proponer su propia tarifa

**Visualización:**
- ¿Mostramos tarifa en cards de búsqueda? [ ] Sí [ ] No
- ¿Permitimos que cuidador oculte tarifa ("A negociar")? [ ] Sí [ ] No

---

#### 8. **Búsqueda y Filtros**
**Pregunta:** ¿Cómo filtramos en la búsqueda?

**Filtro "Tipo de trabajo":**
- [ ] Por horas
- [ ] Interno
- [ ] Cualquiera (muestra ambos)

**¿Filtros adicionales para trabajo interno?**
- [ ] Tarifa mensual máxima (rango)
- [ ] Disponibilidad inmediata (fecha de inicio)
- [ ] ¿Otros? Especificar: __________

---

#### 9. **Perfil del Cuidador - Presentación**
**Pregunta:** ¿Cómo se ve el perfil de un cuidador que ofrece ambos tipos?

**Opción A:**
```
Juan Pérez
Por horas: 15€/hora
Interna: 2.000€/mes
```

**Opción B:**
```
Juan Pérez
Modalidades disponibles:
- Por horas (15€/hora)
- Trabajo interno (2.000€/mes)
```

**Opción C:**
```
Juan Pérez
15€/hora o 2.000€/mes (interna)
```

¿Cuál prefieres?

---

#### 10. **Transición - Cambio de Modalidad**
**Pregunta:** ¿Puede un contrato cambiar de tipo a mitad?

**Escenario:** Familia contrata por horas, luego quiere convertir a interno.

- [ ] **Opción A:** NO - Debe terminar contrato y crear uno nuevo
- [ ] **Opción B:** SÍ - Permite modificar el WorkSchedule existente
- [ ] **Opción C:** Solo mediante soporte/admin

---

### 🟢 OPCIONALES (Mejoras futuras)

#### 11. **Período de Prueba**
¿Permitimos especificar período de prueba? (ej: "Primer mes de prueba con 15 días de preaviso")
- [ ] Sí, campo específico
- [ ] No, se acuerda en mensajes
- [ ] Para fase futura

---

#### 12. **Renovación Automática**
¿Notificamos antes de que termine un contrato temporal?
- [ ] Sí, X días antes (¿cuántos? ___)
- [ ] No
- [ ] Para fase futura

---

#### 13. **Reemplazo Temporal**
¿Permitimos que cuidador interno solicite reemplazo temporal (vacaciones, enfermedad)?
- [ ] Sí, funcionalidad específica
- [ ] No, se gestiona externamente
- [ ] Para fase futura

---

## Decisiones Tomadas

| # | Pregunta | Decisión | Fecha | Impacto |
|---|----------|----------|-------|---------|
| 1 | Tipos de trabajo - Combinaciones | **Opción A (modificada)**: Cuidador puede ofrecer ambos, pero si acepta un tipo, el otro queda bloqueado | 11/10/2025 | Alto |
| 2 | Exclusividad del trabajo interno | **Opción A**: Trabajo interno es 100% exclusivo (no otros trabajos) | 11/10/2025 | Alto |
| 3 | Sistema de pago | **Opción A**: Pago directo + comisión 10% del primer mes | 11/10/2025 | Alto |
| 4 | Duración del contrato | **Opción C**: No estructurado en sistema, se negocia en mensajes | 11/10/2025 | Medio |
| 5 | Días libres - Estructura | **Opción A**: Campo texto libre (textarea) | 11/10/2025 | Bajo |
| 6 | Alojamiento - Nivel detalle | **Opción A (mínima)**: Solo checkboxes básicos (habitación propia, baño privado, comidas incluidas) | 11/10/2025 | Medio |
| 7 | Tarifa - Flexibilidad | **Opción A**: Tarif fixe obligatoire, visible dans cards, pas "À négocier" | 11/10/2025 | Alto |
| 8 | Búsqueda y Filtros | **Opción B**: Un listing unifié avec filtre "Type de travail", slider tarifa dynamique | 11/10/2025 | Alto |
| 9 | Perfil Cuidador - Info adicional | **Opción A**: Section dédiée avec 5 champs (mascotas, fumador, régimen alimentario, carnet conducir, disponibilidad) | 11/10/2025 | Medio |
| 10 | Proceso Solicitud | **Opción A**: Mismo flux que trabajo por horas (mensajería → WorkSchedule) | 11/10/2025 | Alto |
| 11 | WorkSchedule Adaptación | **Opción A**: Simplification radicale (date début + jours libres texto + tarifa mensual) | 11/10/2025 | Alto |
| 12 | Bloqueo disponibilidad | **Personalizado**: Si interno confirmé → bloque tout + auto-reject demandes. Si por horas confirmé → reste visible pour plus de por horas, bloqué pour interno | 11/10/2025 | Alto |
| 13 | Fin de colaboración | **Opción A**: Bouton "Finalizar" pour les 2 parties, review optionnel, pas de préavis | 11/10/2025 | Medio |

### Detalles de Decisiones Clave

#### Decisión 1: Tipos de trabajo - Combinaciones
**Respuesta:** Cuidador puede ofrecer ambos tipos (por horas + interno) PERO si acepta un WorkSchedule de un tipo, el otro tipo queda bloqueado.

**Ejemplo:**
- Cuidador ofrece ambos
- Acepta trabajo por horas con Familia A → Puede seguir aceptando más trabajos por horas, pero interno queda bloqueado
- Acepta trabajo interno con Familia B → Todo queda bloqueado (interno + por horas)

#### Decisión 2: Exclusividad
**Respuesta:** Trabajo interno es 100% exclusivo. No puede combinarse con otros trabajos.

#### Decisión 3: Sistema de pago
**Respuesta:** Pago directo familia → cuidador. QueridoHijo cobra 10% del primer mes de salario como comisión de conexión.

**Implementación:**
- No integramos Stripe para pagos recurrentes
- Familia paga directamente al cuidador cada mes
- QueridoHijo factura comisión 10% a la familia tras confirmar primer mes

#### Decisión 4: Duración del contrato
**Respuesta:** No se estructura en el sistema. Se negocia en mensajería.

**Campos WorkSchedule:**
- `startDate`: Obligatorio
- `endDate`: null (no existe en formulario)
- Renovación: No gestionada por plataforma

#### Decisión 5: Días libres
**Respuesta:** Campo texto libre (textarea)

**Ejemplo:** "Domingos completos + miércoles tarde"

**Validación:** No validamos mínimos legales (responsabilidad de las partes)

#### Decisión 6: Alojamiento
**Respuesta:** Checkboxes mínimos únicamente

**Campos:**
- [ ] Habitación individual
- [ ] Baño privado
- [ ] Comidas incluidas

**No incluimos:** Descripción adicional, fotos, WiFi, otros

#### Decisión 7: Tarifa
**Respuesta:** Tarifa mensual fija obligatoria, visible en cards de búsqueda, no se permite "À négocier"

**Visualización cards:**
```
Juan Pérez
2.000€/mes 🏠
```

#### Decisión 8: Búsqueda
**Respuesta:** Un seul listing avec filtre "Type de travail" (checkboxes)

**Filtro tarifa:** Slider dynamique qui change €/hora ↔ €/mes selon type sélectionné

**Filtros existants:** S'appliquent aussi au trabajo interno (servicios, experiencia)

#### Decisión 9: Perfil Cuidador - Info adicional
**Respuesta:** Section "Trabajo interno" avec 3 champs (SIMPLIFICADO):
- ✅ Fumador (Sí/No)
- ✅ Carnet de conducir (Sí/No)
- ✅ Disponibilidad inmediata (Sí/No + date picker si No)

**NOTA:** Se retiraron "Acepta mascotas" y "Régimen alimentario" para simplificar el formulario

#### Decisión 10: Proceso Solicitud
**Respuesta:** Même flux que trabajo por horas
1. Familia envoie message initial
2. Discussion en messagerie
3. Si accord → Familia crée WorkSchedule (adapté para interno)

#### Decisión 11: WorkSchedule Adaptación
**Respuesta:** Simplification radicale pour trabajo interno

**Champs WorkSchedule interno:**
- `startDate`: Date de début (obligatoire)
- `daysOff`: Jours libres en texto libre (obligatoire)
- `agreedRate`: Tarifa mensual (obligatoire)
- `workMode`: 'live-in'

**Pas de:** Timeline hebdomadaire, endDate, description tâches

#### Decisión 12: Bloqueo disponibilidad
**Respuesta:** Logique différenciée selon type

**Si trabajo interno confirmé:**
- Profil disparaît complètement de recherche
- Badge "No disponible" si accès direct
- Auto-reject TOUTES les demandes pendientes (interno + por horas)

**Si trabajo por horas confirmé:**
- Profil reste visible pour plus de por horas
- Interno bloqué (ne peut plus accepter interno)
- Demandes interno pendientes → auto-reject
- Demandes por horas pendientes → restent ouvertes

#### Decisión 13: Fin de colaboración
**Respuesta:** Bouton "Finalizar colaboración" accessible aux 2 parties

**Flux:**
1. Famille OU Cuidador clique "Finalizar colaboración"
2. Modal confirmation + raison (Select: Fin naturelle / Problème / Autre)
3. WorkSchedule passe à status = 'ended'
4. Cuidador redevient disponible automatiquement
5. Demande optionnelle de review mutuel (pas obligatoire)

**Pas de:** Préavis, validation autre partie, délai

---

## Modelo de Datos

### Cambios en Entidad `Caregiver`

```php
// NUEVOS CAMPOS
private ?string $workMode = 'hourly';
// Valores: 'hourly', 'live-in', 'both'

private ?float $monthlyRate = null;
// Solo si workMode = 'live-in' o 'both'

// Campos para trabajo interno (solo si workMode = 'live-in' o 'both')
private ?bool $acceptsPets = null;
private ?bool $isSmoker = null;
private ?string $dietaryRegime = null;
// Valores: 'omnivore', 'vegetarian', 'vegan', 'other'
private ?bool $hasDriverLicense = null;
private ?bool $availableImmediately = null;
private ?\DateTimeImmutable $availableFrom = null;
// Solo si availableImmediately = false
```

**Validaciones:**
- Si `workMode = 'live-in'` o `'both'` → `monthlyRate` es obligatorio
- Si `workMode = 'hourly'` → `monthlyRate` puede ser null
- `monthlyRate` debe ser >= 1000 (salario mínimo España ~1.323€/mes)
- Si `workMode = 'live-in'` o `'both'` → Los 5 campos adicionales son obligatorios
- Si `availableImmediately = false` → `availableFrom` es obligatorio

---

### Cambios en Entidad `WorkSchedule`

```php
// NUEVOS CAMPOS
private ?string $workMode = 'hourly';
// Valores: 'hourly', 'live-in'
// Define el tipo de este contrato específico

private ?float $agreedRate = null;
// Tarifa acordada (€/hora o €/mes según workMode)

private ?string $daysOff = null;
// Solo para live-in
// Ej: "Domingos completos + miércoles tarde"

private ?array $accommodationDetails = null;
// Solo para live-in (campo JSON)
// Estructura: {
//   "privateRoom": true,
//   "privateBathroom": true,
//   "mealsIncluded": false
// }
// NOTA: Sin descripción adicional ni fotos (decisión 6)

private ?string $endReason = null;
// Solo cuando status = 'ended'
// Valores: 'natural_end', 'problem', 'other'
// Para tracking de por qué finalizó la colaboración
```

**Lógica:**
- Si `workMode = 'hourly'`:
  - Usa `schedule` (calendario semanal)
  - `agreedRate` = tarifa por hora
  - `daysOff` y `accommodationDetails` son null

- Si `workMode = 'live-in'`:
  - `schedule` puede ser null (no se usa)
  - `agreedRate` = tarifa mensual
  - `daysOff` y `accommodationDetails` son obligatorios
  - `endDate` NO existe (decisión 4: duración no estructurada)

**IMPORTANTE (Decisión 4):**
- NO hay campo `endDate` para trabajo interno
- La duración se negocia en mensajes
- El contrato termina cuando una de las partes usa "Finalizar colaboración"

---

## Flujos de Usuario

### Flujo 1: Cuidador Configura Tipo de Trabajo

```
1. Cuidador va a "Mi Perfil" → Información Profesional
2. Ve nueva sección "Modalidad de Trabajo"
3. Selecciona:
   [ ] Solo por horas
   [ ] Solo interna/o
   [ ] Ambos

4. Si selecciona "Solo interna/o" o "Ambos":
   → Aparece campo "Tarifa mensual": _____ €/mes
   → Aparece campo "Preferencias de alojamiento" (opcional)

5. Guarda cambios
6. Su perfil ahora muestra el/los tipos disponibles
```

**Validaciones:**
- Tarifa mensual mínima: 1.000€
- Si cambia de "Solo interna/o" a "Solo por horas" y tiene contratos internos activos → Warning

---

### Flujo 2: Familia Busca Cuidador

```
1. Familia va a Dashboard
2. Ve filtros actuales + nuevo filtro "Tipo de trabajo":
   ( ) Por horas
   ( ) Interna/o
   ( ) Cualquiera

3. Selecciona tipo deseado
4. Lista muestra cuidadores con tarifa según tipo:
   - Por horas: "15€/hora"
   - Interna: "2.000€/mes (interna)"
   - Ambos: "15€/hora o 2.000€/mes (interna)"

5. Click en cuidador → Modal de detalles
```

---

### Flujo 3: Familia Propone Trabajo (Por Horas)

```
[IGUAL QUE AHORA - SIN CAMBIOS]
```

---

### Flujo 4: Familia Propone Trabajo Interno

```
1. Familia hace click en "Enviar propuesta"
2. [SI CUIDADOR OFRECE AMBOS] Ve selector:
   "¿Qué tipo de trabajo necesitas?"
   ( ) Por horas
   ( ) Interna/o

3. Si selecciona "Interna/o":

   FORMULARIO DIFERENTE:

   📅 Detalles del trabajo
   - Fecha de inicio: [date picker] (obligatorio)
   - Duración: [dropdown]
     * Indefinida
     * 1 mes
     * 3 meses
     * 6 meses
     * 1 año
     * Personalizado: [date picker fin]

   🏠 Alojamiento incluido
   [ ] Habitación individual
   [ ] Baño privado
   [ ] Comidas incluidas
   [ ] WiFi incluido
   Descripción adicional: [textarea]

   📆 Días libres
   [textarea o selector de días]
   Ej: "Domingos completos + miércoles tarde"

   💰 Tarifa propuesta
   _____ €/mes
   (Pre-rellenado con monthlyRate del cuidador)

   💬 Mensaje
   [textarea]

4. Click "Enviar propuesta"
5. Cuidador recibe notificación
```

---

### Flujo 5: Cuidador Revisa Propuesta Interna

```
1. Cuidador ve en "Mis Reservas" nueva propuesta
2. Card muestra:

   📋 Trabajo Interno - Familia Pérez
   📅 Inicio: 01/12/2025
   ⏱️ Duración: Indefinida
   📆 Días libres: Domingos completos
   💰 Tarifa: 2.000€/mes
   🏠 Alojamiento: Habitación individual, baño compartido, comidas incluidas

3. Puede:
   - ✅ Aceptar
   - ✏️ Proponer modificaciones
   - ❌ Rechazar

4. Si acepta → WorkSchedule status = 'confirmed'
5. Aparece en "Trabajos Confirmados" con formato diferente
```

---

### Flujo 6: Vista de Trabajo Interno Confirmado

```
Tanto familia como cuidador ven:

┌─────────────────────────────────────┐
│ 🏠 Trabajo Interno                  │
│ Con: [Nombre de la otra parte]      │
│                                     │
│ 📅 Inicio: 01/12/2025               │
│ 📅 Fin: Indefinido                  │
│ 📆 Días libres: Domingos            │
│ 💰 Tarifa: 2.000€/mes               │
│                                     │
│ 🏠 Alojamiento:                     │
│ • Habitación individual             │
│ • Baño compartido                   │
│ • Comidas incluidas                 │
│                                     │
│ [Ver detalles completos]            │
│ [Enviar mensaje]                    │
│ [Finalizar trabajo] ⚠️              │
└─────────────────────────────────────┘
```

---

## Interfaz de Usuario

### Cards de Cuidador (Dashboard Familia)

**Trabajo por horas (actual):**
```
┌──────────────────────┐
│  [Foto]              │
│  Juan Pérez          │
│  Madrid              │
│  15€/hora            │
│  ⭐ 4.8 (12)         │
└──────────────────────┘
```

**Trabajo interno:**
```
┌──────────────────────┐
│  [Foto]              │
│  Juan Pérez          │
│  Madrid              │
│  2.000€/mes 🏠       │
│  ⭐ 4.8 (12)         │
└──────────────────────┘
```

**Ambos:**
```
┌──────────────────────┐
│  [Foto]              │
│  Juan Pérez          │
│  Madrid              │
│  15€/hora            │
│  o 2.000€/mes 🏠     │
│  ⭐ 4.8 (12)         │
└──────────────────────┘
```

---

### Perfil Cuidador (Edición)

**Nueva sección en "Información Profesional":**

```
┌─────────────────────────────────────────────┐
│ Modalidad de Trabajo                        │
│                                             │
│ ¿Qué tipo de trabajo ofreces?              │
│                                             │
│ ( ) Solo por horas                          │
│ ( ) Solo trabajo interno (interna/o)       │
│ ( ) Ambos                                   │
│                                             │
│ [Si "Solo por horas"]                       │
│   Tarifa por hora: ____ €/hora             │
│                                             │
│ [Si "Solo interno" o "Ambos"]               │
│   Tarifa por hora: ____ €/hora (si ambos)  │
│   Tarifa mensual: ____ €/mes               │
│                                             │
│   Preferencias de alojamiento (opcional):  │
│   [textarea]                                │
│   Ej: Prefiero habitación con ventana...   │
│                                             │
│ [Guardar]                                   │
└─────────────────────────────────────────────┘
```

---

## Lógica de Negocio

### Validaciones

#### Al crear/editar perfil de cuidador:
- [ ] Si `workMode = 'live-in'` o `'both'` → `monthlyRate` obligatorio
- [ ] `monthlyRate >= 1000` (mínimo legal aproximado)
- [ ] Si cambia de modalidad con contratos activos → Warning
- [ ] No puede desactivar `workMode = 'live-in'` si tiene contratos internos activos

#### Al crear WorkSchedule interno:
- [ ] `startDate` obligatorio y >= hoy
- [ ] Si `endDate` existe → debe ser > `startDate`
- [ ] `daysOff` obligatorio (mínimo texto)
- [ ] `accommodationDetails` con al menos 1 checkbox marcado
- [ ] `agreedRate >= 1000`

#### Restricciones de disponibilidad:
- [ ] **[DECISIÓN PENDIENTE]** ¿Cuidador con trabajo interno puede aceptar otros?

---

### Reglas de Negocio

1. **Un cuidador puede tener:**
   - N trabajos por horas simultáneos (actual)
   - **[DECISIÓN PENDIENTE]** ¿Cuántos trabajos internos simultáneos? (0 o 1 recomendado)

2. **Búsqueda:**
   - Filtro "Interna/o" solo muestra cuidadores con `workMode IN ('live-in', 'both')`
   - Filtro "Por horas" solo muestra cuidadores con `workMode IN ('hourly', 'both')`
   - Filtro "Cualquiera" muestra todos

3. **Notificaciones:**
   - **[DECISIÓN PENDIENTE]** ¿Notificar X días antes de fin de contrato temporal?

4. **Pagos:**
   - **[DECISIÓN PENDIENTE]** Sistema de pago para trabajo interno

---

## Plan de Implementación

### Fase 1: Base de Datos y Modelos (~ 30 min)
**Estado:** 🔴 NO INICIADO

- [ ] Añadir campos a `Caregiver`:
  - [ ] `workMode` (string)
  - [ ] `monthlyRate` (float, nullable)
  - [ ] `accommodationPreferences` (text, nullable)

- [ ] Añadir campos a `WorkSchedule`:
  - [ ] `workMode` (string)
  - [ ] `agreedRate` (float, nullable)
  - [ ] `daysOff` (text, nullable)
  - [ ] `accommodationDetails` (json, nullable)
  - [ ] `endDate` (datetime, nullable)

- [ ] Crear migración
- [ ] Ejecutar migración
- [ ] Probar en BD

---

### Fase 2: Perfil del Cuidador (~ 45 min)
**Estado:** 🔴 NO INICIADO

- [ ] Actualizar formulario edición perfil:
  - [ ] Añadir selector de `workMode`
  - [ ] Campos condicionales según selección
  - [ ] Validación frontend

- [ ] Actualizar API de actualización:
  - [ ] Validar `workMode`
  - [ ] Validar `monthlyRate` si aplica
  - [ ] Guardar cambios

- [ ] Actualizar vista pública perfil:
  - [ ] Mostrar modalidad disponible
  - [ ] Mostrar tarifa según modalidad

---

### Fase 3: Búsqueda y Filtros (~ 30 min)
**Estado:** 🔴 NO INICIADO

- [ ] Añadir filtro "Tipo de trabajo" en dashboard familia
- [ ] Actualizar API de búsqueda:
  - [ ] Filtrar por `workMode`
  - [ ] Devolver datos según modalidad

- [ ] Actualizar cards de resultados:
  - [ ] Mostrar tarifa según modalidad
  - [ ] Icono 🏠 para trabajo interno

---

### Fase 4: Formulario de Propuesta (~ 1-2 horas)
**Estado:** 🔴 NO INICIADO

- [ ] Detectar si cuidador ofrece ambos tipos
- [ ] Mostrar selector de modalidad si aplica
- [ ] Crear formulario específico para trabajo interno:
  - [ ] Fecha inicio/fin
  - [ ] Días libres
  - [ ] Alojamiento (checkboxes + textarea)
  - [ ] Tarifa
  - [ ] Mensaje

- [ ] Actualizar API de creación `WorkSchedule`:
  - [ ] Detectar `workMode` en request
  - [ ] Validar campos según modalidad
  - [ ] Guardar correctamente

---

### Fase 5: Visualización de Contratos (~ 45 min)
**Estado:** 🔴 NO INICIADO

- [ ] Vista de trabajo interno confirmado:
  - [ ] Layout diferente (sin calendario)
  - [ ] Mostrar detalles: fechas, días libres, alojamiento

- [ ] Dashboard cuidador:
  - [ ] Distinguir visualmente trabajos internos

- [ ] Dashboard familia:
  - [ ] Distinguir visualmente trabajos internos

---

### Fase 6: Revisión y Validación (~ 30 min)
**Estado:** 🔴 NO INICIADO

- [ ] Probar flujo completo:
  - [ ] Cuidador configura trabajo interno
  - [ ] Familia busca y filtra
  - [ ] Familia envía propuesta interna
  - [ ] Cuidador acepta
  - [ ] Visualización correcta

- [ ] Edge cases:
  - [ ] Cambiar de modalidad con contratos activos
  - [ ] Validaciones de fechas
  - [ ] Campos obligatorios

---

### Fase 7: Pagos (OPCIONAL - Depende de decisión)
**Estado:** 🔴 NO INICIADO

- [ ] **[SI PAGO VÍA PLATAFORMA]**
  - [ ] Integrar Stripe Subscriptions
  - [ ] Webhook para pagos recurrentes
  - [ ] Gestión de cancelaciones

- [ ] **[SI PAGO DIRECTO]**
  - [ ] Sistema de comisión única
  - [ ] Instrucciones de pago directo

---

## Estimación Total

| Fase | Tiempo Estimado | Dependencias |
|------|----------------|--------------|
| Fase 1 | 30 min | Ninguna |
| Fase 2 | 45 min | Fase 1 |
| Fase 3 | 30 min | Fase 1, 2 |
| Fase 4 | 1-2 h | Fase 1, 2, 3 |
| Fase 5 | 45 min | Fase 1, 4 |
| Fase 6 | 30 min | Todas anteriores |
| Fase 7 | 2-4 h | Fase 6 + decisión pago |

**Total sin pagos:** ~ 4-5 horas
**Total con pagos:** ~ 6-9 horas

---

## Pruebas y Validación

### Casos de Prueba

#### CP1: Cuidador configura trabajo interno
- [ ] Puede seleccionar "Solo interno"
- [ ] Campo tarifa mensual aparece
- [ ] Validación mínimo 1.000€
- [ ] Se guarda correctamente

#### CP2: Cuidador configura ambos tipos
- [ ] Puede seleccionar "Ambos"
- [ ] Campos de tarifa hora Y mes aparecen
- [ ] Ambas tarifas se guardan
- [ ] Perfil muestra ambas modalidades

#### CP3: Búsqueda por trabajo interno
- [ ] Filtro "Interna/o" solo muestra cuidadores adecuados
- [ ] Cards muestran tarifa mensual
- [ ] Icono 🏠 visible

#### CP4: Propuesta de trabajo interno
- [ ] Formulario correcto aparece
- [ ] Todos los campos obligatorios validan
- [ ] Se envía correctamente
- [ ] Cuidador recibe notificación

#### CP5: Aceptación y visualización
- [ ] Cuidador puede aceptar
- [ ] WorkSchedule se crea con datos correctos
- [ ] Visualización diferenciada funciona
- [ ] Ambas partes ven la información completa

---

## Notas Técnicas

### Compatibilidad Retroactiva
- Todos los `WorkSchedule` existentes tendrán `workMode = 'hourly'` por defecto
- Todos los `Caregiver` existentes tendrán `workMode = 'hourly'` por defecto
- No afecta funcionamiento actual

### Internacionalización
- Todos los textos en español (ES)
- Considerar inglés para futuro

### Consideraciones Legales
- **Salario mínimo España 2025:** ~1.323€/mes (14 pagas)
- **Descanso mínimo:** 36h/semana (1.5 días)
- **Contrato:** Régimen especial empleadas de hogar
- **Responsabilidad:** QueridoHijo es marketplace, no empleador

---

## Changelog

| Versión | Fecha | Cambios | Autor |
|---------|-------|---------|-------|
| 1.0 | 11/10/2025 | Creación inicial del documento | Claude |

---

## Aprobaciones

| Stakeholder | Rol | Fecha | Firma |
|-------------|-----|-------|-------|
| Carolyne Fernandez | Product Owner | _Pendiente_ | - |
| Claude | Tech Lead | 11/10/2025 | ✓ |

---

_Fin del documento de especificaciones_
