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

/* admin/families/show.html.twig */
class __TwigTemplate_79a18673a74ca32b2a7990346037ddf5 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/families/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/families/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 3, $this->source); })()), "fullName", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Familias</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 10, $this->source); })()), "fullName", [], "any", false, false, false, 10), "html", null, true);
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
            <h1 class=\"text-3xl font-bold text-gray-900\">";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 18, $this->source); })()), "fullName", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">Familia #";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 19, $this->source); })()), "id", [], "any", false, false, false, 19), "html", null, true);
        yield "</p>
        </div>

        <div class=\"flex gap-3 flex-wrap\">
            <a
                href=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_login_as", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 24, $this->source); })()), "id", [], "any", false, false, false, 24)]), "html", null, true);
        yield "\"
                class=\"px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium inline-flex items-center gap-2\"
            >
                🔐 Conectarse como este usuario
            </a>

            <form method=\"post\" action=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_toggle_verified", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 30, $this->source); })()), "id", [], "any", false, false, false, 30)]), "html", null, true);
        yield "\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("toggle-verified-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 31, $this->source); })()), "id", [], "any", false, false, false, 31))), "html", null, true);
        yield "\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 ";
        // line 34
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 34, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-yellow-600 hover:bg-yellow-700") : ("bg-green-600 hover:bg-green-700"));
        yield " text-white rounded-lg transition font-medium\"
                >
                    ";
        // line 36
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 36, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✗ Quitar verificación DNI") : ("✓ Verificar DNI"));
        yield "
                </button>
            </form>

            <form method=\"post\" action=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_toggle_email_verified", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40)]), "html", null, true);
        yield "\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("toggle-email-verified-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41))), "html", null, true);
        yield "\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 ";
        // line 44
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 44, $this->source); })()), "isVerified", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-gray-600 hover:bg-gray-700") : ("bg-blue-600 hover:bg-blue-700"));
        yield " text-white rounded-lg transition font-medium\"
                >
                    ";
        // line 46
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 46, $this->source); })()), "isVerified", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✗ Desverificar cuenta") : ("✓ Verificar cuenta"));
        yield "
                </button>
            </form>

            <form method=\"post\" action=\"";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar esta familia?')\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-family-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 51, $this->source); })()), "id", [], "any", false, false, false, 51))), "html", null, true);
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
    <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Collaborations actives</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 73, $this->source); })()), "collaborations", [], "any", false, false, false, 73), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-yellow-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Solicitudes pendientes</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 87
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 87, $this->source); })()), "pendingRequests", [], "any", false, false, false, 87), "html", null, true);
        yield "</p>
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
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 103, $this->source); })()), "email", [], "any", false, false, false, 103), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">";
        // line 107
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "phone", [], "any", true, true, false, 107) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 107, $this->source); })()), "phone", [], "any", false, false, false, 107)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 107, $this->source); })()), "phone", [], "any", false, false, false, 107), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Dirección</p>
                    <p class=\"text-gray-900\">";
        // line 111
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "address", [], "any", true, true, false, 111) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 111, $this->source); })()), "address", [], "any", false, false, false, 111)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 111, $this->source); })()), "address", [], "any", false, false, false, 111), "html", null, true)) : ("-"));
        yield "</p>
                    <p class=\"text-sm text-gray-600\">";
        // line 112
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "postalCode", [], "any", true, true, false, 112) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 112, $this->source); })()), "postalCode", [], "any", false, false, false, 112)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 112, $this->source); })()), "postalCode", [], "any", false, false, false, 112), "html", null, true)) : (""));
        yield " ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "city", [], "any", true, true, false, 112) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 112, $this->source); })()), "city", [], "any", false, false, false, 112)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 112, $this->source); })()), "city", [], "any", false, false, false, 112), "html", null, true)) : (""));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Cuenta verificada</p>
                    <p class=\"text-gray-900\">";
        // line 116
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 116, $this->source); })()), "isVerified", [], "any", false, false, false, 116)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓ Sí") : ("✗ No"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Identidad verificada</p>
                    ";
        // line 120
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 120, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 120)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 121
            yield "                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                            ✓ Verificado
                        </span>
                    ";
        } else {
            // line 125
            yield "                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                            Pendiente
                        </span>
                    ";
        }
        // line 129
        yield "                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Documento de identidad (DNI)</p>
                    ";
        // line 132
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 132, $this->source); })()), "hasIdentityDocument", [], "any", false, false, false, 132)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 133
            yield "                        <a
                            href=\"";
            // line 134
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_view_identity_document", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 134, $this->source); })()), "id", [], "any", false, false, false, 134)]), "html", null, true);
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
            // line 145
            yield "                        <span class=\"text-sm text-gray-500 italic\">No ha subido documento</span>
                    ";
        }
        // line 147
        yield "                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Inscrito el</p>
                    <p class=\"text-gray-900\">";
        // line 150
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 150, $this->source); })()), "createdAt", [], "any", false, false, false, 150), "d/m/Y à H:i"), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <!-- Needs Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Necesidades y situación</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Situación de la persona mayor</p>
                    <p class=\"text-gray-900\">
                        ";
        // line 164
        if (is_iterable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 164, $this->source); })()), "elderlySituation", [], "any", false, false, false, 164))) {
            // line 165
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 165, $this->source); })()), "elderlySituation", [], "any", false, false, false, 165), ", "), "html", null, true);
            yield "
                        ";
        } else {
            // line 167
            yield "                            ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "elderlySituation", [], "any", true, true, false, 167) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 167, $this->source); })()), "elderlySituation", [], "any", false, false, false, 167)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 167, $this->source); })()), "elderlySituation", [], "any", false, false, false, 167), "html", null, true)) : ("-"));
            yield "
                        ";
        }
        // line 169
        yield "                    </p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Descripción de las necesidades</p>
                    <p class=\"text-gray-900\">";
        // line 173
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "needsDescription", [], "any", true, true, false, 173) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 173, $this->source); })()), "needsDescription", [], "any", false, false, false, 173)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 173, $this->source); })()), "needsDescription", [], "any", false, false, false, 173), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Servicios buscados</p>
                    <div class=\"flex flex-wrap gap-2 mt-2\">
                        ";
        // line 178
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 178, $this->source); })()), "desiredServices", [], "any", false, false, false, 178));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
            // line 179
            yield "                            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800\">
                                ";
            // line 180
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "
                            </span>
                        ";
            $context['_iterated'] = true;
        }
        // line 182
        if (!$context['_iterated']) {
            // line 183
            yield "                            <p class=\"text-gray-500\">-</p>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['service'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 185
        yield "                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desired Schedule -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Horarios deseados</h3>
        </div>
        <div class=\"px-6 py-4\">
            ";
        // line 197
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "desiredSchedule", [], "any", false, true, false, 197), "weekly", [], "any", true, true, false, 197) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 197, $this->source); })()), "desiredSchedule", [], "any", false, false, false, 197), "weekly", [], "any", false, false, false, 197)) > 0))) {
            // line 198
            yield "                <div class=\"grid grid-cols-7 gap-2\">
                    ";
            // line 199
            $context["days"] = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];
            // line 200
            yield "                    ";
            $context["dayLabels"] = ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"];
            // line 201
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 201, $this->source); })()));
            foreach ($context['_seq'] as $context["i"] => $context["day"]) {
                // line 202
                yield "                        <div class=\"text-center\">
                            <p class=\"text-xs font-semibold text-gray-600 mb-2\">";
                // line 203
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dayLabels"]) || array_key_exists("dayLabels", $context) ? $context["dayLabels"] : (function () { throw new RuntimeError('Variable "dayLabels" does not exist.', 203, $this->source); })()), $context["i"], [], "array", false, false, false, 203), "html", null, true);
                yield "</p>
                            ";
                // line 204
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "desiredSchedule", [], "any", false, true, false, 204), "weekly", [], "any", false, true, false, 204), $context["day"], [], "array", true, true, false, 204)) {
                    // line 205
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 205, $this->source); })()), "desiredSchedule", [], "any", false, false, false, 205), "weekly", [], "any", false, false, false, 205), $context["day"], [], "array", false, false, false, 205));
                    foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                        // line 206
                        yield "                                    <span class=\"inline-block px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded mb-1\">
                                        ";
                        // line 207
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $context["slot"]), "html", null, true);
                        yield "
                                    </span>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 210
                    yield "                            ";
                } else {
                    // line 211
                    yield "                                <span class=\"text-xs text-gray-400\">-</span>
                            ";
                }
                // line 213
                yield "                        </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['i'], $context['day'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 215
            yield "                </div>
            ";
        } else {
            // line 217
            yield "                <p class=\"text-gray-500\">Ningún horario configurado</p>
            ";
        }
        // line 219
        yield "        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 225
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families");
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
        return "admin/families/show.html.twig";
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
        return array (  507 => 225,  499 => 219,  495 => 217,  491 => 215,  484 => 213,  480 => 211,  477 => 210,  468 => 207,  465 => 206,  460 => 205,  458 => 204,  454 => 203,  451 => 202,  446 => 201,  443 => 200,  441 => 199,  438 => 198,  436 => 197,  422 => 185,  415 => 183,  413 => 182,  406 => 180,  403 => 179,  398 => 178,  390 => 173,  384 => 169,  378 => 167,  372 => 165,  370 => 164,  353 => 150,  348 => 147,  344 => 145,  330 => 134,  327 => 133,  325 => 132,  320 => 129,  314 => 125,  308 => 121,  306 => 120,  299 => 116,  290 => 112,  286 => 111,  279 => 107,  272 => 103,  253 => 87,  236 => 73,  211 => 51,  207 => 50,  200 => 46,  195 => 44,  189 => 41,  185 => 40,  178 => 36,  173 => 34,  167 => 31,  163 => 30,  154 => 24,  146 => 19,  142 => 18,  136 => 14,  123 => 13,  110 => 10,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}{{ family.fullName }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Usuarios</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_families') }}\" class=\"text-gray-400 hover:text-orange-600\">Familias</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">{{ family.fullName }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">{{ family.fullName }}</h1>
            <p class=\"text-gray-600 mt-1\">Familia #{{ family.id }}</p>
        </div>

        <div class=\"flex gap-3 flex-wrap\">
            <a
                href=\"{{ path('admin_family_login_as', {id: family.id}) }}\"
                class=\"px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium inline-flex items-center gap-2\"
            >
                🔐 Conectarse como este usuario
            </a>

            <form method=\"post\" action=\"{{ path('admin_family_toggle_verified', {id: family.id}) }}\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('toggle-verified-' ~ family.id) }}\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 {{ family.isIdentityVerified ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded-lg transition font-medium\"
                >
                    {{ family.isIdentityVerified ? '✗ Quitar verificación DNI' : '✓ Verificar DNI' }}
                </button>
            </form>

            <form method=\"post\" action=\"{{ path('admin_family_toggle_email_verified', {id: family.id}) }}\" class=\"inline\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('toggle-email-verified-' ~ family.id) }}\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 {{ family.isVerified ? 'bg-gray-600 hover:bg-gray-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white rounded-lg transition font-medium\"
                >
                    {{ family.isVerified ? '✗ Desverificar cuenta' : '✓ Verificar cuenta' }}
                </button>
            </form>

            <form method=\"post\" action=\"{{ path('admin_family_delete', {id: family.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar esta familia?')\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete-family-' ~ family.id) }}\">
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
    <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Collaborations actives</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.collaborations }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-yellow-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Solicitudes pendientes</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.pendingRequests }}</p>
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
                    <p class=\"text-gray-900\">{{ family.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Teléfono</p>
                    <p class=\"text-gray-900\">{{ family.phone ?? '-' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Dirección</p>
                    <p class=\"text-gray-900\">{{ family.address ?? '-' }}</p>
                    <p class=\"text-sm text-gray-600\">{{ family.postalCode ?? '' }} {{ family.city ?? '' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Cuenta verificada</p>
                    <p class=\"text-gray-900\">{{ family.isVerified ? '✓ Sí' : '✗ No' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Identidad verificada</p>
                    {% if family.isIdentityVerified %}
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
                    {% if family.hasIdentityDocument %}
                        <a
                            href=\"{{ path('admin_family_view_identity_document', {id: family.id}) }}\"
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
                    <p class=\"text-gray-900\">{{ family.createdAt|date('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Needs Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Necesidades y situación</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Situación de la persona mayor</p>
                    <p class=\"text-gray-900\">
                        {% if family.elderlySituation is iterable %}
                            {{ family.elderlySituation|join(', ') }}
                        {% else %}
                            {{ family.elderlySituation ?? '-' }}
                        {% endif %}
                    </p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Descripción de las necesidades</p>
                    <p class=\"text-gray-900\">{{ family.needsDescription ?? '-' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Servicios buscados</p>
                    <div class=\"flex flex-wrap gap-2 mt-2\">
                        {% for service in family.desiredServices %}
                            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800\">
                                {{ service }}
                            </span>
                        {% else %}
                            <p class=\"text-gray-500\">-</p>
                        {% endfor %}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desired Schedule -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Horarios deseados</h3>
        </div>
        <div class=\"px-6 py-4\">
            {% if family.desiredSchedule.weekly is defined and family.desiredSchedule.weekly|length > 0 %}
                <div class=\"grid grid-cols-7 gap-2\">
                    {% set days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] %}
                    {% set dayLabels = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] %}
                    {% for i, day in days %}
                        <div class=\"text-center\">
                            <p class=\"text-xs font-semibold text-gray-600 mb-2\">{{ dayLabels[i] }}</p>
                            {% if family.desiredSchedule.weekly[day] is defined %}
                                {% for slot in family.desiredSchedule.weekly[day] %}
                                    <span class=\"inline-block px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded mb-1\">
                                        {{ slot|capitalize }}
                                    </span>
                                {% endfor %}
                            {% else %}
                                <span class=\"text-xs text-gray-400\">-</span>
                            {% endif %}
                        </div>
                    {% endfor %}
                </div>
            {% else %}
                <p class=\"text-gray-500\">Ningún horario configurado</p>
            {% endif %}
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_families') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>
</div>
{% endblock %}
", "admin/families/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/families/show.html.twig");
    }
}
