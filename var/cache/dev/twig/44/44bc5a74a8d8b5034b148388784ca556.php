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

/* family/_partials/meeting_modal.html.twig */
class __TwigTemplate_e12657c5d058a1fbb7a3f551b28cfea6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/_partials/meeting_modal.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/_partials/meeting_modal.html.twig"));

        // line 1
        yield "<!-- Modal de propuesta de trabajo -->
<template x-if=\"showMeetingForm !== undefined\">
<div x-show=\"showMeetingForm\"
     x-cloak
     @click.self=\"showMeetingForm = false\"
     @keydown.escape.window=\"showMeetingForm = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-start sm:items-center justify-center z-[55] p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-2xl w-full my-4 sm:my-0 max-h-[95vh] flex flex-col\" x-show=\"selectedCaregiver\">
        <!-- Header -->
        <div class=\"bg-primary-600 text-white px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg flex justify-between items-center flex-shrink-0\">
            <div class=\"flex-1 min-w-0 pr-2\">
                <h3 class=\"text-base sm:text-xl font-bold truncate\">Enviar propuesta de trabajo</h3>
                <p class=\"text-xs sm:text-sm text-primary-100 mt-0.5 sm:mt-1 truncate\" x-show=\"selectedCaregiver\" x-text=\"selectedCaregiver ? 'a ' + selectedCaregiver.firstName + ' ' + selectedCaregiver.lastName : ''\"></p>
            </div>
            <button @click=\"showMeetingForm = false\" class=\"text-white hover:text-primary-100 flex-shrink-0\">
                <svg class=\"w-5 h-5 sm:w-6 sm:h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <!-- Formulario (scrollable) -->
        <div class=\"flex-1 overflow-y-auto\">
            <!-- Sélecteur de type (si cuidador ofrece ambos) -->
            <div x-show=\"selectedCaregiver && selectedCaregiver.workMode === 'both' && proposalWorkMode === null\" class=\"p-4 sm:p-6 space-y-4\">
                <h4 class=\"text-sm sm:text-base font-semibold text-gray-900\">¿Qué tipo de trabajo necesitas?</h4>
                <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4\">
                    <button type=\"button\"
                            @click=\"proposalWorkMode = 'hourly'\"
                            class=\"p-4 border-2 border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition-colors text-left\">
                        <div class=\"flex items-center gap-3\">
                            <div class=\"w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0\">
                                <svg class=\"w-6 h-6 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                </svg>
                            </div>
                            <div>
                                <p class=\"font-semibold text-gray-900\">Por horas</p>
                                <p class=\"text-xs text-gray-500 mt-0.5\" x-text=\"selectedCaregiver ? selectedCaregiver.hourlyRate + ' €/hora' : ''\"></p>
                            </div>
                        </div>
                    </button>
                    <button type=\"button\"
                            @click=\"proposalWorkMode = 'live-in'\"
                            class=\"p-4 border-2 border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors text-left\">
                        <div class=\"flex items-center gap-3\">
                            <div class=\"w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0\">
                                <span class=\"text-2xl\">🏠</span>
                            </div>
                            <div>
                                <p class=\"font-semibold text-gray-900\">Trabajo interno</p>
                                <p class=\"text-xs text-gray-500 mt-0.5\" x-text=\"selectedCaregiver ? selectedCaregiver.monthlyRate + ' €/mes' : ''\"></p>
                            </div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- FORMULARIO POR HORAS -->
            <form x-show=\"proposalWorkMode === 'hourly'\" @submit.prevent=\"submitMeetingRequest()\" class=\"p-4 sm:p-6 space-y-4 sm:space-y-6\">
                    <!-- Fecha de inicio -->
                    <div>
                        <label for=\"meeting-date\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Fecha de inicio del trabajo</label>
                        <input type=\"date\"
                               id=\"meeting-date\"
                               x-model=\"meetingData.date\"
                               :min=\"new Date().toISOString().split('T')[0]\"
                               required
                               class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                        <p class=\"mt-1 text-xs text-gray-500\">¿Cuándo necesitas que empiece el cuidador?</p>
                    </div>

                    <!-- Resumen de horarios seleccionados -->
                    <div x-show=\"Object.values(proposedSchedule).some(slots => slots.length > 0)\">
                        <label class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Horarios seleccionados</label>
                        <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4\">
                            <div class=\"space-y-1.5 sm:space-y-2\">
                                <template x-for=\"day in ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']\" :key=\"day\">
                                    <div x-show=\"proposedSchedule[day] && proposedSchedule[day].length > 0\">
                                        <span class=\"font-semibold text-sm text-gray-900\"
                                              x-text=\"{'monday':'Lunes','tuesday':'Martes','wednesday':'Miércoles','thursday':'Jueves','friday':'Viernes','saturday':'Sábado','sunday':'Domingo'}[day]\"></span>:
                                        <span class=\"text-sm text-gray-700\">
                                            <template x-for=\"(slot, index) in proposedSchedule[day]\" :key=\"slot\">
                                                <span>
                                                    <template x-if=\"(function() {
                                                        const key = `\${day}_\${slot}`;
                                                        return !!customTimes[key];
                                                    })()\">
                                                        <span class=\"inline-flex items-center gap-1 px-2 py-0.5 bg-primary-100 text-primary-800 rounded font-medium\">
                                                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                                            </svg>
                                                            <span x-text=\"(function() {
                                                                const key = `\${day}_\${slot}`;
                                                                const time = customTimes[key];
                                                                return time ? `\${time.start}-\${time.end}` : '';
                                                            })()\"></span>
                                                        </span>
                                                    </template>
                                                    <template x-if=\"!(function() {
                                                        const key = `\${day}_\${slot}`;
                                                        return !!customTimes[key];
                                                    })()\">
                                                        <span x-text=\"(function() {
                                                            const caregiverIndex = typeof slot === 'number' ? slot : (typeof slot === 'string' && slot.includes('_') ? parseInt(slot.split('_')[0]) : slot);
                                                            return typeof caregiverIndex === 'string' ? {'morning':'Mañana','afternoon':'Tarde','evening':'Noche','night':'Madrugada'}[caregiverIndex] || caregiverIndex : caregiverIndex;
                                                        })()\"></span>
                                                    </template>
                                                    <span x-show=\"index < proposedSchedule[day].length - 1\">, </span>
                                                </span>
                                            </template>
                                        </span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <p class=\"mt-2 text-xs text-gray-500\">💡 Puedes modificar los horarios cerrando esta ventana y haciendo clic en el calendario de disponibilidad</p>
                    </div>

                    <!-- Dirección -->
                    <div>
                        <label for=\"meeting-address\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Dirección del trabajo</label>
                        <input type=\"text\"
                               id=\"meeting-address\"
                               x-ref=\"addressInput\"
                               x-model=\"meetingData.address\"
                               @focus=\"initAddressAutocomplete()\"
                               required
                               autocomplete=\"off\"
                               placeholder=\"Comienza a escribir tu dirección...\"
                               class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 mb-2 sm:mb-3\">
                        <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3\">
                            <input type=\"text\"
                                   x-model=\"meetingData.postalCode\"
                                   required
                                   placeholder=\"Código postal\"
                                   class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <input type=\"text\"
                                   x-model=\"meetingData.city\"
                                   required
                                   placeholder=\"Ciudad\"
                                   class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                        </div>
                    </div>

                    <!-- Descripción de necesidades -->
                    <div>
                        <label for=\"meeting-notes\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Descripción de las necesidades</label>
                        <textarea id=\"meeting-notes\"
                                  x-model=\"meetingData.notes\"
                                  rows=\"3\"
                                  required
                                  placeholder=\"Describe las tareas y cuidados que necesitas (ej: ayuda con movilidad, acompañamiento, medicación, higiene personal...)\"
                                  class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                        <p class=\"mt-1 text-xs text-gray-500\">Sé específico para que el cuidador pueda evaluar si puede cumplir con tus necesidades</p>
                    </div>

                    <!-- Info -->
                    <div class=\"bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4\">
                        <div class=\"flex gap-2 sm:gap-3\">
                            <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"></path>
                            </svg>
                            <div>
                                <h4 class=\"text-xs sm:text-sm font-medium text-green-900\">Propuesta directa de trabajo</h4>
                                <p class=\"mt-0.5 sm:mt-1 text-xs sm:text-sm text-green-700\">El cuidador recibirá tu propuesta y podrá aceptarla o rechazarla. Si acepta, podréis coordinar los detalles finales.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class=\"flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-3 sm:pt-4 border-t border-gray-200\">
                        <button type=\"button\"
                                @click=\"showMeetingForm = false\"
                                class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                            Cancelar
                        </button>
                        <button type=\"submit\"
                                :disabled=\"submittingMeeting\"
                                class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed\">
                            <span x-show=\"!submittingMeeting\">Continuar</span>
                            <span x-show=\"submittingMeeting\">Enviando...</span>
                        </button>
                    </div>
                </form>

            <!-- FORMULARIO TRABAJO INTERNO -->
            <form x-show=\"proposalWorkMode === 'live-in'\" @submit.prevent=\"submitLiveInRequest()\" class=\"p-4 sm:p-6 space-y-4 sm:space-y-6\">
                <!-- Fecha de inicio -->
                <div>
                    <label for=\"livein-start-date\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Fecha de inicio <span class=\"text-red-600\">*</span>
                    </label>
                    <input type=\"date\"
                           id=\"livein-start-date\"
                           x-model=\"liveInData.startDate\"
                           :min=\"new Date().toISOString().split('T')[0]\"
                           required
                           class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    <p class=\"mt-1 text-xs text-gray-500\">¿Cuándo necesitas que empiece el cuidador?</p>
                </div>

                <!-- Días libres -->
                <div>
                    <label for=\"livein-days-off\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Días libres <span class=\"text-red-600\">*</span>
                    </label>
                    <textarea id=\"livein-days-off\"
                              x-model=\"liveInData.daysOff\"
                              rows=\"2\"
                              required
                              placeholder=\"Ej: Domingos completos + miércoles tarde\"
                              class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                    <p class=\"mt-1 text-xs text-gray-500\">Especifica los días y horarios de descanso del cuidador</p>
                </div>

                <!-- Alojamiento -->
                <div>
                    <label class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Alojamiento incluido <span class=\"text-red-600\">*</span>
                    </label>
                    <div class=\"space-y-2\">
                        <label class=\"flex items-center gap-2 cursor-pointer\">
                            <input type=\"checkbox\"
                                   x-model=\"liveInData.privateRoom\"
                                   class=\"w-4 h-4 text-primary-600 rounded focus:ring-primary-500\">
                            <span class=\"text-sm text-gray-700\">Habitación individual</span>
                        </label>
                        <label class=\"flex items-center gap-2 cursor-pointer\">
                            <input type=\"checkbox\"
                                   x-model=\"liveInData.privateBathroom\"
                                   class=\"w-4 h-4 text-primary-600 rounded focus:ring-primary-500\">
                            <span class=\"text-sm text-gray-700\">Baño privado</span>
                        </label>
                        <label class=\"flex items-center gap-2 cursor-pointer\">
                            <input type=\"checkbox\"
                                   x-model=\"liveInData.mealsIncluded\"
                                   class=\"w-4 h-4 text-primary-600 rounded focus:ring-primary-500\">
                            <span class=\"text-sm text-gray-700\">Comidas incluidas</span>
                        </label>
                    </div>
                    <p class=\"mt-2 text-xs text-gray-500\">Marca al menos una opción</p>
                </div>

                <!-- Tarifa mensual -->
                <div>
                    <label for=\"livein-rate\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Tarifa mensual propuesta <span class=\"text-red-600\">*</span>
                    </label>
                    <div class=\"relative\">
                        <input type=\"number\"
                               id=\"livein-rate\"
                               x-model=\"liveInData.agreedRate\"
                               min=\"1000\"
                               step=\"50\"
                               required
                               class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-16\">
                        <span class=\"absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm\">€/mes</span>
                    </div>
                    <p class=\"mt-1 text-xs text-gray-500\">Tarifa sugerida por el cuidador: <span class=\"font-semibold\" x-text=\"selectedCaregiver ? selectedCaregiver.monthlyRate + ' €/mes' : ''\"></span></p>
                </div>

                <!-- Descripción -->
                <div>
                    <label for=\"livein-notes\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Descripción de las necesidades <span class=\"text-red-600\">*</span>
                    </label>
                    <textarea id=\"livein-notes\"
                              x-model=\"liveInData.notes\"
                              rows=\"4\"
                              required
                              placeholder=\"Describe las tareas y cuidados que necesitas (ej: ayuda con movilidad, acompañamiento 24/7, medicación, higiene personal...)\"
                              class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                    <p class=\"mt-1 text-xs text-gray-500\">Sé específico para que el cuidador pueda evaluar si puede cumplir con tus necesidades</p>
                </div>

                <!-- Info -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-3 sm:p-4\">
                    <div class=\"flex gap-2 sm:gap-3\">
                        <span class=\"text-2xl flex-shrink-0\">🏠</span>
                        <div>
                            <h4 class=\"text-xs sm:text-sm font-medium text-purple-900\">Trabajo interno</h4>
                            <p class=\"mt-0.5 sm:mt-1 text-xs sm:text-sm text-purple-700\">El cuidador vivirá en tu hogar y estará disponible 24/7 con los días libres acordados. El cuidador recibirá tu propuesta y podrá aceptarla o rechazarla.</p>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class=\"flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-3 sm:pt-4 border-t border-gray-200\">
                    <button type=\"button\"
                            @click=\"showMeetingForm = false; proposalWorkMode = null\"
                            class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                        Cancelar
                    </button>
                    <button type=\"submit\"
                            :disabled=\"submittingMeeting\"
                            class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!submittingMeeting\">Continuar</span>
                        <span x-show=\"submittingMeeting\">Enviando...</span>
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>
</template>

