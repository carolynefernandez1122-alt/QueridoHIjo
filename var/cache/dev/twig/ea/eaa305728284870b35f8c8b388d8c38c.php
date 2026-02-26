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

/* admin/payments/index.html.twig */
class __TwigTemplate_7ed4376c597c55df3548660136a373f2 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/payments/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/payments/index.html.twig"));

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

        yield "Gestion des Paiements";
        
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
        yield "    <span class=\"font-medium text-orange-600\">Paiements</span>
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
            <h1 class=\"text-3xl font-bold text-gray-900\">💳 Gestion des Paiements</h1>
            <p class=\"text-gray-600 mt-1\">Tous les paiements effectués sur la plateforme</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-green-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Pagos Completados</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 25, $this->source); })()), "totalCompleted", [], "any", false, false, false, 25), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-green-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Pagos Pendientes</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 39, $this->source); })()), "totalPending", [], "any", false, false, false, 39), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-yellow-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-yellow-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-red-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Pagos Fallidos</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 53, $this->source); })()), "totalFailed", [], "any", false, false, false, 53), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-red-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-red-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-blue-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Ingresos Totales</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 67, $this->source); })()), "totalAmount", [], "any", false, false, false, 67), 2, ",", "."), "html", null, true);
        yield "€</p>
                </div>
                <div class=\"p-3 bg-blue-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-purple-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Comisiones Plataforma</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 82
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 82, $this->source); })()), "totalCommission", [], "any", false, false, false, 82), 2, ",", "."), "html", null, true);
        yield "€</p>
                </div>
                <div class=\"p-3 bg-purple-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-purple-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-gray-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Reembolsos</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 96
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 96, $this->source); })()), "totalRefunded", [], "any", false, false, false, 96), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-gray-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-gray-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-orange-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Listos para transferir</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 110
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 110, $this->source); })()), "eligibleForTransfer", [], "any", false, false, false, 110), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-orange-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-orange-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M8 5a1 1 0 100 2h5.586l-1.293 1.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L13.586 5H8zM12 15a1 1 0 100-2H6.414l1.293-1.293a1 1 0 10-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L6.414 15H12z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-teal-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Transferidos</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 124
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 124, $this->source); })()), "transferred", [], "any", false, false, false, 124), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-teal-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-teal-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-amber-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Período reclamación</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 138
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 138, $this->source); })()), "inClaimPeriod", [], "any", false, false, false, 138), "html", null, true);
        yield "</p>
                </div>
                <div class=\"p-3 bg-amber-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-amber-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des paiements -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h2 class=\"text-lg font-semibold text-gray-900\">Tous les paiements</h2>
        </div>

        ";
        // line 155
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 155, $this->source); })())) > 0)) {
            // line 156
            yield "            <div class=\"overflow-x-auto\">
                <table class=\"min-w-full divide-y divide-gray-200\">
                    <thead class=\"bg-gray-50\">
                        <tr>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                ID / Date
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Famille
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cuidador
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Descripción
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Montant
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Commission
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Statut
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Stripe
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Estado Transferencia
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class=\"bg-white divide-y divide-gray-200\">
                        ";
            // line 193
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["payments"]) || array_key_exists("payments", $context) ? $context["payments"] : (function () { throw new RuntimeError('Variable "payments" does not exist.', 193, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
                // line 194
                yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">#";
                // line 196
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "id", [], "any", false, false, false, 196), "html", null, true);
                yield "</div>
                                <div class=\"text-xs text-gray-500\">";
                // line 197
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "createdAt", [], "any", false, false, false, 197), "d/m/Y H:i"), "html", null, true);
                yield "</div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    ";
                // line 201
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "family", [], "any", false, false, false, 201), "firstName", [], "any", false, false, false, 201), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "family", [], "any", false, false, false, 201), "lastName", [], "any", false, false, false, 201), "html", null, true);
                yield "
                                </div>
                                <div class=\"text-xs text-gray-500\">";
                // line 203
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "family", [], "any", false, false, false, 203), "email", [], "any", false, false, false, 203), "html", null, true);
                yield "</div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    ";
                // line 207
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiver", [], "any", false, false, false, 207), "firstName", [], "any", false, false, false, 207), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiver", [], "any", false, false, false, 207), "lastName", [], "any", false, false, false, 207), "html", null, true);
                yield "
                                </div>
                                <div class=\"text-xs text-gray-500\">";
                // line 209
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "caregiver", [], "any", false, false, false, 209), "email", [], "any", false, false, false, 209), "html", null, true);
                yield "</div>
                            </td>
                            <td class=\"px-6 py-4\">
                                <div class=\"text-sm text-gray-900 max-w-xs truncate\" title=\"";
                // line 212
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "description", [], "any", false, false, false, 212), "html", null, true);
                yield "\">
                                    ";
                // line 213
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "description", [], "any", false, false, false, 213), "html", null, true);
                yield "
                                </div>
                                ";
                // line 215
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, true, false, 215), "total_hours", [], "any", true, true, false, 215)) {
                    // line 216
                    yield "                                    <div class=\"text-xs text-gray-500\">
                                        ";
                    // line 217
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "metadata", [], "any", false, false, false, 217), "total_hours", [], "any", false, false, false, 217), "html", null, true);
                    yield " horas
                                    </div>
                                ";
                }
                // line 220
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-bold text-gray-900\">";
                // line 222
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "amount", [], "any", false, false, false, 222), "html", null, true);
                yield "€</div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-purple-600\">";
                // line 225
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "platformCommission", [], "any", false, false, false, 225), "html", null, true);
                yield "€</div>
                                <div class=\"text-xs text-gray-500\">
                                    ";
                // line 227
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "amount", [], "any", false, false, false, 227) > 0)) {
                    // line 228
                    yield "                                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "platformCommission", [], "any", false, false, false, 228) / CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "amount", [], "any", false, false, false, 228)) * 100), 1), "html", null, true);
                    yield "%
                                    ";
                } else {
                    // line 230
                    yield "                                        -
                                    ";
                }
                // line 232
                yield "                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 235
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 235) == "completed")) {
                    // line 236
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        ✓ Completado
                                    </span>
                                    ";
                    // line 239
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "completedAt", [], "any", false, false, false, 239)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 240
                        yield "                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            ";
                        // line 241
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "completedAt", [], "any", false, false, false, 241), "d/m/Y H:i"), "html", null, true);
                        yield "
                                        </div>
                                    ";
                    }
                    // line 244
                    yield "                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 244) == "pending")) {
                    // line 245
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        ⏳ Pendiente
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 248
$context["payment"], "status", [], "any", false, false, false, 248) == "failed")) {
                    // line 249
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        ✗ Fallido
                                    </span>
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 252
$context["payment"], "status", [], "any", false, false, false, 252) == "refunded")) {
                    // line 253
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        ↩ Reembolsado
                                    </span>
                                ";
                }
                // line 257
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                ";
                // line 259
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "stripeSessionId", [], "any", false, false, false, 259)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 260
                    yield "                                    <a href=\"https://dashboard.stripe.com/test/payments/";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "stripePaymentIntentId", [], "any", false, false, false, 260), "html", null, true);
                    yield "\" target=\"_blank\"
                                       class=\"text-blue-600 hover:text-blue-900 font-mono text-xs\">
                                        Ver en Stripe →
                                    </a>
                                ";
                } else {
                    // line 265
                    yield "                                    <span class=\"text-gray-400\">-</span>
                                ";
                }
                // line 267
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 269
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 269) == "completed")) {
                    // line 270
                    yield "                                    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "transferredToCaregiver", [], "any", false, false, false, 270)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 271
                        yield "                                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800\">
                                            ✓ Transferido
                                        </span>
                                        ";
                        // line 274
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "transferredAt", [], "any", false, false, false, 274)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 275
                            yield "                                            <div class=\"text-xs text-gray-500 mt-1\">
                                                ";
                            // line 276
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "transferredAt", [], "any", false, false, false, 276), "d/m/Y"), "html", null, true);
                            yield "
                                            </div>
                                        ";
                        }
                        // line 279
                        yield "                                    ";
                    } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "isEligibleForTransfer", [], "method", false, false, false, 279)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 280
                        yield "                                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800\">
                                            🔄 Listo para transferir
                                        </span>
                                    ";
                    } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,                     // line 283
