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

/* admin/work_schedules/index.html.twig */
class __TwigTemplate_90b1f1e1f02bba46bee7d465f2f282ae extends Template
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
            'breadcrumb' => [$this, 'block_breadcrumb'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "admin/base_admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/work_schedules/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/work_schedules/index.html.twig"));

        $this->parent = $this->load("admin/base_admin.html.twig", 1);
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

        yield "Planificaciones semanales";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_breadcrumb(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "breadcrumb"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "breadcrumb"));

        // line 6
        yield "    <span class=\"text-gray-400\">Colaboraciones</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Planificaciones</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 12
        yield "<div class=\"space-y-6\">
    <!-- Page Header with Stats -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Planificaciones semanales</h1>
        <p class=\"text-gray-600 mt-1\">";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 16, $this->source); })()), "html", null, true);
        yield " planificación(es) encontrada(s)</p>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-5 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Total</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 30, $this->source); })()), "total", [], "any", false, false, false, 30), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Propuestos</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 44, $this->source); })()), "proposed", [], "any", false, false, false, 44), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-yellow-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Modificados</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 58, $this->source); })()), "modified", [], "any", false, false, false, 58), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmados</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 72, $this->source); })()), "confirmed", [], "any", false, false, false, 72), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Rechazados</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 86, $this->source); })()), "rejected", [], "any", false, false, false, 86), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 102, $this->source); })()), "html", null, true);
        yield "\"
                        placeholder=\"Nombre familia o cuidador...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                    <select
                        name=\"status\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todos los estados</option>
                        <option value=\"proposed\" ";
        // line 116
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 116, $this->source); })()), "status", [], "any", false, false, false, 116) == "proposed")) ? ("selected") : (""));
        yield ">Propuesto</option>
                        <option value=\"modified\" ";
        // line 117
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 117, $this->source); })()), "status", [], "any", false, false, false, 117) == "modified")) ? ("selected") : (""));
        yield ">Modificado</option>
                        <option value=\"confirmed\" ";
        // line 118
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 118, $this->source); })()), "status", [], "any", false, false, false, 118) == "confirmed")) ? ("selected") : (""));
        yield ">Confirmado</option>
                        <option value=\"rejected\" ";
        // line 119
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 119, $this->source); })()), "status", [], "any", false, false, false, 119) == "rejected")) ? ("selected") : (""));
        yield ">Rechazado</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Fecha de inicio (desde)</label>
                    <input
                        type=\"date\"
                        name=\"date_from\"
                        value=\"";
        // line 129
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 129, $this->source); })()), "date_from", [], "any", false, false, false, 129), "html", null, true);
        yield "\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Fecha de inicio (hasta)</label>
                    <input
                        type=\"date\"
                        name=\"date_to\"
                        value=\"";
        // line 140
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 140, $this->source); })()), "date_to", [], "any", false, false, false, 140), "html", null, true);
        yield "\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>
            </div>

            <div class=\"flex gap-3\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    Filtrar
                </button>
                <a
                    href=\"";
        // line 154
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules");
        yield "\"
                    class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                >
                    Reiniciar
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Familia</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Cuidador</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Fecha inicio</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Estado</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Creado el</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    ";
        // line 179
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["workSchedules"]) || array_key_exists("workSchedules", $context) ? $context["workSchedules"] : (function () { throw new RuntimeError('Variable "workSchedules" does not exist.', 179, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["ws"]) {
            // line 180
            yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #";
            // line 182
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "id", [], "any", false, false, false, 182), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                ";
            // line 185
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "family", [], "any", false, false, false, 185), "fullName", [], "any", false, false, false, 185), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                ";
            // line 188
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "caregiver", [], "any", false, false, false, 188), "fullName", [], "any", false, false, false, 188), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 191
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "startDate", [], "any", false, false, false, 191), "d/m/Y"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
            // line 194
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "status", [], "any", false, false, false, 194) == "proposed")) {
                // line 195
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        Propuesto
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 198
$context["ws"], "status", [], "any", false, false, false, 198) == "modified")) {
                // line 199
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        Modificado
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 202
$context["ws"], "status", [], "any", false, false, false, 202) == "confirmed")) {
                // line 203
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Confirmado
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 206
$context["ws"], "status", [], "any", false, false, false, 206) == "rejected")) {
                // line 207
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Rechazado
                                    </span>
                                ";
            } else {
                // line 211
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        ";
                // line 212
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "status", [], "any", false, false, false, 212), "html", null, true);
                yield "
                                    </span>
                                ";
            }
            // line 215
            yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 217
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "createdAt", [], "any", false, false, false, 217), "d/m/Y"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"";
            // line 221
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedule_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["ws"], "id", [], "any", false, false, false, 221)]), "html", null, true);
            yield "\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Ver detalles →
                                </a>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 228
        if (!$context['_iterated']) {
            // line 229
            yield "                        <tr>
                            <td colspan=\"7\" class=\"px-6 py-12 text-center text-gray-500\">
                                Ninguna planificación encontrada
                            </td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['ws'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 235
        yield "                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        ";
        // line 240
        if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 240, $this->source); })()) > 1)) {
            // line 241
            yield "            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Elementos por página:</label>
                    <select
                        onchange=\"window.location.href = '";
            // line 245
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 245, $this->source); })()), ["page" => 1, "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 245, $this->source); })())])), "html", null, true);
            yield "&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" ";
            // line 248
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 248, $this->source); })()) == 10)) ? ("selected") : (""));
            yield ">10</option>
                        <option value=\"25\" ";
            // line 249
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 249, $this->source); })()) == 25)) ? ("selected") : (""));
            yield ">25</option>
                        <option value=\"50\" ";
            // line 250
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 250, $this->source); })()) == 50)) ? ("selected") : (""));
            yield ">50</option>
                        <option value=\"100\" ";
            // line 251
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 251, $this->source); })()) == 100)) ? ("selected") : (""));
            yield ">100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    ";
            // line 256
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 256, $this->source); })()) > 1)) {
                // line 257
                yield "                        <a
                            href=\"";
                // line 258
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 258, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 258, $this->source); })()) - 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 258, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 258, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Anterior
                        </a>
                    ";
            }
            // line 264
            yield "
                    <span class=\"px-4 py-2 text-gray-600\">
                        Página ";
            // line 266
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 266, $this->source); })()), "html", null, true);
            yield " de ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 266, $this->source); })()), "html", null, true);
            yield "
                    </span>

                    ";
            // line 269
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 269, $this->source); })()) < (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 269, $this->source); })()))) {
                // line 270
                yield "                        <a
                            href=\"";
                // line 271
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 271, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 271, $this->source); })()) + 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 271, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 271, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Siguiente →
                        </a>
                    ";
            }
            // line 277
            yield "                </div>
            </div>
        ";
        }
        // line 280
        yield "    </div>