<!-- Modal de confirmación de propuesta -->
<template x-if=\"showConfirmationModal !== undefined\">
<div x-show=\"showConfirmationModal\"
     x-cloak
     @click.self=\"showConfirmationModal = false\"
     @keydown.escape.window=\"showConfirmationModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-start sm:items-center justify-center z-[60] p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-lg w-full my-4 sm:my-0 max-h-[95vh] flex flex-col\">
        <!-- Header -->
        <div class=\"bg-primary-600 border-b border-primary-700 px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg flex-shrink-0\">
            <div class=\"flex items-center gap-2 sm:gap-3\">
                <div class=\"flex-shrink-0\">
                    <svg class=\"w-8 h-8 sm:w-10 sm:h-10 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
                <div class=\"flex-1 min-w-0\">
                    <h3 class=\"text-base sm:text-lg font-bold text-white truncate\">Confirmar propuesta de trabajo</h3>
                    <p class=\"text-xs sm:text-sm text-primary-100 mt-0.5 truncate\">Revisa los detalles antes de enviar</p>
                </div>
            </div>
        </div>

        <!-- Contenido (scrollable) -->
        <div class=\"flex-1 overflow-y-auto p-4 sm:p-6 space-y-3 sm:space-y-4\">
            <div class=\"bg-blue-50 border-l-4 border-blue-400 p-3 sm:p-4 rounded\">
                <p class=\"text-xs sm:text-sm text-gray-800 leading-relaxed\">
                    Al enviar esta propuesta, el cuidador podrá <strong>aceptarla o rechazarla</strong>. Si la acepta, se iniciará el proceso de contratación a través de QueridoHijo.
                </p>
            </div>

            <div class=\"space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-gray-700\">
                <p class=\"flex items-start gap-2\">
                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span><strong>Protección</strong>: Toda la relación laboral queda documentada y protegida por la plataforma.</span>
                </p>
                <p class=\"flex items-start gap-2\">
                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span><strong>Seguridad</strong>: Verificamos identidad y referencias de todos los cuidadores.</span>
                </p>
                <p class=\"flex items-start gap-2\">
                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span><strong>Soporte</strong>: Nuestro equipo está disponible para mediar en caso de problemas.</span>
                </p>
            </div>

            <!-- Info pago trabajo interno -->
            <div x-show=\"proposalWorkMode === 'live-in'\" class=\"bg-amber-50 border-2 border-amber-300 rounded-lg p-3 sm:p-4\">
                <div class=\"flex gap-2 sm:gap-3\">
                    <svg class=\"w-5 h-5 sm:w-6 sm:h-6 text-amber-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <div class=\"flex-1\">
                        <h4 class=\"text-xs sm:text-sm font-bold text-amber-900 mb-1\">💳 Tarifa de servicio (pago único)</h4>
                        <p class=\"text-xs sm:text-sm text-amber-800 leading-relaxed\">
                            Una vez que el cuidador acepte tu propuesta, se te facturará <strong>un único pago del 10% del salario mensual acordado</strong>
                            (<strong x-text=\"liveInData.agreedRate ? Math.round(liveInData.agreedRate * 0.1) + ' €' : ''\"></strong>)
                            por la <strong>gestión de la puesta en relación y protección de la contratación</strong>. Recibirás un email con el link de pago seguro vía Stripe.
                        </p>
                    </div>
                </div>
            </div>

            <div class=\"pt-1 sm:pt-2\">
                <label class=\"flex items-start gap-2 sm:gap-3 cursor-pointer\">
                    <input type=\"checkbox\"
                           x-model=\"acceptedTerms\"
                           class=\"w-4 h-4 sm:w-5 sm:h-5 mt-0.5 text-primary-600 rounded focus:ring-primary-500 flex-shrink-0\">
                    <span class=\"text-xs sm:text-sm text-gray-700\">
                        Acepto contratar exclusivamente a través de QueridoHijo y respetar los términos de servicio de la plataforma.
                    </span>
                </label>
            </div>
        </div>

        <!-- Botones -->
        <div class=\"bg-gray-50 px-4 sm:px-6 py-3 sm:py-4 rounded-b-lg flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 flex-shrink-0\">
            <button type=\"button\"
                    @click=\"showConfirmationModal = false\"
                    class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                Cancelar
            </button>
            <button type=\"button\"
                    @click=\"confirmAndSubmitMeeting()\"
                    :disabled=\"(acceptedTerms !== true) || submittingMeeting\"
                    class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed\">
                <span x-show=\"!submittingMeeting\">📤 Enviar propuesta</span>
                <span x-show=\"submittingMeeting\">Enviando...</span>
            </button>
        </div>
    </div>
</div>
</template>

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
        return "family/_partials/meeting_modal.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!-- Modal de propuesta de trabajo -->
<template x-if=\"showMeetingForm !== undefined\">
<div x-show=\"showMeetingForm\"
     x-cloak
     @click.self=\"showMeetingForm = false\"
     @keydown.escape.window=\"showMeetingForm = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-start sm:items-center justify-center z-[55] p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-2xl w-full my-4 sm:my-0 max-h-[95vh] flex flex-col\" x-show=\"selectedCaregiver\">
        <!-- Header -->
        <div class=\"bg-primary-600 text-white px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg flex justify-between items-center flex-shrink-0\">
            <div class=\"flex-1 min-w-0 pr-2\">
                <h3 class=\"text-base sm:text-xl font-bold truncate\">Enviar propuesta de trabajo</h3>
                <p class=\"text-xs sm:text-sm text-primary-100 mt-0.5 sm:mt-1 truncate\" x-show=\"selectedCaregiver\" x-text=\"selectedCaregiver ? 'a ' + selectedCaregiver.firstName + ' ' + selectedCaregiver.lastName : ''\"></p>
            </div>
            <button @click=\"showMeetingForm = false\" class=\"text-white hover:text-primary-100 flex-shrink-0\">
                <svg class=\"w-5 h-5 sm:w-6 sm:h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <!-- Formulario (scrollable) -->
        <div class=\"flex-1 overflow-y-auto\">
            <!-- Sélecteur de type (si cuidador ofrece ambos) -->
            <div x-show=\"selectedCaregiver && selectedCaregiver.workMode === 'both' && proposalWorkMode === null\" class=\"p-4 sm:p-6 space-y-4\">
                <h4 class=\"text-sm sm:text-base font-semibold text-gray-900\">¿Qué tipo de trabajo necesitas?</h4>
                <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4\">
                    <button type=\"button\"
                            @click=\"proposalWorkMode = 'hourly'\"
                            class=\"p-4 border-2 border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition-colors text-left\">
                        <div class=\"flex items-center gap-3\">
                            <div class=\"w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0\">
                                <svg class=\"w-6 h-6 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                </svg>
                            </div>
                            <div>
                                <p class=\"font-semibold text-gray-900\">Por horas</p>
                                <p class=\"text-xs text-gray-500 mt-0.5\" x-text=\"selectedCaregiver ? selectedCaregiver.hourlyRate + ' €/hora' : ''\"></p>
                            </div>
                        </div>
                    </button>
                    <button type=\"button\"
                            @click=\"proposalWorkMode = 'live-in'\"
                            class=\"p-4 border-2 border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors text-left\">
                        <div class=\"flex items-center gap-3\">
                            <div class=\"w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0\">
                                <span class=\"text-2xl\">🏠</span>
                            </div>
                            <div>
                                <p class=\"font-semibold text-gray-900\">Trabajo interno</p>
                                <p class=\"text-xs text-gray-500 mt-0.5\" x-text=\"selectedCaregiver ? selectedCaregiver.monthlyRate + ' €/mes' : ''\"></p>
                            </div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- FORMULARIO POR HORAS -->
            <form x-show=\"proposalWorkMode === 'hourly'\" @submit.prevent=\"submitMeetingRequest()\" class=\"p-4 sm:p-6 space-y-4 sm:space-y-6\">
                    <!-- Fecha de inicio -->
                    <div>
                        <label for=\"meeting-date\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Fecha de inicio del trabajo</label>
                        <input type=\"date\"
                               id=\"meeting-date\"
                               x-model=\"meetingData.date\"
                               :min=\"new Date().toISOString().split('T')[0]\"
                               required
                               class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                        <p class=\"mt-1 text-xs text-gray-500\">¿Cuándo necesitas que empiece el cuidador?</p>
                    </div>

                    <!-- Resumen de horarios seleccionados -->
                    <div x-show=\"Object.values(proposedSchedule).some(slots => slots.length > 0)\">
                        <label class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Horarios seleccionados</label>
                        <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4\">
                            <div class=\"space-y-1.5 sm:space-y-2\">
                                <template x-for=\"day in ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']\" :key=\"day\">
                                    <div x-show=\"proposedSchedule[day] && proposedSchedule[day].length > 0\">
                                        <span class=\"font-semibold text-sm text-gray-900\"
                                              x-text=\"{'monday':'Lunes','tuesday':'Martes','wednesday':'Miércoles','thursday':'Jueves','friday':'Viernes','saturday':'Sábado','sunday':'Domingo'}[day]\"></span>:
                                        <span class=\"text-sm text-gray-700\">
                                            <template x-for=\"(slot, index) in proposedSchedule[day]\" :key=\"slot\">
                                                <span>
                                                    <template x-if=\"(function() {
                                                        const key = `\${day}_\${slot}`;
                                                        return !!customTimes[key];
                                                    })()\">
                                                        <span class=\"inline-flex items-center gap-1 px-2 py-0.5 bg-primary-100 text-primary-800 rounded font-medium\">
                                                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                                            </svg>
                                                            <span x-text=\"(function() {
                                                                const key = `\${day}_\${slot}`;
                                                                const time = customTimes[key];
                                                                return time ? `\${time.start}-\${time.end}` : '';
                                                            })()\"></span>
                                                        </span>
                                                    </template>
                                                    <template x-if=\"!(function() {
                                                        const key = `\${day}_\${slot}`;
                                                        return !!customTimes[key];
                                                    })()\">
                                                        <span x-text=\"(function() {
                                                            const caregiverIndex = typeof slot === 'number' ? slot : (typeof slot === 'string' && slot.includes('_') ? parseInt(slot.split('_')[0]) : slot);
                                                            return typeof caregiverIndex === 'string' ? {'morning':'Mañana','afternoon':'Tarde','evening':'Noche','night':'Madrugada'}[caregiverIndex] || caregiverIndex : caregiverIndex;
                                                        })()\"></span>
                                                    </template>
                                                    <span x-show=\"index < proposedSchedule[day].length - 1\">, </span>
                                                </span>
                                            </template>
                                        </span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <p class=\"mt-2 text-xs text-gray-500\">💡 Puedes modificar los horarios cerrando esta ventana y haciendo clic en el calendario de disponibilidad</p>
                    </div>

                    <!-- Dirección -->
                    <div>
                        <label for=\"meeting-address\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Dirección del trabajo</label>
                        <input type=\"text\"
                               id=\"meeting-address\"
                               x-ref=\"addressInput\"
                               x-model=\"meetingData.address\"
                               @focus=\"initAddressAutocomplete()\"
                               required
                               autocomplete=\"off\"
                               placeholder=\"Comienza a escribir tu dirección...\"
                               class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 mb-2 sm:mb-3\">
                        <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3\">
                            <input type=\"text\"
                                   x-model=\"meetingData.postalCode\"
                                   required
                                   placeholder=\"Código postal\"
                                   class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <input type=\"text\"
                                   x-model=\"meetingData.city\"
                                   required
                                   placeholder=\"Ciudad\"
                                   class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                        </div>
                    </div>

                    <!-- Descripción de necesidades -->
                    <div>
                        <label for=\"meeting-notes\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">Descripción de las necesidades</label>
                        <textarea id=\"meeting-notes\"
                                  x-model=\"meetingData.notes\"
                                  rows=\"3\"
                                  required
                                  placeholder=\"Describe las tareas y cuidados que necesitas (ej: ayuda con movilidad, acompañamiento, medicación, higiene personal...)\"
                                  class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                        <p class=\"mt-1 text-xs text-gray-500\">Sé específico para que el cuidador pueda evaluar si puede cumplir con tus necesidades</p>
                    </div>

                    <!-- Info -->
                    <div class=\"bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4\">
                        <div class=\"flex gap-2 sm:gap-3\">
                            <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"></path>
                            </svg>
                            <div>
                                <h4 class=\"text-xs sm:text-sm font-medium text-green-900\">Propuesta directa de trabajo</h4>
                                <p class=\"mt-0.5 sm:mt-1 text-xs sm:text-sm text-green-700\">El cuidador recibirá tu propuesta y podrá aceptarla o rechazarla. Si acepta, podréis coordinar los detalles finales.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class=\"flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-3 sm:pt-4 border-t border-gray-200\">
                        <button type=\"button\"
                                @click=\"showMeetingForm = false\"
                                class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                            Cancelar
                        </button>
                        <button type=\"submit\"
                                :disabled=\"submittingMeeting\"
                                class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed\">
                            <span x-show=\"!submittingMeeting\">Continuar</span>
                            <span x-show=\"submittingMeeting\">Enviando...</span>
                        </button>
                    </div>
                </form>

            <!-- FORMULARIO TRABAJO INTERNO -->
            <form x-show=\"proposalWorkMode === 'live-in'\" @submit.prevent=\"submitLiveInRequest()\" class=\"p-4 sm:p-6 space-y-4 sm:space-y-6\">
                <!-- Fecha de inicio -->
                <div>
                    <label for=\"livein-start-date\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Fecha de inicio <span class=\"text-red-600\">*</span>
                    </label>
                    <input type=\"date\"
                           id=\"livein-start-date\"
                           x-model=\"liveInData.startDate\"
                           :min=\"new Date().toISOString().split('T')[0]\"
                           required
                           class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    <p class=\"mt-1 text-xs text-gray-500\">¿Cuándo necesitas que empiece el cuidador?</p>
                </div>

                <!-- Días libres -->
                <div>
                    <label for=\"livein-days-off\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Días libres <span class=\"text-red-600\">*</span>
                    </label>
                    <textarea id=\"livein-days-off\"
                              x-model=\"liveInData.daysOff\"
                              rows=\"2\"
                              required
                              placeholder=\"Ej: Domingos completos + miércoles tarde\"
                              class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                    <p class=\"mt-1 text-xs text-gray-500\">Especifica los días y horarios de descanso del cuidador</p>
                </div>

                <!-- Alojamiento -->
                <div>
                    <label class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Alojamiento incluido <span class=\"text-red-600\">*</span>
                    </label>
                    <div class=\"space-y-2\">
                        <label class=\"flex items-center gap-2 cursor-pointer\">
                            <input type=\"checkbox\"
                                   x-model=\"liveInData.privateRoom\"
                                   class=\"w-4 h-4 text-primary-600 rounded focus:ring-primary-500\">
                            <span class=\"text-sm text-gray-700\">Habitación individual</span>
                        </label>
                        <label class=\"flex items-center gap-2 cursor-pointer\">
                            <input type=\"checkbox\"
                                   x-model=\"liveInData.privateBathroom\"
                                   class=\"w-4 h-4 text-primary-600 rounded focus:ring-primary-500\">
                            <span class=\"text-sm text-gray-700\">Baño privado</span>
                        </label>
                        <label class=\"flex items-center gap-2 cursor-pointer\">
                            <input type=\"checkbox\"
                                   x-model=\"liveInData.mealsIncluded\"
                                   class=\"w-4 h-4 text-primary-600 rounded focus:ring-primary-500\">
                            <span class=\"text-sm text-gray-700\">Comidas incluidas</span>
                        </label>
                    </div>
                    <p class=\"mt-2 text-xs text-gray-500\">Marca al menos una opción</p>
                </div>

                <!-- Tarifa mensual -->
                <div>
                    <label for=\"livein-rate\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Tarifa mensual propuesta <span class=\"text-red-600\">*</span>
                    </label>
                    <div class=\"relative\">
                        <input type=\"number\"
                               id=\"livein-rate\"
                               x-model=\"liveInData.agreedRate\"
                               min=\"1000\"
                               step=\"50\"
                               required
                               class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-16\">
                        <span class=\"absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm\">€/mes</span>
                    </div>
                    <p class=\"mt-1 text-xs text-gray-500\">Tarifa sugerida por el cuidador: <span class=\"font-semibold\" x-text=\"selectedCaregiver ? selectedCaregiver.monthlyRate + ' €/mes' : ''\"></span></p>
                </div>

                <!-- Descripción -->
                <div>
                    <label for=\"livein-notes\" class=\"block text-xs sm:text-sm font-semibold text-gray-900 mb-1.5 sm:mb-2\">
                        Descripción de las necesidades <span class=\"text-red-600\">*</span>
                    </label>
                    <textarea id=\"livein-notes\"
                              x-model=\"liveInData.notes\"
                              rows=\"4\"
                              required
                              placeholder=\"Describe las tareas y cuidados que necesitas (ej: ayuda con movilidad, acompañamiento 24/7, medicación, higiene personal...)\"
                              class=\"block w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                    <p class=\"mt-1 text-xs text-gray-500\">Sé específico para que el cuidador pueda evaluar si puede cumplir con tus necesidades</p>
                </div>

                <!-- Info -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-3 sm:p-4\">
                    <div class=\"flex gap-2 sm:gap-3\">
                        <span class=\"text-2xl flex-shrink-0\">🏠</span>
                        <div>
                            <h4 class=\"text-xs sm:text-sm font-medium text-purple-900\">Trabajo interno</h4>
                            <p class=\"mt-0.5 sm:mt-1 text-xs sm:text-sm text-purple-700\">El cuidador vivirá en tu hogar y estará disponible 24/7 con los días libres acordados. El cuidador recibirá tu propuesta y podrá aceptarla o rechazarla.</p>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class=\"flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-3 sm:pt-4 border-t border-gray-200\">
                    <button type=\"button\"
                            @click=\"showMeetingForm = false; proposalWorkMode = null\"
                            class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                        Cancelar
                    </button>
                    <button type=\"submit\"
                            :disabled=\"submittingMeeting\"
                            class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!submittingMeeting\">Continuar</span>
                        <span x-show=\"submittingMeeting\">Enviando...</span>
                    </button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>
