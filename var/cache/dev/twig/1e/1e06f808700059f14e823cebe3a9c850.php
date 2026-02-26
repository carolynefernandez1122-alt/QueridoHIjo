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

/* caregiver/bookings.html.twig */
class __TwigTemplate_be693ae24d80db5d58daf1f829a7583f extends Template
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
            'page_scripts' => [$this, 'block_page_scripts'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/bookings.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/bookings.html.twig"));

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
        yield "<div x-data=\"bookingsData()\">
    <!-- Modal de confirmación para aceptar -->
    <div x-show=\"showAcceptModal\"
         x-cloak
         @click.self=\"showAcceptModal = false\"
         @keydown.escape.window=\"showAcceptModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-green-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✓ Confirmar Aceptación</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Estás seguro de que quieres aceptar esta propuesta?</p>
                <p class=\"text-sm text-gray-600 bg-green-50 border border-green-200 rounded p-3\">
                    Al aceptar, se confirmará el planning semanal y la familia será notificada.
                </p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showAcceptModal = false\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmAcceptProposal()\"
                        class=\"px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700\">
                    ✓ Sí, aceptar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación para rechazar -->
    <div x-show=\"showRejectModal\"
         x-cloak
         @click.self=\"showRejectModal = false\"
         @keydown.escape.window=\"showRejectModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✗ Confirmar Rechazo</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Por qué rechazas esta propuesta?</p>
                <textarea x-model=\"rejectReason\"
                          rows=\"3\"
                          placeholder=\"Motivo del rechazo (opcional)\"
                          class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500\"></textarea>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showRejectModal = false\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmRejectProposal()\"
                        class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                    ✗ Sí, rechazar
                </button>
            </div>
        </div>
    </div>

    <div class=\"mb-4 sm:mb-6\">
        <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">📋 Mis Reservas</h1>
        <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Propuestas pendientes y plannings confirmados</p>
    </div>

<!-- Propuestas pendientes -->
";
        // line 72
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["pendingProposals"]) || array_key_exists("pendingProposals", $context) ? $context["pendingProposals"] : (function () { throw new RuntimeError('Variable "pendingProposals" does not exist.', 72, $this->source); })())) > 0)) {
            // line 73
            yield "<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6\">
    <div class=\"flex items-center justify-between mb-3 sm:mb-4\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">📬 Propuestas de Trabajo Pendientes</h2>
        <span class=\"px-2 sm:px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full\">";
            // line 76
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["pendingProposals"]) || array_key_exists("pendingProposals", $context) ? $context["pendingProposals"] : (function () { throw new RuntimeError('Variable "pendingProposals" does not exist.', 76, $this->source); })())), "html", null, true);
            yield "</span>
    </div>
    <div class=\"space-y-3 sm:space-y-4\">
        ";
            // line 79
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["pendingProposals"]) || array_key_exists("pendingProposals", $context) ? $context["pendingProposals"] : (function () { throw new RuntimeError('Variable "pendingProposals" does not exist.', 79, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["workSchedule"]) {
                // line 80
                yield "        ";
                $context["family"] = CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "family", [], "any", false, false, false, 80);
                // line 81
                yield "        <div class=\"border-l-4 border-yellow-500 pl-3 sm:pl-4 py-3 sm:py-4 bg-yellow-50 rounded-lg\">
            <div class=\"flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-0 mb-3\">
                <div class=\"flex-1\">
                    <div class=\"font-bold text-gray-900 text-base sm:text-lg\">";
                // line 84
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 84, $this->source); })()), "firstName", [], "any", false, false, false, 84), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 84, $this->source); })()), "lastName", [], "any", false, false, false, 84), "html", null, true);
                yield "</div>
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">📍</span> ";
                // line 86
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 86, $this->source); })()), "address", [], "any", false, false, false, 86), "html", null, true);
                yield ", ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 86, $this->source); })()), "city", [], "any", false, false, false, 86), "html", null, true);
                yield "
                    </div>
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">🗓️ Fecha inicio:</span> ";
                // line 89
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "startDate", [], "any", false, false, false, 89), "d/m/Y"), "html", null, true);
                yield "
                    </div>
                    ";
                // line 91
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "familyMessage", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 92
                    yield "                    <div class=\"text-xs sm:text-sm text-gray-600 mt-2 italic\">
                        <span class=\"font-medium\">📝 Mensaje:</span> ";
                    // line 93
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "familyMessage", [], "any", false, false, false, 93), "html", null, true);
                    yield "
                    </div>
                    ";
                }
                // line 96
                yield "                </div>
                <span class=\"px-2 sm:px-3 py-1 bg-yellow-600 text-white text-xs rounded-full font-medium self-start sm:self-auto\">Pendiente</span>
            </div>

            <!-- Detalles según tipo de trabajo -->
            <div class=\"mt-3 bg-white rounded-lg p-3 border border-yellow-200\">
                ";
                // line 102
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "workMode", [], "any", false, false, false, 102) == "live-in")) {
                    // line 103
                    yield "                    ";
                    // line 104
                    yield "                    <div class=\"text-xs sm:text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2\">
                        <span class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-bold\">🏠 Trabajo Interno</span>
                        <span class=\"text-gray-500 font-normal\">Servicio 24/7 con alojamiento</span>
                    </div>
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3\">
                        <div class=\"bg-blue-50 rounded p-3 border border-blue-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">💰 Tarifa Mensual</div>
                            <div class=\"text-lg font-bold text-gray-900\">";
                    // line 111
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "agreedRate", [], "any", false, false, false, 111), "html", null, true);
                    yield "€/mes</div>
                        </div>
                        <div class=\"bg-green-50 rounded p-3 border border-green-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">📅 Días Libres</div>
                            <div class=\"text-sm font-bold text-gray-900\">";
                    // line 115
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "daysOff", [], "any", false, false, false, 115), "html", null, true);
                    yield "</div>
                        </div>
                    </div>
                    ";
                    // line 118
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 118)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 119
                        yield "                    <div class=\"mt-3 bg-purple-50 rounded p-3 border border-purple-200\">
                        <div class=\"text-xs font-semibold text-gray-700 mb-2\">🏡 Alojamiento Incluido:</div>
                        <div class=\"grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs\">
                            <div class=\"flex items-center gap-1\">
                                ";
                        // line 123
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 123), "privateRoom", [], "any", false, false, false, 123)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 124
                            yield "                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Habitación privada</span>
                                ";
                        } else {
                            // line 127
                            yield "                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Habitación privada</span>
                                ";
                        }
                        // line 130
                        yield "                            </div>
                            <div class=\"flex items-center gap-1\">
                                ";
                        // line 132
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 132), "privateBathroom", [], "any", false, false, false, 132)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 133
                            yield "                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Baño privado</span>
                                ";
                        } else {
                            // line 136
                            yield "                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Baño privado</span>
                                ";
                        }
                        // line 139
                        yield "                            </div>
                            <div class=\"flex items-center gap-1\">
                                ";
                        // line 141
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 141), "mealsIncluded", [], "any", false, false, false, 141)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 142
                            yield "                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Comidas incluidas</span>
                                ";
                        } else {
                            // line 145
                            yield "                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Comidas incluidas</span>
                                ";
                        }
                        // line 148
                        yield "                            </div>
                        </div>
                    </div>
                    ";
                    }
                    // line 152
                    yield "                ";
                } else {
                    // line 153
                    yield "                    ";
                    // line 154
                    yield "                    <div class=\"text-xs sm:text-sm font-semibold text-gray-700 mb-2\">⏰ Horarios propuestos por la familia:</div>
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2\">
                        ";
                    // line 156
                    $context["daysLabels"] = ["monday" => "Lunes", "tuesday" => "Martes", "wednesday" => "Miércoles", "thursday" => "Jueves", "friday" => "Viernes", "saturday" => "Sábado", "sunday" => "Domingo"];
                    // line 165
                    yield "                        ";
                    $context["slotLabels"] = ["morning" => "Mañana", "afternoon" => "Tarde", "evening" => "Noche", "night" => "Madrugada"];
                    // line 171
                    yield "                        ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "schedule", [], "any", false, true, false, 171), "weekly", [], "any", true, true, false, 171)) {
                        // line 172
                        yield "                            ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "schedule", [], "any", false, false, false, 172), "weekly", [], "any", false, false, false, 172));
                        foreach ($context['_seq'] as $context["day"] => $context["slots"]) {
                            // line 173
                            yield "                                ";
                            if ((is_iterable($context["slots"]) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["slots"]) > 0))) {
                                // line 174
                                yield "                                <div class=\"bg-blue-50 rounded p-2 border border-blue-200\">
                                    <div class=\"font-semibold text-xs sm:text-sm text-gray-700\">";
                                // line 175
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["daysLabels"]) || array_key_exists("daysLabels", $context) ? $context["daysLabels"] : (function () { throw new RuntimeError('Variable "daysLabels" does not exist.', 175, $this->source); })()), $context["day"], [], "array", false, false, false, 175), "html", null, true);
                                yield "</div>
                                    <div class=\"text-[10px] sm:text-xs text-gray-600 mt-1\">
                                        ";
                                // line 177
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable($context["slots"]);
                                foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                                    // line 178
                                    yield "                                            ";
                                    if ((is_iterable($context["slot"]) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", true, true, false, 178))) {
                                        // line 179
                                        yield "                                                <div class=\"mt-0.5 flex items-center gap-1\">
                                                    <svg class=\"w-3 h-3 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                                    </svg>
                                                    <span class=\"font-medium\">";
                                        // line 183
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 183), "html", null, true);
                                        yield " - ";
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 183), "html", null, true);
                                        yield "</span>
                                                </div>
                                            ";
                                    } else {
                                        // line 186
                                        yield "                                                <div class=\"mt-0.5\">";
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["slotLabels"]) || array_key_exists("slotLabels", $context) ? $context["slotLabels"] : (function () { throw new RuntimeError('Variable "slotLabels" does not exist.', 186, $this->source); })()), $context["slot"], [], "array", false, false, false, 186), "html", null, true);
                                        yield "</div>
                                            ";
                                    }
                                    // line 188
                                    yield "                                        ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent) + $_parent;
                                // line 189
                                yield "                                    </div>
                                </div>
                                ";
                            }
                            // line 192
                            yield "                            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['day'], $context['slots'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 193
                        yield "                        ";
                    }
                    // line 194
                    yield "                    </div>
                ";
                }
                // line 196
                yield "            </div>

            <!-- Botones de acción -->
            <div class=\"mt-3 flex flex-col sm:flex-row gap-2\">
                <button @click=\"acceptProposal(";
                // line 200
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "id", [], "any", false, false, false, 200), "html", null, true);
                yield ")\"
                        class=\"flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors\">
                    ✓ Aceptar propuesta
                </button>
                <a href=\"";
                // line 204
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_messages", ["familyId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "family", [], "any", false, false, false, 204), "id", [], "any", false, false, false, 204)]), "html", null, true);
                yield "\"
                   class=\"flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors text-center\">
                    💬 Enviar mensaje
                </a>
                <button @click=\"rejectProposal(";
                // line 208
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "id", [], "any", false, false, false, 208), "html", null, true);
                yield ")\"
                        class=\"flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors\">
                    ✗ Rechazar
                </button>
            </div>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['workSchedule'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 215
            yield "    </div>
</div>
";
        } else {
            // line 218
            yield "<div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 sm:p-6 mb-4 sm:mb-6\">
    <div class=\"flex gap-3\">
        <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
            <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
        </svg>
        <div class=\"flex-1\">
            <p class=\"text-sm text-blue-800 font-medium\">No tienes propuestas pendientes</p>
            <p class=\"text-sm text-blue-700 mt-1\">Las familias te enviarán propuestas de trabajo basadas en tu disponibilidad</p>
        </div>
    </div>
</div>
";
        }
        // line 230
        yield "
