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

/* caregiver/families.html.twig */
class __TwigTemplate_3ea737c25846bc7e345516ec58e9f460 extends Template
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
        return "caregiver/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/families.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/families.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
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

        yield "Mis Familias - Cuidador";
        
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
        yield "<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">👥 Mis Familias</h1>
    <p class=\"text-gray-600 mt-1\">Familias con las que estás trabajando actualmente</p>
</div>

";
        // line 11
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 11, $this->source); })())) > 0)) {
            // line 12
            yield "    <div class=\"grid gap-6 md:grid-cols-2 lg:grid-cols-3\">
        ";
            // line 13
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["confirmedSchedules"]) || array_key_exists("confirmedSchedules", $context) ? $context["confirmedSchedules"] : (function () { throw new RuntimeError('Variable "confirmedSchedules" does not exist.', 13, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["schedule"]) {
                // line 14
                yield "            ";
                $context["family"] = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "family", [], "any", false, false, false, 14);
                // line 15
                yield "            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition\">
                <!-- Header con info básica -->
                <div class=\"bg-primary-50 border-b border-primary-100 px-6 py-4\">
                    <div class=\"flex items-start justify-between\">
                        <div class=\"flex-1\">
                            <h3 class=\"text-lg font-semibold text-gray-900\">
                                ";
                // line 21
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 21, $this->source); })()), "firstName", [], "any", false, false, false, 21), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 21, $this->source); })()), "lastName", [], "any", false, false, false, 21), "html", null, true);
                yield "
                            </h3>
                            <div class=\"flex items-center gap-2 mt-1 flex-wrap\">
                                <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                    ✓ Colaboración activa
                                </span>
                                ";
                // line 27
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "workMode", [], "any", false, false, false, 27) == "live-in")) {
                    // line 28
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                        🏠 Trabajo interno
                                    </span>
                                ";
                } else {
                    // line 32
                    yield "                                    <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        ⏰ Por horas
                                    </span>
                                ";
                }
                // line 36
                yield "                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de contacto -->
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
                // line 51
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 51, $this->source); })()), "email", [], "any", false, false, false, 51), "html", null, true);
                yield "</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z\"/>
                                </svg>
                                <span>";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 57, $this->source); })()), "phone", [], "any", false, false, false, 57), "html", null, true);
                yield "</span>
                            </div>
                            <div class=\"flex items-start gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span>";
                // line 63
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 63, $this->source); })()), "address", [], "any", false, false, false, 63), "html", null, true);
                yield ", ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 63, $this->source); })()), "postalCode", [], "any", false, false, false, 63), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 63, $this->source); })()), "city", [], "any", false, false, false, 63), "html", null, true);
                yield "</span>
                            </div>
                        </div>
                    </div>

                    <!-- Estado de pago -->
                    <div class=\"pt-4 border-t border-gray-200\">
                        <h4 class=\"text-sm font-medium text-gray-900 mb-2\">Estado del pago</h4>
                        ";
                // line 71
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["payments"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 71), [], "array", true, true, false, 71)) {
                    // line 72
                    yield "                            ";
                    $context["payment"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 72, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 72), [], "array", false, false, false, 72);
                    // line 73
                    yield "                            ";
                    if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 73, $this->source); })()), "status", [], "any", false, false, false, 73) == "completed")) {
                        // line 74
                        yield "                                <div class=\"flex items-center gap-2 p-3 bg-green-50 border border-green-200 rounded-lg\">
                                    <svg class=\"w-5 h-5 text-green-600 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                    </svg>
                                    <div class=\"flex-1\">
                                        <div class=\"text-sm font-medium text-green-900\">Pagado</div>
                                        <div class=\"text-xs text-green-700\">";
                        // line 80
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 80, $this->source); })()), "completedAt", [], "any", false, false, false, 80), "d/m/Y"), "html", null, true);
                        yield "</div>
                                    </div>
                                    <div class=\"text-sm font-bold text-green-900\">";
                        // line 82
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 82, $this->source); })()), "caregiverAmount", [], "any", false, false, false, 82), "html", null, true);
                        yield "€</div>
                                </div>
                            ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 84
(isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 84, $this->source); })()), "status", [], "any", false, false, false, 84) == "pending")) {
                        // line 85
                        yield "                                <div class=\"flex items-center gap-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                    <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 animate-pulse\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                    </svg>
                                    <div class=\"flex-1\">
                                        <div class=\"text-sm font-medium text-yellow-900\">Pago pendiente</div>
                                        <div class=\"text-xs text-yellow-700\">Esperando confirmación</div>
                                    </div>
                                    <div class=\"text-sm font-bold text-yellow-900\">";
                        // line 93
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 93, $this->source); })()), "caregiverAmount", [], "any", false, false, false, 93), "html", null, true);
                        yield "€</div>
                                </div>
                            ";
                    }
                    // line 96
                    yield "                        ";
                } else {
                    // line 97
                    yield "                            <div class=\"flex items-center gap-2 p-3 bg-gray-50 border border-gray-200 rounded-lg\">
                                <svg class=\"w-5 h-5 text-gray-400 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <div class=\"flex-1\">
                                    <div class=\"text-sm font-medium text-gray-700\">Sin pago registrado</div>
                                    <div class=\"text-xs text-gray-500\">La familia aún no ha pagado</div>
                                </div>
                            </div>
                        ";
                }
                // line 107
                yield "                    </div>

                    <!-- Acciones -->
                    <div class=\"pt-4 border-t border-gray-200 space-y-2\">
                        ";
                // line 111
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["pendingSchedules"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 111), [], "array", true, true, false, 111)) {
                    // line 112
                    yield "                        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_schedule_review", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 112)]), "html", null, true);
                    yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 ";
                    // line 113
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["unviewedChanges"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 113), [], "array", true, true, false, 113)) {
                        yield "bg-red-600 hover:bg-red-700";
                    } else {
                        yield "bg-yellow-600 hover:bg-yellow-700";
                    }
                    yield " text-white rounded-lg font-medium text-sm relative\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z\"/>
                            </svg>
                            ";
                    // line 117
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["unviewedChanges"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 117), [], "array", true, true, false, 117)) {
                        // line 118
                        yield "                                🔴 Cambios pendientes
                            ";
                    } else {
                        // line 120
                        yield "                                ⚡ Revisar horarios propuestos
                            ";
                    }
                    // line 122
                    yield "                        </a>
                        ";
                }
                // line 124
                yield "                        <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_conversation_start", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "id", [], "any", false, false, false, 124)]), "html", null, true);
                yield "\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm\">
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
            // line 136
            yield "    </div>
";
        } else {
            // line 138
            yield "    <!-- Estado vacío -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-12\">
        <div class=\"text-center\">
            <div class=\"text-6xl mb-4\">👥</div>
            <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes familias confirmadas</h3>
            <p class=\"text-gray-600 mb-6\">
                Cuando una familia confirme que quiere trabajar contigo después de la primera reunión, aparecerá aquí.
            </p>
            <div class=\"flex gap-3 justify-center\">
                <a href=\"";
            // line 147
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard");
            yield "\"
                   class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Ver solicitudes pendientes
                </a>
                <a href=\"";
            // line 151
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_messages");
            yield "\"
                   class=\"px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium\">
                    Ver mensajes
                </a>
            </div>
        </div>
    </div>
";
        }
        // line 159
        yield "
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
        return "caregiver/families.html.twig";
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
        return array (  351 => 159,  340 => 151,  333 => 147,  322 => 138,  318 => 136,  299 => 124,  295 => 122,  291 => 120,  287 => 118,  285 => 117,  274 => 113,  269 => 112,  267 => 111,  261 => 107,  249 => 97,  246 => 96,  240 => 93,  230 => 85,  228 => 84,  223 => 82,  218 => 80,  210 => 74,  207 => 73,  204 => 72,  202 => 71,  187 => 63,  178 => 57,  169 => 51,  152 => 36,  146 => 32,  140 => 28,  138 => 27,  127 => 21,  119 => 15,  116 => 14,  112 => 13,  109 => 12,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block title %}Mis Familias - Cuidador{% endblock %}

{% block content %}
<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">👥 Mis Familias</h1>
    <p class=\"text-gray-600 mt-1\">Familias con las que estás trabajando actualmente</p>
</div>

