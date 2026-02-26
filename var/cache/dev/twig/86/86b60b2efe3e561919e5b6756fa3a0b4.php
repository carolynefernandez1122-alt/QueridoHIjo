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

/* caregiver/payments.html.twig */
class __TwigTemplate_64b1609ef7ec3c6a15367c3aa6566472 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/payments.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/payments.html.twig"));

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

        yield "Mis Pagos - Cuidador";
        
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
    <h1 class=\"text-3xl font-bold text-gray-900\">💰 Mis Pagos</h1>
    <p class=\"text-gray-600 mt-1\">Seguimiento de tus pagos y transferencias</p>
</div>

<!-- Explicación del sistema de pagos -->
<div class=\"bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6\">
    <h2 class=\"text-lg font-bold text-blue-900 mb-4\">📊 ¿Cómo funcionan los pagos?</h2>

    <div class=\"space-y-4\">
        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold\">1</div>
            <div>
                <p class=\"font-medium text-blue-900\">La familia paga a través de Stripe</p>
                <p class=\"text-sm text-blue-700\">El pago se realiza durante o después de la semana de trabajo</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold\">2</div>
            <div>
                <p class=\"font-medium text-blue-900\">Fin de semana de trabajo</p>
                <p class=\"text-sm text-blue-700\">La semana termina el domingo a las 23:59</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-amber-600 text-white rounded-full flex items-center justify-center font-bold\">3</div>
            <div>
                <p class=\"font-medium text-blue-900\">Período de reclamación (48h)</p>
                <p class=\"text-sm text-blue-700\">La familia tiene 48 horas después del fin de semana para reportar problemas</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-orange-600 text-white rounded-full flex items-center justify-center font-bold\">4</div>
            <div>
                <p class=\"font-medium text-blue-900\">Listo para transferir</p>
                <p class=\"text-sm text-blue-700\">Después de 48h, tu pago está disponible para ser transferido</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center font-bold\">5</div>
            <div>
                <p class=\"font-medium text-blue-900\">Transferencia a tu cuenta</p>
                <p class=\"text-sm text-blue-700\">QueridoHijo transfiere el dinero a tu cuenta bancaria (menos 10% de comisión)</p>
            </div>
        </div>
    </div>

    <div class=\"mt-4 pt-4 border-t border-blue-200\">
        <p class=\"text-sm text-blue-800\">
            <strong>💡 Nota:</strong> Asegúrate de tener tus <a href=\"";
        // line 59
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_settings");
        yield "\" class=\"underline font-medium\">datos bancarios configurados</a> para recibir las transferencias.
        </p>
    </div>
</div>

<!-- Resumen financiero -->
<div class=\"grid grid-cols-1 md:grid-cols-3 gap-4 mb-6\">
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Total recibido</p>
                <p class=\"text-3xl font-bold text-green-600 mt-1\">";
        // line 70
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 70, $this->source); })()), "totalReceived", [], "any", false, false, false, 70), 2, ",", "."), "html", null, true);
        yield "€</p>
            </div>
            <div class=\"p-3 bg-green-100 rounded-full\">
                <svg class=\"w-8 h-8 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                </svg>
            </div>
        </div>
        <p class=\"text-xs text-gray-500 mt-2\">Pagos ya transferidos</p>
    </div>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Pendiente de transferir</p>
                <p class=\"text-3xl font-bold text-orange-600 mt-1\">";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 85, $this->source); })()), "pending", [], "any", false, false, false, 85), 2, ",", "."), "html", null, true);
        yield "€</p>
            </div>
            <div class=\"p-3 bg-orange-100 rounded-full\">
                <svg class=\"w-8 h-8 text-orange-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path d=\"M8 5a1 1 0 100 2h5.586l-1.293 1.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L13.586 5H8zM12 15a1 1 0 100-2H6.414l1.293-1.293a1 1 0 10-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L6.414 15H12z\"/>
                </svg>
            </div>
        </div>
        <p class=\"text-xs text-gray-500 mt-2\">Listos para transferir</p>
    </div>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">En período reclamación</p>
                <p class=\"text-3xl font-bold text-amber-600 mt-1\">";
        // line 100
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 100, $this->source); })()), "inClaim", [], "any", false, false, false, 100), 2, ",", "."), "html", null, true);
        yield "€</p>
            </div>
            <div class=\"p-3 bg-amber-100 rounded-full\">
                <svg class=\"w-8 h-8 text-amber-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                </svg>
            </div>
        </div>
        <p class=\"text-xs text-gray-500 mt-2\">Esperando 48h</p>
    </div>
