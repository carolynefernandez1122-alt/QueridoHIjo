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

/* family/caregivers.html.twig */
class __TwigTemplate_53b94aa5a8e971823737a18818573993 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/caregivers.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/caregivers.html.twig"));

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

        yield "Mis Cuidadores - Familia";
        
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
        yield "<div x-data=\"reviewManager()\" x-init=\"init()\">
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">👥 Mis Cuidadores</h1>
        <p class=\"text-gray-600 mt-1\">Cuidadores con los que estás trabajando actualmente</p>
    </div>

    ";
        // line 12
        if (((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 12, $this->source); })())) > 0) || (Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["endedSchedules"]) || array_key_exists("endedSchedules", $context) ? $context["endedSchedules"] : (function () { throw new RuntimeError('Variable "endedSchedules" does not exist.', 12, $this->source); })())) > 0))) {
            // line 13
            yield "        <div class=\"grid gap-6 md:grid-cols-2 lg:grid-cols-3\">
        ";
            // line 14
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 14, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["schedule"]) {
                // line 15
                yield "            ";
                $context["caregiver"] = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "caregiver", [], "any", false, false, false, 15);
                // line 16
                yield "            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition\">
                <!-- Header con info básica -->
                <div class=\"bg-primary-50 border-b border-primary-100 px-6 py-4\">
                    <div class=\"flex items-start justify-between\">
                        <div class=\"flex-1\">
                            <h3 class=\"text-lg font-semibold text-gray-900\">
                                ";
                // line 22
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 22, $this->source); })()), "firstName", [], "any", false, false, false, 22), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 22, $this->source); })()), "lastName", [], "any", false, false, false, 22), "html", null, true);
                yield "
                            </h3>
                            <div class=\"flex items-center gap-2 mt-1 flex-wrap\">
                                <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                    ✓ Colaboración activa
                                </span>
                                ";
                // line 28
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 28) == "live-in")) {
                    // line 29
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                        🏠 Trabajo interno
                                    </span>
                                ";
                } else {
                    // line 33
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        ⏰ Por horas
                                    </span>
                                ";
                }
                // line 37
                yield "                                ";
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiverRatings"] ?? null), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 37, $this->source); })()), "id", [], "any", false, false, false, 37), [], "array", true, true, false, 37) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiverRatings"]) || array_key_exists("caregiverRatings", $context) ? $context["caregiverRatings"] : (function () { throw new RuntimeError('Variable "caregiverRatings" does not exist.', 37, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 37, $this->source); })()), "id", [], "any", false, false, false, 37), [], "array", false, false, false, 37), "average", [], "any", false, false, false, 37))) {
                    // line 38
                    yield "                                    <span class=\"inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-800 border border-yellow-200\">
                                        ⭐ ";
                    // line 39
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiverRatings"]) || array_key_exists("caregiverRatings", $context) ? $context["caregiverRatings"] : (function () { throw new RuntimeError('Variable "caregiverRatings" does not exist.', 39, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 39, $this->source); })()), "id", [], "any", false, false, false, 39), [], "array", false, false, false, 39), "average", [], "any", false, false, false, 39), "html", null, true);
                    yield "/5
                                        <span class=\"text-yellow-600\">(";
                    // line 40
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiverRatings"]) || array_key_exists("caregiverRatings", $context) ? $context["caregiverRatings"] : (function () { throw new RuntimeError('Variable "caregiverRatings" does not exist.', 40, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40), [], "array", false, false, false, 40), "count", [], "any", false, false, false, 40), "html", null, true);
                    yield ")</span>
                                    </span>
                                ";
                }
                // line 43
                yield "                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del cuidador -->
                <div class=\"p-6 space-y-4\">
                    <div>
                        <h4 class=\"text-sm font-medium text-gray-900 mb-3\">Información de contacto</h4>
                        <div class=\"space-y-2\">
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                    <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                </svg>
                                <span>";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 58, $this->source); })()), "email", [], "any", false, false, false, 58), "html", null, true);
                yield "</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z\"/>
                                </svg>
                                <span>";
                // line 64
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 64, $this->source); })()), "phone", [], "any", false, false, false, 64), "html", null, true);
                yield "</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                                </svg>
                                ";
                // line 71
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 71) == "live-in")) {
                    // line 72
                    yield "                                    <span class=\"font-medium text-purple-700\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "agreedRate", [], "any", false, false, false, 72), "html", null, true);
                    yield "€/mes 🏠</span>
                                ";
                } else {
                    // line 74
                    yield "                                    <span>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 74, $this->source); })()), "hourlyRate", [], "any", false, false, false, 74), "html", null, true);
                    yield "€/hora</span>
                                ";
                }
                // line 76
                yield "                            </div>
                        </div>
                    </div>

                    <!-- Servicios -->
                    <div class=\"pt-4 border-t border-gray-200\">
                        <h4 class=\"text-sm font-medium text-gray-900 mb-2\">Servicios</h4>
                        <div class=\"flex flex-wrap gap-1\">
                            ";
                // line 84
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 84, $this->source); })()), "services", [], "any", false, false, false, 84), 0, 3));
                foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
                    // line 85
                    yield "                                <span class=\"inline-block px-2 py-1 bg-primary-50 text-primary-700 text-xs rounded\">
                                    ";
                    // line 86
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
                    yield "
                                </span>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['service'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 89
                yield "                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class=\"pt-4 border-t border-gray-200 space-y-2\">
                        ";
                // line 94
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["newlyConfirmedSchedules"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 94), [], "array", true, true, false, 94)) {
                    // line 95
                    yield "                        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_schedule_confirmed", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 95)]), "html", null, true);
                    yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            ✅ Planning confirmado - Ver ahora
                        </a>
                        ";
                } else {
                    // line 103
                    yield "                        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_schedule_propose", ["caregiverId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 103, $this->source); })()), "id", [], "any", false, false, false, 103)]), "html", null, true);
                    yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Definir horarios
                        </a>
                        ";
                }
                // line 111
                yield "
                        <!-- Botón de pago - Solo mostrar para trabajo por horas (no para trabajo interno) -->
                        ";
                // line 113
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 113) == "hourly")) {
                    // line 114
                    yield "                            ";
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["payments"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 114), [], "array", true, true, false, 114)) {
                        // line 115
                        yield "                                ";
                        $context["payment"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 115, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 115), [], "array", false, false, false, 115);
                        // line 116
                        yield "                                ";
                        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 116, $this->source); })()), "status", [], "any", false, false, false, 116) == "completed")) {
                            // line 117
                            yield "                                    <!-- Pago completado -->
                                    <div class=\"w-full px-4 py-3 bg-green-50 border border-green-200 rounded-lg\">
                                        <div class=\"flex items-center gap-2 text-sm text-green-800\">
                                            <svg class=\"w-5 h-5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                            </svg>
                                            <div class=\"flex-1\">
                                                <div class=\"font-medium\">Pago completado</div>
                                                <div class=\"text-xs text-green-600\">";
                            // line 125
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 125, $this->source); })()), "completedAt", [], "any", false, false, false, 125), "d/m/Y H:i"), "html", null, true);
                            yield "</div>
                                            </div>
                                            <div class=\"font-bold\">";
                            // line 127
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 127, $this->source); })()), "amount", [], "any", false, false, false, 127), "html", null, true);
                            yield "€</div>
                                        </div>
                                    </div>
                                ";
                        } elseif ((CoreExtension::getAttribute($this->env, $this->source,                         // line 130
(isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 130, $this->source); })()), "status", [], "any", false, false, false, 130) == "pending")) {
                            // line 131
                            yield "                                    <!-- Pago pendiente -->
                                    <div class=\"w-full px-4 py-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                        <div class=\"flex items-center gap-2 text-sm text-yellow-800\">
                                            <svg class=\"w-5 h-5 flex-shrink-0 animate-pulse\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                            </svg>
                                            <div class=\"flex-1\">
                                                <div class=\"font-medium\">Pago pendiente</div>
                                                <div class=\"text-xs text-yellow-600\">Esperando confirmación</div>
                                            </div>
                                            <div class=\"font-bold\">";
                            // line 141
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 141, $this->source); })()), "amount", [], "any", false, false, false, 141), "html", null, true);
                            yield "€</div>
                                        </div>
                                    </div>
                                ";
                        }
                        // line 145
                        yield "                            ";
                    } else {
                        // line 146
                        yield "                                <!-- No hay pago - Mostrar botón -->
                                <button @click=\"initiatePayment(";
                        // line 147
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 147), "html", null, true);
                        yield ")\"
                                        :disabled=\"processingPayment\"
                                        class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm disabled:opacity-50 disabled:cursor-not-allowed transition\">
                                    <svg class=\"w-4 h-4\" :class=\"{'animate-spin': processingPayment}\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                        <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                                    </svg>
                                    <span x-text=\"processingPayment ? 'Procesando...' : '💳 Pagar'\"></span>
                                </button>
                            ";
                    }
                    // line 157
                    yield "                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 157) == "live-in")) {
                    // line 158
                    yield "                            <!-- Trabajo interno - El pago se gestiona por email al aceptar la propuesta -->
                            ";
                    // line 159
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentStatus", [], "any", false, false, false, 159) == "paid")) {
                        // line 160
                        yield "                                <div class=\"w-full px-4 py-3 bg-green-50 border border-green-200 rounded-lg\">
                                    <div class=\"flex items-center gap-2 text-sm text-green-800\">
                                        <svg class=\"w-5 h-5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        <div class=\"flex-1\">
                                            <div class=\"font-medium\">Tarifa pagada 🏠</div>
                                            <div class=\"text-xs text-green-600\">
                                                ";
                        // line 168
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentDate", [], "any", false, false, false, 168)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "paymentDate", [], "any", false, false, false, 168), "d/m/Y H:i"), "html", null, true)) : ("Pagado"));
                        yield "
                                            </div>
                                        </div>
                                        <div class=\"font-bold\">";
                        // line 171
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "serviceFeeAmount", [], "any", false, false, false, 171), "html", null, true);
                        yield "€</div>
                                    </div>
                                </div>
                            ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 174
