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

/* admin/config/show.html.twig */
class __TwigTemplate_3795838527f08ee3d90073c41f25ba59 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/show.html.twig"));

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
    <span class=\"font-medium text-orange-600 font-mono\">";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 10, $this->source); })()), "configKey", [], "any", false, false, false, 10), "html", null, true);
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
            <h1 class=\"text-3xl font-bold text-gray-900 font-mono\">";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 18, $this->source); })()), "configKey", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">
                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                    ";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 21, $this->source); })()), "type", [], "any", false, false, false, 21), "html", null, true);
        yield "
                </span>
            </p>
        </div>

        <div class=\"flex gap-3\">
            <a
                href=\"";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 28, $this->source); })()), "id", [], "any", false, false, false, 28)]), "html", null, true);
        yield "\"
                class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
            >
                ✏️ Modificar
            </a>
            <form method=\"post\" action=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 33, $this->source); })()), "id", [], "any", false, false, false, 33)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar esta configuración?')\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
                >
                    🗑 Eliminar
                </button>
            </form>
        </div>
    </div>

    <!-- Main Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Valor actual</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            ";
        // line 50
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 50, $this->source); })()), "type", [], "any", false, false, false, 50) == "json_array")) {
            // line 51
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Lista de valores</p>
                    <div class=\"space-y-2\">
                        ";
            // line 54
            $context["items"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 54, $this->source); })()), "decodedValue", [], "any", false, false, false, 54);
            // line 55
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 55, $this->source); })()));
            $context['_iterated'] = false;
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 56
                yield "                            <div class=\"flex items-center gap-2 p-2 bg-gray-50 rounded\">
                                <span class=\"text-gray-900\">";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 57), "html", null, true);
                yield ".</span>
                                <span class=\"text-gray-900\">";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["item"], "html", null, true);
                yield "</span>
                            </div>
                        ";
                $context['_iterated'] = true;
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            // line 60
            if (!$context['_iterated']) {
                // line 61
                yield "                            <p class=\"text-gray-500\">Lista vacía</p>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['_iterated'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 63
            yield "                    </div>
                </div>
            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 65
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 65, $this->source); })()), "type", [], "any", false, false, false, 65) == "json_object")) {
            // line 66
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Objeto JSON</p>
                    <pre class=\"p-4 bg-gray-50 rounded-lg overflow-x-auto text-sm font-mono\">";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 68, $this->source); })()), "value", [], "any", false, false, false, 68), "html", null, true);
            yield "</pre>
                </div>
            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 70
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 70, $this->source); })()), "type", [], "any", false, false, false, 70) == "boolean")) {
            // line 71
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Valor booleano</p>
                    <p class=\"text-2xl font-bold text-gray-900\">
                        ";
            // line 74
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 74, $this->source); })()), "decodedValue", [], "any", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 75
                yield "                            <span class=\"text-green-600\">✓ True</span>
                        ";
            } else {
                // line 77
                yield "                            <span class=\"text-red-600\">✗ False</span>
                        ";
            }
            // line 79
            yield "                    </p>
                </div>
            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 81
(isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 81, $this->source); })()), "type", [], "any", false, false, false, 81) == "text")) {
            // line 82
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Texto</p>
                    <div class=\"p-4 bg-gray-50 rounded-lg whitespace-pre-wrap\">";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 84, $this->source); })()), "value", [], "any", false, false, false, 84), "html", null, true);
            yield "</div>
                </div>
            ";
        } else {
            // line 87
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Valor</p>
                    <p class=\"text-gray-900 text-lg\">";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 89, $this->source); })()), "value", [], "any", false, false, false, 89), "html", null, true);
            yield "</p>
                </div>
            ";
        }
        // line 92
        yield "
            ";
        // line 93
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 93, $this->source); })()), "description", [], "any", false, false, false, 93)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 94
            yield "                <div class=\"pt-4 border-t\">
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Descripción</p>
                    <p class=\"text-gray-900\">";
            // line 96
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 96, $this->source); })()), "description", [], "any", false, false, false, 96), "html", null, true);
            yield "</p>
                </div>
            ";
        }
        // line 99
        yield "
            <div class=\"pt-4 border-t\">
                <p class=\"text-sm font-medium text-gray-600 mb-2\">Última modificación</p>
                <p class=\"text-gray-900\">";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 102, $this->source); })()), "updatedAt", [], "any", false, false, false, 102), "d/m/Y à H:i"), "html", null, true);
        yield "</p>
            </div>
        </div>
    </div>

    <!-- Raw Value -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Valor en bruto (almacenado)</h3>
        </div>
        <div class=\"px-6 py-4\">
            <pre class=\"p-4 bg-gray-900 text-green-400 rounded-lg overflow-x-auto text-sm font-mono\">";
        // line 113
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 113, $this->source); })()), "value", [], "any", false, false, false, 113), "html", null, true);
        yield "</pre>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 120
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config");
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
        return "admin/config/show.html.twig";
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
        return array (  347 => 120,  337 => 113,  323 => 102,  318 => 99,  312 => 96,  308 => 94,  306 => 93,  303 => 92,  297 => 89,  293 => 87,  287 => 84,  283 => 82,  281 => 81,  277 => 79,  273 => 77,  269 => 75,  267 => 74,  262 => 71,  260 => 70,  255 => 68,  251 => 66,  249 => 65,  245 => 63,  238 => 61,  236 => 60,  221 => 58,  217 => 57,  214 => 56,  195 => 55,  193 => 54,  188 => 51,  186 => 50,  166 => 33,  158 => 28,  148 => 21,  142 => 18,  136 => 14,  123 => 13,  110 => 10,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}{{ config.configKey }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_config') }}\" class=\"text-gray-400 hover:text-orange-600\">Configuración</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600 font-mono\">{{ config.configKey }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900 font-mono\">{{ config.configKey }}</h1>
            <p class=\"text-gray-600 mt-1\">
                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                    {{ config.type }}
                </span>
            </p>
        </div>

        <div class=\"flex gap-3\">
            <a
                href=\"{{ path('admin_config_edit', {id: config.id}) }}\"
                class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
            >
                ✏️ Modificar
            </a>
            <form method=\"post\" action=\"{{ path('admin_config_delete', {id: config.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Está seguro de que desea eliminar esta configuración?')\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
                >
                    🗑 Eliminar
                </button>
            </form>
        </div>
    </div>

    <!-- Main Info -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Valor actual</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            {% if config.type == 'json_array' %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Lista de valores</p>
                    <div class=\"space-y-2\">
                        {% set items = config.decodedValue %}
                        {% for item in items %}
                            <div class=\"flex items-center gap-2 p-2 bg-gray-50 rounded\">
                                <span class=\"text-gray-900\">{{ loop.index }}.</span>
                                <span class=\"text-gray-900\">{{ item }}</span>
                            </div>
                        {% else %}
                            <p class=\"text-gray-500\">Lista vacía</p>
                        {% endfor %}
                    </div>
                </div>
            {% elseif config.type == 'json_object' %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Objeto JSON</p>
                    <pre class=\"p-4 bg-gray-50 rounded-lg overflow-x-auto text-sm font-mono\">{{ config.value }}</pre>
                </div>
            {% elseif config.type == 'boolean' %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Valor booleano</p>
                    <p class=\"text-2xl font-bold text-gray-900\">
                        {% if config.decodedValue %}
                            <span class=\"text-green-600\">✓ True</span>
                        {% else %}
                            <span class=\"text-red-600\">✗ False</span>
                        {% endif %}
                    </p>
                </div>
            {% elseif config.type == 'text' %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Texto</p>
                    <div class=\"p-4 bg-gray-50 rounded-lg whitespace-pre-wrap\">{{ config.value }}</div>
                </div>
            {% else %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Valor</p>
                    <p class=\"text-gray-900 text-lg\">{{ config.value }}</p>
                </div>
            {% endif %}

            {% if config.description %}
                <div class=\"pt-4 border-t\">
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Descripción</p>
                    <p class=\"text-gray-900\">{{ config.description }}</p>
                </div>
            {% endif %}

            <div class=\"pt-4 border-t\">
                <p class=\"text-sm font-medium text-gray-600 mb-2\">Última modificación</p>
                <p class=\"text-gray-900\">{{ config.updatedAt|date('d/m/Y à H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Raw Value -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Valor en bruto (almacenado)</h3>
        </div>
        <div class=\"px-6 py-4\">
            <pre class=\"p-4 bg-gray-900 text-green-400 rounded-lg overflow-x-auto text-sm font-mono\">{{ config.value }}</pre>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_config') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>
</div>
{% endblock %}
", "admin/config/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/config/show.html.twig");
    }
}
