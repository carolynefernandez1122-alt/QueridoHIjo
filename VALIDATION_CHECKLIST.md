# ✅ CHECKLIST DE VALIDACIÓN - Sistema de Trabajo Interno

## Phase 1: Base de données ✅ COMPLETADO

### Migración de Base de Datos
- [x] Campos añadidos a `Caregiver`:
  - `workMode` (hourly|live-in|both) - default: 'hourly'
  - `monthlyRate` (decimal 10,2)
  - `acceptsPets` (boolean nullable)
  - `isSmoker` (boolean nullable)
  - `dietaryRegime` (string 50 nullable)
  - `hasDriverLicense` (boolean nullable)
  - `availableImmediately` (boolean nullable)
  - `availableFrom` (date nullable)

- [x] Campos añadidos a `WorkSchedule`:
  - `workMode` (hourly|live-in) - default: 'hourly'
  - `agreedRate` (decimal 10,2 nullable)
  - `daysOff` (text nullable)
  - `accommodationDetails` (json nullable)
  - `endReason` (string 50 nullable)

### Validación de Entidades
- [x] `Caregiver::setWorkMode()` - Valida solo 'hourly', 'live-in', 'both'
- [x] `Caregiver::offersLiveInWork()` - Helper method
- [x] `Caregiver::offersHourlyWork()` - Helper method
- [x] `Caregiver::hasCompleteLiveInInfo()` - Validación de campos obligatorios
- [x] `WorkSchedule::setWorkMode()` - Valida solo 'hourly', 'live-in'
- [x] `WorkSchedule::isLiveInWork()` - Helper method
- [x] `WorkSchedule::isHourlyWork()` - Helper method
- [x] `WorkSchedule::hasCompleteLiveInInfo()` - Validación de campos obligatorios

---

## Phase 2: Perfil del Cuidador ✅ COMPLETADO

### Formulario de Edición de Perfil
**Archivo**: `templates/caregiver/profile.html.twig`

- [x] Sección "Tipo de trabajo ofrecido"
  - Radio buttons: Por horas | Trabajo interno | Ambos
  - Condicional: muestra campos según selección

- [x] Campos trabajo por horas (x-show="workMode === 'hourly' || workMode === 'both'")
  - Input: Tarifa por hora (required)

- [x] Campos trabajo interno (x-show="workMode === 'live-in' || workMode === 'both'")
  - Input: Tarifa mensual (required, min: 1000, step: 50)
  - Checkbox: ¿Acepta mascotas?
  - Checkbox: ¿Es fumador/a?
  - Select: Régimen alimenticio (omnívoro|vegetariano|vegano|otro)
  - Checkbox: ¿Tiene carnet de conducir?
  - Checkbox: ¿Disponible inmediatamente?
  - Date input: Disponible desde (si no inmediato)

### API Endpoint
**Archivo**: `src/Controller/CaregiverDashboardController.php`
**Ruta**: `POST /api/caregiver/professional-info`

- [x] Recibe campo `workMode`
- [x] Validación condicional:
  - Si 'hourly' o 'both': require hourlyRate
  - Si 'live-in' o 'both': require monthlyRate, isSmoker, hasDriverLicense, availableImmediately
- [x] Guarda todos los campos en BD

---

## Phase 3: Búsqueda y Filtros ✅ COMPLETADO

### Dashboard Familia - Filtros
**Archivo**: `templates/family/dashboard.html.twig`

- [x] Filtro "Tipo de trabajo" (Alpine.js: `selectedWorkMode`)
  - Checkbox: Por horas
  - Checkbox: Trabajo interno

- [x] Slider dinámico de tarifa:
  - Si solo "Por horas": muestra "€/hora" (max 50)
  - Si solo "Trabajo interno": muestra "€/mes" (max 3000)
  - Si ambos o ninguno: oculto

- [x] Función `filterCaregivers()`:
  - Filtra por `workMode` usando `offersHourlyWork()` / `offersLiveInWork()`
  - Filtra por tarifa según tipo de trabajo seleccionado

### Repositorio
**Archivo**: `src/Repository/CaregiverRepository.php`
**Método**: `findByFilters()`

- [x] Filtro `workMode` con lógica:
  - Si 1 seleccionado: muestra cuidadores con ese modo o 'both'
  - Si 2 seleccionados: muestra todos
  - Si 0 seleccionados: no filtra

