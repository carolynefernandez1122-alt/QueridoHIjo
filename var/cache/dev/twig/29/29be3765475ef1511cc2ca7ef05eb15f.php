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

/* caregiver/dashboard.html.twig */
class __TwigTemplate_431d56fcfcad4a4bfe5ba7b9610a0d9b extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/dashboard.html.twig"));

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

        yield "Mi Dashboard - Cuidador";
        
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
        yield "<div x-data=\"caregiverDashboard()\">
<div class=\"mb-4 sm:mb-6\">
    <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">¡Hola ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 8, $this->source); })()), "firstName", [], "any", false, false, false, 8), "html", null, true);
        yield "! 👋</h1>
    <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Bienvenido a tu espacio de trabajo</p>
</div>

<!-- Stats cards -->
<div class=\"grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8\">
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Trabajos activos</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-gray-900\">";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 18, $this->source); })()), "confirmed_schedules", [], "any", false, false, false, 18), "html", null, true);
        yield "</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Confirmados</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">✅</div>
        </div>
    </div>

    <a href=\"";
        // line 25
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_bookings");
        yield "\" class=\"block bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 hover:border-primary-300 hover:shadow-md transition-all cursor-pointer\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Solicitudes</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-primary-600\">";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 29, $this->source); })()), "pending_requests", [], "any", false, false, false, 29), "html", null, true);
        yield "</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Pendientes</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">📬</div>
        </div>
    </a>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Mensajes</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-gray-900\">";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 40, $this->source); })()), "unread_messages", [], "any", false, false, false, 40), "html", null, true);
        yield "</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Sin leer</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">💬</div>
        </div>
    </div>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Perfil</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-green-600\">";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["profileCompletion"]) || array_key_exists("profileCompletion", $context) ? $context["profileCompletion"] : (function () { throw new RuntimeError('Variable "profileCompletion" does not exist.', 51, $this->source); })()), "html", null, true);
        yield "%</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Completado</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">✓</div>
        </div>
    </div>
</div>

<div class=\"grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8 mb-6 sm:mb-8\">
    <!-- Calendar section -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">📅 Trabajos confirmados</h2>
        <div class=\"space-y-2 sm:space-y-3\">
            ";
        // line 64
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 64, $this->source); })())) > 0)) {
            // line 65
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 65, $this->source); })()), 0, 5));
            foreach ($context['_seq'] as $context["_key"] => $context["schedule"]) {
                // line 66
                yield "                <div class=\"border-l-4 border-green-500 pl-3 sm:pl-4 py-2 bg-green-50 rounded\">
                    <div class=\"text-sm sm:text-base font-medium text-gray-900\">";
                // line 67
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "family", [], "any", false, false, false, 67), "firstName", [], "any", false, false, false, 67), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "family", [], "any", false, false, false, 67), "lastName", [], "any", false, false, false, 67), "html", null, true);
                yield "</div>
                    <div class=\"text-xs sm:text-sm text-gray-600\">
                        ";
                // line 69
                $context["totalHours"] = 0;
                // line 70
                yield "                        ";
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "schedule", [], "any", false, true, false, 70), "weekly", [], "any", true, true, false, 70)) {
                    // line 71
                    yield "                            ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "schedule", [], "any", false, false, false, 71), "weekly", [], "any", false, false, false, 71));
                    foreach ($context['_seq'] as $context["day"] => $context["slots"]) {
                        // line 72
                        yield "                                ";
                        $context["totalHours"] = ((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 72, $this->source); })()) + Twig\Extension\CoreExtension::length($this->env->getCharset(), $context["slots"]));
                        // line 73
                        yield "                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['day'], $context['slots'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 74
                    yield "                        ";
                }
                // line 75
                yield "                        ✓ ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 75, $this->source); })()), "html", null, true);
                yield " turnos/semana
                    </div>
                    <div class=\"text-xs text-gray-500 truncate\">Desde: ";
                // line 77
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "startDate", [], "any", false, false, false, 77), "d/m/Y"), "html", null, true);
                yield "</div>
                </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['schedule'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 80
            yield "            ";
        } else {
            // line 81
            yield "                <div class=\"border-l-4 border-gray-300 pl-3 sm:pl-4 py-2 bg-gray-50 rounded\">
                    <div class=\"text-sm sm:text-base font-medium text-gray-500\">Sin trabajos confirmados</div>
                    <div class=\"text-xs sm:text-sm text-gray-500\">No tienes plannings activos</div>
                </div>
            ";
        }
        // line 86
        yield "        </div>
        <a href=\"";
        // line 87
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_bookings");
        yield "\" class=\"block text-center mt-3 sm:mt-4 text-sm sm:text-base text-primary-600 hover:text-primary-700 font-medium\">
            Ver todos los trabajos →
        </a>
    </div>

    <!-- Messages -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">💬 Conversaciones activas</h2>
        <div class=\"text-center py-6 sm:py-8 text-gray-500\">
            <div class=\"text-3xl sm:text-4xl mb-2\">💬</div>
            <p class=\"text-sm sm:text-base\">Sistema de mensajería próximamente</p>
            <p class=\"text-xs mt-1\">Esta funcionalidad estará disponible pronto</p>
        </div>
    </div>
