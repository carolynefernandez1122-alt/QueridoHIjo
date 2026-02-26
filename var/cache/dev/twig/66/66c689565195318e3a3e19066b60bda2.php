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

/* admin/work_schedules/show.html.twig */
class __TwigTemplate_1b99a5c4b7d4ceafadd6b0fe4d17acc6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/work_schedules/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/work_schedules/show.html.twig"));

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

        yield "Planificación #";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 3, $this->source); })()), "id", [], "any", false, false, false, 3), "html", null, true);
        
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
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Planificaciones</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10), "html", null, true);
        yield "</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 13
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

        // line 14
        yield "<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Planificación #";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 18, $this->source); })()), "id", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">
                ";
        // line 20
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 20, $this->source); })()), "status", [], "any", false, false, false, 20) == "proposed")) {
            // line 21
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                        Propuesto
                    </span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 24
(isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 24, $this->source); })()), "status", [], "any", false, false, false, 24) == "modified")) {
            // line 25
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                        Modificado
                    </span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 28
(isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 28, $this->source); })()), "status", [], "any", false, false, false, 28) == "confirmed")) {
            // line 29
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                        Confirmado
                    </span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 32
(isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 32, $this->source); })()), "status", [], "any", false, false, false, 32) == "rejected")) {
            // line 33
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                        Rechazado
                    </span>
                ";
        }
        // line 37
        yield "            </p>
        </div>

        <form method=\"post\" action=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedule_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro de que deseas eliminar esta planificación?')\">
            <button
                type=\"submit\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
            >
                🗑 Eliminar
            </button>
        </form>
    </div>

    <!-- Main Info Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Famille Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Familia</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 60, $this->source); })()), "family", [], "any", false, false, false, 60), "fullName", [], "any", false, false, false, 60), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 64, $this->source); })()), "family", [], "any", false, false, false, 64), "email", [], "any", false, false, false, 64), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">";
        // line 68
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "family", [], "any", false, true, false, 68), "phone", [], "any", true, true, false, 68) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 68, $this->source); })()), "family", [], "any", false, false, false, 68), "phone", [], "any", false, false, false, 68)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 68, $this->source); })()), "family", [], "any", false, false, false, 68), "phone", [], "any", false, false, false, 68), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                ";
        // line 70
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 70, $this->source); })()), "familyMessage", [], "any", false, false, false, 70)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 71
            yield "                    <div class=\"pt-3 border-t\">
                        <p class=\"text-sm font-medium text-gray-600\">Mensaje de la familia</p>
                        <p class=\"text-gray-900 mt-1\">";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 73, $this->source); })()), "familyMessage", [], "any", false, false, false, 73), "html", null, true);
            yield "</p>
                    </div>
                ";
        }
        // line 76
        yield "                <div class=\"pt-3 border-t\">
                    <a
                        href=\"";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 78, $this->source); })()), "family", [], "any", false, false, false, 78), "id", [], "any", false, false, false, 78)]), "html", null, true);
        yield "\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Ver perfil completo →
                    </a>
                </div>
            </div>
        </div>

        <!-- Cuidador Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Cuidador</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">";
        // line 95
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 95, $this->source); })()), "caregiver", [], "any", false, false, false, 95), "fullName", [], "any", false, false, false, 95), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 99
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 99, $this->source); })()), "caregiver", [], "any", false, false, false, 99), "email", [], "any", false, false, false, 99), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">";
        // line 103
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "caregiver", [], "any", false, true, false, 103), "phone", [], "any", true, true, false, 103) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 103, $this->source); })()), "caregiver", [], "any", false, false, false, 103), "phone", [], "any", false, false, false, 103)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 103, $this->source); })()), "caregiver", [], "any", false, false, false, 103), "phone", [], "any", false, false, false, 103), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                ";
        // line 105
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 105, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 106
            yield "                    <div class=\"pt-3 border-t\">
                        <p class=\"text-sm font-medium text-gray-600\">Mensaje del cuidador</p>
                        <p class=\"text-gray-900 mt-1\">";
            // line 108
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 108, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 108), "html", null, true);
            yield "</p>
                    </div>
                ";
        }
        // line 111
        yield "                <div class=\"pt-3 border-t\">
                    <a
                        href=\"";
        // line 113
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 113, $this->source); })()), "caregiver", [], "any", false, false, false, 113), "id", [], "any", false, false, false, 113)]), "html", null, true);
        yield "\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Ver perfil completo →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Planning Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Información de la planificación</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Fecha de inicio</p>
                    <p class=\"text-gray-900\">";
        // line 132
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 132, $this->source); })()), "startDate", [], "any", false, false, false, 132), "d/m/Y"), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Creado el</p>
                    <p class=\"text-gray-900\">";
        // line 136
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 136, $this->source); })()), "createdAt", [], "any", false, false, false, 136), "d/m/Y à H:i"), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Modificado el</p>
                    <p class=\"text-gray-900\">";
        // line 140
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 140, $this->source); })()), "updatedAt", [], "any", false, false, false, 140), "d/m/Y à H:i"), "html", null, true);
        yield "</p>
                </div>
            </div>
            ";
        // line 143
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 143, $this->source); })()), "nextReviewDate", [], "any", false, false, false, 143)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 144
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Próxima revisión</p>
                    <p class=\"text-gray-900\">";
            // line 146
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 146, $this->source); })()), "nextReviewDate", [], "any", false, false, false, 146), "d/m/Y"), "html", null, true);
            yield "</p>
                </div>
            ";
        }
        // line 149
        yield "        </div>
    </div>

    <!-- Weekly Schedule -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Horarios semanales</h3>
        </div>
        <div class=\"px-6 py-4\">
            ";
        // line 158
        $context["scheduleData"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 158, $this->source); })()), "schedule", [], "any", false, false, false, 158);
        // line 159
        yield "            ";
        $context["schedule"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["scheduleData"] ?? null), "weekly", [], "any", true, true, false, 159)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["scheduleData"]) || array_key_exists("scheduleData", $context) ? $context["scheduleData"] : (function () { throw new RuntimeError('Variable "scheduleData" does not exist.', 159, $this->source); })()), "weekly", [], "any", false, false, false, 159)) : ((isset($context["scheduleData"]) || array_key_exists("scheduleData", $context) ? $context["scheduleData"] : (function () { throw new RuntimeError('Variable "scheduleData" does not exist.', 159, $this->source); })())));
        // line 160
        yield "            ";
        $context["days"] = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];
        // line 161
        yield "            ";
        $context["dayLabels"] = ["monday" => "Lundi", "tuesday" => "Mardi", "wednesday" => "Mercredi", "thursday" => "Jeudi", "friday" => "Vendredi", "saturday" => "Samedi", "sunday" => "Dimanche"];
        // line 162
        yield "
            ";
        // line 163
        $context["hasSchedule"] = false;
        // line 164
        yield "            ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 164, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["day"]) {
            // line 165
            yield "                ";
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["schedule"] ?? null), $context["day"], [], "array", true, true, false, 165) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["schedule"]) || array_key_exists("schedule", $context) ? $context["schedule"] : (function () { throw new RuntimeError('Variable "schedule" does not exist.', 165, $this->source); })()), $context["day"], [], "array", false, false, false, 165)) > 0))) {
                // line 166
                yield "                    ";
                $context["hasSchedule"] = true;
                // line 167
                yield "                ";
            }
            // line 168
            yield "            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['day'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 169
        yield "
            ";
        // line 170
        if ((($tmp = (isset($context["hasSchedule"]) || array_key_exists("hasSchedule", $context) ? $context["hasSchedule"] : (function () { throw new RuntimeError('Variable "hasSchedule" does not exist.', 170, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 171
            yield "                <div class=\"space-y-3\">
                    ";
            // line 172
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 172, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["day"]) {
                // line 173
                yield "                        ";
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["schedule"] ?? null), $context["day"], [], "array", true, true, false, 173) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["schedule"]) || array_key_exists("schedule", $context) ? $context["schedule"] : (function () { throw new RuntimeError('Variable "schedule" does not exist.', 173, $this->source); })()), $context["day"], [], "array", false, false, false, 173)) > 0))) {
                    // line 174
                    yield "                            <div class=\"flex items-start gap-4 p-3 bg-gray-50 rounded-lg\">
                                <div class=\"w-24 flex-shrink-0\">
                                    <span class=\"font-semibold text-gray-900\">";
                    // line 176
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dayLabels"]) || array_key_exists("dayLabels", $context) ? $context["dayLabels"] : (function () { throw new RuntimeError('Variable "dayLabels" does not exist.', 176, $this->source); })()), $context["day"], [], "array", false, false, false, 176), "html", null, true);
                    yield "</span>
                                </div>
                                <div class=\"flex-1 flex flex-wrap gap-2\">
                                    ";
                    // line 179
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["schedule"]) || array_key_exists("schedule", $context) ? $context["schedule"] : (function () { throw new RuntimeError('Variable "schedule" does not exist.', 179, $this->source); })()), $context["day"], [], "array", false, false, false, 179));
                    foreach ($context['_seq'] as $context["slotKey"] => $context["slot"]) {
                        // line 180
                        yield "                                        <span class=\"inline-flex items-center px-3 py-1 rounded text-sm font-medium bg-purple-100 text-purple-800\">
                                            ";
                        // line 181
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 181), "html", null, true);
                        yield " - ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 181), "html", null, true);
                        yield "
                                            ";
                        // line 182
                        if (CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "hours", [], "any", true, true, false, 182)) {
                            // line 183
                            yield "                                                <span class=\"ml-2 text-xs text-purple-600\">(";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "hours", [], "any", false, false, false, 183), "html", null, true);
                            yield "h)</span>
                                            ";
                        }
                        // line 185
                        yield "                                        </span>
                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['slotKey'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 187
                    yield "                                </div>
                            </div>
                        ";
                }
                // line 190
                yield "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['day'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 191
            yield "                </div>
            ";
        } else {
            // line 193
            yield "                <div class=\"text-center py-8 text-gray-500\">
                    <svg class=\"w-12 h-12 mx-auto mb-3 text-gray-400\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\"/>
                    </svg>
                    <p>Ningún horario semanal definido</p>
                </div>
            ";
        }
        // line 200
        yield "        </div>
    </div>

    <!-- Caregiver Modifications (if any) -->
    ";
        // line 204
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 204, $this->source); })()), "caregiverModifications", [], "any", false, false, false, 204)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 205
            yield "        ";
            $context["modificationsData"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 205, $this->source); })()), "caregiverModifications", [], "any", false, false, false, 205);
            // line 206
            yield "        ";
            $context["modifications"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["modificationsData"] ?? null), "weekly", [], "any", true, true, false, 206)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["modificationsData"]) || array_key_exists("modificationsData", $context) ? $context["modificationsData"] : (function () { throw new RuntimeError('Variable "modificationsData" does not exist.', 206, $this->source); })()), "weekly", [], "any", false, false, false, 206)) : ((isset($context["modificationsData"]) || array_key_exists("modificationsData", $context) ? $context["modificationsData"] : (function () { throw new RuntimeError('Variable "modificationsData" does not exist.', 206, $this->source); })())));
            // line 207
            yield "
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Modificaciones propuestas por el cuidador</h3>
            </div>
            <div class=\"px-6 py-4\">
                <div class=\"space-y-3\">
                    ";
            // line 214
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 214, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["day"]) {
                // line 215
                yield "                        ";
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["modifications"] ?? null), $context["day"], [], "array", true, true, false, 215) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["modifications"]) || array_key_exists("modifications", $context) ? $context["modifications"] : (function () { throw new RuntimeError('Variable "modifications" does not exist.', 215, $this->source); })()), $context["day"], [], "array", false, false, false, 215)) > 0))) {
                    // line 216
                    yield "                            <div class=\"flex items-start gap-4 p-3 bg-yellow-50 rounded-lg\">
                                <div class=\"w-24 flex-shrink-0\">
                                    <span class=\"font-semibold text-gray-900\">";
                    // line 218
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dayLabels"]) || array_key_exists("dayLabels", $context) ? $context["dayLabels"] : (function () { throw new RuntimeError('Variable "dayLabels" does not exist.', 218, $this->source); })()), $context["day"], [], "array", false, false, false, 218), "html", null, true);
                    yield "</span>
                                </div>
                                <div class=\"flex-1 flex flex-wrap gap-2\">
                                    ";
                    // line 221
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["modifications"]) || array_key_exists("modifications", $context) ? $context["modifications"] : (function () { throw new RuntimeError('Variable "modifications" does not exist.', 221, $this->source); })()), $context["day"], [], "array", false, false, false, 221));
                    foreach ($context['_seq'] as $context["slotKey"] => $context["slot"]) {
                        // line 222
                        yield "                                        <span class=\"inline-flex items-center px-3 py-1 rounded text-sm font-medium bg-yellow-200 text-yellow-900\">
                                            ";
                        // line 223
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 223), "html", null, true);
                        yield " - ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 223), "html", null, true);
                        yield "
                                            ";
                        // line 224
                        if (CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "hours", [], "any", true, true, false, 224)) {
                            // line 225
                            yield "                                                <span class=\"ml-2 text-xs\">(";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "hours", [], "any", false, false, false, 225), "html", null, true);
                            yield "h)</span>
                                            ";
                        }
                        // line 227
                        yield "                                        </span>
                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['slotKey'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 229
                    yield "                                </div>
                            </div>
                        ";
                }
                // line 232
                yield "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['day'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 233
            yield "                </div>
            </div>
        </div>
    ";
        }
        // line 237
        yield "
    <!-- History -->
    ";
        // line 239
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 239, $this->source); })()), "history", [], "any", false, false, false, 239)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 240
            yield "        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Historial de acciones</h3>
            </div>
            <div class=\"px-6 py-4\">
                <div class=\"space-y-3\">
                    ";
            // line 246
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::reverse($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 246, $this->source); })()), "history", [], "any", false, false, false, 246)));
            foreach ($context['_seq'] as $context["_key"] => $context["entry"]) {
                // line 247
                yield "                        <div class=\"flex gap-4 p-3 bg-gray-50 rounded-lg\">
                            <div class=\"flex-shrink-0\">
                                ";
                // line 249
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "action", [], "any", false, false, false, 249) == "proposed")) {
                    // line 250
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800\">
                                        Propuesto
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 253
$context["entry"], "action", [], "any", false, false, false, 253) == "modified")) {
                    // line 254
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        Modificado
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 257
$context["entry"], "action", [], "any", false, false, false, 257) == "accepted")) {
                    // line 258
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800\">
                                        Aceptado
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 261
$context["entry"], "action", [], "any", false, false, false, 261) == "rejected")) {
                    // line 262
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800\">
                                        Rechazado
                                    </span>
                                ";
                }
                // line 266
                yield "                            </div>
                            <div class=\"flex-1\">
                                <p class=\"text-sm text-gray-900\">
                                    <span class=\"font-medium\">";
                // line 269
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", true, true, false, 269) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 269)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 269), "html", null, true)) : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "by", [], "any", true, true, false, 269) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "by", [], "any", false, false, false, 269)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "by", [], "any", false, false, false, 269), "html", null, true)) : ("Usuario"))));
                yield "</span>
                                    ";
                // line 270
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "message", [], "any", true, true, false, 270) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "message", [], "any", false, false, false, 270)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "message", [], "any", false, false, false, 270), "html", null, true)) : (""));
                yield "
                                </p>
                                <p class=\"text-xs text-gray-500 mt-1\">";
                // line 272
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "timestamp", [], "any", false, false, false, 272), "d/m/Y à H:i"), "html", null, true);
                yield "</p>
                            </div>
                        </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['entry'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 276
            yield "                </div>
            </div>
        </div>
    ";
        }
        // line 280
        yield "
    <!-- Status Change -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Cambiar el estado</h3>
        </div>
        <div class=\"px-6 py-4\">
            <form method=\"post\" action=\"";
        // line 287
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedule_change_status", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 287, $this->source); })()), "id", [], "any", false, false, false, 287)]), "html", null, true);
        yield "\">
                <div class=\"flex items-end gap-4\">
                    <div class=\"flex-1\">
                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nuevo estado</label>
                        <select
                            name=\"status\"
                            class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                        >
                            <option value=\"proposed\" ";
        // line 295
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 295, $this->source); })()), "status", [], "any", false, false, false, 295) == "proposed")) ? ("selected") : (""));
        yield ">Propuesto</option>
                            <option value=\"modified\" ";
        // line 296
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 296, $this->source); })()), "status", [], "any", false, false, false, 296) == "modified")) ? ("selected") : (""));
        yield ">Modificado</option>
                            <option value=\"confirmed\" ";
        // line 297
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 297, $this->source); })()), "status", [], "any", false, false, false, 297) == "confirmed")) ? ("selected") : (""));
        yield ">Confirmado</option>
                            <option value=\"rejected\" ";
        // line 298
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 298, $this->source); })()), "status", [], "any", false, false, false, 298) == "rejected")) ? ("selected") : (""));
        yield ">Rechazado</option>
                        </select>
                    </div>
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 315
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules");
        yield "\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>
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
        return "admin/work_schedules/show.html.twig";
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
        return array (  691 => 315,  671 => 298,  667 => 297,  663 => 296,  659 => 295,  648 => 287,  639 => 280,  633 => 276,  623 => 272,  618 => 270,  614 => 269,  609 => 266,  603 => 262,  601 => 261,  596 => 258,  594 => 257,  589 => 254,  587 => 253,  582 => 250,  580 => 249,  576 => 247,  572 => 246,  564 => 240,  562 => 239,  558 => 237,  552 => 233,  546 => 232,  541 => 229,  534 => 227,  528 => 225,  526 => 224,  520 => 223,  517 => 222,  513 => 221,  507 => 218,  503 => 216,  500 => 215,  496 => 214,  487 => 207,  484 => 206,  481 => 205,  479 => 204,  473 => 200,  464 => 193,  460 => 191,  454 => 190,  449 => 187,  442 => 185,  436 => 183,  434 => 182,  428 => 181,  425 => 180,  421 => 179,  415 => 176,  411 => 174,  408 => 173,  404 => 172,  401 => 171,  399 => 170,  396 => 169,  390 => 168,  387 => 167,  384 => 166,  381 => 165,  376 => 164,  374 => 163,  371 => 162,  368 => 161,  365 => 160,  362 => 159,  360 => 158,  349 => 149,  343 => 146,  339 => 144,  337 => 143,  331 => 140,  324 => 136,  317 => 132,  295 => 113,  291 => 111,  285 => 108,  281 => 106,  279 => 105,  274 => 103,  267 => 99,  260 => 95,  240 => 78,  236 => 76,  230 => 73,  226 => 71,  224 => 70,  219 => 68,  212 => 64,  205 => 60,  182 => 40,  177 => 37,  171 => 33,  169 => 32,  164 => 29,  162 => 28,  157 => 25,  155 => 24,  150 => 21,  148 => 20,  143 => 18,  137 => 14,  124 => 13,  111 => 10,  106 => 8,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Planificación #{{ workSchedule.id }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Colaboraciones</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_work_schedules') }}\" class=\"text-gray-400 hover:text-orange-600\">Planificaciones</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#{{ workSchedule.id }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Planificación #{{ workSchedule.id }}</h1>
            <p class=\"text-gray-600 mt-1\">
                {% if workSchedule.status == 'proposed' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                        Propuesto
                    </span>
                {% elseif workSchedule.status == 'modified' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                        Modificado
                    </span>
                {% elseif workSchedule.status == 'confirmed' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                        Confirmado
                    </span>
                {% elseif workSchedule.status == 'rejected' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                        Rechazado
                    </span>
                {% endif %}
            </p>
        </div>

        <form method=\"post\" action=\"{{ path('admin_work_schedule_delete', {id: workSchedule.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro de que deseas eliminar esta planificación?')\">
            <button
                type=\"submit\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
            >
                🗑 Eliminar
            </button>
        </form>
    </div>

    <!-- Main Info Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Famille Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Familia</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">{{ workSchedule.family.fullName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ workSchedule.family.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">{{ workSchedule.family.phone ?? '-' }}</p>
                </div>
                {% if workSchedule.familyMessage %}
                    <div class=\"pt-3 border-t\">
                        <p class=\"text-sm font-medium text-gray-600\">Mensaje de la familia</p>
                        <p class=\"text-gray-900 mt-1\">{{ workSchedule.familyMessage }}</p>
                    </div>
                {% endif %}
                <div class=\"pt-3 border-t\">
                    <a
                        href=\"{{ path('admin_family_show', {id: workSchedule.family.id}) }}\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Ver perfil completo →
                    </a>
                </div>
            </div>
        </div>

        <!-- Cuidador Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Cuidador</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">{{ workSchedule.caregiver.fullName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ workSchedule.caregiver.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">{{ workSchedule.caregiver.phone ?? '-' }}</p>
                </div>
                {% if workSchedule.caregiverMessage %}
                    <div class=\"pt-3 border-t\">
                        <p class=\"text-sm font-medium text-gray-600\">Mensaje del cuidador</p>
                        <p class=\"text-gray-900 mt-1\">{{ workSchedule.caregiverMessage }}</p>
                    </div>
                {% endif %}
                <div class=\"pt-3 border-t\">
                    <a
                        href=\"{{ path('admin_caregiver_show', {id: workSchedule.caregiver.id}) }}\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Ver perfil completo →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Planning Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Información de la planificación</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Fecha de inicio</p>
                    <p class=\"text-gray-900\">{{ workSchedule.startDate|date('d/m/Y') }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Creado el</p>
                    <p class=\"text-gray-900\">{{ workSchedule.createdAt|date('d/m/Y à H:i') }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Modificado el</p>
                    <p class=\"text-gray-900\">{{ workSchedule.updatedAt|date('d/m/Y à H:i') }}</p>
                </div>
            </div>
            {% if workSchedule.nextReviewDate %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Próxima revisión</p>
                    <p class=\"text-gray-900\">{{ workSchedule.nextReviewDate|date('d/m/Y') }}</p>
                </div>
            {% endif %}
        </div>
    </div>

    <!-- Weekly Schedule -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Horarios semanales</h3>
        </div>
        <div class=\"px-6 py-4\">
            {% set scheduleData = workSchedule.schedule %}
            {% set schedule = scheduleData.weekly is defined ? scheduleData.weekly : scheduleData %}
            {% set days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] %}
            {% set dayLabels = {'monday': 'Lundi', 'tuesday': 'Mardi', 'wednesday': 'Mercredi', 'thursday': 'Jeudi', 'friday': 'Vendredi', 'saturday': 'Samedi', 'sunday': 'Dimanche'} %}

            {% set hasSchedule = false %}
            {% for day in days %}
                {% if schedule[day] is defined and schedule[day]|length > 0 %}
                    {% set hasSchedule = true %}
                {% endif %}
            {% endfor %}

            {% if hasSchedule %}
                <div class=\"space-y-3\">
                    {% for day in days %}
                        {% if schedule[day] is defined and schedule[day]|length > 0 %}
                            <div class=\"flex items-start gap-4 p-3 bg-gray-50 rounded-lg\">
                                <div class=\"w-24 flex-shrink-0\">
                                    <span class=\"font-semibold text-gray-900\">{{ dayLabels[day] }}</span>
                                </div>
                                <div class=\"flex-1 flex flex-wrap gap-2\">
                                    {% for slotKey, slot in schedule[day] %}
                                        <span class=\"inline-flex items-center px-3 py-1 rounded text-sm font-medium bg-purple-100 text-purple-800\">
                                            {{ slot.startTime }} - {{ slot.endTime }}
                                            {% if slot.hours is defined %}
                                                <span class=\"ml-2 text-xs text-purple-600\">({{ slot.hours }}h)</span>
                                            {% endif %}
                                        </span>
                                    {% endfor %}
                                </div>
                            </div>
                        {% endif %}
                    {% endfor %}
                </div>
            {% else %}
                <div class=\"text-center py-8 text-gray-500\">
                    <svg class=\"w-12 h-12 mx-auto mb-3 text-gray-400\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\"/>
                    </svg>
                    <p>Ningún horario semanal definido</p>
                </div>
            {% endif %}
        </div>
    </div>

    <!-- Caregiver Modifications (if any) -->
    {% if workSchedule.caregiverModifications %}
        {% set modificationsData = workSchedule.caregiverModifications %}
        {% set modifications = modificationsData.weekly is defined ? modificationsData.weekly : modificationsData %}

        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Modificaciones propuestas por el cuidador</h3>
            </div>
            <div class=\"px-6 py-4\">
                <div class=\"space-y-3\">
                    {% for day in days %}
                        {% if modifications[day] is defined and modifications[day]|length > 0 %}
                            <div class=\"flex items-start gap-4 p-3 bg-yellow-50 rounded-lg\">
                                <div class=\"w-24 flex-shrink-0\">
                                    <span class=\"font-semibold text-gray-900\">{{ dayLabels[day] }}</span>
                                </div>
                                <div class=\"flex-1 flex flex-wrap gap-2\">
                                    {% for slotKey, slot in modifications[day] %}
                                        <span class=\"inline-flex items-center px-3 py-1 rounded text-sm font-medium bg-yellow-200 text-yellow-900\">
                                            {{ slot.startTime }} - {{ slot.endTime }}
                                            {% if slot.hours is defined %}
                                                <span class=\"ml-2 text-xs\">({{ slot.hours }}h)</span>
                                            {% endif %}
                                        </span>
                                    {% endfor %}
                                </div>
                            </div>
                        {% endif %}
                    {% endfor %}
                </div>
            </div>
        </div>
    {% endif %}

    <!-- History -->
    {% if workSchedule.history %}
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Historial de acciones</h3>
            </div>
            <div class=\"px-6 py-4\">
                <div class=\"space-y-3\">
                    {% for entry in workSchedule.history|reverse %}
                        <div class=\"flex gap-4 p-3 bg-gray-50 rounded-lg\">
                            <div class=\"flex-shrink-0\">
                                {% if entry.action == 'proposed' %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800\">
                                        Propuesto
                                    </span>
                                {% elseif entry.action == 'modified' %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        Modificado
                                    </span>
                                {% elseif entry.action == 'accepted' %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800\">
                                        Aceptado
                                    </span>
                                {% elseif entry.action == 'rejected' %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800\">
                                        Rechazado
                                    </span>
                                {% endif %}
                            </div>
                            <div class=\"flex-1\">
                                <p class=\"text-sm text-gray-900\">
                                    <span class=\"font-medium\">{{ entry.actor ?? entry.by ?? 'Usuario' }}</span>
                                    {{ entry.message ?? '' }}
                                </p>
                                <p class=\"text-xs text-gray-500 mt-1\">{{ entry.timestamp|date('d/m/Y à H:i') }}</p>
                            </div>
                        </div>
                    {% endfor %}
                </div>
            </div>
        </div>
    {% endif %}

    <!-- Status Change -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Cambiar el estado</h3>
        </div>
        <div class=\"px-6 py-4\">
            <form method=\"post\" action=\"{{ path('admin_work_schedule_change_status', {id: workSchedule.id}) }}\">
                <div class=\"flex items-end gap-4\">
                    <div class=\"flex-1\">
                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nuevo estado</label>
                        <select
                            name=\"status\"
                            class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                        >
                            <option value=\"proposed\" {{ workSchedule.status == 'proposed' ? 'selected' : '' }}>Propuesto</option>
                            <option value=\"modified\" {{ workSchedule.status == 'modified' ? 'selected' : '' }}>Modificado</option>
                            <option value=\"confirmed\" {{ workSchedule.status == 'confirmed' ? 'selected' : '' }}>Confirmado</option>
                            <option value=\"rejected\" {{ workSchedule.status == 'rejected' ? 'selected' : '' }}>Rechazado</option>
                        </select>
                    </div>
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_work_schedules') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>
</div>
{% endblock %}
", "admin/work_schedules/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/work_schedules/show.html.twig");
    }
}
