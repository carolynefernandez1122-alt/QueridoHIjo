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

/* security/forgot_password.html.twig */
class __TwigTemplate_a4eae4e90b66c79e391773aff1fb74eb extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/forgot_password.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/forgot_password.html.twig"));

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

        yield "¿Olvidaste tu contraseña? - QueridoHijo";
        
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
        yield "<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full\">
        <!-- Header -->
        <div class=\"text-center mb-8\">
            <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-3xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-3xl font-bold text-gray-900\">¿Olvidaste tu contraseña?</h1>
            <p class=\"mt-2 text-gray-600\">No te preocupes, te enviaremos instrucciones para restablecerla</p>
        </div>

        <!-- Form Card -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "flashes", ["success"], "method", false, false, false, 17));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 18
            yield "                <div class=\"mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg\">
                    ";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 22
        yield "
            ";
        // line 23
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 23, $this->source); })()), "flashes", ["error"], "method", false, false, false, 23));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 24
            yield "                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 28
        yield "
            <form method=\"post\">
                <div class=\"mb-6\">
                    <label for=\"email\" class=\"block text-sm font-medium text-gray-700 mb-2\">Email</label>
                    <input type=\"email\"
                           name=\"email\"
                           id=\"email\"
                           class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent\"
                           placeholder=\"tu.email@ejemplo.com\"
                           required
                           autofocus>
                    <p class=\"mt-2 text-sm text-gray-500\">Introduce tu email y te enviaremos un enlace para restablecer tu contraseña.</p>
                </div>

                <button type=\"submit\" class=\"w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none\">
                    Enviar enlace de recuperación
                </button>
            </form>

            <div class=\"mt-6 text-center\">
                <a href=\"";
        // line 48
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"text-sm text-primary-600 hover:text-primary-700\">
                    ← Volver al inicio de sesión
                </a>
            </div>
        </div>

        <!-- Información adicional -->
        <div class=\"mt-6 bg-white rounded-xl shadow-sm p-6\">
            <h3 class=\"text-sm font-semibold text-gray-900 mb-3\">¿Necesitas ayuda?</h3>
            <p class=\"text-sm text-gray-600 mb-2\">Si no recibes el email en unos minutos:</p>
            <ul class=\"text-sm text-gray-600 space-y-1 list-disc list-inside\">
                <li>Revisa tu carpeta de spam o correo no deseado</li>
                <li>Verifica que el email sea correcto</li>
                <li>Contacta con nuestro soporte: <a href=\"mailto:contact@queridohijo.es\" class=\"text-primary-600 hover:underline\">contact@queridohijo.es</a></li>
            </ul>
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
        return "security/forgot_password.html.twig";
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
        return array (  173 => 48,  151 => 28,  142 => 25,  139 => 24,  135 => 23,  132 => 22,  123 => 19,  120 => 18,  116 => 17,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}¿Olvidaste tu contraseña? - QueridoHijo{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full\">
        <!-- Header -->
        <div class=\"text-center mb-8\">
            <a href=\"{{ path('app_home') }}\" class=\"text-3xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-3xl font-bold text-gray-900\">¿Olvidaste tu contraseña?</h1>
            <p class=\"mt-2 text-gray-600\">No te preocupes, te enviaremos instrucciones para restablecerla</p>
        </div>

        <!-- Form Card -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            {% for message in app.flashes('success') %}
                <div class=\"mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg\">
                    {{ message }}
                </div>
            {% endfor %}

            {% for message in app.flashes('error') %}
                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    {{ message }}
                </div>
            {% endfor %}

            <form method=\"post\">
                <div class=\"mb-6\">
                    <label for=\"email\" class=\"block text-sm font-medium text-gray-700 mb-2\">Email</label>
                    <input type=\"email\"
                           name=\"email\"
                           id=\"email\"
                           class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent\"
                           placeholder=\"tu.email@ejemplo.com\"
                           required
                           autofocus>
                    <p class=\"mt-2 text-sm text-gray-500\">Introduce tu email y te enviaremos un enlace para restablecer tu contraseña.</p>
                </div>

                <button type=\"submit\" class=\"w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none\">
                    Enviar enlace de recuperación
                </button>
            </form>

            <div class=\"mt-6 text-center\">
                <a href=\"{{ path('app_login') }}\" class=\"text-sm text-primary-600 hover:text-primary-700\">
                    ← Volver al inicio de sesión
                </a>
            </div>
        </div>

        <!-- Información adicional -->
        <div class=\"mt-6 bg-white rounded-xl shadow-sm p-6\">
            <h3 class=\"text-sm font-semibold text-gray-900 mb-3\">¿Necesitas ayuda?</h3>
            <p class=\"text-sm text-gray-600 mb-2\">Si no recibes el email en unos minutos:</p>
            <ul class=\"text-sm text-gray-600 space-y-1 list-disc list-inside\">
                <li>Revisa tu carpeta de spam o correo no deseado</li>
                <li>Verifica que el email sea correcto</li>
                <li>Contacta con nuestro soporte: <a href=\"mailto:contact@queridohijo.es\" class=\"text-primary-600 hover:underline\">contact@queridohijo.es</a></li>
            </ul>
        </div>
    </div>
</div>
{% endblock %}
", "security/forgot_password.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/security/forgot_password.html.twig");
    }
}