$context["payment"], "isInClaimPeriod", [], "method", false, false, false, 283)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 284
                        yield "                                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800\">
                                            ⏳ Período reclamación
                                        </span>
                                        ";
                        // line 287
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "claimPeriodEndsAt", [], "any", false, false, false, 287)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 288
                            yield "                                            <div class=\"text-xs text-gray-500 mt-1\">
                                                Hasta ";
                            // line 289
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "claimPeriodEndsAt", [], "any", false, false, false, 289), "d/m/Y"), "html", null, true);
                            yield "
                                            </div>
                                        ";
                        }
                        // line 292
                        yield "                                    ";
                    } else {
                        // line 293
                        yield "                                        <span class=\"text-gray-400\">-</span>
                                    ";
                    }
                    // line 295
                    yield "                                ";
                } else {
                    // line 296
                    yield "                                    <span class=\"text-gray-400\">-</span>
                                ";
                }
                // line 298
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                ";
                // line 300
                if (((CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "status", [], "any", false, false, false, 300) == "completed") && CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "isEligibleForTransfer", [], "method", false, false, false, 300))) {
                    // line 301
                    yield "                                    <button onclick=\"showTransferModal(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "id", [], "any", false, false, false, 301), "html", null, true);
                    yield ")\"
                                            class=\"text-orange-600 hover:text-orange-900 font-medium\">
                                        💳 Ver datos & Transferir
                                    </button>
                                ";
                } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 305
