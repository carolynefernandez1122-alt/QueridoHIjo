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

/* security/reset_password.html.twig */
class __TwigTemplate_3c991eff46ab8cd73b70e496735fbd75 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/reset_password.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/reset_password.html.twig"));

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

        yield "Restablecer contraseña - QueridoHijo";
        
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
            <h1 class=\"mt-6 text-3xl font-bold text-gray-900\">Crear nueva contraseña</h1>
            <p class=\"mt-2 text-gray-600\">Introduce tu nueva contraseña</p>
        </div>

        <!-- Form Card -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "flashes", ["error"], "method", false, false, false, 17));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 18
            yield "                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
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
            <form method=\"post\">
                <div class=\"space-y-6\">
                    <div class=\"relative\" x-data=\"{ showPassword: false }\">
                        <label for=\"password\" class=\"block text-sm font-medium text-gray-700 mb-2\">Nueva contraseña</label>
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               name=\"password\"
                               id=\"password\"
                               class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent pr-10\"
                               placeholder=\"Mínimo 6 caracteres\"
                               minlength=\"6\"
                               required
                               autofocus>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center pt-6 text-gray-400 hover:text-gray-600\">
                            <svg x-show=\"!showPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\" />
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\" />
                            </svg>
                            <svg x-show=\"showPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.01 0 2.01.117 2.98.34M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c-1.274 4.057-5.064 7-9.542 7-1.01 0-2.01-.117-2.98-.34m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7z\" />
                            </svg>
                        </button>
                    </div>

                    <div class=\"relative\" x-data=\"{ showConfirmPassword: false }\">
                        <label for=\"confirm_password\" class=\"block text-sm font-medium text-gray-700 mb-2\">Confirmar nueva contraseña</label>
                        <input :type=\"showConfirmPassword ? 'text' : 'password'\"
                               name=\"confirm_password\"
                               id=\"confirm_password\"
                               class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent pr-10\"
                               placeholder=\"Repite la contraseña\"
                               minlength=\"6\"
                               required>
                        <button type=\"button\" @click=\"showConfirmPassword = !showConfirmPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center pt-6 text-gray-400 hover:text-gray-600\">
                            <svg x-show=\"!showConfirmPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\" />
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\" />
                            </svg>
                            <svg x-show=\"showConfirmPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.01 0 2.01.117 2.98.34M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c-1.274 4.057-5.064 7-9.542 7-1.01 0-2.01-.117-2.98-.34m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7z\" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Password strength indicator -->
                <div class=\"mt-4\" x-data=\"{
                    password: '',
                    getStrength() {
                        const len = this.password.length;
                        if (len < 6) return { label: 'Muy débil', color: 'bg-red-500', width: '25%' };
                        if (len < 8) return { label: 'Débil', color: 'bg-orange-500', width: '50%' };
                        if (len < 12) return { label: 'Buena', color: 'bg-yellow-500', width: '75%' };
                        return { label: 'Fuerte', color: 'bg-green-500', width: '100%' };
                    }
                }\">
                    <div class=\"h-2 bg-gray-200 rounded-full overflow-hidden\">
                        <div :class=\"getStrength().color\"
                             :style=\"'width: ' + getStrength().width\"
                             class=\"h-full transition-all duration-300\"
                             x-init=\"\$watch('\$el.parentElement.parentElement.querySelector(\\'#password\\').value', val => password = val)\"></div>
                    </div>
                    <p class=\"text-xs text-gray-600 mt-1\" x-text=\"password.length > 0 ? 'Seguridad: ' + getStrength().label : ''\"></p>
                </div>

                <button type=\"submit\" class=\"w-full mt-6 py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none\">
                    Restablecer contraseña
                </button>
            </form>

            <div class=\"mt-6 text-center\">
                <a href=\"";
        // line 93
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"text-sm text-primary-600 hover:text-primary-700\">
                    ← Volver al inicio de sesión
                </a>
            </div>
        </div>

        <!-- Security info -->
        <div class=\"mt-6 bg-white rounded-xl shadow-sm p-6\">
            <h3 class=\"text-sm font-semibold text-gray-900 mb-3 flex items-center\">
                <svg class=\"w-5 h-5 mr-2 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z\" />
                </svg>
                Recomendaciones de seguridad
            </h3>
            <ul class=\"text-sm text-gray-600 space-y-1 list-disc list-inside\">
                <li>Usa al menos 8 caracteres</li>
                <li>Combina letras, números y símbolos</li>
                <li>No uses información personal obvia</li>
                <li>No reutilices contraseñas de otras cuentas</li>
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
        return "security/reset_password.html.twig";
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
        return array (  205 => 93,  132 => 22,  123 => 19,  120 => 18,  116 => 17,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Restablecer contraseña - QueridoHijo{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full\">
        <!-- Header -->
        <div class=\"text-center mb-8\">
            <a href=\"{{ path('app_home') }}\" class=\"text-3xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-3xl font-bold text-gray-900\">Crear nueva contraseña</h1>
            <p class=\"mt-2 text-gray-600\">Introduce tu nueva contraseña</p>
        </div>

        <!-- Form Card -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            {% for message in app.flashes('error') %}
                <div class=\"mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    {{ message }}
                </div>
            {% endfor %}

            <form method=\"post\">
                <div class=\"space-y-6\">
                    <div class=\"relative\" x-data=\"{ showPassword: false }\">
                        <label for=\"password\" class=\"block text-sm font-medium text-gray-700 mb-2\">Nueva contraseña</label>
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               name=\"password\"
                               id=\"password\"
                               class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent pr-10\"
                               placeholder=\"Mínimo 6 caracteres\"
                               minlength=\"6\"
                               required
                               autofocus>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center pt-6 text-gray-400 hover:text-gray-600\">
                            <svg x-show=\"!showPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\" />
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\" />
                            </svg>
                            <svg x-show=\"showPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.01 0 2.01.117 2.98.34M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c-1.274 4.057-5.064 7-9.542 7-1.01 0-2.01-.117-2.98-.34m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7z\" />
                            </svg>
                        </button>
                    </div>

                    <div class=\"relative\" x-data=\"{ showConfirmPassword: false }\">
                        <label for=\"confirm_password\" class=\"block text-sm font-medium text-gray-700 mb-2\">Confirmar nueva contraseña</label>
                        <input :type=\"showConfirmPassword ? 'text' : 'password'\"
                               name=\"confirm_password\"
                               id=\"confirm_password\"
                               class=\"w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent pr-10\"
                               placeholder=\"Repite la contraseña\"
                               minlength=\"6\"
                               required>
                        <button type=\"button\" @click=\"showConfirmPassword = !showConfirmPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center pt-6 text-gray-400 hover:text-gray-600\">
                            <svg x-show=\"!showConfirmPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\" />
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\" />
                            </svg>
                            <svg x-show=\"showConfirmPassword\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.01 0 2.01.117 2.98.34M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c-1.274 4.057-5.064 7-9.542 7-1.01 0-2.01-.117-2.98-.34m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7z\" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Password strength indicator -->
                <div class=\"mt-4\" x-data=\"{
                    password: '',
                    getStrength() {
                        const len = this.password.length;
                        if (len < 6) return { label: 'Muy débil', color: 'bg-red-500', width: '25%' };
                        if (len < 8) return { label: 'Débil', color: 'bg-orange-500', width: '50%' };
                        if (len < 12) return { label: 'Buena', color: 'bg-yellow-500', width: '75%' };
                        return { label: 'Fuerte', color: 'bg-green-500', width: '100%' };
                    }
                }\">
                    <div class=\"h-2 bg-gray-200 rounded-full overflow-hidden\">
                        <div :class=\"getStrength().color\"
                             :style=\"'width: ' + getStrength().width\"
                             class=\"h-full transition-all duration-300\"
                             x-init=\"\$watch('\$el.parentElement.parentElement.querySelector(\\'#password\\').value', val => password = val)\"></div>
                    </div>
                    <p class=\"text-xs text-gray-600 mt-1\" x-text=\"password.length > 0 ? 'Seguridad: ' + getStrength().label : ''\"></p>
                </div>

                <button type=\"submit\" class=\"w-full mt-6 py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none\">
                    Restablecer contraseña
                </button>
            </form>

            <div class=\"mt-6 text-center\">
                <a href=\"{{ path('app_login') }}\" class=\"text-sm text-primary-600 hover:text-primary-700\">
                    ← Volver al inicio de sesión
                </a>
            </div>
        </div>

        <!-- Security info -->
        <div class=\"mt-6 bg-white rounded-xl shadow-sm p-6\">
            <h3 class=\"text-sm font-semibold text-gray-900 mb-3 flex items-center\">
                <svg class=\"w-5 h-5 mr-2 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z\" />
                </svg>
                Recomendaciones de seguridad
            </h3>
            <ul class=\"text-sm text-gray-600 space-y-1 list-disc list-inside\">
                <li>Usa al menos 8 caracteres</li>
                <li>Combina letras, números y símbolos</li>
                <li>No uses información personal obvia</li>
                <li>No reutilices contraseñas de otras cuentas</li>
            </ul>
        </div>
    </div>
</div>
{% endblock %}
", "security/reset_password.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/security/reset_password.html.twig");
    }
}
