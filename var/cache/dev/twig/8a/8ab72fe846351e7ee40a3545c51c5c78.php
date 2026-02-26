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

/* payment/success.html.twig */
class __TwigTemplate_8328e7f0e5a078a82f60d0bf3f9f069c extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "payment/success.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "payment/success.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "Paiement réussi";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"min-h-screen bg-gray-50 flex items-center justify-center px-4 py-12\">
    <div class=\"max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center\">
        <!-- Success Icon -->
        <div class=\"mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6\">
            <svg class=\"h-10 w-10 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M5 13l4 4L19 7\"></path>
            </svg>
        </div>

        <!-- Title -->
        <h2 class=\"text-3xl font-bold text-gray-900 mb-4\">
            ¡Pago exitoso!
        </h2>

        <p class=\"text-gray-600 mb-6\">
            Tu pago ha sido procesado correctamente. El cuidador recibirá una notificación.
        </p>

        <!-- Payment Details -->
        ";
        // line 25
        if ((($tmp = (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "        <div class=\"bg-gray-50 rounded-lg p-6 mb-6 text-left\">
            <h3 class=\"text-sm font-semibold text-gray-500 uppercase mb-4\">Detalles del pago</h3>
            <dl class=\"space-y-3\">
                <div class=\"flex justify-between\">
                    <dt class=\"text-sm text-gray-600\">Cuidador:</dt>
                    <dd class=\"text-sm font-medium text-gray-900\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 31, $this->source); })()), "caregiver", [], "any", false, false, false, 31), "fullName", [], "any", false, false, false, 31), "html", null, true);
            yield "</dd>
                </div>
                <div class=\"flex justify-between\">
                    <dt class=\"text-sm text-gray-600\">Monto total:</dt>
                    <dd class=\"text-sm font-medium text-gray-900\">";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 35, $this->source); })()), "amount", [], "any", false, false, false, 35), "html", null, true);
            yield " €</dd>
                </div>
                <div class=\"flex justify-between\">
                    <dt class=\"text-sm text-gray-600\">Fecha:</dt>
                    <dd class=\"text-sm font-medium text-gray-900\">";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 39, $this->source); })()), "completedAt", [], "any", false, false, false, 39), "d/m/Y H:i"), "html", null, true);
            yield "</dd>
                </div>
                <div class=\"flex justify-between border-t border-gray-200 pt-3\">
                    <dt class=\"text-sm font-medium text-gray-900\">ID de transacción:</dt>
                    <dd class=\"text-xs font-mono text-gray-600 break-all\">";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["payment"]) || array_key_exists("payment", $context) ? $context["payment"] : (function () { throw new RuntimeError('Variable "payment" does not exist.', 43, $this->source); })()), "stripePaymentIntentId", [], "any", false, false, false, 43), "html", null, true);
            yield "</dd>
                </div>
            </dl>
        </div>
        ";
        }
        // line 48
        yield "
        <!-- Actions -->
        <div class=\"space-y-3\">
            <a href=\"";
        // line 51
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
        yield "\"
               class=\"block w-full bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 transition font-medium\">
                Ver mis cuidadores
            </a>
            <a href=\"";
        // line 55
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
        yield "\"
               class=\"block w-full bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition font-medium\">
                Volver al dashboard
            </a>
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
        return "payment/success.html.twig";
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
        return array (  171 => 55,  164 => 51,  159 => 48,  151 => 43,  144 => 39,  137 => 35,  130 => 31,  123 => 26,  121 => 25,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Paiement réussi{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gray-50 flex items-center justify-center px-4 py-12\">
    <div class=\"max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center\">
        <!-- Success Icon -->
        <div class=\"mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6\">
            <svg class=\"h-10 w-10 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M5 13l4 4L19 7\"></path>
            </svg>
        </div>

        <!-- Title -->
        <h2 class=\"text-3xl font-bold text-gray-900 mb-4\">
            ¡Pago exitoso!
        </h2>

        <p class=\"text-gray-600 mb-6\">
            Tu pago ha sido procesado correctamente. El cuidador recibirá una notificación.
        </p>

        <!-- Payment Details -->
        {% if payment %}
        <div class=\"bg-gray-50 rounded-lg p-6 mb-6 text-left\">
            <h3 class=\"text-sm font-semibold text-gray-500 uppercase mb-4\">Detalles del pago</h3>
            <dl class=\"space-y-3\">
                <div class=\"flex justify-between\">
                    <dt class=\"text-sm text-gray-600\">Cuidador:</dt>
                    <dd class=\"text-sm font-medium text-gray-900\">{{ payment.caregiver.fullName }}</dd>
                </div>
                <div class=\"flex justify-between\">
                    <dt class=\"text-sm text-gray-600\">Monto total:</dt>
                    <dd class=\"text-sm font-medium text-gray-900\">{{ payment.amount }} €</dd>
                </div>
                <div class=\"flex justify-between\">
                    <dt class=\"text-sm text-gray-600\">Fecha:</dt>
                    <dd class=\"text-sm font-medium text-gray-900\">{{ payment.completedAt|date('d/m/Y H:i') }}</dd>
                </div>
                <div class=\"flex justify-between border-t border-gray-200 pt-3\">
                    <dt class=\"text-sm font-medium text-gray-900\">ID de transacción:</dt>
                    <dd class=\"text-xs font-mono text-gray-600 break-all\">{{ payment.stripePaymentIntentId }}</dd>
                </div>
            </dl>
        </div>
        {% endif %}

        <!-- Actions -->
        <div class=\"space-y-3\">
            <a href=\"{{ path('app_family_caregivers') }}\"
               class=\"block w-full bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 transition font-medium\">
                Ver mis cuidadores
            </a>
            <a href=\"{{ path('app_family_dashboard') }}\"
               class=\"block w-full bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition font-medium\">
                Volver al dashboard
            </a>
        </div>
    </div>
</div>
{% endblock %}
", "payment/success.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/payment/success.html.twig");
    }
}
