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

/* caregiver/availability.html.twig */
class __TwigTemplate_b96d44588fa088169f5ce96c49c8c1e0 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/availability.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/availability.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div x-data=\"caregiverAvailability()\">
    <!-- Page Title -->
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">🕐 Mi Disponibilidad</h1>
        <p class=\"text-gray-600 mt-1\">Configura los días y horarios en los que estás disponible para trabajar</p>
    </div>

    <!-- Schedule Selection Card -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-6\">
            <div>
                <h2 class=\"text-lg font-bold text-gray-900\">Tu planning semanal</h2>
            </div>
            <!-- Show \"Modificar\" button if schedule is set -->
            <button x-show=\"hasSchedule()\"
                    @click=\"resetQuickSelect()\"
                    class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm transition-colors\">
                ✏️ Modificar
            </button>
        </div>

        <!-- Schedule Summary (shown when schedule is set) -->
        <div x-show=\"hasSchedule() && quickSelectStep === 0\"
             x-transition:enter=\"transition ease-out duration-200\"
             x-transition:enter-start=\"opacity-0\"
             x-transition:enter-end=\"opacity-100\"
             class=\"space-y-3\">
            <template x-for=\"day in weeklySchedule\" :key=\"day.key\">
                <div x-show=\"day.slots.length > 0\" class=\"border-l-4 border-primary-500 bg-primary-50 rounded-r-lg p-4\">
                    <div class=\"flex items-center justify-between\">
                        <div class=\"flex-1\">
                            <div class=\"font-bold text-gray-900\" x-text=\"{monday:'📅 Lunes', tuesday:'📅 Martes', wednesday:'📅 Miércoles', thursday:'📅 Jueves', friday:'📅 Viernes', saturday:'📅 Sábado', sunday:'📅 Domingo'}[day.key]\"></div>
                            <div class=\"flex flex-wrap gap-2 mt-2\">
                                <template x-for=\"(slot, slotIndex) in day.slots\" :key=\"slotIndex\">
                                    <span class=\"inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800\">
                                        <span x-text=\"formatTimeSlot(slot)\"></span>
                                        <button @click=\"removeExistingSlot(day.key, slotIndex)\"
                                                class=\"text-red-600 hover:text-red-800 font-bold text-xs\"
                                                title=\"Eliminar este horario\">
                                            ✕
                                        </button>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Step 1: Select Days -->
        <div x-show=\"quickSelectStep === 1\"
             x-transition:enter=\"transition ease-out duration-200\"
             x-transition:enter-start=\"opacity-0\"
             x-transition:enter-end=\"opacity-100\">
            <div class=\"space-y-4\">
                <div class=\"flex items-center gap-2 mb-4\">
                    <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">1</div>
                    <h3 class=\"text-lg font-semibold text-gray-900\">¿Qué días estás disponible?</h3>
                </div>

                <div class=\"grid grid-cols-2 sm:grid-cols-4 gap-3\">
                    <button @click=\"toggleQuickDay('monday')\"
                            :class=\"quickDays.includes('monday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Lun
                    </button>
                    <button @click=\"toggleQuickDay('tuesday')\"
                            :class=\"quickDays.includes('tuesday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Mar
                    </button>
                    <button @click=\"toggleQuickDay('wednesday')\"
                            :class=\"quickDays.includes('wednesday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Mié
                    </button>
                    <button @click=\"toggleQuickDay('thursday')\"
                            :class=\"quickDays.includes('thursday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Jue
                    </button>
                    <button @click=\"toggleQuickDay('friday')\"
                            :class=\"quickDays.includes('friday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Vie
                    </button>
                    <button @click=\"toggleQuickDay('saturday')\"
                            :class=\"quickDays.includes('saturday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Sáb
                    </button>
                    <button @click=\"toggleQuickDay('sunday')\"
                            :class=\"quickDays.includes('sunday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Dom
                    </button>
                    <button @click=\"toggleAllDays()\"
                            :class=\"allDaysSelected() ? 'bg-green-600 text-white border-green-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        <span x-text=\"allDaysSelected() ? '✅ Todos' : '➕ Todos'\"></span>
                    </button>
                </div>

                <div class=\"flex gap-3 mt-6\">
                    <button @click=\"cancelEdit()\"
                            type=\"button\"
                            class=\"px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 transition-colors\">
                        ❌ Cancelar
                    </button>
                    <button @click=\"quickSelectStep = 2\"
                            :disabled=\"quickDays.length === 0\"
                            class=\"flex-1 px-6 py-4 bg-primary-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-primary-700 transition-colors\">
                        Siguiente →
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 2: Planning Type Selection -->
        <div x-show=\"quickSelectStep === 2\" class=\"space-y-4\">
            <div class=\"flex items-center justify-between mb-4\">
                <div class=\"flex items-center gap-2\">
                    <button @click=\"quickSelectStep = 1\" class=\"text-gray-500 hover:text-gray-700\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                        </svg>
                    </button>
                    <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">2</div>
                    <h3 class=\"text-lg font-semibold text-gray-900\">¿Tipo de planning?</h3>
                </div>
                <button @click=\"cancelEdit()\"
                        type=\"button\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors\">
                    ❌ Cancelar
                </button>
            </div>

            <div class=\"space-y-3\">
                <button @click=\"planningType = 'same'; quickSelectStep = 3\"
                        class=\"w-full p-5 border-2 border-primary-300 bg-primary-50 rounded-xl text-left hover:bg-primary-100 transition-all group\">
                    <div class=\"flex items-center gap-3\">
                        <div class=\"text-3xl\">📅</div>
                        <div class=\"flex-1\">
                            <div class=\"font-bold text-gray-900 text-lg\">Mismo horario todos los días</div>
                            <div class=\"text-sm text-gray-600 mt-1\">Selecciona una vez, se aplica a todos los días</div>
                        </div>
                        <svg class=\"w-6 h-6 text-primary-600 group-hover:translate-x-1 transition-transform\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"/>
                        </svg>
                    </div>
                </button>

                <button @click=\"planningType = 'different'; quickSelectStep = 3; currentDayIndex = 0\"
                        class=\"w-full p-5 border-2 border-blue-300 bg-blue-50 rounded-xl text-left hover:bg-blue-100 transition-all group\">
                    <div class=\"flex items-center gap-3\">
                        <div class=\"text-3xl\">⚙️</div>
                        <div class=\"flex-1\">
                            <div class=\"font-bold text-gray-900 text-lg\">Horario diferente cada día</div>
                            <div class=\"text-sm text-gray-600 mt-1\">Personaliza el horario de cada día</div>
                        </div>
                        <svg class=\"w-6 h-6 text-blue-600 group-hover:translate-x-1 transition-transform\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"/>
                        </svg>
                    </div>
                </button>
            </div>
        </div>

        <!-- Step 3: Time Selection -->
        <div x-show=\"quickSelectStep === 3\" class=\"space-y-4\">
            <!-- Same time for all days -->
            <template x-if=\"planningType === 'same'\">
                <div>
                    <div class=\"flex items-center gap-2 mb-6\">
                        <button @click=\"quickSelectStep = 2\" class=\"text-gray-500 hover:text-gray-700\">
                            <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                            </svg>
                        </button>
                        <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">3</div>
                        <h3 class=\"text-lg font-semibold text-gray-900\">¿De qué hora a qué hora?</h3>
                    </div>

                    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
                        <p class=\"text-sm text-blue-800\">
                            Se aplicará a: <strong x-text=\"quickDays.map(d => {
                                const days = {monday:'Lunes', tuesday:'Martes', wednesday:'Miércoles', thursday:'Jueves', friday:'Viernes', saturday:'Sábado', sunday:'Domingo'};
                                return days[d];
                            }).join(', ')\"></strong>
                        </p>
                    </div>

                    <!-- Multiple time slots for same schedule -->
                    <div class=\"space-y-3\">
                        <template x-for=\"(slot, slotIndex) in sameTimeSlots\" :key=\"slotIndex\">
                            <div class=\"bg-gray-50 border border-gray-200 rounded-xl p-4\">
                                <div class=\"flex items-center justify-between mb-3\">
                                    <span class=\"text-sm font-semibold text-gray-700\">Franja <span x-text=\"slotIndex + 1\"></span></span>
                                    <button x-show=\"sameTimeSlots.length > 1\"
                                            @click=\"removeSameSlot(slotIndex)\"
                                            class=\"text-red-600 hover:text-red-800 text-sm font-medium\">
                                        🗑️ Eliminar
                                    </button>
                                </div>
                                <div class=\"space-y-3\">
                                    <div>
                                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">⏰ Inicio</label>
                                        <div class=\"grid grid-cols-2 gap-2\">
                                            <select x-model=\"slot.startHour\"
                                                    @change=\"updateSlotTime(slot, 'start')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <template x-for=\"h in 24\" :key=\"h\">
                                                    <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                </template>
                                            </select>
                                            <select x-model=\"slot.startMin\"
                                                    @change=\"updateSlotTime(slot, 'start')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <option value=\"0\">00 min</option>
                                                <option value=\"15\">15 min</option>
                                                <option value=\"30\">30 min</option>
                                                <option value=\"45\">45 min</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">🏁 Fin</label>
                                        <div class=\"grid grid-cols-2 gap-2\">
                                            <select x-model=\"slot.endHour\"
                                                    @change=\"updateSlotTime(slot, 'end')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <template x-for=\"h in 24\" :key=\"h\">
                                                    <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                </template>
                                            </select>
                                            <select x-model=\"slot.endMin\"
                                                    @change=\"updateSlotTime(slot, 'end')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <option value=\"0\">00 min</option>
                                                <option value=\"15\">15 min</option>
                                                <option value=\"30\">30 min</option>
                                                <option value=\"45\">45 min</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div x-show=\"!isValidTimeSlot(slot)\" class=\"bg-red-50 border border-red-200 rounded-lg p-2 mt-2\">
                                    <p class=\"text-xs text-red-800\">⚠️ La hora de fin debe ser posterior a la de inicio</p>
                                </div>
                            </div>
                        </template>

                        <!-- Add time slot button -->
                        <button @click=\"addSameSlot()\"
                                class=\"w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 hover:border-primary-500 hover:text-primary-600 font-medium transition-colors\">
                            + Añadir franja horaria
                        </button>
                    </div>

                    <div class=\"flex gap-3 mt-6\">
                        <button @click=\"cancelEdit()\"
                                type=\"button\"
                                class=\"px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 transition-colors\">
                            ❌ Cancelar
                        </button>
                        <button @click=\"applySameTimeSelection()\"
                                :disabled=\"!isValidSameTimeSlots()\"
                                class=\"flex-1 px-6 py-4 bg-green-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-green-700 transition-colors\">
                            ✓ Guardar disponibilidad
                        </button>
                    </div>
                </div>
            </template>

            <!-- Different time for each day -->
            <template x-if=\"planningType === 'different'\">
                <div>
                    <template x-for=\"(day, index) in quickDays\" :key=\"day\">
                        <div x-show=\"currentDayIndex === index\">
                            <div class=\"flex items-center gap-2 mb-6\">
                                <button @click=\"currentDayIndex > 0 ? currentDayIndex-- : quickSelectStep = 2\" class=\"text-gray-500 hover:text-gray-700\">
                                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                                    </svg>
                                </button>
                                <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\" x-text=\"'3'\"></div>
                                <h3 class=\"text-lg font-semibold text-gray-900\">
                                    <span x-text=\"{monday:'📅 Lunes', tuesday:'📅 Martes', wednesday:'📅 Miércoles', thursday:'📅 Jueves', friday:'📅 Viernes', saturday:'📅 Sábado', sunday:'📅 Domingo'}[day]\"></span>
                                    <span class=\"text-sm text-gray-500 ml-2\" x-text=\"'(' + (index + 1) + '/' + quickDays.length + ')'\"></span>
                                </h3>
                            </div>

                            <!-- Multiple time slots for this day -->
                            <div class=\"space-y-3\">
                                <template x-for=\"(slot, slotIndex) in daySchedules[day].slots\" :key=\"slotIndex\">
                                    <div class=\"bg-gray-50 border border-gray-200 rounded-xl p-4\">
                                        <div class=\"flex items-center justify-between mb-3\">
                                            <span class=\"text-sm font-semibold text-gray-700\">Franja <span x-text=\"slotIndex + 1\"></span></span>
                                            <button x-show=\"daySchedules[day].slots.length > 1\"
                                                    @click=\"removeSlot(day, slotIndex)\"
                                                    class=\"text-red-600 hover:text-red-800 text-sm font-medium\">
                                                🗑️ Eliminar
                                            </button>
                                        </div>
                                        <div class=\"space-y-3\">
                                            <div>
                                                <label class=\"block text-sm font-medium text-gray-700 mb-2\">⏰ Inicio</label>
                                                <div class=\"grid grid-cols-2 gap-2\">
                                                    <select x-model=\"slot.startHour\"
                                                            @change=\"updateSlotTime(slot, 'start')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <template x-for=\"h in 24\" :key=\"h\">
                                                            <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                        </template>
                                                    </select>
                                                    <select x-model=\"slot.startMin\"
                                                            @change=\"updateSlotTime(slot, 'start')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <option value=\"0\">00 min</option>
                                                        <option value=\"15\">15 min</option>
                                                        <option value=\"30\">30 min</option>
                                                        <option value=\"45\">45 min</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div>
                                                <label class=\"block text-sm font-medium text-gray-700 mb-2\">🏁 Fin</label>
                                                <div class=\"grid grid-cols-2 gap-2\">
                                                    <select x-model=\"slot.endHour\"
                                                            @change=\"updateSlotTime(slot, 'end')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <template x-for=\"h in 24\" :key=\"h\">
                                                            <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                        </template>
                                                    </select>
                                                    <select x-model=\"slot.endMin\"
                                                            @change=\"updateSlotTime(slot, 'end')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <option value=\"0\">00 min</option>
                                                        <option value=\"15\">15 min</option>
                                                        <option value=\"30\">30 min</option>
                                                        <option value=\"45\">45 min</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div x-show=\"!isValidTimeSlot(slot)\" class=\"bg-red-50 border border-red-200 rounded-lg p-2 mt-2\">
                                            <p class=\"text-xs text-red-800\">⚠️ La hora de fin debe ser posterior a la de inicio</p>
                                        </div>
                                    </div>
                                </template>

                                <!-- Add time slot button -->
                                <button @click=\"addSlot(day)\"
                                        class=\"w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 hover:border-primary-500 hover:text-primary-600 font-medium transition-colors\">
                                    + Añadir franja horaria
                                </button>
                            </div>

                            <div class=\"flex gap-3 mt-6\">
                                <button @click=\"cancelEdit()\"
                                        type=\"button\"
                                        class=\"px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 transition-colors\">
                                    ❌ Cancelar
                                </button>
                                <template x-if=\"index < quickDays.length - 1\">
                                    <button @click=\"currentDayIndex++\"
                                            :disabled=\"!isValidDaySchedule(day)\"
                                            class=\"flex-1 px-6 py-4 bg-primary-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-primary-700 transition-colors\">
                                        Siguiente →
                                    </button>
                                </template>
                                <template x-if=\"index === quickDays.length - 1\">
                                    <button @click=\"applyDifferentTimeSelection()\"
                                            :disabled=\"!isValidDaySchedule(day)\"
                                            class=\"flex-1 px-6 py-4 bg-green-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-green-700 transition-colors\">
                                        ✓ Guardar disponibilidad
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- Info box -->
    <div class=\"mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800 font-medium mb-1\">¿Cómo funciona?</p>
                <ul class=\"text-sm text-blue-700 space-y-1\">
                    <li>• Configura tu horario semanal habitual (días y franjas horarias exactas)</li>
                    <li>• Las familias verán tu disponibilidad al solicitar servicios</li>
                    <li>• Puedes modificar tu horario en cualquier momento</li>
                    <li>• Las colaboraciones confirmadas aparecerán en \"Mis Familias\"</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function caregiverAvailability() {
        return {
            availability: ";
        // line 414
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 414, $this->source); })()), "availability", [], "any", false, false, false, 414));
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
            quickSelectStep: 1,
            quickDays: [],
            planningType: null,
            currentDayIndex: 0,
            sameTimeSlots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }],
            daySchedules: {
                monday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                tuesday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                wednesday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                thursday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                friday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                saturday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                sunday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] }
            },

            removeExistingSlot(dayKey, slotIndex) {
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                if (day && day.slots && day.slots.length > slotIndex) {
                    day.slots.splice(slotIndex, 1);
                    this.saveAvailability();
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Horario eliminado correctamente',
                            type: 'success'
                        }
                    }));
                }
            },

            slotsOverlap(slot1, slot2) {
                if (!slot1 || !slot2 || !slot1.startTime || !slot1.endTime || !slot2.startTime || !slot2.endTime) {
                    return false;
                }

                const timeToMinutes = (timeStr) => {
                    const [hours, minutes] = timeStr.split(':').map(Number);
                    return hours * 60 + minutes;
                };

                const start1 = timeToMinutes(slot1.startTime);
                const end1 = timeToMinutes(slot1.endTime);
                const start2 = timeToMinutes(slot2.startTime);
                const end2 = timeToMinutes(slot2.endTime);

                const isOvernight1 = end1 < start1;
                const isOvernight2 = end2 < start2;

                if (isOvernight1 && isOvernight2) {
                    return true;
                }

                if (isOvernight1) {
                    return start2 < end1 || end2 > start1;
                }

                if (isOvernight2) {
                    return start1 < end2 || end1 > start2;
                }

                return start1 < end2 && start2 < end1;
            },

            getDayName(dayKey) {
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

            init() {
                if (this.availability && this.availability.weekly) {
                    this.weeklySchedule.forEach(day => {
                        if (this.availability.weekly[day.key]) {
                            const slots = this.availability.weekly[day.key];
                            if (Array.isArray(slots) && slots.length > 0) {
                                const validSlots = slots.filter(s => s !== null && s !== undefined);
                                if (validSlots.length > 0) {
                                    if (typeof validSlots[0] === 'string') {
                                        day.slots = this.convertOldSlotsToHours(validSlots);
                                    } else {
                                        day.slots = validSlots.map(s => this.convertSlotToTimeFormat(s));
                                    }
                                    day.slots.sort((a, b) => {
                                        if (a.startTime && b.startTime) {
                                            return a.startTime.localeCompare(b.startTime);
                                        }
                                        return 0;
                                    });
                                }
                            }
                        }
                    });

                    if (this.hasSchedule()) {
                        this.quickSelectStep = 0;
                    }
                }
            },

            toggleQuickDay(day) {
                const index = this.quickDays.indexOf(day);
                if (index > -1) {
                    this.quickDays.splice(index, 1);
                } else {
                    this.quickDays.push(day);
                }
            },

            allDaysSelected() {
                const allDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                return allDays.every(day => this.quickDays.includes(day));
            },

            toggleAllDays() {
                if (this.allDaysSelected()) {
                    this.quickDays = [];
                } else {
                    this.quickDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                }
            },

            applySameTimeSelection() {
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        const newSlots = this.sameTimeSlots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        const hasOverlap = newSlots.some(newSlot =>
                            day.slots.some(existingSlot =>
                                this.slotsOverlap(existingSlot, newSlot)
                            )
                        );

                        if (hasOverlap) {
                            window.dispatchEvent(new CustomEvent('show-toast', {
                                detail: {
                                    message: `Hay un solapamiento de horarios en \${this.getDayName(day.key)}. Por favor, ajusta los horarios.`,
                                    type: 'error'
                                }
                            }));
                            return;
                        }

                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveAvailability();
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
            },

            applyDifferentTimeSelection() {
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        const schedule = this.daySchedules[day.key];
                        const newSlots = schedule.slots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        const hasOverlap = newSlots.some(newSlot =>
                            day.slots.some(existingSlot =>
                                this.slotsOverlap(existingSlot, newSlot)
                            )
                        );

                        if (hasOverlap) {
                            window.dispatchEvent(new CustomEvent('show-toast', {
                                detail: {
                                    message: `Hay un solapamiento de horarios en \${this.getDayName(day.key)}. Por favor, ajusta los horarios.`,
                                    type: 'error'
                                }
                            }));
                            return;
                        }

                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveAvailability();
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
                this.currentDayIndex = 0;
            },

            addSlot(day) {
                this.daySchedules[day].slots.push({
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                });
            },

            removeSlot(day, slotIndex) {
                this.daySchedules[day].slots.splice(slotIndex, 1);
            },

            addSameSlot() {
                this.sameTimeSlots.push({
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                });
            },

            removeSameSlot(slotIndex) {
                this.sameTimeSlots.splice(slotIndex, 1);
            },

            updateSlotTime(slot, type) {
                if (type === 'start') {
                    const h = String(slot.startHour || 0).padStart(2, '0');
                    const m = String(slot.startMin || 0).padStart(2, '0');
                    slot.startTime = `\${h}:\${m}`;
                } else {
                    const h = String(slot.endHour || 0).padStart(2, '0');
                    const m = String(slot.endMin || 0).padStart(2, '0');
                    slot.endTime = `\${h}:\${m}`;
                }
            },

            isValidTimeSlot(slot) {
                if (!slot || !slot.startTime || !slot.endTime) return false;
                return slot.endTime > slot.startTime;
            },

            isValidSameTimeSlots() {
                return this.sameTimeSlots.every(slot => this.isValidTimeSlot(slot));
            },

            isValidDaySchedule(day) {
                const schedule = this.daySchedules[day];
                return schedule.slots.every(slot => this.isValidTimeSlot(slot));
            },

            hasSchedule() {
                return this.weeklySchedule.some(day => day.slots && day.slots.length > 0);
            },

            resetQuickSelect() {
                this.quickSelectStep = 1;
                this.quickDays = [];
                this.planningType = null;
                this.currentDayIndex = 0;
                this.sameTimeSlots = [{
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                }];
                Object.keys(this.daySchedules).forEach(day => {
                    this.daySchedules[day] = { slots: [{
                        startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                        startTime: '08:00', endTime: '12:00'
                    }] };
                });
            },

            cancelEdit() {
                // Resetear todo el estado de edición
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
                this.currentDayIndex = 0;
                this.sameTimeSlots = [{
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                }];
                Object.keys(this.daySchedules).forEach(day => {
                    this.daySchedules[day] = { slots: [{
                        startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                        startTime: '08:00', endTime: '12:00'
                    }] };
                });

                // Mostrar un mensaje
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: 'Edición cancelada',
                        type: 'info'
                    }
                }));
            },

            formatTimeSlot(slot) {
                if (!slot) return '';

                if (typeof slot === 'object' && slot !== null && slot.startTime !== undefined && slot.endTime !== undefined) {
                    return `\${slot.startTime} - \${slot.endTime}`;
                }

                if (typeof slot === 'object' && slot !== null && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return `\${slot.startHour}h - \${slot.endHour}h`;
                }

                if (typeof slot === 'string') {
                    const slotLabels = {
                        'morning': '08:00 - 12:00',
                        'afternoon': '12:00 - 18:00',
                        'evening': '18:00 - 22:00',
                        'night': '22:00 - 08:00'
                    };
                    return slotLabels[slot] || slot;
                }

                return '';
            },

            convertSlotToTimeFormat(slot) {
                if (slot.startTime && slot.endTime && slot.startHour !== undefined) {
                    return { ...slot };
                }
                if (slot.startTime && slot.endTime) {
                    const [startH, startM] = slot.startTime.split(':').map(Number);
                    const [endH, endM] = slot.endTime.split(':').map(Number);
                    return {
                        startHour: startH, startMin: startM || 0,
                        endHour: endH, endMin: endM || 0,
                        startTime: slot.startTime,
                        endTime: slot.endTime
                    };
                }
                if (slot.startHour !== undefined && slot.endHour !== undefined) {
                    const startTime = String(Math.floor(slot.startHour)).padStart(2, '0') + ':' +
                                    String(Math.round((slot.startHour % 1) * 60)).padStart(2, '0');
                    const endTime = String(Math.floor(slot.endHour)).padStart(2, '0') + ':' +
                                  String(Math.round((slot.endHour % 1) * 60)).padStart(2, '0');
                    return {
                        startHour: Math.floor(slot.startHour),
                        startMin: Math.round((slot.startHour % 1) * 60),
                        endHour: Math.floor(slot.endHour),
                        endMin: Math.round((slot.endHour % 1) * 60),
                        startTime,
                        endTime
                    };
                }
                return {
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                };
            },

            convertOldSlotsToHours(slots) {
                const slotToTimes = {
                    'morning': { startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' },
                    'afternoon': { startHour: 12, startMin: 0, endHour: 18, endMin: 0, startTime: '12:00', endTime: '18:00' },
                    'evening': { startHour: 18, startMin: 0, endHour: 22, endMin: 0, startTime: '18:00', endTime: '22:00' },
                    'night': { startHour: 22, startMin: 0, endHour: 8, endMin: 0, startTime: '22:00', endTime: '08:00' }
                };
                return slots.map(slot => slotToTimes[slot] || {
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                });
            },

            async saveAvailability() {
                try {
                    const availability = { weekly: {} };
                    this.weeklySchedule.forEach(day => {
                        if (day.slots && day.slots.length > 0) {
                            availability.weekly[day.key] = day.slots.map(slot => {
                                if (typeof slot === 'object' && slot !== null) {
                                    if (slot.startTime && slot.endTime) {
                                        const [startHour, startMin] = slot.startTime.split(':').map(Number);
                                        const [endHour, endMin] = slot.endTime.split(':').map(Number);
                                        return {
                                            startTime: slot.startTime,
                                            endTime: slot.endTime,
                                            startHour: startHour + (startMin / 60),
                                            endHour: endHour + (endMin / 60)
                                        };
                                    }
                                    return {
                                        startHour: slot.startHour || 8,
                                        endHour: slot.endHour || 12
                                    };
                                }
                                return slot;
                            });
                        }
                    });

                    console.log('Saving availability:', availability);

                    const response = await fetch('/api/caregiver/availability', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ availability })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    console.log('Server response:', result);
                    this.availability = JSON.parse(JSON.stringify(availability));

                    this.weeklySchedule.forEach(day => {
                        if (availability.weekly[day.key]) {
                            day.slots = [...availability.weekly[day.key]];
                        }
                    });

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Disponibilidad guardada correctamente', type: 'success' }
                    }));
                } catch (error) {
                    console.error('Error saving availability:', error);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Hubo un error al guardar la disponibilidad: ' + error.message, type: 'error' }
                    }));
                }
            }
        }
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
        return "caregiver/availability.html.twig";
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
        return array (  488 => 414,  76 => 4,  63 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block content %}