{% if confirmedSchedules|length > 0 %}
    <div class=\"grid gap-6 md:grid-cols-2 lg:grid-cols-3\">
        {% for schedule in confirmedSchedules %}
            {% set family = schedule.family %}
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition\">
                <!-- Header con info básica -->
                <div class=\"bg-primary-50 border-b border-primary-100 px-6 py-4\">
                    <div class=\"flex items-start justify-between\">
                        <div class=\"flex-1\">
                            <h3 class=\"text-lg font-semibold text-gray-900\">
                                {{ family.firstName }} {{ family.lastName }}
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
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de contacto -->
                <div class=\"p-6 space-y-4\">
                    <div>
                        <h4 class=\"text-sm font-medium text-gray-900 mb-3\">Información de contacto</h4>
                        <div class=\"space-y-2\">
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                                    <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                                </svg>
                                <span>{{ family.email }}</span>
                            </div>
                            <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path d=\"M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z\"/>
                                </svg>
                                <span>{{ family.phone }}</span>
                            </div>
                            <div class=\"flex items-start gap-2 text-sm text-gray-600\">
                                <svg class=\"w-4 h-4 text-gray-400 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span>{{ family.address }}, {{ family.postalCode }} {{ family.city }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Estado de pago -->
                    <div class=\"pt-4 border-t border-gray-200\">
                        <h4 class=\"text-sm font-medium text-gray-900 mb-2\">Estado del pago</h4>
                        {% if payments[schedule.id] is defined %}
                            {% set payment = payments[schedule.id] %}
                            {% if payment.status == 'completed' %}
                                <div class=\"flex items-center gap-2 p-3 bg-green-50 border border-green-200 rounded-lg\">
                                    <svg class=\"w-5 h-5 text-green-600 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                    </svg>
                                    <div class=\"flex-1\">
                                        <div class=\"text-sm font-medium text-green-900\">Pagado</div>
                                        <div class=\"text-xs text-green-700\">{{ payment.completedAt|date('d/m/Y') }}</div>
                                    </div>
                                    <div class=\"text-sm font-bold text-green-900\">{{ payment.caregiverAmount }}€</div>
                                </div>
                            {% elseif payment.status == 'pending' %}
                                <div class=\"flex items-center gap-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg\">
                                    <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 animate-pulse\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                    </svg>
                                    <div class=\"flex-1\">
                                        <div class=\"text-sm font-medium text-yellow-900\">Pago pendiente</div>
                                        <div class=\"text-xs text-yellow-700\">Esperando confirmación</div>
                                    </div>
                                    <div class=\"text-sm font-bold text-yellow-900\">{{ payment.caregiverAmount }}€</div>
                                </div>
                            {% endif %}
                        {% else %}
                            <div class=\"flex items-center gap-2 p-3 bg-gray-50 border border-gray-200 rounded-lg\">
                                <svg class=\"w-5 h-5 text-gray-400 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <div class=\"flex-1\">
                                    <div class=\"text-sm font-medium text-gray-700\">Sin pago registrado</div>
                                    <div class=\"text-xs text-gray-500\">La familia aún no ha pagado</div>
                                </div>
                            </div>
                        {% endif %}
                    </div>

                    <!-- Acciones -->
                    <div class=\"pt-4 border-t border-gray-200 space-y-2\">
                        {% if pendingSchedules[schedule.id] is defined %}
                        <a href=\"{{ path('app_caregiver_schedule_review', {workScheduleId: schedule.id}) }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 {% if unviewedChanges[schedule.id] is defined %}bg-red-600 hover:bg-red-700{% else %}bg-yellow-600 hover:bg-yellow-700{% endif %} text-white rounded-lg font-medium text-sm relative\">
                            <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z\"/>
                            </svg>
                            {% if unviewedChanges[schedule.id] is defined %}
                                🔴 Cambios pendientes
                            {% else %}
                                ⚡ Revisar horarios propuestos
                            {% endif %}
                        </a>
                        {% endif %}
                        <a href=\"{{ path('app_conversation_start', {workScheduleId: schedule.id}) }}\"
                           class=\"w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm\">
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
            <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes familias confirmadas</h3>
            <p class=\"text-gray-600 mb-6\">
                Cuando una familia confirme que quiere trabajar contigo después de la primera reunión, aparecerá aquí.
            </p>
            <div class=\"flex gap-3 justify-center\">
                <a href=\"{{ path('app_caregiver_dashboard') }}\"
                   class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Ver solicitudes pendientes
                </a>
                <a href=\"{{ path('app_caregiver_messages') }}\"
                   class=\"px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium\">
                    Ver mensajes
                </a>
            </div>
        </div>
    </div>
{% endif %}

{% endblock %}
", "caregiver/families.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/families.html.twig");
    }
}