</div>

<div class=\"grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8\">
    <!-- Recent requests -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">📬 Nuevas solicitudes (";
        // line 106
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["pendingRequests"]) || array_key_exists("pendingRequests", $context) ? $context["pendingRequests"] : (function () { throw new RuntimeError('Variable "pendingRequests" does not exist.', 106, $this->source); })())), "html", null, true);
        yield ")</h2>
        <div class=\"space-y-4\">
            ";
        // line 108
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["pendingRequests"]) || array_key_exists("pendingRequests", $context) ? $context["pendingRequests"] : (function () { throw new RuntimeError('Variable "pendingRequests" does not exist.', 108, $this->source); })())) > 0)) {
            // line 109
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["pendingRequests"]) || array_key_exists("pendingRequests", $context) ? $context["pendingRequests"] : (function () { throw new RuntimeError('Variable "pendingRequests" does not exist.', 109, $this->source); })()), 0, 3));
            foreach ($context['_seq'] as $context["_key"] => $context["request"]) {
                // line 110
                yield "                <div class=\"border border-gray-200 rounded-lg p-4\">
                    <div class=\"flex items-start justify-between mb-2\">
                        <div>
                            <div class=\"font-semibold text-gray-900\">";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["request"], "family", [], "any", false, false, false, 113), "firstName", [], "any", false, false, false, 113), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["request"], "family", [], "any", false, false, false, 113), "lastName", [], "any", false, false, false, 113), "html", null, true);
                yield "</div>
                            <div class=\"text-sm text-gray-600\">";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["request"], "family", [], "any", false, false, false, 114), "city", [], "any", false, false, false, 114), "html", null, true);
                yield "</div>
                        </div>
                        <div class=\"text-right\">
                            <div class=\"text-xs text-gray-500\">";
                // line 117
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "createdAt", [], "any", false, false, false, 117), "d/m/Y H:i"), "html", null, true);
                yield "</div>
                        </div>
                    </div>
                    <div class=\"text-sm text-gray-600 mb-3\">Fecha de inicio: ";
                // line 120
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["request"], "startDate", [], "any", false, false, false, 120)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "startDate", [], "any", false, false, false, 120), "d/m/Y"), "html", null, true)) : ("A definir"));
                yield "</div>
                    <div class=\"text-sm text-gray-600 mb-3\">📍 ";
                // line 121
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["request"], "family", [], "any", false, false, false, 121), "address", [], "any", false, false, false, 121), "html", null, true);
                yield ", ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["request"], "family", [], "any", false, false, false, 121), "postalCode", [], "any", false, false, false, 121), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["request"], "family", [], "any", false, false, false, 121), "city", [], "any", false, false, false, 121), "html", null, true);
                yield "</div>
                    ";
                // line 122
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["request"], "familyMessage", [], "any", false, false, false, 122)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 123
                    yield "                        <div class=\"text-xs text-gray-500 italic mb-3\">\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["request"], "familyMessage", [], "any", false, false, false, 123), 0, 80), "html", null, true);
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["request"], "familyMessage", [], "any", false, false, false, 123)) > 80)) {
                        yield "...";
                    }
                    yield "\"</div>
                    ";
                }
                // line 125
                yield "                    <a href=\"";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_bookings");
                yield "\" class=\"block w-full text-center bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 text-sm font-medium\">
                        Ver detalles
                    </a>
                </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['request'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 130
            yield "            ";
        } else {
            // line 131
            yield "                <div class=\"text-center py-8 text-gray-500\">
                    <div class=\"text-4xl mb-2\">📭</div>
                    <p>No tienes solicitudes pendientes</p>
                </div>
            ";
        }
        // line 136
        yield "        </div>
        ";
        // line 137
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["pendingRequests"]) || array_key_exists("pendingRequests", $context) ? $context["pendingRequests"] : (function () { throw new RuntimeError('Variable "pendingRequests" does not exist.', 137, $this->source); })())) > 3)) {
            // line 138
            yield "        <a href=\"#\" class=\"block text-center mt-4 text-primary-600 hover:text-primary-700 font-medium\">
            Ver todas las solicitudes →
        </a>
        ";
        }
        // line 142
        yield "    </div>

    <!-- Stats -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <h2 class=\"text-xl font-bold text-gray-900 mb-4\">📊 Estadísticas de este mes</h2>
        <div class=\"space-y-4\">
            <div class=\"flex items-center justify-between pb-3 border-b border-gray-200\">
                <span class=\"text-gray-600\">Horas trabajadas</span>
                <span class=\"text-2xl font-bold text-gray-900\">";
        // line 150
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 150, $this->source); })()), "hours_this_month", [], "any", false, false, false, 150), "html", null, true);
        yield "h</span>
            </div>
            <div class=\"flex items-center justify-between pb-3 border-b border-gray-200\">
                <span class=\"text-gray-600\">Ingresos</span>
                <span class=\"text-2xl font-bold text-green-600\">";
        // line 154
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 154, $this->source); })()), "earnings_this_month", [], "any", false, false, false, 154), "html", null, true);
        yield "€</span>
            </div>
            <div class=\"flex items-center justify-between pb-3 border-b border-gray-200\">
                <span class=\"text-gray-600\">Valoración media</span>
                <div class=\"text-right\">
                    <div class=\"text-2xl font-bold text-yellow-500\">
                        ";
        // line 160
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 160, $this->source); })()), "average_rating", [], "any", false, false, false, 160) > 0)) {
            // line 161
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 161, $this->source); })()), "average_rating", [], "any", false, false, false, 161), "html", null, true);
            yield "/5 ⭐
                        ";
        } else {
            // line 163
            yield "                            Sin valoraciones
                        ";
        }
        // line 165
        yield "                    </div>
                    ";
        // line 166
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 166, $this->source); })()), "review_count", [], "any", false, false, false, 166) > 0)) {
            // line 167
            yield "                        <div class=\"text-xs text-gray-500\">(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 167, $this->source); })()), "review_count", [], "any", false, false, false, 167), "html", null, true);
            yield " ";
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 167, $this->source); })()), "review_count", [], "any", false, false, false, 167) == 1)) {
                yield "valoración";
            } else {
                yield "valoraciones";
            }
            yield ")</div>
                    ";
        }
        // line 169
        yield "                </div>
            </div>
            <div class=\"flex items-center justify-between\">
                <span class=\"text-gray-600\">Servicios completados</span>
                <span class=\"text-2xl font-bold text-primary-600\">";
        // line 173
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 173, $this->source); })()), "completed_services", [], "any", false, false, false, 173), "html", null, true);
        yield "</span>
            </div>
        </div>
    </div>
