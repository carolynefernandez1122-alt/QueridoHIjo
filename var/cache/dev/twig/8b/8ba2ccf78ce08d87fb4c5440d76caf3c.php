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

/* admin/admins/show.html.twig */
class __TwigTemplate_afd638413df669de174d503fa127ab76 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admins/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admins/show.html.twig"));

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

        yield "Administrador #";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 3, $this->source); })()), "id", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield "    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Administradores</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10), "html", null, true);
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
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 18, $this->source); })()), "firstName", [], "any", false, false, false, 18), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 18, $this->source); })()), "lastName", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">
                ";
        // line 20
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 20, $this->source); })()), "isActive", [], "any", false, false, false, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                        Activo
                    </span>
                ";
        } else {
            // line 25
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                        Inactivo
                    </span>
                ";
        }
        // line 29
        yield "            </p>
        </div>

        <div class=\"flex gap-3\">
            ";
        // line 33
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 33, $this->source); })()), "id", [], "any", false, false, false, 33) != CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 33, $this->source); })()), "user", [], "any", false, false, false, 33), "id", [], "any", false, false, false, 33))) {
            // line 34
            yield "                <form method=\"post\" action=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admin_toggle_active", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 34, $this->source); })()), "id", [], "any", false, false, false, 34)]), "html", null, true);
            yield "\" class=\"inline\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-";
            // line 37
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 37, $this->source); })()), "isActive", [], "any", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("red") : ("green"));
            yield "-600 text-white rounded-lg hover:bg-";
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 37, $this->source); })()), "isActive", [], "any", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("red") : ("green"));
            yield "-700 transition font-medium\"
                    >
                        ";
            // line 39
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 39, $this->source); })()), "isActive", [], "any", false, false, false, 39)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Desactivar") : ("Activar"));
            yield "
                    </button>
                </form>

                <form method=\"post\" action=\"";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admin_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 43, $this->source); })()), "id", [], "any", false, false, false, 43)]), "html", null, true);
            yield "\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar este administrador?')\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
                    >
                        🗑 Eliminar
                    </button>
                </form>
            ";
        } else {
            // line 52
            yield "                <span class=\"px-6 py-2 bg-gray-300 text-gray-500 rounded-lg font-medium cursor-not-allowed\">
                    Eres tú
                </span>
            ";
        }
        // line 56
        yield "        </div>
    </div>

    <!-- Main Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200 flex items-center justify-between\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Información personal</h3>
            <a
                href=\"";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admin_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 64, $this->source); })()), "id", [], "any", false, false, false, 64)]), "html", null, true);
        yield "\"
                class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
            >
                ✏️ Modificar
            </a>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre</p>
                    <p class=\"text-gray-900\">";
        // line 74
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 74, $this->source); })()), "firstName", [], "any", false, false, false, 74), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Apellido</p>
                    <p class=\"text-gray-900\">";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 78, $this->source); })()), "lastName", [], "any", false, false, false, 78), "html", null, true);
        yield "</p>
                </div>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Email</p>
                <p class=\"text-gray-900\">";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 83, $this->source); })()), "email", [], "any", false, false, false, 83), "html", null, true);
        yield "</p>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Rol</p>
                <p class=\"text-gray-900\">
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800\">
                        ";
        // line 89
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 89, $this->source); })()), "role", [], "any", false, false, false, 89), "html", null, true);
        yield "
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Activity Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Actividad</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Última conexión</p>
                <p class=\"text-gray-900\">";
        // line 104
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 104, $this->source); })()), "lastLoginAt", [], "any", false, false, false, 104)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 104, $this->source); })()), "lastLoginAt", [], "any", false, false, false, 104), "d/m/Y H:i"), "html", null, true)) : ("Nunca conectado"));
        yield "</p>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Cuenta creada el</p>
                <p class=\"text-gray-900\">";
        // line 108
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 108, $this->source); })()), "createdAt", [], "any", false, false, false, 108), "d/m/Y H:i"), "html", null, true);
        yield "</p>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Última modificación</p>
                <p class=\"text-gray-900\">";
        // line 112
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 112, $this->source); })()), "updatedAt", [], "any", false, false, false, 112), "d/m/Y H:i"), "html", null, true);
        yield "</p>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 120
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins");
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
        return "admin/admins/show.html.twig";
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
        return array (  301 => 120,  290 => 112,  283 => 108,  276 => 104,  258 => 89,  249 => 83,  241 => 78,  234 => 74,  221 => 64,  211 => 56,  205 => 52,  193 => 43,  186 => 39,  179 => 37,  172 => 34,  170 => 33,  164 => 29,  158 => 25,  152 => 21,  150 => 20,  143 => 18,  137 => 14,  124 => 13,  111 => 10,  106 => 8,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Administrador #{{ admin.id }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_admins') }}\" class=\"text-gray-400 hover:text-orange-600\">Administradores</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#{{ admin.id }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">{{ admin.firstName }} {{ admin.lastName }}</h1>
            <p class=\"text-gray-600 mt-1\">
                {% if admin.isActive %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                        Activo
                    </span>
                {% else %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                        Inactivo
                    </span>
                {% endif %}
            </p>
        </div>

        <div class=\"flex gap-3\">
            {% if admin.id != app.user.id %}
                <form method=\"post\" action=\"{{ path('admin_admin_toggle_active', {id: admin.id}) }}\" class=\"inline\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-{{ admin.isActive ? 'red' : 'green' }}-600 text-white rounded-lg hover:bg-{{ admin.isActive ? 'red' : 'green' }}-700 transition font-medium\"
                    >
                        {{ admin.isActive ? 'Desactivar' : 'Activar' }}
                    </button>
                </form>

                <form method=\"post\" action=\"{{ path('admin_admin_delete', {id: admin.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar este administrador?')\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
                    >
                        🗑 Eliminar
                    </button>
                </form>
            {% else %}
                <span class=\"px-6 py-2 bg-gray-300 text-gray-500 rounded-lg font-medium cursor-not-allowed\">
                    Eres tú
                </span>
            {% endif %}
        </div>
    </div>

    <!-- Main Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200 flex items-center justify-between\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Información personal</h3>
            <a
                href=\"{{ path('admin_admin_edit', {id: admin.id}) }}\"
                class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
            >
                ✏️ Modificar
            </a>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre</p>
                    <p class=\"text-gray-900\">{{ admin.firstName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Apellido</p>
                    <p class=\"text-gray-900\">{{ admin.lastName }}</p>
                </div>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Email</p>
                <p class=\"text-gray-900\">{{ admin.email }}</p>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Rol</p>
                <p class=\"text-gray-900\">
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800\">
                        {{ admin.role }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Activity Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Actividad</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Última conexión</p>
                <p class=\"text-gray-900\">{{ admin.lastLoginAt ? admin.lastLoginAt|date('d/m/Y H:i') : 'Nunca conectado' }}</p>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Cuenta creada el</p>
                <p class=\"text-gray-900\">{{ admin.createdAt|date('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Última modificación</p>
                <p class=\"text-gray-900\">{{ admin.updatedAt|date('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_admins') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>
</div>
{% endblock %}
", "admin/admins/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/admins/show.html.twig");
    }
}
