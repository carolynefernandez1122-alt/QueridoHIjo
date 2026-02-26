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

/* family/payments.html.twig */
class __TwigTemplate_cb2e823b1e9f4ef9d610d78efa8a8ad5 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "family/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/payments.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/payments.html.twig"));

        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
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

        yield "Mis Pagos - Familia";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 6
        yield "<div>
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">💳 Historial de Pagos</h1>
        <p class=\"text-gray-600 mt-1\">Todos tus pagos realizados en QueridoHijo</p>
    </div>

    ";
        // line 12
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 12, $this->source); })())) > 0)) {
            // line 13
            yield "        <!-- Estadísticas rápidas -->
        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4 mb-6\">
            ";
            // line 15
            $context["totalCompleted"] = 0;
            // line 16
            yield "            ";
            $context["totalPending"] = 0;
            // line 17
            yield "            ";
            $context["totalAmount"] = 0;
            // line 18
            yield "
            ";
            // line 19
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 19, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
                // line 20
                yield "                ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 20) == "completed")) {
                    // line 21
                    yield "                    ";
                    $context["totalCompleted"] = ((isset($context["totalCompleted"]) || array_key_exists("totalCompleted", $context) ? $context["totalCompleted"] : (function () { throw new RuntimeError('Variable "totalCompleted" does not exist.', 21, $this->source); })()) + 1);
                    // line 22
                    yield "                    ";
                    $context["totalAmount"] = ((isset($context["totalAmount"]) || array_key_exists("totalAmount", $context) ? $context["totalAmount"] : (function () { throw new RuntimeError('Variable "totalAmount" does not exist.', 22, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "amount", [], "any", false, false, false, 22));
                    // line 23
                    yield "                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 23) == "pending")) {
                    // line 24
                    yield "                    ";
                    $context["totalPending"] = ((isset($context["totalPending"]) || array_key_exists("totalPending", $context) ? $context["totalPending"] : (function () { throw new RuntimeError('Variable "totalPending" does not exist.', 24, $this->source); })()) + 1);
                    // line 25
                    yield "                ";
                }
                // line 26
                yield "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 27
            yield "
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-green-100 rounded-lg\">
                        <svg class=\"w-6 h-6 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"text-sm text-gray-600\">Pagos completados</p>
                        <p class=\"text-2xl font-bold text-gray-900\">";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalCompleted"]) || array_key_exists("totalCompleted", $context) ? $context["totalCompleted"] : (function () { throw new RuntimeError('Variable "totalCompleted" does not exist.', 37, $this->source); })()), "html", null, true);
            yield "</p>
                    </div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-yellow-100 rounded-lg\">
                        <svg class=\"w-6 h-6 text-yellow-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"text-sm text-gray-600\">Pagos pendientes</p>
                        <p class=\"text-2xl font-bold text-gray-900\">";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPending"]) || array_key_exists("totalPending", $context) ? $context["totalPending"] : (function () { throw new RuntimeError('Variable "totalPending" does not exist.', 51, $this->source); })()), "html", null, true);
            yield "</p>
                    </div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-primary-100 rounded-lg\">
                        <svg class=\"w-6 h-6 text-primary-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"text-sm text-gray-600\">Total pagado</p>
                        <p class=\"text-2xl font-bold text-gray-900\">";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["totalAmount"]) || array_key_exists("totalAmount", $context) ? $context["totalAmount"] : (function () { throw new RuntimeError('Variable "totalAmount" does not exist.', 66, $this->source); })()), 2, ",", "."), "html", null, true);
            yield "€</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de pagos -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
            <div class=\"overflow-x-auto\">
                <table class=\"min-w-full divide-y divide-gray-200\">
                    <thead class=\"bg-gray-50\">
                        <tr>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Fecha
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cuidador
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Descripción
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Monto
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Estado
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Acción
                            </th>
                        </tr>
                    </thead>
                    <tbody class=\"bg-white divide-y divide-gray-200\">
                        ";
            // line 99
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 99, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
                // line 100
                yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                ";
                // line 102
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "createdAt", [], "any", false, false, false, 102), "d/m/Y H:i"), "html", null, true);
                yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    ";
                // line 106
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiver", [], "any", false, false, false, 106), "firstName", [], "any", false, false, false, 106), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiver", [], "any", false, false, false, 106), "lastName", [], "any", false, false, false, 106), "html", null, true);
                yield "
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    ";
                // line 109
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiver", [], "any", false, false, false, 109), "email", [], "any", false, false, false, 109), "html", null, true);
                yield "
                                </div>
                            </td>
                            <td class=\"px-6 py-4 text-sm text-gray-900\">
                                <div class=\"max-w-xs truncate\" title=\"";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "description", [], "any", false, false, false, 113), "html", null, true);
                yield "\">
                                    ";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "description", [], "any", false, false, false, 114), "html", null, true);
                yield "
                                </div>
                                ";
                // line 116
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, true, false, 116), "total_hours", [], "any", true, true, false, 116)) {
                    // line 117
                    yield "                                    <div class=\"text-xs text-gray-500\">
                                        ";
                    // line 118
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, false, false, 118), "total_hours", [], "any", false, false, false, 118), "html", null, true);
                    yield " horas
                                    </div>
                                ";
                }
                // line 121
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-bold text-gray-900\">";
                // line 123
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "amount", [], "any", false, false, false, 123), "html", null, true);
                yield "€</div>
                                ";
                // line 124
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "platformCommission", [], "any", false, false, false, 124)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 125
                    yield "                                    <div class=\"text-xs text-gray-500\">
                                        Comisión: ";
                    // line 126
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "platformCommission", [], "any", false, false, false, 126), "html", null, true);
                    yield "€
                                    </div>
                                ";
                }
                // line 129
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 131
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 131) == "completed")) {
                    // line 132
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        <svg class=\"w-3 h-3 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Completado
                                    </span>
                                    ";
                    // line 138
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "completedAt", [], "any", false, false, false, 138)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 139
                        yield "                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            ";
                        // line 140
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "completedAt", [], "any", false, false, false, 140), "d/m/Y H:i"), "html", null, true);
                        yield "
                                        </div>
                                    ";
                    }
                    // line 143
                    yield "                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 143) == "pending")) {
                    // line 144
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        <svg class=\"w-3 h-3 mr-1 animate-pulse\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Pendiente
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 150
$context["payment"], "status", [], "any", false, false, false, 150) == "failed")) {
                    // line 151
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        <svg class=\"w-3 h-3 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Fallido
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 157
$context["payment"], "status", [], "any", false, false, false, 157) == "refunded")) {
                    // line 158
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        <svg class=\"w-3 h-3 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Reembolsado
                                    </span>
                                ";
                }
                // line 165
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                ";
                // line 167
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "workSchedule", [], "any", false, false, false, 167)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 168
                    yield "                                    <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_schedule_confirmed", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "workSchedule", [], "any", false, false, false, 168), "id", [], "any", false, false, false, 168)]), "html", null, true);
                    yield "\"
                                       class=\"text-primary-600 hover:text-primary-900 font-medium\">
                                        Ver planning
                                    </a>
                                ";
                } else {
                    // line 173
                    yield "                                    <span class=\"text-gray-400\">-</span>
                                ";
                }
                // line 175
                yield "                            </td>
                        </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 178
            yield "                    </tbody>
                </table>
            </div>
        </div>
    ";
        } else {
            // line 183
            yield "        <!-- Estado vacío -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-12\">
            <div class=\"text-center\">
                <div class=\"text-6xl mb-4\">💳</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes pagos</h3>
                <p class=\"text-gray-600 mb-6\">
                    Cuando realices un pago a un cuidador, aparecerá aquí el historial completo.
                </p>
                <a href=\"";
            // line 191
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
            yield "\"
                   class=\"inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z\" clip-rule=\"evenodd\"/>
                    </svg>
                    Ver mis cuidadores
                </a>
            </div>
        </div>
    ";
        }
        // line 201
        yield "</div>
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
        return "family/payments.html.twig";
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
        return array (  419 => 201,  406 => 191,  396 => 183,  389 => 178,  381 => 175,  377 => 173,  368 => 168,  366 => 167,  362 => 165,  353 => 158,  351 => 157,  343 => 151,  341 => 150,  333 => 144,  330 => 143,  324 => 140,  321 => 139,  319 => 138,  311 => 132,  309 => 131,  305 => 129,  299 => 126,  296 => 125,  294 => 124,  290 => 123,  286 => 121,  280 => 118,  277 => 117,  275 => 116,  270 => 114,  266 => 113,  259 => 109,  251 => 106,  244 => 102,  240 => 100,  236 => 99,  200 => 66,  182 => 51,  165 => 37,  153 => 27,  147 => 26,  144 => 25,  141 => 24,  138 => 23,  135 => 22,  132 => 21,  129 => 20,  125 => 19,  122 => 18,  119 => 17,  116 => 16,  114 => 15,  110 => 13,  108 => 12,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% block title %}Mis Pagos - Familia{% endblock %}

