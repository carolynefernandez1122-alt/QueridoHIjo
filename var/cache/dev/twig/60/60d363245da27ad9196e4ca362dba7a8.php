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

/* testimonial/form.html.twig */
class __TwigTemplate_774d9bebc0b905974e1776dfd8cb3acf extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "testimonial/form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "testimonial/form.html.twig"));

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

        yield "Dejar Testimonio - QueridoHijo";
        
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
        yield "<div class=\"min-h-screen bg-gray-50 py-8 sm:py-12\">
    <div class=\"max-w-3xl mx-auto px-4 sm:px-6 lg:px-8\">
        <!-- Back button -->
        <div class=\"mb-6\">
            <a href=\"";
        // line 10
        yield ((((isset($context["userType"]) || array_key_exists("userType", $context) ? $context["userType"] : (function () { throw new RuntimeError('Variable "userType" does not exist.', 10, $this->source); })()) == "family")) ? ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard")) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard")));
        yield "\" class=\"inline-flex items-center text-sm text-gray-600 hover:text-gray-900\">
                <svg class=\"w-4 h-4 mr-2\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M10 19l-7-7m0 0l7-7m-7 7h18\"/>
                </svg>
                Volver al dashboard
            </a>
        </div>

        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 sm:p-8\">
            <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900 mb-2\">Comparte tu experiencia</h1>
            <p class=\"text-gray-600 mb-6\">Tu testimonio puede ayudar a otras familias y cuidadores a confiar en QueridoHijo</p>

            ";
        // line 22
        if ((($tmp = (isset($context["hasTestimonial"]) || array_key_exists("hasTestimonial", $context) ? $context["hasTestimonial"] : (function () { throw new RuntimeError('Variable "hasTestimonial" does not exist.', 22, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 23
            yield "                <!-- Already submitted -->
                <div class=\"bg-green-50 border border-green-200 rounded-lg p-6 text-center\">
                    <div class=\"text-4xl mb-3\">✓</div>
                    <h2 class=\"text-xl font-semibold text-green-800 mb-2\">¡Gracias por tu testimonio!</h2>
                    <p class=\"text-green-700\">Ya has enviado un testimonio. Será publicado después de ser revisado.</p>
                </div>
            ";
        } elseif ((($tmp =  !        // line 29
(isset($context["canSubmit"]) || array_key_exists("canSubmit", $context) ? $context["canSubmit"] : (function () { throw new RuntimeError('Variable "canSubmit" does not exist.', 29, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "                <!-- Cannot submit yet -->
                <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center\">
                    <div class=\"text-4xl mb-3\">⏳</div>
                    <h2 class=\"text-xl font-semibold text-yellow-800 mb-2\">Aún no puedes dejar un testimonio</h2>
                    <p class=\"text-yellow-700\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["reason"]) || array_key_exists("reason", $context) ? $context["reason"] : (function () { throw new RuntimeError('Variable "reason" does not exist.', 34, $this->source); })()), "html", null, true);
            yield "</p>
                </div>
            ";
        } else {
            // line 37
            yield "                <!-- Form -->
                <div x-data=\"testimonialForm()\">
                    <!-- Examples section -->
                    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
                        <h3 class=\"font-semibold text-blue-900 mb-2\">💡 Ejemplo de testimonios:</h3>
                        <ul class=\"space-y-2 text-sm text-blue-800\">
                            ";
            // line 43
            if (((isset($context["userType"]) || array_key_exists("userType", $context) ? $context["userType"] : (function () { throw new RuntimeError('Variable "userType" does not exist.', 43, $this->source); })()) == "family")) {
                // line 44
                yield "                                <li>\"QueridoHijo nos ayudó a encontrar a María, quien ahora cuida a mi madre con muchísimo cariño. Estamos muy tranquilos.\"</li>
                                <li>\"Gracias a QueridoHijo encontramos a alguien de confianza rápidamente. El proceso fue muy sencillo y transparente.\"</li>
                            ";
            } else {
                // line 47
                yield "                                <li>\"QueridoHijo me permitió conectar con familias maravillosas. Me siento valorado como profesional.\"</li>
                                <li>\"La plataforma es muy fácil de usar y me ha ayudado a encontrar trabajo estable. Muy recomendable.\"</li>
                            ";
            }
            // line 50
            yield "                        </ul>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent=\"submitTestimonial\" class=\"space-y-6\">
                        <!-- Name display -->
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">Tu nombre (como aparecerá)</label>
                            <input type=\"text\" readonly
                                   value=\"";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 59, $this->source); })()), "firstName", [], "any", false, false, false, 59), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 59, $this->source); })()), "lastName", [], "any", false, false, false, 59), 0, 1), "html", null, true);
            yield ".\"
                                   class=\"w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed\">
                            <p class=\"text-xs text-gray-500 mt-1\">Por privacidad, solo se mostrará la inicial de tu apellido</p>
                        </div>

                        <!-- City -->
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">Ciudad</label>
                            <input type=\"text\" readonly
                                   value=\"";
            // line 68
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "city", [], "any", true, true, false, 68) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 68, $this->source); })()), "city", [], "any", false, false, false, 68)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 68, $this->source); })()), "city", [], "any", false, false, false, 68), "html", null, true)) : ("Madrid"));
            yield "\"
                                   class=\"w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed\">
                        </div>

                        <!-- Testimonial content -->
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">
                                Tu experiencia con QueridoHijo
                                <span class=\"text-red-500\">*</span>
                            </label>
                            <textarea x-model=\"content\"
                                      @input=\"updateCharCount\"
                                      rows=\"5\"
                                      maxlength=\"500\"
                                      placeholder=\"Comparte tu experiencia con QueridoHijo. ¿Cómo te ha ayudado la plataforma?\"
                                      class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent\"
                                      :class=\"{ 'border-red-500': errors.content }\"></textarea>
                            <div class=\"flex justify-between items-center mt-1\">
                                <p x-show=\"errors.content\" class=\"text-sm text-red-600\" x-text=\"errors.content\"></p>
                                <p class=\"text-xs text-gray-500 ml-auto\" x-text=\"`\${charCount}/500 caracteres`\"></p>
                            </div>
                            <p class=\"text-xs text-gray-500 mt-1\">Mínimo 20 caracteres</p>
                        </div>

                        <!-- Privacy notice -->
                        <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-4\">
                            <h4 class=\"font-semibold text-gray-900 mb-2\">📋 Antes de enviar:</h4>
                            <ul class=\"space-y-1 text-sm text-gray-700\">
                                <li>✓ Tu testimonio será revisado antes de publicarse</li>
                                <li>✓ Aparecerá en la página principal de QueridoHijo</li>
                                <li>✓ Solo se mostrará tu nombre (inicial del apellido) y ciudad</li>
                                <li>✓ Puedes enviar solo un testimonio</li>
                            </ul>
                        </div>

                        <!-- Error message -->
                        <div x-show=\"errorMessage\" x-transition
                             class=\"bg-red-50 border border-red-200 rounded-lg p-4 text-red-700\">
                            <span x-text=\"errorMessage\"></span>
                        </div>

                        <!-- Success message -->
                        <div x-show=\"successMessage\" x-transition
                             class=\"bg-green-50 border border-green-200 rounded-lg p-4 text-green-700\">
                            <span x-text=\"successMessage\"></span>
                        </div>

                        <!-- Submit button -->
                        <div class=\"flex gap-4\">
                            <button type=\"submit\"
                                    :disabled=\"loading\"
                                    class=\"flex-1 bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                                <span x-show=\"!loading\">Enviar testimonio</span>
                                <span x-show=\"loading\">Enviando...</span>
                            </button>
                        </div>
                    </form>
                </div>
            ";
        }
        // line 127
        yield "        </div>
    </div>