<!-- Plannings semanales confirmados -->
";
        // line 232
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 232, $this->source); })())) > 0)) {
            // line 233
            yield "<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6\">
    <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">📅 Plannings Semanales Confirmados</h2>
    <div class=\"space-y-3 sm:space-y-4\">
        ";
            // line 236
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 236, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["workSchedule"]) {
                // line 237
                yield "        ";
                $context["family"] = CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "family", [], "any", false, false, false, 237);
                // line 238
                yield "        <div class=\"border-l-4 border-primary-500 pl-3 sm:pl-4 py-3 sm:py-4 bg-primary-50 rounded-lg\">
            <div class=\"flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-0 mb-3\">
                <div class=\"flex-1\">
                    <div class=\"font-bold text-gray-900 text-base sm:text-lg\">";
                // line 241
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 241, $this->source); })()), "firstName", [], "any", false, false, false, 241), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 241, $this->source); })()), "lastName", [], "any", false, false, false, 241), "html", null, true);
                yield "</div>
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">📍</span> ";
                // line 243
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 243, $this->source); })()), "address", [], "any", false, false, false, 243), "html", null, true);
                yield ", ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 243, $this->source); })()), "city", [], "any", false, false, false, 243), "html", null, true);
                yield "
                    </div>
                    ";
                // line 245
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "startDate", [], "any", false, false, false, 245)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 246
                    yield "                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">🗓️ Inicio:</span> ";
                    // line 247
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "startDate", [], "any", false, false, false, 247), "d/m/Y"), "html", null, true);
                    yield "
                    </div>
                    ";
                }
                // line 250
                yield "                </div>
                <span class=\"px-2 sm:px-3 py-1 bg-green-600 text-white text-xs rounded-full font-medium self-start sm:self-auto\">Confirmado</span>
            </div>

            <!-- Detalles según tipo de trabajo -->
            <div class=\"mt-3\">
                ";
                // line 256
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "workMode", [], "any", false, false, false, 256) == "live-in")) {
                    // line 257
                    yield "                    ";
                    // line 258
                    yield "                    <div class=\"text-xs sm:text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2\">
                        <span class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-bold\">🏠 Trabajo Interno</span>
                        <span class=\"text-gray-500 font-normal\">Servicio 24/7 con alojamiento</span>
                    </div>
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3\">
                        <div class=\"bg-blue-50 rounded p-3 border border-blue-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">💰 Tarifa Mensual</div>
                            <div class=\"text-lg font-bold text-gray-900\">";
                    // line 265
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "agreedRate", [], "any", false, false, false, 265), "html", null, true);
                    yield "€/mes</div>
                        </div>
                        <div class=\"bg-green-50 rounded p-3 border border-green-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">📅 Días Libres</div>
                            <div class=\"text-sm font-bold text-gray-900\">";
                    // line 269
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "daysOff", [], "any", false, false, false, 269), "html", null, true);
                    yield "</div>
                        </div>
                    </div>
                    ";
                    // line 272
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 272)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 273
                        yield "                    <div class=\"mt-3 bg-purple-50 rounded p-3 border border-purple-200\">
                        <div class=\"text-xs font-semibold text-gray-700 mb-2\">🏡 Alojamiento Incluido:</div>
                        <div class=\"grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs\">
                            <div class=\"flex items-center gap-1\">
                                ";
                        // line 277
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 277), "privateRoom", [], "any", false, false, false, 277)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 278
                            yield "                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Habitación privada</span>
                                ";
                        } else {
                            // line 281
                            yield "                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Habitación privada</span>
                                ";
                        }
                        // line 284
                        yield "                            </div>
                            <div class=\"flex items-center gap-1\">
                                ";
                        // line 286
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 286), "privateBathroom", [], "any", false, false, false, 286)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 287
                            yield "                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Baño privado</span>
                                ";
                        } else {
                            // line 290
                            yield "                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Baño privado</span>
                                ";
                        }
                        // line 293
                        yield "                            </div>
                            <div class=\"flex items-center gap-1\">
                                ";
                        // line 295
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "accommodationDetails", [], "any", false, false, false, 295), "mealsIncluded", [], "any", false, false, false, 295)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 296
                            yield "                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Comidas incluidas</span>
                                ";
                        } else {
                            // line 299
                            yield "                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Comidas incluidas</span>
                                ";
                        }
                        // line 302
                        yield "                            </div>
                        </div>
                    </div>
                    ";
                    }
                    // line 306
                    yield "                ";
                } else {
                    // line 307
                    yield "                    ";
                    // line 308
                    yield "                    <div class=\"grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2\">
                        ";
                    // line 309
                    $context["daysLabels"] = ["monday" => "Lunes", "tuesday" => "Martes", "wednesday" => "Miércoles", "thursday" => "Jueves", "friday" => "Viernes", "saturday" => "Sábado", "sunday" => "Domingo"];
                    // line 318
                    yield "                        ";
                    $context["slotLabels"] = ["morning" => "Mañana", "afternoon" => "Tarde", "evening" => "Noche", "night" => "Madrugada"];
                    // line 324
                    yield "                        ";
                    if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "schedule", [], "any", false, true, false, 324), "weekly", [], "any", true, true, false, 324)) {
                        // line 325
                        yield "                            ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "schedule", [], "any", false, false, false, 325), "weekly", [], "any", false, false, false, 325));
                        foreach ($context['_seq'] as $context["day"] => $context["slots"]) {
                            // line 326
                            yield "                                ";
                            if ((is_iterable($context["slots"]) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["slots"]) > 0))) {
                                // line 327
                                yield "                                <div class=\"bg-white rounded p-2 border border-gray-200\">
                                    <div class=\"font-semibold text-xs sm:text-sm text-gray-700\">";
                                // line 328
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["daysLabels"]) || array_key_exists("daysLabels", $context) ? $context["daysLabels"] : (function () { throw new RuntimeError('Variable "daysLabels" does not exist.', 328, $this->source); })()), $context["day"], [], "array", false, false, false, 328), "html", null, true);
                                yield "</div>
                                    <div class=\"text-[10px] sm:text-xs text-gray-600 mt-1\">
                                        ";
                                // line 330
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable($context["slots"]);
                                foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                                    // line 331
                                    yield "                                            ";
                                    if ((is_iterable($context["slot"]) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", true, true, false, 331))) {
                                        // line 332
                                        yield "                                                <div class=\"mt-0.5 flex items-center gap-1\">
                                                    <svg class=\"w-3 h-3 text-primary-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                                    </svg>
                                                    <span class=\"font-medium\">";
                                        // line 336
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 336), "html", null, true);
                                        yield " - ";
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 336), "html", null, true);
                                        yield "</span>
                                                </div>
                                            ";
                                    } else {
                                        // line 339
                                        yield "                                                <div class=\"mt-0.5\">";
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["slotLabels"]) || array_key_exists("slotLabels", $context) ? $context["slotLabels"] : (function () { throw new RuntimeError('Variable "slotLabels" does not exist.', 339, $this->source); })()), $context["slot"], [], "array", false, false, false, 339), "html", null, true);
                                        yield "</div>
                                            ";
                                    }
                                    // line 341
                                    yield "                                        ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent) + $_parent;
                                // line 342
                                yield "                                    </div>
                                </div>
                                ";
                            }
                            // line 345
                            yield "                            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['day'], $context['slots'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 346
                        yield "                        ";
                    }
                    // line 347
                    yield "                    </div>
                ";
                }
                // line 349
                yield "            </div>

            <div class=\"mt-3\">
                <a href=\"";
                // line 352
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_schedule_confirmed", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, $context["workSchedule"], "id", [], "any", false, false, false, 352)]), "html", null, true);
                yield "\"
                   class=\"inline-block text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                    Ver detalles completos →
                </a>
            </div>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['workSchedule'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 359
            yield "    </div>
</div>
";
        }
        // line 362
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 365
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_scripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_scripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_scripts"));

        // line 366
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 366)->unwrap()->yield($context);
        // line 367
        yield "