</div>

<!-- Testimonial card (full width) -->
<div class=\"bg-gradient-to-r from-primary-50 to-blue-50 rounded-lg shadow-sm border-2 border-primary-200 p-4 sm:p-6 mt-6\">
    <div class=\"flex items-start gap-4\">
        <div class=\"text-4xl flex-shrink-0\">💙</div>
        <div class=\"flex-1\">
            <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Ayuda a otras familias</h3>
            <p class=\"text-sm text-gray-700 mb-3\">
                ¿Satisfecho con QueridoHijo? Tu testimonio puede ayudar a otras familias y cuidadores a confiar en nuestra plataforma.
            </p>
            <a href=\"";
        // line 188
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_testimonial_form");
        yield "\"
               class=\"inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm transition\">
                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path d=\"M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z\"/>
                    <path d=\"M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z\"/>
                </svg>
                Comparte tu experiencia
            </a>
        </div>
    </div>
</div>

</div><!-- Fin de x-data=\"caregiverDashboard()\" -->
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 203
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

        // line 204
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 204)->unwrap()->yield($context);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/dashboard.html.twig";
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
        return array (  476 => 204,  463 => 203,  438 => 188,  420 => 173,  414 => 169,  402 => 167,  400 => 166,  397 => 165,  393 => 163,  387 => 161,  385 => 160,  376 => 154,  369 => 150,  359 => 142,  353 => 138,  351 => 137,  348 => 136,  341 => 131,  338 => 130,  326 => 125,  317 => 123,  315 => 122,  307 => 121,  303 => 120,  297 => 117,  291 => 114,  285 => 113,  280 => 110,  275 => 109,  273 => 108,  268 => 106,  246 => 87,  243 => 86,  236 => 81,  233 => 80,  224 => 77,  218 => 75,  215 => 74,  209 => 73,  206 => 72,  201 => 71,  198 => 70,  196 => 69,  189 => 67,  186 => 66,  181 => 65,  179 => 64,  163 => 51,  149 => 40,  135 => 29,  128 => 25,  118 => 18,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block title %}Mi Dashboard - Cuidador{% endblock %}