- [x] Filtro `maxRate` con lógica:
  - Si solo hourly: filtra por `hourlyRate`
  - Si solo live-in: filtra por `monthlyRate`
  - Si ambos: acepta si cualquier tarifa cumple

---

## Phase 4: Formulario de Propuesta ✅ COMPLETADO

### Modal de Propuesta (Familia)
**Archivo**: `templates/family/_partials/meeting_modal.html.twig`

- [x] Selector de tipo (si cuidador ofrece 'both'):
  - Botón: Por horas (azul, muestra hourlyRate)
  - Botón: Trabajo interno (morado, muestra monthlyRate)

- [x] Formulario trabajo por horas (x-show="proposalWorkMode === 'hourly'"):
  - Timeline semanal existente
  - Validación: al menos 1 slot

- [x] Formulario trabajo interno (x-show="proposalWorkMode === 'live-in'"):
  - Date input: Fecha de inicio (required, min: hoy)
  - Textarea: Días libres (required, placeholder: "Ej: Domingos completos + miércoles tarde")
  - 3 Checkboxes alojamiento (required al menos 1):
    * Habitación individual
    * Baño privado
    * Comidas incluidas
  - Number input: Tarifa mensual (required, min: 1000, step: 50)
  - Textarea: Descripción necesidades (required, rows: 4)
  - Info box morado: "El cuidador vivirá en tu hogar 24/7"

### JavaScript (Familia)
**Archivo**: `templates/family/dashboard.html.twig`

- [x] Data structures:
  - `proposalWorkMode`: null | 'hourly' | 'live-in'
  - `liveInData`: { startDate, daysOff, agreedRate, privateRoom, privateBathroom, mealsIncluded, notes }

- [x] Función `openCaregiverDetails()`:
  - Auto-inicializa `proposalWorkMode` según `caregiver.workMode`
  - Pre-rellena `liveInData.agreedRate` con `caregiver.monthlyRate`

- [x] Función `submitLiveInRequest()`:
  - Valida: al menos 1 checkbox de alojamiento marcado
  - Muestra modal de confirmación

- [x] Función `submitLiveInToBackend()`:
  - Envía JSON con workMode='live-in'
  - Campos: startDate, daysOff, agreedRate, accommodationDetails, message

- [x] Función `confirmAndSubmitMeeting()`:
  - Enruta a `submitLiveInToBackend()` o `submitHourlyToBackend()` según `proposalWorkMode`

### Backend API
**Archivo**: `src/Controller/WorkScheduleController.php`
**Método**: `proposeSchedule()`
**Ruta**: `POST /api/work-schedule/propose`

- [x] Detecta `workMode` del request (default: 'hourly')
- [x] Validación condicional:
  - Si 'live-in': require startDate, daysOff, agreedRate, accommodationDetails
  - Si 'hourly': require schedule
- [x] Asignación de datos:
  - Si 'live-in': guarda campos live-in, nullifica schedule
  - Si 'hourly': guarda schedule, nullifica campos live-in
- [x] Crea WorkSchedule con status 'proposed'

---

## Phase 5: Visualización de Contratos ✅ COMPLETADO

### Template Confirmado
**Archivo**: `templates/work_schedule/confirmed.html.twig`

- [x] Banner condicional:
  - Live-in: morado, "🏠 Trabajo interno confirmado"
  - Hourly: verde, "⏰ Trabajo por horas confirmado"

- [x] Vista live-in (x-if="workSchedule.workMode === 'live-in'"):
  - Tarjeta: Fecha de inicio
  - Tarjeta: Días libres acordados
  - Tarjeta: Tarifa mensual (grande, destacada)
  - Tarjeta: Alojamiento incluido (checkboxes con ✓/✗)
  - Tarjeta: Descripción del trabajo (si existe)

- [x] Vista hourly (x-else):
  - Calendario semanal con horarios (existente)

- [x] Panel lateral - Resumen:
  - Live-in:
    * Tipo de trabajo: 🏠 Interno
    * Tarifa mensual fija
    * Disponibilidad: 24/7
    * Costo/Ingresos mensuales
  - Hourly:
    * Total horas/semana
    * Desglose por día
    * Costo/Ingresos estimados

- [x] Acciones:
  - Botón "Proponer modificación": **oculto para live-in** (solo hourly)
  - Botón "Enviar mensaje": siempre visible
  - Botón "Finalizar trabajo" (cuidador): siempre visible

### Dashboard Familia - Mis Cuidadores
**Archivo**: `templates/family/caregivers.html.twig`