$context["schedule"], "paymentStatus", [], "any", false, false, false, 174) == "pending")) {
                        // line 175
                        yield "                                <div class=\"w-full px-4 py-3 bg-purple-50 border border-purple-200 rounded-lg\">
                                    <div class=\"flex items-center gap-2 text-sm text-purple-800\">
                                        <svg class=\"w-5 h-5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                            <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                        </svg>
                                        <div class=\"flex-1\">
                                            <div class=\"font-medium\">Enlace enviado por email 🏠</div>
                                            <div class=\"text-xs text-purple-600\">Revisa tu correo para pagar</div>
                                        </div>
                                    </div>
                                </div>
                            ";
                    }
                    // line 188
                    yield "                        ";
                }
                // line 189
                yield "
                        <a href=\"";
                // line 190
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_messages");
                yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                            </svg>
                            Enviar mensaje
                        </a>

                        <!-- Botón de valoración para trabajos activos -->
                        ";
                // line 200
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["existingReviews"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 200), [], "array", true, true, false, 200)) {
                    // line 201
                    yield "                            <!-- Ya valorado -->
                            <div class=\"w-full px-4 py-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                <div class=\"flex items-center gap-2 text-sm\">
                                    <span class=\"text-yellow-700 font-medium\">⭐ Ya valoraste este cuidador</span>
                                    <span class=\"text-yellow-600\">(";
                    // line 205
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["existingReviews"]) || array_key_exists("existingReviews", $context) ? $context["existingReviews"] : (function () { throw new RuntimeError('Variable "existingReviews" does not exist.', 205, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 205), [], "array", false, false, false, 205), "rating", [], "any", false, false, false, 205), "html", null, true);
                    yield "/5)</span>
                                </div>
                            </div>
                        ";
                } else {
                    // line 209
                    yield "                            <!-- Botón para valorar -->
                            <button @click=\"openReviewModal(";
                    // line 210
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 210), "html", null, true);
                    yield ", '";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 210, $this->source); })()), "firstName", [], "any", false, false, false, 210), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 210, $this->source); })()), "lastName", [], "any", false, false, false, 210), "html", null, true);
                    yield "')\"
                                    class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium text-sm\">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                </svg>
                                ⭐ Valorar cuidador
                            </button>
                        ";
                }
                // line 218
                yield "
                        <!-- Botón de finalizar contrato -->
                        <button @click=\"openEndContractModal(";
                // line 220
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 220), "html", null, true);
                yield ", '";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 220, $this->source); })()), "firstName", [], "any", false, false, false, 220), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 220, $this->source); })()), "lastName", [], "any", false, false, false, 220), "html", null, true);
                yield "')\"
                                class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                            </svg>
                            🚫 Finalizar contrato
                        </button>
                    </div>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['schedule'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 231
            yield "
        ";
            // line 233
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["endedSchedules"]) || array_key_exists("endedSchedules", $context) ? $context["endedSchedules"] : (function () { throw new RuntimeError('Variable "endedSchedules" does not exist.', 233, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["schedule"]) {
                // line 234
                yield "            ";
                $context["caregiver"] = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "caregiver", [], "any", false, false, false, 234);
                // line 235
                yield "            ";
                $context["isNewlyEnded"] = CoreExtension::getAttribute($this->env, $this->source, ($context["newlyEndedSchedules"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 235), [], "array", true, true, false, 235);
                // line 236
                yield "            <div class=\"bg-white rounded-lg shadow-sm border-4 ";
                yield (((($tmp = (isset($context["isNewlyEnded"]) || array_key_exists("isNewlyEnded", $context) ? $context["isNewlyEnded"] : (function () { throw new RuntimeError('Variable "isNewlyEnded" does not exist.', 236, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("border-red-500 animate-pulse") : ("border-red-300"));
                yield " overflow-hidden hover:shadow-md transition\">
                <!-- Header con info básica - Trabajo finalizado -->
                <div class=\"bg-red-50 border-b border-red-200 px-6 py-4\">
                    <div class=\"flex items-start justify-between\">
                        <div class=\"flex-1\">
                            <h3 class=\"text-lg font-semibold text-gray-900\">
                                ";
                // line 242
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 242, $this->source); })()), "firstName", [], "any", false, false, false, 242), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 242, $this->source); })()), "lastName", [], "any", false, false, false, 242), "html", null, true);
                yield "
                            </h3>
                            <div class=\"flex items-center gap-2 mt-1 flex-wrap\">
                                <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-200 text-red-900\">
                                    ⚠️ Trabajo finalizado
                                </span>
                                ";
                // line 248
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 248) == "live-in")) {
                    // line 249
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                        🏠 Trabajo interno
                                    </span>
                                ";
                } else {
                    // line 253
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        ⏰ Por horas
                                    </span>
                                ";
                }
                // line 257
                yield "                                ";
                if ((($tmp = (isset($context["isNewlyEnded"]) || array_key_exists("isNewlyEnded", $context) ? $context["isNewlyEnded"] : (function () { throw new RuntimeError('Variable "isNewlyEnded" does not exist.', 257, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 258
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        🔔 Nuevo
                                    </span>
                                ";
                }
                // line 262
                yield "                                ";
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiverRatings"] ?? null), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 262, $this->source); })()), "id", [], "any", false, false, false, 262), [], "array", true, true, false, 262) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiverRatings"]) || array_key_exists("caregiverRatings", $context) ? $context["caregiverRatings"] : (function () { throw new RuntimeError('Variable "caregiverRatings" does not exist.', 262, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 262, $this->source); })()), "id", [], "any", false, false, false, 262), [], "array", false, false, false, 262), "average", [], "any", false, false, false, 262))) {
                    // line 263
                    yield "                                    <span class=\"inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-800 border border-yellow-200\">
                                        ⭐ ";
                    // line 264
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiverRatings"]) || array_key_exists("caregiverRatings", $context) ? $context["caregiverRatings"] : (function () { throw new RuntimeError('Variable "caregiverRatings" does not exist.', 264, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 264, $this->source); })()), "id", [], "any", false, false, false, 264), [], "array", false, false, false, 264), "average", [], "any", false, false, false, 264), "html", null, true);
                    yield "/5
                                        <span class=\"text-yellow-600\">(";
                    // line 265
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiverRatings"]) || array_key_exists("caregiverRatings", $context) ? $context["caregiverRatings"] : (function () { throw new RuntimeError('Variable "caregiverRatings" does not exist.', 265, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 265, $this->source); })()), "id", [], "any", false, false, false, 265), [], "array", false, false, false, 265), "count", [], "any", false, false, false, 265), "html", null, true);
                    yield ")</span>
                                    </span>
                                ";
                }
                // line 268
                yield "                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del cuidador -->
                <div class=\"p-6 space-y-4\">
                    <!-- Motivo de finalización -->
                    <div class=\"bg-red-50 border border-red-200 rounded-lg p-4\">
                        <h4 class=\"text-sm font-semibold text-red-900 mb-2 flex items-center gap-2\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Motivo de finalización
                        </h4>
                        <p class=\"text-sm text-red-800\">
                            ";
                // line 284
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "caregiverMessage", [], "any", false, false, false, 284)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "caregiverMessage", [], "any", false, false, false, 284), "html", null, true)) : ("No se especificó un motivo"));
                yield "
                        </p>
                        <p class=\"text-xs text-red-600 mt-2\">
                            Finalizado el ";
                // line 287
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "updatedAt", [], "any", false, false, false, 287), "d/m/Y H:i"), "html", null, true);
                yield "
                        </p>
                    </div>

                    <div>
                        <h4 class=\"text-sm font-medium text-gray-900 mb-3\">Información de contacto</h4>
                        <div class=\"space-y-2\">
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                    <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                </svg>
                                <span>";
                // line 299
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 299, $this->source); })()), "email", [], "any", false, false, false, 299), "html", null, true);
                yield "</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z\"/>
                                </svg>
                                <span>";
                // line 305
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 305, $this->source); })()), "phone", [], "any", false, false, false, 305), "html", null, true);
                yield "</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                                </svg>
                                ";
                // line 312
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 312) == "live-in")) {
                    // line 313
                    yield "                                    <span class=\"font-medium text-purple-700\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "agreedRate", [], "any", false, false, false, 313), "html", null, true);
                    yield "€/mes 🏠</span>
                                ";
                } else {
                    // line 315
                    yield "                                    <span>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 315, $this->source); })()), "hourlyRate", [], "any", false, false, false, 315), "html", null, true);
                    yield "€/hora</span>
                                ";
                }
                // line 317
                yield "                            </div>
                        </div>
                    </div>

                    <!-- Servicios -->
                    <div class=\"pt-4 border-t border-gray-200\">
                        <h4 class=\"text-sm font-medium text-gray-900 mb-2\">Servicios</h4>
                        <div class=\"flex flex-wrap gap-1\">
                            ";
                // line 325
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 325, $this->source); })()), "services", [], "any", false, false, false, 325), 0, 3));
                foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
                    // line 326
                    yield "                                <span class=\"inline-block px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded\">
                                    ";
                    // line 327
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
                    yield "
                                </span>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['service'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 330
                yield "                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class=\"pt-4 border-t border-gray-200 space-y-2\">
                        <a href=\"";
                // line 335
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_schedule_confirmed", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 335)]), "html", null, true);
                yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M10 12a2 2 0 100-4 2 2 0 000 4z\"/>
                                <path fill-rule=\"evenodd\" d=\"M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Ver detalles del trabajo
                        </a>

                        <!-- Botón de valoración -->
                        ";
                // line 345
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["existingReviews"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 345), [], "array", true, true, false, 345)) {
                    // line 346
                    yield "                            <!-- Ya valorado -->
                            <div class=\"w-full px-4 py-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                <div class=\"flex items-center gap-2 text-sm\">
                                    <span class=\"text-yellow-700 font-medium\">⭐ Ya valoraste este trabajo</span>
                                    <span class=\"text-yellow-600\">(";
                    // line 350
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["existingReviews"]) || array_key_exists("existingReviews", $context) ? $context["existingReviews"] : (function () { throw new RuntimeError('Variable "existingReviews" does not exist.', 350, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 350), [], "array", false, false, false, 350), "rating", [], "any", false, false, false, 350), "html", null, true);
                    yield "/5 estrellas)</span>
                                </div>
                                ";
                    // line 352
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["existingReviews"]) || array_key_exists("existingReviews", $context) ? $context["existingReviews"] : (function () { throw new RuntimeError('Variable "existingReviews" does not exist.', 352, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 352), [], "array", false, false, false, 352), "comment", [], "any", false, false, false, 352)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 353
                        yield "                                    <p class=\"text-xs text-yellow-700 mt-1 italic\">\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["existingReviews"]) || array_key_exists("existingReviews", $context) ? $context["existingReviews"] : (function () { throw new RuntimeError('Variable "existingReviews" does not exist.', 353, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 353), [], "array", false, false, false, 353), "comment", [], "any", false, false, false, 353), 0, 50), "html", null, true);
                        yield "...\"</p>
                                ";
                    }
                    // line 355
                    yield "                            </div>
                        ";
                } else {
                    // line 357
                    yield "                            <!-- Botón para valorar -->
                            <button @click=\"openReviewModal(";
                    // line 358
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 358), "html", null, true);
                    yield ", '";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 358, $this->source); })()), "firstName", [], "any", false, false, false, 358), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 358, $this->source); })()), "lastName", [], "any", false, false, false, 358), "html", null, true);
                    yield "')\"
                                    class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium text-sm\">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                </svg>
                                ⭐ Valorar cuidador
                            </button>
                        ";
                }
                // line 366
                yield "
                        <a href=\"";
                // line 367
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_messages");
                yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                            </svg>
                            Enviar mensaje
                        </a>
                    </div>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['schedule'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 379
            yield "        </div>
    ";
        } else {
            // line 381
            yield "        <!-- Estado vacío -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-12\">
            <div class=\"text-center\">
                <div class=\"text-6xl mb-4\">👥</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes cuidadores confirmados</h3>
                <p class=\"text-gray-600 mb-6\">
                    Cuando confirmes que quieres trabajar con un cuidador, aparecerá aquí.
                </p>
                <div class=\"flex gap-3 justify-center\">
                    <a href=\"";
            // line 390
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
            yield "\"
                       class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                        Buscar cuidadores
                    </a>
                    <a href=\"";
            // line 394
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_messages");
            yield "\"
                       class=\"px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium\">
                        Ver mensajes
                    </a>
                </div>
            </div>
        </div>
    ";
        }
        // line 402
        yield "
    <!-- Modal de valoración -->
    <div x-show=\"showReviewModal\"
         x-cloak
         class=\"fixed inset-0 z-50 overflow-y-auto\"
         @click.self=\"closeReviewModal()\"
         style=\"display: none;\">
        <!-- Backdrop -->
        <div class=\"fixed inset-0 bg-black bg-opacity-50 transition-opacity\"></div>

        <!-- Modal content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-xl max-w-md w-full p-6\"
                 x-transition>
                <!-- Header -->
                <div class=\"flex items-start justify-between mb-4\">
                    <div>
                        <h3 class=\"text-xl font-bold text-gray-900\">⭐ Valorar Cuidador</h3>
                        <p class=\"text-sm text-gray-600 mt-1\" x-text=\"'Valora tu experiencia con ' + currentCaregiverName\"></p>
                    </div>
                    <button @click=\"closeReviewModal()\"
                            class=\"text-gray-400 hover:text-gray-600 transition\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                        </svg>
                    </button>
                </div>

                <!-- Rating stars -->
                <div class=\"mb-6\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-3\">
                        Calificación
                    </label>
                    <div class=\"flex gap-2 justify-center\">
                        <template x-for=\"star in 5\" :key=\"star\">
                            <button @click=\"rating = star\"
                                    type=\"button\"
                                    class=\"focus:outline-none transition-transform hover:scale-110\">
                                <svg class=\"w-12 h-12 transition-colors\"
                                     :class=\"star <= rating ? 'text-yellow-400 fill-current' : 'text-gray-300 fill-current'\"
                                     viewBox=\"0 0 20 20\">
                                    <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                </svg>
                            </button>
                        </template>
                    </div>
                    <p class=\"text-center text-sm text-gray-600 mt-2\" x-show=\"rating > 0\">
                        <span x-text=\"rating\"></span> de 5 estrellas
                    </p>
                </div>

                <!-- Comment textarea -->
                <div class=\"mb-6\">
                    <label for=\"review-comment\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Comentario (opcional)
                    </label>
                    <textarea id=\"review-comment\"
                              x-model=\"comment\"
                              rows=\"4\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent resize-none\"
                              placeholder=\"Cuéntanos sobre tu experiencia con este cuidador...\"></textarea>
                    <p class=\"text-xs text-gray-500 mt-1\">
                        <span x-text=\"comment.length\"></span> caracteres
                    </p>
                </div>

                <!-- Error message -->
                <div x-show=\"errorMessage\"
                     x-cloak
                     class=\"mb-4 p-3 bg-red-50 border border-red-200 rounded-lg\">
                    <p class=\"text-sm text-red-800\" x-text=\"errorMessage\"></p>
                </div>

                <!-- Actions -->
                <div class=\"flex gap-3\">
                    <button @click=\"closeReviewModal()\"
                            type=\"button\"
                            class=\"flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition\">
                        Cancelar
                    </button>
                    <button @click=\"submitReview()\"
                            type=\"button\"
                            :disabled=\"rating === 0 || submitting\"
                            class=\"flex-1 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium transition disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!submitting\">Enviar valoración</span>
                        <span x-show=\"submitting\" class=\"flex items-center justify-center gap-2\">
                            <svg class=\"animate-spin h-4 w-4\" fill=\"none\" viewBox=\"0 0 24 24\">
                                <circle class=\"opacity-25\" cx=\"12\" cy=\"12\" r=\"10\" stroke=\"currentColor\" stroke-width=\"4\"></circle>
                                <path class=\"opacity-75\" fill=\"currentColor\" d=\"M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\"></path>
                            </svg>
                            Enviando...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de testimonio (después de valoración 4-5 estrellas) -->
    <div x-show=\"showTestimonialModal\"
         x-cloak
         class=\"fixed inset-0 z-50 overflow-y-auto\"
         style=\"display: none;\">
        <!-- Backdrop -->
        <div class=\"fixed inset-0 bg-black bg-opacity-50 transition-opacity\"></div>

        <!-- Modal content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-xl max-w-md w-full p-6\"
                 x-transition>
                <!-- Header -->
                <div class=\"text-center mb-6\">
                    <div class=\"text-5xl mb-3\">🎉</div>
                    <h3 class=\"text-2xl font-bold text-gray-900 mb-2\">¡Gracias por tu valoración!</h3>
                    <p class=\"text-gray-600\">Vemos que estás contento con tu cuidador</p>
                </div>

                <!-- Body -->
                <div class=\"bg-primary-50 border border-primary-200 rounded-lg p-4 mb-6\">
                    <h4 class=\"font-semibold text-primary-900 mb-2\">💙 Ayuda a otras familias</h4>
                    <p class=\"text-sm text-primary-800\">
                        ¿Nos ayudas a crecer compartiendo tu experiencia con QueridoHijo?
                    </p>
                    <p class=\"text-xs text-primary-700 mt-2\">
                        Tu testimonio puede ayudar a otras familias a encontrar el cuidado que necesitan.
                    </p>
                </div>

                <!-- Actions -->
                <div class=\"flex flex-col gap-3\">
                    <button @click=\"goToTestimonialForm()\"
                            type=\"button\"
                            class=\"w-full px-4 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
                        💬 Sí, quiero compartir mi experiencia
                    </button>
                    <button @click=\"closeTestimonialModal()\"
                            type=\"button\"
                            class=\"w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition\">
                        Ahora no
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de finalizar contrato -->
    <div x-show=\"showEndContractModal\"
         x-cloak
         class=\"fixed inset-0 z-50 overflow-y-auto\"
         @click.self=\"closeEndContractModal()\"
         style=\"display: none;\">
        <!-- Backdrop -->
        <div class=\"fixed inset-0 bg-black bg-opacity-50 transition-opacity\"></div>

        <!-- Modal content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-xl max-w-md w-full p-6\"
                 x-transition>
                <!-- Header -->
                <div class=\"flex items-start justify-between mb-4\">
                    <div>
                        <h3 class=\"text-xl font-bold text-gray-900\">⚠️ Finalizar Contrato</h3>
                        <p class=\"text-sm text-gray-600 mt-1\" x-text=\"'¿Finalizar contrato con ' + currentEndContractCaregiverName + '?'\"></p>
                    </div>
                    <button @click=\"closeEndContractModal()\"
                            class=\"text-gray-400 hover:text-gray-600 transition\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                        </svg>
                    </button>
                </div>

                <!-- Warning -->
                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 rounded-lg\">
                    <p class=\"text-sm text-red-800\">
                        <strong>⚠️ Esta acción no se puede deshacer.</strong><br>
                        El cuidador recibirá una notificación por email informando la finalización del contrato.
                    </p>
                </div>

                <!-- Reason textarea -->
                <div class=\"mb-6\">
                    <label for=\"end-reason\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Motivo de finalización (obligatorio)
                    </label>
                    <textarea id=\"end-reason\"
                              x-model=\"endContractReason\"
                              rows=\"4\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none\"
                              placeholder=\"Por favor, explica el motivo de la finalización del contrato...\"></textarea>
                    <p class=\"text-xs text-gray-500 mt-1\">
                        Mínimo 10 caracteres - <span x-text=\"endContractReason.length\"></span> caracteres
                    </p>
                </div>

                <!-- Error message -->
                <div x-show=\"endContractErrorMessage\"
                     x-cloak
                     class=\"mb-4 p-3 bg-red-50 border border-red-200 rounded-lg\">
                    <p class=\"text-sm text-red-800\" x-text=\"endContractErrorMessage\"></p>
                </div>

                <!-- Actions -->
                <div class=\"flex gap-3\">
                    <button @click=\"closeEndContractModal()\"
                            type=\"button\"
                            class=\"flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition\">
                        Cancelar
                    </button>
                    <button @click=\"showConfirmationPopup()\"
                            type=\"button\"
                            :disabled=\"endContractReason.length < 10\"
                            class=\"flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition disabled:opacity-50 disabled:cursor-not-allowed\">
                        Finalizar contrato
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup de confirmación final -->
    <div x-show=\"showFinalConfirmationPopup\"
         x-cloak
         class=\"fixed inset-0 z-[60] overflow-y-auto\"
         style=\"display: none;\">
        <!-- Backdrop más oscuro -->
        <div class=\"fixed inset-0 bg-black bg-opacity-70 transition-opacity\"></div>

        <!-- Popup content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-2xl max-w-sm w-full p-6 border-4 border-red-500\"
                 x-transition
                 x-transition:enter=\"transition ease-out duration-300\"
                 x-transition:enter-start=\"opacity-0 transform scale-90\"
                 x-transition:enter-end=\"opacity-100 transform scale-100\">

                <!-- Icono de advertencia grande -->
                <div class=\"text-center mb-4\">
                    <div class=\"mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4\">
                        <svg class=\"h-10 w-10 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\"/>
                        </svg>
                    </div>

                    <h3 class=\"text-xl font-bold text-gray-900 mb-2\">
                        ⚠️ ¿Estás seguro?
                    </h3>

                    <p class=\"text-sm text-gray-700 mb-1\">
                        ¿Quieres finalizar este contrato con
                    </p>
                    <p class=\"text-base font-bold text-red-600 mb-3\" x-text=\"currentEndContractCaregiverName\"></p>

                    <div class=\"bg-red-50 border-2 border-red-300 rounded-lg p-3 mb-4\">
                        <p class=\"text-sm font-bold text-red-900\">
                            Esta acción no se puede deshacer
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class=\"flex flex-col gap-2\">
                    <button @click=\"executeFinalEndContract()\"
                            type=\"button\"
                            :disabled=\"submittingEndContract\"
                            class=\"w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold transition disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!submittingEndContract\">Sí, finalizar contrato</span>
                        <span x-show=\"submittingEndContract\" class=\"flex items-center justify-center gap-2\">
                            <svg class=\"animate-spin h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\">
                                <circle class=\"opacity-25\" cx=\"12\" cy=\"12\" r=\"10\" stroke=\"currentColor\" stroke-width=\"4\"></circle>
                                <path class=\"opacity-75\" fill=\"currentColor\" d=\"M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\"></path>
                            </svg>
                            Finalizando...
                        </span>
                    </button>
                    <button @click=\"closeFinalConfirmationPopup()\"
                            type=\"button\"
                            :disabled=\"submittingEndContract\"
                            class=\"w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition disabled:opacity-50\">
                        No, cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charger Stripe.js avant notre script -->
