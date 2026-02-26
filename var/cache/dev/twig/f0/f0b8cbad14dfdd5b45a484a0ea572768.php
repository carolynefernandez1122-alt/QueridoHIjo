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

/* admin/meeting_requests/index.html.twig */
class __TwigTemplate_83ea20059992a8c007c5997346de0e9c extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/meeting_requests/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/meeting_requests/index.html.twig"));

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

        yield "Demandes de rencontre";
        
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
        yield "    <span class=\"text-gray-400\">Collaborations</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Demandes</span>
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
    <!-- Page Header with Stats -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Demandes de rencontre</h1>
        <p class=\"text-gray-600 mt-1\">";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 16, $this->source); })()), "html", null, true);
        yield " demande(s) trouvée(s)</p>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-4 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Total</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 30, $this->source); })()), "total", [], "any", false, false, false, 30), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-yellow-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">En attente</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 44, $this->source); })()), "pending", [], "any", false, false, false, 44), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmées</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 58, $this->source); })()), "confirmed", [], "any", false, false, false, 58), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Annulées</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 72, $this->source); })()), "cancelled", [], "any", false, false, false, 72), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Recherche</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"";
        // line 88
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 88, $this->source); })()), "html", null, true);
        yield "\"
                        placeholder=\"Nom famille ou cuidador...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Statut</label>
                    <select
                        name=\"status\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Tous les statuts</option>
                        <option value=\"pending\" ";
        // line 102
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 102, $this->source); })()), "status", [], "any", false, false, false, 102) == "pending")) ? ("selected") : (""));
        yield ">En attente</option>
                        <option value=\"confirmed\" ";
        // line 103
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 103, $this->source); })()), "status", [], "any", false, false, false, 103) == "confirmed")) ? ("selected") : (""));
        yield ">Confirmé</option>
                        <option value=\"cancelled\" ";
        // line 104
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 104, $this->source); })()), "status", [], "any", false, false, false, 104) == "cancelled")) ? ("selected") : (""));
        yield ">Annulé</option>
                        <option value=\"completed\" ";
        // line 105
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 105, $this->source); })()), "status", [], "any", false, false, false, 105) == "completed")) ? ("selected") : (""));
        yield ">Complété</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Du</label>
                    <input
                        type=\"date\"
                        name=\"date_from\"
                        value=\"";
        // line 115
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 115, $this->source); })()), "date_from", [], "any", false, false, false, 115), "html", null, true);
        yield "\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Au</label>
                    <input
                        type=\"date\"
                        name=\"date_to\"
                        value=\"";
        // line 126
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 126, $this->source); })()), "date_to", [], "any", false, false, false, 126), "html", null, true);
        yield "\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>
            </div>

            <div class=\"flex gap-3\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    Filtrer
                </button>
                <a
                    href=\"";
        // line 140
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_requests");
        yield "\"
                    class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                >
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Famille</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Cuidador</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Date rencontre</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Heure</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Statut</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Créée le</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    ";
        // line 166
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["meetingRequests"]) || array_key_exists("meetingRequests", $context) ? $context["meetingRequests"] : (function () { throw new RuntimeError('Variable "meetingRequests" does not exist.', 166, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["mr"]) {
            // line 167
            yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #";
            // line 169
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "id", [], "any", false, false, false, 169), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                ";
            // line 172
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "family", [], "any", false, false, false, 172), "fullName", [], "any", false, false, false, 172), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                ";
            // line 175
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "caregiver", [], "any", false, false, false, 175), "fullName", [], "any", false, false, false, 175), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 178
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "meetingDate", [], "any", false, false, false, 178), "d/m/Y"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 181
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "timeSlot", [], "any", false, false, false, 181), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
            // line 184
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "status", [], "any", false, false, false, 184) == "pending")) {
                // line 185
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        En attente
                                    </span>
                                ";
            } elseif (((CoreExtension::getAttribute($this->env, $this->source,             // line 188
$context["mr"], "status", [], "any", false, false, false, 188) == "confirmed") || (CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "confirmedByFamily", [], "any", false, false, false, 188) && CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "confirmedByCaregiver", [], "any", false, false, false, 188)))) {
                // line 189
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Confirmé
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 192
$context["mr"], "status", [], "any", false, false, false, 192) == "cancelled")) {
                // line 193
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Annulé
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 196
$context["mr"], "status", [], "any", false, false, false, 196) == "completed")) {
                // line 197
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        Complété
                                    </span>
                                ";
            } else {
                // line 201
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        ";
                // line 202
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "status", [], "any", false, false, false, 202), "html", null, true);
                yield "
                                    </span>
                                ";
            }
            // line 205
            yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 207
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "createdAt", [], "any", false, false, false, 207), "d/m/Y"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"";
            // line 211
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_request_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["mr"], "id", [], "any", false, false, false, 211)]), "html", null, true);
            yield "\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Voir détails →
                                </a>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 218
        if (!$context['_iterated']) {
            // line 219
            yield "                        <tr>
                            <td colspan=\"8\" class=\"px-6 py-12 text-center text-gray-500\">
                                Aucune demande trouvée
                            </td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['mr'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 225
        yield "                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        ";
        // line 230
        if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 230, $this->source); })()) > 1)) {
            // line 231
            yield "            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Éléments par page:</label>
                    <select
                        onchange=\"window.location.href = '";
            // line 235
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_requests", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 235, $this->source); })()), ["page" => 1, "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 235, $this->source); })())])), "html", null, true);
            yield "&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" ";
            // line 238
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 238, $this->source); })()) == 10)) ? ("selected") : (""));
            yield ">10</option>
                        <option value=\"25\" ";
            // line 239
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 239, $this->source); })()) == 25)) ? ("selected") : (""));
            yield ">25</option>
                        <option value=\"50\" ";
            // line 240
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 240, $this->source); })()) == 50)) ? ("selected") : (""));
            yield ">50</option>
                        <option value=\"100\" ";
            // line 241
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 241, $this->source); })()) == 100)) ? ("selected") : (""));
            yield ">100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    ";
            // line 246
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 246, $this->source); })()) > 1)) {
                // line 247
                yield "                        <a
                            href=\"";
                // line 248
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_requests", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 248, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 248, $this->source); })()) - 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 248, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 248, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Précédent
                        </a>
                    ";
            }
            // line 254
            yield "
                    <span class=\"px-4 py-2 text-gray-600\">
                        Page ";
            // line 256
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 256, $this->source); })()), "html", null, true);
            yield " sur ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 256, $this->source); })()), "html", null, true);
            yield "
                    </span>

                    ";
            // line 259
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 259, $this->source); })()) < (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 259, $this->source); })()))) {
                // line 260
                yield "                        <a
                            href=\"";
                // line 261
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_requests", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 261, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 261, $this->source); })()) + 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 261, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 261, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Suivant →
                        </a>
                    ";
            }
            // line 267
            yield "                </div>
            </div>
        ";
        }
        // line 270
        yield "    </div>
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
        return "admin/meeting_requests/index.html.twig";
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
        return array (  522 => 270,  517 => 267,  508 => 261,  505 => 260,  503 => 259,  495 => 256,  491 => 254,  482 => 248,  479 => 247,  477 => 246,  469 => 241,  465 => 240,  461 => 239,  457 => 238,  451 => 235,  445 => 231,  443 => 230,  436 => 225,  425 => 219,  423 => 218,  411 => 211,  404 => 207,  400 => 205,  394 => 202,  391 => 201,  385 => 197,  383 => 196,  378 => 193,  376 => 192,  371 => 189,  369 => 188,  364 => 185,  362 => 184,  356 => 181,  350 => 178,  344 => 175,  338 => 172,  332 => 169,  328 => 167,  323 => 166,  294 => 140,  277 => 126,  263 => 115,  250 => 105,  246 => 104,  242 => 103,  238 => 102,  221 => 88,  202 => 72,  185 => 58,  168 => 44,  151 => 30,  134 => 16,  128 => 12,  115 => 11,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Demandes de rencontre{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Collaborations</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Demandes</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Page Header with Stats -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Demandes de rencontre</h1>
        <p class=\"text-gray-600 mt-1\">{{ total }} demande(s) trouvée(s)</p>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-4 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Total</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.total }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-yellow-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">En attente</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.pending }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmées</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.confirmed }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Annulées</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.cancelled }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Recherche</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"{{ search }}\"
                        placeholder=\"Nom famille ou cuidador...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Statut</label>
                    <select
                        name=\"status\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Tous les statuts</option>
                        <option value=\"pending\" {{ filters.status == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value=\"confirmed\" {{ filters.status == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                        <option value=\"cancelled\" {{ filters.status == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                        <option value=\"completed\" {{ filters.status == 'completed' ? 'selected' : '' }}>Complété</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Du</label>
                    <input
                        type=\"date\"
                        name=\"date_from\"
                        value=\"{{ filters.date_from }}\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Au</label>
                    <input
                        type=\"date\"
                        name=\"date_to\"
                        value=\"{{ filters.date_to }}\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>
            </div>

            <div class=\"flex gap-3\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    Filtrer
                </button>
                <a
                    href=\"{{ path('admin_meeting_requests') }}\"
                    class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                >
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Famille</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Cuidador</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Date rencontre</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Heure</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Statut</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Créée le</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    {% for mr in meetingRequests %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #{{ mr.id }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                {{ mr.family.fullName }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                {{ mr.caregiver.fullName }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ mr.meetingDate|date('d/m/Y') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ mr.timeSlot }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if mr.status == 'pending' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        En attente
                                    </span>
                                {% elseif mr.status == 'confirmed' or (mr.confirmedByFamily and mr.confirmedByCaregiver) %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Confirmé
                                    </span>
                                {% elseif mr.status == 'cancelled' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Annulé
                                    </span>
                                {% elseif mr.status == 'completed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        Complété
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        {{ mr.status }}
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ mr.createdAt|date('d/m/Y') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"{{ path('admin_meeting_request_show', {id: mr.id}) }}\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Voir détails →
                                </a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"8\" class=\"px-6 py-12 text-center text-gray-500\">
                                Aucune demande trouvée
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        {% if totalPages > 1 %}
            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Éléments par page:</label>
                    <select
                        onchange=\"window.location.href = '{{ path('admin_meeting_requests', filters|merge({page: 1, search: search})) }}&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" {{ perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value=\"25\" {{ perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value=\"50\" {{ perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value=\"100\" {{ perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    {% if page > 1 %}
                        <a
                            href=\"{{ path('admin_meeting_requests', filters|merge({page: page - 1, per_page: perPage, search: search})) }}\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Précédent
                        </a>
                    {% endif %}

                    <span class=\"px-4 py-2 text-gray-600\">
                        Page {{ page }} sur {{ totalPages }}
                    </span>

                    {% if page < totalPages %}
                        <a
                            href=\"{{ path('admin_meeting_requests', filters|merge({page: page + 1, per_page: perPage, search: search})) }}\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Suivant →
                        </a>
                    {% endif %}
                </div>
            </div>
        {% endif %}
    </div>
</div>
{% endblock %}
", "admin/meeting_requests/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/meeting_requests/index.html.twig");
    }
}
