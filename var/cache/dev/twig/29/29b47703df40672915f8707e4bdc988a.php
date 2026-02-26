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

/* admin/config/create.html.twig */
class __TwigTemplate_9c3dfe900f234a8038b292a8f3222c13 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/create.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/create.html.twig"));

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

        yield "Crear una configuración";
        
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
    <span class=\"font-medium text-orange-600\">Crear</span>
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
        yield "<div class=\"space-y-6\" x-data=\"configForm()\">
    <!-- Header -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Crear una configuración</h1>
        <p class=\"text-gray-600 mt-1\">Añadir una nueva clave de configuración</p>
    </div>

    <!-- Form Card -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Parámetros de configuración</h3>
        </div>
        <div class=\"px-6 py-6\">
            <form method=\"post\" class=\"space-y-6\">
                <!-- Config Key -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Clave *</label>
                    <input
                        type=\"text\"
                        name=\"key\"
                        x-model=\"key\"
                        value=\"";
        // line 35
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "key", [], "any", true, true, false, 35) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 35, $this->source); })()), "key", [], "any", false, false, false, 35)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 35, $this->source); })()), "key", [], "any", false, false, false, 35), "html", null, true)) : (""));
        yield "\"
                        required
                        placeholder=\"ej: services, chat_hours, theme_colors...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono\"
                    >
                    <p class=\"text-sm text-gray-500 mt-1\">Identificador único (snake_case recomendado)</p>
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
                        <option value=\"\">-- Seleccionar un tipo --</option>
                        <option value=\"string\">String (texto corto)</option>
                        <option value=\"text\">Text (texto largo)</option>
                        <option value=\"integer\">Integer (número entero)</option>
                        <option value=\"boolean\">Boolean (verdadero/falso)</option>
                        <option value=\"json_array\">JSON Array (lista de valores)</option>
                        <option value=\"json_object\">JSON Object (objeto)</option>
                    </select>
                </div>

                <!-- Value - String -->
                <div x-show=\"type === 'string'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <input
                        type=\"text\"
                        name=\"value\"
                        value=\"";
        // line 68
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "value", [], "any", true, true, false, 68) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 68, $this->source); })()), "value", [], "any", false, false, false, 68)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 68, $this->source); })()), "value", [], "any", false, false, false, 68), "html", null, true)) : (""));
        yield "\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Value - Text -->
                <div x-show=\"type === 'text'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <textarea
                        name=\"value\"
                        rows=\"4\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >";
        // line 80
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "value", [], "any", true, true, false, 80) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 80, $this->source); })()), "value", [], "any", false, false, false, 80)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 80, $this->source); })()), "value", [], "any", false, false, false, 80), "html", null, true)) : (""));
        yield "</textarea>
                </div>

                <!-- Value - Integer -->
                <div x-show=\"type === 'integer'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <input
                        type=\"number\"
                        name=\"value\"
                        value=\"";
        // line 89
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "value", [], "any", true, true, false, 89) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 89, $this->source); })()), "value", [], "any", false, false, false, 89)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 89, $this->source); })()), "value", [], "any", false, false, false, 89), "html", null, true)) : (""));
        yield "\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Value - Boolean -->
                <div x-show=\"type === 'boolean'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <select
                        name=\"value\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"1\">True (Verdadero)</option>
                        <option value=\"0\">False (Falso)</option>
                    </select>
                </div>

                <!-- Value - JSON Array -->
                <div x-show=\"type === 'json_array'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">JSON (formato array)</label>
                    <textarea
                        name=\"value\"
                        rows=\"10\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\"
                        placeholder='[\"valor1\", \"valor2\", \"valor3\"]'
                    ></textarea>
                    <p class=\"text-sm text-gray-500 mt-1\">Formato JSON array requerido. Un elemento por línea entre corchetes.</p>
                </div>

                <!-- Value - JSON Object -->
                <div x-show=\"type === 'json_object'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">JSON</label>
                    <textarea
                        name=\"value\"
                        rows=\"6\"
                        placeholder='{\"key1\": \"value1\", \"key2\": \"value2\"}'
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\"
                    >";
        // line 126
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "value", [], "any", true, true, false, 126) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 126, $this->source); })()), "value", [], "any", false, false, false, 126)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 126, $this->source); })()), "value", [], "any", false, false, false, 126), "html", null, true)) : (""));
        yield "</textarea>
                    <p class=\"text-sm text-gray-500 mt-1\">Formato JSON válido requerido</p>
                </div>

                <!-- Description -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Descripción</label>
                    <textarea
                        name=\"description\"
                        rows=\"2\"
                        placeholder=\"Descripción de esta configuración...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >";
        // line 138
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "description", [], "any", true, true, false, 138) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 138, $this->source); })()), "description", [], "any", false, false, false, 138)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 138, $this->source); })()), "description", [], "any", false, false, false, 138), "html", null, true)) : (""));
        yield "</textarea>
                </div>

                <!-- Buttons -->
                <div class=\"flex gap-3 pt-4\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Crear la configuración
                    </button>
                    <a
                        href=\"";
        // line 150
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config");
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
        // line 164
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "type", [], "any", true, true, false, 164) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 164, $this->source); })()), "type", [], "any", false, false, false, 164)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 164, $this->source); })()), "type", [], "any", false, false, false, 164), "html", null, true)) : (""));
        yield "',
        key: '";
        // line 165
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["formData"] ?? null), "key", [], "any", true, true, false, 165) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 165, $this->source); })()), "key", [], "any", false, false, false, 165)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formData"]) || array_key_exists("formData", $context) ? $context["formData"] : (function () { throw new RuntimeError('Variable "formData" does not exist.', 165, $this->source); })()), "key", [], "any", false, false, false, 165), "html", null, true)) : (""));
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
        return "admin/config/create.html.twig";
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
        return array (  310 => 165,  306 => 164,  289 => 150,  274 => 138,  259 => 126,  219 => 89,  207 => 80,  192 => 68,  156 => 35,  133 => 14,  120 => 13,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Crear una configuración{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_config') }}\" class=\"text-gray-400 hover:text-orange-600\">Configuración</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Crear</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\" x-data=\"configForm()\">
    <!-- Header -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Crear una configuración</h1>
        <p class=\"text-gray-600 mt-1\">Añadir una nueva clave de configuración</p>
    </div>

    <!-- Form Card -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Parámetros de configuración</h3>
        </div>
        <div class=\"px-6 py-6\">
            <form method=\"post\" class=\"space-y-6\">
                <!-- Config Key -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Clave *</label>
                    <input
                        type=\"text\"
                        name=\"key\"
                        x-model=\"key\"
                        value=\"{{ formData.key ?? '' }}\"
                        required
                        placeholder=\"ej: services, chat_hours, theme_colors...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono\"
                    >
                    <p class=\"text-sm text-gray-500 mt-1\">Identificador único (snake_case recomendado)</p>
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
                        <option value=\"\">-- Seleccionar un tipo --</option>
                        <option value=\"string\">String (texto corto)</option>
                        <option value=\"text\">Text (texto largo)</option>
                        <option value=\"integer\">Integer (número entero)</option>
                        <option value=\"boolean\">Boolean (verdadero/falso)</option>
                        <option value=\"json_array\">JSON Array (lista de valores)</option>
                        <option value=\"json_object\">JSON Object (objeto)</option>
                    </select>
                </div>

                <!-- Value - String -->
                <div x-show=\"type === 'string'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <input
                        type=\"text\"
                        name=\"value\"
                        value=\"{{ formData.value ?? '' }}\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Value - Text -->
                <div x-show=\"type === 'text'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <textarea
                        name=\"value\"
                        rows=\"4\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >{{ formData.value ?? '' }}</textarea>
                </div>

                <!-- Value - Integer -->
                <div x-show=\"type === 'integer'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <input
                        type=\"number\"
                        name=\"value\"
                        value=\"{{ formData.value ?? '' }}\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Value - Boolean -->
                <div x-show=\"type === 'boolean'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Valor</label>
                    <select
                        name=\"value\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"1\">True (Verdadero)</option>
                        <option value=\"0\">False (Falso)</option>
                    </select>
                </div>

                <!-- Value - JSON Array -->
                <div x-show=\"type === 'json_array'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">JSON (formato array)</label>
                    <textarea
                        name=\"value\"
                        rows=\"10\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\"
                        placeholder='[\"valor1\", \"valor2\", \"valor3\"]'
                    ></textarea>
                    <p class=\"text-sm text-gray-500 mt-1\">Formato JSON array requerido. Un elemento por línea entre corchetes.</p>
                </div>

                <!-- Value - JSON Object -->
                <div x-show=\"type === 'json_object'\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">JSON</label>
                    <textarea
                        name=\"value\"
                        rows=\"6\"
                        placeholder='{\"key1\": \"value1\", \"key2\": \"value2\"}'
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\"
                    >{{ formData.value ?? '' }}</textarea>
                    <p class=\"text-sm text-gray-500 mt-1\">Formato JSON válido requerido</p>
                </div>

                <!-- Description -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Descripción</label>
                    <textarea
                        name=\"description\"
                        rows=\"2\"
                        placeholder=\"Descripción de esta configuración...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >{{ formData.description ?? '' }}</textarea>
                </div>

                <!-- Buttons -->
                <div class=\"flex gap-3 pt-4\">
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Crear la configuración
                    </button>
                    <a
                        href=\"{{ path('admin_config') }}\"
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
        type: '{{ formData.type ?? \"\" }}',
        key: '{{ formData.key ?? \"\" }}'
    }
}
</script>
{% endblock %}
", "admin/config/create.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/config/create.html.twig");
    }
}
