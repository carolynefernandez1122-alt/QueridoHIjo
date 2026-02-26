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

/* family/schedule.html.twig */
class __TwigTemplate_1ee0d20511affc2d1ae2e96c90e3ffff extends Template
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
        return "family/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/schedule.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/schedule.html.twig"));

        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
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

        yield "Horarios Deseados - Familia";
        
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
        yield "<div x-data=\"familySchedule()\">
    <!-- Page Title -->
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">⏰ Horarios Deseados</h1>
        <p class=\"text-gray-600 mt-1\">Selecciona cuándo necesitas ayuda</p>
    </div>

    <!-- Selector de tipo de trabajo -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-6\">
        <h2 class=\"text-lg font-bold text-gray-900 mb-4\">¿Qué tipo de ayuda necesitas?</h2>
        <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-4\">
            <button @click=\"workType = 'hourly'\"
                    :class=\"workType === 'hourly' ? 'bg-blue-100 border-blue-500' : 'bg-white border-gray-300'\"
                    class=\"p-4 border-2 rounded-lg hover:border-blue-500 transition-all text-left\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0\">
                        <svg class=\"w-6 h-6 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div class=\"flex-1\">
                        <h3 class=\"font-semibold text-gray-900\">Por horas</h3>
                        <p class=\"text-xs text-gray-600 mt-1\">Horarios específicos durante la semana</p>
                    </div>
                </div>
            </button>

            <button @click=\"workType = 'live-in'\"
                    :class=\"workType === 'live-in' ? 'bg-purple-100 border-purple-500' : 'bg-white border-gray-300'\"
                    class=\"p-4 border-2 rounded-lg hover:border-purple-500 transition-all text-left\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center flex-shrink-0\">
                        <svg class=\"w-6 h-6 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z\"/>
                        </svg>
                    </div>
                    <div class=\"flex-1\">
                        <h3 class=\"font-semibold text-gray-900\">Trabajo interno 🏠</h3>
                        <p class=\"text-xs text-gray-600 mt-1\">Cuidador viviendo en casa 24/7</p>
                    </div>
                </div>
            </button>
        </div>
    </div>

    <!-- Mensaje para trabajo interno -->
    <div x-show=\"workType === 'live-in'\"
         x-transition:enter=\"transition ease-out duration-200\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         class=\"bg-purple-50 border border-purple-200 rounded-lg p-6\">
        <div class=\"flex gap-4\">
            <div class=\"flex-shrink-0\">
                <div class=\"w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center\">
                    <svg class=\"w-7 h-7 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z\"/>
                    </svg>
                </div>
            </div>
            <div class=\"flex-1\">
                <h3 class=\"text-lg font-bold text-purple-900 mb-2\">Trabajo Interno 24/7</h3>
                <p class=\"text-purple-800 mb-4\">
                    Para trabajo interno, el cuidador vivirá en tu hogar y estará disponible <strong>24 horas al día, 7 días a la semana</strong>.
                </p>
                <div class=\"bg-white rounded-lg p-4 border border-purple-200\">
                    <h4 class=\"font-semibold text-purple-900 mb-3\">✅ No necesitas definir horarios semanales</h4>
                    <ul class=\"space-y-2 text-sm text-purple-800\">
                        <li class=\"flex items-start gap-2\">
                            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            <span>Los <strong>días libres</strong> se acuerdan directamente en la propuesta al cuidador</span>
                        </li>
                        <li class=\"flex items-start gap-2\">
                            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            <span>La <strong>tarifa mensual</strong> es fija, no por horas</span>
                        </li>
                        <li class=\"flex items-start gap-2\">
                            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            <span>Incluye <strong>alojamiento y manutención</strong> según lo acordado</span>
                        </li>
                    </ul>
                </div>
                <div class=\"mt-4 flex gap-3\">
                    <a href=\"";
        // line 94
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
        yield "\"
                       class=\"inline-flex items-center gap-2 px-5 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium transition-colors\">
                        <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Buscar cuidadores internos
                    </a>
                    <button @click=\"workType = 'hourly'\"
                            class=\"inline-flex items-center gap-2 px-5 py-3 bg-white text-purple-700 border-2 border-purple-300 rounded-lg hover:bg-purple-50 font-medium transition-colors\">
                        Cambiar a trabajo por horas
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Selection Card (solo para trabajo por horas) -->
    <div x-show=\"workType === 'hourly'\"
         x-transition:enter=\"transition ease-out duration-200\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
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
                    <h3 class=\"text-lg font-semibold text-gray-900\">¿Qué días necesitas ayuda?</h3>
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

                <button @click=\"quickSelectStep = 2\"
                        :disabled=\"quickDays.length === 0\"
                        class=\"w-full mt-6 px-6 py-4 bg-primary-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-primary-700 transition-colors\">
                    Siguiente →
                </button>
            </div>
        </div>

        <!-- Step 2: Planning Type Selection -->
        <div x-show=\"quickSelectStep === 2\" class=\"space-y-4\">
            <div class=\"flex items-center gap-2 mb-4\">
                <button @click=\"quickSelectStep = 1\" class=\"text-gray-500 hover:text-gray-700\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                    </svg>
                </button>
                <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">2</div>
                <h3 class=\"text-lg font-semibold text-gray-900\">¿Tipo de planning?</h3>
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
                                    <span class=\"text-sm font-semibold text-gray-700\">Créneau <span x-text=\"slotIndex + 1\"></span></span>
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
                            + Añadir créneau
                        </button>
                    </div>

                    <button @click=\"applySameTimeSelection()\"
                            :disabled=\"!isValidSameTimeSlots()\"
                            class=\"w-full mt-6 px-6 py-4 bg-green-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-green-700 transition-colors\">
                        ✓ Aplicar horarios
                    </button>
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
                                            <span class=\"text-sm font-semibold text-gray-700\">Créneau <span x-text=\"slotIndex + 1\"></span></span>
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
                                    + Añadir créneau
                                </button>
                            </div>

                            <div class=\"flex gap-3 mt-6\">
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
                                        ✓ Aplicar horarios
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    function familySchedule() {
        return {
            workType: 'hourly', // 'hourly' o 'live-in'
            desiredSchedule: ";
        // line 474
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 474, $this->source); })()), "desiredSchedule", [], "any", false, false, false, 474));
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
                // Find the day in weeklySchedule
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                if (day && day.slots && day.slots.length > slotIndex) {
                    // Remove the slot
                    day.slots.splice(slotIndex, 1);

                    // Save to backend
                    this.saveDesiredSchedule();

                    // Show success message
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Horario eliminado correctamente',
                            type: 'success'
                        }
                    }));
                }
            },

            slotsOverlap(slot1, slot2) {
                // Check if two time slots overlap
                // slot1: {startTime: \"08:00\", endTime: \"12:00\"}
                // slot2: {startTime: \"10:00\", endTime: \"14:00\"}
                if (!slot1 || !slot2 || !slot1.startTime || !slot1.endTime || !slot2.startTime || !slot2.endTime) {
                    return false;
                }

                // Convert time strings to minutes for easier comparison
                const timeToMinutes = (timeStr) => {
                    const [hours, minutes] = timeStr.split(':').map(Number);
                    return hours * 60 + minutes;
                };

                const start1 = timeToMinutes(slot1.startTime);
                const end1 = timeToMinutes(slot1.endTime);
                const start2 = timeToMinutes(slot2.startTime);
                const end2 = timeToMinutes(slot2.endTime);

                // Handle overnight slots (e.g., 22:00 - 08:00)
                const isOvernight1 = end1 < start1;
                const isOvernight2 = end2 < start2;

                if (isOvernight1 && isOvernight2) {
                    // Both overnight - they always overlap
                    return true;
                }

                if (isOvernight1) {
                    // slot1 is overnight: (22:00-08:00), slot2 is normal
                    // Overlap if slot2 starts before slot1 ends OR slot2 ends after slot1 starts
                    return start2 < end1 || end2 > start1;
                }

                if (isOvernight2) {
                    // slot2 is overnight, slot1 is normal
                    return start1 < end2 || end1 > start2;
                }

                // Normal case: both slots are within the same day
                // Overlap if: start1 < end2 AND start2 < end1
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
                // Load existing desired schedule
                if (this.desiredSchedule && this.desiredSchedule.weekly) {
                    this.weeklySchedule.forEach(day => {
                        if (this.desiredSchedule.weekly[day.key]) {
                            // Support both old format (slot names) and new format (hour objects)
                            const slots = this.desiredSchedule.weekly[day.key];
                            if (Array.isArray(slots) && slots.length > 0) {
                                // Filter out any null/undefined values
                                const validSlots = slots.filter(s => s !== null && s !== undefined);
                                if (validSlots.length > 0) {
                                    // Check if first slot is a string (old format) or object (new format)
                                    if (typeof validSlots[0] === 'string') {
                                        // Old format: convert slot names to hour objects
                                        day.slots = this.convertOldSlotsToHours(validSlots);
                                    } else {
                                        // New format: hour objects - convert to time strings
                                        day.slots = validSlots.map(s => this.convertSlotToTimeFormat(s));
                                    }
                                    // Sort slots by start time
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

                    // If there's a schedule, show completed view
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
                    // Si tous sont sélectionnés, tout désélectionner
                    this.quickDays = [];
                } else {
                    // Sinon, tout sélectionner
                    this.quickDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                }
            },

            applySameTimeSelection() {
                // Apply exact time slots to selected days WITHOUT resetting other days
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        // Add new time slots to existing ones
                        const newSlots = this.sameTimeSlots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        // Check for overlaps with existing slots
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

                        // Append to existing slots and sort by start time
                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveDesiredSchedule();
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
            },

            applyDifferentTimeSelection() {
                // Apply exact time slots to selected days WITHOUT resetting other days
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        const schedule = this.daySchedules[day.key];
                        // Add new time slots to existing ones
                        const newSlots = schedule.slots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        // Check for overlaps with existing slots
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

                        // Append to existing slots and sort by start time
                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveDesiredSchedule();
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
                // Update startTime or endTime based on hour and minute selects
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

            hoursToSlots(startHour, endHour) {
                const slots = [];
                if (startHour < 12 && endHour > 0) slots.push('morning');
                if (startHour < 18 && endHour > 12) slots.push('afternoon');
                if (startHour < 22 && endHour > 18) slots.push('evening');
                if ((startHour >= 22 || startHour < 8) || (endHour > 22 || endHour <= 8)) slots.push('night');
                return slots;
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

            formatTimeSlot(slot) {
                if (!slot) return '';

                // Handle new format with startTime and endTime (HH:MM strings)
                if (typeof slot === 'object' && slot !== null && slot.startTime !== undefined && slot.endTime !== undefined) {
                    return `\${slot.startTime} - \${slot.endTime}`;
                }

                // Handle old object format with startHour and endHour (numbers)
                if (typeof slot === 'object' && slot !== null && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return `\${slot.startHour}h - \${slot.endHour}h`;
                }

                // Handle string format (very old)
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
                // Convert old formats to new format with selects
                if (slot.startTime && slot.endTime && slot.startHour !== undefined) {
                    // Already in complete new format
                    return { ...slot };
                }
                if (slot.startTime && slot.endTime) {
                    // Has time strings, parse them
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
                    // Convert from hour numbers to complete format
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
                // Fallback
                return {
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                };
            },

            convertOldSlotsToHours(slots) {
                // Convert old slot names to new complete format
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

            async saveDesiredSchedule() {
                try {
                    const desiredSchedule = { weekly: {} };
                    this.weeklySchedule.forEach(day => {
                        if (day.slots && day.slots.length > 0) {
                            // Create a deep copy and convert time strings to API format
                            desiredSchedule.weekly[day.key] = day.slots.map(slot => {
                                if (typeof slot === 'object' && slot !== null) {
                                    // Convert HH:MM format to numbers for API
                                    if (slot.startTime && slot.endTime) {
                                        const [startHour, startMin] = slot.startTime.split(':').map(Number);
                                        const [endHour, endMin] = slot.endTime.split(':').map(Number);
                                        return {
                                            startTime: slot.startTime,
                                            endTime: slot.endTime,
                                            // Keep old format for backwards compatibility
                                            startHour: startHour + (startMin / 60),
                                            endHour: endHour + (endMin / 60)
                                        };
                                    }
                                    // Fallback for old format
                                    return {
                                        startHour: slot.startHour || 8,
                                        endHour: slot.endHour || 12
                                    };
                                }
                                return slot;
                            });
                        }
                    });

                    console.log('Saving schedule:', desiredSchedule);

                    const response = await fetch('/api/family/desired-schedule', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ desiredSchedule })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    console.log('Server response:', result);
                    this.desiredSchedule = JSON.parse(JSON.stringify(desiredSchedule));

                    // Forcer le rafraîchissement de la vue
                    this.weeklySchedule.forEach(day => {
                        if (desiredSchedule.weekly[day.key]) {
                            day.slots = [...desiredSchedule.weekly[day.key]];
                        }
                    });

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Horarios guardados correctamente', type: 'success' }
                    }));
                } catch (error) {
                    console.error('Error saving desired schedule:', error);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Hubo un error al guardar los horarios: ' + error.message, type: 'error' }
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
        return "family/schedule.html.twig";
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
        return array (  573 => 474,  190 => 94,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% block title %}Horarios Deseados - Familia{% endblock %}

{% block content %}
<div x-data=\"familySchedule()\">
    <!-- Page Title -->
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">⏰ Horarios Deseados</h1>
        <p class=\"text-gray-600 mt-1\">Selecciona cuándo necesitas ayuda</p>
    </div>

    <!-- Selector de tipo de trabajo -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-6\">
        <h2 class=\"text-lg font-bold text-gray-900 mb-4\">¿Qué tipo de ayuda necesitas?</h2>
        <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-4\">
            <button @click=\"workType = 'hourly'\"
                    :class=\"workType === 'hourly' ? 'bg-blue-100 border-blue-500' : 'bg-white border-gray-300'\"
                    class=\"p-4 border-2 rounded-lg hover:border-blue-500 transition-all text-left\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0\">
                        <svg class=\"w-6 h-6 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div class=\"flex-1\">
                        <h3 class=\"font-semibold text-gray-900\">Por horas</h3>
                        <p class=\"text-xs text-gray-600 mt-1\">Horarios específicos durante la semana</p>
                    </div>
                </div>
            </button>

            <button @click=\"workType = 'live-in'\"
                    :class=\"workType === 'live-in' ? 'bg-purple-100 border-purple-500' : 'bg-white border-gray-300'\"
                    class=\"p-4 border-2 rounded-lg hover:border-purple-500 transition-all text-left\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center flex-shrink-0\">
                        <svg class=\"w-6 h-6 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z\"/>
                        </svg>
                    </div>
                    <div class=\"flex-1\">
                        <h3 class=\"font-semibold text-gray-900\">Trabajo interno 🏠</h3>
                        <p class=\"text-xs text-gray-600 mt-1\">Cuidador viviendo en casa 24/7</p>
                    </div>
                </div>
            </button>
        </div>
    </div>

    <!-- Mensaje para trabajo interno -->
    <div x-show=\"workType === 'live-in'\"
         x-transition:enter=\"transition ease-out duration-200\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         class=\"bg-purple-50 border border-purple-200 rounded-lg p-6\">
        <div class=\"flex gap-4\">
            <div class=\"flex-shrink-0\">
                <div class=\"w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center\">
                    <svg class=\"w-7 h-7 text-white\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z\"/>
                    </svg>
                </div>
            </div>
            <div class=\"flex-1\">
                <h3 class=\"text-lg font-bold text-purple-900 mb-2\">Trabajo Interno 24/7</h3>
                <p class=\"text-purple-800 mb-4\">
                    Para trabajo interno, el cuidador vivirá en tu hogar y estará disponible <strong>24 horas al día, 7 días a la semana</strong>.
                </p>
                <div class=\"bg-white rounded-lg p-4 border border-purple-200\">
                    <h4 class=\"font-semibold text-purple-900 mb-3\">✅ No necesitas definir horarios semanales</h4>
                    <ul class=\"space-y-2 text-sm text-purple-800\">
                        <li class=\"flex items-start gap-2\">
                            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            <span>Los <strong>días libres</strong> se acuerdan directamente en la propuesta al cuidador</span>
                        </li>
                        <li class=\"flex items-start gap-2\">
                            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            <span>La <strong>tarifa mensual</strong> es fija, no por horas</span>
                        </li>
                        <li class=\"flex items-start gap-2\">
                            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            <span>Incluye <strong>alojamiento y manutención</strong> según lo acordado</span>
                        </li>
                    </ul>
                </div>
                <div class=\"mt-4 flex gap-3\">
                    <a href=\"{{ path('app_family_dashboard') }}\"
                       class=\"inline-flex items-center gap-2 px-5 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium transition-colors\">
                        <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Buscar cuidadores internos
                    </a>
                    <button @click=\"workType = 'hourly'\"
                            class=\"inline-flex items-center gap-2 px-5 py-3 bg-white text-purple-700 border-2 border-purple-300 rounded-lg hover:bg-purple-50 font-medium transition-colors\">
                        Cambiar a trabajo por horas
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Selection Card (solo para trabajo por horas) -->
    <div x-show=\"workType === 'hourly'\"
         x-transition:enter=\"transition ease-out duration-200\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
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
                    <h3 class=\"text-lg font-semibold text-gray-900\">¿Qué días necesitas ayuda?</h3>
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

                <button @click=\"quickSelectStep = 2\"
                        :disabled=\"quickDays.length === 0\"
                        class=\"w-full mt-6 px-6 py-4 bg-primary-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-primary-700 transition-colors\">
                    Siguiente →
                </button>
            </div>
        </div>

        <!-- Step 2: Planning Type Selection -->
        <div x-show=\"quickSelectStep === 2\" class=\"space-y-4\">
            <div class=\"flex items-center gap-2 mb-4\">
                <button @click=\"quickSelectStep = 1\" class=\"text-gray-500 hover:text-gray-700\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"/>
                    </svg>
                </button>
                <div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-primary-600 text-white font-bold\">2</div>
                <h3 class=\"text-lg font-semibold text-gray-900\">¿Tipo de planning?</h3>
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
                                    <span class=\"text-sm font-semibold text-gray-700\">Créneau <span x-text=\"slotIndex + 1\"></span></span>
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
                            + Añadir créneau
                        </button>
                    </div>

                    <button @click=\"applySameTimeSelection()\"
                            :disabled=\"!isValidSameTimeSlots()\"
                            class=\"w-full mt-6 px-6 py-4 bg-green-600 text-white rounded-xl font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-green-700 transition-colors\">
                        ✓ Aplicar horarios
                    </button>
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
                                            <span class=\"text-sm font-semibold text-gray-700\">Créneau <span x-text=\"slotIndex + 1\"></span></span>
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
                                    + Añadir créneau
                                </button>
                            </div>

                            <div class=\"flex gap-3 mt-6\">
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
                                        ✓ Aplicar horarios
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    function familySchedule() {
        return {
            workType: 'hourly', // 'hourly' o 'live-in'
            desiredSchedule: {{ family.desiredSchedule|json_encode|raw }} || {},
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
                // Find the day in weeklySchedule
                const day = this.weeklySchedule.find(d => d.key === dayKey);
                if (day && day.slots && day.slots.length > slotIndex) {
                    // Remove the slot
                    day.slots.splice(slotIndex, 1);

                    // Save to backend
                    this.saveDesiredSchedule();

                    // Show success message
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Horario eliminado correctamente',
                            type: 'success'
                        }
                    }));
                }
            },

            slotsOverlap(slot1, slot2) {
                // Check if two time slots overlap
                // slot1: {startTime: \"08:00\", endTime: \"12:00\"}
                // slot2: {startTime: \"10:00\", endTime: \"14:00\"}
                if (!slot1 || !slot2 || !slot1.startTime || !slot1.endTime || !slot2.startTime || !slot2.endTime) {
                    return false;
                }

                // Convert time strings to minutes for easier comparison
                const timeToMinutes = (timeStr) => {
                    const [hours, minutes] = timeStr.split(':').map(Number);
                    return hours * 60 + minutes;
                };

                const start1 = timeToMinutes(slot1.startTime);
                const end1 = timeToMinutes(slot1.endTime);
                const start2 = timeToMinutes(slot2.startTime);
                const end2 = timeToMinutes(slot2.endTime);

                // Handle overnight slots (e.g., 22:00 - 08:00)
                const isOvernight1 = end1 < start1;
                const isOvernight2 = end2 < start2;

                if (isOvernight1 && isOvernight2) {
                    // Both overnight - they always overlap
                    return true;
                }

                if (isOvernight1) {
                    // slot1 is overnight: (22:00-08:00), slot2 is normal
                    // Overlap if slot2 starts before slot1 ends OR slot2 ends after slot1 starts
                    return start2 < end1 || end2 > start1;
                }

                if (isOvernight2) {
                    // slot2 is overnight, slot1 is normal
                    return start1 < end2 || end1 > start2;
                }

                // Normal case: both slots are within the same day
                // Overlap if: start1 < end2 AND start2 < end1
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
                // Load existing desired schedule
                if (this.desiredSchedule && this.desiredSchedule.weekly) {
                    this.weeklySchedule.forEach(day => {
                        if (this.desiredSchedule.weekly[day.key]) {
                            // Support both old format (slot names) and new format (hour objects)
                            const slots = this.desiredSchedule.weekly[day.key];
                            if (Array.isArray(slots) && slots.length > 0) {
                                // Filter out any null/undefined values
                                const validSlots = slots.filter(s => s !== null && s !== undefined);
                                if (validSlots.length > 0) {
                                    // Check if first slot is a string (old format) or object (new format)
                                    if (typeof validSlots[0] === 'string') {
                                        // Old format: convert slot names to hour objects
                                        day.slots = this.convertOldSlotsToHours(validSlots);
                                    } else {
                                        // New format: hour objects - convert to time strings
                                        day.slots = validSlots.map(s => this.convertSlotToTimeFormat(s));
                                    }
                                    // Sort slots by start time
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

                    // If there's a schedule, show completed view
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
                    // Si tous sont sélectionnés, tout désélectionner
                    this.quickDays = [];
                } else {
                    // Sinon, tout sélectionner
                    this.quickDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                }
            },

            applySameTimeSelection() {
                // Apply exact time slots to selected days WITHOUT resetting other days
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        // Add new time slots to existing ones
                        const newSlots = this.sameTimeSlots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        // Check for overlaps with existing slots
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

                        // Append to existing slots and sort by start time
                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveDesiredSchedule();
                this.quickSelectStep = 0;
                this.quickDays = [];
                this.planningType = null;
            },

            applyDifferentTimeSelection() {
                // Apply exact time slots to selected days WITHOUT resetting other days
                this.weeklySchedule.forEach(day => {
                    if (this.quickDays.includes(day.key)) {
                        const schedule = this.daySchedules[day.key];
                        // Add new time slots to existing ones
                        const newSlots = schedule.slots.map(slot => ({
                            startTime: slot.startTime,
                            endTime: slot.endTime
                        }));

                        // Check for overlaps with existing slots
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

                        // Append to existing slots and sort by start time
                        day.slots = [...day.slots, ...newSlots].sort((a, b) =>
                            a.startTime.localeCompare(b.startTime)
                        );
                    }
                });
                this.saveDesiredSchedule();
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
                // Update startTime or endTime based on hour and minute selects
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

            hoursToSlots(startHour, endHour) {
                const slots = [];
                if (startHour < 12 && endHour > 0) slots.push('morning');
                if (startHour < 18 && endHour > 12) slots.push('afternoon');
                if (startHour < 22 && endHour > 18) slots.push('evening');
                if ((startHour >= 22 || startHour < 8) || (endHour > 22 || endHour <= 8)) slots.push('night');
                return slots;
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

            formatTimeSlot(slot) {
                if (!slot) return '';

                // Handle new format with startTime and endTime (HH:MM strings)
                if (typeof slot === 'object' && slot !== null && slot.startTime !== undefined && slot.endTime !== undefined) {
                    return `\${slot.startTime} - \${slot.endTime}`;
                }

                // Handle old object format with startHour and endHour (numbers)
                if (typeof slot === 'object' && slot !== null && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return `\${slot.startHour}h - \${slot.endHour}h`;
                }

                // Handle string format (very old)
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
                // Convert old formats to new format with selects
                if (slot.startTime && slot.endTime && slot.startHour !== undefined) {
                    // Already in complete new format
                    return { ...slot };
                }
                if (slot.startTime && slot.endTime) {
                    // Has time strings, parse them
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
                    // Convert from hour numbers to complete format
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
                // Fallback
                return {
                    startHour: 8, startMin: 0, endHour: 12, endMin: 0,
                    startTime: '08:00', endTime: '12:00'
                };
            },

            convertOldSlotsToHours(slots) {
                // Convert old slot names to new complete format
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

            async saveDesiredSchedule() {
                try {
                    const desiredSchedule = { weekly: {} };
                    this.weeklySchedule.forEach(day => {
                        if (day.slots && day.slots.length > 0) {
                            // Create a deep copy and convert time strings to API format
                            desiredSchedule.weekly[day.key] = day.slots.map(slot => {
                                if (typeof slot === 'object' && slot !== null) {
                                    // Convert HH:MM format to numbers for API
                                    if (slot.startTime && slot.endTime) {
                                        const [startHour, startMin] = slot.startTime.split(':').map(Number);
                                        const [endHour, endMin] = slot.endTime.split(':').map(Number);
                                        return {
                                            startTime: slot.startTime,
                                            endTime: slot.endTime,
                                            // Keep old format for backwards compatibility
                                            startHour: startHour + (startMin / 60),
                                            endHour: endHour + (endMin / 60)
                                        };
                                    }
                                    // Fallback for old format
                                    return {
                                        startHour: slot.startHour || 8,
                                        endHour: slot.endHour || 12
                                    };
                                }
                                return slot;
                            });
                        }
                    });

                    console.log('Saving schedule:', desiredSchedule);

                    const response = await fetch('/api/family/desired-schedule', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ desiredSchedule })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    console.log('Server response:', result);
                    this.desiredSchedule = JSON.parse(JSON.stringify(desiredSchedule));

                    // Forcer le rafraîchissement de la vue
                    this.weeklySchedule.forEach(day => {
                        if (desiredSchedule.weekly[day.key]) {
                            day.slots = [...desiredSchedule.weekly[day.key]];
                        }
                    });

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Horarios guardados correctamente', type: 'success' }
                    }));
                } catch (error) {
                    console.error('Error saving desired schedule:', error);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Hubo un error al guardar los horarios: ' + error.message, type: 'error' }
                    }));
                }
            }
        }
    }
</script>
{% endblock %}
", "family/schedule.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/schedule.html.twig");
    }
}
