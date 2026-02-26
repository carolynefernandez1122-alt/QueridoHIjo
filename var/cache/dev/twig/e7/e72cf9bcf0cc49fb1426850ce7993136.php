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

/* admin/config/edit.html.twig */
class __TwigTemplate_11d4a4cd0ac2615cdbd1053f5fe366cb extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/edit.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/edit.html.twig"));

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

        yield "Modificar ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 3, $this->source); })()), "configKey", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Configuración</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10)]), "html", null, true);
        yield "\" class=\"text-gray-400 hover:text-orange-600 font-mono\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 10, $this->source); })()), "configKey", [], "any", false, false, false, 10), "html", null, true);
        yield "</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Modificar</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 15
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

        // line 16
        yield "<div class=\"space-y-6\" x-data=\"configForm()\">
    <!-- Header -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900 font-mono\">";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 19, $this->source); })()), "configKey", [], "any", false, false, false, 19), "html", null, true);
        yield "</h1>
        <p class=\"text-gray-600 mt-1\">Modificar la configuración</p>
    </div>

    <!-- Form Card -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Parámetros</h3>
        </div>
        <div class=\"px-6 py-6\">
            <form method=\"post\" class=\"space-y-6\">
                <!-- Config Key (read-only) -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Clave</label>
                    <input
                        type=\"text\"
                        value=\"";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 35, $this->source); })()), "configKey", [], "any", false, false, false, 35), "html", null, true);
        yield "\"
                        disabled
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 font-mono text-gray-600\"
                    >
                    <p class=\"text-sm text-gray-500 mt-1\">La clave no se puede modificar</p>
                </div>

                <!-- Type -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Tipo *</label>
                    <select
                        name=\"type\"
                        x-model=\"type\"
                        required
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"string\" ";
        // line 51
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 51, $this->source); })()), "type", [], "any", false, false, false, 51) == "string")) ? ("selected") : (""));
        yield ">String (texto corto)</option>
                        <option value=\"text\" ";
        // line 52
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 52, $this->source); })()), "type", [], "any", false, false, false, 52) == "text")) ? ("selected") : (""));
        yield ">Text (texto largo)</option>
                        <option value=\"integer\" ";
        // line 53
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 53, $this->source); })()), "type", [], "any", false, false, false, 53) == "integer")) ? ("selected") : (""));
        yield ">Integer (número entero)</option>
                        <option value=\"boolean\" ";
        // line 54
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 54, $this->source); })()), "type", [], "any", false, false, false, 54) == "boolean")) ? ("selected") : (""));
        yield ">Boolean (verdadero/falso)</option>
                        <option value=\"json_array\" ";
        // line 55
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 55, $this->source); })()), "type", [], "any", false, false, false, 55) == "json_array")) ? ("selected") : (""));
        yield ">JSON Array (lista de valores)</option>
                        <option value=\"json_object\" ";
        // line 56
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 56, $this->source); })()), "type", [], "any", false, false, false, 56) == "json_object")) ? ("selected") : (""));
        yield ">JSON Object (objeto)</option>
                    </select>
                </div>

                <!-- Value field -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>

                    ";
        // line 64
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 64, $this->source); })()), "type", [], "any", false, false, false, 64) == "string")) {
            // line 65
            yield "                        <input type=\"text\" name=\"value\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 65, $this->source); })()), "value", [], "any", false, false, false, 65), "html", null, true);
            yield "\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 66
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 66, $this->source); })()), "type", [], "any", false, false, false, 66) == "text")) {
            // line 67
            yield "                        <textarea name=\"value\" rows=\"4\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 67, $this->source); })()), "value", [], "any", false, false, false, 67), "html", null, true);
            yield "</textarea>
                    ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 68
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 68, $this->source); })()), "type", [], "any", false, false, false, 68) == "integer")) {
            // line 69
            yield "                        <input type=\"number\" name=\"value\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 69, $this->source); })()), "value", [], "any", false, false, false, 69), "html", null, true);
            yield "\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 70
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 70, $this->source); })()), "type", [], "any", false, false, false, 70) == "boolean")) {
            // line 71
            yield "                        <select name=\"value\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                            <option value=\"1\" ";
            // line 72
            yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 72, $this->source); })()), "value", [], "any", false, false, false, 72) == "1")) ? ("selected") : (""));
            yield ">True (Verdadero)</option>
                            <option value=\"0\" ";
            // line 73
            yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 73, $this->source); })()), "value", [], "any", false, false, false, 73) == "0")) ? ("selected") : (""));
            yield ">False (Falso)</option>
                        </select>
                    ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 75
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 75, $this->source); })()), "type", [], "any", false, false, false, 75) == "json_array")) {
            // line 76
            yield "                        <textarea name=\"value\" rows=\"20\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\" placeholder='[\"valor1\", \"valor2\", \"valor3\"]'>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 76, $this->source); })()), "value", [], "any", false, false, false, 76), "html", null, true);
            yield "</textarea>
                        <p class=\"text-sm text-gray-500 mt-1\">Formato JSON array requerido</p>
                    ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 78
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 78, $this->source); })()), "type", [], "any", false, false, false, 78) == "json_object")) {
            // line 79
            yield "                        <textarea name=\"value\" rows=\"20\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\" placeholder='{\"key\": \"value\"}'>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 79, $this->source); })()), "value", [], "any", false, false, false, 79), "html", null, true);
            yield "</textarea>
                        <p class=\"text-sm text-gray-500 mt-1\">Formato JSON object requerido</p>
                    ";
        }
        // line 82
        yield "                </div>

                <!-- Description -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Descripción</label>
                    <textarea
                        name=\"description\"
                        rows=\"2\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >";
        // line 91
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 91, $this->source); })()), "description", [], "any", false, false, false, 91), "html", null, true);
        yield "</textarea>
                </div>

                <!-- Buttons -->
                <div class=\"flex gap-3 pt-4\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Guardar las modificaciones
                    </button>
                    <a
                        href=\"";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 103, $this->source); })()), "id", [], "any", false, false, false, 103)]), "html", null, true);
        yield "\"
                        class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                    >
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function configForm() {
    return {
        type: '";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 117, $this->source); })()), "type", [], "any", false, false, false, 117), "html", null, true);
        yield "'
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
        return "admin/config/edit.html.twig";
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
        return array (  310 => 117,  293 => 103,  278 => 91,  267 => 82,  260 => 79,  258 => 78,  252 => 76,  250 => 75,  245 => 73,  241 => 72,  238 => 71,  236 => 70,  231 => 69,  229 => 68,  224 => 67,  222 => 66,  217 => 65,  215 => 64,  204 => 56,  200 => 55,  196 => 54,  192 => 53,  188 => 52,  184 => 51,  165 => 35,  146 => 19,  141 => 16,  128 => 15,  111 => 10,  106 => 8,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Modificar {{ config.configKey }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_config') }}\" class=\"text-gray-400 hover:text-orange-600\">Configuración</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_config_show', {id: config.id}) }}\" class=\"text-gray-400 hover:text-orange-600 font-mono\">{{ config.configKey }}</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Modificar</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\" x-data=\"configForm()\">
    <!-- Header -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900 font-mono\">{{ config.configKey }}</h1>
        <p class=\"text-gray-600 mt-1\">Modificar la configuración</p>
    </div>

    <!-- Form Card -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Parámetros</h3>
        </div>
        <div class=\"px-6 py-6\">
            <form method=\"post\" class=\"space-y-6\">
                <!-- Config Key (read-only) -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Clave</label>
                    <input
                        type=\"text\"
                        value=\"{{ config.configKey }}\"
                        disabled
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 font-mono text-gray-600\"
                    >
                    <p class=\"text-sm text-gray-500 mt-1\">La clave no se puede modificar</p>
                </div>

                <!-- Type -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Tipo *</label>
                    <select
                        name=\"type\"
                        x-model=\"type\"
                        required
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"string\" {{ config.type == 'string' ? 'selected' : '' }}>String (texto corto)</option>
                        <option value=\"text\" {{ config.type == 'text' ? 'selected' : '' }}>Text (texto largo)</option>
                        <option value=\"integer\" {{ config.type == 'integer' ? 'selected' : '' }}>Integer (número entero)</option>
                        <option value=\"boolean\" {{ config.type == 'boolean' ? 'selected' : '' }}>Boolean (verdadero/falso)</option>
                        <option value=\"json_array\" {{ config.type == 'json_array' ? 'selected' : '' }}>JSON Array (lista de valores)</option>
                        <option value=\"json_object\" {{ config.type == 'json_object' ? 'selected' : '' }}>JSON Object (objeto)</option>
                    </select>
                </div>

                <!-- Value field -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>

                    {% if config.type == 'string' %}
                        <input type=\"text\" name=\"value\" value=\"{{ config.value }}\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    {% elseif config.type == 'text' %}
                        <textarea name=\"value\" rows=\"4\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">{{ config.value }}</textarea>
                    {% elseif config.type == 'integer' %}
                        <input type=\"number\" name=\"value\" value=\"{{ config.value }}\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    {% elseif config.type == 'boolean' %}
                        <select name=\"value\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                            <option value=\"1\" {{ config.value == '1' ? 'selected' : '' }}>True (Verdadero)</option>
                            <option value=\"0\" {{ config.value == '0' ? 'selected' : '' }}>False (Falso)</option>
                        </select>
                    {% elseif config.type == 'json_array' %}
                        <textarea name=\"value\" rows=\"20\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\" placeholder='[\"valor1\", \"valor2\", \"valor3\"]'>{{ config.value }}</textarea>
                        <p class=\"text-sm text-gray-500 mt-1\">Formato JSON array requerido</p>
                    {% elseif config.type == 'json_object' %}
                        <textarea name=\"value\" rows=\"20\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\" placeholder='{\"key\": \"value\"}'>{{ config.value }}</textarea>
                        <p class=\"text-sm text-gray-500 mt-1\">Formato JSON object requerido</p>
                    {% endif %}
                </div>

                <!-- Description -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Descripción</label>
                    <textarea
                        name=\"description\"
                        rows=\"2\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >{{ config.description }}</textarea>
                </div>

                <!-- Buttons -->
                <div class=\"flex gap-3 pt-4\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Guardar las modificaciones
                    </button>
                    <a
                        href=\"{{ path('admin_config_show', {id: config.id}) }}\"
                        class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                    >
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function configForm() {
    return {
        type: '{{ config.type }}'
    }
}
</script>
{% endblock %}
", "admin/config/edit.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/config/edit.html.twig");
    }
}