{% block content %}
<div x-data=\"caregiverDashboard()\">
<div class=\"mb-4 sm:mb-6\">
    <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">¡Hola {{ caregiver.firstName }}! 👋</h1>
    <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Bienvenido a tu espacio de trabajo</p>
</div>

<!-- Stats cards -->
<div class=\"grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8\">
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Trabajos activos</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-gray-900\">{{ stats.confirmed_schedules }}</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Confirmados</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">✅</div>
        </div>
    </div>

    <a href=\"{{ path('app_caregiver_bookings') }}\" class=\"block bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 hover:border-primary-300 hover:shadow-md transition-all cursor-pointer\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Solicitudes</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-primary-600\">{{ stats.pending_requests }}</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Pendientes</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">📬</div>
        </div>
    </a>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Mensajes</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-gray-900\">{{ stats.unread_messages }}</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Sin leer</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">💬</div>
        </div>
    </div>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between\">
            <div class=\"min-w-0\">
                <p class=\"text-xs sm:text-sm text-gray-600\">Perfil</p>
                <p class=\"text-2xl sm:text-3xl font-bold text-green-600\">{{ profileCompletion }}%</p>
                <p class=\"text-xs text-gray-500 mt-1 truncate\">Completado</p>
            </div>
            <div class=\"text-3xl sm:text-4xl flex-shrink-0\">✓</div>
        </div>
    </div>
</div>

<div class=\"grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8 mb-6 sm:mb-8\">
    <!-- Calendar section -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">📅 Trabajos confirmados</h2>
        <div class=\"space-y-2 sm:space-y-3\">
            {% if confirmedSchedules|length > 0 %}
                {% for schedule in confirmedSchedules|slice(0, 5) %}
                <div class=\"border-l-4 border-green-500 pl-3 sm:pl-4 py-2 bg-green-50 rounded\">
                    <div class=\"text-sm sm:text-base font-medium text-gray-900\">{{ schedule.family.firstName }} {{ schedule.family.lastName }}</div>
                    <div class=\"text-xs sm:text-sm text-gray-600\">
                        {% set totalHours = 0 %}
                        {% if schedule.schedule.weekly is defined %}
                            {% for day, slots in schedule.schedule.weekly %}
                                {% set totalHours = totalHours + slots|length %}
                            {% endfor %}
                        {% endif %}
                        ✓ {{ totalHours }} turnos/semana
                    </div>
                    <div class=\"text-xs text-gray-500 truncate\">Desde: {{ schedule.startDate|date('d/m/Y') }}</div>
                </div>
                {% endfor %}
            {% else %}
                <div class=\"border-l-4 border-gray-300 pl-3 sm:pl-4 py-2 bg-gray-50 rounded\">
                    <div class=\"text-sm sm:text-base font-medium text-gray-500\">Sin trabajos confirmados</div>
                    <div class=\"text-xs sm:text-sm text-gray-500\">No tienes plannings activos</div>
                </div>
            {% endif %}
        </div>
        <a href=\"{{ path('app_caregiver_bookings') }}\" class=\"block text-center mt-3 sm:mt-4 text-sm sm:text-base text-primary-600 hover:text-primary-700 font-medium\">
            Ver todos los trabajos →
        </a>
    </div>

    <!-- Messages -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">💬 Conversaciones activas</h2>
        <div class=\"text-center py-6 sm:py-8 text-gray-500\">
            <div class=\"text-3xl sm:text-4xl mb-2\">💬</div>
            <p class=\"text-sm sm:text-base\">Sistema de mensajería próximamente</p>
            <p class=\"text-xs mt-1\">Esta funcionalidad estará disponible pronto</p>
        </div>
    </div>
</div>