- [x] Badges tipo de trabajo:
  - Live-in: morado "🏠 Trabajo interno"
  - Hourly: azul "⏰ Por horas"

- [x] Tarifa mostrada:
  - Live-in: "X€/mes 🏠" (morado bold)
  - Hourly: "X€/hora" (normal)

- [x] Aplicado a trabajos activos Y finalizados

### Dashboard Cuidador - Mis Familias
**Archivo**: `templates/caregiver/families.html.twig`

- [x] Badges tipo de trabajo (igual que familia):
  - Live-in: morado "🏠 Trabajo interno"
  - Hourly: azul "⏰ Por horas"

---

## Phase 6: Pruebas de Integración ⏳ EN PROGRESO

### Flujo Completo Trabajo Interno

#### 1. Setup Cuidador
- [ ] Navegar a `/cuidador/dashboard/perfil`
- [ ] Seleccionar "Trabajo interno" o "Ambos"
- [ ] Rellenar campos obligatorios:
  * Tarifa mensual: 2000€
  * Fumador: No
  * Carnet: Sí
  * Disponibilidad: Inmediata
- [ ] Guardar
- [ ] Verificar que se guardó en BD

#### 2. Búsqueda Familia
- [ ] Navegar a `/family/dashboard`
- [ ] Marcar checkbox "Trabajo interno"
- [ ] Verificar que slider cambia a "€/mes" (max 3000)
- [ ] Mover slider a 2500
- [ ] Verificar que cuidador aparece en resultados
- [ ] Verificar badge "🏠 Trabajo interno" o "Ambos"

#### 3. Propuesta Familia
- [ ] Click en cuidador
- [ ] Si ofrece "both": seleccionar "Trabajo interno"
- [ ] Rellenar formulario:
  * Fecha inicio: [fecha futura]
  * Días libres: "Domingos completos"
  * Alojamiento: Marcar al menos 1
  * Tarifa: 2100€
  * Descripción: "Cuidado 24/7 para persona mayor"
- [ ] Enviar propuesta
- [ ] Verificar WorkSchedule creado con:
  * workMode = 'live-in'
  * status = 'proposed'
  * schedule = null
  * daysOff, agreedRate, accommodationDetails rellenos

#### 4. Revisión Cuidador
- [ ] Login como cuidador
- [ ] Navegar a dashboard
- [ ] Verificar badge rojo "Propuesta pendiente"
- [ ] Click para revisar
- [ ] Verificar que muestra:
  * Fecha de inicio
  * Días libres
  * Tarifa mensual
  * Alojamiento
  * Descripción
- [ ] Aceptar propuesta
- [ ] Verificar status = 'confirmed'

#### 5. Visualización Confirmado
- [ ] Navegar a `/horarios/{id}/confirmed` como familia
- [ ] Verificar banner morado "🏠 Trabajo interno confirmado"
- [ ] Verificar que NO hay calendario semanal
- [ ] Verificar tarjetas:
  * Fecha inicio ✓
  * Días libres ✓
  * Tarifa mensual grande ✓
  * Alojamiento con checkmarks ✓
- [ ] Verificar panel lateral:
  * Tipo: 🏠 Interno
  * Tarifa mensual
  * Disponibilidad: 24/7
- [ ] Verificar que botón "Proponer modificación" NO aparece

#### 6. Dashboard "Mis Cuidadores"
- [ ] Navegar a `/family/mis-cuidadores`
- [ ] Verificar cuidador en lista
- [ ] Verificar badges:
  * ✓ Colaboración activa
  * 🏠 Trabajo interno
- [ ] Verificar tarifa: "2100€/mes 🏠" (morado)

#### 7. Dashboard "Mis Familias" (Cuidador)
- [ ] Login como cuidador
- [ ] Navegar a `/cuidador/mis-familias`
- [ ] Verificar familia en lista
- [ ] Verificar badges:
  * ✓ Colaboración activa
  * 🏠 Trabajo interno

### Flujo Completo Trabajo Mixto (Cuidador ofrece "both")

#### 8. Propuesta Hourly desde "both"
- [ ] Familia selecciona cuidador con workMode='both'
- [ ] Click en cuidador
- [ ] Verificar selector de tipo:
  * Botón "Por horas" (azul)
  * Botón "Trabajo interno" (morado)
- [ ] Seleccionar "Por horas"
- [ ] Rellenar calendario semanal
- [ ] Enviar
- [ ] Verificar WorkSchedule con workMode='hourly'