{% block content %}
<div>
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">💳 Historial de Pagos</h1>
        <p class=\"text-gray-600 mt-1\">Todos tus pagos realizados en QueridoHijo</p>
    </div>

    {% if payments|length > 0 %}
        <!-- Estadísticas rápidas -->
        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4 mb-6\">
            {% set totalCompleted = 0 %}
            {% set totalPending = 0 %}
            {% set totalAmount = 0 %}

            {% for payment in payments %}
                {% if payment.status == 'completed' %}
                    {% set totalCompleted = totalCompleted + 1 %}
                    {% set totalAmount = totalAmount + payment.amount %}
                {% elseif payment.status == 'pending' %}
                    {% set totalPending = totalPending + 1 %}
                {% endif %}
            {% endfor %}

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-green-100 rounded-lg\">
                        <svg class=\"w-6 h-6 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"text-sm text-gray-600\">Pagos completados</p>
                        <p class=\"text-2xl font-bold text-gray-900\">{{ totalCompleted }}</p>
                    </div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-yellow-100 rounded-lg\">
                        <svg class=\"w-6 h-6 text-yellow-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"text-sm text-gray-600\">Pagos pendientes</p>
                        <p class=\"text-2xl font-bold text-gray-900\">{{ totalPending }}</p>
                    </div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-primary-100 rounded-lg\">
                        <svg class=\"w-6 h-6 text-primary-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"text-sm text-gray-600\">Total pagado</p>
                        <p class=\"text-2xl font-bold text-gray-900\">{{ totalAmount|number_format(2, ',', '.') }}€</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de pagos -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
            <div class=\"overflow-x-auto\">
                <table class=\"min-w-full divide-y divide-gray-200\">
                    <thead class=\"bg-gray-50\">
                        <tr>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Fecha
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cuidador
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Descripción
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Monto
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Estado
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Acción
                            </th>
                        </tr>
                    </thead>
                    <tbody class=\"bg-white divide-y divide-gray-200\">
                        {% for payment in payments %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                {{ payment.createdAt|date('d/m/Y H:i') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    {{ payment.caregiver.firstName }} {{ payment.caregiver.lastName }}
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    {{ payment.caregiver.email }}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 text-sm text-gray-900\">
                                <div class=\"max-w-xs truncate\" title=\"{{ payment.description }}\">
                                    {{ payment.description }}
                                </div>
                                {% if payment.metadata.total_hours is defined %}
                                    <div class=\"text-xs text-gray-500\">
                                        {{ payment.metadata.total_hours }} horas
                                    </div>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-bold text-gray-900\">{{ payment.amount }}€</div>
                                {% if payment.platformCommission %}
                                    <div class=\"text-xs text-gray-500\">
                                        Comisión: {{ payment.platformCommission }}€
                                    </div>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if payment.status == 'completed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        <svg class=\"w-3 h-3 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Completado
                                    </span>
                                    {% if payment.completedAt %}
                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            {{ payment.completedAt|date('d/m/Y H:i') }}
                                        </div>
                                    {% endif %}
                                {% elseif payment.status == 'pending' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        <svg class=\"w-3 h-3 mr-1 animate-pulse\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Pendiente
                                    </span>
                                {% elseif payment.status == 'failed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        <svg class=\"w-3 h-3 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Fallido
                                    </span>
                                {% elseif payment.status == 'refunded' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        <svg class=\"w-3 h-3 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Reembolsado
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                {% if payment.workSchedule %}
                                    <a href=\"{{ path('app_schedule_confirmed', {workScheduleId: payment.workSchedule.id}) }}\"
                                       class=\"text-primary-600 hover:text-primary-900 font-medium\">
                                        Ver planning
                                    </a>
                                {% else %}
                                    <span class=\"text-gray-400\">-</span>
                                {% endif %}
                            </td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
    {% else %}
        <!-- Estado vacío -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-12\">
            <div class=\"text-center\">
                <div class=\"text-6xl mb-4\">💳</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes pagos</h3>
                <p class=\"text-gray-600 mb-6\">
                    Cuando realices un pago a un cuidador, aparecerá aquí el historial completo.
                </p>
                <a href=\"{{ path('app_family_caregivers') }}\"
                   class=\"inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z\" clip-rule=\"evenodd\"/>
                    </svg>
                    Ver mis cuidadores
                </a>
            </div>
        </div>
    {% endif %}
</div>
{% endblock %}
", "family/payments.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/payments.html.twig");
    }
}
