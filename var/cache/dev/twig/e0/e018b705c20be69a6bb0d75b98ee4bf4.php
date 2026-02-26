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

/* admin/meeting_requests/show.html.twig */
class __TwigTemplate_2d20a4609229197d3d11c6f81d72627d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/meeting_requests/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/meeting_requests/show.html.twig"));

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

        yield "Demande #";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 3, $this->source); })()), "id", [], "any", false, false, false, 3), "html", null, true);
        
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
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_requests");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Demandes</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10), "html", null, true);
        yield "</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 13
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

        // line 14
        yield "<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Demande de rencontre #";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 18, $this->source); })()), "id", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">
                ";
        // line 20
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 20, $this->source); })()), "status", [], "any", false, false, false, 20) == "pending")) {
            // line 21
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                        En attente
                    </span>
                ";
        } elseif (((CoreExtension::getAttribute($this->env, $this->source,         // line 24
(isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 24, $this->source); })()), "status", [], "any", false, false, false, 24) == "confirmed") || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 24, $this->source); })()), "confirmedByFamily", [], "any", false, false, false, 24) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 24, $this->source); })()), "confirmedByCaregiver", [], "any", false, false, false, 24)))) {
            // line 25
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                        Confirmé
                    </span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 28
(isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 28, $this->source); })()), "status", [], "any", false, false, false, 28) == "cancelled")) {
            // line 29
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                        Annulé
                    </span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 32
(isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 32, $this->source); })()), "status", [], "any", false, false, false, 32) == "completed")) {
            // line 33
            yield "                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                        Complété
                    </span>
                ";
        }
        // line 37
        yield "            </p>
        </div>

        <form method=\"post\" action=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_request_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')\">
            <button
                type=\"submit\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
            >
                🗑 Supprimer
            </button>
        </form>
    </div>

    <!-- Main Info Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Family Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Famille</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nom complet</p>
                    <p class=\"text-gray-900\">";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 60, $this->source); })()), "family", [], "any", false, false, false, 60), "fullName", [], "any", false, false, false, 60), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 64, $this->source); })()), "family", [], "any", false, false, false, 64), "email", [], "any", false, false, false, 64), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Téléphone</p>
                    <p class=\"text-gray-900\">";
        // line 68
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "family", [], "any", false, true, false, 68), "phone", [], "any", true, true, false, 68) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 68, $this->source); })()), "family", [], "any", false, false, false, 68), "phone", [], "any", false, false, false, 68)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 68, $this->source); })()), "family", [], "any", false, false, false, 68), "phone", [], "any", false, false, false, 68), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Adresse</p>
                    <p class=\"text-gray-900\">";
        // line 72
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "family", [], "any", false, true, false, 72), "address", [], "any", true, true, false, 72) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 72, $this->source); })()), "family", [], "any", false, false, false, 72), "address", [], "any", false, false, false, 72)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 72, $this->source); })()), "family", [], "any", false, false, false, 72), "address", [], "any", false, false, false, 72), "html", null, true)) : ("-"));
        yield "</p>
                    <p class=\"text-sm text-gray-600\">";
        // line 73
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "family", [], "any", false, true, false, 73), "postalCode", [], "any", true, true, false, 73) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 73, $this->source); })()), "family", [], "any", false, false, false, 73), "postalCode", [], "any", false, false, false, 73)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 73, $this->source); })()), "family", [], "any", false, false, false, 73), "postalCode", [], "any", false, false, false, 73), "html", null, true)) : (""));
        yield " ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "family", [], "any", false, true, false, 73), "city", [], "any", true, true, false, 73) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 73, $this->source); })()), "family", [], "any", false, false, false, 73), "city", [], "any", false, false, false, 73)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 73, $this->source); })()), "family", [], "any", false, false, false, 73), "city", [], "any", false, false, false, 73), "html", null, true)) : (""));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmé par la famille</p>
                    <p class=\"text-gray-900\">";
        // line 77
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 77, $this->source); })()), "confirmedByFamily", [], "any", false, false, false, 77)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓ Oui") : ("✗ Non"));
        yield "</p>
                </div>
                <div class=\"pt-3 border-t\">
                    <a
                        href=\"";
        // line 81
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 81, $this->source); })()), "family", [], "any", false, false, false, 81), "id", [], "any", false, false, false, 81)]), "html", null, true);
        yield "\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Voir profil complet →
                    </a>
                </div>
            </div>
        </div>

        <!-- Caregiver Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Cuidador</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nom complet</p>
                    <p class=\"text-gray-900\">";
        // line 98
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 98, $this->source); })()), "caregiver", [], "any", false, false, false, 98), "fullName", [], "any", false, false, false, 98), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 102, $this->source); })()), "caregiver", [], "any", false, false, false, 102), "email", [], "any", false, false, false, 102), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Téléphone</p>
                    <p class=\"text-gray-900\">";
        // line 106
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "caregiver", [], "any", false, true, false, 106), "phone", [], "any", true, true, false, 106) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 106, $this->source); })()), "caregiver", [], "any", false, false, false, 106), "phone", [], "any", false, false, false, 106)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 106, $this->source); })()), "caregiver", [], "any", false, false, false, 106), "phone", [], "any", false, false, false, 106), "html", null, true)) : ("-"));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Adresse</p>
                    <p class=\"text-gray-900\">";
        // line 110
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "caregiver", [], "any", false, true, false, 110), "address", [], "any", true, true, false, 110) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 110, $this->source); })()), "caregiver", [], "any", false, false, false, 110), "address", [], "any", false, false, false, 110)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 110, $this->source); })()), "caregiver", [], "any", false, false, false, 110), "address", [], "any", false, false, false, 110), "html", null, true)) : ("-"));
        yield "</p>
                    <p class=\"text-sm text-gray-600\">";
        // line 111
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "caregiver", [], "any", false, true, false, 111), "postalCode", [], "any", true, true, false, 111) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 111, $this->source); })()), "caregiver", [], "any", false, false, false, 111), "postalCode", [], "any", false, false, false, 111)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 111, $this->source); })()), "caregiver", [], "any", false, false, false, 111), "postalCode", [], "any", false, false, false, 111), "html", null, true)) : (""));
        yield " ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["meetingRequest"] ?? null), "caregiver", [], "any", false, true, false, 111), "city", [], "any", true, true, false, 111) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 111, $this->source); })()), "caregiver", [], "any", false, false, false, 111), "city", [], "any", false, false, false, 111)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 111, $this->source); })()), "caregiver", [], "any", false, false, false, 111), "city", [], "any", false, false, false, 111), "html", null, true)) : (""));
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmé par le cuidador</p>
                    <p class=\"text-gray-900\">";
        // line 115
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 115, $this->source); })()), "confirmedByCaregiver", [], "any", false, false, false, 115)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓ Oui") : ("✗ Non"));
        yield "</p>
                </div>
                <div class=\"pt-3 border-t\">
                    <a
                        href=\"";
        // line 119
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 119, $this->source); })()), "caregiver", [], "any", false, false, false, 119), "id", [], "any", false, false, false, 119)]), "html", null, true);
        yield "\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Voir profil complet →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Meeting Details -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Détails de la rencontre</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Date de la rencontre</p>
                    <p class=\"text-gray-900\">";
        // line 138
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 138, $this->source); })()), "meetingDate", [], "any", false, false, false, 138), "d/m/Y"), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Heure</p>
                    <p class=\"text-gray-900\">";
        // line 142
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 142, $this->source); })()), "timeSlot", [], "any", false, false, false, 142), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Créée le</p>
                    <p class=\"text-gray-900\">";
        // line 146
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 146, $this->source); })()), "createdAt", [], "any", false, false, false, 146), "d/m/Y à H:i"), "html", null, true);
        yield "</p>
                </div>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Lieu de rencontre</p>
                <p class=\"text-gray-900\">";
        // line 151
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 151, $this->source); })()), "address", [], "any", false, false, false, 151), "html", null, true);
        yield "</p>
                <p class=\"text-sm text-gray-600\">";
        // line 152
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 152, $this->source); })()), "postalCode", [], "any", false, false, false, 152), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 152, $this->source); })()), "city", [], "any", false, false, false, 152), "html", null, true);
        yield "</p>
            </div>
            ";
        // line 154
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 154, $this->source); })()), "notes", [], "any", false, false, false, 154)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 155
            yield "                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Notes</p>
                    <p class=\"text-gray-900\">";
            // line 157
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 157, $this->source); })()), "notes", [], "any", false, false, false, 157), "html", null, true);
            yield "</p>
                </div>
            ";
        }
        // line 160
        yield "        </div>
    </div>

    <!-- Status Change -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Changer le statut</h3>
        </div>
        <div class=\"px-6 py-4\">
            <form method=\"post\" action=\"";
        // line 169
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_request_change_status", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 169, $this->source); })()), "id", [], "any", false, false, false, 169)]), "html", null, true);
        yield "\">
                <div class=\"flex items-end gap-4\">
                    <div class=\"flex-1\">
                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nouveau statut</label>
                        <select
                            name=\"status\"
                            class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                        >
                            <option value=\"pending\" ";
        // line 177
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 177, $this->source); })()), "status", [], "any", false, false, false, 177) == "pending")) ? ("selected") : (""));
        yield ">En attente</option>
                            <option value=\"confirmed\" ";
        // line 178
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 178, $this->source); })()), "status", [], "any", false, false, false, 178) == "confirmed")) ? ("selected") : (""));
        yield ">Confirmé</option>
                            <option value=\"cancelled\" ";
        // line 179
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 179, $this->source); })()), "status", [], "any", false, false, false, 179) == "cancelled")) ? ("selected") : (""));
        yield ">Annulé</option>
                            <option value=\"completed\" ";
        // line 180
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["meetingRequest"]) || array_key_exists("meetingRequest", $context) ? $context["meetingRequest"] : (function () { throw new RuntimeError('Variable "meetingRequest" does not exist.', 180, $this->source); })()), "status", [], "any", false, false, false, 180) == "completed")) ? ("selected") : (""));
        yield ">Complété</option>
                        </select>
                    </div>
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- WorkSchedule Info -->
    ";
        // line 195
        if ((($tmp = (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 195, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 196
            yield "        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Planning associé</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                    <div>
                        <p class=\"text-sm font-medium text-gray-600\">Statut du planning</p>
                        <p class=\"text-gray-900\">
                            ";
            // line 205
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 205, $this->source); })()), "status", [], "any", false, false, false, 205) == "proposed")) {
                // line 206
                yield "                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                    Proposé
                                </span>
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 209
(isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 209, $this->source); })()), "status", [], "any", false, false, false, 209) == "modified")) {
                // line 210
                yield "                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                    Modifié
                                </span>
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 213
(isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 213, $this->source); })()), "status", [], "any", false, false, false, 213) == "confirmed")) {
                // line 214
                yield "                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                    Confirmé
                                </span>
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 217
(isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 217, $this->source); })()), "status", [], "any", false, false, false, 217) == "rejected")) {
                // line 218
                yield "                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                    Rejeté
                                </span>
                            ";
            }
            // line 222
            yield "                        </p>
                    </div>
                    <div>
                        <p class=\"text-sm font-medium text-gray-600\">Date de début</p>
                        <p class=\"text-gray-900\">";
            // line 226
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 226, $this->source); })()), "startDate", [], "any", false, false, false, 226), "d/m/Y"), "html", null, true);
            yield "</p>
                    </div>
                    <div>
                        <p class=\"text-sm font-medium text-gray-600\">Créé le</p>
                        <p class=\"text-gray-900\">";
            // line 230
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 230, $this->source); })()), "createdAt", [], "any", false, false, false, 230), "d/m/Y à H:i"), "html", null, true);
            yield "</p>
                    </div>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Horaires hebdomadaires</p>
                    <div class=\"bg-gray-50 rounded-lg p-4\">
                        ";
            // line 236
            $context["days"] = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];
            // line 237
            yield "                        ";
            $context["dayLabels"] = ["monday" => "Lundi", "tuesday" => "Mardi", "wednesday" => "Mercredi", "thursday" => "Jeudi", "friday" => "Vendredi", "saturday" => "Samedi", "sunday" => "Dimanche"];
            // line 238
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 238, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["day"]) {
                // line 239
                yield "                            ";
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "weeklySchedule", [], "any", false, true, false, 239), $context["day"], [], "array", true, true, false, 239) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 239, $this->source); })()), "weeklySchedule", [], "any", false, false, false, 239), $context["day"], [], "array", false, false, false, 239)) > 0))) {
                    // line 240
                    yield "                                <div class=\"mb-2\">
                                    <span class=\"font-semibold text-gray-900\">";
                    // line 241
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dayLabels"]) || array_key_exists("dayLabels", $context) ? $context["dayLabels"] : (function () { throw new RuntimeError('Variable "dayLabels" does not exist.', 241, $this->source); })()), $context["day"], [], "array", false, false, false, 241), "html", null, true);
                    yield ":</span>
                                    ";
                    // line 242
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 242, $this->source); })()), "weeklySchedule", [], "any", false, false, false, 242), $context["day"], [], "array", false, false, false, 242));
                    foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                        // line 243
                        yield "                                        <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-purple-100 text-purple-800 ml-2\">
                                            ";
                        // line 244
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 244), "html", null, true);
                        yield " - ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 244), "html", null, true);
                        yield "
                                        </span>
                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 247
                    yield "                                </div>
                            ";
                }
                // line 249
                yield "                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['day'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 250
            yield "                    </div>
                </div>
            </div>
        </div>
    ";
        } else {
            // line 255
            yield "        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4\">
                <p class=\"text-gray-500 text-center\">Aucun planning associé à cette demande</p>
            </div>
        </div>
    ";
        }
        // line 261
        yield "
    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 265
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_meeting_requests");
        yield "\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Retour à la liste
        </a>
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
        return "admin/meeting_requests/show.html.twig";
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
        return array (  559 => 265,  553 => 261,  545 => 255,  538 => 250,  532 => 249,  528 => 247,  517 => 244,  514 => 243,  510 => 242,  506 => 241,  503 => 240,  500 => 239,  495 => 238,  492 => 237,  490 => 236,  481 => 230,  474 => 226,  468 => 222,  462 => 218,  460 => 217,  455 => 214,  453 => 213,  448 => 210,  446 => 209,  441 => 206,  439 => 205,  428 => 196,  426 => 195,  408 => 180,  404 => 179,  400 => 178,  396 => 177,  385 => 169,  374 => 160,  368 => 157,  364 => 155,  362 => 154,  355 => 152,  351 => 151,  343 => 146,  336 => 142,  329 => 138,  307 => 119,  300 => 115,  291 => 111,  287 => 110,  280 => 106,  273 => 102,  266 => 98,  246 => 81,  239 => 77,  230 => 73,  226 => 72,  219 => 68,  212 => 64,  205 => 60,  182 => 40,  177 => 37,  171 => 33,  169 => 32,  164 => 29,  162 => 28,  157 => 25,  155 => 24,  150 => 21,  148 => 20,  143 => 18,  137 => 14,  124 => 13,  111 => 10,  106 => 8,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Demande #{{ meetingRequest.id }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Collaborations</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_meeting_requests') }}\" class=\"text-gray-400 hover:text-orange-600\">Demandes</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#{{ meetingRequest.id }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Demande de rencontre #{{ meetingRequest.id }}</h1>
            <p class=\"text-gray-600 mt-1\">
                {% if meetingRequest.status == 'pending' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                        En attente
                    </span>
                {% elseif meetingRequest.status == 'confirmed' or (meetingRequest.confirmedByFamily and meetingRequest.confirmedByCaregiver) %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                        Confirmé
                    </span>
                {% elseif meetingRequest.status == 'cancelled' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                        Annulé
                    </span>
                {% elseif meetingRequest.status == 'completed' %}
                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                        Complété
                    </span>
                {% endif %}
            </p>
        </div>

        <form method=\"post\" action=\"{{ path('admin_meeting_request_delete', {id: meetingRequest.id}) }}\" class=\"inline\" onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')\">
            <button
                type=\"submit\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
            >
                🗑 Supprimer
            </button>
        </form>
    </div>

    <!-- Main Info Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Family Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Famille</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nom complet</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.family.fullName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.family.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Téléphone</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.family.phone ?? '-' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Adresse</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.family.address ?? '-' }}</p>
                    <p class=\"text-sm text-gray-600\">{{ meetingRequest.family.postalCode ?? '' }} {{ meetingRequest.family.city ?? '' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmé par la famille</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.confirmedByFamily ? '✓ Oui' : '✗ Non' }}</p>
                </div>
                <div class=\"pt-3 border-t\">
                    <a
                        href=\"{{ path('admin_family_show', {id: meetingRequest.family.id}) }}\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Voir profil complet →
                    </a>
                </div>
            </div>
        </div>

        <!-- Caregiver Info -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Cuidador</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nom complet</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.caregiver.fullName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.caregiver.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Téléphone</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.caregiver.phone ?? '-' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Adresse</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.caregiver.address ?? '-' }}</p>
                    <p class=\"text-sm text-gray-600\">{{ meetingRequest.caregiver.postalCode ?? '' }} {{ meetingRequest.caregiver.city ?? '' }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Confirmé par le cuidador</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.confirmedByCaregiver ? '✓ Oui' : '✗ Non' }}</p>
                </div>
                <div class=\"pt-3 border-t\">
                    <a
                        href=\"{{ path('admin_caregiver_show', {id: meetingRequest.caregiver.id}) }}\"
                        class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                    >
                        Voir profil complet →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Meeting Details -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Détails de la rencontre</h3>
        </div>
        <div class=\"px-6 py-4 space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Date de la rencontre</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.meetingDate|date('d/m/Y') }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Heure</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.timeSlot }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Créée le</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.createdAt|date('d/m/Y à H:i') }}</p>
                </div>
            </div>
            <div>
                <p class=\"text-sm font-medium text-gray-600\">Lieu de rencontre</p>
                <p class=\"text-gray-900\">{{ meetingRequest.address }}</p>
                <p class=\"text-sm text-gray-600\">{{ meetingRequest.postalCode }} {{ meetingRequest.city }}</p>
            </div>
            {% if meetingRequest.notes %}
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Notes</p>
                    <p class=\"text-gray-900\">{{ meetingRequest.notes }}</p>
                </div>
            {% endif %}
        </div>
    </div>

    <!-- Status Change -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Changer le statut</h3>
        </div>
        <div class=\"px-6 py-4\">
            <form method=\"post\" action=\"{{ path('admin_meeting_request_change_status', {id: meetingRequest.id}) }}\">
                <div class=\"flex items-end gap-4\">
                    <div class=\"flex-1\">
                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nouveau statut</label>
                        <select
                            name=\"status\"
                            class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                        >
                            <option value=\"pending\" {{ meetingRequest.status == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value=\"confirmed\" {{ meetingRequest.status == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                            <option value=\"cancelled\" {{ meetingRequest.status == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                            <option value=\"completed\" {{ meetingRequest.status == 'completed' ? 'selected' : '' }}>Complété</option>
                        </select>
                    </div>
                    <button
                        type=\"submit\"
                        class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                    >
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- WorkSchedule Info -->
    {% if workSchedule %}
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Planning associé</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                    <div>
                        <p class=\"text-sm font-medium text-gray-600\">Statut du planning</p>
                        <p class=\"text-gray-900\">
                            {% if workSchedule.status == 'proposed' %}
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                    Proposé
                                </span>
                            {% elseif workSchedule.status == 'modified' %}
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                    Modifié
                                </span>
                            {% elseif workSchedule.status == 'confirmed' %}
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                    Confirmé
                                </span>
                            {% elseif workSchedule.status == 'rejected' %}
                                <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                    Rejeté
                                </span>
                            {% endif %}
                        </p>
                    </div>
                    <div>
                        <p class=\"text-sm font-medium text-gray-600\">Date de début</p>
                        <p class=\"text-gray-900\">{{ workSchedule.startDate|date('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class=\"text-sm font-medium text-gray-600\">Créé le</p>
                        <p class=\"text-gray-900\">{{ workSchedule.createdAt|date('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600 mb-2\">Horaires hebdomadaires</p>
                    <div class=\"bg-gray-50 rounded-lg p-4\">
                        {% set days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] %}
                        {% set dayLabels = {'monday': 'Lundi', 'tuesday': 'Mardi', 'wednesday': 'Mercredi', 'thursday': 'Jeudi', 'friday': 'Vendredi', 'saturday': 'Samedi', 'sunday': 'Dimanche'} %}
                        {% for day in days %}
                            {% if workSchedule.weeklySchedule[day] is defined and workSchedule.weeklySchedule[day]|length > 0 %}
                                <div class=\"mb-2\">
                                    <span class=\"font-semibold text-gray-900\">{{ dayLabels[day] }}:</span>
                                    {% for slot in workSchedule.weeklySchedule[day] %}
                                        <span class=\"inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-purple-100 text-purple-800 ml-2\">
                                            {{ slot.startTime }} - {{ slot.endTime }}
                                        </span>
                                    {% endfor %}
                                </div>
                            {% endif %}
                        {% endfor %}
                    </div>
                </div>
            </div>
        </div>
    {% else %}
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4\">
                <p class=\"text-gray-500 text-center\">Aucun planning associé à cette demande</p>
            </div>
        </div>
    {% endif %}

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_meeting_requests') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Retour à la liste
        </a>
    </div>
</div>
{% endblock %}
", "admin/meeting_requests/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/meeting_requests/show.html.twig");
    }
}