$context["payment"], "transferredToCaregiver", [], "any", false, false, false, 305)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 306
                    yield "                                    <button onclick=\"showTransferDetails(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "id", [], "any", false, false, false, 306), "html", null, true);
                    yield ")\"
                                            class=\"text-gray-600 hover:text-gray-900 font-medium\">
                                        👁️ Ver detalles
                                    </button>
                                ";
                } else {
                    // line 311
                    yield "                                    <span class=\"text-gray-400\">-</span>
                                ";
                }
                // line 313
                yield "                            </td>
                        </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 316
            yield "                    </tbody>
                </table>
            </div>
        ";
        } else {
            // line 320
            yield "            <div class=\"p-12 text-center\">
                <div class=\"text-6xl mb-4\">💳</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aucun paiement</h3>
                <p class=\"text-gray-600\">Les paiements effectués apparaîtront ici.</p>
            </div>
        ";
        }
        // line 326
        yield "    </div>

    <!-- Modal de transferencia -->
    <div id=\"transferModal\" class=\"hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50\">
        <div class=\"relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-lg bg-white\">
            <div class=\"flex items-center justify-between mb-4\">
                <h3 class=\"text-xl font-bold text-gray-900\">💳 Datos Bancarios del Cuidador</h3>
                <button onclick=\"closeTransferModal()\" class=\"text-gray-400 hover:text-gray-600\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </button>
            </div>

            <div id=\"transferModalContent\">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
let currentPaymentId = null;