</div>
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
        return "admin/work_schedules/index.html.twig";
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
        return array (  532 => 280,  527 => 277,  518 => 271,  515 => 270,  513 => 269,  505 => 266,  501 => 264,  492 => 258,  489 => 257,  487 => 256,  479 => 251,  475 => 250,  471 => 249,  467 => 248,  461 => 245,  455 => 241,  453 => 240,  446 => 235,  435 => 229,  433 => 228,  421 => 221,  414 => 217,  410 => 215,  404 => 212,  401 => 211,  395 => 207,  393 => 206,  388 => 203,  386 => 202,  381 => 199,  379 => 198,  374 => 195,  372 => 194,  366 => 191,  360 => 188,  354 => 185,  348 => 182,  344 => 180,  339 => 179,  311 => 154,  294 => 140,  280 => 129,  267 => 119,  263 => 118,  259 => 117,  255 => 116,  238 => 102,  219 => 86,  202 => 72,  185 => 58,  168 => 44,  151 => 30,  134 => 16,  128 => 12,  115 => 11,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Planificaciones semanales{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Colaboraciones</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Planificaciones</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Page Header with Stats -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Planificaciones semanales</h1>
        <p class=\"text-gray-600 mt-1\">{{ total }} planificación(es) encontrada(s)</p>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-5 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Total</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.total }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Propuestos</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.proposed }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-yellow-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Modificados</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.modified }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmados</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.confirmed }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Rechazados</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.rejected }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"{{ search }}\"
                        placeholder=\"Nombre familia o cuidador...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                    <select
                        name=\"status\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todos los estados</option>
                        <option value=\"proposed\" {{ filters.status == 'proposed' ? 'selected' : '' }}>Propuesto</option>
                        <option value=\"modified\" {{ filters.status == 'modified' ? 'selected' : '' }}>Modificado</option>
                        <option value=\"confirmed\" {{ filters.status == 'confirmed' ? 'selected' : '' }}>Confirmado</option>
                        <option value=\"rejected\" {{ filters.status == 'rejected' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Fecha de inicio (desde)</label>
                    <input
                        type=\"date\"
                        name=\"date_from\"
                        value=\"{{ filters.date_from }}\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Fecha de inicio (hasta)</label>
                    <input
                        type=\"date\"
                        name=\"date_to\"
                        value=\"{{ filters.date_to }}\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>
            </div>

            <div class=\"flex gap-3\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    Filtrar
                </button>
                <a
                    href=\"{{ path('admin_work_schedules') }}\"
                    class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                >
                    Reiniciar
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Familia</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Cuidador</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Fecha inicio</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Estado</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Creado el</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    {% for ws in workSchedules %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #{{ ws.id }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                {{ ws.family.fullName }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                {{ ws.caregiver.fullName }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ ws.startDate|date('d/m/Y') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if ws.status == 'proposed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        Propuesto
                                    </span>
                                {% elseif ws.status == 'modified' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        Modificado
                                    </span>
                                {% elseif ws.status == 'confirmed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Confirmado
                                    </span>
                                {% elseif ws.status == 'rejected' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Rechazado
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        {{ ws.status }}
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ ws.createdAt|date('d/m/Y') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"{{ path('admin_work_schedule_show', {id: ws.id}) }}\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Ver detalles →
                                </a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"7\" class=\"px-6 py-12 text-center text-gray-500\">
                                Ninguna planificación encontrada
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        {% if totalPages > 1 %}
            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Elementos por página:</label>
                    <select
                        onchange=\"window.location.href = '{{ path('admin_work_schedules', filters|merge({page: 1, search: search})) }}&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" {{ perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value=\"25\" {{ perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value=\"50\" {{ perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value=\"100\" {{ perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    {% if page > 1 %}
                        <a
                            href=\"{{ path('admin_work_schedules', filters|merge({page: page - 1, per_page: perPage, search: search})) }}\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Anterior
                        </a>
                    {% endif %}

                    <span class=\"px-4 py-2 text-gray-600\">
                        Página {{ page }} de {{ totalPages }}
                    </span>

                    {% if page < totalPages %}
                        <a
                            href=\"{{ path('admin_work_schedules', filters|merge({page: page + 1, per_page: perPage, search: search})) }}\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Siguiente →
                        </a>
                    {% endif %}
                </div>
            </div>
        {% endif %}
    </div>
</div>
{% endblock %}
", "admin/work_schedules/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/work_schedules/index.html.twig");
    }
}