</div>

<!-- Historial de pagos -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
    <div class=\"px-6 py-4 border-b border-gray-200\">
        <h2 class=\"text-lg font-semibold text-gray-900\">Historial de pagos</h2>
    </div>

    ";
        // line 118
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 118, $this->source); })())) > 0)) {
            // line 119
            yield "        <div class=\"overflow-x-auto\">
            <table class=\"min-w-full divide-y divide-gray-200\">
                <thead class=\"bg-gray-50\">
                    <tr>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Fecha / Familia
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Semana de trabajo
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Horas
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Tu parte
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Estado
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Transferencia
                        </th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    ";
            // line 144
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 144, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
                // line 145
                yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    ";
                // line 148
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "family", [], "any", false, false, false, 148), "firstName", [], "any", false, false, false, 148), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "family", [], "any", false, false, false, 148), "lastName", [], "any", false, false, false, 148), "html", null, true);
                yield "
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    Pagado: ";
                // line 151
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "completedAt", [], "any", false, false, false, 151), "d/m/Y H:i"), "html", null, true);
                yield "
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 155
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "workSchedule", [], "any", false, false, false, 155)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 156
                    yield "                                    <div class=\"text-sm text-gray-900\">
                                        ";
                    // line 157
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "workSchedule", [], "any", false, false, false, 157), "startDate", [], "any", false, false, false, 157), "d/m/Y"), "html", null, true);
                    yield "
                                    </div>
                                    <div class=\"text-xs text-gray-500\">
                                        Semana terminada
                                    </div>
                                ";
                } else {
                    // line 163
                    yield "                                    <span class=\"text-gray-400\">-</span>
                                ";
                }
                // line 165
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    ";
                // line 168
                yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, true, false, 168), "total_hours", [], "any", true, true, false, 168) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, false, false, 168), "total_hours", [], "any", false, false, false, 168)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, false, false, 168), "total_hours", [], "any", false, false, false, 168), "html", null, true)) : ("-"));
                yield "h
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-bold text-gray-900\">
                                    ";
                // line 173
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiverAmount", [], "any", false, false, false, 173), "html", null, true);
                yield "€
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    (90% del total)
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 180
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 180) == "completed")) {
                    // line 181
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        ✓ Pagado
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 184
$context["payment"], "status", [], "any", false, false, false, 184) == "pending")) {
                    // line 185
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        ⏳ Pendiente
                                    </span>
                                ";
                }
                // line 189
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 191
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "transferredToCaregiver", [], "any", false, false, false, 191)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 192
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800\">
                                        ✓ Transferido
                                    </span>
                                    ";
                    // line 195
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "transferredAt", [], "any", false, false, false, 195)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 196
                        yield "                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            ";
                        // line 197
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "transferredAt", [], "any", false, false, false, 197), "d/m/Y"), "html", null, true);
                        yield "
                                        </div>
                                    ";
                    }
                    // line 200
                    yield "                                ";
                } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "isEligibleForTransfer", [], "method", false, false, false, 200)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 201
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800\">
                                        🔄 Por transferir
                                    </span>
                                ";
                } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 204