async function showTransferModal(paymentId) {
    currentPaymentId = paymentId;
    const modal = document.getElementById('transferModal');
    const content = document.getElementById('transferModalContent');

    // Show modal
    modal.classList.remove('hidden');

    // Load banking info
    content.innerHTML = '<div class=\"text-center py-8\">Cargando...</div>';

    try {
        const response = await fetch(`/admin/payments/\${paymentId}/banking-info`);
        const data = await response.json();

        if (!data.has_banking_info) {
            content.innerHTML = `
                <div class=\"bg-red-50 border border-red-200 rounded-lg p-4 mb-4\">
                    <p class=\"text-red-900 font-medium\">⚠️ \${data.message}</p>
                </div>
                <button onclick=\"closeTransferModal()\" class=\"w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700\">
                    Cerrar
                </button>
            `;
            return;
        }

        const banking = data.banking_info;
        const caregiver = data.caregiver;

        content.innerHTML = `
            <div class=\"space-y-4\">
                <!-- Info del cuidador -->
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-blue-900 mb-2\">Cuidador</h4>
                    <div class=\"space-y-1 text-sm\">
                        <p><span class=\"text-blue-700\">Nombre:</span> \${caregiver.name}</p>
                        <p><span class=\"text-blue-700\">Email:</span> \${caregiver.email}</p>
                        <p><span class=\"text-blue-700\">Teléfono:</span> \${caregiver.phone}</p>
                    </div>
                </div>

                <!-- Monto a transferir -->
                <div class=\"bg-green-50 border border-green-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-green-900 mb-2\">💰 Monto a transferir</h4>
                    <p class=\"text-3xl font-bold text-green-900\">\${banking.amount_to_transfer}€</p>
                    <p class=\"text-sm text-green-700 mt-1\">(Después de 10% comisión)</p>
                </div>

                <!-- Datos bancarios -->
                <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-gray-900 mb-3\">🏦 Datos Bancarios</h4>
                    <div class=\"space-y-2 text-sm font-mono\">
                        <div class=\"flex justify-between py-2 border-b border-gray-200\">
                            <span class=\"text-gray-600\">Titular:</span>
                            <span class=\"font-medium text-gray-900\">\${banking.account_holder}</span>
                        </div>
                        <div class=\"flex justify-between py-2 border-b border-gray-200\">
                            <span class=\"text-gray-600\">IBAN:</span>
                            <span class=\"font-medium text-gray-900 select-all\">\${banking.iban}</span>
                        </div>
                        \${banking.bic ? `
                        <div class=\"flex justify-between py-2 border-b border-gray-200\">
                            <span class=\"text-gray-600\">BIC/SWIFT:</span>
                            <span class=\"font-medium text-gray-900\">\${banking.bic}</span>
                        </div>
                        ` : ''}
                        \${banking.bank_name ? `
                        <div class=\"flex justify-between py-2\">
                            <span class=\"text-gray-600\">Banco:</span>
                            <span class=\"font-medium text-gray-900\">\${banking.bank_name}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Formulario de confirmación -->
                <div class=\"bg-orange-50 border border-orange-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-orange-900 mb-3\">Confirmar Transferencia</h4>
                    <div class=\"space-y-3\">
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-1\">
                                Referencia bancaria (opcional)
                            </label>
                            <input type=\"text\" id=\"transferReference\"
                                   class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500\"
                                   placeholder=\"Ej: TRF-2024-001\">
                        </div>
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-1\">
                                Notas (opcional)
                            </label>
                            <textarea id=\"transferNotes\" rows=\"2\"
                                      class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500\"
                                      placeholder=\"Notas internas sobre la transferencia\"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class=\"flex gap-3 pt-4\">
                    <button onclick=\"markAsTransferred()\"
                            class=\"flex-1 px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 font-medium\">
                        ✓ Marcar como Transferido
                    </button>
                    <button onclick=\"closeTransferModal()\"
                            class=\"px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700\">
                        Cancelar
                    </button>
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Error:', error);
        content.innerHTML = `
            <div class=\"bg-red-50 border border-red-200 rounded-lg p-4 mb-4\">
                <p class=\"text-red-900 font-medium\">Error al cargar los datos bancarios</p>
            </div>
            <button onclick=\"closeTransferModal()\" class=\"w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700\">
                Cerrar
            </button>
        `;
    }
}

async function markAsTransferred() {
    if (!currentPaymentId) return;

    const reference = document.getElementById('transferReference').value;
    const notes = document.getElementById('transferNotes').value;

    if (!confirm('¿Confirmas que has realizado la transferencia bancaria?')) {
        return;
    }

    try {
        const response = await fetch(`/admin/payments/\${currentPaymentId}/mark-transferred`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                reference: reference,
                notes: notes
            })
        });

        const data = await response.json();

        if (response.ok) {
            alert('✓ Pago marcado como transferido correctamente');
            closeTransferModal();
            window.location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudo marcar como transferido'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    }
}

function closeTransferModal() {
    document.getElementById('transferModal').classList.add('hidden');
    currentPaymentId = null;
}

function showTransferDetails(paymentId) {
    // TODO: Implement showing transfer details for already transferred payments
    alert('Ver detalles de transferencia - ID: ' + paymentId);
}

