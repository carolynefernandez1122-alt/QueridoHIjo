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

/* base_with_nav.html.twig */
class __TwigTemplate_62b2e7b6bd57460796cbb20eb03c5156 extends Template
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
            'body' => [$this, 'block_body'],
            'content' => [$this, 'block_content'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base_with_nav.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base_with_nav.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<!-- Navigation -->
<nav class=\"bg-white shadow-sm sticky top-0 z-50\" role=\"navigation\" aria-label=\"Navegación principal\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"flex justify-between items-center h-16\">
            <div class=\"flex items-center\">
                <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-xl sm:text-2xl font-bold text-primary-600\" aria-label=\"QueridoHijo - Inicio\">👵 QueridoHijo</a>
            </div>
            <div class=\"hidden lg:flex space-x-6 xl:space-x-8\">
                <a href=\"";
        // line 12
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#como-funciona\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Cómo funciona</a>
                <a href=\"";
        // line 13
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#nuestros-servicios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestros Servicios</a>
                <a href=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#confianza\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestra garantía</a>
                <a href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#testimonios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Testimonios</a>
                <a href=\"";
        // line 16
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Blog</a>
            </div>
            <div class=\"flex items-center gap-2 sm:gap-4\">
                ";
        // line 19
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 19, $this->source); })()), "user", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "                    ";
            // line 21
            yield "                    <span class=\"text-sm sm:text-base text-gray-700 hidden sm:inline\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "user", [], "any", false, false, false, 21), "firstName", [], "any", false, false, false, 21), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "user", [], "any", false, false, false, 21), "lastName", [], "any", false, false, false, 21), "html", null, true);
            yield "</span>
                    <a href=\"";
            // line 22
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 22, $this->source); })()), "user", [], "any", false, false, false, 22), "roles", [], "any", false, false, false, 22), 0, [], "array", false, false, false, 22) == "ROLE_FAMILY")) {
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
            } else {
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard");
            }
            yield "\"
                       class=\"text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition font-medium\">
                        Dashboard
                    </a>
                ";
        } else {
            // line 27
            yield "                    ";
            // line 28
            yield "                    <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"text-sm sm:text-base text-gray-700 hover:text-primary-600 transition font-medium\">
                        Iniciar sesión
                    </a>
                    <a href=\"";
            // line 31
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_choice");
            yield "\" class=\"hidden sm:inline-block text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition\">
                        Registrarse
                    </a>
                ";
        }
        // line 35
        yield "            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
";
        // line 41
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 42
        yield "