$context["payment"], "isInClaimPeriod", [], "method", false, false, false, 204)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 205
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800\">
                                        ⏳ 48h reclamación
                                    </span>
                                    ";
                    // line 208
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "workSchedule", [], "any", false, false, false, 208)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 209
                        yield "                                        ";
                        $context["claimEnd"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "workSchedule", [], "any", false, false, false, 209), "getClaimPeriodEndDate", [], "method", false, false, false, 209);
                        // line 210
                        yield "                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            Hasta ";
                        // line 211
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["claimEnd"]) || array_key_exists("claimEnd", $context) ? $context["claimEnd"] : (function () { throw new RuntimeError('Variable "claimEnd" does not exist.', 211, $this->source); })()), "d/m H:i"), "html", null, true);
                        yield "
                                        </div>
                                    ";
                    }
                    // line 214
                    yield "                                ";
                } else {
                    // line 215
                    yield "                                    <span class=\"text-gray-400\">-</span>
                                ";
                }
                // line 217
                yield "                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 220
            yield "                </tbody>
            </table>
        </div>
    ";
        } else {
            // line 224
            yield "        <div class=\"p-12 text-center\">
            <div class=\"text-6xl mb-4\">💰</div>
            <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes pagos</h3>
            <p class=\"text-gray-600 mb-6\">
                Cuando una familia pague por tu trabajo, aparecerá aquí.
            </p>
            <a href=\"";
            // line 230
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_families");
            yield "\"
               class=\"inline-block px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                Ver mis familias
            </a>
        </div>
    ";
        }
        // line 236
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
        return "caregiver/payments.html.twig";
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
        return array (  424 => 236,  415 => 230,  407 => 224,  401 => 220,  393 => 217,  389 => 215,  386 => 214,  380 => 211,  377 => 210,  374 => 209,  372 => 208,  367 => 205,  365 => 204,  360 => 201,  357 => 200,  351 => 197,  348 => 196,  346 => 195,  341 => 192,  339 => 191,  335 => 189,  329 => 185,  327 => 184,  322 => 181,  320 => 180,  310 => 173,  302 => 168,  297 => 165,  293 => 163,  284 => 157,  281 => 156,  279 => 155,  272 => 151,  264 => 148,  259 => 145,  255 => 144,  228 => 119,  226 => 118,  205 => 100,  187 => 85,  169 => 70,  155 => 59,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block title %}Mis Pagos - Cuidador{% endblock %}

{% block content %}
<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">💰 Mis Pagos</h1>
    <p class=\"text-gray-600 mt-1\">Seguimiento de tus pagos y transferencias</p>
</div>

<!-- Explicación del sistema de pagos -->
<div class=\"bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6\">
    <h2 class=\"text-lg font-bold text-blue-900 mb-4\">📊 ¿Cómo funcionan los pagos?</h2>

    <div class=\"space-y-4\">
        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold\">1</div>
            <div>
                <p class=\"font-medium text-blue-900\">La familia paga a través de Stripe</p>
                <p class=\"text-sm text-blue-700\">El pago se realiza durante o después de la semana de trabajo</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold\">2</div>
            <div>
                <p class=\"font-medium text-blue-900\">Fin de semana de trabajo</p>
                <p class=\"text-sm text-blue-700\">La semana termina el domingo a las 23:59</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-amber-600 text-white rounded-full flex items-center justify-center font-bold\">3</div>
            <div>
                <p class=\"font-medium text-blue-900\">Período de reclamación (48h)</p>
                <p class=\"text-sm text-blue-700\">La familia tiene 48 horas después del fin de semana para reportar problemas</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-orange-600 text-white rounded-full flex items-center justify-center font-bold\">4</div>
            <div>
                <p class=\"font-medium text-blue-900\">Listo para transferir</p>
                <p class=\"text-sm text-blue-700\">Después de 48h, tu pago está disponible para ser transferido</p>
            </div>
        </div>

        <div class=\"flex items-start gap-3\">
            <div class=\"flex-shrink-0 w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center font-bold\">5</div>
            <div>
                <p class=\"font-medium text-blue-900\">Transferencia a tu cuenta</p>
                <p class=\"text-sm text-blue-700\">QueridoHijo transfiere el dinero a tu cuenta bancaria (menos 10% de comisión)</p>
            </div>
        </div>
    </div>

    <div class=\"mt-4 pt-4 border-t border-blue-200\">
        <p class=\"text-sm text-blue-800\">
            <strong>💡 Nota:</strong> Asegúrate de tener tus <a href=\"{{ path('app_caregiver_settings') }}\" class=\"underline font-medium\">datos bancarios configurados</a> para recibir las transferencias.
        </p>
    </div>
</div>

