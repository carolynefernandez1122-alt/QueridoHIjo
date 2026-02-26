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

/* admin/dashboard/index.html.twig */
class __TwigTemplate_ce9dba046702109d91d8cc6892a9fb98 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard/index.html.twig"));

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

        yield "Dashboard";
        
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
        yield "    <span class=\"font-medium text-orange-600\">Dashboard</span>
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
    <!-- Page Header -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Dashboard</h1>
        <p class=\"text-gray-600 mt-1\">Vue d'ensemble de la plateforme QueridoHijo</p>
    </div>

    <!-- Stats Cards Row 1 -->
    <div class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6\">
        <!-- Total Users -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Utilisateurs totaux</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 24, $this->source); })()), "totalUsers", [], "any", false, false, false, 24), "html", null, true);
        yield "</p>
                    <p class=\"text-xs text-gray-500 mt-1\">";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 25, $this->source); })()), "totalFamilies", [], "any", false, false, false, 25), "html", null, true);
        yield " familles + ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 25, $this->source); })()), "totalCaregivers", [], "any", false, false, false, 25), "html", null, true);
        yield " cuidadores</p>
                </div>
                <div class=\"w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- New Users This Week -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nouveaux cette semaine</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 40, $this->source); })()), "newUsersThisWeek", [], "any", false, false, false, 40), "html", null, true);
        yield "</p>
                    <p class=\"text-xs text-green-600 mt-1\">+";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 41, $this->source); })()), "newUsersToday", [], "any", false, false, false, 41), "html", null, true);
        yield " aujourd'hui</p>
                </div>
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Verification -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">En attente de vérification</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">";
        // line 56
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 56, $this->source); })()), "pendingVerification", [], "any", false, false, false, 56), "html", null, true);
        yield "</p>
                    <p class=\"text-xs text-amber-600 mt-1\">Cuidadores à vérifier</p>
                </div>
                <div class=\"w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-amber-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Collaborations -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Collaborations actives</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 72, $this->source); })()), "activeCollaborations", [], "any", false, false, false, 72), "html", null, true);
        yield "</p>
                    <p class=\"text-xs text-blue-600 mt-1\">Taux: ";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 73, $this->source); })()), "conversionRate", [], "any", false, false, false, 73), "html", null, true);
        yield "%</p>
                </div>
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards Row 2 -->
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
        <!-- Pending Requests -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Demandes en attente</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 96
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 96, $this->source); })()), "pendingRequests", [], "any", false, false, false, 96), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <!-- Confirmed Schedules -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Plannings confirmés</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 111
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 111, $this->source); })()), "confirmedSchedules", [], "any", false, false, false, 111), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <!-- Negotiating Schedules -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">En négociation</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 126
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 126, $this->source); })()), "negotiatingSchedules", [], "any", false, false, false, 126), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Recent Users -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Derniers inscrits</h3>
            </div>
            <div class=\"divide-y divide-gray-200\">
                ";
        // line 140
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["recentUsers"]) || array_key_exists("recentUsers", $context) ? $context["recentUsers"] : (function () { throw new RuntimeError('Variable "recentUsers" does not exist.', 140, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
            // line 141
            yield "                    <div class=\"px-6 py-4 hover:bg-gray-50\">
                        <div class=\"flex items-center justify-between\">
                            <div class=\"flex items-center gap-3\">
                                <div class=\"w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center font-semibold text-orange-700\">
                                    ";
            // line 145
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["user"], "firstName", [], "any", false, false, false, 145))), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["user"], "lastName", [], "any", false, false, false, 145))), "html", null, true);
            yield "
                                </div>
                                <div>
                                    <p class=\"font-medium text-gray-900\">";
            // line 148
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "fullName", [], "any", false, false, false, 148), "html", null, true);
            yield "</p>
                                    <p class=\"text-sm text-gray-500\">";
            // line 149
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 149), "html", null, true);
            yield "</p>
                                </div>
                            </div>
                            <div class=\"text-right\">
                                ";
            // line 153
            $context["isCaregiver"] = (Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["user"], "roles", [], "any", false, false, false, 153), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 153, $this->source); })()) == "ROLE_CAREGIVER"); })) > 0);
            // line 154
            yield "                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    ";
            // line 155
            yield (((($tmp = (isset($context["isCaregiver"]) || array_key_exists("isCaregiver", $context) ? $context["isCaregiver"] : (function () { throw new RuntimeError('Variable "isCaregiver" does not exist.', 155, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-blue-100 text-blue-800") : ("bg-purple-100 text-purple-800"));
            yield "\">
                                    ";
            // line 156
            yield (((($tmp = (isset($context["isCaregiver"]) || array_key_exists("isCaregiver", $context) ? $context["isCaregiver"] : (function () { throw new RuntimeError('Variable "isCaregiver" does not exist.', 156, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Cuidador") : ("Familia"));
            yield "
                                </span>
                                <p class=\"text-xs text-gray-500 mt-1\">";
            // line 158
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "createdAt", [], "any", false, false, false, 158), "d/m/Y H:i"), "html", null, true);
            yield "</p>
                            </div>
                        </div>
                    </div>
                ";
            $context['_iterated'] = true;
        }
        // line 162
        if (!$context['_iterated']) {
            // line 163
            yield "                    <div class=\"px-6 py-8 text-center text-gray-500\">
                        Aucun utilisateur récent
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['user'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 167
        yield "            </div>
        </div>

        <!-- Recent Work Schedules -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Derniers plannings</h3>
            </div>
            <div class=\"divide-y divide-gray-200\">
                ";
        // line 176
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["recentWorkSchedules"]) || array_key_exists("recentWorkSchedules", $context) ? $context["recentWorkSchedules"] : (function () { throw new RuntimeError('Variable "recentWorkSchedules" does not exist.', 176, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["schedule"]) {
            // line 177
            yield "                    <div class=\"px-6 py-4 hover:bg-gray-50\">
                        <div class=\"flex items-center justify-between\">
                            <div>
                                <p class=\"font-medium text-gray-900\">
                                    ";
            // line 181
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "family", [], "any", false, false, false, 181), "fullName", [], "any", false, false, false, 181), "html", null, true);
            yield " → ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "caregiver", [], "any", false, false, false, 181), "fullName", [], "any", false, false, false, 181), "html", null, true);
            yield "
                                </p>
                                <p class=\"text-sm text-gray-500\">
                                    ";
            // line 184
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "startDate", [], "any", false, false, false, 184)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 185
                yield "                                        Début: ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "startDate", [], "any", false, false, false, 185), "d/m/Y"), "html", null, true);
                yield "
                                    ";
            } else {
                // line 187
                yield "                                        Planning hebdomadaire
                                    ";
            }
            // line 189
            yield "                                </p>
                            </div>
                            <div class=\"text-right\">
                                ";
            // line 192
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "status", [], "any", false, false, false, 192) == "proposed")) {
                // line 193
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        Proposé
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 196
$context["schedule"], "status", [], "any", false, false, false, 196) == "modified")) {
                // line 197
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        Modifié
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 200
$context["schedule"], "status", [], "any", false, false, false, 200) == "confirmed")) {
                // line 201
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Confirmé
                                    </span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 204
$context["schedule"], "status", [], "any", false, false, false, 204) == "rejected")) {
                // line 205
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Rejeté
                                    </span>
                                ";
            } else {
                // line 209
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        ";
                // line 210
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "status", [], "any", false, false, false, 210), "html", null, true);
                yield "
                                    </span>
                                ";
            }
            // line 213
            yield "                                <p class=\"text-xs text-gray-500 mt-1\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["schedule"], "createdAt", [], "any", false, false, false, 213), "d/m/Y H:i"), "html", null, true);
            yield "</p>
                            </div>
                        </div>
                    </div>
                ";
            $context['_iterated'] = true;
        }
        // line 217
        if (!$context['_iterated']) {
            // line 218
            yield "                    <div class=\"px-6 py-8 text-center text-gray-500\">
                        Aucun planning récent
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['schedule'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 222
        yield "            </div>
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
        return "admin/dashboard/index.html.twig";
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
        return array (  459 => 222,  450 => 218,  448 => 217,  438 => 213,  432 => 210,  429 => 209,  423 => 205,  421 => 204,  416 => 201,  414 => 200,  409 => 197,  407 => 196,  402 => 193,  400 => 192,  395 => 189,  391 => 187,  385 => 185,  383 => 184,  375 => 181,  369 => 177,  364 => 176,  353 => 167,  344 => 163,  342 => 162,  333 => 158,  328 => 156,  324 => 155,  321 => 154,  319 => 153,  312 => 149,  308 => 148,  301 => 145,  295 => 141,  290 => 140,  273 => 126,  255 => 111,  237 => 96,  211 => 73,  207 => 72,  188 => 56,  170 => 41,  166 => 40,  146 => 25,  142 => 24,  126 => 10,  113 => 9,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Dashboard{% endblock %}

{% block breadcrumb %}
    <span class=\"font-medium text-orange-600\">Dashboard</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Page Header -->
    <div>
        <h1 class=\"text-3xl font-bold text-gray-900\">Dashboard</h1>
        <p class=\"text-gray-600 mt-1\">Vue d'ensemble de la plateforme QueridoHijo</p>
    </div>

    <!-- Stats Cards Row 1 -->
    <div class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6\">
        <!-- Total Users -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Utilisateurs totaux</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">{{ stats.totalUsers }}</p>
                    <p class=\"text-xs text-gray-500 mt-1\">{{ stats.totalFamilies }} familles + {{ stats.totalCaregivers }} cuidadores</p>
                </div>
                <div class=\"w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- New Users This Week -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nouveaux cette semaine</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">{{ stats.newUsersThisWeek }}</p>
                    <p class=\"text-xs text-green-600 mt-1\">+{{ stats.newUsersToday }} aujourd'hui</p>
                </div>
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Verification -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">En attente de vérification</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">{{ stats.pendingVerification }}</p>
                    <p class=\"text-xs text-amber-600 mt-1\">Cuidadores à vérifier</p>
                </div>
                <div class=\"w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-amber-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Collaborations -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center justify-between\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Collaborations actives</p>
                    <p class=\"text-3xl font-bold text-gray-900 mt-2\">{{ stats.activeCollaborations }}</p>
                    <p class=\"text-xs text-blue-600 mt-1\">Taux: {{ stats.conversionRate }}%</p>
                </div>
                <div class=\"w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards Row 2 -->
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
        <!-- Pending Requests -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Demandes en attente</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.pendingRequests }}</p>
                </div>
            </div>
        </div>

        <!-- Confirmed Schedules -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Plannings confirmés</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.confirmedSchedules }}</p>
                </div>
            </div>
        </div>

        <!-- Negotiating Schedules -->
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">En négociation</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.negotiatingSchedules }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Recent Users -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Derniers inscrits</h3>
            </div>
            <div class=\"divide-y divide-gray-200\">
                {% for user in recentUsers %}
                    <div class=\"px-6 py-4 hover:bg-gray-50\">
                        <div class=\"flex items-center justify-between\">
                            <div class=\"flex items-center gap-3\">
                                <div class=\"w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center font-semibold text-orange-700\">
                                    {{ user.firstName|first|upper }}{{ user.lastName|first|upper }}
                                </div>
                                <div>
                                    <p class=\"font-medium text-gray-900\">{{ user.fullName }}</p>
                                    <p class=\"text-sm text-gray-500\">{{ user.email }}</p>
                                </div>
                            </div>
                            <div class=\"text-right\">
                                {% set isCaregiver = user.roles|filter(role => role == 'ROLE_CAREGIVER')|length > 0 %}
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ isCaregiver ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}\">
                                    {{ isCaregiver ? 'Cuidador' : 'Familia' }}
                                </span>
                                <p class=\"text-xs text-gray-500 mt-1\">{{ user.createdAt|date('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                {% else %}
                    <div class=\"px-6 py-8 text-center text-gray-500\">
                        Aucun utilisateur récent
                    </div>
                {% endfor %}
            </div>
        </div>

        <!-- Recent Work Schedules -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Derniers plannings</h3>
            </div>
            <div class=\"divide-y divide-gray-200\">
                {% for schedule in recentWorkSchedules %}
                    <div class=\"px-6 py-4 hover:bg-gray-50\">
                        <div class=\"flex items-center justify-between\">
                            <div>
                                <p class=\"font-medium text-gray-900\">
                                    {{ schedule.family.fullName }} → {{ schedule.caregiver.fullName }}
                                </p>
                                <p class=\"text-sm text-gray-500\">
                                    {% if schedule.startDate %}
                                        Début: {{ schedule.startDate|date('d/m/Y') }}
                                    {% else %}
                                        Planning hebdomadaire
                                    {% endif %}
                                </p>
                            </div>
                            <div class=\"text-right\">
                                {% if schedule.status == 'proposed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                        Proposé
                                    </span>
                                {% elseif schedule.status == 'modified' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                        Modifié
                                    </span>
                                {% elseif schedule.status == 'confirmed' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Confirmé
                                    </span>
                                {% elseif schedule.status == 'rejected' %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Rejeté
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                        {{ schedule.status }}
                                    </span>
                                {% endif %}
                                <p class=\"text-xs text-gray-500 mt-1\">{{ schedule.createdAt|date('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                {% else %}
                    <div class=\"px-6 py-8 text-center text-gray-500\">
                        Aucun planning récent
                    </div>
                {% endfor %}
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "admin/dashboard/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/dashboard/index.html.twig");
    }
}