</template>

<!-- Modal de confirmación de propuesta -->
<template x-if=\"showConfirmationModal !== undefined\">
<div x-show=\"showConfirmationModal\"
     x-cloak
     @click.self=\"showConfirmationModal = false\"
     @keydown.escape.window=\"showConfirmationModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-start sm:items-center justify-center z-[60] p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-lg w-full my-4 sm:my-0 max-h-[95vh] flex flex-col\">
        <!-- Header -->
        <div class=\"bg-primary-600 border-b border-primary-700 px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg flex-shrink-0\">
            <div class=\"flex items-center gap-2 sm:gap-3\">
                <div class=\"flex-shrink-0\">
                    <svg class=\"w-8 h-8 sm:w-10 sm:h-10 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
                <div class=\"flex-1 min-w-0\">
                    <h3 class=\"text-base sm:text-lg font-bold text-white truncate\">Confirmar propuesta de trabajo</h3>
                    <p class=\"text-xs sm:text-sm text-primary-100 mt-0.5 truncate\">Revisa los detalles antes de enviar</p>
                </div>
            </div>
        </div>

        <!-- Contenido (scrollable) -->
        <div class=\"flex-1 overflow-y-auto p-4 sm:p-6 space-y-3 sm:space-y-4\">
            <div class=\"bg-blue-50 border-l-4 border-blue-400 p-3 sm:p-4 rounded\">
                <p class=\"text-xs sm:text-sm text-gray-800 leading-relaxed\">
                    Al enviar esta propuesta, el cuidador podrá <strong>aceptarla o rechazarla</strong>. Si la acepta, se iniciará el proceso de contratación a través de QueridoHijo.
                </p>
            </div>

            <div class=\"space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-gray-700\">
                <p class=\"flex items-start gap-2\">
                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span><strong>Protección</strong>: Toda la relación laboral queda documentada y protegida por la plataforma.</span>
                </p>
                <p class=\"flex items-start gap-2\">
                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span><strong>Seguridad</strong>: Verificamos identidad y referencias de todos los cuidadores.</span>
                </p>
                <p class=\"flex items-start gap-2\">
                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span><strong>Soporte</strong>: Nuestro equipo está disponible para mediar en caso de problemas.</span>
                </p>
            </div>

            <!-- Info pago trabajo interno -->
            <div x-show=\"proposalWorkMode === 'live-in'\" class=\"bg-amber-50 border-2 border-amber-300 rounded-lg p-3 sm:p-4\">
                <div class=\"flex gap-2 sm:gap-3\">
                    <svg class=\"w-5 h-5 sm:w-6 sm:h-6 text-amber-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <div class=\"flex-1\">
                        <h4 class=\"text-xs sm:text-sm font-bold text-amber-900 mb-1\">💳 Tarifa de servicio (pago único)</h4>
                        <p class=\"text-xs sm:text-sm text-amber-800 leading-relaxed\">
                            Una vez que el cuidador acepte tu propuesta, se te facturará <strong>un único pago del 10% del salario mensual acordado</strong>
                            (<strong x-text=\"liveInData.agreedRate ? Math.round(liveInData.agreedRate * 0.1) + ' €' : ''\"></strong>)
                            por la <strong>gestión de la puesta en relación y protección de la contratación</strong>. Recibirás un email con el link de pago seguro vía Stripe.
                        </p>
                    </div>
                </div>
            </div>

            <div class=\"pt-1 sm:pt-2\">
                <label class=\"flex items-start gap-2 sm:gap-3 cursor-pointer\">
                    <input type=\"checkbox\"
                           x-model=\"acceptedTerms\"
                           class=\"w-4 h-4 sm:w-5 sm:h-5 mt-0.5 text-primary-600 rounded focus:ring-primary-500 flex-shrink-0\">
                    <span class=\"text-xs sm:text-sm text-gray-700\">
                        Acepto contratar exclusivamente a través de QueridoHijo y respetar los términos de servicio de la plataforma.
                    </span>
                </label>
            </div>
        </div>

        <!-- Botones -->
        <div class=\"bg-gray-50 px-4 sm:px-6 py-3 sm:py-4 rounded-b-lg flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 flex-shrink-0\">
            <button type=\"button\"
                    @click=\"showConfirmationModal = false\"
                    class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                Cancelar
            </button>
            <button type=\"button\"
                    @click=\"confirmAndSubmitMeeting()\"
                    :disabled=\"(acceptedTerms !== true) || submittingMeeting\"
                    class=\"w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed\">
                <span x-show=\"!submittingMeeting\">📤 Enviar propuesta</span>
                <span x-show=\"submittingMeeting\">Enviando...</span>
            </button>
        </div>
    </div>
</div>
</template>

", "family/_partials/meeting_modal.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/_partials/meeting_modal.html.twig");
    }
}