<!-- Footer -->
<footer class=\"bg-gray-900 text-white py-12 mt-auto\" role=\"contentinfo\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"grid md:grid-cols-4 gap-8\">
            <div>
                <h3 class=\"text-xl font-bold mb-4\">👵 QueridoHijo</h3>
                <p class=\"text-gray-400\">La plataforma de confianza para el cuidado y atención de personas mayores.</p>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Plataforma</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"";
        // line 54
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_family_step1");
        yield "\" class=\"hover:text-white transition\">Encontrar un cuidador</a></li>
                    <li><a href=\"";
        // line 55
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_caregiver_step1");
        yield "\" class=\"hover:text-white transition\">Convertirse en cuidador</a></li>
                    <li><a href=\"";
        // line 56
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#como-funciona\" class=\"hover:text-white transition\">Cómo funciona</a></li>
                    <li><a href=\"";
        // line 57
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#nuestros-servicios\" class=\"hover:text-white transition\">Nuestros Servicios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Recursos</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"";
        // line 63
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#contacto\" class=\"hover:text-white transition\">Centro de ayuda</a></li>
                    <li><a href=\"";
        // line 64
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"hover:text-white transition\">Blog</a></li>
                    <li><a href=\"";
        // line 65
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#testimonios\" class=\"hover:text-white transition\">Testimonios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Legal</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"";
        // line 71
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms");
        yield "\" class=\"hover:text-white transition\">Términos y Condiciones</a></li>
                    <li><a href=\"";
        // line 72
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "#contacto\" class=\"hover:text-white transition\">Contacto</a></li>
                </ul>
            </div>
        </div>
        <div class=\"border-t border-gray-800 mt-8 pt-8 text-center text-gray-400\">
            <p>&copy; 2025 QueridoHijo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 41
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base_with_nav.html.twig";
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
        return array (  238 => 41,  217 => 72,  213 => 71,  204 => 65,  200 => 64,  196 => 63,  187 => 57,  183 => 56,  179 => 55,  175 => 54,  161 => 42,  159 => 41,  151 => 35,  144 => 31,  137 => 28,  135 => 27,  123 => 22,  116 => 21,  114 => 20,  112 => 19,  106 => 16,  102 => 15,  98 => 14,  94 => 13,  90 => 12,  84 => 9,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
<!-- Navigation -->
<nav class=\"bg-white shadow-sm sticky top-0 z-50\" role=\"navigation\" aria-label=\"Navegación principal\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"flex justify-between items-center h-16\">
            <div class=\"flex items-center\">
                <a href=\"{{ path('app_home') }}\" class=\"text-xl sm:text-2xl font-bold text-primary-600\" aria-label=\"QueridoHijo - Inicio\">👵 QueridoHijo</a>
            </div>
            <div class=\"hidden lg:flex space-x-6 xl:space-x-8\">
                <a href=\"{{ path('app_home') }}#como-funciona\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Cómo funciona</a>
                <a href=\"{{ path('app_home') }}#nuestros-servicios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestros Servicios</a>
                <a href=\"{{ path('app_home') }}#confianza\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestra garantía</a>
                <a href=\"{{ path('app_home') }}#testimonios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Testimonios</a>
                <a href=\"{{ path('app_blog_index') }}\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Blog</a>
            </div>
            <div class=\"flex items-center gap-2 sm:gap-4\">
                {% if app.user %}
                    {# Usuario autenticado #}
                    <span class=\"text-sm sm:text-base text-gray-700 hidden sm:inline\">{{ app.user.firstName }} {{ app.user.lastName }}</span>
                    <a href=\"{% if app.user.roles[0] == 'ROLE_FAMILY' %}{{ path('app_family_dashboard') }}{% else %}{{ path('app_caregiver_dashboard') }}{% endif %}\"
                       class=\"text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition font-medium\">
                        Dashboard
                    </a>
                {% else %}
                    {# Usuario no autenticado #}
                    <a href=\"{{ path('app_login') }}\" class=\"text-sm sm:text-base text-gray-700 hover:text-primary-600 transition font-medium\">
                        Iniciar sesión
                    </a>
                    <a href=\"{{ path('app_register_choice') }}\" class=\"hidden sm:inline-block text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition\">
                        Registrarse
                    </a>
                {% endif %}
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
{% block content %}{% endblock %}

<!-- Footer -->
<footer class=\"bg-gray-900 text-white py-12 mt-auto\" role=\"contentinfo\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"grid md:grid-cols-4 gap-8\">
            <div>
                <h3 class=\"text-xl font-bold mb-4\">👵 QueridoHijo</h3>
                <p class=\"text-gray-400\">La plataforma de confianza para el cuidado y atención de personas mayores.</p>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Plataforma</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"{{ path('app_register_family_step1') }}\" class=\"hover:text-white transition\">Encontrar un cuidador</a></li>
                    <li><a href=\"{{ path('app_register_caregiver_step1') }}\" class=\"hover:text-white transition\">Convertirse en cuidador</a></li>
                    <li><a href=\"{{ path('app_home') }}#como-funciona\" class=\"hover:text-white transition\">Cómo funciona</a></li>
                    <li><a href=\"{{ path('app_home') }}#nuestros-servicios\" class=\"hover:text-white transition\">Nuestros Servicios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Recursos</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"{{ path('app_home') }}#contacto\" class=\"hover:text-white transition\">Centro de ayuda</a></li>
                    <li><a href=\"{{ path('app_blog_index') }}\" class=\"hover:text-white transition\">Blog</a></li>
                    <li><a href=\"{{ path('app_home') }}#testimonios\" class=\"hover:text-white transition\">Testimonios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Legal</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"{{ path('app_terms') }}\" class=\"hover:text-white transition\">Términos y Condiciones</a></li>
                    <li><a href=\"{{ path('app_home') }}#contacto\" class=\"hover:text-white transition\">Contacto</a></li>
                </ul>
            </div>
        </div>
        <div class=\"border-t border-gray-800 mt-8 pt-8 text-center text-gray-400\">
            <p>&copy; 2025 QueridoHijo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
{% endblock %}
", "base_with_nav.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/base_with_nav.html.twig");
    }
}
