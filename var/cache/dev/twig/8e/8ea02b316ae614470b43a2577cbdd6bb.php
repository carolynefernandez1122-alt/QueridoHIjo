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

/* admin/live_in_payments.html.twig */
class __TwigTemplate_5dbd7647aa49fb48f1c5dae67c84ca26 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/live_in_payments.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/live_in_payments.html.twig"));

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

        yield "Pagos Trabajo Interno";
        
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
        yield "    <span class=\"font-medium text-orange-600\">Pagos Trabajo Interno</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 9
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

        // line 10
        yield "<div class=\"space-y-6\">
    <!-- En-tête -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">🏠 Pagos de Trabajo Interno (Live-in)</h1>
            <p class=\"text-gray-600 mt-1\">Gestión de pagos únicos por puesta en relación</p>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-gray-500\">
            <p class=\"text-sm text-gray-500\">Total Plannings</p>
            <p class=\"text-3xl font-bold text-gray-900\">";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 23, $this->source); })()), "totalSchedules", [], "any", false, false, false, 23), "html", null, true);
        yield "</p>
        </div>
        <div class=\"bg-yellow-50 rounded-lg shadow p-6 border-l-4 border-yellow-500\">
            <p class=\"text-sm text-yellow-700\">Pendiente</p>
            <p class=\"text-3xl font-bold text-yellow-900\">";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 27, $this->source); })()), "totalPending", [], "any", false, false, false, 27), 2, ",", "."), "html", null, true);
        yield " €</p>
        </div>
        <div class=\"bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-500\">
            <p class=\"text-sm text-green-700\">Pagado</p>
            <p class=\"text-3xl font-bold text-green-900\">";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 31, $this->source); })()), "totalPaid", [], "any", false, false, false, 31), 2, ",", "."), "html", null, true);
        yield " €</p>
        </div>
        <div class=\"bg-red-50 rounded-lg shadow p-6 border-l-4 border-red-500\">
            <p class=\"text-sm text-red-700\">Fallido</p>
            <p class=\"text-3xl font-bold text-red-900\">";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 35, $this->source); })()), "totalFailed", [], "any", false, false, false, 35), 2, ",", "."), "html", null, true);
        yield " €</p>
        </div>
    </div>

    <!-- Tabla de pagos -->
    <div class=\"bg-white shadow rounded-lg overflow-hidden\">
        <table class=\"min-w-full divide-y divide-gray-200\">
            <thead class=\"bg-gray-50\">
                <tr>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        ID
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Familia
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Cuidador
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Salario Mensual
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Tarifa (10%)
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Estado Pago
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Fecha Pago
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Stripe Session
                    </th>
                </tr>
            </thead>
            <tbody class=\"bg-white divide-y divide-gray-200\">
                ";
        // line 71
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["liveInSchedules"]) || array_key_exists("liveInSchedules", $context) ? $context["liveInSchedules"] : (function () { throw new RuntimeError('Variable "liveInSchedules" does not exist.', 71, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["schedule"]) {
            // line 72
            yield "                    <tr class=\"hover:bg-gray-50\">
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900\">
                            #";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 74), "html", null, true);
            yield "
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                            ";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "family", [], "any", false, false, false, 77), "fullName", [], "any", false, false, false, 77), "html", null, true);
            yield "
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                            ";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "caregiver", [], "any", false, false, false, 80), "fullName", [], "any", false, false, false, 80), "html", null, true);
            yield "
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                            ";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "agreedRate", [], "any", false, false, false, 83), 2, ",", "."), "html", null, true);
            yield " €
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900\">
                            ";
            // line 86
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "serviceFeeAmount", [], "any", false, false, false, 86)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 87
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "serviceFeeAmount", [], "any", false, false, false, 87), 2, ",", "."), "html", null, true);
                yield " €
                            ";
            } else {
                // line 89
                yield "                                <span class=\"text-gray-400\">-</span>
                            ";
            }
            // line 91
            yield "                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap\">
                            ";
            // line 93
            $context["statusColors"] = ["pending" => "bg-yellow-100 text-yellow-800", "paid" => "bg-green-100 text-green-800", "failed" => "bg-red-100 text-red-800", "cancelled" => "bg-gray-100 text-gray-800"];
            // line 99
            yield "                            <span class=\"px-2 inline-flex text-xs leading-5 font-semibold rounded-full ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["statusColors"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentStatus", [], "any", false, false, false, 99), [], "array", true, true, false, 99) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["statusColors"]) || array_key_exists("statusColors", $context) ? $context["statusColors"] : (function () { throw new RuntimeError('Variable "statusColors" does not exist.', 99, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentStatus", [], "any", false, false, false, 99), [], "array", false, false, false, 99)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["statusColors"]) || array_key_exists("statusColors", $context) ? $context["statusColors"] : (function () { throw new RuntimeError('Variable "statusColors" does not exist.', 99, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentStatus", [], "any", false, false, false, 99), [], "array", false, false, false, 99), "html", null, true)) : ("bg-gray-100 text-gray-800"));
            yield "\">
                                ";
            // line 100
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentStatusLabel", [], "any", false, false, false, 100), "html", null, true);
            yield "
                            </span>
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">
                            ";
            // line 104
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentDate", [], "any", false, false, false, 104)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 105
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentDate", [], "any", false, false, false, 105), "d/m/Y H:i"), "html", null, true);
                yield "
                            ";
            } else {
                // line 107
                yield "                                <span class=\"text-gray-400\">-</span>
                            ";
            }
            // line 109
            yield "                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono\">
                            ";
            // line 111
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "stripeSessionId", [], "any", false, false, false, 111)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 112
                yield "                                <a href=\"https://dashboard.stripe.com/test/checkout/sessions/";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "stripeSessionId", [], "any", false, false, false, 112), "html", null, true);
                yield "\"
                                   target=\"_blank\"
                                   class=\"text-blue-600 hover:text-blue-900\">
                                    ";
                // line 115
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "stripeSessionId", [], "any", false, false, false, 115), 0, 20), "html", null, true);
                yield "...
                                </a>
                            ";
            } else {
                // line 118
                yield "                                <span class=\"text-gray-400\">-</span>
                            ";
            }
            // line 120
            yield "                        </td>
                    </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 122
        if (!$context['_iterated']) {
            // line 123
            yield "                    <tr>
                        <td colspan=\"8\" class=\"px-6 py-12 text-center text-gray-500\">
                            No hay trabajos internos confirmados aún.
                        </td>
                    </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['schedule'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 129
        yield "            </tbody>
        </table>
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
        return "admin/live_in_payments.html.twig";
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
        return array (  318 => 129,  307 => 123,  305 => 122,  299 => 120,  295 => 118,  289 => 115,  282 => 112,  280 => 111,  276 => 109,  272 => 107,  266 => 105,  264 => 104,  257 => 100,  252 => 99,  250 => 93,  246 => 91,  242 => 89,  236 => 87,  234 => 86,  228 => 83,  222 => 80,  216 => 77,  210 => 74,  206 => 72,  201 => 71,  162 => 35,  155 => 31,  148 => 27,  141 => 23,  126 => 10,  113 => 9,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Pagos Trabajo Interno{% endblock %}

{% block breadcrumb %}
    <span class=\"font-medium text-orange-600\">Pagos Trabajo Interno</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- En-tête -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">🏠 Pagos de Trabajo Interno (Live-in)</h1>
            <p class=\"text-gray-600 mt-1\">Gestión de pagos únicos por puesta en relación</p>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-gray-500\">
            <p class=\"text-sm text-gray-500\">Total Plannings</p>
            <p class=\"text-3xl font-bold text-gray-900\">{{ stats.totalSchedules }}</p>
        </div>
        <div class=\"bg-yellow-50 rounded-lg shadow p-6 border-l-4 border-yellow-500\">
            <p class=\"text-sm text-yellow-700\">Pendiente</p>
            <p class=\"text-3xl font-bold text-yellow-900\">{{ stats.totalPending|number_format(2, ',', '.') }} €</p>
        </div>
        <div class=\"bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-500\">
            <p class=\"text-sm text-green-700\">Pagado</p>
            <p class=\"text-3xl font-bold text-green-900\">{{ stats.totalPaid|number_format(2, ',', '.') }} €</p>
        </div>
        <div class=\"bg-red-50 rounded-lg shadow p-6 border-l-4 border-red-500\">
            <p class=\"text-sm text-red-700\">Fallido</p>
            <p class=\"text-3xl font-bold text-red-900\">{{ stats.totalFailed|number_format(2, ',', '.') }} €</p>
        </div>
    </div>

    <!-- Tabla de pagos -->
    <div class=\"bg-white shadow rounded-lg overflow-hidden\">
        <table class=\"min-w-full divide-y divide-gray-200\">
            <thead class=\"bg-gray-50\">
                <tr>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        ID
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Familia
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Cuidador
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Salario Mensual
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Tarifa (10%)
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Estado Pago
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Fecha Pago
                    </th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                        Stripe Session
                    </th>
                </tr>
            </thead>
            <tbody class=\"bg-white divide-y divide-gray-200\">
                {% for schedule in liveInSchedules %}
                    <tr class=\"hover:bg-gray-50\">
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900\">
                            #{{ schedule.id }}
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                            {{ schedule.family.fullName }}
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                            {{ schedule.caregiver.fullName }}
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                            {{ schedule.agreedRate|number_format(2, ',', '.') }} €
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900\">
                            {% if schedule.serviceFeeAmount %}
                                {{ schedule.serviceFeeAmount|number_format(2, ',', '.') }} €
                            {% else %}
                                <span class=\"text-gray-400\">-</span>
                            {% endif %}
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap\">
                            {% set statusColors = {
                                'pending': 'bg-yellow-100 text-yellow-800',
                                'paid': 'bg-green-100 text-green-800',
                                'failed': 'bg-red-100 text-red-800',
                                'cancelled': 'bg-gray-100 text-gray-800'
                            } %}
                            <span class=\"px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ statusColors[schedule.paymentStatus] ?? 'bg-gray-100 text-gray-800' }}\">
                                {{ schedule.paymentStatusLabel }}
                            </span>
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">
                            {% if schedule.paymentDate %}
                                {{ schedule.paymentDate|date('d/m/Y H:i') }}
                            {% else %}
                                <span class=\"text-gray-400\">-</span>
                            {% endif %}
                        </td>
                        <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono\">
                            {% if schedule.stripeSessionId %}
                                <a href=\"https://dashboard.stripe.com/test/checkout/sessions/{{ schedule.stripeSessionId }}\"
                                   target=\"_blank\"
                                   class=\"text-blue-600 hover:text-blue-900\">
                                    {{ schedule.stripeSessionId|slice(0, 20) }}...
                                </a>
                            {% else %}
                                <span class=\"text-gray-400\">-</span>
                            {% endif %}
                        </td>
                    </tr>
                {% else %}
                    <tr>
                        <td colspan=\"8\" class=\"px-6 py-12 text-center text-gray-500\">
                            No hay trabajos internos confirmados aún.
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/live_in_payments.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/live_in_payments.html.twig");
    }
}
