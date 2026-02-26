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

/* admin/config/index.html.twig */
class __TwigTemplate_0bd6d9488f280938d1e2181df96cfbf3 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/config/index.html.twig"));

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

        yield "Configuration du site";
        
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
        yield "    <span class=\"text-gray-400\">Système</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Configuration</span>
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
    <!-- Page Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Configuration du site</h1>
            <p class=\"text-gray-600 mt-1\">";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["configs"]) || array_key_exists("configs", $context) ? $context["configs"] : (function () { throw new RuntimeError('Variable "configs" does not exist.', 17, $this->source); })())), "html", null, true);
        yield " configuration(s)</p>
        </div>
        <a
            href=\"";
        // line 20
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config_create");
        yield "\"
            class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
        >
            + Nouvelle configuration
        </a>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Clé</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Type</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Valeur</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Description</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Modifié le</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    ";
        // line 42
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["configs"]) || array_key_exists("configs", $context) ? $context["configs"] : (function () { throw new RuntimeError('Variable "configs" does not exist.', 42, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["config"]) {
            // line 43
            yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <span class=\"font-mono text-sm text-gray-900\">";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "configKey", [], "any", false, false, false, 45), "html", null, true);
            yield "</span>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                    ";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "type", [], "any", false, false, false, 49), "html", null, true);
            yield "
                                </span>
                            </td>
                            <td class=\"px-6 py-4 text-sm text-gray-600\">
                                <div class=\"max-w-xs truncate\">
                                    ";
            // line 54
            if (((CoreExtension::getAttribute($this->env, $this->source, $context["config"], "type", [], "any", false, false, false, 54) == "json_array") || (CoreExtension::getAttribute($this->env, $this->source, $context["config"], "type", [], "any", false, false, false, 54) == "json_object"))) {
                // line 55
                yield "                                        <span class=\"font-mono text-xs\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["config"], "value", [], "any", false, false, false, 55), 0, 100), "html", null, true);
                yield "...</span>
                                    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 56
$context["config"], "type", [], "any", false, false, false, 56) == "boolean")) {
                // line 57
                yield "                                        ";
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["config"], "decodedValue", [], "any", false, false, false, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓ True") : ("✗ False"));
                yield "
                                    ";
            } else {
                // line 59
                yield "                                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "value", [], "any", false, false, false, 59), "html", null, true);
                yield "
                                    ";
            }
            // line 61
            yield "                                </div>
                            </td>
                            <td class=\"px-6 py-4 text-sm text-gray-600\">
                                <div class=\"max-w-xs truncate\">
                                    ";
            // line 65
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["config"], "description", [], "any", true, true, false, 65) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["config"], "description", [], "any", false, false, false, 65)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "description", [], "any", false, false, false, 65), "html", null, true)) : ("-"));
            yield "
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "updatedAt", [], "any", false, false, false, 69), "d/m/Y H:i"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["config"], "id", [], "any", false, false, false, 73)]), "html", null, true);
            yield "\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Voir →
                                </a>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 80
        if (!$context['_iterated']) {
            // line 81
            yield "                        <tr>
                            <td colspan=\"6\" class=\"px-6 py-12 text-center text-gray-500\">
                                Aucune configuration trouvée
                            </td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['config'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 87
        yield "                </tbody>
            </table>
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
        return "admin/config/index.html.twig";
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
        return array (  256 => 87,  245 => 81,  243 => 80,  231 => 73,  224 => 69,  217 => 65,  211 => 61,  205 => 59,  199 => 57,  197 => 56,  192 => 55,  190 => 54,  182 => 49,  175 => 45,  171 => 43,  166 => 42,  141 => 20,  135 => 17,  128 => 12,  115 => 11,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Configuration du site{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Système</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Configuration</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Page Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Configuration du site</h1>
            <p class=\"text-gray-600 mt-1\">{{ configs|length }} configuration(s)</p>
        </div>
        <a
            href=\"{{ path('admin_config_create') }}\"
            class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
        >
            + Nouvelle configuration
        </a>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Clé</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Type</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Valeur</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Description</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Modifié le</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    {% for config in configs %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <span class=\"font-mono text-sm text-gray-900\">{{ config.configKey }}</span>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                    {{ config.type }}
                                </span>
                            </td>
                            <td class=\"px-6 py-4 text-sm text-gray-600\">
                                <div class=\"max-w-xs truncate\">
                                    {% if config.type == 'json_array' or config.type == 'json_object' %}
                                        <span class=\"font-mono text-xs\">{{ config.value|slice(0, 100) }}...</span>
                                    {% elseif config.type == 'boolean' %}
                                        {{ config.decodedValue ? '✓ True' : '✗ False' }}
                                    {% else %}
                                        {{ config.value }}
                                    {% endif %}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 text-sm text-gray-600\">
                                <div class=\"max-w-xs truncate\">
                                    {{ config.description ?? '-' }}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ config.updatedAt|date('d/m/Y H:i') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"{{ path('admin_config_show', {id: config.id}) }}\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Voir →
                                </a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"6\" class=\"px-6 py-12 text-center text-gray-500\">
                                Aucune configuration trouvée
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>
{% endblock %}
", "admin/config/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/config/index.html.twig");
    }
}
