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

/* admin/messages/show.html.twig */
class __TwigTemplate_cf7677bd36f04ca0e9e1f90413203946 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/messages/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/messages/show.html.twig"));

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

        yield "Mensaje #";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 3, $this->source); })()), "id", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield "    <span class=\"text-gray-400\">Comunicación</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_messages");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Mensajes</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10), "html", null, true);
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
            <h1 class=\"text-3xl font-bold text-gray-900\">Conversación</h1>
            <p class=\"text-gray-600 mt-1\">
                ";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 20, $this->source); })()), "sender", [], "any", false, false, false, 20), "fullName", [], "any", false, false, false, 20), "html", null, true);
        yield " ↔ ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 20, $this->source); })()), "receiver", [], "any", false, false, false, 20), "fullName", [], "any", false, false, false, 20), "html", null, true);
        yield "
            </p>
        </div>

        <form method=\"post\" action=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_message_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 24, $this->source); })()), "id", [], "any", false, false, false, 24)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro de que deseas eliminar este mensaje?')\">
            <button
                type=\"submit\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
            >
                🗑 Eliminar este mensaje
            </button>
        </form>
    </div>

    <!-- Conversation -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Historial de la conversación</h3>
            <p class=\"text-sm text-gray-600 mt-1\">";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["conversation"]) || array_key_exists("conversation", $context) ? $context["conversation"] : (function () { throw new RuntimeError('Variable "conversation" does not exist.', 38, $this->source); })())), "html", null, true);
        yield " mensaje(s)</p>
        </div>
        <div class=\"px-6 py-4 max-h-[600px] overflow-y-auto space-y-4\">
            ";
        // line 41
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["conversation"]) || array_key_exists("conversation", $context) ? $context["conversation"] : (function () { throw new RuntimeError('Variable "conversation" does not exist.', 41, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["msg"]) {
            // line 42
            yield "                <div class=\"flex gap-4\">
                    <div class=\"flex-shrink-0\">
                        <div class=\"w-10 h-10 rounded-full bg-";
            // line 44
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "sender", [], "any", false, false, false, 44), "id", [], "any", false, false, false, 44) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 44, $this->source); })()), "sender", [], "any", false, false, false, 44), "id", [], "any", false, false, false, 44))) ? ("blue") : ("purple"));
            yield "-100 flex items-center justify-center font-semibold text-";
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "sender", [], "any", false, false, false, 44), "id", [], "any", false, false, false, 44) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 44, $this->source); })()), "sender", [], "any", false, false, false, 44), "id", [], "any", false, false, false, 44))) ? ("blue") : ("purple"));
            yield "-700 text-sm\">
                            ";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "sender", [], "any", false, false, false, 45), "firstName", [], "any", false, false, false, 45))), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "sender", [], "any", false, false, false, 45), "lastName", [], "any", false, false, false, 45))), "html", null, true);
            yield "
                        </div>
                    </div>
                    <div class=\"flex-1\">
                        <div class=\"flex items-center gap-2\">
                            <p class=\"font-semibold text-gray-900\">";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "sender", [], "any", false, false, false, 50), "fullName", [], "any", false, false, false, 50), "html", null, true);
            yield "</p>
                            <span class=\"text-xs text-gray-500\">";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 51), "d/m/Y à H:i"), "html", null, true);
            yield "</span>
                            ";
            // line 52
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "isRead", [], "any", false, false, false, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 53
                yield "                                <span class=\"inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800\">
                                    No leído
                                </span>
                            ";
            }
            // line 57
            yield "                        </div>
                        <div class=\"mt-1 p-3 bg-gray-50 rounded-lg\">
                            <p class=\"text-gray-900 whitespace-pre-line\">";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "content", [], "any", false, false, false, 59), "html", null, true);
            yield "</p>
                        </div>
                    </div>
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['msg'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 64
        yield "        </div>
    </div>

    <!-- Participants Info -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Sender -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Participante 1</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">";
        // line 77
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 77, $this->source); })()), "sender", [], "any", false, false, false, 77), "fullName", [], "any", false, false, false, 77), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 81
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 81, $this->source); })()), "sender", [], "any", false, false, false, 81), "email", [], "any", false, false, false, 81), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Tipo</p>
                    <p class=\"text-gray-900\">
                        ";
        // line 86
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 86, $this->source); })()), "sender", [], "any", false, false, false, 86), "roles", [], "any", false, false, false, 86), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 86, $this->source); })()) == "ROLE_FAMILY"); })) > 0)) {
            // line 87
            yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                Familia
                            </span>
                        ";
        } elseif ((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 90
(isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 90, $this->source); })()), "sender", [], "any", false, false, false, 90), "roles", [], "any", false, false, false, 90), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 90, $this->source); })()) == "ROLE_CAREGIVER"); })) > 0)) {
            // line 91
            yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                Cuidador
                            </span>
                        ";
        }
        // line 95
        yield "                    </p>
                </div>
                <div class=\"pt-3 border-t\">
                    ";
        // line 98
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 98, $this->source); })()), "sender", [], "any", false, false, false, 98), "roles", [], "any", false, false, false, 98), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 98, $this->source); })()) == "ROLE_FAMILY"); })) > 0)) {
            // line 99
            yield "                        <a
                            href=\"";
            // line 100
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 100, $this->source); })()), "sender", [], "any", false, false, false, 100), "id", [], "any", false, false, false, 100)]), "html", null, true);
            yield "\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    ";
        } else {
            // line 106
            yield "                        <a
                            href=\"";
            // line 107
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 107, $this->source); })()), "sender", [], "any", false, false, false, 107), "id", [], "any", false, false, false, 107)]), "html", null, true);
            yield "\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    ";
        }
        // line 113
        yield "                </div>
            </div>
        </div>

        <!-- Receiver -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Participante 2</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">";
        // line 125
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 125, $this->source); })()), "receiver", [], "any", false, false, false, 125), "fullName", [], "any", false, false, false, 125), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">";
        // line 129
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 129, $this->source); })()), "receiver", [], "any", false, false, false, 129), "email", [], "any", false, false, false, 129), "html", null, true);
        yield "</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Tipo</p>
                    <p class=\"text-gray-900\">
                        ";
        // line 134
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 134, $this->source); })()), "receiver", [], "any", false, false, false, 134), "roles", [], "any", false, false, false, 134), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 134, $this->source); })()) == "ROLE_FAMILY"); })) > 0)) {
            // line 135
            yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                Familia
                            </span>
                        ";
        } elseif ((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 138
(isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 138, $this->source); })()), "receiver", [], "any", false, false, false, 138), "roles", [], "any", false, false, false, 138), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 138, $this->source); })()) == "ROLE_CAREGIVER"); })) > 0)) {
            // line 139
            yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                Cuidador
                            </span>
                        ";
        }
        // line 143
        yield "                    </p>
                </div>
                <div class=\"pt-3 border-t\">
                    ";
        // line 146
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 146, $this->source); })()), "receiver", [], "any", false, false, false, 146), "roles", [], "any", false, false, false, 146), function ($__role__) use ($context, $macros) { $context["role"] = $__role__; return ((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 146, $this->source); })()) == "ROLE_FAMILY"); })) > 0)) {
            // line 147
            yield "                        <a
                            href=\"";
            // line 148
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 148, $this->source); })()), "receiver", [], "any", false, false, false, 148), "id", [], "any", false, false, false, 148)]), "html", null, true);
            yield "\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    ";
        } else {
            // line 154
            yield "                        <a
                            href=\"";
            // line 155
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregiver_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 155, $this->source); })()), "receiver", [], "any", false, false, false, 155), "id", [], "any", false, false, false, 155)]), "html", null, true);
            yield "\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    ";
        }
        // line 161
        yield "                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"";
        // line 169
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_messages");
        yield "\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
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
        return "admin/messages/show.html.twig";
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
        return array (  392 => 169,  382 => 161,  373 => 155,  370 => 154,  361 => 148,  358 => 147,  356 => 146,  351 => 143,  345 => 139,  343 => 138,  338 => 135,  336 => 134,  328 => 129,  321 => 125,  307 => 113,  298 => 107,  295 => 106,  286 => 100,  283 => 99,  281 => 98,  276 => 95,  270 => 91,  268 => 90,  263 => 87,  261 => 86,  253 => 81,  246 => 77,  231 => 64,  220 => 59,  216 => 57,  210 => 53,  208 => 52,  204 => 51,  200 => 50,  191 => 45,  185 => 44,  181 => 42,  177 => 41,  171 => 38,  154 => 24,  145 => 20,  137 => 14,  124 => 13,  111 => 10,  106 => 8,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Mensaje #{{ message.id }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Comunicación</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_messages') }}\" class=\"text-gray-400 hover:text-orange-600\">Mensajes</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">#{{ message.id }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Conversación</h1>
            <p class=\"text-gray-600 mt-1\">
                {{ message.sender.fullName }} ↔ {{ message.receiver.fullName }}
            </p>
        </div>

        <form method=\"post\" action=\"{{ path('admin_message_delete', {id: message.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro de que deseas eliminar este mensaje?')\">
            <button
                type=\"submit\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\"
            >
                🗑 Eliminar este mensaje
            </button>
        </form>
    </div>

    <!-- Conversation -->
    <div class=\"bg-white rounded-lg shadow\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h3 class=\"text-lg font-semibold text-gray-900\">Historial de la conversación</h3>
            <p class=\"text-sm text-gray-600 mt-1\">{{ conversation|length }} mensaje(s)</p>
        </div>
        <div class=\"px-6 py-4 max-h-[600px] overflow-y-auto space-y-4\">
            {% for msg in conversation %}
                <div class=\"flex gap-4\">
                    <div class=\"flex-shrink-0\">
                        <div class=\"w-10 h-10 rounded-full bg-{{ msg.sender.id == message.sender.id ? 'blue' : 'purple' }}-100 flex items-center justify-center font-semibold text-{{ msg.sender.id == message.sender.id ? 'blue' : 'purple' }}-700 text-sm\">
                            {{ msg.sender.firstName|first|upper }}{{ msg.sender.lastName|first|upper }}
                        </div>
                    </div>
                    <div class=\"flex-1\">
                        <div class=\"flex items-center gap-2\">
                            <p class=\"font-semibold text-gray-900\">{{ msg.sender.fullName }}</p>
                            <span class=\"text-xs text-gray-500\">{{ msg.createdAt|date('d/m/Y à H:i') }}</span>
                            {% if not msg.isRead %}
                                <span class=\"inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800\">
                                    No leído
                                </span>
                            {% endif %}
                        </div>
                        <div class=\"mt-1 p-3 bg-gray-50 rounded-lg\">
                            <p class=\"text-gray-900 whitespace-pre-line\">{{ msg.content }}</p>
                        </div>
                    </div>
                </div>
            {% endfor %}
        </div>
    </div>

    <!-- Participants Info -->
    <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
        <!-- Sender -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Participante 1</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">{{ message.sender.fullName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ message.sender.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Tipo</p>
                    <p class=\"text-gray-900\">
                        {% if message.sender.roles|filter(role => role == 'ROLE_FAMILY')|length > 0 %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                Familia
                            </span>
                        {% elseif message.sender.roles|filter(role => role == 'ROLE_CAREGIVER')|length > 0 %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                Cuidador
                            </span>
                        {% endif %}
                    </p>
                </div>
                <div class=\"pt-3 border-t\">
                    {% if message.sender.roles|filter(role => role == 'ROLE_FAMILY')|length > 0 %}
                        <a
                            href=\"{{ path('admin_family_show', {id: message.sender.id}) }}\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    {% else %}
                        <a
                            href=\"{{ path('admin_caregiver_show', {id: message.sender.id}) }}\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    {% endif %}
                </div>
            </div>
        </div>

        <!-- Receiver -->
        <div class=\"bg-white rounded-lg shadow\">
            <div class=\"px-6 py-4 border-b border-gray-200\">
                <h3 class=\"text-lg font-semibold text-gray-900\">Participante 2</h3>
            </div>
            <div class=\"px-6 py-4 space-y-4\">
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Nombre completo</p>
                    <p class=\"text-gray-900\">{{ message.receiver.fullName }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Email</p>
                    <p class=\"text-gray-900\">{{ message.receiver.email }}</p>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Tipo</p>
                    <p class=\"text-gray-900\">
                        {% if message.receiver.roles|filter(role => role == 'ROLE_FAMILY')|length > 0 %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                Familia
                            </span>
                        {% elseif message.receiver.roles|filter(role => role == 'ROLE_CAREGIVER')|length > 0 %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                Cuidador
                            </span>
                        {% endif %}
                    </p>
                </div>
                <div class=\"pt-3 border-t\">
                    {% if message.receiver.roles|filter(role => role == 'ROLE_FAMILY')|length > 0 %}
                        <a
                            href=\"{{ path('admin_family_show', {id: message.receiver.id}) }}\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    {% else %}
                        <a
                            href=\"{{ path('admin_caregiver_show', {id: message.receiver.id}) }}\"
                            class=\"text-orange-600 hover:text-orange-900 font-medium text-sm\"
                        >
                            Ver perfil →
                        </a>
                    {% endif %}
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a
            href=\"{{ path('admin_messages') }}\"
            class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
        >
            ← Volver a la lista
        </a>
    </div>
</div>
{% endblock %}
", "admin/messages/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/messages/show.html.twig");
    }
}
