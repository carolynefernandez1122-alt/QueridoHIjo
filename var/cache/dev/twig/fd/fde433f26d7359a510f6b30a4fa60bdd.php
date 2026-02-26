<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* caregiver/_partials/dashboard_script.js.twig */
class __TwigTemplate_9587cfdae9dd0945f8f3dc9dcde29af9 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/_partials/dashboard_script.js.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/_partials/dashboard_script.js.twig"));

        // line 1
        yield "<script>
    function caregiverDashboard() {
        return {
            mobileMenuOpen: false,
            activeTab: 'dashboard',
            editingPersonal: false,
            editingProfessional: false,
            editingWorkMode: false,
            showAddCertModal: false,
            showDeleteCertModal: false,
            certToDelete: null,
            showCameraModal: false,
            cameraStream: null,
            cameraType: null, // 'dni' o 'selfie'
            submittingCertification: false,
            newCertification: {
                name: '',
                file: null
            },
            toasts: [],
            selfiePreview: null,
            dniPhotoPreview: null,
            identityDocuments: {
                dniPhoto: null,
                selfie: null
            },
            calendarMonth: new Date(),
            calendarMeetings: ";
        // line 28
        if (array_key_exists("weeklyMeetings", $context)) {
            yield json_encode((isset($context["weeklyMeetings"]) || array_key_exists("weeklyMeetings", $context) ? $context["weeklyMeetings"] : (function () { throw new RuntimeError('Variable "weeklyMeetings" does not exist.', 28, $this->source); })()));
        } else {
            yield "[]";
        }
        yield ",
            personalForm: {
                firstName: '";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 30, $this->source); })()), "firstName", [], "any", false, false, false, 30), "js", null, true);
        yield "',
                lastName: '";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 31, $this->source); })()), "lastName", [], "any", false, false, false, 31), "js", null, true);
        yield "',
                phone: '";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 32, $this->source); })()), "phone", [], "any", false, false, false, 32), "js", null, true);
        yield "',
                address: '";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 33, $this->source); })()), "address", [], "any", false, false, false, 33), "js", null, true);
        yield "',
                city: '";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 34, $this->source); })()), "city", [], "any", false, false, false, 34), "js", null, true);
        yield "',
                postalCode: '";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 35, $this->source); })()), "postalCode", [], "any", false, false, false, 35), "js", null, true);
        yield "'
            },
            professionalForm: {
                bio: ";
        // line 38
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 38, $this->source); })()), "bio", [], "any", false, false, false, 38));
        yield ",
                yearsOfExperience: ";
        // line 39
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "yearsOfExperience", [], "any", true, true, false, 39) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 39, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 39)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 39, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 39), "js", null, true)) : (0));
        yield ",
                hourlyRate: ";
        // line 40
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "hourlyRate", [], "any", true, true, false, 40) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 40, $this->source); })()), "hourlyRate", [], "any", false, false, false, 40)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 40, $this->source); })()), "hourlyRate", [], "any", false, false, false, 40), "js", null, true)) : (0));
        yield ",
                services: ";
        // line 41
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 41, $this->source); })()), "services", [], "any", false, false, false, 41));
        yield " || [],
                languages: ";
        // line 42
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 42, $this->source); })()), "languages", [], "any", false, false, false, 42));
        yield " || []
            },
            workModeForm: {
                workMode: '";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 45, $this->source); })()), "workMode", [], "any", false, false, false, 45), "js", null, true);
        yield "',
                monthlyRate: ";
        // line 46
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "monthlyRate", [], "any", true, true, false, 46) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 46, $this->source); })()), "monthlyRate", [], "any", false, false, false, 46)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 46, $this->source); })()), "monthlyRate", [], "any", false, false, false, 46), "js", null, true)) : ("null"));
        yield ",
                isSmoker: ";
        // line 47
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 47, $this->source); })()), "isSmoker", [], "any", false, false, false, 47) === true)) ? ("true") : ((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 47, $this->source); })()), "isSmoker", [], "any", false, false, false, 47) === false)) ? ("false") : ("null"))));
        yield ",
                hasDriverLicense: ";
        // line 48
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 48, $this->source); })()), "hasDriverLicense", [], "any", false, false, false, 48) === true)) ? ("true") : ((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 48, $this->source); })()), "hasDriverLicense", [], "any", false, false, false, 48) === false)) ? ("false") : ("null"))));
        yield ",
                availableImmediately: ";
        // line 49
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 49, $this->source); })()), "availableImmediately", [], "any", false, false, false, 49) === true)) ? ("true") : ((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 49, $this->source); })()), "availableImmediately", [], "any", false, false, false, 49) === false)) ? ("false") : ("null"))));
        yield ",
                availableFrom: '";
        // line 50
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 50, $this->source); })()), "availableFrom", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 50, $this->source); })()), "availableFrom", [], "any", false, false, false, 50), "Y-m-d"), "js", null, true)) : (""));
        yield "'
            },
            showAvailabilityModal: false,
            availability: ";
        // line 53
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 53, $this->source); })()), "availability", [], "any", false, false, false, 53));
        yield " || {},
            weeklySchedule: [
                { name: 'Lun', key: 'monday', slots: [] },
                { name: 'Mar', key: 'tuesday', slots: [] },
                { name: 'Mié', key: 'wednesday', slots: [] },
                { name: 'Jue', key: 'thursday', slots: [] },
                { name: 'Vie', key: 'friday', slots: [] },
                { name: 'Sáb', key: 'saturday', slots: [] },
                { name: 'Dom', key: 'sunday', slots: [] }
            ],
            submitting: false,
            submittingVerification: false,
            showDeleteInsuranceModal: false,
            submittingInsurance: false,
            insuranceData: {
                file: null,
                company: '',
                expiryDate: '',
                coverageAmount: 300000
            },
            showToast: function(message, type = 'info') {
                if (!this.toasts) {
                    this.toasts = [];
                }
                const toast = { message, type, show: true, id: Date.now() };
                this.toasts.push(toast);
                setTimeout(() => {
                    // Vérifier que toasts existe toujours avant de manipuler
                    if (this.toasts && Array.isArray(this.toasts)) {
                        toast.show = false;
                        setTimeout(() => {
                            if (this.toasts && Array.isArray(this.toasts)) {
                                this.toasts = this.toasts.filter(t => t.id !== toast.id);
                            }
                        }, 300);
                    }
                }, 5000);
            },
            openDniCamera: async function() {
                this.showCameraModal = true;
                this.cameraType = 'dni'; // Diferencia del tipo de cámara

                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 960 } }, // Cámara trasera
                        audio: false
                    });
                    this.cameraStream = stream;

                    setTimeout(() => {
                        if (this.\$refs.selfieVideo) {
                            this.\$refs.selfieVideo.srcObject = stream;
                        }
                    }, 100);
                } catch (error) {
                    console.error('Error accessing camera:', error);
                    this.showToast('No se pudo acceder a la cámara. Por favor, verifica los permisos.', 'error');
                    this.closeCameraModal();
                }
            },
            removeDniPhoto: function() {
                this.identityDocuments.dniPhoto = null;
                if (this.dniPhotoPreview) {
                    URL.revokeObjectURL(this.dniPhotoPreview);
                    this.dniPhotoPreview = null;
                }
                this.showToast('Foto del DNI eliminada', 'info');
            },
            openSelfieCamera: async function() {
                this.showCameraModal = true;
                this.cameraType = 'selfie'; // Marca como selfie

                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 960 } }, // Cámara frontal
                        audio: false
                    });
                    this.cameraStream = stream;

                    setTimeout(() => {
                        if (this.\$refs.selfieVideo) {
                            this.\$refs.selfieVideo.srcObject = stream;
                        }
                    }, 100);
                } catch (error) {
                    console.error('Error accessing camera:', error);
                    this.showToast('No se pudo acceder a la cámara. Por favor, verifica los permisos.', 'error');
                    this.closeCameraModal();
                }
            },
            closeCameraModal: function() {
                if (this.cameraStream) {
                    this.cameraStream.getTracks().forEach(track => track.stop());
                    this.cameraStream = null;
                }
                this.showCameraModal = false;
            },
            captureSelfie: function() {
                const video = this.\$refs.selfieVideo;
                const canvas = this.\$refs.selfieCanvas;

                if (!video || !canvas) return;

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                const context = canvas.getContext('2d');

                // Si es selfie (cámara frontal), hacer flip horizontal
                if (this.cameraType === 'selfie') {
                    context.translate(canvas.width, 0);
                    context.scale(-1, 1);
                }

                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                canvas.toBlob((blob) => {
                    if (this.cameraType === 'dni') {
                        const file = new File([blob], 'dni_photo.jpg', { type: 'image/jpeg' });
                        this.identityDocuments.dniPhoto = file;
                        this.dniPhotoPreview = URL.createObjectURL(blob);
                        this.showToast('Foto del DNI capturada correctamente', 'success');
                    } else {
                        const file = new File([blob], 'selfie.jpg', { type: 'image/jpeg' });
                        this.identityDocuments.selfie = file;
                        this.selfiePreview = URL.createObjectURL(blob);
                        this.showToast('Selfie capturada correctamente', 'success');
                    }

                    this.closeCameraModal();
                }, 'image/jpeg', 0.92);
            },
            removeSelfie: function() {
                if (this.selfiePreview) {
                    URL.revokeObjectURL(this.selfiePreview);
                }
                this.identityDocuments.selfie = null;
                this.selfiePreview = null;
            },
            getTimeSlots: function() {
                return {
                    'morning': { name: 'Mañana', hours: '8:00 - 12:00' },
                    'afternoon': { name: 'Tarde', hours: '12:00 - 18:00' },
                    'evening': { name: 'Noche', hours: '18:00 - 22:00' },
                    'night': { name: 'Madrugada', hours: '22:00 - 8:00' }
                };
            },
            getCurrentMonthLabel: function() {
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${months[this.currentMonth.getMonth()]} \${this.currentMonth.getFullYear()}`;
            },
            changeMonth: function(direction) {
                this.currentMonth = new Date(this.currentMonth.getFullYear(), this.currentMonth.getMonth() + direction, 1);
                this.selectedDate = null;
            },
            getCalendarDays: function() {
                const year = this.currentMonth.getFullYear();
                const month = this.currentMonth.getMonth();

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);

                // Ajustar para que empiece en lunes (1) en lugar de domingo (0)
                let startingDayOfWeek = firstDay.getDay();
                startingDayOfWeek = startingDayOfWeek === 0 ? 6 : startingDayOfWeek - 1;

                const days = [];

                // Días del mes anterior
                const prevMonthLastDay = new Date(year, month, 0).getDate();
                for (let i = startingDayOfWeek - 1; i >= 0; i--) {
                    days.push({
                        date: prevMonthLastDay - i,
                        isCurrentMonth: false,
                        dateString: null,
                        key: `prev-\${prevMonthLastDay - i}`
                    });
                }

                // Días del mes actual
                for (let day = 1; day <= lastDay.getDate(); day++) {
                    const dateString = `\${year}-\${String(month + 1).padStart(2, '0')}-\${String(day).padStart(2, '0')}`;
                    days.push({
                        date: day,
                        isCurrentMonth: true,
                        dateString: dateString,
                        key: dateString
                    });
                }

                // Días del mes siguiente
                const remainingDays = 42 - days.length; // 6 semanas
                for (let day = 1; day <= remainingDays; day++) {
                    days.push({
                        date: day,
                        isCurrentMonth: false,
                        dateString: null,
                        key: `next-\${day}`
                    });
                }

                return days;
            },
            selectDay: function(dateString) {
                if (!dateString) return;
                this.selectedDate = dateString;
                this.customSlot = { start: '', end: '' };
            },
            isDaySelected: function(dateString) {
                return this.tempAvailability[dateString] && this.tempAvailability[dateString].length > 0;
            },
            getSelectedSlotsCount: function(dateString) {
                return this.tempAvailability[dateString] ? this.tempAvailability[dateString].length : 0;
            },
            isQuickSlotSelectedForDate: function(slotKey) {
                if (!this.selectedDate || !this.tempAvailability[this.selectedDate]) return false;
                return this.tempAvailability[this.selectedDate].some(slot =>
                    slot.type === 'quick' && slot.slot === slotKey
                );
            },
            toggleQuickSlotForDate: function(slotKey) {
                if (!this.selectedDate) return;

                if (!this.tempAvailability[this.selectedDate]) {
                    this.tempAvailability[this.selectedDate] = [];
                }

                const index = this.tempAvailability[this.selectedDate].findIndex(slot =>
                    slot.type === 'quick' && slot.slot === slotKey
                );

                if (index > -1) {
                    this.tempAvailability[this.selectedDate].splice(index, 1);
                    if (this.tempAvailability[this.selectedDate].length === 0) {
                        delete this.tempAvailability[this.selectedDate];
                    }
                } else {
                    this.tempAvailability[this.selectedDate].push({
                        type: 'quick',
                        slot: slotKey
                    });
                }
            },
            addCustomSlotForDate: function() {
                if (!this.selectedDate || !this.customSlot.start || !this.customSlot.end) return;

                // Validar que hora fin > hora inicio
                if (this.customSlot.start >= this.customSlot.end) {
                    this.showToast('La hora de fin debe ser posterior a la hora de inicio', 'warning');
                    return;
                }

                if (!this.tempAvailability[this.selectedDate]) {
                    this.tempAvailability[this.selectedDate] = [];
                }

                this.tempAvailability[this.selectedDate].push({
                    type: 'custom',
                    start: this.customSlot.start,
                    end: this.customSlot.end
                });

                // Forzar actualización reactiva
                this.tempAvailability = { ...this.tempAvailability };

                // Reset custom slot inputs
                this.customSlot = { start: '', end: '' };

                this.showToast('Horario añadido correctamente', 'success');
            },
            getConfiguredSlotsForDate: function() {
                if (!this.selectedDate || !this.tempAvailability[this.selectedDate]) return [];

                return this.tempAvailability[this.selectedDate].map(slot => {
                    if (slot.type === 'quick') {
                        const timeSlot = this.getTimeSlots()[slot.slot];
                        return {
                            label: `\${timeSlot.name} (\${timeSlot.hours})`,
                            ...slot
                        };
                    } else {
                        return {
                            label: `\${slot.start} - \${slot.end}`,
                            ...slot
                        };
                    }
                });
            },
            removeSlotForDate: function(index) {
                if (!this.selectedDate || !this.tempAvailability[this.selectedDate]) return;

                this.tempAvailability[this.selectedDate].splice(index, 1);

                if (this.tempAvailability[this.selectedDate].length === 0) {
                    delete this.tempAvailability[this.selectedDate];
                }

                // Forzar actualización reactiva
                this.tempAvailability = { ...this.tempAvailability };

                this.showToast('Horario eliminado', 'info');
            },
            formatSelectedDate: function() {
                if (!this.selectedDate) return '';
                const date = new Date(this.selectedDate + 'T00:00:00');
                const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${days[date.getDay()]} \${date.getDate()} de \${months[date.getMonth()]}`;
            },
            getTimeSlotLabel: function(slot) {
                const slots = this.getTimeSlots();
                return slots[slot] ? `\${slots[slot].name} (\${slots[slot].hours})` : slot;
            },
            hasAvailability: function() {
                if (!this.availability || typeof this.availability !== 'object') return false;
                if (this.availability.weekly && Object.keys(this.availability.weekly).length > 0) return true;
                return Object.keys(this.availability).length > 0;
            },
            formatDateShort: function(dateString) {
                const date = new Date(dateString + 'T00:00:00');
                const days = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
                const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                return `\${days[date.getDay()]} \${date.getDate()} \${months[date.getMonth()]}`;
            },
            formatSlotForDisplay: function(slot) {
                if (slot.type === 'quick') {
                    const timeSlot = this.getTimeSlots()[slot.slot];
                    return timeSlot ? timeSlot.name : slot.slot;
                } else {
                    return `\${slot.start} - \${slot.end}`;
                }
            },
            updateWeeklyAvailability: async function() {
                this.submitting = true;

                try {
                    // Convertir weeklySchedule a formato availability
                    const availability = { weekly: {} };

                    this.weeklySchedule.forEach(day => {
                        if (day.slots.length > 0) {
                            availability.weekly[day.key] = day.slots;
                        }
                    });

                    const response = await fetch('/api/caregiver/availability', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ availability })
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    this.availability = availability;
                    this.submitting = false;

                    // Usar \$nextTick para esperar a que Alpine termine sus actualizaciones
                    this.\$nextTick(() => {
                        this.showAvailabilityModal = false;
                        this.showToast('Disponibilidad semanal actualizada correctamente', 'success');
                    });

                } catch (error) {
                    console.error('Error updating availability:', error);
                    this.submitting = false;
                    this.showToast('Hubo un error al actualizar la disponibilidad. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            // Nouvelles fonctions pour la grille de sélection d'horaires
            toggleSlot: function(dayKey, slotKey) {
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                if (!day) return;

                const index = day.slots.indexOf(slotKey);
                if (index > -1) {
                    // Désélectionner
                    day.slots.splice(index, 1);
                } else {
                    // Sélectionner
                    day.slots.push(slotKey);
                }
            },
            isSlotSelected: function(dayKey, slotKey) {
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                return day && day.slots.includes(slotKey);
            },
            handleProfilePictureUpload: async function(event) {
                const file = event.target.files[0];
                if (!file) return;

                // Validar tipo de archivo
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    this.showToast('Solo se permiten archivos JPG, PNG o GIF', 'error');
                    event.target.value = '';
                    return;
                }

                // Validar tamaño (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    this.showToast('El archivo es demasiado grande. Máximo 2MB', 'error');
                    event.target.value = '';
                    return;
                }

                // Subir inmediatamente
                try {
                    const formData = new FormData();
                    formData.append('file', file);

                    const response = await fetch('/api/caregiver/profile-picture', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al subir foto');
                    }

                    const result = await response.json();
                    this.showToast('Foto de perfil actualizada correctamente', 'success');

                    // Recargar página para mostrar nueva foto
                    setTimeout(() => window.location.href = '";
        // line 482
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Error al subir la foto de perfil', 'error');
                    event.target.value = '';
                }
            },
            updatePersonalInfo: async function() {
                try {
                    const response = await fetch('/api/caregiver/profile/personal', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.personalForm)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al actualizar');
                    }

                    this.showToast('Información personal actualizada correctamente', 'success');
                    this.editingPersonal = false;
                    setTimeout(() => window.location.href = '";
        // line 506
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('Hubo un error al actualizar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            updateProfessionalInfo: async function() {
                try {
                    const response = await fetch('/api/caregiver/profile/professional', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.professionalForm)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al actualizar');
                    }

                    this.showToast('Información profesional actualizada correctamente', 'success');
                    this.editingProfessional = false;
                    setTimeout(() => window.location.href = '";
        // line 529
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('Hubo un error al actualizar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            updateWorkMode: async function() {
                // Validaciones
                if ((this.workModeForm.workMode === 'live-in' || this.workModeForm.workMode === 'both') && !this.workModeForm.monthlyRate) {
                    this.showToast('La tarifa mensual es obligatoria para trabajo interno', 'error');
                    return;
                }
                if ((this.workModeForm.workMode === 'live-in' || this.workModeForm.workMode === 'both') && this.workModeForm.monthlyRate < 1000) {
                    this.showToast('La tarifa mensual mínima es 1.000€', 'error');
                    return;
                }
                if ((this.workModeForm.workMode === 'live-in' || this.workModeForm.workMode === 'both')) {
                    if (this.workModeForm.isSmoker === null || this.workModeForm.hasDriverLicense === null ||
                        this.workModeForm.availableImmediately === null) {
                        this.showToast('Todos los campos de trabajo interno son obligatorios', 'error');
                        return;
                    }
                    if (this.workModeForm.availableImmediately === false && !this.workModeForm.availableFrom) {
                        this.showToast('Debes especificar la fecha de disponibilidad', 'error');
                        return;
                    }
                }

                try {
                    const response = await fetch('/api/caregiver/work-mode', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.workModeForm)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al actualizar');
                    }

                    this.showToast('Modalidad de trabajo actualizada correctamente', 'success');
                    this.editingWorkMode = false;
                    setTimeout(() => window.location.href = '";
        // line 573
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al actualizar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            handleCertificationFileUpload: function(event) {
                const file = event.target.files[0];
                if (file) {
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        this.showToast('Solo se permiten archivos PDF, JPG o PNG', 'error');
                        event.target.value = '';
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        this.showToast('El archivo es demasiado grande. Máximo 5MB', 'error');
                        event.target.value = '';
                        return;
                    }
                    this.newCertification.file = file;
                }
            },
            resetCertificationForm: function() {
                this.newCertification = {
                    name: '',
                    file: null
                };
                // Seulement réinitialiser le champ file si le modal est ouvert
                if (this.showAddCertModal && this.\$refs.certFile) {
                    this.\$refs.certFile.value = '';
                }
            },
            addCertification: async function() {
                if (!this.newCertification.name.trim() || this.submittingCertification) return;

                this.submittingCertification = true;

                try {
                    const formData = new FormData();
                    formData.append('certification', this.newCertification.name);
                    if (this.newCertification.file) {
                        formData.append('file', this.newCertification.file);
                    }

                    const response = await fetch('/api/caregiver/certifications', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error('Error al añadir certificación');
                    }

                    await response.json();

                    // Guardar mensaje en sessionStorage
                    sessionStorage.setItem('certificationAdded', 'true');

                    // Arrêter tous les scripts et rediriger
                    // Empêche Alpine.js de traiter d'autres événements
                    try { window.stop(); } catch(e) {}
                    window.location.replace('";
        // line 635
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "');

                    // Force l'arrêt d'exécution de ce script
                    throw new Error('Redirecting');
                } catch (error) {
                    if (error.message === 'Redirecting') {
                        return; // C'est notre redirection intentionnelle
                    }
                    console.error('Error:', error);
                    this.submittingCertification = false;
                    this.showToast('Hubo un error al añadir la certificación. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            removeCertification: function(certName) {
                this.certToDelete = certName;
                this.showDeleteCertModal = true;
            },
            confirmDeleteCertification: async function() {
                if (!this.certToDelete) return;

                try {
                    const response = await fetch('/api/caregiver/certifications', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            certification: this.certToDelete
                        })
                    });

                    if (!response.ok) {
                        throw new Error('Error al eliminar certificación');
                    }

                    await response.json();
                    this.showDeleteCertModal = false;
                    this.certToDelete = null;
                    sessionStorage.setItem('certificationRemoved', 'true');

                    try { window.stop(); } catch(e) {}
                    window.location.replace('";
        // line 676
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "');

                    throw new Error('Redirecting');
                } catch (error) {
                    if (error.message === 'Redirecting') {
                        return;
                    }
                    console.error('Error:', error);
                    this.showDeleteCertModal = false;
                    this.certToDelete = null;
                    this.showToast('Hubo un error al eliminar la certificación. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            submitIdentityVerification: async function() {
                if (!this.identityDocuments.dniPhoto || !this.identityDocuments.selfie) {
                    this.showToast('Por favor, completa ambos pasos: foto del DNI y selfie', 'warning');
                    return;
                }

                const formData = new FormData();
                formData.append('dni_photo', this.identityDocuments.dniPhoto);
                formData.append('selfie', this.identityDocuments.selfie);

                this.submittingVerification = true;

                try {
                    const response = await fetch('/api/caregiver/identity-verification', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || 'Error al enviar documentos');
                    }

                    // Verificación exitosa automática
                    if (result.verified === true) {
                        this.showToast(`✅ \${result.message}`, 'success');
                        setTimeout(() => window.location.href = '";
        // line 716
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 2500);
                    }
                    // Verificación requiere revisión manual
                    else if (result.verified === false) {
                        this.showToast(`⏳ \${result.message}`, 'info');
                        setTimeout(() => window.location.href = '";
        // line 721
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 3000);
                    }
                    // Fallback para respuestas sin campo verified
                    else {
                        this.showToast(result.message || 'Documentos enviados correctamente', 'success');
                        setTimeout(() => window.location.href = '";
        // line 726
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile"), "js", null, true);
        yield "', 2500);
                    }

                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al enviar los documentos. Por favor, inténtalo de nuevo.', 'error');
                } finally {
                    this.submittingVerification = false;
                }
            },
            // Calendar functions
            formatMonthYear: function(date) {
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                               'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${months[date.getMonth()]} \${date.getFullYear()}`;
            },
            formatDateLong: function(dateStr) {
                const date = new Date(dateStr);
                const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                               'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${days[date.getDay()]} \${date.getDate()} de \${months[date.getMonth()]}`;
            },
            previousMonth: function() {
                this.calendarMonth = new Date(this.calendarMonth.getFullYear(), this.calendarMonth.getMonth() - 1, 1);
            },
            nextMonth: function() {
                this.calendarMonth = new Date(this.calendarMonth.getFullYear(), this.calendarMonth.getMonth() + 1, 1);
            },
            todayMonth: function() {
                this.calendarMonth = new Date();
            },
            getCalendarDaysForMonth: function() {
                const year = this.calendarMonth.getFullYear();
                const month = this.calendarMonth.getMonth();

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);

                // Ajustar para que la semana empiece en Lunes (1) en lugar de Domingo (0)
                let dayOfWeek = firstDay.getDay();
                dayOfWeek = dayOfWeek === 0 ? 6 : dayOfWeek - 1;

                const days = [];
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                // Días del mes anterior
                const prevMonthLastDay = new Date(year, month, 0).getDate();
                for (let i = dayOfWeek - 1; i >= 0; i--) {
                    const day = prevMonthLastDay - i;
                    const date = new Date(year, month - 1, day);
                    days.push({
                        day: day,
                        dateStr: date.toISOString().split('T')[0],
                        isOtherMonth: true,
                        isToday: false
                    });
                }

                // Días del mes actual
                for (let day = 1; day <= lastDay.getDate(); day++) {
                    const date = new Date(year, month, day);
                    date.setHours(0, 0, 0, 0);
                    days.push({
                        day: day,
                        dateStr: date.toISOString().split('T')[0],
                        isOtherMonth: false,
                        isToday: date.getTime() === today.getTime()
                    });
                }

                // Días del mes siguiente para completar la cuadrícula
                const remainingDays = 35 - days.length;
                for (let day = 1; day <= remainingDays; day++) {
                    const date = new Date(year, month + 1, day);
                    days.push({
                        day: day,
                        dateStr: date.toISOString().split('T')[0],
                        isOtherMonth: true,
                        isToday: false
                    });
                }

                return days;
            },
            getMeetingsForDate: function(dateStr) {
                return this.calendarMeetings.filter(meeting => {
                    const meetingDate = new Date(meeting.meetingDate.date);
                    const meetingDateStr = meetingDate.toISOString().split('T')[0];
                    return meetingDateStr === dateStr && meeting.status === 'confirmed';
                }).map(meeting => ({
                    id: meeting.id,
                    time: meeting.timeSlot,
                    familyName: `\${meeting.family.firstName} \${meeting.family.lastName}`,
                    address: `\${meeting.address}, \${meeting.city}`,
                    notes: meeting.notes,
                    status: 'Confirmada',
                    date: meeting.meetingDate.date
                }));
            },
            getUpcomingMeetings: function() {
                if (!this.calendarMeetings || this.calendarMeetings.length === 0) {
                    return [];
                }

                const today = new Date();
                today.setHours(0, 0, 0, 0);

                return this.calendarMeetings
                    .filter(meeting => {
                        if (!meeting || !meeting.meetingDate || !meeting.meetingDate.date) {
                            return false;
                        }
                        const meetingDate = new Date(meeting.meetingDate.date);
                        meetingDate.setHours(0, 0, 0, 0);
                        return meetingDate >= today && meeting.status === 'confirmed';
                    })
                    .sort((a, b) => new Date(a.meetingDate.date) - new Date(b.meetingDate.date))
                    .slice(0, 10)
                    .map(meeting => ({
                        id: meeting.id,
                        time: meeting.timeSlot,
                        familyName: `\${meeting.family.firstName} \${meeting.family.lastName}`,
                        address: `\${meeting.address}, \${meeting.city}`,
                        notes: meeting.notes,
                        status: 'Confirmada',
                        date: meeting.meetingDate.date
                    }));
            },
            viewMeetingDetails: function(meeting) {
                this.showToast(`📅 \${meeting.time} - \${meeting.familyName}`, 'info');
            },
            viewCertification: async function(certName) {
                try {
                    // Abrir en nueva pestaña el archivo del certificado
                    const response = await fetch(`/api/caregiver/certifications/view?name=\${encodeURIComponent(certName)}`);

                    if (!response.ok) {
                        throw new Error('Archivo no encontrado');
                    }

                    const result = await response.json();

                    if (result.url) {
                        window.open(result.url, '_blank');
                    } else {
                        this.showToast('No hay archivo adjunto para esta certificación', 'info');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('No se pudo abrir el archivo del certificado', 'error');
                }
            },
            // Settings-specific properties and methods
            currentPassword: '',
            newPassword: '',
            confirmPassword: '',
            showPasswordForm: false,
            notifications: {
                newRequests: true,
                reminders: true,
                messages: true,
                newsletter: false
            },
            privacy: {
                showInSearch: true,
                showPhone: false
            },
            changePassword: async function() {
                if (this.newPassword !== this.confirmPassword) {
                    this.showToast('Las contraseñas no coinciden', 'error');
                    return;
                }

                if (this.newPassword.length < 6) {
                    this.showToast('La contraseña debe tener al menos 6 caracteres', 'error');
                    return;
                }

                try {
                    const response = await fetch('/api/caregiver/change-password', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            currentPassword: this.currentPassword,
                            newPassword: this.newPassword
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || 'Error al cambiar contraseña');
                    }

                    this.showToast('Contraseña cambiada correctamente', 'success');
                    this.currentPassword = '';
                    this.newPassword = '';
                    this.confirmPassword = '';
                    this.showPasswordForm = false;
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Error al cambiar contraseña', 'error');
                }
            },
            saveNotifications: function() {
                this.showToast('Preferencias de notificaciones guardadas', 'success');
            },
            savePrivacy: function() {
                this.showToast('Configuración de privacidad guardada', 'success');
            },
            deleteAccount: async function() {
                try {
                    const response = await fetch('/api/caregiver/delete-account', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                        }
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || 'Error al eliminar cuenta');
                    }

                    this.showToast('Cuenta eliminada. Redirigiendo...', 'success');
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 2000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Error al eliminar cuenta', 'error');
                }
            },

            // Insurance functions
            handleInsuranceFileUpload: function(event) {
                const file = event.target.files[0];
                if (file) {
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        this.showToast('Solo se permiten archivos PDF, JPG o PNG', 'error');
                        event.target.value = '';
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        this.showToast('El archivo es demasiado grande. Máximo 5MB', 'error');
                        event.target.value = '';
                        return;
                    }
                    this.insuranceData.file = file;
                }
            },

            uploadInsurance: async function() {
                if (!this.insuranceData.file || !this.insuranceData.company || !this.insuranceData.expiryDate) {
                    this.showToast('Por favor, completa todos los campos obligatorios', 'warning');
                    return;
                }

                this.submittingInsurance = true;

                try {
                    const formData = new FormData();
                    formData.append('file', this.insuranceData.file);
                    formData.append('company', this.insuranceData.company);
                    formData.append('expiry_date', this.insuranceData.expiryDate);
                    if (this.insuranceData.coverageAmount) {
                        formData.append('coverage_amount', this.insuranceData.coverageAmount);
                    }

                    const response = await fetch('/api/caregiver/insurance', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.error || 'Error al subir el certificado');
                    }

                    const result = await response.json();
                    this.showToast('✅ Certificado de seguro subido correctamente', 'success');

                    // Recargar la página para mostrar el certificado
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);

                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al subir el certificado', 'error');
                } finally {
                    this.submittingInsurance = false;
                }
            },

            viewInsuranceCertificate: async function() {
                try {
                    const response = await fetch('/api/caregiver/insurance/view');
                    if (!response.ok) {
                        throw new Error('Error al cargar el certificado');
                    }

                    const result = await response.json();
                    if (result.url) {
                        window.open(result.url, '_blank');
                    } else {
                        this.showToast('No hay archivo adjunto para este certificado', 'info');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('No se pudo abrir el archivo del certificado', 'error');
                }
            },

            confirmDeleteInsurance: async function() {
                try {
                    const response = await fetch('/api/caregiver/insurance', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                        }
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.error || 'Error al eliminar el certificado');
                    }

                    const result = await response.json();
                    this.showDeleteInsuranceModal = false;
                    this.showToast('Certificado de seguro eliminado correctamente', 'success');

                    // Recargar la página
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);

                } catch (error) {
                    console.error('Error:', error);
                    this.showDeleteInsuranceModal = false;
                    this.showToast(error.message || 'Hubo un error al eliminar el certificado', 'error');
                }
            },
            // Bank info properties
            bankInfo: {
                accountHolder: '";
        // line 1077
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 1077, $this->source); })()), "bankAccountHolder", [], "any", false, false, false, 1077), "js", null, true);
        yield "',
                iban: '";
        // line 1078
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 1078, $this->source); })()), "iban", [], "any", false, false, false, 1078), "js", null, true);
        yield "',
                bic: '";
        // line 1079
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 1079, $this->source); })()), "bic", [], "any", false, false, false, 1079), "js", null, true);
        yield "',
                bankName: '";
        // line 1080
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 1080, $this->source); })()), "bankName", [], "any", false, false, false, 1080), "js", null, true);
        yield "'
            },
            saveBankInfo: async function() {
                try {
                    const response = await fetch('/api/caregiver/banking-info', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.bankInfo)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al guardar');
                    }

                    this.showToast('Información bancaria guardada correctamente', 'success');
                    setTimeout(() => window.location.reload(), 1500);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al guardar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            init() {
                // Initialize availability structure if empty
                if (!this.availability || Array.isArray(this.availability)) {
                    this.availability = {};
                }

                // Mostrar toast si acabamos de añadir una certificación
                if (sessionStorage.getItem('certificationAdded') === 'true') {
                    sessionStorage.removeItem('certificationAdded');

                    // Utiliser \$nextTick pour s'assurer que Alpine.js est complètement initialisé
                    this.\$nextTick(() => {
                        this.showToast('Certificación añadida correctamente', 'success');

                        // Scroll a la sección de certificaciones
                        setTimeout(() => {
                            const certSection = document.getElementById('certifications-section');
                            if (certSection) {
                                certSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }, 100);
                    });
                }

                if (sessionStorage.getItem('certificationRemoved') === 'true') {
                    sessionStorage.removeItem('certificationRemoved');

                    this.\$nextTick(() => {
                        this.showToast('Certificación eliminada correctamente', 'success');

                        // Scroll a la sección de certificaciones
                        setTimeout(() => {
                            const certSection = document.getElementById('certifications-section');
                            if (certSection) {
                                certSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }, 100);
                    });
                }

                // Restaurar pestaña activa desde sessionStorage
                const savedTab = sessionStorage.getItem('activeTab');
                if (savedTab) {
                    this.activeTab = savedTab;
                    sessionStorage.removeItem('activeTab'); // Limpiar después de usar

                    // Hacer scroll a certificaciones si acabamos de añadir una
                    const scrollToCert = sessionStorage.getItem('scrollToCertifications');
                    if (scrollToCert === 'true') {
                        sessionStorage.removeItem('scrollToCertifications');
                        setTimeout(() => {
                            const certSection = document.querySelector('.bg-white.rounded-lg.shadow-sm.border.border-gray-200.p-6:has(h2:contains(\"Certificaciones\"))');
                            if (certSection) {
                                certSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        }, 300);
                    }
                }

                // Detectar si viene con hash #perfil y activar esa pestaña
                if (window.location.hash === '#perfil') {
                    this.activeTab = 'perfil';
                }

                // Watch for modal open to initialize availability data
                this.\$watch('showAvailabilityModal', value => {
                    if (value) {
                        // Cargar availability existente en weeklySchedule
                        if (this.availability && this.availability.weekly) {
                            this.weeklySchedule.forEach(day => {
                                if (this.availability.weekly[day.key]) {
                                    day.slots = [...this.availability.weekly[day.key]];
                                } else {
                                    day.slots = [];
                                }
                            });
                        } else {
                            // Reset if no weekly data
                            this.weeklySchedule.forEach(day => {
                                day.slots = [];
                            });
                        }
                        this.selectedDate = null;
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                });
            },

            // Modal de detalles de propuesta
            selectedRequest: null,
            showRequestsList: false,

            viewRequestDetails: async function(requestId) {
                console.log('viewRequestDetails called with id:', requestId);
                try {
                    const response = await fetch(`/api/caregiver/requests/\${requestId}`);
                    if (!response.ok) throw new Error('Error fetching request details');
                    this.selectedRequest = await response.json();
                    document.body.style.overflow = 'hidden';
                } catch (error) {
                    console.error('Error loading request details:', error);
                    this.showToast('Error al cargar los detalles de la propuesta', 'error');
                }
            },

            getDayName: function(dayKey) {
                const dayNames = {
                    'monday': 'Lunes',
                    'tuesday': 'Martes',
                    'wednesday': 'Miércoles',
                    'thursday': 'Jueves',
                    'friday': 'Viernes',
                    'saturday': 'Sábado',
                    'sunday': 'Domingo'
                };
                return dayNames[dayKey] || dayKey;
            },

            formatSlot: function(slot) {
                if (typeof slot === 'string') {
                    const slotNames = {
                        'morning': 'Mañana (8:00-12:00)',
                        'afternoon': 'Tarde (12:00-18:00)',
                        'evening': 'Noche (18:00-22:00)',
                        'night': 'Madrugada (22:00-8:00)'
                    };
                    return slotNames[slot] || slot;
                }
                if (typeof slot === 'object' && slot.startTime && slot.endTime) {
                    return `\${slot.startTime} - \${slot.endTime}`;
                }
                if (typeof slot === 'object' && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return `\${Math.floor(slot.startHour)}:\${String(Math.round((slot.startHour % 1) * 60)).padStart(2, '0')} - \${Math.floor(slot.endHour)}:\${String(Math.round((slot.endHour % 1) * 60)).padStart(2, '0')}`;
                }
                return JSON.stringify(slot);
            }
        }
    }
</script>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/_partials/dashboard_script.js.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  1226 => 1080,  1222 => 1079,  1218 => 1078,  1214 => 1077,  860 => 726,  852 => 721,  844 => 716,  801 => 676,  757 => 635,  692 => 573,  645 => 529,  619 => 506,  592 => 482,  160 => 53,  154 => 50,  150 => 49,  146 => 48,  142 => 47,  138 => 46,  134 => 45,  128 => 42,  124 => 41,  120 => 40,  116 => 39,  112 => 38,  106 => 35,  102 => 34,  98 => 33,  94 => 32,  90 => 31,  86 => 30,  77 => 28,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<script>
    function caregiverDashboard() {
        return {
            mobileMenuOpen: false,
            activeTab: 'dashboard',
            editingPersonal: false,
            editingProfessional: false,
            editingWorkMode: false,
            showAddCertModal: false,
            showDeleteCertModal: false,
            certToDelete: null,
            showCameraModal: false,
            cameraStream: null,
            cameraType: null, // 'dni' o 'selfie'
            submittingCertification: false,
            newCertification: {
                name: '',
                file: null
            },
            toasts: [],
            selfiePreview: null,
            dniPhotoPreview: null,
            identityDocuments: {
                dniPhoto: null,
                selfie: null
            },
            calendarMonth: new Date(),
            calendarMeetings: {% if weeklyMeetings is defined %}{{ weeklyMeetings|json_encode|raw }}{% else %}[]{% endif %},
            personalForm: {
                firstName: '{{ caregiver.firstName }}',
                lastName: '{{ caregiver.lastName }}',
                phone: '{{ caregiver.phone }}',
                address: '{{ caregiver.address }}',
                city: '{{ caregiver.city }}',
                postalCode: '{{ caregiver.postalCode }}'
            },
            professionalForm: {
                bio: {{ caregiver.bio|json_encode|raw }},
                yearsOfExperience: {{ caregiver.yearsOfExperience ?? 0 }},
                hourlyRate: {{ caregiver.hourlyRate ?? 0 }},
                services: {{ caregiver.services|json_encode|raw }} || [],
                languages: {{ caregiver.languages|json_encode|raw }} || []
            },
            workModeForm: {
                workMode: '{{ caregiver.workMode }}',
                monthlyRate: {{ caregiver.monthlyRate ?? 'null' }},
                isSmoker: {{ caregiver.isSmoker is same as(true) ? 'true' : (caregiver.isSmoker is same as(false) ? 'false' : 'null') }},
                hasDriverLicense: {{ caregiver.hasDriverLicense is same as(true) ? 'true' : (caregiver.hasDriverLicense is same as(false) ? 'false' : 'null') }},
                availableImmediately: {{ caregiver.availableImmediately is same as(true) ? 'true' : (caregiver.availableImmediately is same as(false) ? 'false' : 'null') }},
                availableFrom: '{{ caregiver.availableFrom ? caregiver.availableFrom|date(\"Y-m-d\") : \"\" }}'
            },
            showAvailabilityModal: false,
            availability: {{ caregiver.availability|json_encode|raw }} || {},
            weeklySchedule: [
                { name: 'Lun', key: 'monday', slots: [] },
                { name: 'Mar', key: 'tuesday', slots: [] },
                { name: 'Mié', key: 'wednesday', slots: [] },
                { name: 'Jue', key: 'thursday', slots: [] },
                { name: 'Vie', key: 'friday', slots: [] },
                { name: 'Sáb', key: 'saturday', slots: [] },
                { name: 'Dom', key: 'sunday', slots: [] }
            ],
            submitting: false,
            submittingVerification: false,
            showDeleteInsuranceModal: false,
            submittingInsurance: false,
            insuranceData: {
                file: null,
                company: '',
                expiryDate: '',
                coverageAmount: 300000
            },
            showToast: function(message, type = 'info') {
                if (!this.toasts) {
                    this.toasts = [];
                }
                const toast = { message, type, show: true, id: Date.now() };
                this.toasts.push(toast);
                setTimeout(() => {
                    // Vérifier que toasts existe toujours avant de manipuler
                    if (this.toasts && Array.isArray(this.toasts)) {
                        toast.show = false;
                        setTimeout(() => {
                            if (this.toasts && Array.isArray(this.toasts)) {
                                this.toasts = this.toasts.filter(t => t.id !== toast.id);
                            }
                        }, 300);
                    }
                }, 5000);
            },
            openDniCamera: async function() {
                this.showCameraModal = true;
                this.cameraType = 'dni'; // Diferencia del tipo de cámara

                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 960 } }, // Cámara trasera
                        audio: false
                    });
                    this.cameraStream = stream;

                    setTimeout(() => {
                        if (this.\$refs.selfieVideo) {
                            this.\$refs.selfieVideo.srcObject = stream;
                        }
                    }, 100);
                } catch (error) {
                    console.error('Error accessing camera:', error);
                    this.showToast('No se pudo acceder a la cámara. Por favor, verifica los permisos.', 'error');
                    this.closeCameraModal();
                }
            },
            removeDniPhoto: function() {
                this.identityDocuments.dniPhoto = null;
                if (this.dniPhotoPreview) {
                    URL.revokeObjectURL(this.dniPhotoPreview);
                    this.dniPhotoPreview = null;
                }
                this.showToast('Foto del DNI eliminada', 'info');
            },
            openSelfieCamera: async function() {
                this.showCameraModal = true;
                this.cameraType = 'selfie'; // Marca como selfie

                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 960 } }, // Cámara frontal
                        audio: false
                    });
                    this.cameraStream = stream;

                    setTimeout(() => {
                        if (this.\$refs.selfieVideo) {
                            this.\$refs.selfieVideo.srcObject = stream;
                        }
                    }, 100);
                } catch (error) {
                    console.error('Error accessing camera:', error);
                    this.showToast('No se pudo acceder a la cámara. Por favor, verifica los permisos.', 'error');
                    this.closeCameraModal();
                }
            },
            closeCameraModal: function() {
                if (this.cameraStream) {
                    this.cameraStream.getTracks().forEach(track => track.stop());
                    this.cameraStream = null;
                }
                this.showCameraModal = false;
            },
            captureSelfie: function() {
                const video = this.\$refs.selfieVideo;
                const canvas = this.\$refs.selfieCanvas;

                if (!video || !canvas) return;

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                const context = canvas.getContext('2d');

                // Si es selfie (cámara frontal), hacer flip horizontal
                if (this.cameraType === 'selfie') {
                    context.translate(canvas.width, 0);
                    context.scale(-1, 1);
                }

                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                canvas.toBlob((blob) => {
                    if (this.cameraType === 'dni') {
                        const file = new File([blob], 'dni_photo.jpg', { type: 'image/jpeg' });
                        this.identityDocuments.dniPhoto = file;
                        this.dniPhotoPreview = URL.createObjectURL(blob);
                        this.showToast('Foto del DNI capturada correctamente', 'success');
                    } else {
                        const file = new File([blob], 'selfie.jpg', { type: 'image/jpeg' });
                        this.identityDocuments.selfie = file;
                        this.selfiePreview = URL.createObjectURL(blob);
                        this.showToast('Selfie capturada correctamente', 'success');
                    }

                    this.closeCameraModal();
                }, 'image/jpeg', 0.92);
            },
            removeSelfie: function() {
                if (this.selfiePreview) {
                    URL.revokeObjectURL(this.selfiePreview);
                }
                this.identityDocuments.selfie = null;
                this.selfiePreview = null;
            },
            getTimeSlots: function() {
                return {
                    'morning': { name: 'Mañana', hours: '8:00 - 12:00' },
                    'afternoon': { name: 'Tarde', hours: '12:00 - 18:00' },
                    'evening': { name: 'Noche', hours: '18:00 - 22:00' },
                    'night': { name: 'Madrugada', hours: '22:00 - 8:00' }
                };
            },
            getCurrentMonthLabel: function() {
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${months[this.currentMonth.getMonth()]} \${this.currentMonth.getFullYear()}`;
            },
            changeMonth: function(direction) {
                this.currentMonth = new Date(this.currentMonth.getFullYear(), this.currentMonth.getMonth() + direction, 1);
                this.selectedDate = null;
            },
            getCalendarDays: function() {
                const year = this.currentMonth.getFullYear();
                const month = this.currentMonth.getMonth();

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);

                // Ajustar para que empiece en lunes (1) en lugar de domingo (0)
                let startingDayOfWeek = firstDay.getDay();
                startingDayOfWeek = startingDayOfWeek === 0 ? 6 : startingDayOfWeek - 1;

                const days = [];

                // Días del mes anterior
                const prevMonthLastDay = new Date(year, month, 0).getDate();
                for (let i = startingDayOfWeek - 1; i >= 0; i--) {
                    days.push({
                        date: prevMonthLastDay - i,
                        isCurrentMonth: false,
                        dateString: null,
                        key: `prev-\${prevMonthLastDay - i}`
                    });
                }

                // Días del mes actual
                for (let day = 1; day <= lastDay.getDate(); day++) {
                    const dateString = `\${year}-\${String(month + 1).padStart(2, '0')}-\${String(day).padStart(2, '0')}`;
                    days.push({
                        date: day,
                        isCurrentMonth: true,
                        dateString: dateString,
                        key: dateString
                    });
                }

                // Días del mes siguiente
                const remainingDays = 42 - days.length; // 6 semanas
                for (let day = 1; day <= remainingDays; day++) {
                    days.push({
                        date: day,
                        isCurrentMonth: false,
                        dateString: null,
                        key: `next-\${day}`
                    });
                }

                return days;
            },
            selectDay: function(dateString) {
                if (!dateString) return;
                this.selectedDate = dateString;
                this.customSlot = { start: '', end: '' };
            },
            isDaySelected: function(dateString) {
                return this.tempAvailability[dateString] && this.tempAvailability[dateString].length > 0;
            },
            getSelectedSlotsCount: function(dateString) {
                return this.tempAvailability[dateString] ? this.tempAvailability[dateString].length : 0;
            },
            isQuickSlotSelectedForDate: function(slotKey) {
                if (!this.selectedDate || !this.tempAvailability[this.selectedDate]) return false;
                return this.tempAvailability[this.selectedDate].some(slot =>
                    slot.type === 'quick' && slot.slot === slotKey
                );
            },
            toggleQuickSlotForDate: function(slotKey) {
                if (!this.selectedDate) return;

                if (!this.tempAvailability[this.selectedDate]) {
                    this.tempAvailability[this.selectedDate] = [];
                }

                const index = this.tempAvailability[this.selectedDate].findIndex(slot =>
                    slot.type === 'quick' && slot.slot === slotKey
                );

                if (index > -1) {
                    this.tempAvailability[this.selectedDate].splice(index, 1);
                    if (this.tempAvailability[this.selectedDate].length === 0) {
                        delete this.tempAvailability[this.selectedDate];
                    }
                } else {
                    this.tempAvailability[this.selectedDate].push({
                        type: 'quick',
                        slot: slotKey
                    });
                }
            },
            addCustomSlotForDate: function() {
                if (!this.selectedDate || !this.customSlot.start || !this.customSlot.end) return;

                // Validar que hora fin > hora inicio
                if (this.customSlot.start >= this.customSlot.end) {
                    this.showToast('La hora de fin debe ser posterior a la hora de inicio', 'warning');
                    return;
                }

                if (!this.tempAvailability[this.selectedDate]) {
                    this.tempAvailability[this.selectedDate] = [];
                }

                this.tempAvailability[this.selectedDate].push({
                    type: 'custom',
                    start: this.customSlot.start,
                    end: this.customSlot.end
                });

                // Forzar actualización reactiva
                this.tempAvailability = { ...this.tempAvailability };

                // Reset custom slot inputs
                this.customSlot = { start: '', end: '' };

                this.showToast('Horario añadido correctamente', 'success');
            },
            getConfiguredSlotsForDate: function() {
                if (!this.selectedDate || !this.tempAvailability[this.selectedDate]) return [];

                return this.tempAvailability[this.selectedDate].map(slot => {
                    if (slot.type === 'quick') {
                        const timeSlot = this.getTimeSlots()[slot.slot];
                        return {
                            label: `\${timeSlot.name} (\${timeSlot.hours})`,
                            ...slot
                        };
                    } else {
                        return {
                            label: `\${slot.start} - \${slot.end}`,
                            ...slot
                        };
                    }
                });
            },
            removeSlotForDate: function(index) {
                if (!this.selectedDate || !this.tempAvailability[this.selectedDate]) return;

                this.tempAvailability[this.selectedDate].splice(index, 1);

                if (this.tempAvailability[this.selectedDate].length === 0) {
                    delete this.tempAvailability[this.selectedDate];
                }

                // Forzar actualización reactiva
                this.tempAvailability = { ...this.tempAvailability };

                this.showToast('Horario eliminado', 'info');
            },
            formatSelectedDate: function() {
                if (!this.selectedDate) return '';
                const date = new Date(this.selectedDate + 'T00:00:00');
                const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${days[date.getDay()]} \${date.getDate()} de \${months[date.getMonth()]}`;
            },
            getTimeSlotLabel: function(slot) {
                const slots = this.getTimeSlots();
                return slots[slot] ? `\${slots[slot].name} (\${slots[slot].hours})` : slot;
            },
            hasAvailability: function() {
                if (!this.availability || typeof this.availability !== 'object') return false;
                if (this.availability.weekly && Object.keys(this.availability.weekly).length > 0) return true;
                return Object.keys(this.availability).length > 0;
            },
            formatDateShort: function(dateString) {
                const date = new Date(dateString + 'T00:00:00');
                const days = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
                const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                return `\${days[date.getDay()]} \${date.getDate()} \${months[date.getMonth()]}`;
            },
            formatSlotForDisplay: function(slot) {
                if (slot.type === 'quick') {
                    const timeSlot = this.getTimeSlots()[slot.slot];
                    return timeSlot ? timeSlot.name : slot.slot;
                } else {
                    return `\${slot.start} - \${slot.end}`;
                }
            },
            updateWeeklyAvailability: async function() {
                this.submitting = true;

                try {
                    // Convertir weeklySchedule a formato availability
                    const availability = { weekly: {} };

                    this.weeklySchedule.forEach(day => {
                        if (day.slots.length > 0) {
                            availability.weekly[day.key] = day.slots;
                        }
                    });

                    const response = await fetch('/api/caregiver/availability', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ availability })
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    this.availability = availability;
                    this.submitting = false;

                    // Usar \$nextTick para esperar a que Alpine termine sus actualizaciones
                    this.\$nextTick(() => {
                        this.showAvailabilityModal = false;
                        this.showToast('Disponibilidad semanal actualizada correctamente', 'success');
                    });

                } catch (error) {
                    console.error('Error updating availability:', error);
                    this.submitting = false;
                    this.showToast('Hubo un error al actualizar la disponibilidad. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            // Nouvelles fonctions pour la grille de sélection d'horaires
            toggleSlot: function(dayKey, slotKey) {
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                if (!day) return;

                const index = day.slots.indexOf(slotKey);
                if (index > -1) {
                    // Désélectionner
                    day.slots.splice(index, 1);
                } else {
                    // Sélectionner
                    day.slots.push(slotKey);
                }
            },
            isSlotSelected: function(dayKey, slotKey) {
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                return day && day.slots.includes(slotKey);
            },
            handleProfilePictureUpload: async function(event) {
                const file = event.target.files[0];
                if (!file) return;

                // Validar tipo de archivo
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    this.showToast('Solo se permiten archivos JPG, PNG o GIF', 'error');
                    event.target.value = '';
                    return;
                }

                // Validar tamaño (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    this.showToast('El archivo es demasiado grande. Máximo 2MB', 'error');
                    event.target.value = '';
                    return;
                }

                // Subir inmediatamente
                try {
                    const formData = new FormData();
                    formData.append('file', file);

                    const response = await fetch('/api/caregiver/profile-picture', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al subir foto');
                    }

                    const result = await response.json();
                    this.showToast('Foto de perfil actualizada correctamente', 'success');

                    // Recargar página para mostrar nueva foto
                    setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Error al subir la foto de perfil', 'error');
                    event.target.value = '';
                }
            },
            updatePersonalInfo: async function() {
                try {
                    const response = await fetch('/api/caregiver/profile/personal', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.personalForm)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al actualizar');
                    }

                    this.showToast('Información personal actualizada correctamente', 'success');
                    this.editingPersonal = false;
                    setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('Hubo un error al actualizar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            updateProfessionalInfo: async function() {
                try {
                    const response = await fetch('/api/caregiver/profile/professional', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.professionalForm)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al actualizar');
                    }

                    this.showToast('Información profesional actualizada correctamente', 'success');
                    this.editingProfessional = false;
                    setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('Hubo un error al actualizar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            updateWorkMode: async function() {
                // Validaciones
                if ((this.workModeForm.workMode === 'live-in' || this.workModeForm.workMode === 'both') && !this.workModeForm.monthlyRate) {
                    this.showToast('La tarifa mensual es obligatoria para trabajo interno', 'error');
                    return;
                }
                if ((this.workModeForm.workMode === 'live-in' || this.workModeForm.workMode === 'both') && this.workModeForm.monthlyRate < 1000) {
                    this.showToast('La tarifa mensual mínima es 1.000€', 'error');
                    return;
                }
                if ((this.workModeForm.workMode === 'live-in' || this.workModeForm.workMode === 'both')) {
                    if (this.workModeForm.isSmoker === null || this.workModeForm.hasDriverLicense === null ||
                        this.workModeForm.availableImmediately === null) {
                        this.showToast('Todos los campos de trabajo interno son obligatorios', 'error');
                        return;
                    }
                    if (this.workModeForm.availableImmediately === false && !this.workModeForm.availableFrom) {
                        this.showToast('Debes especificar la fecha de disponibilidad', 'error');
                        return;
                    }
                }

                try {
                    const response = await fetch('/api/caregiver/work-mode', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.workModeForm)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al actualizar');
                    }

                    this.showToast('Modalidad de trabajo actualizada correctamente', 'success');
                    this.editingWorkMode = false;
                    setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 1000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al actualizar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            handleCertificationFileUpload: function(event) {
                const file = event.target.files[0];
                if (file) {
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        this.showToast('Solo se permiten archivos PDF, JPG o PNG', 'error');
                        event.target.value = '';
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        this.showToast('El archivo es demasiado grande. Máximo 5MB', 'error');
                        event.target.value = '';
                        return;
                    }
                    this.newCertification.file = file;
                }
            },
            resetCertificationForm: function() {
                this.newCertification = {
                    name: '',
                    file: null
                };
                // Seulement réinitialiser le champ file si le modal est ouvert
                if (this.showAddCertModal && this.\$refs.certFile) {
                    this.\$refs.certFile.value = '';
                }
            },
            addCertification: async function() {
                if (!this.newCertification.name.trim() || this.submittingCertification) return;

                this.submittingCertification = true;

                try {
                    const formData = new FormData();
                    formData.append('certification', this.newCertification.name);
                    if (this.newCertification.file) {
                        formData.append('file', this.newCertification.file);
                    }

                    const response = await fetch('/api/caregiver/certifications', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error('Error al añadir certificación');
                    }

                    await response.json();

                    // Guardar mensaje en sessionStorage
                    sessionStorage.setItem('certificationAdded', 'true');

                    // Arrêter tous les scripts et rediriger
                    // Empêche Alpine.js de traiter d'autres événements
                    try { window.stop(); } catch(e) {}
                    window.location.replace('{{ path(\"app_caregiver_profile\") }}');

                    // Force l'arrêt d'exécution de ce script
                    throw new Error('Redirecting');
                } catch (error) {
                    if (error.message === 'Redirecting') {
                        return; // C'est notre redirection intentionnelle
                    }
                    console.error('Error:', error);
                    this.submittingCertification = false;
                    this.showToast('Hubo un error al añadir la certificación. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            removeCertification: function(certName) {
                this.certToDelete = certName;
                this.showDeleteCertModal = true;
            },
            confirmDeleteCertification: async function() {
                if (!this.certToDelete) return;

                try {
                    const response = await fetch('/api/caregiver/certifications', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            certification: this.certToDelete
                        })
                    });

                    if (!response.ok) {
                        throw new Error('Error al eliminar certificación');
                    }

                    await response.json();
                    this.showDeleteCertModal = false;
                    this.certToDelete = null;
                    sessionStorage.setItem('certificationRemoved', 'true');

                    try { window.stop(); } catch(e) {}
                    window.location.replace('{{ path(\"app_caregiver_profile\") }}');

                    throw new Error('Redirecting');
                } catch (error) {
                    if (error.message === 'Redirecting') {
                        return;
                    }
                    console.error('Error:', error);
                    this.showDeleteCertModal = false;
                    this.certToDelete = null;
                    this.showToast('Hubo un error al eliminar la certificación. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            submitIdentityVerification: async function() {
                if (!this.identityDocuments.dniPhoto || !this.identityDocuments.selfie) {
                    this.showToast('Por favor, completa ambos pasos: foto del DNI y selfie', 'warning');
                    return;
                }

                const formData = new FormData();
                formData.append('dni_photo', this.identityDocuments.dniPhoto);
                formData.append('selfie', this.identityDocuments.selfie);

                this.submittingVerification = true;

                try {
                    const response = await fetch('/api/caregiver/identity-verification', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || 'Error al enviar documentos');
                    }

                    // Verificación exitosa automática
                    if (result.verified === true) {
                        this.showToast(`✅ \${result.message}`, 'success');
                        setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 2500);
                    }
                    // Verificación requiere revisión manual
                    else if (result.verified === false) {
                        this.showToast(`⏳ \${result.message}`, 'info');
                        setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 3000);
                    }
                    // Fallback para respuestas sin campo verified
                    else {
                        this.showToast(result.message || 'Documentos enviados correctamente', 'success');
                        setTimeout(() => window.location.href = '{{ path(\"app_caregiver_profile\") }}', 2500);
                    }

                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al enviar los documentos. Por favor, inténtalo de nuevo.', 'error');
                } finally {
                    this.submittingVerification = false;
                }
            },
            // Calendar functions
            formatMonthYear: function(date) {
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                               'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${months[date.getMonth()]} \${date.getFullYear()}`;
            },
            formatDateLong: function(dateStr) {
                const date = new Date(dateStr);
                const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                               'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return `\${days[date.getDay()]} \${date.getDate()} de \${months[date.getMonth()]}`;
            },
            previousMonth: function() {
                this.calendarMonth = new Date(this.calendarMonth.getFullYear(), this.calendarMonth.getMonth() - 1, 1);
            },
            nextMonth: function() {
                this.calendarMonth = new Date(this.calendarMonth.getFullYear(), this.calendarMonth.getMonth() + 1, 1);
            },
            todayMonth: function() {
                this.calendarMonth = new Date();
            },
            getCalendarDaysForMonth: function() {
                const year = this.calendarMonth.getFullYear();
                const month = this.calendarMonth.getMonth();

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);

                // Ajustar para que la semana empiece en Lunes (1) en lugar de Domingo (0)
                let dayOfWeek = firstDay.getDay();
                dayOfWeek = dayOfWeek === 0 ? 6 : dayOfWeek - 1;

                const days = [];
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                // Días del mes anterior
                const prevMonthLastDay = new Date(year, month, 0).getDate();
                for (let i = dayOfWeek - 1; i >= 0; i--) {
                    const day = prevMonthLastDay - i;
                    const date = new Date(year, month - 1, day);
                    days.push({
                        day: day,
                        dateStr: date.toISOString().split('T')[0],
                        isOtherMonth: true,
                        isToday: false
                    });
                }

                // Días del mes actual
                for (let day = 1; day <= lastDay.getDate(); day++) {
                    const date = new Date(year, month, day);
                    date.setHours(0, 0, 0, 0);
                    days.push({
                        day: day,
                        dateStr: date.toISOString().split('T')[0],
                        isOtherMonth: false,
                        isToday: date.getTime() === today.getTime()
                    });
                }

                // Días del mes siguiente para completar la cuadrícula
                const remainingDays = 35 - days.length;
                for (let day = 1; day <= remainingDays; day++) {
                    const date = new Date(year, month + 1, day);
                    days.push({
                        day: day,
                        dateStr: date.toISOString().split('T')[0],
                        isOtherMonth: true,
                        isToday: false
                    });
                }

                return days;
            },
            getMeetingsForDate: function(dateStr) {
                return this.calendarMeetings.filter(meeting => {
                    const meetingDate = new Date(meeting.meetingDate.date);
                    const meetingDateStr = meetingDate.toISOString().split('T')[0];
                    return meetingDateStr === dateStr && meeting.status === 'confirmed';
                }).map(meeting => ({
                    id: meeting.id,
                    time: meeting.timeSlot,
                    familyName: `\${meeting.family.firstName} \${meeting.family.lastName}`,
                    address: `\${meeting.address}, \${meeting.city}`,
                    notes: meeting.notes,
                    status: 'Confirmada',
                    date: meeting.meetingDate.date
                }));
            },
            getUpcomingMeetings: function() {
                if (!this.calendarMeetings || this.calendarMeetings.length === 0) {
                    return [];
                }

                const today = new Date();
                today.setHours(0, 0, 0, 0);

                return this.calendarMeetings
                    .filter(meeting => {
                        if (!meeting || !meeting.meetingDate || !meeting.meetingDate.date) {
                            return false;
                        }
                        const meetingDate = new Date(meeting.meetingDate.date);
                        meetingDate.setHours(0, 0, 0, 0);
                        return meetingDate >= today && meeting.status === 'confirmed';
                    })
                    .sort((a, b) => new Date(a.meetingDate.date) - new Date(b.meetingDate.date))
                    .slice(0, 10)
                    .map(meeting => ({
                        id: meeting.id,
                        time: meeting.timeSlot,
                        familyName: `\${meeting.family.firstName} \${meeting.family.lastName}`,
                        address: `\${meeting.address}, \${meeting.city}`,
                        notes: meeting.notes,
                        status: 'Confirmada',
                        date: meeting.meetingDate.date
                    }));
            },
            viewMeetingDetails: function(meeting) {
                this.showToast(`📅 \${meeting.time} - \${meeting.familyName}`, 'info');
            },
            viewCertification: async function(certName) {
                try {
                    // Abrir en nueva pestaña el archivo del certificado
                    const response = await fetch(`/api/caregiver/certifications/view?name=\${encodeURIComponent(certName)}`);

                    if (!response.ok) {
                        throw new Error('Archivo no encontrado');
                    }

                    const result = await response.json();

                    if (result.url) {
                        window.open(result.url, '_blank');
                    } else {
                        this.showToast('No hay archivo adjunto para esta certificación', 'info');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('No se pudo abrir el archivo del certificado', 'error');
                }
            },
            // Settings-specific properties and methods
            currentPassword: '',
            newPassword: '',
            confirmPassword: '',
            showPasswordForm: false,
            notifications: {
                newRequests: true,
                reminders: true,
                messages: true,
                newsletter: false
            },
            privacy: {
                showInSearch: true,
                showPhone: false
            },
            changePassword: async function() {
                if (this.newPassword !== this.confirmPassword) {
                    this.showToast('Las contraseñas no coinciden', 'error');
                    return;
                }

                if (this.newPassword.length < 6) {
                    this.showToast('La contraseña debe tener al menos 6 caracteres', 'error');
                    return;
                }

                try {
                    const response = await fetch('/api/caregiver/change-password', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            currentPassword: this.currentPassword,
                            newPassword: this.newPassword
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || 'Error al cambiar contraseña');
                    }

                    this.showToast('Contraseña cambiada correctamente', 'success');
                    this.currentPassword = '';
                    this.newPassword = '';
                    this.confirmPassword = '';
                    this.showPasswordForm = false;
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Error al cambiar contraseña', 'error');
                }
            },
            saveNotifications: function() {
                this.showToast('Preferencias de notificaciones guardadas', 'success');
            },
            savePrivacy: function() {
                this.showToast('Configuración de privacidad guardada', 'success');
            },
            deleteAccount: async function() {
                try {
                    const response = await fetch('/api/caregiver/delete-account', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                        }
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || 'Error al eliminar cuenta');
                    }

                    this.showToast('Cuenta eliminada. Redirigiendo...', 'success');
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 2000);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Error al eliminar cuenta', 'error');
                }
            },

            // Insurance functions
            handleInsuranceFileUpload: function(event) {
                const file = event.target.files[0];
                if (file) {
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        this.showToast('Solo se permiten archivos PDF, JPG o PNG', 'error');
                        event.target.value = '';
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        this.showToast('El archivo es demasiado grande. Máximo 5MB', 'error');
                        event.target.value = '';
                        return;
                    }
                    this.insuranceData.file = file;
                }
            },

            uploadInsurance: async function() {
                if (!this.insuranceData.file || !this.insuranceData.company || !this.insuranceData.expiryDate) {
                    this.showToast('Por favor, completa todos los campos obligatorios', 'warning');
                    return;
                }

                this.submittingInsurance = true;

                try {
                    const formData = new FormData();
                    formData.append('file', this.insuranceData.file);
                    formData.append('company', this.insuranceData.company);
                    formData.append('expiry_date', this.insuranceData.expiryDate);
                    if (this.insuranceData.coverageAmount) {
                        formData.append('coverage_amount', this.insuranceData.coverageAmount);
                    }

                    const response = await fetch('/api/caregiver/insurance', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.error || 'Error al subir el certificado');
                    }

                    const result = await response.json();
                    this.showToast('✅ Certificado de seguro subido correctamente', 'success');

                    // Recargar la página para mostrar el certificado
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);

                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al subir el certificado', 'error');
                } finally {
                    this.submittingInsurance = false;
                }
            },

            viewInsuranceCertificate: async function() {
                try {
                    const response = await fetch('/api/caregiver/insurance/view');
                    if (!response.ok) {
                        throw new Error('Error al cargar el certificado');
                    }

                    const result = await response.json();
                    if (result.url) {
                        window.open(result.url, '_blank');
                    } else {
                        this.showToast('No hay archivo adjunto para este certificado', 'info');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast('No se pudo abrir el archivo del certificado', 'error');
                }
            },

            confirmDeleteInsurance: async function() {
                try {
                    const response = await fetch('/api/caregiver/insurance', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                        }
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.error || 'Error al eliminar el certificado');
                    }

                    const result = await response.json();
                    this.showDeleteInsuranceModal = false;
                    this.showToast('Certificado de seguro eliminado correctamente', 'success');

                    // Recargar la página
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);

                } catch (error) {
                    console.error('Error:', error);
                    this.showDeleteInsuranceModal = false;
                    this.showToast(error.message || 'Hubo un error al eliminar el certificado', 'error');
                }
            },
            // Bank info properties
            bankInfo: {
                accountHolder: '{{ caregiver.bankAccountHolder }}',
                iban: '{{ caregiver.iban }}',
                bic: '{{ caregiver.bic }}',
                bankName: '{{ caregiver.bankName }}'
            },
            saveBankInfo: async function() {
                try {
                    const response = await fetch('/api/caregiver/banking-info', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(this.bankInfo)
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || 'Error al guardar');
                    }

                    this.showToast('Información bancaria guardada correctamente', 'success');
                    setTimeout(() => window.location.reload(), 1500);
                } catch (error) {
                    console.error('Error:', error);
                    this.showToast(error.message || 'Hubo un error al guardar. Por favor, inténtalo de nuevo.', 'error');
                }
            },
            init() {
                // Initialize availability structure if empty
                if (!this.availability || Array.isArray(this.availability)) {
                    this.availability = {};
                }

                // Mostrar toast si acabamos de añadir una certificación
                if (sessionStorage.getItem('certificationAdded') === 'true') {
                    sessionStorage.removeItem('certificationAdded');

                    // Utiliser \$nextTick pour s'assurer que Alpine.js est complètement initialisé
                    this.\$nextTick(() => {
                        this.showToast('Certificación añadida correctamente', 'success');

                        // Scroll a la sección de certificaciones
                        setTimeout(() => {
                            const certSection = document.getElementById('certifications-section');
                            if (certSection) {
                                certSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }, 100);
                    });
                }

                if (sessionStorage.getItem('certificationRemoved') === 'true') {
                    sessionStorage.removeItem('certificationRemoved');

                    this.\$nextTick(() => {
                        this.showToast('Certificación eliminada correctamente', 'success');

                        // Scroll a la sección de certificaciones
                        setTimeout(() => {
                            const certSection = document.getElementById('certifications-section');
                            if (certSection) {
                                certSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }, 100);
                    });
                }

                // Restaurar pestaña activa desde sessionStorage
                const savedTab = sessionStorage.getItem('activeTab');
                if (savedTab) {
                    this.activeTab = savedTab;
                    sessionStorage.removeItem('activeTab'); // Limpiar después de usar

                    // Hacer scroll a certificaciones si acabamos de añadir una
                    const scrollToCert = sessionStorage.getItem('scrollToCertifications');
                    if (scrollToCert === 'true') {
                        sessionStorage.removeItem('scrollToCertifications');
                        setTimeout(() => {
                            const certSection = document.querySelector('.bg-white.rounded-lg.shadow-sm.border.border-gray-200.p-6:has(h2:contains(\"Certificaciones\"))');
                            if (certSection) {
                                certSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        }, 300);
                    }
                }

                // Detectar si viene con hash #perfil y activar esa pestaña
                if (window.location.hash === '#perfil') {
                    this.activeTab = 'perfil';
                }

                // Watch for modal open to initialize availability data
                this.\$watch('showAvailabilityModal', value => {
                    if (value) {
                        // Cargar availability existente en weeklySchedule
                        if (this.availability && this.availability.weekly) {
                            this.weeklySchedule.forEach(day => {
                                if (this.availability.weekly[day.key]) {
                                    day.slots = [...this.availability.weekly[day.key]];
                                } else {
                                    day.slots = [];
                                }
                            });
                        } else {
                            // Reset if no weekly data
                            this.weeklySchedule.forEach(day => {
                                day.slots = [];
                            });
                        }
                        this.selectedDate = null;
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                });
            },

            // Modal de detalles de propuesta
            selectedRequest: null,
            showRequestsList: false,

            viewRequestDetails: async function(requestId) {
                console.log('viewRequestDetails called with id:', requestId);
                try {
                    const response = await fetch(`/api/caregiver/requests/\${requestId}`);
                    if (!response.ok) throw new Error('Error fetching request details');
                    this.selectedRequest = await response.json();
                    document.body.style.overflow = 'hidden';
                } catch (error) {
                    console.error('Error loading request details:', error);
                    this.showToast('Error al cargar los detalles de la propuesta', 'error');
                }
            },

            getDayName: function(dayKey) {
                const dayNames = {
                    'monday': 'Lunes',
                    'tuesday': 'Martes',
                    'wednesday': 'Miércoles',
                    'thursday': 'Jueves',
                    'friday': 'Viernes',
                    'saturday': 'Sábado',
                    'sunday': 'Domingo'
                };
                return dayNames[dayKey] || dayKey;
            },

            formatSlot: function(slot) {
                if (typeof slot === 'string') {
                    const slotNames = {
                        'morning': 'Mañana (8:00-12:00)',
                        'afternoon': 'Tarde (12:00-18:00)',
                        'evening': 'Noche (18:00-22:00)',
                        'night': 'Madrugada (22:00-8:00)'
                    };
                    return slotNames[slot] || slot;
                }
                if (typeof slot === 'object' && slot.startTime && slot.endTime) {
                    return `\${slot.startTime} - \${slot.endTime}`;
                }
                if (typeof slot === 'object' && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return `\${Math.floor(slot.startHour)}:\${String(Math.round((slot.startHour % 1) * 60)).padStart(2, '0')} - \${Math.floor(slot.endHour)}:\${String(Math.round((slot.endHour % 1) * 60)).padStart(2, '0')}`;
                }
                return JSON.stringify(slot);
            }
        }
    }
</script>
", "caregiver/_partials/dashboard_script.js.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/_partials/dashboard_script.js.twig");
    }
}
