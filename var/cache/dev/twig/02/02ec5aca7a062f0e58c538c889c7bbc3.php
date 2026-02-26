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

/* admin/security/login.html.twig */
class __TwigTemplate_a153563976799617bd6fee4214c019ec extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/security/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/security/login.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "Administración - Iniciar sesión";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"min-h-screen bg-gradient-to-br from-orange-50 to-amber-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full\">
        <!-- Logo et titre -->
        <div class=\"text-center mb-8\">
            <h1 class=\"text-3xl font-bold text-orange-600 mb-2\">🔐 Administration</h1>
            <p class=\"text-gray-600\">QueridoHijo - Back Office</p>
        </div>

        <!-- Formulario de inicio de sesión -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            <h2 class=\"text-2xl font-bold text-gray-900 mb-6\">Iniciar sesión</h2>

            ";
        // line 18
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 18, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 19
            yield "                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    <p class=\"text-sm font-medium\">";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 20, $this->source); })()), "messageKey", [], "any", false, false, false, 20), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 20, $this->source); })()), "messageData", [], "any", false, false, false, 20), "security"), "html", null, true);
            yield "</p>
                </div>
            ";
        }
        // line 23
        yield "
            <form method=\"post\" action=\"";
        // line 24
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_login");
        yield "\">
                <div class=\"space-y-4\">
                    <div>
                        <label for=\"email\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Email
                        </label>
                        <input
                            type=\"email\"
                            id=\"email\"
                            name=\"_username\"
                            value=\"";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 34, $this->source); })()), "html", null, true);
        yield "\"
                            required
                            autofocus
                            autocomplete=\"email\"
                            class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                            placeholder=\"admin@queridohijo.com\"
                        >
                    </div>

                    <div>
                        <label for=\"password\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Contraseña
                        </label>
                        <input
                            type=\"password\"
                            id=\"password\"
                            name=\"_password\"
                            required
                            autocomplete=\"current-password\"
                            class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                            placeholder=\"••••••••\"
                        >
                    </div>

                    <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

                    <button
                        type=\"submit\"
                        class=\"w-full px-6 py-3 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition shadow-lg mt-6\"
                    >
                        Iniciar sesión
                    </button>
                </div>
            </form>
        </div>

        <!-- Volver al sitio -->
        <div class=\"text-center mt-6\">
            <a href=\"";
        // line 72
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-sm text-gray-600 hover:text-orange-600\">
                ← Volver al sitio
            </a>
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
        return "admin/security/login.html.twig";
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
        return array (  185 => 72,  168 => 58,  141 => 34,  128 => 24,  125 => 23,  119 => 20,  116 => 19,  114 => 18,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Administración - Iniciar sesión{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gradient-to-br from-orange-50 to-amber-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full\">
        <!-- Logo et titre -->
        <div class=\"text-center mb-8\">
            <h1 class=\"text-3xl font-bold text-orange-600 mb-2\">🔐 Administration</h1>
            <p class=\"text-gray-600\">QueridoHijo - Back Office</p>
        </div>

        <!-- Formulario de inicio de sesión -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            <h2 class=\"text-2xl font-bold text-gray-900 mb-6\">Iniciar sesión</h2>

            {% if error %}
                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    <p class=\"text-sm font-medium\">{{ error.messageKey|trans(error.messageData, 'security') }}</p>
                </div>
            {% endif %}

            <form method=\"post\" action=\"{{ path('admin_login') }}\">
                <div class=\"space-y-4\">
                    <div>
                        <label for=\"email\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Email
                        </label>
                        <input
                            type=\"email\"
                            id=\"email\"
                            name=\"_username\"
                            value=\"{{ last_username }}\"
                            required
                            autofocus
                            autocomplete=\"email\"
                            class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                            placeholder=\"admin@queridohijo.com\"
                        >
                    </div>

                    <div>
                        <label for=\"password\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Contraseña
                        </label>
                        <input
                            type=\"password\"
                            id=\"password\"
                            name=\"_password\"
                            required
                            autocomplete=\"current-password\"
                            class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                            placeholder=\"••••••••\"
                        >
                    </div>

                    <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('authenticate') }}\">

                    <button
                        type=\"submit\"
                        class=\"w-full px-6 py-3 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition shadow-lg mt-6\"
                    >
                        Iniciar sesión
                    </button>
                </div>
            </form>
        </div>

        <!-- Volver al sitio -->
        <div class=\"text-center mt-6\">
            <a href=\"{{ path('app_home') }}\" class=\"text-sm text-gray-600 hover:text-orange-600\">
                ← Volver al sitio
            </a>
        </div>
    </div>
</div>
{% endblock %}
", "admin/security/login.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/security/login.html.twig");
    }
}