// Close modal on outside click
document.getElementById('transferModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeTransferModal();
    }
});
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
        return "admin/payments/index.html.twig";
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
        return array (  615 => 326,  607 => 320,  601 => 316,  593 => 313,  589 => 311,  580 => 306,  578 => 305,  570 => 301,  568 => 300,  564 => 298,  560 => 296,  557 => 295,  553 => 293,  550 => 292,  544 => 289,  541 => 288,  539 => 287,  534 => 284,  532 => 283,  527 => 280,  524 => 279,  518 => 276,  515 => 275,  513 => 274,  508 => 271,  505 => 270,  503 => 269,  499 => 267,  495 => 265,  486 => 260,  484 => 259,  480 => 257,  474 => 253,  472 => 252,  467 => 249,  465 => 248,  460 => 245,  457 => 244,  451 => 241,  448 => 240,  446 => 239,  441 => 236,  439 => 235,  434 => 232,  430 => 230,  424 => 228,  422 => 227,  417 => 225,  411 => 222,  407 => 220,  401 => 217,  398 => 216,  396 => 215,  391 => 213,  387 => 212,  381 => 209,  374 => 207,  367 => 203,  360 => 201,  353 => 197,  349 => 196,  345 => 194,  341 => 193,  302 => 156,  300 => 155,  280 => 138,  263 => 124,  246 => 110,  229 => 96,  212 => 82,  194 => 67,  177 => 53,  160 => 39,  143 => 25,  126 => 10,  113 => 9,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestion des Paiements{% endblock %}

{% block breadcrumb %}
    <span class=\"font-medium text-orange-600\">Paiements</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- En-tête -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">💳 Gestion des Paiements</h1>
            <p class=\"text-gray-600 mt-1\">Tous les paiements effectués sur la plateforme</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-green-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Pagos Completados</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.totalCompleted }}</p>
                </div>
                <div class=\"p-3 bg-green-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Pagos Pendientes</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.totalPending }}</p>
                </div>
                <div class=\"p-3 bg-yellow-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-yellow-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-red-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Pagos Fallidos</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.totalFailed }}</p>
                </div>
                <div class=\"p-3 bg-red-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-red-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-blue-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Ingresos Totales</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.totalAmount|number_format(2, ',', '.') }}€</p>
                </div>
                <div class=\"p-3 bg-blue-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z\"/>
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-purple-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Comisiones Plataforma</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.totalCommission|number_format(2, ',', '.') }}€</p>
                </div>
                <div class=\"p-3 bg-purple-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-purple-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-gray-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Reembolsos</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.totalRefunded }}</p>
                </div>
                <div class=\"p-3 bg-gray-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-gray-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-orange-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Listos para transferir</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.eligibleForTransfer }}</p>
                </div>
                <div class=\"p-3 bg-orange-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-orange-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M8 5a1 1 0 100 2h5.586l-1.293 1.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L13.586 5H8zM12 15a1 1 0 100-2H6.414l1.293-1.293a1 1 0 10-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L6.414 15H12z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-teal-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Transferidos</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.transferred }}</p>
                </div>
                <div class=\"p-3 bg-teal-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-teal-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-amber-500\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Período reclamación</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.inClaimPeriod }}</p>
                </div>
                <div class=\"p-3 bg-amber-100 rounded-full\">
                    <svg class=\"w-8 h-8 text-amber-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des paiements -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h2 class=\"text-lg font-semibold text-gray-900\">Tous les paiements</h2>
        </div>

        {% if payments|length > 0 %}
            <div class=\"overflow-x-auto\">
                <table class=\"min-w-full divide-y divide-gray-200\">
                    <thead class=\"bg-gray-50\">
                        <tr>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                ID / Date
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Famille
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cuidador
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Descripción
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Montant
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Commission
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Statut
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Stripe
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Estado Transferencia
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class=\"bg-white divide-y divide-gray-200\">
                        {% for payment in payments %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">#{{ payment.id }}</div>
                                <div class=\"text-xs text-gray-500\">{{ payment.createdAt|date('d/m/Y H:i') }}</div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    {{ payment.family.firstName }} {{ payment.family.lastName }}
                                </div>
                                <div class=\"text-xs text-gray-500\">{{ payment.family.email }}</div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    {{ payment.caregiver.firstName }} {{ payment.caregiver.lastName }}
                                </div>
                                <div class=\"text-xs text-gray-500\">{{ payment.caregiver.email }}</div>
                            </td>
                            <td class=\"px-6 py-4\">
                                <div class=\"text-sm text-gray-900 max-w-xs truncate\" title=\"{{ payment.description }}\">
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
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm font-medium text-purple-600\">{{ payment.platformCommission }}€</div>
                                <div class=\"text-xs text-gray-500\">
                                    {% if payment.amount > 0 %}
                                        {{ ((payment.platformCommission / payment.amount) * 100)|number_format(1) }}%
                                    {% else %}
                                        -
                                    {% endif %}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if payment.status == 'completed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        ✓ Completado
                                    </span>
                                    {% if payment.completedAt %}
                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            {{ payment.completedAt|date('d/m/Y H:i') }}
                                        </div>
                                    {% endif %}
                                {% elseif payment.status == 'pending' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        ⏳ Pendiente
                                    </span>
                                {% elseif payment.status == 'failed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        ✗ Fallido
                                    </span>
                                {% elseif payment.status == 'refunded' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        ↩ Reembolsado
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                {% if payment.stripeSessionId %}
                                    <a href=\"https://dashboard.stripe.com/test/payments/{{ payment.stripePaymentIntentId }}\" target=\"_blank\"
                                       class=\"text-blue-600 hover:text-blue-900 font-mono text-xs\">
                                        Ver en Stripe →
                                    </a>
                                {% else %}
                                    <span class=\"text-gray-400\">-</span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if payment.status == 'completed' %}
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
                                            🔄 Listo para transferir
                                        </span>
                                    {% elseif payment.isInClaimPeriod() %}
                                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800\">
                                            ⏳ Período reclamación
                                        </span>
                                        {% if payment.claimPeriodEndsAt %}
                                            <div class=\"text-xs text-gray-500 mt-1\">
                                                Hasta {{ payment.claimPeriodEndsAt|date('d/m/Y') }}
                                            </div>
                                        {% endif %}
                                    {% else %}
                                        <span class=\"text-gray-400\">-</span>
                                    {% endif %}
                                {% else %}
                                    <span class=\"text-gray-400\">-</span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                {% if payment.status == 'completed' and payment.isEligibleForTransfer() %}
                                    <button onclick=\"showTransferModal({{ payment.id }})\"
                                            class=\"text-orange-600 hover:text-orange-900 font-medium\">
                                        💳 Ver datos & Transferir
                                    </button>
                                {% elseif payment.transferredToCaregiver %}
                                    <button onclick=\"showTransferDetails({{ payment.id }})\"
                                            class=\"text-gray-600 hover:text-gray-900 font-medium\">
                                        👁️ Ver detalles
                                    </button>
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
                <div class=\"text-6xl mb-4\">💳</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">Aucun paiement</h3>
                <p class=\"text-gray-600\">Les paiements effectués apparaîtront ici.</p>
            </div>
        {% endif %}
    </div>

    <!-- Modal de transferencia -->
    <div id=\"transferModal\" class=\"hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50\">
        <div class=\"relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-lg bg-white\">
            <div class=\"flex items-center justify-between mb-4\">
                <h3 class=\"text-xl font-bold text-gray-900\">💳 Datos Bancarios del Cuidador</h3>
                <button onclick=\"closeTransferModal()\" class=\"text-gray-400 hover:text-gray-600\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </button>
            </div>

            <div id=\"transferModalContent\">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
let currentPaymentId = null;

async function showTransferModal(paymentId) {
    currentPaymentId = paymentId;
    const modal = document.getElementById('transferModal');
    const content = document.getElementById('transferModalContent');

    // Show modal
    modal.classList.remove('hidden');

    // Load banking info
    content.innerHTML = '<div class=\"text-center py-8\">Cargando...</div>';

    try {
        const response = await fetch(`/admin/payments/\${paymentId}/banking-info`);
        const data = await response.json();

        if (!data.has_banking_info) {
            content.innerHTML = `
                <div class=\"bg-red-50 border border-red-200 rounded-lg p-4 mb-4\">
                    <p class=\"text-red-900 font-medium\">⚠️ \${data.message}</p>
                </div>
                <button onclick=\"closeTransferModal()\" class=\"w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700\">
                    Cerrar
                </button>
            `;
            return;
        }

        const banking = data.banking_info;
        const caregiver = data.caregiver;

        content.innerHTML = `
            <div class=\"space-y-4\">
                <!-- Info del cuidador -->
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-blue-900 mb-2\">Cuidador</h4>
                    <div class=\"space-y-1 text-sm\">
                        <p><span class=\"text-blue-700\">Nombre:</span> \${caregiver.name}</p>
                        <p><span class=\"text-blue-700\">Email:</span> \${caregiver.email}</p>
                        <p><span class=\"text-blue-700\">Teléfono:</span> \${caregiver.phone}</p>
                    </div>
                </div>

                <!-- Monto a transferir -->
                <div class=\"bg-green-50 border border-green-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-green-900 mb-2\">💰 Monto a transferir</h4>
                    <p class=\"text-3xl font-bold text-green-900\">\${banking.amount_to_transfer}€</p>
                    <p class=\"text-sm text-green-700 mt-1\">(Después de 10% comisión)</p>
                </div>

                <!-- Datos bancarios -->
                <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-gray-900 mb-3\">🏦 Datos Bancarios</h4>
                    <div class=\"space-y-2 text-sm font-mono\">
                        <div class=\"flex justify-between py-2 border-b border-gray-200\">
                            <span class=\"text-gray-600\">Titular:</span>
                            <span class=\"font-medium text-gray-900\">\${banking.account_holder}</span>
                        </div>
                        <div class=\"flex justify-between py-2 border-b border-gray-200\">
                            <span class=\"text-gray-600\">IBAN:</span>
                            <span class=\"font-medium text-gray-900 select-all\">\${banking.iban}</span>
                        </div>
                        \${banking.bic ? `
                        <div class=\"flex justify-between py-2 border-b border-gray-200\">
                            <span class=\"text-gray-600\">BIC/SWIFT:</span>
                            <span class=\"font-medium text-gray-900\">\${banking.bic}</span>
                        </div>
                        ` : ''}
                        \${banking.bank_name ? `
                        <div class=\"flex justify-between py-2\">
                            <span class=\"text-gray-600\">Banco:</span>
                            <span class=\"font-medium text-gray-900\">\${banking.bank_name}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Formulario de confirmación -->
                <div class=\"bg-orange-50 border border-orange-200 rounded-lg p-4\">
                    <h4 class=\"font-semibold text-orange-900 mb-3\">Confirmar Transferencia</h4>
                    <div class=\"space-y-3\">
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-1\">
                                Referencia bancaria (opcional)
                            </label>
                            <input type=\"text\" id=\"transferReference\"
                                   class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500\"
                                   placeholder=\"Ej: TRF-2024-001\">
                        </div>
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-1\">
                                Notas (opcional)
                            </label>
                            <textarea id=\"transferNotes\" rows=\"2\"
                                      class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500\"
                                      placeholder=\"Notas internas sobre la transferencia\"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class=\"flex gap-3 pt-4\">
                    <button onclick=\"markAsTransferred()\"
                            class=\"flex-1 px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 font-medium\">
                        ✓ Marcar como Transferido
                    </button>
                    <button onclick=\"closeTransferModal()\"
                            class=\"px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700\">
                        Cancelar
                    </button>
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Error:', error);
        content.innerHTML = `
            <div class=\"bg-red-50 border border-red-200 rounded-lg p-4 mb-4\">
                <p class=\"text-red-900 font-medium\">Error al cargar los datos bancarios</p>
            </div>
            <button onclick=\"closeTransferModal()\" class=\"w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700\">
                Cerrar
            </button>
        `;
    }
}

async function markAsTransferred() {
    if (!currentPaymentId) return;

    const reference = document.getElementById('transferReference').value;
    const notes = document.getElementById('transferNotes').value;

    if (!confirm('¿Confirmas que has realizado la transferencia bancaria?')) {
        return;
    }

    try {
        const response = await fetch(`/admin/payments/\${currentPaymentId}/mark-transferred`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                reference: reference,
                notes: notes
            })
        });

        const data = await response.json();

        if (response.ok) {
            alert('✓ Pago marcado como transferido correctamente');
            closeTransferModal();
            window.location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudo marcar como transferido'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    }
}

function closeTransferModal() {
    document.getElementById('transferModal').classList.add('hidden');
    currentPaymentId = null;
}

function showTransferDetails(paymentId) {
    // TODO: Implement showing transfer details for already transferred payments
    alert('Ver detalles de transferencia - ID: ' + paymentId);
}

// Close modal on outside click
document.getElementById('transferModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeTransferModal();
    }
});
</script>
{% endblock %}
", "admin/payments/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/payments/index.html.twig");
    }
}