<script src=\"https://js.stripe.com/v3/\"></script>

<script>
function reviewManager() {
    return {
        // Payment-related (mantener funcionalidad de pago)
        processingPayment: false,
        stripe: null,
        stripeLoaded: false,

        // Review-related
        showReviewModal: false,
        currentWorkScheduleId: null,
        currentCaregiverName: '',
        rating: 0,
        comment: '',
        submitting: false,
        errorMessage: '',

        // Testimonial modal
        showTestimonialModal: false,

        // End contract modal
        showEndContractModal: false,
        showFinalConfirmationPopup: false,
        currentEndContractWorkScheduleId: null,
        currentEndContractCaregiverName: '',
        endContractReason: '',
        submittingEndContract: false,
        endContractErrorMessage: '',

        init() {
            // Inicializar Stripe para pagos
            this.waitForStripe();
        },

        waitForStripe() {
            if (typeof Stripe !== 'undefined') {
                const publicKey = '";
        // line 732
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("stripe_public_key", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["stripe_public_key"]) || array_key_exists("stripe_public_key", $context) ? $context["stripe_public_key"] : (function () { throw new RuntimeError('Variable "stripe_public_key" does not exist.', 732, $this->source); })()), "")) : ("")), "html", null, true);
        yield "';
                if (publicKey && publicKey !== '') {
                    try {
                        this.stripe = Stripe(publicKey);
                        this.stripeLoaded = true;
                    } catch (error) {
                        console.error('Error al inicializar Stripe:', error);
                    }
                }
            } else {
                setTimeout(() => this.waitForStripe(), 100);
            }
        },

        // Función de pago (mantener)
        async initiatePayment(workScheduleId) {
            if (this.processingPayment) return;

            if (!this.stripe) {
                alert('Stripe no está cargado todavía. Por favor, inténtalo de nuevo en un momento.');
                return;
            }

            this.processingPayment = true;

            try {
                const response = await fetch('/api/payment/create-checkout-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        workScheduleId: workScheduleId
                    })
                });

                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('text/html')) {
                    window.location.href = '/iniciar-sesion';
                    return;
                }

                const responseText = await response.text();

                if (!response.ok) {
                    let errorData;
                    try {
                        errorData = JSON.parse(responseText);
                    } catch (e) {
                        throw new Error('Error del servidor (código ' + response.status + ')');
                    }
                    throw new Error(errorData.error || 'Error al crear la sesión de pago');
                }

                const data = JSON.parse(responseText);
                const result = await this.stripe.redirectToCheckout({
                    sessionId: data.sessionId
                });

                if (result.error) {
                    throw new Error(result.error.message);
                }

            } catch (error) {
                console.error('Error al procesar el pago:', error);
                alert('Error al procesar el pago: ' + error.message);
                this.processingPayment = false;
            }
        },

        // Funciones de review
        openReviewModal(workScheduleId, caregiverName) {
            this.currentWorkScheduleId = workScheduleId;
            this.currentCaregiverName = caregiverName;
            this.rating = 0;
            this.comment = '';
            this.errorMessage = '';
            this.showReviewModal = true;
        },

        closeReviewModal() {
            this.showReviewModal = false;
            this.currentWorkScheduleId = null;
            this.currentCaregiverName = '';
            this.rating = 0;
            this.comment = '';
            this.errorMessage = '';
        },

        async submitReview() {
            if (this.rating === 0) {
                this.errorMessage = 'Por favor, selecciona una calificación';
                return;
            }

            if (this.submitting) return;

            this.submitting = true;
            this.errorMessage = '';

            try {
                const response = await fetch('/api/reviews/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        workScheduleId: this.currentWorkScheduleId,
                        rating: this.rating,
                        comment: this.comment
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Error al enviar la valoración');
                }

                // Éxito - cerrar el modal de review
                this.closeReviewModal();

                // Si la valoración fue de 4 o 5 estrellas, mostrar modal de testimonial
                if (this.rating >= 4) {
                    this.showTestimonialModal = true;
                } else {
                    // Si es menos de 4 estrellas, solo recargar
                    alert('¡Gracias por tu valoración! 🌟');
                    window.location.reload();
                }

            } catch (error) {
                console.error('Error al enviar review:', error);
                this.errorMessage = error.message;
                this.submitting = false;
            }
        },

        closeTestimonialModal() {
            this.showTestimonialModal = false;
            window.location.reload();
        },

        goToTestimonialForm() {
            window.location.href = '";
        // line 876
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_testimonial_form");
        yield "';
        },

        // Funciones de finalizar contrato
        openEndContractModal(workScheduleId, caregiverName) {
            this.currentEndContractWorkScheduleId = workScheduleId;
            this.currentEndContractCaregiverName = caregiverName;
            this.endContractReason = '';
            this.endContractErrorMessage = '';
            this.showEndContractModal = true;
        },

        closeEndContractModal() {
            this.showEndContractModal = false;
            this.showFinalConfirmationPopup = false;
            this.currentEndContractWorkScheduleId = null;
            this.currentEndContractCaregiverName = '';
            this.endContractReason = '';
            this.endContractErrorMessage = '';
        },

        showConfirmationPopup() {
            if (this.endContractReason.length < 10) {
                this.endContractErrorMessage = 'El motivo debe tener al menos 10 caracteres';
                return;
            }

            // Mostrar popup de confirmación final
            this.showFinalConfirmationPopup = true;
        },

        closeFinalConfirmationPopup() {
            this.showFinalConfirmationPopup = false;
        },

        async executeFinalEndContract() {
            if (this.submittingEndContract) return;

            this.submittingEndContract = true;
            this.endContractErrorMessage = '';

            try {
                const response = await fetch(`/api/work-schedule/\${this.currentEndContractWorkScheduleId}/end`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        reason: this.endContractReason
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Error al finalizar el contrato');
                }

                // Éxito - recargar página para mostrar cambios
                window.location.reload();

            } catch (error) {
                console.error('Error al finalizar contrato:', error);
                this.endContractErrorMessage = error.message;
                this.submittingEndContract = false;
                this.showFinalConfirmationPopup = false;
            }
        }
    };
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
        return "family/caregivers.html.twig";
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
        return array (  1246 => 876,  1099 => 732,  767 => 402,  756 => 394,  749 => 390,  738 => 381,  734 => 379,  716 => 367,  713 => 366,  698 => 358,  695 => 357,  691 => 355,  685 => 353,  683 => 352,  678 => 350,  672 => 346,  670 => 345,  657 => 335,  650 => 330,  641 => 327,  638 => 326,  634 => 325,  624 => 317,  618 => 315,  612 => 313,  610 => 312,  600 => 305,  591 => 299,  576 => 287,  570 => 284,  552 => 268,  546 => 265,  542 => 264,  539 => 263,  536 => 262,  530 => 258,  527 => 257,  521 => 253,  515 => 249,  513 => 248,  502 => 242,  492 => 236,  489 => 235,  486 => 234,  481 => 233,  478 => 231,  457 => 220,  453 => 218,  438 => 210,  435 => 209,  428 => 205,  422 => 201,  420 => 200,  407 => 190,  404 => 189,  401 => 188,  386 => 175,  384 => 174,  378 => 171,  372 => 168,  362 => 160,  360 => 159,  357 => 158,  354 => 157,  341 => 147,  338 => 146,  335 => 145,  328 => 141,  316 => 131,  314 => 130,  308 => 127,  303 => 125,  293 => 117,  290 => 116,  287 => 115,  284 => 114,  282 => 113,  278 => 111,  266 => 103,  254 => 95,  252 => 94,  245 => 89,  236 => 86,  233 => 85,  229 => 84,  219 => 76,  213 => 74,  207 => 72,  205 => 71,  195 => 64,  186 => 58,  169 => 43,  163 => 40,  159 => 39,  156 => 38,  153 => 37,  147 => 33,  141 => 29,  139 => 28,  128 => 22,  120 => 16,  117 => 15,  113 => 14,  110 => 13,  108 => 12,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% block title %}Mis Cuidadores - Familia{% endblock %}