<div x-data=\"caregiverAvailability()\">
    <!-- Page Title -->
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">🕐 Mi Disponibilidad</h1>
        <p class=\"text-gray-600 mt-1\">Configura los días y horarios en los que estás disponible para trabajar</p>
    </div>

    <!-- Schedule Selection Card -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-6\">
            <div>
                <h2 class=\"text-lg font-bold text-gray-900\">Tu planning semanal</h2>
            </div>
            <!-- Show \"Modificar\" button if schedule is set -->
            <button x-show=\"hasSchedule()\"
                    @click=\"resetQuickSelect()\"
                    class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm transition-colors\">
                ✏️ Modificar
            </button>
        </div>

        <!-- Schedule Summary (shown when schedule is set) -->
        <div x-show=\"hasSchedule() && quickSelectStep === 0\"
             x-transition:enter=\"transition ease-out duration-200\"
             x-transition:enter-start=\"opacity-0\"
             x-transition:enter-end=\"opacity-100\"
             class=\"space-y-3\">
            <template x-for=\"day in weeklySchedule\" :key=\"day.key\">
                <div x-show=\"day.slots.length > 0\" class=\"border-l-4 border-primary-500 bg-primary-50 rounded-r-lg p-4\">
                    <div class=\"flex items-center justify-between\">
                        <div class=\"flex-1\">
                            <div class=\"font-bold text-gray-900\" x-text=\"{monday:'📅 Lunes', tuesday:'📅 Martes', wednesday:'📅 Miércoles', thursday:'📅 Jueves', friday:'📅 Viernes', saturday:'📅 Sábado', sunday:'📅 Domingo'}[day.key]\"></div>
                            <div class=\"flex flex-wrap gap-2 mt-2\">
                                <template x-for=\"(slot, slotIndex) in day.slots\" :key=\"slotIndex\">
                                    <span class=\"inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800\">
                                        <span x-text=\"formatTimeSlot(slot)\"></span>
                                        <button @click=\"removeExistingSlot(day.key, slotIndex)\"
                                                class=\"text-red-600 hover:text-red-800 font-bold text-xs\"
                                                title=\"Eliminar este horario\">
                                            ✕
                                        </button>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Step 1: Select Days -->
        <div x-show=\"quickSelectStep === 1\"
             x-transition:enter=\"transition ease-out duration-200\"
             x-transition:enter-start=\"opacity-0\"
             x-transition:enter-end=\"opacity-100\">
            <div class=\"space-y-4\">
                <div class=\"flex items-center gap-2 mb-4\">
                    <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">1</div>
                    <h3 class=\"text-lg font-semibold text-gray-900\">¿Qué días estás disponible?</h3>
                </div>

                <div class=\"grid grid-cols-2 sm:grid-cols-4 gap-3\">
                    <button @click=\"toggleQuickDay('monday')\"
                            :class=\"quickDays.includes('monday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Lun
                    </button>
                    <button @click=\"toggleQuickDay('tuesday')\"
                            :class=\"quickDays.includes('tuesday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Mar
                    </button>
                    <button @click=\"toggleQuickDay('wednesday')\"
                            :class=\"quickDays.includes('wednesday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Mié
                    </button>
                    <button @click=\"toggleQuickDay('thursday')\"
                            :class=\"quickDays.includes('thursday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Jue
                    </button>
                    <button @click=\"toggleQuickDay('friday')\"
                            :class=\"quickDays.includes('friday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Vie
                    </button>
                    <button @click=\"toggleQuickDay('saturday')\"
                            :class=\"quickDays.includes('saturday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Sáb
                    </button>
                    <button @click=\"toggleQuickDay('sunday')\"
                            :class=\"quickDays.includes('sunday') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        📅 Dom
                    </button>
                    <button @click=\"toggleAllDays()\"
                            :class=\"allDaysSelected() ? 'bg-green-600 text-white border-green-600' : 'bg-white text-gray-700 border-gray-300'\"
                            class=\"p-4 border-2 rounded-xl font-semibold transition-all hover:scale-105 active:scale-95\">
                        <span x-text=\"allDaysSelected() ? '✅ Todos' : '➕ Todos'\"></span>
                    </button>
                </div>

                <div class=\"flex gap-3 mt-6\">
                    <button @click=\"cancelEdit()\"
                            type=\"button\"
                            class=\"px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 transition-colors\">
                        ❌ Cancelar
                    </button>
                    <button @click=\"quickSelectStep = 2\"
                            :disabled=\"quickDays.length === 0\"
                            class=\"flex-1 px-6 py-4 bg-primary-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-primary-700 transition-colors\">
                        Siguiente →
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 2: Planning Type Selection -->
        <div x-show=\"quickSelectStep === 2\" class=\"space-y-4\">
            <div class=\"flex items-center justify-between mb-4\">
                <div class=\"flex items-center gap-2\">
                    <button @click=\"quickSelectStep = 1\" class=\"text-gray-500 hover:text-gray-700\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                        </svg>
                    </button>
                    <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">2</div>
                    <h3 class=\"text-lg font-semibold text-gray-900\">¿Tipo de planning?</h3>
                </div>
                <button @click=\"cancelEdit()\"
                        type=\"button\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors\">
                    ❌ Cancelar
                </button>
            </div>

            <div class=\"space-y-3\">
                <button @click=\"planningType = 'same'; quickSelectStep = 3\"
                        class=\"w-full p-5 border-2 border-primary-300 bg-primary-50 rounded-xl text-left hover:bg-primary-100 transition-all group\">
                    <div class=\"flex items-center gap-3\">
                        <div class=\"text-3xl\">📅</div>
                        <div class=\"flex-1\">
                            <div class=\"font-bold text-gray-900 text-lg\">Mismo horario todos los días</div>
                            <div class=\"text-sm text-gray-600 mt-1\">Selecciona una vez, se aplica a todos los días</div>
                        </div>
                        <svg class=\"w-6 h-6 text-primary-600 group-hover:translate-x-1 transition-transform\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"/>
                        </svg>
                    </div>
                </button>

                <button @click=\"planningType = 'different'; quickSelectStep = 3; currentDayIndex = 0\"
                        class=\"w-full p-5 border-2 border-blue-300 bg-blue-50 rounded-xl text-left hover:bg-blue-100 transition-all group\">
                    <div class=\"flex items-center gap-3\">
                        <div class=\"text-3xl\">⚙️</div>
                        <div class=\"flex-1\">
                            <div class=\"font-bold text-gray-900 text-lg\">Horario diferente cada día</div>
                            <div class=\"text-sm text-gray-600 mt-1\">Personaliza el horario de cada día</div>
                        </div>
                        <svg class=\"w-6 h-6 text-blue-600 group-hover:translate-x-1 transition-transform\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"/>
                        </svg>
                    </div>
                </button>
            </div>
        </div>

        <!-- Step 3: Time Selection -->
        <div x-show=\"quickSelectStep === 3\" class=\"space-y-4\">
            <!-- Same time for all days -->
            <template x-if=\"planningType === 'same'\">
                <div>
                    <div class=\"flex items-center gap-2 mb-6\">
                        <button @click=\"quickSelectStep = 2\" class=\"text-gray-500 hover:text-gray-700\">
                            <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                            </svg>
                        </button>
                        <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">3</div>
                        <h3 class=\"text-lg font-semibold text-gray-900\">¿De qué hora a qué hora?</h3>
                    </div>

                    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
                        <p class=\"text-sm text-blue-800\">
                            Se aplicará a: <strong x-text=\"quickDays.map(d => {
                                const days = {monday:'Lunes', tuesday:'Martes', wednesday:'Miércoles', thursday:'Jueves', friday:'Viernes', saturday:'Sábado', sunday:'Domingo'};
                                return days[d];
                            }).join(', ')\"></strong>
                        </p>
                    </div>

                    <!-- Multiple time slots for same schedule -->
                    <div class=\"space-y-3\">
                        <template x-for=\"(slot, slotIndex) in sameTimeSlots\" :key=\"slotIndex\">
                            <div class=\"bg-gray-50 border border-gray-200 rounded-xl p-4\">
                                <div class=\"flex items-center justify-between mb-3\">
                                    <span class=\"text-sm font-semibold text-gray-700\">Franja <span x-text=\"slotIndex + 1\"></span></span>
                                    <button x-show=\"sameTimeSlots.length > 1\"
                                            @click=\"removeSameSlot(slotIndex)\"
                                            class=\"text-red-600 hover:text-red-800 text-sm font-medium\">
                                        🗑️ Eliminar
                                    </button>
                                </div>
                                <div class=\"space-y-3\">
                                    <div>
                                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">⏰ Inicio</label>
                                        <div class=\"grid grid-cols-2 gap-2\">
                                            <select x-model=\"slot.startHour\"
                                                    @change=\"updateSlotTime(slot, 'start')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <template x-for=\"h in 24\" :key=\"h\">
                                                    <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                </template>
                                            </select>
                                            <select x-model=\"slot.startMin\"
                                                    @change=\"updateSlotTime(slot, 'start')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <option value=\"0\">00 min</option>
                                                <option value=\"15\">15 min</option>
                                                <option value=\"30\">30 min</option>
                                                <option value=\"45\">45 min</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">🏁 Fin</label>
                                        <div class=\"grid grid-cols-2 gap-2\">
                                            <select x-model=\"slot.endHour\"
                                                    @change=\"updateSlotTime(slot, 'end')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <template x-for=\"h in 24\" :key=\"h\">
                                                    <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                </template>
                                            </select>
                                            <select x-model=\"slot.endMin\"
                                                    @change=\"updateSlotTime(slot, 'end')\"
                                                    class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                <option value=\"0\">00 min</option>
                                                <option value=\"15\">15 min</option>
                                                <option value=\"30\">30 min</option>
                                                <option value=\"45\">45 min</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div x-show=\"!isValidTimeSlot(slot)\" class=\"bg-red-50 border border-red-200 rounded-lg p-2 mt-2\">
                                    <p class=\"text-xs text-red-800\">⚠️ La hora de fin debe ser posterior a la de inicio</p>
                                </div>
                            </div>
                        </template>

                        <!-- Add time slot button -->
                        <button @click=\"addSameSlot()\"
                                class=\"w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 hover:border-primary-500 hover:text-primary-600 font-medium transition-colors\">
                            + Añadir franja horaria
                        </button>
                    </div>

                    <div class=\"flex gap-3 mt-6\">
                        <button @click=\"cancelEdit()\"
                                type=\"button\"
                                class=\"px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 transition-colors\">
                            ❌ Cancelar
                        </button>
                        <button @click=\"applySameTimeSelection()\"
                                :disabled=\"!isValidSameTimeSlots()\"
                                class=\"flex-1 px-6 py-4 bg-green-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-green-700 transition-colors\">
                            ✓ Guardar disponibilidad
                        </button>
                    </div>
                </div>
            </template>

            <!-- Different time for each day -->
            <template x-if=\"planningType === 'different'\">
                <div>
                    <template x-for=\"(day, index) in quickDays\" :key=\"day\">
                        <div x-show=\"currentDayIndex === index\">
                            <div class=\"flex items-center gap-2 mb-6\">
                                <button @click=\"currentDayIndex > 0 ? currentDayIndex-- : quickSelectStep = 2\" class=\"text-gray-500 hover:text-gray-700\">
                                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                                    </svg>
                                </button>
                                <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\" x-text=\"'3'\"></div>
                                <h3 class=\"text-lg font-semibold text-gray-900\">
                                    <span x-text=\"{monday:'📅 Lunes', tuesday:'📅 Martes', wednesday:'📅 Miércoles', thursday:'📅 Jueves', friday:'📅 Viernes', saturday:'📅 Sábado', sunday:'📅 Domingo'}[day]\"></span>
                                    <span class=\"text-sm text-gray-500 ml-2\" x-text=\"'(' + (index + 1) + '/' + quickDays.length + ')'\"></span>
                                </h3>
                            </div>

                            <!-- Multiple time slots for this day -->
                            <div class=\"space-y-3\">
                                <template x-for=\"(slot, slotIndex) in daySchedules[day].slots\" :key=\"slotIndex\">
                                    <div class=\"bg-gray-50 border border-gray-200 rounded-xl p-4\">
                                        <div class=\"flex items-center justify-between mb-3\">
                                            <span class=\"text-sm font-semibold text-gray-700\">Franja <span x-text=\"slotIndex + 1\"></span></span>
                                            <button x-show=\"daySchedules[day].slots.length > 1\"
                                                    @click=\"removeSlot(day, slotIndex)\"
                                                    class=\"text-red-600 hover:text-red-800 text-sm font-medium\">
                                                🗑️ Eliminar
                                            </button>
                                        </div>
                                        <div class=\"space-y-3\">
                                            <div>
                                                <label class=\"block text-sm font-medium text-gray-700 mb-2\">⏰ Inicio</label>
                                                <div class=\"grid grid-cols-2 gap-2\">
                                                    <select x-model=\"slot.startHour\"
                                                            @change=\"updateSlotTime(slot, 'start')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <template x-for=\"h in 24\" :key=\"h\">
                                                            <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                        </template>
                                                    </select>
                                                    <select x-model=\"slot.startMin\"
                                                            @change=\"updateSlotTime(slot, 'start')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <option value=\"0\">00 min</option>
                                                        <option value=\"15\">15 min</option>
                                                        <option value=\"30\">30 min</option>
                                                        <option value=\"45\">45 min</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div>
                                                <label class=\"block text-sm font-medium text-gray-700 mb-2\">🏁 Fin</label>
                                                <div class=\"grid grid-cols-2 gap-2\">
                                                    <select x-model=\"slot.endHour\"
                                                            @change=\"updateSlotTime(slot, 'end')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <template x-for=\"h in 24\" :key=\"h\">
                                                            <option :value=\"h - 1\" x-text=\"String(h - 1).padStart(2, '0') + 'h'\"></option>
                                                        </template>
                                                    </select>
                                                    <select x-model=\"slot.endMin\"
                                                            @change=\"updateSlotTime(slot, 'end')\"
                                                            class=\"px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                                                        <option value=\"0\">00 min</option>
                                                        <option value=\"15\">15 min</option>
                                                        <option value=\"30\">30 min</option>
                                                        <option value=\"45\">45 min</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div x-show=\"!isValidTimeSlot(slot)\" class=\"bg-red-50 border border-red-200 rounded-lg p-2 mt-2\">
                                            <p class=\"text-xs text-red-800\">⚠️ La hora de fin debe ser posterior a la de inicio</p>
                                        </div>
                                    </div>
                                </template>

                                <!-- Add time slot button -->
                                <button @click=\"addSlot(day)\"
                                        class=\"w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 hover:border-primary-500 hover:text-primary-600 font-medium transition-colors\">
                                    + Añadir franja horaria
                                </button>
                            </div>

                            <div class=\"flex gap-3 mt-6\">
                                <button @click=\"cancelEdit()\"
                                        type=\"button\"
                                        class=\"px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 transition-colors\">
                                    ❌ Cancelar
                                </button>
                                <template x-if=\"index < quickDays.length - 1\">
                                    <button @click=\"currentDayIndex++\"
                                            :disabled=\"!isValidDaySchedule(day)\"
                                            class=\"flex-1 px-6 py-4 bg-primary-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-primary-700 transition-colors\">
                                        Siguiente →
                                    </button>
                                </template>
                                <template x-if=\"index === quickDays.length - 1\">
                                    <button @click=\"applyDifferentTimeSelection()\"
                                            :disabled=\"!isValidDaySchedule(day)\"
                                            class=\"flex-1 px-6 py-4 bg-green-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-green-700 transition-colors\">
                                        ✓ Guardar disponibilidad
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- Info box -->
    <div class=\"mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800 font-medium mb-1\">¿Cómo funciona?</p>
                <ul class=\"text-sm text-blue-700 space-y-1\">
                    <li>• Configura tu horario semanal habitual (días y franjas horarias exactas)</li>
                    <li>• Las familias verán tu disponibilidad al solicitar servicios</li>
                    <li>• Puedes modificar tu horario en cualquier momento</li>
                    <li>• Las colaboraciones confirmadas aparecerán en \"Mis Familias\"</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function caregiverAvailability() {
        return {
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
            quickSelectStep: 1,
            quickDays: [],
            planningType: null,
            currentDayIndex: 0,
            sameTimeSlots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }],
            daySchedules: {
                monday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                tuesday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                wednesday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                thursday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                friday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                saturday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] },
                sunday: { slots: [{ startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' }] }
            },

            removeExistingSlot(dayKey, slotIndex) {
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                if (day && day.slots && day.slots.length > slotIndex) {
                    day.slots.splice(slotIndex, 1);
                    this.saveAvailability();
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Horario eliminado correctamente',
                            type: 'success'
                        }
                    }));
                }
            },

            slotsOverlap(slot1, slot2) {
                if (!slot1 || !slot2 || !slot1.startTime || !slot1.endTime || !slot2.startTime || !slot2.endTime) {
                    return false;
                }

                const timeToMinutes = (timeStr) => {
                    const [hours, minutes] = timeStr.split(':').map(Number);
                    return hours * 60 + minutes;
                };

                const start1 = timeToMinutes(slot1.startTime);
                const end1 = timeToMinutes(slot1.endTime);
                const start2 = timeToMinutes(slot2.startTime);
                const end2 = timeToMinutes(slot2.endTime);

                const isOvernight1 = end1 < start1;
                const isOvernight2 = end2 < start2;

                if (isOvernight1 && isOvernight2) {
                    return true;
                }

                if (isOvernight1) {
                    return start2 < end1 || end2 > start1;
                }

                if (isOvernight2) {
                    return start1 < end2 || end1 > start2;
                }

                return start1 < end2 && start2 < end1;
            },

            getDayName(dayKey) {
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

            init() {
                if (this.availability && this.availability.weekly) {
                    this.weeklySchedule.forEach(day => {
                        if (this.availability.weekly[day.key]) {
                            const slots = this.availability.weekly[day.key];
                            if (Array.isArray(slots) && slots.length > 0) {
                                const validSlots = slots.filter(s => s !== null && s !== undefined);
                                if (validSlots.length > 0) {
                                    if (typeof validSlots[0] === 'string') {
                                        day.slots = this.convertOldSlotsToHours(validSlots);
                                    } else {
                                        day.slots = validSlots.map(s => this.convertSlotToTimeFormat(s));
                                    }
                                    day.slots.sort((a, b) => {
                                        if (a.startTime && b.startTime) {
                                            return a.startTime.localeCompare(b.startTime);
                                        }
                                        return 0;
                                    });
                                }
                            }
                        }
                    });

                    if (this.hasSchedule()) {
                        this.quickSelectStep = 0;
                    }
                }
            },

            toggleQuickDay(day) {
                const index = this.quickDays.indexOf(day);
                if (index > -1) {
                    this.quickDays.splice(index, 1);
                } else {
                    this.quickDays.push(day);
                }
            },

            allDaysSelected() {
                const allDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                return allDays.every(day => this.quickDays.includes(day));
            },

            toggleAllDays() {
                if (this.allDaysSelected()) {
                    this.quickDays = [];
                } else {
                    this.quickDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                }
            },

            applySameTimeSelection() {
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        const newSlots = this.sameTimeSlots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        const hasOverlap = newSlots.some(newSlot =>
                            day.slots.some(existingSlot =>
                                this.slotsOverlap(existingSlot, newSlot)
                            )
                        );

                        if (hasOverlap) {
                            window.dispatchEvent(new CustomEvent('show-toast', {
                                detail: {
                                    message: `Hay un solapamiento de horarios en \${this.getDayName(day.key)}. Por favor, ajusta los horarios.`,
                                    type: 'error'
                                }
                            }));
                            return;
                        }

                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveAvailability();
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
            },

            applyDifferentTimeSelection() {
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        const schedule = this.daySchedules[day.key];
                        const newSlots = schedule.slots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        const hasOverlap = newSlots.some(newSlot =>
                            day.slots.some(existingSlot =>
                                this.slotsOverlap(existingSlot, newSlot)
                            )
                        );

                        if (hasOverlap) {
                            window.dispatchEvent(new CustomEvent('show-toast', {
                                detail: {
                                    message: `Hay un solapamiento de horarios en \${this.getDayName(day.key)}. Por favor, ajusta los horarios.`,
                                    type: 'error'
                                }
                            }));
                            return;
                        }

                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveAvailability();
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
                this.currentDayIndex = 0;
            },

            addSlot(day) {
                this.daySchedules[day].slots.push({
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                });
            },

            removeSlot(day, slotIndex) {
                this.daySchedules[day].slots.splice(slotIndex, 1);
            },

            addSameSlot() {
                this.sameTimeSlots.push({
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                });
            },

            removeSameSlot(slotIndex) {
                this.sameTimeSlots.splice(slotIndex, 1);
            },

            updateSlotTime(slot, type) {
                if (type === 'start') {
                    const h = String(slot.startHour || 0).padStart(2, '0');
                    const m = String(slot.startMin || 0).padStart(2, '0');
                    slot.startTime = `\${h}:\${m}`;
                } else {
                    const h = String(slot.endHour || 0).padStart(2, '0');
                    const m = String(slot.endMin || 0).padStart(2, '0');
                    slot.endTime = `\${h}:\${m}`;
                }
            },

            isValidTimeSlot(slot) {
                if (!slot || !slot.startTime || !slot.endTime) return false;
                return slot.endTime > slot.startTime;
            },

            isValidSameTimeSlots() {
                return this.sameTimeSlots.every(slot => this.isValidTimeSlot(slot));
            },

            isValidDaySchedule(day) {
                const schedule = this.daySchedules[day];
                return schedule.slots.every(slot => this.isValidTimeSlot(slot));
            },

            hasSchedule() {
                return this.weeklySchedule.some(day => day.slots && day.slots.length > 0);
            },

            resetQuickSelect() {
                this.quickSelectStep = 1;
                this.quickDays = [];
                this.planningType = null;
                this.currentDayIndex = 0;
                this.sameTimeSlots = [{
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                }];
                Object.keys(this.daySchedules).forEach(day => {
                    this.daySchedules[day] = { slots: [{
                        startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                        startTime: '08:00', endTime: '12:00'
                    }] };
                });
            },

            cancelEdit() {
                // Resetear todo el estado de edición
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
                this.currentDayIndex = 0;
                this.sameTimeSlots = [{
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                }];
                Object.keys(this.daySchedules).forEach(day => {
                    this.daySchedules[day] = { slots: [{
                        startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                        startTime: '08:00', endTime: '12:00'
                    }] };
                });

                // Mostrar un mensaje
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: 'Edición cancelada',
                        type: 'info'
                    }
                }));
            },

            formatTimeSlot(slot) {
                if (!slot) return '';

                if (typeof slot === 'object' && slot !== null && slot.startTime !== undefined && slot.endTime !== undefined) {
                    return `\${slot.startTime} - \${slot.endTime}`;
                }

                if (typeof slot === 'object' && slot !== null && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return `\${slot.startHour}h - \${slot.endHour}h`;
                }

                if (typeof slot === 'string') {
                    const slotLabels = {
                        'morning': '08:00 - 12:00',
                        'afternoon': '12:00 - 18:00',
                        'evening': '18:00 - 22:00',
                        'night': '22:00 - 08:00'
                    };
                    return slotLabels[slot] || slot;
                }

                return '';
            },

            convertSlotToTimeFormat(slot) {
                if (slot.startTime && slot.endTime && slot.startHour !== undefined) {
                    return { ...slot };
                }
                if (slot.startTime && slot.endTime) {
                    const [startH, startM] = slot.startTime.split(':').map(Number);
                    const [endH, endM] = slot.endTime.split(':').map(Number);
                    return {
                        startHour: startH, startMin: startM || 0,
                        endHour: endH, endMin: endM || 0,
                        startTime: slot.startTime,
                        endTime: slot.endTime
                    };
                }
                if (slot.startHour !== undefined && slot.endHour !== undefined) {
                    const startTime = String(Math.floor(slot.startHour)).padStart(2, '0') + ':' +
                                    String(Math.round((slot.startHour % 1) * 60)).padStart(2, '0');
                    const endTime = String(Math.floor(slot.endHour)).padStart(2, '0') + ':' +
                                  String(Math.round((slot.endHour % 1) * 60)).padStart(2, '0');
                    return {
                        startHour: Math.floor(slot.startHour),
                        startMin: Math.round((slot.startHour % 1) * 60),
                        endHour: Math.floor(slot.endHour),
                        endMin: Math.round((slot.endHour % 1) * 60),
                        startTime,
                        endTime
                    };
                }
                return {
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                };
            },

            convertOldSlotsToHours(slots) {
                const slotToTimes = {
                    'morning': { startHour: 8, startMin: 0, endHour: 12, endMin: 0, startTime: '08:00', endTime: '12:00' },
                    'afternoon': { startHour: 12, startMin: 0, endHour: 18, endMin: 0, startTime: '12:00', endTime: '18:00' },
                    'evening': { startHour: 18, startMin: 0, endHour: 22, endMin: 0, startTime: '18:00', endTime: '22:00' },
                    'night': { startHour: 22, startMin: 0, endHour: 8, endMin: 0, startTime: '22:00', endTime: '08:00' }
                };
                return slots.map(slot => slotToTimes[slot] || {
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                });
            },

            async saveAvailability() {
                try {
                    const availability = { weekly: {} };
                    this.weeklySchedule.forEach(day => {
                        if (day.slots && day.slots.length > 0) {
                            availability.weekly[day.key] = day.slots.map(slot => {
                                if (typeof slot === 'object' && slot !== null) {
                                    if (slot.startTime && slot.endTime) {
                                        const [startHour, startMin] = slot.startTime.split(':').map(Number);
                                        const [endHour, endMin] = slot.endTime.split(':').map(Number);
                                        return {
                                            startTime: slot.startTime,
                                            endTime: slot.endTime,
                                            startHour: startHour + (startMin / 60),
                                            endHour: endHour + (endMin / 60)
                                        };
                                    }
                                    return {
                                        startHour: slot.startHour || 8,
                                        endHour: slot.endHour || 12
                                    };
                                }
                                return slot;
                            });
                        }
                    });

                    console.log('Saving availability:', availability);

                    const response = await fetch('/api/caregiver/availability', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ availability })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    console.log('Server response:', result);
                    this.availability = JSON.parse(JSON.stringify(availability));

                    this.weeklySchedule.forEach(day => {
                        if (availability.weekly[day.key]) {
                            day.slots = [...availability.weekly[day.key]];
                        }
                    });

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Disponibilidad guardada correctamente', type: 'success' }
                    }));
                } catch (error) {
                    console.error('Error saving availability:', error);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Hubo un error al guardar la disponibilidad: ' + error.message, type: 'error' }
                    }));
                }
            }
        }
    }
</script>
{% endblock %}
", "caregiver/availability.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/availability.html.twig");
    }
}
