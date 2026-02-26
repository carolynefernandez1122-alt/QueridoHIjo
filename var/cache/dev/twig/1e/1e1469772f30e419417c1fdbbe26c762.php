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

/* caregiver/schedule_review.html.twig */
class __TwigTemplate_836e209e57adb0cc686d1eeeb849cd05 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "caregiver/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/schedule_review.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/schedule_review.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Revisar horarios - Cuidador";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 6
        yield "<div x-data=\"scheduleReview()\" class=\"mb-6\">
    <!-- Header -->
    <div class=\"mb-6\">
        <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_families");
        yield "\" class=\"text-primary-600 hover:text-primary-700 font-medium text-sm mb-2 inline-block\">
            ← Volver a Mis Familias
        </a>
        <h1 class=\"text-3xl font-bold text-gray-900\">✨ Nueva propuesta de horarios</h1>
        <p class=\"text-gray-600 mt-1\">de la familia ";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 13, $this->source); })()), "firstName", [], "any", false, false, false, 13), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 13, $this->source); })()), "lastName", [], "any", false, false, false, 13), "html", null, true);
        yield "</p>
    </div>

    <!-- Info banner -->
    <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-yellow-800\">
                    💡 Revisa los horarios propuestos. Puedes aceptar, modificar o sugerir cambios.
                </p>
            </div>
        </div>
    </div>

    ";
        // line 30
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 30, $this->source); })()), "familyMessage", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 31
            yield "    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
        <h4 class=\"font-medium text-blue-900 mb-1\">💬 Mensaje de la familia:</h4>
        <p class=\"text-sm text-blue-800\">";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 33, $this->source); })()), "familyMessage", [], "any", false, false, false, 33), "html", null, true);
            yield "</p>
    </div>
    ";
        }
        // line 36
        yield "
    <!-- Tabs para alternar entre vista calendario y lista -->
    <div class=\"mb-6\">
        <div class=\"border-b border-gray-200\">
            <nav class=\"-mb-px flex space-x-8\">
                <button @click=\"viewMode = 'calendar'\"
                        :class=\"viewMode === 'calendar' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'\"
                        class=\"whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm\">
                    📅 Vista Calendario
                </button>
                <button @click=\"viewMode = 'list'\"
                        :class=\"viewMode === 'list' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'\"
                        class=\"whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm\">
                    📋 Vista Lista
                </button>
            </nav>
        </div>
    </div>

    <div class=\"flex flex-col lg:flex-row gap-6\">
        <!-- Tableau des horaires - Gauche -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
            <h2 class=\"text-xl font-semibold text-gray-900 mb-6\">Planning Propuesto</h2>

            <!-- Vista Calendario -->
            <div x-show=\"viewMode === 'calendar'\">
                <!-- Légende -->
                <div class=\"flex flex-wrap gap-4 mb-6 text-sm\">
                    <div class=\"flex items-center gap-2\">
                        <div class=\"w-4 h-4 bg-yellow-100 border-2 border-yellow-500 rounded\"></div>
                        <span class=\"text-gray-700\">Compatible con tu disponibilidad</span>
                    </div>
                    <div class=\"flex items-center gap-2\">
                        <div class=\"w-4 h-4 bg-red-100 border-2 border-red-500 rounded\"></div>
                        <span class=\"text-gray-700\">Conflicto (no disponible)</span>
                    </div>
                </div>

            <!-- Tableau des horaires -->
            <div class=\"overflow-x-auto\">
                <table class=\"w-full border-collapse\">
                    <thead>
                        <tr class=\"bg-gray-50\">
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <th class=\"border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-700\" x-text=\"day.label\"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <td class=\"border border-gray-200 px-2 py-2 align-top\">
                                    <!-- Zone de visualisation des créneaux (timeline 24h) -->
                                    <div class=\"relative h-96 bg-gray-50 rounded-lg overflow-hidden\">
                                        <!-- Lignes de repère horaire -->
                                        <div class=\"absolute inset-0\">
                                            <div class=\"absolute top-0 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-1/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute top-1/2 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-3/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute bottom-0 left-0 right-0 border-t border-gray-300\"></div>
                                        </div>

                                        <!-- Zones de disponibilité du cuidador (en vert très clair) -->
                                        <template x-if=\"caregiverAvailability && caregiverAvailability.weekly && caregiverAvailability.weekly[day.key]\">
                                            <template x-for=\"slot in caregiverAvailability.weekly[day.key]\" :key=\"slot\">
                                                <div :class=\"getAvailabilitySlotPosition(slot)\"
                                                     class=\"absolute left-0 right-0 bg-green-50 border-l-2 border-r-2 border-green-200 opacity-50\"></div>
                                            </template>
                                        </template>

                                        <!-- Créneaux proposés par la famille -->
                                        <template x-for=\"(timeSlot, index) in getDaySlots(day.key)\" :key=\"index\">
                                            <div :style=\"'top: ' + getSlotTopPosition(timeSlot) + '%; height: ' + getSlotHeight(timeSlot) + '%;'\"
                                                 :class=\"isSlotInAvailability(day.key, timeSlot) ? 'bg-yellow-100 border-yellow-500' : 'bg-red-100 border-red-500'\"
                                                 class=\"absolute left-1 right-1 border-2 rounded flex flex-col items-center justify-center p-1\">
                                                <div class=\"text-xs font-medium text-center\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-yellow-700' : 'text-red-700'\"
                                                     x-text=\"timeSlot.startTime + ' - ' + timeSlot.endTime\"></div>
                                                <div class=\"text-[10px] text-center mt-0.5\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-yellow-600' : 'text-red-600'\"
                                                     x-text=\"timeSlot.hours + 'h'\"></div>
                                                <template x-if=\"!isSlotInAvailability(day.key, timeSlot)\">
                                                    <div class=\"text-xs text-red-600 font-medium mt-0.5\">⚠️</div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </td>
                            </template>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>

            <!-- Vista Lista -->
            <div x-show=\"viewMode === 'list'\">
                <div class=\"space-y-4\">
                    <template x-for=\"day in days\" :key=\"day.key\">
                        <template x-if=\"getDaySlots(day.key).length > 0\">
                            <div>
                                <!-- Día de la semana -->
                                <div class=\"bg-gray-100 px-4 py-2 rounded-t-lg border-b-2 border-gray-300\">
                                    <h3 class=\"font-semibold text-gray-900\" x-text=\"day.label\"></h3>
                                </div>

                                <!-- Horarios del día -->
                                <div class=\"bg-white border border-gray-200 rounded-b-lg\">
                                    <div class=\"divide-y divide-gray-100\">
                                        <template x-for=\"(timeSlot, index) in getDaySlots(day.key)\" :key=\"index\">
                                            <div class=\"px-4 py-3 flex items-center justify-between\">
                                                <div class=\"flex items-center gap-3 flex-1\">
                                                    <!-- Indicador de compatibilidad -->
                                                    <div :class=\"isSlotInAvailability(day.key, timeSlot) ? 'bg-yellow-500' : 'bg-red-500'\"
                                                         class=\"w-3 h-3 rounded-full flex-shrink-0\"></div>

                                                    <!-- Horario -->
                                                    <div class=\"flex-1\">
                                                        <div class=\"font-medium text-gray-900\" x-text=\"timeSlot.startTime + ' - ' + timeSlot.endTime\"></div>
                                                        <div class=\"text-sm text-gray-600\">
                                                            <span x-text=\"timeSlot.hours + ' hora' + (timeSlot.hours > 1 ? 's' : '')\"></span>
                                                            <template x-if=\"!isSlotInAvailability(day.key, timeSlot)\">
                                                                <span class=\"text-red-600 font-medium ml-2\">⚠️ Fuera de disponibilidad</span>
                                                            </template>
                                                            <template x-if=\"isSlotInAvailability(day.key, timeSlot)\">
                                                                <span class=\"text-green-600 font-medium ml-2\">✓ Compatible</span>
                                                            </template>
                                                        </div>
                                                    </div>

                                                    <!-- Ingresos estimados -->
                                                    <div class=\"text-right\">
                                                        <div class=\"text-sm font-medium text-gray-900\" x-text=\"'~' + Math.round(timeSlot.hours * hourlyRate) + '€'\"></div>
                                                        <div class=\"text-xs text-gray-500\">por turno</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </template>

                    <!-- Resumen total en vista lista -->
                    <div class=\"bg-primary-50 border border-primary-200 rounded-lg p-4 mt-6\">
                        <div class=\"flex items-center justify-between mb-2\">
                            <span class=\"font-semibold text-gray-900\">Total semanal:</span>
                            <span class=\"text-xl font-bold text-primary-700\" x-text=\"totalHours + ' horas'\"></span>
                        </div>
                        <div class=\"flex items-center justify-between\">
                            <span class=\"text-sm text-gray-600\">Ingresos mensuales estimados:</span>
                            <span class=\"text-lg font-bold text-green-700\" x-text=\"'~' + estimatedMonthlyIncome + '€'\"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de droite - Actions -->
        <div class=\"w-full lg:w-80 flex-shrink-0 space-y-6\">
            <!-- Actions rapides -->
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <h3 class=\"font-semibold text-gray-900 mb-4\">⚡ Acciones</h3>

                <button @click=\"acceptAll()\"
                        :disabled=\"responding\"
                        class=\"w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed mb-3\">
                    ✓ Aceptar todo
                </button>

                <template x-if=\"hasConflicts\">
                    <div class=\"bg-orange-50 border border-orange-200 rounded-lg p-3 mb-3\">
                        <p class=\"text-xs text-orange-800\">
                            ⚠️ Hay horarios fuera de tu disponibilidad. Si aceptas, actualiza tu disponibilidad después.
                        </p>
                    </div>
                </template>

                <button @click=\"rejectProposal()\"
                        :disabled=\"responding\"
                        class=\"w-full bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    ❌ Rechazar propuesta
                </button>
            </div>

            <!-- Análisis -->
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <h4 class=\"font-semibold text-gray-900 mb-4\">📊 Análisis</h4>
                <div class=\"space-y-3 text-sm\">
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">✅ Compatible:</span>
                        <span class=\"font-medium text-green-700\" x-text=\"compatibleSlots + ' créneaux'\"></span>
                    </div>
                    <div class=\"flex justify-between\" x-show=\"conflictSlots > 0\">
                        <span class=\"text-gray-600\">❌ Conflictos:</span>
                        <span class=\"font-medium text-red-700\" x-text=\"conflictSlots + ' créneaux'\"></span>
                    </div>
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">Total horas:</span>
                        <span class=\"font-medium text-gray-900\" x-text=\"totalHours + 'h/sem'\"></span>
                    </div>
                    <div class=\"pt-3 mt-3 border-t border-gray-200\">
                        <div class=\"text-xs text-gray-600 mb-1\">Ingresos estimados</div>
                        <div class=\"text-xl font-bold text-gray-900\" x-text=\"'~' + estimatedMonthlyIncome + '€/mes'\"></div>
                    </div>
                </div>
            </div>

            <!-- Message -->
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Mensaje para la familia</label>
                <textarea x-model=\"message\"
                          rows=\"3\"
                          placeholder=\"Añadir comentarios...\"
                          class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm mb-3\"></textarea>

                <button @click=\"sendResponse()\"
                        :disabled=\"responding\"
                        class=\"w-full bg-primary-600 text-white px-4 py-3 rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!responding\">📤 Enviar respuesta</span>
                    <span x-show=\"responding\">Enviando...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div x-show=\"showConfirmModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showConfirmModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div class=\"bg-primary-50 border-b border-primary-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"confirmTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 whitespace-pre-line\" x-text=\"confirmMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showConfirmModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"confirmCallback(); showConfirmModal = false\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal d'alerte -->
    <div x-show=\"showAlertModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showAlertModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div :class=\"alertType === 'success' ? 'bg-green-50 border-green-200' : alertType === 'error' ? 'bg-red-50 border-red-200' : 'bg-blue-50 border-blue-200'\"
                 class=\"border-b px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"alertTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700\" x-text=\"alertMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end\">
                <button @click=\"showAlertModal = false; if(alertCallback) alertCallback()\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Aceptar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function scheduleReview() {
    return {
        viewMode: 'calendar',
        days: [
            { key: 'monday', label: 'Lun' },
            { key: 'tuesday', label: 'Mar' },
            { key: 'wednesday', label: 'Mié' },
            { key: 'thursday', label: 'Jue' },
            { key: 'friday', label: 'Vie' },
            { key: 'saturday', label: 'Sáb' },
            { key: 'sunday', label: 'Dom' }
        ],
        timeSlots: [
            { key: 'morning', label: 'Mañana', hours: '8h - 12h', icon: '🌅' },
            { key: 'afternoon', label: 'Tarde', hours: '14h - 18h', icon: '☀️' },
            { key: 'evening', label: 'Noche', hours: '19h - 22h', icon: '🌙' },
            { key: 'night', label: 'Madrugada', hours: '23h - 7h', icon: '🌜' }
        ],
        proposedScheduleRaw: ";
        // line 333
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 333, $this->source); })()), "schedule", [], "any", false, false, false, 333));
        yield ",
        caregiverAvailability: ";
        // line 334
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 334, $this->source); })()), "availability", [], "any", false, false, false, 334));
        yield ",
        acceptedSlots: {},
        message: '',
        responding: false,
        hourlyRate: ";
        // line 338
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 338, $this->source); })()), "hourlyRate", [], "any", false, false, false, 338), "html", null, true);
        yield ",
        showConfirmModal: false,
        showAlertModal: false,
        confirmTitle: '',
        confirmMessage: '',
        confirmCallback: null,
        alertTitle: '',
        alertMessage: '',
        alertType: 'info',
        alertCallback: null,

        get proposedSchedule() {
            // Convertir le format backend vers le format frontend (array de slots)
            const result = {};
            for (const day in this.proposedScheduleRaw) {
                result[day] = [];
                for (const slotKey in this.proposedScheduleRaw[day]) {
                    const slotData = this.proposedScheduleRaw[day][slotKey];
                    if (typeof slotData === 'object' && slotData.hours) {
                        result[day].push(slotData);
                    }
                }
            }
            return result;
        },

        get totalHours() {
            let total = 0;
            for (const day in this.proposedSchedule) {
                for (const slot of this.proposedSchedule[day]) {
                    total += slot.hours;
                }
            }
            return total;
        },

        get compatibleSlots() {
            let count = 0;
            for (const day in this.proposedSchedule) {
                for (const slot of this.proposedSchedule[day]) {
                    if (this.isSlotInAvailability(day, slot)) {
                        count++;
                    }
                }
            }
            return count;
        },

        get conflictSlots() {
            let count = 0;
            for (const day in this.proposedSchedule) {
                for (const slot of this.proposedSchedule[day]) {
                    if (!this.isSlotInAvailability(day, slot)) {
                        count++;
                    }
                }
            }
            return count;
        },

        get hasConflicts() {
            return this.conflictSlots > 0;
        },

        get estimatedMonthlyIncome() {
            return Math.round(this.totalHours * this.hourlyRate * 4.3);
        },

        showAlert(title, message, type = 'info', callback = null) {
            this.alertTitle = title;
            this.alertMessage = message;
            this.alertType = type;
            this.alertCallback = callback;
            this.showAlertModal = true;
        },

        showConfirm(title, message, callback) {
            this.confirmTitle = title;
            this.confirmMessage = message;
            this.confirmCallback = callback;
            this.showConfirmModal = true;
        },

        getDaySlots(day) {
            return this.proposedSchedule[day] || [];
        },

        getSlotTopPosition(timeSlot) {
            const [hours, minutes] = timeSlot.startTime.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes;
            return (totalMinutes / (24 * 60)) * 100;
        },

        getSlotHeight(timeSlot) {
            return (timeSlot.hours / 24) * 100;
        },

        getAvailabilitySlotPosition(slotKey) {
            const positions = {
                morning: 'top-[33.33%] h-[16.67%]',
                afternoon: 'top-[58.33%] h-[16.67%]',
                evening: 'top-[79.17%] h-[12.5%]',
                night: 'top-[95.83%] h-[33.33%]'
            };
            return positions[slotKey] || '';
        },

        isSlotInAvailability(day, timeSlot) {
            if (!this.caregiverAvailability || !this.caregiverAvailability.weekly) {
                return false;
            }

            const availableSlots = this.caregiverAvailability.weekly[day];
            if (!availableSlots || !Array.isArray(availableSlots)) {
                return false;
            }

            const [startH, startM] = timeSlot.startTime.split(':').map(Number);
            const [endH, endM] = timeSlot.endTime.split(':').map(Number);
            const slotStart = startH * 60 + startM;
            let slotEnd = endH * 60 + endM;
            if (slotEnd < slotStart) slotEnd += 24 * 60;

            const slotRanges = {
                morning: { start: 8 * 60, end: 12 * 60 },
                afternoon: { start: 14 * 60, end: 18 * 60 },
                evening: { start: 19 * 60, end: 22 * 60 },
                night: { start: 23 * 60, end: 31 * 60 }
            };

            for (const availableSlot of availableSlots) {
                const range = slotRanges[availableSlot];
                if (!range) continue;

                if (slotStart >= range.start && slotEnd <= range.end) {
                    return true;
                }
            }

            return false;
        },


        async acceptAll() {
            const confirmMessage = this.hasConflicts
                ? '⚠️ HAY HORARIOS FUERA DE TU DISPONIBILIDAD.\\n\\n¿Estás seguro de que quieres aceptar? Deberás actualizar tu disponibilidad después.'
                : '¿Estás seguro de que quieres aceptar todos los horarios propuestos?';

            this.showConfirm('Confirmar planning', confirmMessage, async () => {
                this.responding = true;

                try {
                    const response = await fetch(`/api/work-schedule/";
        // line 490
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 490, $this->source); })()), "id", [], "any", false, false, false, 490), "html", null, true);
        yield "/respond`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: 'accept',
                            message: this.message
                        })
                    });

                    if (!response.ok) throw new Error('Error al aceptar');

                    const result = await response.json();

                    this.showAlert(
                        '✅ ¡Planning confirmado!',
                        'La familia será notificada de tu aceptación.',
                        'success',
                        () => { window.location.href = '";
        // line 507
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_families");
        yield "'; }
                    );
                } catch (error) {
                    console.error('Error:', error);
                    this.showAlert('Error', 'No se pudo confirmar el planning. Intenta de nuevo.', 'error');
                } finally {
                    this.responding = false;
                }
            });
        },

        async sendResponse() {
            this.showAlert('Función no disponible', 'La función de modificación de horarios estará disponible próximamente.', 'info');
        },

        async rejectProposal() {
            this.showConfirm(
                'Rechazar propuesta',
                '¿Estás seguro de que quieres rechazar esta propuesta de horarios?',
                async () => {
                    this.responding = true;

                    try {
                        const response = await fetch(`/api/work-schedule/";
        // line 530
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 530, $this->source); })()), "id", [], "any", false, false, false, 530), "html", null, true);
        yield "/respond`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                action: 'reject',
                                message: this.message
                            })
                        });

                        if (!response.ok) throw new Error('Error al rechazar');

                        this.showAlert(
                            'Propuesta rechazada',
                            'La familia será notificada.',
                            'success',
                            () => { window.location.href = '";
        // line 545
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_families");
        yield "'; }
                        );
                    } catch (error) {
                        console.error('Error:', error);
                        this.showAlert('Error', 'No se pudo rechazar la propuesta. Intenta de nuevo.', 'error');
                    } finally {
                        this.responding = false;
                    }
                }
            );
        }
    };
}
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/schedule_review.html.twig";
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
        return array (  675 => 545,  657 => 530,  631 => 507,  611 => 490,  456 => 338,  449 => 334,  445 => 333,  146 => 36,  140 => 33,  136 => 31,  134 => 30,  112 => 13,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block title %}Revisar horarios - Cuidador{% endblock %}