<div class=\"grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8\">
    <!-- Recent requests -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h2 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4\">📬 Nuevas solicitudes ({{ pendingRequests|length }})</h2>
        <div class=\"space-y-4\">
            {% if pendingRequests|length > 0 %}
                {% for request in pendingRequests|slice(0, 3) %}
                <div class=\"border border-gray-200 rounded-lg p-4\">
                    <div class=\"flex items-start justify-between mb-2\">
                        <div>
                            <div class=\"font-semibold text-gray-900\">{{ request.family.firstName }} {{ request.family.lastName }}</div>
                            <div class=\"text-sm text-gray-600\">{{ request.family.city }}</div>
                        </div>
                        <div class=\"text-right\">
                            <div class=\"text-xs text-gray-500\">{{ request.createdAt|date('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                    <div class=\"text-sm text-gray-600 mb-3\">Fecha de inicio: {{ request.startDate ? request.startDate|date('d/m/Y') : 'A definir' }}</div>
                    <div class=\"text-sm text-gray-600 mb-3\">📍 {{ request.family.address }}, {{ request.family.postalCode }} {{ request.family.city }}</div>
                    {% if request.familyMessage %}
                        <div class=\"text-xs text-gray-500 italic mb-3\">\"{{ request.familyMessage|slice(0, 80) }}{% if request.familyMessage|length > 80 %}...{% endif %}\"</div>
                    {% endif %}
                    <a href=\"{{ path('app_caregiver_bookings') }}\" class=\"block w-full text-center bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 text-sm font-medium\">
                        Ver detalles
                    </a>
                </div>
                {% endfor %}
            {% else %}
                <div class=\"text-center py-8 text-gray-500\">
                    <div class=\"text-4xl mb-2\">📭</div>
                    <p>No tienes solicitudes pendientes</p>
                </div>
            {% endif %}
        </div>
        {% if pendingRequests|length > 3 %}
        <a href=\"#\" class=\"block text-center mt-4 text-primary-600 hover:text-primary-700 font-medium\">
            Ver todas las solicitudes →
        </a>
        {% endif %}
    </div>

    <!-- Stats -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <h2 class=\"text-xl font-bold text-gray-900 mb-4\">📊 Estadísticas de este mes</h2>
        <div class=\"space-y-4\">
            <div class=\"flex items-center justify-between pb-3 border-b border-gray-200\">
                <span class=\"text-gray-600\">Horas trabajadas</span>
                <span class=\"text-2xl font-bold text-gray-900\">{{ stats.hours_this_month }}h</span>
            </div>
            <div class=\"flex items-center justify-between pb-3 border-b border-gray-200\">
                <span class=\"text-gray-600\">Ingresos</span>
                <span class=\"text-2xl font-bold text-green-600\">{{ stats.earnings_this_month }}€</span>
            </div>
            <div class=\"flex items-center justify-between pb-3 border-b border-gray-200\">
                <span class=\"text-gray-600\">Valoración media</span>
                <div class=\"text-right\">
                    <div class=\"text-2xl font-bold text-yellow-500\">
                        {% if stats.average_rating > 0 %}
                            {{ stats.average_rating }}/5 ⭐
                        {% else %}
                            Sin valoraciones
                        {% endif %}
                    </div>
                    {% if stats.review_count > 0 %}
                        <div class=\"text-xs text-gray-500\">({{ stats.review_count }} {% if stats.review_count == 1 %}valoración{% else %}valoraciones{% endif %})</div>
                    {% endif %}
                </div>
            </div>
            <div class=\"flex items-center justify-between\">
                <span class=\"text-gray-600\">Servicios completados</span>
                <span class=\"text-2xl font-bold text-primary-600\">{{ stats.completed_services }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Testimonial card (full width) -->
<div class=\"bg-gradient-to-r from-primary-50 to-blue-50 rounded-lg shadow-sm border-2 border-primary-200 p-4 sm:p-6 mt-6\">
    <div class=\"flex items-start gap-4\">
        <div class=\"text-4xl flex-shrink-0\">💙</div>
        <div class=\"flex-1\">
            <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Ayuda a otras familias</h3>
            <p class=\"text-sm text-gray-700 mb-3\">
                ¿Satisfecho con QueridoHijo? Tu testimonio puede ayudar a otras familias y cuidadores a confiar en nuestra plataforma.
            </p>
            <a href=\"{{ path('app_testimonial_form') }}\"
               class=\"inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm transition\">
                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path d=\"M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z\"/>
                    <path d=\"M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z\"/>
                </svg>
                Comparte tu experiencia
            </a>
        </div>
    </div>
</div>

</div><!-- Fin de x-data=\"caregiverDashboard()\" -->
{% endblock %}

{% block page_scripts %}
{% include 'caregiver/_partials/dashboard_script.js.twig' %}
{% endblock %}
", "caregiver/dashboard.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/dashboard.html.twig");
    }
}
