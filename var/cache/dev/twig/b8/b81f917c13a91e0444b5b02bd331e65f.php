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

/* registration/choice.html.twig */
class __TwigTemplate_44eabbcdf6a7c09f7761669b21dafead extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/choice.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/choice.html.twig"));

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

        yield "Crear una cuenta - QueridoHijo";
        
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
        yield "<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-4xl mx-auto\">
        <div class=\"text-center mb-12\">
            <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-2xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-4xl font-bold text-gray-900\">Crea tu cuenta</h1>
            <p class=\"mt-2 text-lg text-gray-600\">Elige el tipo de cuenta que te corresponde</p>
        </div>

        <div class=\"grid md:grid-cols-2 gap-8\">
            <!-- Compte Famille -->
            <div class=\"bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-1\">
                <div class=\"text-center mb-6\">
                    <div class=\"inline-block p-4 bg-primary-100 rounded-full mb-4\">
                        <svg class=\"w-12 h-12 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"></path>
                        </svg>
                    </div>
                    <h2 class=\"text-2xl font-bold text-gray-900 mb-2\">Busco un cuidador</h2>
                    <p class=\"text-gray-600\">Para mi ser querido mayor</p>
                </div>

                <ul class=\"space-y-3 mb-8\">
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Accede a perfiles de cuidadores verificados</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Reserva servicios en pocos clics</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Recibe noticias regulares</span>
                    </li>
                </ul>

                <a href=\"";
        // line 48
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_family_step1");
        yield "\" class=\"block w-full bg-primary-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition\">
                    Crear cuenta familiar
                </a>
            </div>

            <!-- Compte Soignant -->
            <div class=\"bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-1\">
                <div class=\"text-center mb-6\">
                    <div class=\"inline-block p-4 bg-primary-100 rounded-full mb-4\">
                        <svg class=\"w-12 h-12 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z\"></path>
                        </svg>
                    </div>
                    <h2 class=\"text-2xl font-bold text-gray-900 mb-2\">Soy cuidador</h2>
                    <p class=\"text-gray-600\">Ofrezco mis servicios</p>
                </div>

                <ul class=\"space-y-3 mb-8\">
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Crea tu perfil profesional</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Recibe solicitudes de familias</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Gestiona tus servicios fácilmente</span>
                    </li>
                </ul>

                <a href=\"";
        // line 86
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_caregiver_step1");
        yield "\" class=\"block w-full bg-primary-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition\">
                    Crear cuenta de cuidador
                </a>
            </div>
        </div>

        <p class=\"text-center mt-8 text-gray-600\">
            ¿Ya tienes una cuenta?
            <a href=\"";
        // line 94
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"text-primary-600 hover:text-primary-700 font-semibold\">Inicia sesión</a>
        </p>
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
        return "registration/choice.html.twig";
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
        return array (  199 => 94,  188 => 86,  147 => 48,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Crear una cuenta - QueridoHijo{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-4xl mx-auto\">
        <div class=\"text-center mb-12\">
            <a href=\"{{ path('app_home') }}\" class=\"text-2xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-4xl font-bold text-gray-900\">Crea tu cuenta</h1>
            <p class=\"mt-2 text-lg text-gray-600\">Elige el tipo de cuenta que te corresponde</p>
        </div>

        <div class=\"grid md:grid-cols-2 gap-8\">
            <!-- Compte Famille -->
            <div class=\"bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-1\">
                <div class=\"text-center mb-6\">
                    <div class=\"inline-block p-4 bg-primary-100 rounded-full mb-4\">
                        <svg class=\"w-12 h-12 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"></path>
                        </svg>
                    </div>
                    <h2 class=\"text-2xl font-bold text-gray-900 mb-2\">Busco un cuidador</h2>
                    <p class=\"text-gray-600\">Para mi ser querido mayor</p>
                </div>

                <ul class=\"space-y-3 mb-8\">
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Accede a perfiles de cuidadores verificados</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Reserva servicios en pocos clics</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Recibe noticias regulares</span>
                    </li>
                </ul>

                <a href=\"{{ path('app_register_family_step1') }}\" class=\"block w-full bg-primary-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition\">
                    Crear cuenta familiar
                </a>
            </div>

            <!-- Compte Soignant -->
            <div class=\"bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition transform hover:-translate-y-1\">
                <div class=\"text-center mb-6\">
                    <div class=\"inline-block p-4 bg-primary-100 rounded-full mb-4\">
                        <svg class=\"w-12 h-12 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z\"></path>
                        </svg>
                    </div>
                    <h2 class=\"text-2xl font-bold text-gray-900 mb-2\">Soy cuidador</h2>
                    <p class=\"text-gray-600\">Ofrezco mis servicios</p>
                </div>

                <ul class=\"space-y-3 mb-8\">
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Crea tu perfil profesional</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Recibe solicitudes de familias</span>
                    </li>
                    <li class=\"flex items-start\">
                        <svg class=\"w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"></path>
                        </svg>
                        <span class=\"text-gray-700\">Gestiona tus servicios fácilmente</span>
                    </li>
                </ul>

                <a href=\"{{ path('app_register_caregiver_step1') }}\" class=\"block w-full bg-primary-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition\">
                    Crear cuenta de cuidador
                </a>
            </div>
        </div>

        <p class=\"text-center mt-8 text-gray-600\">
            ¿Ya tienes una cuenta?
            <a href=\"{{ path('app_login') }}\" class=\"text-primary-600 hover:text-primary-700 font-semibold\">Inicia sesión</a>
        </p>
    </div>
</div>
{% endblock %}
", "registration/choice.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/registration/choice.html.twig");
    }
}