<script>
function bookingsData() {
    return {
        showAcceptModal: false,
        showRejectModal: false,
        currentProposalId: null,
        rejectReason: '',

        acceptProposal(workScheduleId) {
            this.currentProposalId = workScheduleId;
            this.showAcceptModal = true;
        },

        async confirmAcceptProposal() {
            try {
                const response = await fetch(`/api/caregiver/proposal/\${this.currentProposalId}/accept`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || 'Error al aceptar la propuesta');
                }

                this.showAcceptModal = false;

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: '✅ Propuesta aceptada con éxito',
                        type: 'success'
                    }
                }));

                setTimeout(() => window.location.reload(), 1000);

            } catch (error) {
                console.error('Error:', error);
                this.showAcceptModal = false;
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: `Error: \${error.message}`,
                        type: 'error'
                    }
                }));
            }
        },

        rejectProposal(workScheduleId) {
            this.currentProposalId = workScheduleId;
            this.rejectReason = '';
            this.showRejectModal = true;
        },

        async confirmRejectProposal() {
            try {
                const response = await fetch(`/api/caregiver/proposal/\${this.currentProposalId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ reason: this.rejectReason || 'Sin motivo especificado' })
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || 'Error al rechazar la propuesta');
                }

                this.showRejectModal = false;

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: 'Propuesta rechazada',
                        type: 'info'
                    }
                }));

                setTimeout(() => window.location.reload(), 1000);

            } catch (error) {
                console.error('Error:', error);
                this.showRejectModal = false;
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: `Error: \${error.message}`,
                        type: 'error'
                    }
                }));
            }
        },

        modifyProposal(workScheduleId) {
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: {
                    message: 'Funcionalidad de modificación próximamente disponible',
                    type: 'info'
                }
            }));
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
        return "caregiver/bookings.html.twig";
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
        return array (  704 => 367,  702 => 366,  689 => 365,  677 => 362,  672 => 359,  659 => 352,  654 => 349,  650 => 347,  647 => 346,  641 => 345,  636 => 342,  630 => 341,  624 => 339,  616 => 336,  610 => 332,  607 => 331,  603 => 330,  598 => 328,  595 => 327,  592 => 326,  587 => 325,  584 => 324,  581 => 318,  579 => 309,  576 => 308,  574 => 307,  571 => 306,  565 => 302,  560 => 299,  555 => 296,  553 => 295,  549 => 293,  544 => 290,  539 => 287,  537 => 286,  533 => 284,  528 => 281,  523 => 278,  521 => 277,  515 => 273,  513 => 272,  507 => 269,  500 => 265,  491 => 258,  489 => 257,  487 => 256,  479 => 250,  473 => 247,  470 => 246,  468 => 245,  461 => 243,  454 => 241,  449 => 238,  446 => 237,  442 => 236,  437 => 233,  435 => 232,  431 => 230,  417 => 218,  412 => 215,  399 => 208,  392 => 204,  385 => 200,  379 => 196,  375 => 194,  372 => 193,  366 => 192,  361 => 189,  355 => 188,  349 => 186,  341 => 183,  335 => 179,  332 => 178,  328 => 177,  323 => 175,  320 => 174,  317 => 173,  312 => 172,  309 => 171,  306 => 165,  304 => 156,  300 => 154,  298 => 153,  295 => 152,  289 => 148,  284 => 145,  279 => 142,  277 => 141,  273 => 139,  268 => 136,  263 => 133,  261 => 132,  257 => 130,  252 => 127,  247 => 124,  245 => 123,  239 => 119,  237 => 118,  231 => 115,  224 => 111,  215 => 104,  213 => 103,  211 => 102,  203 => 96,  197 => 93,  194 => 92,  192 => 91,  187 => 89,  179 => 86,  172 => 84,  167 => 81,  164 => 80,  160 => 79,  154 => 76,  149 => 73,  147 => 72,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block content %}
<div x-data=\"bookingsData()\">
    <!-- Modal de confirmación para aceptar -->
    <div x-show=\"showAcceptModal\"
         x-cloak
         @click.self=\"showAcceptModal = false\"
         @keydown.escape.window=\"showAcceptModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-green-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✓ Confirmar Aceptación</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Estás seguro de que quieres aceptar esta propuesta?</p>
                <p class=\"text-sm text-gray-600 bg-green-50 border border-green-200 rounded p-3\">
                    Al aceptar, se confirmará el planning semanal y la familia será notificada.
                </p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showAcceptModal = false\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmAcceptProposal()\"
                        class=\"px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700\">
                    ✓ Sí, aceptar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación para rechazar -->
    <div x-show=\"showRejectModal\"
         x-cloak
         @click.self=\"showRejectModal = false\"
         @keydown.escape.window=\"showRejectModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✗ Confirmar Rechazo</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Por qué rechazas esta propuesta?</p>
                <textarea x-model=\"rejectReason\"
                          rows=\"3\"
                          placeholder=\"Motivo del rechazo (opcional)\"
                          class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500\"></textarea>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showRejectModal = false\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmRejectProposal()\"
                        class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                    ✗ Sí, rechazar
                </button>
            </div>
        </div>
    </div>

    <div class=\"mb-4 sm:mb-6\">
        <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">📋 Mis Reservas</h1>
        <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Propuestas pendientes y plannings confirmados</p>
    </div>

<!-- Propuestas pendientes -->
{% if pendingProposals|length > 0 %}
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6\">
    <div class=\"flex items-center justify-between mb-3 sm:mb-4\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">📬 Propuestas de Trabajo Pendientes</h2>
        <span class=\"px-2 sm:px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full\">{{ pendingProposals|length }}</span>
    </div>
    <div class=\"space-y-3 sm:space-y-4\">
        {% for workSchedule in pendingProposals %}
        {% set family = workSchedule.family %}
        <div class=\"border-l-4 border-yellow-500 pl-3 sm:pl-4 py-3 sm:py-4 bg-yellow-50 rounded-lg\">
            <div class=\"flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-0 mb-3\">
                <div class=\"flex-1\">
                    <div class=\"font-bold text-gray-900 text-base sm:text-lg\">{{ family.firstName }} {{ family.lastName }}</div>
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">📍</span> {{ family.address }}, {{ family.city }}
                    </div>
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">🗓️ Fecha inicio:</span> {{ workSchedule.startDate|date('d/m/Y') }}
                    </div>
                    {% if workSchedule.familyMessage %}
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-2 italic\">
                        <span class=\"font-medium\">📝 Mensaje:</span> {{ workSchedule.familyMessage }}
                    </div>
                    {% endif %}
                </div>
                <span class=\"px-2 sm:px-3 py-1 bg-yellow-600 text-white text-xs rounded-full font-medium self-start sm:self-auto\">Pendiente</span>
            </div>

            <!-- Detalles según tipo de trabajo -->
            <div class=\"mt-3 bg-white rounded-lg p-3 border border-yellow-200\">
                {% if workSchedule.workMode == 'live-in' %}
                    {# Trabajo interno (24/7) #}
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2\">
                        <span class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-bold\">🏠 Trabajo Interno</span>
                        <span class=\"text-gray-500 font-normal\">Servicio 24/7 con alojamiento</span>
                    </div>
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3\">
                        <div class=\"bg-blue-50 rounded p-3 border border-blue-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">💰 Tarifa Mensual</div>
                            <div class=\"text-lg font-bold text-gray-900\">{{ workSchedule.agreedRate }}€/mes</div>
                        </div>
                        <div class=\"bg-green-50 rounded p-3 border border-green-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">📅 Días Libres</div>
                            <div class=\"text-sm font-bold text-gray-900\">{{ workSchedule.daysOff }}</div>
                        </div>
                    </div>
                    {% if workSchedule.accommodationDetails %}
                    <div class=\"mt-3 bg-purple-50 rounded p-3 border border-purple-200\">
                        <div class=\"text-xs font-semibold text-gray-700 mb-2\">🏡 Alojamiento Incluido:</div>
                        <div class=\"grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs\">
                            <div class=\"flex items-center gap-1\">
                                {% if workSchedule.accommodationDetails.privateRoom %}
                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Habitación privada</span>
                                {% else %}
                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Habitación privada</span>
                                {% endif %}
                            </div>
                            <div class=\"flex items-center gap-1\">
                                {% if workSchedule.accommodationDetails.privateBathroom %}
                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Baño privado</span>
                                {% else %}
                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Baño privado</span>
                                {% endif %}
                            </div>
                            <div class=\"flex items-center gap-1\">
                                {% if workSchedule.accommodationDetails.mealsIncluded %}
                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Comidas incluidas</span>
                                {% else %}
                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Comidas incluidas</span>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                    {% endif %}
                {% else %}
                    {# Trabajo por horas #}
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-700 mb-2\">⏰ Horarios propuestos por la familia:</div>
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2\">
                        {% set daysLabels = {
                            'monday': 'Lunes',
                            'tuesday': 'Martes',
                            'wednesday': 'Miércoles',
                            'thursday': 'Jueves',
                            'friday': 'Viernes',
                            'saturday': 'Sábado',
                            'sunday': 'Domingo'
                        } %}
                        {% set slotLabels = {
                            'morning': 'Mañana',
                            'afternoon': 'Tarde',
                            'evening': 'Noche',
                            'night': 'Madrugada'
                        } %}
                        {% if workSchedule.schedule.weekly is defined %}
                            {% for day, slots in workSchedule.schedule.weekly %}
                                {% if slots is iterable and slots|length > 0 %}
                                <div class=\"bg-blue-50 rounded p-2 border border-blue-200\">
                                    <div class=\"font-semibold text-xs sm:text-sm text-gray-700\">{{ daysLabels[day] }}</div>
                                    <div class=\"text-[10px] sm:text-xs text-gray-600 mt-1\">
                                        {% for slot in slots %}
                                            {% if slot is iterable and slot.startTime is defined %}
                                                <div class=\"mt-0.5 flex items-center gap-1\">
                                                    <svg class=\"w-3 h-3 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                                    </svg>
                                                    <span class=\"font-medium\">{{ slot.startTime }} - {{ slot.endTime }}</span>
                                                </div>
                                            {% else %}
                                                <div class=\"mt-0.5\">{{ slotLabels[slot] }}</div>
                                            {% endif %}
                                        {% endfor %}
                                    </div>
                                </div>
                                {% endif %}
                            {% endfor %}
                        {% endif %}
                    </div>
                {% endif %}
            </div>

            <!-- Botones de acción -->
            <div class=\"mt-3 flex flex-col sm:flex-row gap-2\">
                <button @click=\"acceptProposal({{ workSchedule.id }})\"
                        class=\"flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors\">
                    ✓ Aceptar propuesta
                </button>
                <a href=\"{{ path('app_caregiver_messages', {familyId: workSchedule.family.id}) }}\"
                   class=\"flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors text-center\">
                    💬 Enviar mensaje
                </a>
                <button @click=\"rejectProposal({{ workSchedule.id }})\"
                        class=\"flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors\">
                    ✗ Rechazar
                </button>
            </div>
        </div>
        {% endfor %}
    </div>
</div>
{% else %}
<div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 sm:p-6 mb-4 sm:mb-6\">
    <div class=\"flex gap-3\">
        <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
            <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
        </svg>
        <div class=\"flex-1\">
            <p class=\"text-sm text-blue-800 font-medium\">No tienes propuestas pendientes</p>
            <p class=\"text-sm text-blue-700 mt-1\">Las familias te enviarán propuestas de trabajo basadas en tu disponibilidad</p>
        </div>
    </div>
</div>
{% endif %}

<!-- Plannings semanales confirmados -->
{% if confirmedSchedules|length > 0 %}
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6\">
    <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">📅 Plannings Semanales Confirmados</h2>
    <div class=\"space-y-3 sm:space-y-4\">
        {% for workSchedule in confirmedSchedules %}
        {% set family = workSchedule.family %}
        <div class=\"border-l-4 border-primary-500 pl-3 sm:pl-4 py-3 sm:py-4 bg-primary-50 rounded-lg\">
            <div class=\"flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-0 mb-3\">
                <div class=\"flex-1\">
                    <div class=\"font-bold text-gray-900 text-base sm:text-lg\">{{ family.firstName }} {{ family.lastName }}</div>
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">📍</span> {{ family.address }}, {{ family.city }}
                    </div>
                    {% if workSchedule.startDate %}
                    <div class=\"text-xs sm:text-sm text-gray-600 mt-1\">
                        <span class=\"font-medium\">🗓️ Inicio:</span> {{ workSchedule.startDate|date('d/m/Y') }}
                    </div>
                    {% endif %}
                </div>
                <span class=\"px-2 sm:px-3 py-1 bg-green-600 text-white text-xs rounded-full font-medium self-start sm:self-auto\">Confirmado</span>
            </div>

            <!-- Detalles según tipo de trabajo -->
            <div class=\"mt-3\">
                {% if workSchedule.workMode == 'live-in' %}
                    {# Trabajo interno (24/7) #}
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2\">
                        <span class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-bold\">🏠 Trabajo Interno</span>
                        <span class=\"text-gray-500 font-normal\">Servicio 24/7 con alojamiento</span>
                    </div>
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3\">
                        <div class=\"bg-blue-50 rounded p-3 border border-blue-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">💰 Tarifa Mensual</div>
                            <div class=\"text-lg font-bold text-gray-900\">{{ workSchedule.agreedRate }}€/mes</div>
                        </div>
                        <div class=\"bg-green-50 rounded p-3 border border-green-200\">
                            <div class=\"text-xs font-semibold text-gray-600 mb-1\">📅 Días Libres</div>
                            <div class=\"text-sm font-bold text-gray-900\">{{ workSchedule.daysOff }}</div>
                        </div>
                    </div>
                    {% if workSchedule.accommodationDetails %}
                    <div class=\"mt-3 bg-purple-50 rounded p-3 border border-purple-200\">
                        <div class=\"text-xs font-semibold text-gray-700 mb-2\">🏡 Alojamiento Incluido:</div>
                        <div class=\"grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs\">
                            <div class=\"flex items-center gap-1\">
                                {% if workSchedule.accommodationDetails.privateRoom %}
                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Habitación privada</span>
                                {% else %}
                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Habitación privada</span>
                                {% endif %}
                            </div>
                            <div class=\"flex items-center gap-1\">
                                {% if workSchedule.accommodationDetails.privateBathroom %}
                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Baño privado</span>
                                {% else %}
                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Baño privado</span>
                                {% endif %}
                            </div>
                            <div class=\"flex items-center gap-1\">
                                {% if workSchedule.accommodationDetails.mealsIncluded %}
                                    <span class=\"text-green-600 font-bold\">✓</span>
                                    <span class=\"text-gray-700\">Comidas incluidas</span>
                                {% else %}
                                    <span class=\"text-red-600 font-bold\">✗</span>
                                    <span class=\"text-gray-500\">Comidas incluidas</span>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                    {% endif %}
                {% else %}
                    {# Trabajo por horas #}
                    <div class=\"grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2\">
                        {% set daysLabels = {
                            'monday': 'Lunes',
                            'tuesday': 'Martes',
                            'wednesday': 'Miércoles',
                            'thursday': 'Jueves',
                            'friday': 'Viernes',
                            'saturday': 'Sábado',
                            'sunday': 'Domingo'
                        } %}
                        {% set slotLabels = {
                            'morning': 'Mañana',
                            'afternoon': 'Tarde',
                            'evening': 'Noche',
                            'night': 'Madrugada'
                        } %}
                        {% if workSchedule.schedule.weekly is defined %}
                            {% for day, slots in workSchedule.schedule.weekly %}
                                {% if slots is iterable and slots|length > 0 %}
                                <div class=\"bg-white rounded p-2 border border-gray-200\">
                                    <div class=\"font-semibold text-xs sm:text-sm text-gray-700\">{{ daysLabels[day] }}</div>
                                    <div class=\"text-[10px] sm:text-xs text-gray-600 mt-1\">
                                        {% for slot in slots %}
                                            {% if slot is iterable and slot.startTime is defined %}
                                                <div class=\"mt-0.5 flex items-center gap-1\">
                                                    <svg class=\"w-3 h-3 text-primary-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                                    </svg>
                                                    <span class=\"font-medium\">{{ slot.startTime }} - {{ slot.endTime }}</span>
                                                </div>
                                            {% else %}
                                                <div class=\"mt-0.5\">{{ slotLabels[slot] }}</div>
                                            {% endif %}
                                        {% endfor %}
                                    </div>
                                </div>
                                {% endif %}
                            {% endfor %}
                        {% endif %}
                    </div>
                {% endif %}
            </div>

            <div class=\"mt-3\">
                <a href=\"{{ path('app_schedule_confirmed', {workScheduleId: workSchedule.id}) }}\"
                   class=\"inline-block text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                    Ver detalles completos →
                </a>
            </div>
        </div>
        {% endfor %}
    </div>
</div>
{% endif %}
</div>
{% endblock %}

{% block page_scripts %}
{% include 'caregiver/_partials/dashboard_script.js.twig' %}

<script>
function bookingsData() {
    return {
        showAcceptModal: false,
        showRejectModal: false,
        currentProposalId: null,
        rejectReason: '',

        acceptProposal(workScheduleId) {
            this.currentProposalId = workScheduleId;
            this.showAcceptModal = true;
        },

        async confirmAcceptProposal() {
            try {
                const response = await fetch(`/api/caregiver/proposal/\${this.currentProposalId}/accept`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || 'Error al aceptar la propuesta');
                }

                this.showAcceptModal = false;

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: '✅ Propuesta aceptada con éxito',
                        type: 'success'
                    }
                }));

                setTimeout(() => window.location.reload(), 1000);

            } catch (error) {
                console.error('Error:', error);
                this.showAcceptModal = false;
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: `Error: \${error.message}`,
                        type: 'error'
                    }
                }));
            }
        },

        rejectProposal(workScheduleId) {
            this.currentProposalId = workScheduleId;
            this.rejectReason = '';
            this.showRejectModal = true;
        },

        async confirmRejectProposal() {
            try {
                const response = await fetch(`/api/caregiver/proposal/\${this.currentProposalId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ reason: this.rejectReason || 'Sin motivo especificado' })
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || 'Error al rechazar la propuesta');
                }

                this.showRejectModal = false;

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: 'Propuesta rechazada',
                        type: 'info'
                    }
                }));

                setTimeout(() => window.location.reload(), 1000);

            } catch (error) {
                console.error('Error:', error);
                this.showRejectModal = false;
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: `Error: \${error.message}`,
                        type: 'error'
                    }
                }));
            }
        },

        modifyProposal(workScheduleId) {
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: {
                    message: 'Funcionalidad de modificación próximamente disponible',
                    type: 'info'
                }
            }));
        }
    };
}
</script>
{% endblock %}
", "caregiver/bookings.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/bookings.html.twig");
    }
}