</div>

<script>
function testimonialForm() {
    return {
        content: '',
        charCount: 0,
        loading: false,
        errors: {},
        errorMessage: '',
        successMessage: '',

        updateCharCount() {
            this.charCount = this.content.length;
            if (this.errors.content) {
                this.errors.content = '';
            }
        },

        async submitTestimonial() {
            // Reset
            this.errors = {};
            this.errorMessage = '';
            this.successMessage = '';

            // Validate
            if (this.content.trim().length < 20) {
                this.errors.content = 'El testimonio debe tener al menos 20 caracteres';
                return;
            }

            if (this.content.length > 500) {
                this.errors.content = 'El testimonio no puede exceder 500 caracteres';
                return;
            }

            this.loading = true;

            try {
                const response = await fetch('";
        // line 168
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("api_testimonial_submit");
        yield "', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        content: this.content
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    this.successMessage = data.message;
                    this.content = '';
                    this.charCount = 0;

                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = '";
        // line 187
        yield ((((isset($context["userType"]) || array_key_exists("userType", $context) ? $context["userType"] : (function () { throw new RuntimeError('Variable "userType" does not exist.', 187, $this->source); })()) == "family")) ? ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard")) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard")));
        yield "';
                    }, 2000);
                } else {
                    this.errorMessage = data.error || 'Error al enviar el testimonio';
                }
            } catch (error) {
                console.error('Error:', error);
                this.errorMessage = 'Error de conexión. Por favor, inténtalo de nuevo.';
            } finally {
                this.loading = false;
            }
        }
    };
}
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
        return "testimonial/form.html.twig";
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
        return array (  317 => 187,  295 => 168,  252 => 127,  190 => 68,  176 => 59,  165 => 50,  160 => 47,  155 => 44,  153 => 43,  145 => 37,  139 => 34,  133 => 30,  131 => 29,  123 => 23,  121 => 22,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Dejar Testimonio - QueridoHijo{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gray-50 py-8 sm:py-12\">
    <div class=\"max-w-3xl mx-auto px-4 sm:px-6 lg:px-8\">
        <!-- Back button -->
        <div class=\"mb-6\">
            <a href=\"{{ userType == 'family' ? path('app_family_dashboard') : path('app_caregiver_dashboard') }}\" class=\"inline-flex items-center text-sm text-gray-600 hover:text-gray-900\">
                <svg class=\"w-4 h-4 mr-2\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M10 19l-7-7m0 0l7-7m-7 7h18\"/>
                </svg>
                Volver al dashboard
            </a>
        </div>

        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 sm:p-8\">
            <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900 mb-2\">Comparte tu experiencia</h1>
            <p class=\"text-gray-600 mb-6\">Tu testimonio puede ayudar a otras familias y cuidadores a confiar en QueridoHijo</p>

            {% if hasTestimonial %}
                <!-- Already submitted -->
                <div class=\"bg-green-50 border border-green-200 rounded-lg p-6 text-center\">
                    <div class=\"text-4xl mb-3\">✓</div>
                    <h2 class=\"text-xl font-semibold text-green-800 mb-2\">¡Gracias por tu testimonio!</h2>
                    <p class=\"text-green-700\">Ya has enviado un testimonio. Será publicado después de ser revisado.</p>
                </div>
            {% elseif not canSubmit %}
                <!-- Cannot submit yet -->
                <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center\">
                    <div class=\"text-4xl mb-3\">⏳</div>
                    <h2 class=\"text-xl font-semibold text-yellow-800 mb-2\">Aún no puedes dejar un testimonio</h2>
                    <p class=\"text-yellow-700\">{{ reason }}</p>
                </div>
            {% else %}
                <!-- Form -->
                <div x-data=\"testimonialForm()\">
                    <!-- Examples section -->
                    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
                        <h3 class=\"font-semibold text-blue-900 mb-2\">💡 Ejemplo de testimonios:</h3>
                        <ul class=\"space-y-2 text-sm text-blue-800\">
                            {% if userType == 'family' %}
                                <li>\"QueridoHijo nos ayudó a encontrar a María, quien ahora cuida a mi madre con muchísimo cariño. Estamos muy tranquilos.\"</li>
                                <li>\"Gracias a QueridoHijo encontramos a alguien de confianza rápidamente. El proceso fue muy sencillo y transparente.\"</li>
                            {% else %}
                                <li>\"QueridoHijo me permitió conectar con familias maravillosas. Me siento valorado como profesional.\"</li>
                                <li>\"La plataforma es muy fácil de usar y me ha ayudado a encontrar trabajo estable. Muy recomendable.\"</li>
                            {% endif %}
                        </ul>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent=\"submitTestimonial\" class=\"space-y-6\">
                        <!-- Name display -->
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">Tu nombre (como aparecerá)</label>
                            <input type=\"text\" readonly
                                   value=\"{{ user.firstName }} {{ user.lastName|slice(0, 1) }}.\"
                                   class=\"w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed\">
                            <p class=\"text-xs text-gray-500 mt-1\">Por privacidad, solo se mostrará la inicial de tu apellido</p>
                        </div>

                        <!-- City -->
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">Ciudad</label>
                            <input type=\"text\" readonly
                                   value=\"{{ user.city ?? 'Madrid' }}\"
                                   class=\"w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed\">
                        </div>

                        <!-- Testimonial content -->
                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">
                                Tu experiencia con QueridoHijo
                                <span class=\"text-red-500\">*</span>
                            </label>
                            <textarea x-model=\"content\"
                                      @input=\"updateCharCount\"
                                      rows=\"5\"
                                      maxlength=\"500\"
                                      placeholder=\"Comparte tu experiencia con QueridoHijo. ¿Cómo te ha ayudado la plataforma?\"
                                      class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent\"
                                      :class=\"{ 'border-red-500': errors.content }\"></textarea>
                            <div class=\"flex justify-between items-center mt-1\">
                                <p x-show=\"errors.content\" class=\"text-sm text-red-600\" x-text=\"errors.content\"></p>
                                <p class=\"text-xs text-gray-500 ml-auto\" x-text=\"`\${charCount}/500 caracteres`\"></p>
                            </div>
                            <p class=\"text-xs text-gray-500 mt-1\">Mínimo 20 caracteres</p>
                        </div>

                        <!-- Privacy notice -->
                        <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-4\">
                            <h4 class=\"font-semibold text-gray-900 mb-2\">📋 Antes de enviar:</h4>
                            <ul class=\"space-y-1 text-sm text-gray-700\">
                                <li>✓ Tu testimonio será revisado antes de publicarse</li>
                                <li>✓ Aparecerá en la página principal de QueridoHijo</li>
                                <li>✓ Solo se mostrará tu nombre (inicial del apellido) y ciudad</li>
                                <li>✓ Puedes enviar solo un testimonio</li>
                            </ul>
                        </div>

                        <!-- Error message -->
                        <div x-show=\"errorMessage\" x-transition
                             class=\"bg-red-50 border border-red-200 rounded-lg p-4 text-red-700\">
                            <span x-text=\"errorMessage\"></span>
                        </div>

                        <!-- Success message -->
                        <div x-show=\"successMessage\" x-transition
                             class=\"bg-green-50 border border-green-200 rounded-lg p-4 text-green-700\">
                            <span x-text=\"successMessage\"></span>
                        </div>

                        <!-- Submit button -->
                        <div class=\"flex gap-4\">
                            <button type=\"submit\"
                                    :disabled=\"loading\"
                                    class=\"flex-1 bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                                <span x-show=\"!loading\">Enviar testimonio</span>
                                <span x-show=\"loading\">Enviando...</span>
                            </button>
                        </div>
                    </form>
                </div>
            {% endif %}
        </div>
    </div>
</div>

<script>
function testimonialForm() {
    return {
        content: '',
        charCount: 0,
        loading: false,
        errors: {},
        errorMessage: '',
        successMessage: '',

        updateCharCount() {
            this.charCount = this.content.length;
            if (this.errors.content) {
                this.errors.content = '';
            }
        },

        async submitTestimonial() {
            // Reset
            this.errors = {};
            this.errorMessage = '';
            this.successMessage = '';

            // Validate
            if (this.content.trim().length < 20) {
                this.errors.content = 'El testimonio debe tener al menos 20 caracteres';
                return;
            }

            if (this.content.length > 500) {
                this.errors.content = 'El testimonio no puede exceder 500 caracteres';
                return;
            }

            this.loading = true;

            try {
                const response = await fetch('{{ path('api_testimonial_submit') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        content: this.content
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    this.successMessage = data.message;
                    this.content = '';
                    this.charCount = 0;

                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = '{{ userType == \"family\" ? path(\"app_family_dashboard\") : path(\"app_caregiver_dashboard\") }}';
                    }, 2000);
                } else {
                    this.errorMessage = data.error || 'Error al enviar el testimonio';
                }
            } catch (error) {
                console.error('Error:', error);
                this.errorMessage = 'Error de conexión. Por favor, inténtalo de nuevo.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
{% endblock %}
", "testimonial/form.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/testimonial/form.html.twig");
    }
}
