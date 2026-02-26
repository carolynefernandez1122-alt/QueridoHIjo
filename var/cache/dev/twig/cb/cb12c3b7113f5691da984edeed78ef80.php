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

/* admin/caregivers/show.html.twig */
class __TwigTemplate_a10f1c9de033e9f40e8a793288dda211 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/caregivers/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/caregivers/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 3, $this->source); })()), "fullName", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield "    <span class=\"text-gray-400\">Usuarios</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregivers");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Cuidadores</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 10, $this->source); })()), "fullName", [], "any", false, false, false, 10), "html", null, true);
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
        yield "<div class=\"space-y-6\" x-data=\"{ showCleanModal: false }\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 18, $this->source); })()), "fullName", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">Cuidador #";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 19, $this->source); })()), "id", [], "any", false, false, false, 19), "html", null, true);
        yield "</p>
        </div>

        <div class=\"flex gap-3 flex-wrap\">
            <a
                href=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_login_as", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 24, $this->source); })()), "id", [], "any", false, false, false, 24)]), "html", null, true);
        yield "\"
                class=\"px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium inline-flex items-center gap-2\"
            >
                🔐 Conectarse como este usuario
            </a>

            <form method=\"post\" action=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_toggle_verified", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 30, $this->source); })()), "id", [], "any", false, false, false, 30)]), "html", null, true);
        yield "\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("toggle-verified-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 31, $this->source); })()), "id", [], "any", false, false, false, 31))), "html", null, true);
        yield "\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 ";
        // line 34
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 34, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-yellow-600 hover:bg-yellow-700") : ("bg-green-600 hover:bg-green-700"));
        yield " text-white rounded-lg transition font-medium\"
                >
                    ";
        // line 36
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 36, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✗ Quitar verificación DNI") : ("✓ Verificar DNI"));
        yield "
                </button>
            </form>

            <form method=\"post\" action=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_toggle_email_verified", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40)]), "html", null, true);
        yield "\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("toggle-email-verified-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41))), "html", null, true);
        yield "\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 ";
        // line 44
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 44, $this->source); })()), "isVerified", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-gray-600 hover:bg-gray-700") : ("bg-blue-600 hover:bg-blue-700"));
        yield " text-white rounded-lg transition font-medium\"
                >
                    ";
        // line 46
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 46, $this->source); })()), "isVerified", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✗ Desverificar cuenta") : ("✓ Verificar cuenta"));
        yield "
                </button>
            </form>

            <form method=\"post\" action=\"";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar este cuidador?')\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-caregiver-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 51, $this->source); })()), "id", [], "any", false, false, false, 51))), "html", null, true);
        yield "\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
                >
                    🗑 Eliminar
                </button>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Collaborations</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 73, $this->source); })()), "collaborations", [], "any", false, false, false, 73), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Experiencia</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 87
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "yearsOfExperience", [], "any", true, true, false, 87) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 87, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 87)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 87, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 87), "html", null, true)) : (0));
        yield " años</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Tarif horaire</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 101
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "hourlyRate", [], "any", true, true, false, 101) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 101, $this->source); })()), "hourlyRate", [], "any", false, false, false, 101)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 101, $this->source); })()), "hourlyRate", [], "any", false, false, false, 101), "html", null, true)) : ("-"));
        yield "€</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Info Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Personal Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Información personal</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 117, $this->source); })()), "email", [], "any", false, false, false, 117), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">";
        // line 121
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "phone", [], "any", true, true, false, 121) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 121, $this->source); })()), "phone", [], "any", false, false, false, 121)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 121, $this->source); })()), "phone", [], "any", false, false, false, 121), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Dirección</p>
                    <p class=\"text-gray-900\">";
        // line 125
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "address", [], "any", true, true, false, 125) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 125, $this->source); })()), "address", [], "any", false, false, false, 125)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 125, $this->source); })()), "address", [], "any", false, false, false, 125), "html", null, true)) : ("-"));
        yield "</p>
                    <p class=\"text-sm text-gray-600\">";
        // line 126
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "postalCode", [], "any", true, true, false, 126) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 126, $this->source); })()), "postalCode", [], "any", false, false, false, 126)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 126, $this->source); })()), "postalCode", [], "any", false, false, false, 126), "html", null, true)) : (""));
        yield " ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "city", [], "any", true, true, false, 126) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 126, $this->source); })()), "city", [], "any", false, false, false, 126)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 126, $this->source); })()), "city", [], "any", false, false, false, 126), "html", null, true)) : (""));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Cuenta verificada</p>
                    <p class=\"text-gray-900\">";
        // line 130
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 130, $this->source); })()), "isVerified", [], "any", false, false, false, 130)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓ Sí") : ("✗ No"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Identidad verificada</p>
                    ";
        // line 134
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 134, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 134)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 135
            yield "                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                            ✓ Verificado
                        </span>
                    ";
        } else {
            // line 139
            yield "                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                            Pendiente
                        </span>
                    ";
        }
        // line 143
        yield "                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Documento de identidad (DNI)</p>
                    ";
        // line 146
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 146, $this->source); })()), "hasIdentityDocument", [], "any", false, false, false, 146)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 147
            yield "                        <a
                            href=\"";
            // line 148
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_view_identity_document", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 148, $this->source); })()), "id", [], "any", false, false, false, 148)]), "html", null, true);
            yield "\"
                            target=\"_blank\"
                            class=\"inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition font-medium\"
                        >
                            <svg class=\"w-4 h-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            Ver documento
                        </a>
                    ";
        } else {
            // line 159
            yield "                        <span class=\"text-sm text-gray-500 italic\">No ha subido documento</span>
                    ";
        }
        // line 161
        yield "                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Inscrito el</p>
                    <p class=\"text-gray-900\">";
        // line 164
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 164, $this->source); })()), "createdAt", [], "any", false, false, false, 164), "d/m/Y à H:i"), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <!-- Professional Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Información profesional</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Bio</p>
                    <p class=\"text-gray-900\">";
        // line 177
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "bio", [], "any", true, true, false, 177) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 177, $this->source); })()), "bio", [], "any", false, false, false, 177)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 177, $this->source); })()), "bio", [], "any", false, false, false, 177), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Servicios ofrecidos</p>
                    <div class=\"flex flex-wrap gap-2 mt-2\">
                        ";
        // line 182
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 182, $this->source); })()), "services", [], "any", false, false, false, 182));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
            // line 183
            yield "                            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800\">
                                ";
            // line 184
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "
                            </span>
                        ";
            $context['_iterated'] = true;
        }
        // line 186
        if (!$context['_iterated']) {
            // line 187
            yield "                            <p class=\"text-gray-500\">-</p>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['service'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 189
        yield "                    </div>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Idiomas</p>
                    <div class=\"flex flex-wrap gap-2 mt-2\">
                        ";
        // line 194
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 194, $this->source); })()), "languages", [], "any", false, false, false, 194));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
            // line 195
            yield "                            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800\">
                                ";
            // line 196
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["language"], "html", null, true);
            yield "
                            </span>
                        ";
            $context['_iterated'] = true;
        }
        // line 198
        if (!$context['_iterated']) {
            // line 199
            yield "                            <p class=\"text-gray-500\">-</p>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['language'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 201
        yield "                    </div>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Certificaciones</p>
                    ";
        // line 205
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 205, $this->source); })()), "certifications", [], "any", false, false, false, 205)) > 0)) {
            // line 206
            yield "                        <ul class=\"list-disc list-inside mt-2 text-gray-900\">
                            ";
            // line 207
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 207, $this->source); })()), "certifications", [], "any", false, false, false, 207));
            foreach ($context['_seq'] as $context["_key"] => $context["cert"]) {
                // line 208
                yield "                                <li>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cert"], "html", null, true);
                yield "</li>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['cert'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 210
            yield "                        </ul>
                    ";
        } else {
            // line 212
            yield "                        <p class=\"text-gray-500\">Ninguna certificación</p>
                    ";
        }
        // line 214
        yield "                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Perfil completo</p>
                    <p class=\"text-gray-900\">";
        // line 217
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 217, $this->source); })()), "isProfileComplete", [], "any", false, false, false, 217)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓ Sí") : ("✗ No"));
        yield "</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Availability -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200 flex items-center justify-between\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Disponibilidades</h3>
            ";
        // line 227
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "availability", [], "any", false, true, false, 227), "weekly", [], "any", true, true, false, 227) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 227, $this->source); })()), "availability", [], "any", false, false, false, 227), "weekly", [], "any", false, false, false, 227)) > 0))) {
            // line 228
            yield "                <button
                    @click=\"showCleanModal = true\"
                    type=\"button\"
                    class=\"px-4 py-2 bg-orange-600 text-white text-sm rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    🧹 Limpiar disponibilidad
                </button>
            ";
        }
        // line 236
        yield "        </div>
        <div class=\"px-6 py-4\">
            ";
        // line 238
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "availability", [], "any", false, true, false, 238), "weekly", [], "any", true, true, false, 238) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 238, $this->source); })()), "availability", [], "any", false, false, false, 238), "weekly", [], "any", false, false, false, 238)) > 0))) {
            // line 239
            yield "                <div class=\"grid grid-cols-7 gap-2\">
                    ";
            // line 240
            $context["days"] = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];
            // line 241
            yield "                    ";
            $context["dayLabels"] = ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"];
            // line 242
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 242, $this->source); })()));
            foreach ($context['_seq'] as $context["i"] => $context["day"]) {
                // line 243
                yield "                        <div class=\"text-center\">
                            <p class=\"text-xs font-semibold text-gray-600 mb-2\">";
                // line 244
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dayLabels"]) || array_key_exists("dayLabels", $context) ? $context["dayLabels"] : (function () { throw new RuntimeError('Variable "dayLabels" does not exist.', 244, $this->source); })()), $context["i"], [], "array", false, false, false, 244), "html", null, true);
                yield "</p>
                            ";
                // line 245
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "availability", [], "any", false, true, false, 245), "weekly", [], "any", false, true, false, 245), $context["day"], [], "array", true, true, false, 245)) {
                    // line 246
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 246, $this->source); })()), "availability", [], "any", false, false, false, 246), "weekly", [], "any", false, false, false, 246), $context["day"], [], "array", false, false, false, 246));
                    foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                        // line 247
                        yield "                                    <span class=\"inline-block px-2 py-1 text-xs bg-green-100 text-green-800 rounded mb-1\">
                                        ";
                        // line 248
                        if (((is_iterable($context["slot"]) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", true, true, false, 248)) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", true, true, false, 248))) {
                            // line 249
                            yield "                                            ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 249), "html", null, true);
                            yield " - ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 249), "html", null, true);
                            yield "
                                        ";
                        } else {
                            // line 251
                            yield "                                            ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $context["slot"]), "html", null, true);
                            yield "
                                        ";
                        }
                        // line 253
                        yield "                                    </span>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 255
                    yield "                            ";
                } else {
                    // line 256
                    yield "                                <span class=\"text-xs text-gray-400\">-</span>
                            ";
                }
                // line 258
                yield "                        </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['i'], $context['day'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 260
            yield "                </div>
            ";
        } else {
            // line 262
            yield "                <p class=\"text-gray-500\">Ninguna disponibilidad configurada</p>
            ";
        }
        // line 264
        yield "        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 270
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregivers");
        yield "\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>

    <!-- Modal de confirmación para limpiar disponibilidad -->
    <div x-show=\"showCleanModal\"
         x-cloak
         @click.self=\"showCleanModal = false\"
         @keydown.escape.window=\"showCleanModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 z-50 flex items-center justify-center p-4\"
         x-transition:enter=\"transition ease-out duration-200\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         x-transition:leave=\"transition ease-in duration-150\"
         x-transition:leave-start=\"opacity-100\"
         x-transition:leave-end=\"opacity-0\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\"
             @click.stop
             x-transition:enter=\"transition ease-out duration-200\"
             x-transition:enter-start=\"opacity-0 scale-95\"
             x-transition:enter-end=\"opacity-100 scale-100\"
             x-transition:leave=\"transition ease-in duration-150\"
             x-transition:leave-start=\"opacity-100 scale-100\"
             x-transition:leave-end=\"opacity-0 scale-95\">

            <!-- Header -->
            <div class=\"bg-orange-600 text-white px-6 py-4 rounded-t-lg flex items-center gap-3\">
                <div class=\"w-10 h-10 bg-white/20 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\"/>
                    </svg>
                </div>
                <h3 class=\"text-xl font-bold\">Confirmar acción</h3>
            </div>

            <!-- Body -->
            <div class=\"p-6\">
                <p class=\"text-gray-700 text-base mb-2\">
                    ¿Está seguro de que desea <strong>eliminar toda la disponibilidad</strong> de este cuidador?
                </p>
                <p class=\"text-sm text-gray-600\">
                    El cuidador <strong>";
        // line 315
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 315, $this->source); })()), "fullName", [], "any", false, false, false, 315), "html", null, true);
        yield "</strong> tendrá que volver a configurar su disponibilidad desde cero.
                </p>
            </div>

            <!-- Footer -->
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex items-center justify-end gap-3\">
                <button
                    @click=\"showCleanModal = false\"
                    type=\"button\"
                    class=\"px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium\"
                >
                    Cancelar
                </button>
                <form method=\"post\" action=\"";
        // line 328
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_clean_availability", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 328, $this->source); })()), "id", [], "any", false, false, false, 328)]), "html", null, true);
        yield "\" class=\"inline\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
        // line 329
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("clean-availability-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 329, $this->source); })()), "id", [], "any", false, false, false, 329))), "html", null, true);
        yield "\">
                    <button
                        type=\"submit\"
                        class=\"px-5 py-2.5 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Sí, eliminar disponibilidad
                    </button>
                </form>
            </div>
        </div>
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
        return "admin/caregivers/show.html.twig";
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
        return array (  668 => 329,  664 => 328,  648 => 315,  600 => 270,  592 => 264,  588 => 262,  584 => 260,  577 => 258,  573 => 256,  570 => 255,  563 => 253,  557 => 251,  549 => 249,  547 => 248,  544 => 247,  539 => 246,  537 => 245,  533 => 244,  530 => 243,  525 => 242,  522 => 241,  520 => 240,  517 => 239,  515 => 238,  511 => 236,  501 => 228,  499 => 227,  486 => 217,  481 => 214,  477 => 212,  473 => 210,  464 => 208,  460 => 207,  457 => 206,  455 => 205,  449 => 201,  442 => 199,  440 => 198,  433 => 196,  430 => 195,  425 => 194,  418 => 189,  411 => 187,  409 => 186,  402 => 184,  399 => 183,  394 => 182,  386 => 177,  370 => 164,  365 => 161,  361 => 159,  347 => 148,  344 => 147,  342 => 146,  337 => 143,  331 => 139,  325 => 135,  323 => 134,  316 => 130,  307 => 126,  303 => 125,  296 => 121,  289 => 117,  270 => 101,  253 => 87,  236 => 73,  211 => 51,  207 => 50,  200 => 46,  195 => 44,  189 => 41,  185 => 40,  178 => 36,  173 => 34,  167 => 31,  163 => 30,  154 => 24,  146 => 19,  142 => 18,  136 => 14,  123 => 13,  110 => 10,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}{{ caregiver.fullName }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Usuarios</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_caregivers') }}\" class=\"text-gray-400 hover:text-orange-600\">Cuidadores</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">{{ caregiver.fullName }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\" x-data=\"{ showCleanModal: false }\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">{{ caregiver.fullName }}</h1>
            <p class=\"text-gray-600 mt-1\">Cuidador #{{ caregiver.id }}</p>
        </div>

        <div class=\"flex gap-3 flex-wrap\">
            <a
                href=\"{{ path('admin_caregiver_login_as', {id: caregiver.id}) }}\"
                class=\"px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium inline-flex items-center gap-2\"
            >
                🔐 Conectarse como este usuario
            </a>

            <form method=\"post\" action=\"{{ path('admin_caregiver_toggle_verified', {id: caregiver.id}) }}\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('toggle-verified-' ~ caregiver.id) }}\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 {{ caregiver.isIdentityVerified ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded-lg transition font-medium\"
                >
                    {{ caregiver.isIdentityVerified ? '✗ Quitar verificación DNI' : '✓ Verificar DNI' }}
                </button>
            </form>

            <form method=\"post\" action=\"{{ path('admin_caregiver_toggle_email_verified', {id: caregiver.id}) }}\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('toggle-email-verified-' ~ caregiver.id) }}\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 {{ caregiver.isVerified ? 'bg-gray-600 hover:bg-gray-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white rounded-lg transition font-medium\"
                >
                    {{ caregiver.isVerified ? '✗ Desverificar cuenta' : '✓ Verificar cuenta' }}
                </button>
            </form>

            <form method=\"post\" action=\"{{ path('admin_caregiver_delete', {id: caregiver.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar este cuidador?')\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete-caregiver-' ~ caregiver.id) }}\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
                >
                    🗑 Eliminar
                </button>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Collaborations</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.collaborations }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Experiencia</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ caregiver.yearsOfExperience ?? 0 }} años</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Tarif horaire</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ caregiver.hourlyRate ?? '-' }}€</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Info Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Personal Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Información personal</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ caregiver.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">{{ caregiver.phone ?? '-' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Dirección</p>
                    <p class=\"text-gray-900\">{{ caregiver.address ?? '-' }}</p>
                    <p class=\"text-sm text-gray-600\">{{ caregiver.postalCode ?? '' }} {{ caregiver.city ?? '' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Cuenta verificada</p>
                    <p class=\"text-gray-900\">{{ caregiver.isVerified ? '✓ Sí' : '✗ No' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Identidad verificada</p>
                    {% if caregiver.isIdentityVerified %}
                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                            ✓ Verificado
                        </span>
                    {% else %}
                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                            Pendiente
                        </span>
                    {% endif %}
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Documento de identidad (DNI)</p>
                    {% if caregiver.hasIdentityDocument %}
                        <a
                            href=\"{{ path('admin_caregiver_view_identity_document', {id: caregiver.id}) }}\"
                            target=\"_blank\"
                            class=\"inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition font-medium\"
                        >
                            <svg class=\"w-4 h-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            Ver documento
                        </a>
                    {% else %}
                        <span class=\"text-sm text-gray-500 italic\">No ha subido documento</span>
                    {% endif %}
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Inscrito el</p>
                    <p class=\"text-gray-900\">{{ caregiver.createdAt|date('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Professional Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Información profesional</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Bio</p>
                    <p class=\"text-gray-900\">{{ caregiver.bio ?? '-' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Servicios ofrecidos</p>
                    <div class=\"flex flex-wrap gap-2 mt-2\">
                        {% for service in caregiver.services %}
                            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800\">
                                {{ service }}
                            </span>
                        {% else %}
                            <p class=\"text-gray-500\">-</p>
                        {% endfor %}
                    </div>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Idiomas</p>
                    <div class=\"flex flex-wrap gap-2 mt-2\">
                        {% for language in caregiver.languages %}
                            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800\">
                                {{ language }}
                            </span>
                        {% else %}
                            <p class=\"text-gray-500\">-</p>
                        {% endfor %}
                    </div>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Certificaciones</p>
                    {% if caregiver.certifications|length > 0 %}
                        <ul class=\"list-disc list-inside mt-2 text-gray-900\">
                            {% for cert in caregiver.certifications %}
                                <li>{{ cert }}</li>
                            {% endfor %}
                        </ul>
                    {% else %}
                        <p class=\"text-gray-500\">Ninguna certificación</p>
                    {% endif %}
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Perfil completo</p>
                    <p class=\"text-gray-900\">{{ caregiver.isProfileComplete ? '✓ Sí' : '✗ No' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Availability -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200 flex items-center justify-between\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Disponibilidades</h3>
            {% if caregiver.availability.weekly is defined and caregiver.availability.weekly|length > 0 %}
                <button
                    @click=\"showCleanModal = true\"
                    type=\"button\"
                    class=\"px-4 py-2 bg-orange-600 text-white text-sm rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    🧹 Limpiar disponibilidad
                </button>
            {% endif %}
        </div>
        <div class=\"px-6 py-4\">
            {% if caregiver.availability.weekly is defined and caregiver.availability.weekly|length > 0 %}
                <div class=\"grid grid-cols-7 gap-2\">
                    {% set days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] %}
                    {% set dayLabels = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] %}
                    {% for i, day in days %}
                        <div class=\"text-center\">
                            <p class=\"text-xs font-semibold text-gray-600 mb-2\">{{ dayLabels[i] }}</p>
                            {% if caregiver.availability.weekly[day] is defined %}
                                {% for slot in caregiver.availability.weekly[day] %}
                                    <span class=\"inline-block px-2 py-1 text-xs bg-green-100 text-green-800 rounded mb-1\">
                                        {% if slot is iterable and slot.startTime is defined and slot.endTime is defined %}
                                            {{ slot.startTime }} - {{ slot.endTime }}
                                        {% else %}
                                            {{ slot|capitalize }}
                                        {% endif %}
                                    </span>
                                {% endfor %}
                            {% else %}
                                <span class=\"text-xs text-gray-400\">-</span>
                            {% endif %}
                        </div>
                    {% endfor %}
                </div>
            {% else %}
                <p class=\"text-gray-500\">Ninguna disponibilidad configurada</p>
            {% endif %}
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_caregivers') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>

    <!-- Modal de confirmación para limpiar disponibilidad -->
    <div x-show=\"showCleanModal\"
         x-cloak
         @click.self=\"showCleanModal = false\"
         @keydown.escape.window=\"showCleanModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 z-50 flex items-center justify-center p-4\"
         x-transition:enter=\"transition ease-out duration-200\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         x-transition:leave=\"transition ease-in duration-150\"
         x-transition:leave-start=\"opacity-100\"
         x-transition:leave-end=\"opacity-0\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\"
             @click.stop
             x-transition:enter=\"transition ease-out duration-200\"
             x-transition:enter-start=\"opacity-0 scale-95\"
             x-transition:enter-end=\"opacity-100 scale-100\"
             x-transition:leave=\"transition ease-in duration-150\"
             x-transition:leave-start=\"opacity-100 scale-100\"
             x-transition:leave-end=\"opacity-0 scale-95\">

            <!-- Header -->
            <div class=\"bg-orange-600 text-white px-6 py-4 rounded-t-lg flex items-center gap-3\">
                <div class=\"w-10 h-10 bg-white/20 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\"/>
                    </svg>
                </div>
                <h3 class=\"text-xl font-bold\">Confirmar acción</h3>
            </div>

            <!-- Body -->
            <div class=\"p-6\">
                <p class=\"text-gray-700 text-base mb-2\">
                    ¿Está seguro de que desea <strong>eliminar toda la disponibilidad</strong> de este cuidador?
                </p>
                <p class=\"text-sm text-gray-600\">
                    El cuidador <strong>{{ caregiver.fullName }}</strong> tendrá que volver a configurar su disponibilidad desde cero.
                </p>
            </div>

            <!-- Footer -->
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex items-center justify-end gap-3\">
                <button
                    @click=\"showCleanModal = false\"
                    type=\"button\"
                    class=\"px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium\"
                >
                    Cancelar
                </button>
                <form method=\"post\" action=\"{{ path('admin_caregiver_clean_availability', {id: caregiver.id}) }}\" class=\"inline\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('clean-availability-' ~ caregiver.id) }}\">
                    <button
                        type=\"submit\"
                        class=\"px-5 py-2.5 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Sí, eliminar disponibilidad
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "admin/caregivers/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/caregivers/show.html.twig");
    }
}