<!-- Resumen financiero -->
<div class=\"grid grid-cols-1 md:grid-cols-3 gap-4 mb-6\">
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Total recibido</p>
                <p class=\"text-3xl font-bold text-green-600 mt-1\">{{ stats.totalReceived|number_format(2, ',', '.') }}€</p>
            </div>
            <div class=\"p-3 bg-green-100 rounded-full\">
                <svg class=\"w-8 h-8 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                </svg>
            </div>
        </div>
        <p class=\"text-xs text-gray-500 mt-2\">Pagos ya transferidos</p>
    </div>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Pendiente de transferir</p>
                <p class=\"text-3xl font-bold text-orange-600 mt-1\">{{ stats.pending|number_format(2, ',', '.') }}€</p>
            </div>
            <div class=\"p-3 bg-orange-100 rounded-full\">
                <svg class=\"w-8 h-8 text-orange-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path d=\"M8 5a1 1 0 100 2h5.586l-1.293 1.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L13.586 5H8zM12 15a1 1 0 100-2H6.414l1.293-1.293a1 1 0 10-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L6.414 15H12z\"/>
                </svg>
            </div>
        </div>
        <p class=\"text-xs text-gray-500 mt-2\">Listos para transferir</p>
    </div>

    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <p class=\"text-sm font-medium text-gray-600\">En período reclamación</p>
                <p class=\"text-3xl font-bold text-amber-600 mt-1\">{{ stats.inClaim|number_format(2, ',', '.') }}€</p>
            </div>
            <div class=\"p-3 bg-amber-100 rounded-full\">
                <svg class=\"w-8 h-8 text-amber-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                </svg>
            </div>
        </div>
        <p class=\"text-xs text-gray-500 mt-2\">Esperando 48h</p>
    </div>
</div>

<!-- Historial de pagos -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
    <div class=\"px-6 py-4 border-b border-gray-200\">
        <h2 class=\"text-lg font-semibold text-gray-900\">Historial de pagos</h2>
    </div>

    {% if payments|length > 0 %}
        <div class=\"overflow-x-auto\">
            <table class=\"min-w-full divide-y divide-gray-200\">
                <thead class=\"bg-gray-50\">
                    <tr>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Fecha / Familia
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Semana de trabajo
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Horas
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Tu parte
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Estado
                        </th>
                        <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                            Transferencia
                        </th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    {% for payment in payments %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    {{ payment.family.firstName }} {{ payment.family.lastName }}
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    Pagado: {{ payment.completedAt|date('d/m/Y H:i') }}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if payment.workSchedule %}
                                    <div class=\"text-sm text-gray-900\">
                                        {{ payment.workSchedule.startDate|date('d/m/Y') }}
                                    </div>
                                    <div class=\"text-xs text-gray-500\">
                                        Semana terminada
                                    </div>
                                {% else %}
                                    <span class=\"text-gray-400\">-</span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    {{ payment.metadata.total_hours ?? '-' }}h
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-bold text-gray-900\">
                                    {{ payment.caregiverAmount }}€
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    (90% del total)
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if payment.status == 'completed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        ✓ Pagado
                                    </span>
                                {% elseif payment.status == 'pending' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        ⏳ Pendiente
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if payment.transferredToCaregiver %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800\">
                                        ✓ Transferido
                                    </span>
                                    {% if payment.transferredAt %}
                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            {{ payment.transferredAt|date('d/m/Y') }}
                                        </div>
                                    {% endif %}
                                {% elseif payment.isEligibleForTransfer() %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800\">
                                        🔄 Por transferir
                                    </span>
                                {% elseif payment.isInClaimPeriod() %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800\">
                                        ⏳ 48h reclamación
                                    </span>
                                    {% if payment.workSchedule %}
                                        {% set claimEnd = payment.workSchedule.getClaimPeriodEndDate() %}
                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            Hasta {{ claimEnd|date('d/m H:i') }}
                                        </div>
                                    {% endif %}
                                {% else %}
                                    <span class=\"text-gray-400\">-</span>
                                {% endif %}
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    {% else %}
        <div class=\"p-12 text-center\">
            <div class=\"text-6xl mb-4\">💰</div>
            <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aún no tienes pagos</h3>
            <p class=\"text-gray-600 mb-6\">
                Cuando una familia pague por tu trabajo, aparecerá aquí.
            </p>
            <a href=\"{{ path('app_caregiver_families') }}\"
               class=\"inline-block px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                Ver mis familias
            </a>
        </div>
    {% endif %}
</div>
{% endblock %}
", "caregiver/payments.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/payments.html.twig");
    }
}