{% block content %}
<div x-data=\"reviewManager()\" x-init=\"init()\">
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">👥 Mis Cuidadores</h1>
        <p class=\"text-gray-600 mt-1\">Cuidadores con los que estás trabajando actualmente</p>
    </div>

    {% if confirmedSchedules|length > 0 or endedSchedules|length > 0 %}
        <div class=\"grid gap-6 md:grid-cols-2 lg:grid-cols-3\">
        {% for schedule in confirmedSchedules %}
            {% set caregiver = schedule.caregiver %}
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition\">
                <!-- Header con info básica -->
                <div class=\"bg-primary-50 border-b border-primary-100 px-6 py-4\">
                    <div class=\"flex items-start justify-between\">
                        <div class=\"flex-1\">
                            <h3 class=\"text-lg font-semibold text-gray-900\">
                                {{ caregiver.firstName }} {{ caregiver.lastName }}
                            </h3>
                            <div class=\"flex items-center gap-2 mt-1 flex-wrap\">
                                <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                    ✓ Colaboración activa
                                </span>
                                {% if schedule.workMode == 'live-in' %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                        🏠 Trabajo interno
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        ⏰ Por horas
                                    </span>
                                {% endif %}
                                {% if caregiverRatings[caregiver.id] is defined and caregiverRatings[caregiver.id].average %}
                                    <span class=\"inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-800 border border-yellow-200\">
                                        ⭐ {{ caregiverRatings[caregiver.id].average }}/5
                                        <span class=\"text-yellow-600\">({{ caregiverRatings[caregiver.id].count }})</span>
                                    </span>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del cuidador -->
                <div class=\"p-6 space-y-4\">
                    <div>
                        <h4 class=\"text-sm font-medium text-gray-900 mb-3\">Información de contacto</h4>
                        <div class=\"space-y-2\">
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                    <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                </svg>
                                <span>{{ caregiver.email }}</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z\"/>
                                </svg>
                                <span>{{ caregiver.phone }}</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                                </svg>
                                {% if schedule.workMode == 'live-in' %}
                                    <span class=\"font-medium text-purple-700\">{{ schedule.agreedRate }}€/mes 🏠</span>
                                {% else %}
                                    <span>{{ caregiver.hourlyRate }}€/hora</span>
                                {% endif %}
                            </div>
                        </div>
                    </div>

                    <!-- Servicios -->
                    <div class=\"pt-4 border-t border-gray-200\">
                        <h4 class=\"text-sm font-medium text-gray-900 mb-2\">Servicios</h4>
                        <div class=\"flex flex-wrap gap-1\">
                            {% for service in caregiver.services|slice(0, 3) %}
                                <span class=\"inline-block px-2 py-1 bg-primary-50 text-primary-700 text-xs rounded\">
                                    {{ service }}
                                </span>
                            {% endfor %}
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class=\"pt-4 border-t border-gray-200 space-y-2\">
                        {% if newlyConfirmedSchedules[schedule.id] is defined %}
                        <a href=\"{{ path('app_schedule_confirmed', {workScheduleId: schedule.id}) }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            ✅ Planning confirmado - Ver ahora
                        </a>
                        {% else %}
                        <a href=\"{{ path('app_family_schedule_propose', {caregiverId: caregiver.id}) }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Definir horarios
                        </a>
                        {% endif %}

                        <!-- Botón de pago - Solo mostrar para trabajo por horas (no para trabajo interno) -->
                        {% if schedule.workMode == 'hourly' %}
                            {% if payments[schedule.id] is defined %}
                                {% set payment = payments[schedule.id] %}
                                {% if payment.status == 'completed' %}
                                    <!-- Pago completado -->
                                    <div class=\"w-full px-4 py-3 bg-green-50 border border-green-200 rounded-lg\">
                                        <div class=\"flex items-center gap-2 text-sm text-green-800\">
                                            <svg class=\"w-5 h-5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                            </svg>
                                            <div class=\"flex-1\">
                                                <div class=\"font-medium\">Pago completado</div>
                                                <div class=\"text-xs text-green-600\">{{ payment.completedAt|date('d/m/Y H:i') }}</div>
                                            </div>
                                            <div class=\"font-bold\">{{ payment.amount }}€</div>
                                        </div>
                                    </div>
                                {% elseif payment.status == 'pending' %}
                                    <!-- Pago pendiente -->
                                    <div class=\"w-full px-4 py-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                        <div class=\"flex items-center gap-2 text-sm text-yellow-800\">
                                            <svg class=\"w-5 h-5 flex-shrink-0 animate-pulse\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                            </svg>
                                            <div class=\"flex-1\">
                                                <div class=\"font-medium\">Pago pendiente</div>
                                                <div class=\"text-xs text-yellow-600\">Esperando confirmación</div>
                                            </div>
                                            <div class=\"font-bold\">{{ payment.amount }}€</div>
                                        </div>
                                    </div>
                                {% endif %}
                            {% else %}
                                <!-- No hay pago - Mostrar botón -->
                                <button @click=\"initiatePayment({{ schedule.id }})\"
                                        :disabled=\"processingPayment\"
                                        class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm disabled:opacity-50 disabled:cursor-not-allowed transition\">
                                    <svg class=\"w-4 h-4\" :class=\"{'animate-spin': processingPayment}\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                        <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                                    </svg>
                                    <span x-text=\"processingPayment ? 'Procesando...' : '💳 Pagar'\"></span>
                                </button>
                            {% endif %}
                        {% elseif schedule.workMode == 'live-in' %}
                            <!-- Trabajo interno - El pago se gestiona por email al aceptar la propuesta -->
                            {% if schedule.paymentStatus == 'paid' %}
                                <div class=\"w-full px-4 py-3 bg-green-50 border border-green-200 rounded-lg\">
                                    <div class=\"flex items-center gap-2 text-sm text-green-800\">
                                        <svg class=\"w-5 h-5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        <div class=\"flex-1\">
                                            <div class=\"font-medium\">Tarifa pagada 🏠</div>
                                            <div class=\"text-xs text-green-600\">
                                                {{ schedule.paymentDate ? schedule.paymentDate|date('d/m/Y H:i') : 'Pagado' }}
                                            </div>
                                        </div>
                                        <div class=\"font-bold\">{{ schedule.serviceFeeAmount }}€</div>
                                    </div>
                                </div>
                            {% elseif schedule.paymentStatus == 'pending' %}
                                <div class=\"w-full px-4 py-3 bg-purple-50 border border-purple-200 rounded-lg\">
                                    <div class=\"flex items-center gap-2 text-sm text-purple-800\">
                                        <svg class=\"w-5 h-5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                            <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                        </svg>
                                        <div class=\"flex-1\">
                                            <div class=\"font-medium\">Enlace enviado por email 🏠</div>
                                            <div class=\"text-xs text-purple-600\">Revisa tu correo para pagar</div>
                                        </div>
                                    </div>
                                </div>
                            {% endif %}
                        {% endif %}

                        <a href=\"{{ path('app_family_messages') }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                            </svg>
                            Enviar mensaje
                        </a>

                        <!-- Botón de valoración para trabajos activos -->
                        {% if existingReviews[schedule.id] is defined %}
                            <!-- Ya valorado -->
                            <div class=\"w-full px-4 py-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                <div class=\"flex items-center gap-2 text-sm\">
                                    <span class=\"text-yellow-700 font-medium\">⭐ Ya valoraste este cuidador</span>
                                    <span class=\"text-yellow-600\">({{ existingReviews[schedule.id].rating }}/5)</span>
                                </div>
                            </div>
                        {% else %}
                            <!-- Botón para valorar -->
                            <button @click=\"openReviewModal({{ schedule.id }}, '{{ caregiver.firstName }} {{ caregiver.lastName }}')\"
                                    class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium text-sm\">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                </svg>
                                ⭐ Valorar cuidador
                            </button>
                        {% endif %}

                        <!-- Botón de finalizar contrato -->
                        <button @click=\"openEndContractModal({{ schedule.id }}, '{{ caregiver.firstName }} {{ caregiver.lastName }}')\"
                                class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                            </svg>
                            🚫 Finalizar contrato
                        </button>
                    </div>
                </div>
            </div>
        {% endfor %}

        {# Trabajos finalizados #}
        {% for schedule in endedSchedules %}
            {% set caregiver = schedule.caregiver %}
            {% set isNewlyEnded = newlyEndedSchedules[schedule.id] is defined %}
            <div class=\"bg-white rounded-lg shadow-sm border-4 {{ isNewlyEnded ? 'border-red-500 animate-pulse' : 'border-red-300' }} overflow-hidden hover:shadow-md transition\">
                <!-- Header con info básica - Trabajo finalizado -->
                <div class=\"bg-red-50 border-b border-red-200 px-6 py-4\">
                    <div class=\"flex items-start justify-between\">
                        <div class=\"flex-1\">
                            <h3 class=\"text-lg font-semibold text-gray-900\">
                                {{ caregiver.firstName }} {{ caregiver.lastName }}
                            </h3>
                            <div class=\"flex items-center gap-2 mt-1 flex-wrap\">
                                <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-200 text-red-900\">
                                    ⚠️ Trabajo finalizado
                                </span>
                                {% if schedule.workMode == 'live-in' %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                        🏠 Trabajo interno
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        ⏰ Por horas
                                    </span>
                                {% endif %}
                                {% if isNewlyEnded %}
                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        🔔 Nuevo
                                    </span>
                                {% endif %}
                                {% if caregiverRatings[caregiver.id] is defined and caregiverRatings[caregiver.id].average %}
                                    <span class=\"inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-800 border border-yellow-200\">
                                        ⭐ {{ caregiverRatings[caregiver.id].average }}/5
                                        <span class=\"text-yellow-600\">({{ caregiverRatings[caregiver.id].count }})</span>
                                    </span>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del cuidador -->
                <div class=\"p-6 space-y-4\">
                    <!-- Motivo de finalización -->
                    <div class=\"bg-red-50 border border-red-200 rounded-lg p-4\">
                        <h4 class=\"text-sm font-semibold text-red-900 mb-2 flex items-center gap-2\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Motivo de finalización
                        </h4>
                        <p class=\"text-sm text-red-800\">
                            {{ schedule.caregiverMessage ?: 'No se especificó un motivo' }}
                        </p>
                        <p class=\"text-xs text-red-600 mt-2\">
                            Finalizado el {{ schedule.updatedAt|date('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <h4 class=\"text-sm font-medium text-gray-900 mb-3\">Información de contacto</h4>
                        <div class=\"space-y-2\">
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                    <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                </svg>
                                <span>{{ caregiver.email }}</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z\"/>
                                </svg>
                                <span>{{ caregiver.phone }}</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                                </svg>
                                {% if schedule.workMode == 'live-in' %}
                                    <span class=\"font-medium text-purple-700\">{{ schedule.agreedRate }}€/mes 🏠</span>
                                {% else %}
                                    <span>{{ caregiver.hourlyRate }}€/hora</span>
                                {% endif %}
                            </div>
                        </div>
                    </div>

                    <!-- Servicios -->
                    <div class=\"pt-4 border-t border-gray-200\">
                        <h4 class=\"text-sm font-medium text-gray-900 mb-2\">Servicios</h4>
                        <div class=\"flex flex-wrap gap-1\">
                            {% for service in caregiver.services|slice(0, 3) %}
                                <span class=\"inline-block px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded\">
                                    {{ service }}
                                </span>
                            {% endfor %}
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class=\"pt-4 border-t border-gray-200 space-y-2\">
                        <a href=\"{{ path('app_schedule_confirmed', {workScheduleId: schedule.id}) }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M10 12a2 2 0 100-4 2 2 0 000 4z\"/>
                                <path fill-rule=\"evenodd\" d=\"M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Ver detalles del trabajo
                        </a>

                        <!-- Botón de valoración -->
                        {% if existingReviews[schedule.id] is defined %}
                            <!-- Ya valorado -->
                            <div class=\"w-full px-4 py-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                <div class=\"flex items-center gap-2 text-sm\">
                                    <span class=\"text-yellow-700 font-medium\">⭐ Ya valoraste este trabajo</span>
                                    <span class=\"text-yellow-600\">({{ existingReviews[schedule.id].rating }}/5 estrellas)</span>
                                </div>
                                {% if existingReviews[schedule.id].comment %}
                                    <p class=\"text-xs text-yellow-700 mt-1 italic\">\"{{ existingReviews[schedule.id].comment|slice(0, 50) }}...\"</p>
                                {% endif %}
                            </div>
                        {% else %}
                            <!-- Botón para valorar -->
                            <button @click=\"openReviewModal({{ schedule.id }}, '{{ caregiver.firstName }} {{ caregiver.lastName }}')\"
                                    class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium text-sm\">
                                <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                </svg>
                                ⭐ Valorar cuidador
                            </button>
                        {% endif %}

                        <a href=\"{{ path('app_family_messages') }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium text-sm\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                            </svg>
                            Enviar mensaje
                        </a>
                    </div>
                </div>
            </div>
        {% endfor %}
        </div>
    {% else %}
        <!-- Estado vacío -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-12\">
            <div class=\"text-center\">
                <div class=\"text-6xl mb-4\">👥</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes cuidadores confirmados</h3>
                <p class=\"text-gray-600 mb-6\">
                    Cuando confirmes que quieres trabajar con un cuidador, aparecerá aquí.
                </p>
                <div class=\"flex gap-3 justify-center\">
                    <a href=\"{{ path('app_family_dashboard') }}\"
                       class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                        Buscar cuidadores
                    </a>
                    <a href=\"{{ path('app_family_messages') }}\"
                       class=\"px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium\">
                        Ver mensajes
                    </a>
                </div>
            </div>
        </div>
    {% endif %}

    <!-- Modal de valoración -->
    <div x-show=\"showReviewModal\"
         x-cloak
         class=\"fixed inset-0 z-50 overflow-y-auto\"
         @click.self=\"closeReviewModal()\"
         style=\"display: none;\">
        <!-- Backdrop -->
        <div class=\"fixed inset-0 bg-black bg-opacity-50 transition-opacity\"></div>

        <!-- Modal content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-xl max-w-md w-full p-6\"
                 x-transition>
                <!-- Header -->
                <div class=\"flex items-start justify-between mb-4\">
                    <div>
                        <h3 class=\"text-xl font-bold text-gray-900\">⭐ Valorar Cuidador</h3>
                        <p class=\"text-sm text-gray-600 mt-1\" x-text=\"'Valora tu experiencia con ' + currentCaregiverName\"></p>
                    </div>
                    <button @click=\"closeReviewModal()\"
                            class=\"text-gray-400 hover:text-gray-600 transition\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                        </svg>
                    </button>
                </div>

                <!-- Rating stars -->
                <div class=\"mb-6\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-3\">
                        Calificación
                    </label>
                    <div class=\"flex gap-2 justify-center\">
                        <template x-for=\"star in 5\" :key=\"star\">
                            <button @click=\"rating = star\"
                                    type=\"button\"
                                    class=\"focus:outline-none transition-transform hover:scale-110\">
                                <svg class=\"w-12 h-12 transition-colors\"
                                     :class=\"star <= rating ? 'text-yellow-400 fill-current' : 'text-gray-300 fill-current'\"
                                     viewBox=\"0 0 20 20\">
                                    <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                </svg>
                            </button>
                        </template>
                    </div>
                    <p class=\"text-center text-sm text-gray-600 mt-2\" x-show=\"rating > 0\">
                        <span x-text=\"rating\"></span> de 5 estrellas
                    </p>
                </div>

                <!-- Comment textarea -->
                <div class=\"mb-6\">
                    <label for=\"review-comment\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Comentario (opcional)
                    </label>
                    <textarea id=\"review-comment\"
                              x-model=\"comment\"
                              rows=\"4\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent resize-none\"
                              placeholder=\"Cuéntanos sobre tu experiencia con este cuidador...\"></textarea>
                    <p class=\"text-xs text-gray-500 mt-1\">
                        <span x-text=\"comment.length\"></span> caracteres
                    </p>
                </div>

                <!-- Error message -->
                <div x-show=\"errorMessage\"
                     x-cloak
                     class=\"mb-4 p-3 bg-red-50 border border-red-200 rounded-lg\">
                    <p class=\"text-sm text-red-800\" x-text=\"errorMessage\"></p>
                </div>

                <!-- Actions -->
                <div class=\"flex gap-3\">
                    <button @click=\"closeReviewModal()\"
                            type=\"button\"
                            class=\"flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition\">
                        Cancelar
                    </button>
                    <button @click=\"submitReview()\"
                            type=\"button\"
                            :disabled=\"rating === 0 || submitting\"
                            class=\"flex-1 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium transition disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!submitting\">Enviar valoración</span>
                        <span x-show=\"submitting\" class=\"flex items-center justify-center gap-2\">
                            <svg class=\"animate-spin h-4 w-4\" fill=\"none\" viewBox=\"0 0 24 24\">
                                <circle class=\"opacity-25\" cx=\"12\" cy=\"12\" r=\"10\" stroke=\"currentColor\" stroke-width=\"4\"></circle>
                                <path class=\"opacity-75\" fill=\"currentColor\" d=\"M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\"></path>
                            </svg>
                            Enviando...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de testimonio (después de valoración 4-5 estrellas) -->
    <div x-show=\"showTestimonialModal\"
         x-cloak
         class=\"fixed inset-0 z-50 overflow-y-auto\"
         style=\"display: none;\">
        <!-- Backdrop -->
        <div class=\"fixed inset-0 bg-black bg-opacity-50 transition-opacity\"></div>

        <!-- Modal content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-xl max-w-md w-full p-6\"
                 x-transition>
                <!-- Header -->
                <div class=\"text-center mb-6\">
                    <div class=\"text-5xl mb-3\">🎉</div>
                    <h3 class=\"text-2xl font-bold text-gray-900 mb-2\">¡Gracias por tu valoración!</h3>
                    <p class=\"text-gray-600\">Vemos que estás contento con tu cuidador</p>
                </div>

                <!-- Body -->
                <div class=\"bg-primary-50 border border-primary-200 rounded-lg p-4 mb-6\">
                    <h4 class=\"font-semibold text-primary-900 mb-2\">💙 Ayuda a otras familias</h4>
                    <p class=\"text-sm text-primary-800\">
                        ¿Nos ayudas a crecer compartiendo tu experiencia con QueridoHijo?
                    </p>
                    <p class=\"text-xs text-primary-700 mt-2\">
                        Tu testimonio puede ayudar a otras familias a encontrar el cuidado que necesitan.
                    </p>
                </div>

                <!-- Actions -->
                <div class=\"flex flex-col gap-3\">
                    <button @click=\"goToTestimonialForm()\"
                            type=\"button\"
                            class=\"w-full px-4 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
                        💬 Sí, quiero compartir mi experiencia
                    </button>
                    <button @click=\"closeTestimonialModal()\"
                            type=\"button\"
                            class=\"w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition\">
                        Ahora no
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de finalizar contrato -->
    <div x-show=\"showEndContractModal\"
         x-cloak
         class=\"fixed inset-0 z-50 overflow-y-auto\"
         @click.self=\"closeEndContractModal()\"
         style=\"display: none;\">
        <!-- Backdrop -->
        <div class=\"fixed inset-0 bg-black bg-opacity-50 transition-opacity\"></div>

        <!-- Modal content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-xl max-w-md w-full p-6\"
                 x-transition>
                <!-- Header -->
                <div class=\"flex items-start justify-between mb-4\">
                    <div>
                        <h3 class=\"text-xl font-bold text-gray-900\">⚠️ Finalizar Contrato</h3>
                        <p class=\"text-sm text-gray-600 mt-1\" x-text=\"'¿Finalizar contrato con ' + currentEndContractCaregiverName + '?'\"></p>
                    </div>
                    <button @click=\"closeEndContractModal()\"
                            class=\"text-gray-400 hover:text-gray-600 transition\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                        </svg>
                    </button>
                </div>

                <!-- Warning -->
                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 rounded-lg\">
                    <p class=\"text-sm text-red-800\">
                        <strong>⚠️ Esta acción no se puede deshacer.</strong><br>
                        El cuidador recibirá una notificación por email informando la finalización del contrato.
                    </p>
                </div>

                <!-- Reason textarea -->
                <div class=\"mb-6\">
                    <label for=\"end-reason\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Motivo de finalización (obligatorio)
                    </label>
                    <textarea id=\"end-reason\"
                              x-model=\"endContractReason\"
                              rows=\"4\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none\"
                              placeholder=\"Por favor, explica el motivo de la finalización del contrato...\"></textarea>
                    <p class=\"text-xs text-gray-500 mt-1\">
                        Mínimo 10 caracteres - <span x-text=\"endContractReason.length\"></span> caracteres
                    </p>
                </div>

                <!-- Error message -->
                <div x-show=\"endContractErrorMessage\"
                     x-cloak
                     class=\"mb-4 p-3 bg-red-50 border border-red-200 rounded-lg\">
                    <p class=\"text-sm text-red-800\" x-text=\"endContractErrorMessage\"></p>
                </div>

                <!-- Actions -->
                <div class=\"flex gap-3\">
                    <button @click=\"closeEndContractModal()\"
                            type=\"button\"
                            class=\"flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition\">
                        Cancelar
                    </button>
                    <button @click=\"showConfirmationPopup()\"
                            type=\"button\"
                            :disabled=\"endContractReason.length < 10\"
                            class=\"flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition disabled:opacity-50 disabled:cursor-not-allowed\">
                        Finalizar contrato
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup de confirmación final -->
    <div x-show=\"showFinalConfirmationPopup\"
         x-cloak
         class=\"fixed inset-0 z-[60] overflow-y-auto\"
         style=\"display: none;\">
        <!-- Backdrop más oscuro -->
        <div class=\"fixed inset-0 bg-black bg-opacity-70 transition-opacity\"></div>

        <!-- Popup content -->
        <div class=\"flex items-center justify-center min-h-screen p-4\">
            <div @click.stop
                 class=\"relative bg-white rounded-lg shadow-2xl max-w-sm w-full p-6 border-4 border-red-500\"
                 x-transition
                 x-transition:enter=\"transition ease-out duration-300\"
                 x-transition:enter-start=\"opacity-0 transform scale-90\"
                 x-transition:enter-end=\"opacity-100 transform scale-100\">

                <!-- Icono de advertencia grande -->
                <div class=\"text-center mb-4\">
                    <div class=\"mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4\">
                        <svg class=\"h-10 w-10 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\"/>
                        </svg>
                    </div>

                    <h3 class=\"text-xl font-bold text-gray-900 mb-2\">
                        ⚠️ ¿Estás seguro?
                    </h3>

                    <p class=\"text-sm text-gray-700 mb-1\">
                        ¿Quieres finalizar este contrato con
                    </p>
                    <p class=\"text-base font-bold text-red-600 mb-3\" x-text=\"currentEndContractCaregiverName\"></p>

                    <div class=\"bg-red-50 border-2 border-red-300 rounded-lg p-3 mb-4\">
                        <p class=\"text-sm font-bold text-red-900\">
                            Esta acción no se puede deshacer
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class=\"flex flex-col gap-2\">
                    <button @click=\"executeFinalEndContract()\"
                            type=\"button\"
                            :disabled=\"submittingEndContract\"
                            class=\"w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold transition disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!submittingEndContract\">Sí, finalizar contrato</span>
                        <span x-show=\"submittingEndContract\" class=\"flex items-center justify-center gap-2\">
                            <svg class=\"animate-spin h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\">
                                <circle class=\"opacity-25\" cx=\"12\" cy=\"12\" r=\"10\" stroke=\"currentColor\" stroke-width=\"4\"></circle>
                                <path class=\"opacity-75\" fill=\"currentColor\" d=\"M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\"></path>
                            </svg>
                            Finalizando...
                        </span>
                    </button>
                    <button @click=\"closeFinalConfirmationPopup()\"
                            type=\"button\"
                            :disabled=\"submittingEndContract\"
                            class=\"w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition disabled:opacity-50\">
                        No, cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charger Stripe.js avant notre script -->
<script src=\"https://js.stripe.com/v3/\"></script>

<script>
function reviewManager() {
    return {
        // Payment-related (mantener funcionalidad de pago)
        processingPayment: false,
        stripe: null,
        stripeLoaded: false,

        // Review-related
        showReviewModal: false,
        currentWorkScheduleId: null,
        currentCaregiverName: '',
        rating: 0,
        comment: '',
        submitting: false,
        errorMessage: '',

        // Testimonial modal
        showTestimonialModal: false,

        // End contract modal
        showEndContractModal: false,
        showFinalConfirmationPopup: false,
        currentEndContractWorkScheduleId: null,
        currentEndContractCaregiverName: '',
        endContractReason: '',
        submittingEndContract: false,
        endContractErrorMessage: '',

        init() {
            // Inicializar Stripe para pagos
            this.waitForStripe();
        },

        waitForStripe() {
            if (typeof Stripe !== 'undefined') {
                const publicKey = '{{ stripe_public_key|default('') }}';
                if (publicKey && publicKey !== '') {
                    try {
                        this.stripe = Stripe(publicKey);
                        this.stripeLoaded = true;
                    } catch (error) {
                        console.error('Error al inicializar Stripe:', error);
                    }
                }
            } else {
                setTimeout(() => this.waitForStripe(), 100);
            }
        },

        // Función de pago (mantener)
        async initiatePayment(workScheduleId) {
            if (this.processingPayment) return;

            if (!this.stripe) {
                alert('Stripe no está cargado todavía. Por favor, inténtalo de nuevo en un momento.');
                return;
            }

            this.processingPayment = true;

            try {
                const response = await fetch('/api/payment/create-checkout-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        workScheduleId: workScheduleId
                    })
                });

                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('text/html')) {
                    window.location.href = '/iniciar-sesion';
                    return;
                }

                const responseText = await response.text();

                if (!response.ok) {
                    let errorData;
                    try {
                        errorData = JSON.parse(responseText);
                    } catch (e) {
                        throw new Error('Error del servidor (código ' + response.status + ')');
                    }
                    throw new Error(errorData.error || 'Error al crear la sesión de pago');
                }

                const data = JSON.parse(responseText);
                const result = await this.stripe.redirectToCheckout({
                    sessionId: data.sessionId
                });

                if (result.error) {
                    throw new Error(result.error.message);
                }

            } catch (error) {
                console.error('Error al procesar el pago:', error);
                alert('Error al procesar el pago: ' + error.message);
                this.processingPayment = false;
            }
        },

        // Funciones de review
        openReviewModal(workScheduleId, caregiverName) {
            this.currentWorkScheduleId = workScheduleId;
            this.currentCaregiverName = caregiverName;
            this.rating = 0;
            this.comment = '';
            this.errorMessage = '';
            this.showReviewModal = true;
        },

        closeReviewModal() {
            this.showReviewModal = false;
            this.currentWorkScheduleId = null;
            this.currentCaregiverName = '';
            this.rating = 0;
            this.comment = '';
            this.errorMessage = '';
        },

        async submitReview() {
            if (this.rating === 0) {
                this.errorMessage = 'Por favor, selecciona una calificación';
                return;
            }

            if (this.submitting) return;

            this.submitting = true;
            this.errorMessage = '';

            try {
                const response = await fetch('/api/reviews/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        workScheduleId: this.currentWorkScheduleId,
                        rating: this.rating,
                        comment: this.comment
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Error al enviar la valoración');
                }

                // Éxito - cerrar el modal de review
                this.closeReviewModal();

                // Si la valoración fue de 4 o 5 estrellas, mostrar modal de testimonial
                if (this.rating >= 4) {
                    this.showTestimonialModal = true;
                } else {
                    // Si es menos de 4 estrellas, solo recargar
                    alert('¡Gracias por tu valoración! 🌟');
                    window.location.reload();
                }

            } catch (error) {
                console.error('Error al enviar review:', error);
                this.errorMessage = error.message;
                this.submitting = false;
            }
        },

        closeTestimonialModal() {
            this.showTestimonialModal = false;
            window.location.reload();
        },

        goToTestimonialForm() {
            window.location.href = '{{ path(\"app_testimonial_form\") }}';
        },

        // Funciones de finalizar contrato
        openEndContractModal(workScheduleId, caregiverName) {
            this.currentEndContractWorkScheduleId = workScheduleId;
            this.currentEndContractCaregiverName = caregiverName;
            this.endContractReason = '';
            this.endContractErrorMessage = '';
            this.showEndContractModal = true;
        },

        closeEndContractModal() {
            this.showEndContractModal = false;
            this.showFinalConfirmationPopup = false;
            this.currentEndContractWorkScheduleId = null;
            this.currentEndContractCaregiverName = '';
            this.endContractReason = '';
            this.endContractErrorMessage = '';
        },

        showConfirmationPopup() {
            if (this.endContractReason.length < 10) {
                this.endContractErrorMessage = 'El motivo debe tener al menos 10 caracteres';
                return;
            }

            // Mostrar popup de confirmación final
            this.showFinalConfirmationPopup = true;
        },

        closeFinalConfirmationPopup() {
            this.showFinalConfirmationPopup = false;
        },

        async executeFinalEndContract() {
            if (this.submittingEndContract) return;

            this.submittingEndContract = true;
            this.endContractErrorMessage = '';

            try {
                const response = await fetch(`/api/work-schedule/\${this.currentEndContractWorkScheduleId}/end`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        reason: this.endContractReason
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Error al finalizar el contrato');
                }

                // Éxito - recargar página para mostrar cambios
                window.location.reload();

            } catch (error) {
                console.error('Error al finalizar contrato:', error);
                this.endContractErrorMessage = error.message;
                this.submittingEndContract = false;
                this.showFinalConfirmationPopup = false;
            }
        }
    };
}
</script>

{% endblock %}
", "family/caregivers.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/caregivers.html.twig");
    }
}