#### 9. Propuesta Live-in desde "both"
- [ ] Repetir pero seleccionar "Trabajo interno"
- [ ] Verificar que muestra formulario live-in
- [ ] Completar y enviar
- [ ] Verificar WorkSchedule con workMode='live-in'

### Reglas de Negocio

#### 10. Validaciones Frontend
- [ ] Formulario live-in:
  * No permite enviar sin al menos 1 checkbox alojamiento
  * Fecha inicio no puede ser pasada
  * Tarifa mensual mínimo 1000€

#### 11. Validaciones Backend
- [ ] API rechaza live-in sin:
  * startDate
  * daysOff
  * agreedRate
  * accommodationDetails
- [ ] API rechaza hourly sin schedule

#### 12. Filtros Búsqueda
- [ ] Solo "Por horas" marcado:
  * Muestra cuidadores con workMode='hourly' o 'both'
  * Filtra por hourlyRate
- [ ] Solo "Trabajo interno" marcado:
  * Muestra cuidadores con workMode='live-in' o 'both'
  * Filtra por monthlyRate
- [ ] Ambos marcados:
  * Muestra todos
  * Filtra por tarifa apropiada según workMode de cada cuidador
- [ ] Ninguno marcado:
  * Muestra todos sin filtrar

### Edge Cases

#### 13. Cuidador solo Hourly
- [ ] No puede verse formulario live-in en propuesta
- [ ] `proposalWorkMode` auto-inicializa a 'hourly'
- [ ] No hay selector de tipo

#### 14. Cuidador solo Live-in
- [ ] No puede verse formulario hourly en propuesta
- [ ] `proposalWorkMode` auto-inicializa a 'live-in'
- [ ] No hay selector de tipo

#### 15. Cambio de workMode en Perfil
- [ ] Cuidador cambia de 'hourly' a 'live-in'
- [ ] Verifica que campos hourly se vuelven opcionales
- [ ] Verifica que campos live-in se vuelven obligatorios

#### 16. WorkSchedule Legacy
- [ ] WorkSchedule antiguo sin workMode:
  * Default a 'hourly'
  * Muestra calendario normal
  * No rompe nada

### Compatibilidad Backwards

#### 17. Cuidadores Existentes
- [ ] Cuidador creado antes de migración:
  * workMode default = 'hourly'
  * Aparece en búsqueda como "Por horas"
  * Formulario propuesta muestra solo hourly

#### 18. WorkSchedules Existentes
- [ ] WorkSchedule creado antes de migración:
  * workMode default = 'hourly'
  * Vista confirmada muestra calendario
  * No rompe funcionalidad

---

## Métricas de Calidad

### Código
- [x] Sin errores de sintaxis PHP
- [x] Sin errores de sintaxis JavaScript
- [x] Sin errores de sintaxis Twig
- [ ] Sin warnings de tipo en Symfony profiler
- [ ] Sin errores en consola del navegador

### Base de Datos
- [ ] Todas las migraciones aplicadas correctamente
- [ ] Campos nullable donde corresponde
- [ ] Valores default correctos
- [ ] No hay constraint violations

### UX/UI
- [x] Color scheme consistente (morado = live-in, azul/verde = hourly)
- [x] Formularios responsivos (mobile-friendly)
- [x] Loading states en operaciones async
- [x] Mensajes de error claros
- [ ] Validaciones en tiempo real

### Performance
- [ ] Queries optimizadas (no N+1)
- [ ] Filtros en BD cuando posible (no solo PHP)
- [ ] JSON fields indexed si es necesario

---

## Documentación

- [x] `TRABAJO_INTERNO_SPECS.md` - Especificaciones completas
- [x] `CLAUDE.md` - Actualizado con nuevo flujo
- [x] `VALIDATION_CHECKLIST.md` - Este documento
- [ ] Comentarios en código para secciones críticas

---

## Estado Final

**Phases 1-5**: ✅ **100% COMPLETADAS**
**Phase 6**: ⏳ **EN PROGRESO - Pendiente pruebas manuales**

### Próximos Pasos
1. Ejecutar pruebas manuales (items 1-18)
2. Corregir bugs encontrados
3. Optimizar queries si hay problemas de performance
4. Añadir tests automatizados (opcional)

### Notas
- Todo el código está implementado y sin errores de sintaxis
- La integración es completa (Frontend ↔ Backend ↔ BD)
- Falta solo validación manual del flujo completo de usuario