{% block content %}
<div x-data=\"scheduleReview()\" class=\"mb-6\">
    <!-- Header -->
    <div class=\"mb-6\">
        <a href=\"{{ path('app_caregiver_families') }}\" class=\"text-primary-600 hover:text-primary-700 font-medium text-sm mb-2 inline-block\">
            ← Volver a Mis Familias
        </a>
        <h1 class=\"text-3xl font-bold text-gray-900\">✨ Nueva propuesta de horarios</h1>
        <p class=\"text-gray-600 mt-1\">de la familia {{ family.firstName }} {{ family.lastName }}</p>
    </div>

    <!-- Info banner -->
    <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-yellow-800\">
                    💡 Revisa los horarios propuestos. Puedes aceptar, modificar o sugerir cambios.
                </p>
            </div>
        </div>
    </div>

    {% if workSchedule.familyMessage %}
    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
        <h4 class=\"font-medium text-blue-900 mb-1\">💬 Mensaje de la familia:</h4>
        <p class=\"text-sm text-blue-800\">{{ workSchedule.familyMessage }}</p>
    </div>
    {% endif %}

    <!-- Tabs para alternar entre vista calendario y lista -->
    <div class=\"mb-6\">
        <div class=\"border-b border-gray-200\">
            <nav class=\"-mb-px flex space-x-8\">
                <button @click=\"viewMode = 'calendar'\"
                        :class=\"viewMode === 'calendar' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'\"
                        class=\"whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm\">
                    📅 Vista Calendario
                </button>
                <button @click=\"viewMode = 'list'\"
                        :class=\"viewMode === 'list' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'\"
                        class=\"whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm\">
                    📋 Vista Lista
                </button>
            </nav>
        </div>
    </div>

    <div class=\"flex flex-col lg:flex-row gap-6\">
        <!-- Tableau des horaires - Gauche -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
            <h2 class=\"text-xl font-semibold text-gray-900 mb-6\">Planning Propuesto</h2>

            <!-- Vista Calendario -->
            <div x-show=\"viewMode === 'calendar'\">
                <!-- Légende -->
                <div class=\"flex flex-wrap gap-4 mb-6 text-sm\">
                    <div class=\"flex items-center gap-2\">
                        <div class=\"w-4 h-4 bg-yellow-100 border-2 border-yellow-500 rounded\"></div>
                        <span class=\"text-gray-700\">Compatible con tu disponibilidad</span>
                    </div>
                    <div class=\"flex items-center gap-2\">
                        <div class=\"w-4 h-4 bg-red-100 border-2 border-red-500 rounded\"></div>
                        <span class=\"text-gray-700\">Conflicto (no disponible)</span>
                    </div>
                </div>

            <!-- Tableau des horaires -->
            <div class=\"overflow-x-auto\">
                <table class=\"w-full border-collapse\">
                    <thead>
                        <tr class=\"bg-gray-50\">
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <th class=\"border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-700\" x-text=\"day.label\"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <td class=\"border border-gray-200 px-2 py-2 align-top\">
                                    <!-- Zone de visualisation des créneaux (timeline 24h) -->
                                    <div class=\"relative h-96 bg-gray-50 rounded-lg overflow-hidden\">
                                        <!-- Lignes de repère horaire -->
                                        <div class=\"absolute inset-0\">
                                            <div class=\"absolute top-0 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-1/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute top-1/2 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-3/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute bottom-0 left-0 right-0 border-t border-gray-300\"></div>
                                        </div>

                                        <!-- Zones de disponibilité du cuidador (en vert très clair) -->
                                        <template x-if=\"caregiverAvailability && caregiverAvailability.weekly && caregiverAvailability.weekly[day.key]\">
                                            <template x-for=\"slot in caregiverAvailability.weekly[day.key]\" :key=\"slot\">
                                                <div :class=\"getAvailabilitySlotPosition(slot)\"
                                                     class=\"absolute left-0 right-0 bg-green-50 border-l-2 border-r-2 border-green-200 opacity-50\"></div>
                                            </template>
                                        </template>

                                        <!-- Créneaux proposés par la famille -->
                                        <template x-for=\"(timeSlot, index) in getDaySlots(day.key)\" :key=\"index\">
                                            <div :style=\"'top: ' + getSlotTopPosition(timeSlot) + '%; height: ' + getSlotHeight(timeSlot) + '%;'\"
                                                 :class=\"isSlotInAvailability(day.key, timeSlot) ? 'bg-yellow-100 border-yellow-500' : 'bg-red-100 border-red-500'\"
                                                 class=\"absolute left-1 right-1 border-2 rounded flex flex-col items-center justify-center p-1\">
                                                <div class=\"text-xs font-medium text-center\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-yellow-700' : 'text-red-700'\"
                                                     x-text=\"timeSlot.startTime + ' - ' + timeSlot.endTime\"></div>
                                                <div class=\"text-[10px] text-center mt-0.5\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-yellow-600' : 'text-red-600'\"
                                                     x-text=\"timeSlot.hours + 'h'\"></div>
                                                <template x-if=\"!isSlotInAvailability(day.key, timeSlot)\">
                                                    <div class=\"text-xs text-red-600 font-medium mt-0.5\">⚠️</div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </td>
                            </template>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>

            <!-- Vista Lista -->
            <div x-show=\"viewMode === 'list'\">
                <div class=\"space-y-4\">
                    <template x-for=\"day in days\" :key=\"day.key\">
                        <template x-if=\"getDaySlots(day.key).length > 0\">
                            <div>
                                <!-- Día de la semana -->
                                <div class=\"bg-gray-100 px-4 py-2 rounded-t-lg border-b-2 border-gray-300\">
                                    <h3 class=\"font-semibold text-gray-900\" x-text=\"day.label\"></h3>
                                </div>

                                <!-- Horarios del día -->
                                <div class=\"bg-white border border-gray-200 rounded-b-lg\">
                                    <div class=\"divide-y divide-gray-100\">
                                        <template x-for=\"(timeSlot, index) in getDaySlots(day.key)\" :key=\"index\">
                                            <div class=\"px-4 py-3 flex items-center justify-between\">
                                                <div class=\"flex items-center gap-3 flex-1\">
                                                    <!-- Indicador de compatibilidad -->
                                                    <div :class=\"isSlotInAvailability(day.key, timeSlot) ? 'bg-yellow-500' : 'bg-red-500'\"
                                                         class=\"w-3 h-3 rounded-full flex-shrink-0\"></div>

                                                    <!-- Horario -->
                                                    <div class=\"flex-1\">
                                                        <div class=\"font-medium text-gray-900\" x-text=\"timeSlot.startTime + ' - ' + timeSlot.endTime\"></div>
                                                        <div class=\"text-sm text-gray-600\">
                                                            <span x-text=\"timeSlot.hours + ' hora' + (timeSlot.hours > 1 ? 's' : '')\"></span>
                                                            <template x-if=\"!isSlotInAvailability(day.key, timeSlot)\">
                                                                <span class=\"text-red-600 font-medium ml-2\">⚠️ Fuera de disponibilidad</span>
                                                            </template>
                                                            <template x-if=\"isSlotInAvailability(day.key, timeSlot)\">
                                                                <span class=\"text-green-600 font-medium ml-2\">✓ Compatible</span>
                                                            </template>
                                                        </div>
                                                    </div>

                                                    <!-- Ingresos estimados -->
                                                    <div class=\"text-right\">
                                                        <div class=\"text-sm font-medium text-gray-900\" x-text=\"'~' + Math.round(timeSlot.hours * hourlyRate) + '€'\"></div>
                                                        <div class=\"text-xs text-gray-500\">por turno</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </template>

                    <!-- Resumen total en vista lista -->
                    <div class=\"bg-primary-50 border border-primary-200 rounded-lg p-4 mt-6\">
                        <div class=\"flex items-center justify-between mb-2\">
                            <span class=\"font-semibold text-gray-900\">Total semanal:</span>
                            <span class=\"text-xl font-bold text-primary-700\" x-text=\"totalHours + ' horas'\"></span>
                        </div>
                        <div class=\"flex items-center justify-between\">
                            <span class=\"text-sm text-gray-600\">Ingresos mensuales estimados:</span>
                            <span class=\"text-lg font-bold text-green-700\" x-text=\"'~' + estimatedMonthlyIncome + '€'\"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de droite - Actions -->
        <div class=\"w-full lg:w-80 flex-shrink-0 space-y-6\">
            <!-- Actions rapides -->
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <h3 class=\"font-semibold text-gray-900 mb-4\">⚡ Acciones</h3>

                <button @click=\"acceptAll()\"
                        :disabled=\"responding\"
                        class=\"w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed mb-3\">
                    ✓ Aceptar todo
                </button>

                <template x-if=\"hasConflicts\">
                    <div class=\"bg-orange-50 border border-orange-200 rounded-lg p-3 mb-3\">
                        <p class=\"text-xs text-orange-800\">
                            ⚠️ Hay horarios fuera de tu disponibilidad. Si aceptas, actualiza tu disponibilidad después.
                        </p>
                    </div>
                </template>

                <button @click=\"rejectProposal()\"
                        :disabled=\"responding\"
                        class=\"w-full bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    ❌ Rechazar propuesta
                </button>
            </div>

            <!-- Análisis -->
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <h4 class=\"font-semibold text-gray-900 mb-4\">📊 Análisis</h4>
                <div class=\"space-y-3 text-sm\">
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">✅ Compatible:</span>
                        <span class=\"font-medium text-green-700\" x-text=\"compatibleSlots + ' créneaux'\"></span>
                    </div>
                    <div class=\"flex justify-between\" x-show=\"conflictSlots > 0\">
                        <span class=\"text-gray-600\">❌ Conflictos:</span>
                        <span class=\"font-medium text-red-700\" x-text=\"conflictSlots + ' créneaux'\"></span>
                    </div>
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">Total horas:</span>
                        <span class=\"font-medium text-gray-900\" x-text=\"totalHours + 'h/sem'\"></span>
                    </div>
                    <div class=\"pt-3 mt-3 border-t border-gray-200\">
                        <div class=\"text-xs text-gray-600 mb-1\">Ingresos estimados</div>
                        <div class=\"text-xl font-bold text-gray-900\" x-text=\"'~' + estimatedMonthlyIncome + '€/mes'\"></div>
                    </div>
                </div>
            </div>

            <!-- Message -->
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Mensaje para la familia</label>
                <textarea x-model=\"message\"
                          rows=\"3\"
                          placeholder=\"Añadir comentarios...\"
                          class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm mb-3\"></textarea>

                <button @click=\"sendResponse()\"
                        :disabled=\"responding\"
                        class=\"w-full bg-primary-600 text-white px-4 py-3 rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!responding\">📤 Enviar respuesta</span>
                    <span x-show=\"responding\">Enviando...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div x-show=\"showConfirmModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showConfirmModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div class=\"bg-primary-50 border-b border-primary-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"confirmTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 whitespace-pre-line\" x-text=\"confirmMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showConfirmModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"confirmCallback(); showConfirmModal = false\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal d'alerte -->
    <div x-show=\"showAlertModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showAlertModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div :class=\"alertType === 'success' ? 'bg-green-50 border-green-200' : alertType === 'error' ? 'bg-red-50 border-red-200' : 'bg-blue-50 border-blue-200'\"
                 class=\"border-b px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"alertTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700\" x-text=\"alertMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end\">
                <button @click=\"showAlertModal = false; if(alertCallback) alertCallback()\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Aceptar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function scheduleReview() {
    return {
        viewMode: 'calendar',
        days: [
            { key: 'monday', label: 'Lun' },
            { key: 'tuesday', label: 'Mar' },
            { key: 'wednesday', label: 'Mié' },
            { key: 'thursday', label: 'Jue' },
            { key: 'friday', label: 'Vie' },
            { key: 'saturday', label: 'Sáb' },
            { key: 'sunday', label: 'Dom' }
        ],
        timeSlots: [
            { key: 'morning', label: 'Mañana', hours: '8h - 12h', icon: '🌅' },
            { key: 'afternoon', label: 'Tarde', hours: '14h - 18h', icon: '☀️' },
            { key: 'evening', label: 'Noche', hours: '19h - 22h', icon: '🌙' },
            { key: 'night', label: 'Madrugada', hours: '23h - 7h', icon: '🌜' }
        ],
        proposedScheduleRaw: {{ workSchedule.schedule|json_encode|raw }},
        caregiverAvailability: {{ caregiver.availability|json_encode|raw }},
        acceptedSlots: {},
        message: '',
        responding: false,
        hourlyRate: {{ caregiver.hourlyRate }},
        showConfirmModal: false,
        showAlertModal: false,
        confirmTitle: '',
        confirmMessage: '',
        confirmCallback: null,
        alertTitle: '',
        alertMessage: '',
        alertType: 'info',
        alertCallback: null,

        get proposedSchedule() {
            // Convertir le format backend vers le format frontend (array de slots)
            const result = {};
            for (const day in this.proposedScheduleRaw) {
                result[day] = [];
                for (const slotKey in this.proposedScheduleRaw[day]) {
                    const slotData = this.proposedScheduleRaw[day][slotKey];
                    if (typeof slotData === 'object' && slotData.hours) {
                        result[day].push(slotData);
                    }
                }
            }
            return result;
        },

        get totalHours() {
            let total = 0;
            for (const day in this.proposedSchedule) {
                for (const slot of this.proposedSchedule[day]) {
                    total += slot.hours;
                }
            }
            return total;
        },

        get compatibleSlots() {
            let count = 0;
            for (const day in this.proposedSchedule) {
                for (const slot of this.proposedSchedule[day]) {
                    if (this.isSlotInAvailability(day, slot)) {
                        count++;
                    }
                }
            }
            return count;
        },

        get conflictSlots() {
            let count = 0;
            for (const day in this.proposedSchedule) {
                for (const slot of this.proposedSchedule[day]) {
                    if (!this.isSlotInAvailability(day, slot)) {
                        count++;
                    }
                }
            }
            return count;
        },

        get hasConflicts() {
            return this.conflictSlots > 0;
        },

        get estimatedMonthlyIncome() {
            return Math.round(this.totalHours * this.hourlyRate * 4.3);
        },

        showAlert(title, message, type = 'info', callback = null) {
            this.alertTitle = title;
            this.alertMessage = message;
            this.alertType = type;
            this.alertCallback = callback;
            this.showAlertModal = true;
        },

        showConfirm(title, message, callback) {
            this.confirmTitle = title;
            this.confirmMessage = message;
            this.confirmCallback = callback;
            this.showConfirmModal = true;
        },

        getDaySlots(day) {
            return this.proposedSchedule[day] || [];
        },

        getSlotTopPosition(timeSlot) {
            const [hours, minutes] = timeSlot.startTime.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes;
            return (totalMinutes / (24 * 60)) * 100;
        },

        getSlotHeight(timeSlot) {
            return (timeSlot.hours / 24) * 100;
        },

        getAvailabilitySlotPosition(slotKey) {
            const positions = {
                morning: 'top-[33.33%] h-[16.67%]',
                afternoon: 'top-[58.33%] h-[16.67%]',
                evening: 'top-[79.17%] h-[12.5%]',
                night: 'top-[95.83%] h-[33.33%]'
            };
            return positions[slotKey] || '';
        },

        isSlotInAvailability(day, timeSlot) {
            if (!this.caregiverAvailability || !this.caregiverAvailability.weekly) {
                return false;
            }

            const availableSlots = this.caregiverAvailability.weekly[day];
            if (!availableSlots || !Array.isArray(availableSlots)) {
                return false;
            }

            const [startH, startM] = timeSlot.startTime.split(':').map(Number);
            const [endH, endM] = timeSlot.endTime.split(':').map(Number);
            const slotStart = startH * 60 + startM;
            let slotEnd = endH * 60 + endM;
            if (slotEnd < slotStart) slotEnd += 24 * 60;

            const slotRanges = {
                morning: { start: 8 * 60, end: 12 * 60 },
                afternoon: { start: 14 * 60, end: 18 * 60 },
                evening: { start: 19 * 60, end: 22 * 60 },
                night: { start: 23 * 60, end: 31 * 60 }
            };

            for (const availableSlot of availableSlots) {
                const range = slotRanges[availableSlot];
                if (!range) continue;

                if (slotStart >= range.start && slotEnd <= range.end) {
                    return true;
                }
            }

            return false;
        },


        async acceptAll() {
            const confirmMessage = this.hasConflicts
                ? '⚠️ HAY HORARIOS FUERA DE TU DISPONIBILIDAD.\\n\\n¿Estás seguro de que quieres aceptar? Deberás actualizar tu disponibilidad después.'
                : '¿Estás seguro de que quieres aceptar todos los horarios propuestos?';

            this.showConfirm('Confirmar planning', confirmMessage, async () => {
                this.responding = true;

                try {
                    const response = await fetch(`/api/work-schedule/{{ workSchedule.id }}/respond`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: 'accept',
                            message: this.message
                        })
                    });

                    if (!response.ok) throw new Error('Error al aceptar');

                    const result = await response.json();

                    this.showAlert(
                        '✅ ¡Planning confirmado!',
                        'La familia será notificada de tu aceptación.',
                        'success',
                        () => { window.location.href = '{{ path('app_caregiver_families') }}'; }
                    );
                } catch (error) {
                    console.error('Error:', error);
                    this.showAlert('Error', 'No se pudo confirmar el planning. Intenta de nuevo.', 'error');
                } finally {
                    this.responding = false;
                }
            });
        },

        async sendResponse() {
            this.showAlert('Función no disponible', 'La función de modificación de horarios estará disponible próximamente.', 'info');
        },

        async rejectProposal() {
            this.showConfirm(
                'Rechazar propuesta',
                '¿Estás seguro de que quieres rechazar esta propuesta de horarios?',
                async () => {
                    this.responding = true;

                    try {
                        const response = await fetch(`/api/work-schedule/{{ workSchedule.id }}/respond`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                action: 'reject',
                                message: this.message
                            })
                        });

                        if (!response.ok) throw new Error('Error al rechazar');

                        this.showAlert(
                            'Propuesta rechazada',
                            'La familia será notificada.',
                            'success',
                            () => { window.location.href = '{{ path('app_caregiver_families') }}'; }
                        );
                    } catch (error) {
                        console.error('Error:', error);
                        this.showAlert('Error', 'No se pudo rechazar la propuesta. Intenta de nuevo.', 'error');
                    } finally {
                        this.responding = false;
                    }
                }
            );
        }
    };
}
</script>
{% endblock %}
", "caregiver/schedule_review.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/schedule_review.html.twig");
    }
}
