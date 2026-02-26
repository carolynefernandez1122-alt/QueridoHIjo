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

/* family/services.html.twig */
class __TwigTemplate_dfd9353cd2f185bbea53550a08703257 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "family/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/services.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/services.html.twig"));

        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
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

        yield "Servicios Deseados - Familia";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div x-data=\"familyServices()\">
    <!-- Page Title -->
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">🩺 Servicios Deseados</h1>
        <p class=\"text-gray-600 mt-1\">Selecciona los servicios que necesitas</p>
    </div>

    <!-- Services Selection Card -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <h2 class=\"text-xl font-bold text-gray-900 mb-2\">Servicios disponibles</h2>
        <p class=\"text-sm text-gray-600 mb-6\">Puedes seleccionar varios servicios</p>

        <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
            ";
        // line 19
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["availableServices"]) || array_key_exists("availableServices", $context) ? $context["availableServices"] : (function () { throw new RuntimeError('Variable "availableServices" does not exist.', 19, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
            // line 20
            yield "            <label class=\"flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all\"
                   :class=\"desiredServices.includes('";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "') ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300'\">
                <input type=\"checkbox\"
                       value=\"";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "\"
                       x-model=\"desiredServices\"
                       @change=\"saveDesiredServices()\"
                       class=\"w-5 h-5 text-primary-600 rounded focus:ring-primary-500\">
                <span class=\"ml-3 text-gray-900 font-medium\">";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "</span>
            </label>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['service'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "        </div>
    </div>

    <div class=\"mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800 font-medium mb-1\">¿Cómo funciona?</p>
                <ul class=\"text-sm text-blue-700 space-y-1\">
                    <li>• Los servicios se guardan automáticamente al seleccionarlos</li>
                    <li>• Te mostraremos cuidadores que ofrezcan estos servicios</li>
                    <li>• Puedes modificarlos en cualquier momento</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function familyServices() {
        return {
            desiredServices: [],

            init() {
                // Map old service keys to new labels
                const serviceMapping = {
                    'autonomy_help': 'Ayuda a la autonomía',
                    'daily_life_help': 'Ayuda en la vida diaria',
                    'companionship': 'Compañía y vida social',
                    'night_presence': 'Presencia nocturna',
                    'post_hospital': 'Apoyo post-hospitalización'
                };

                // Get valid services from config
                const validServices = ";
        // line 66
        yield json_encode((isset($context["availableServices"]) || array_key_exists("availableServices", $context) ? $context["availableServices"] : (function () { throw new RuntimeError('Variable "availableServices" does not exist.', 66, $this->source); })()));
        yield ";

                const rawServices = ";
        // line 68
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 68, $this->source); })()), "desiredServices", [], "any", false, false, false, 68));
        yield " || [];
                this.desiredServices = rawServices.map(service => {
                    return serviceMapping[service] || service;
                }).filter(service => {
                    // Only keep valid services from config
                    return validServices.includes(service);
                });
            },

            async saveDesiredServices() {
                try {
                    const response = await fetch('/api/family/desired-services', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ desiredServices: this.desiredServices })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: { message: errorData.error || 'Hubo un error al guardar los servicios', type: 'error' }
                        }));
                        return;
                    }

                    const result = await response.json();
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Servicios guardados correctamente', type: 'success' }
                    }));

                } catch (error) {
                    console.error('Error saving desired services:', error);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Hubo un error al guardar los servicios', type: 'error' }
                    }));
                }
            }
        }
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
        return "family/services.html.twig";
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
        return array (  186 => 68,  181 => 66,  143 => 30,  134 => 27,  127 => 23,  122 => 21,  119 => 20,  115 => 19,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% block title %}Servicios Deseados - Familia{% endblock %}

{% block content %}
<div x-data=\"familyServices()\">
    <!-- Page Title -->
    <div class=\"mb-6\">
        <h1 class=\"text-3xl font-bold text-gray-900\">🩺 Servicios Deseados</h1>
        <p class=\"text-gray-600 mt-1\">Selecciona los servicios que necesitas</p>
    </div>

    <!-- Services Selection Card -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <h2 class=\"text-xl font-bold text-gray-900 mb-2\">Servicios disponibles</h2>
        <p class=\"text-sm text-gray-600 mb-6\">Puedes seleccionar varios servicios</p>

        <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
            {% for service in availableServices %}
            <label class=\"flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all\"
                   :class=\"desiredServices.includes('{{ service }}') ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300'\">
                <input type=\"checkbox\"
                       value=\"{{ service }}\"
                       x-model=\"desiredServices\"
                       @change=\"saveDesiredServices()\"
                       class=\"w-5 h-5 text-primary-600 rounded focus:ring-primary-500\">
                <span class=\"ml-3 text-gray-900 font-medium\">{{ service }}</span>
            </label>
            {% endfor %}
        </div>
    </div>

    <div class=\"mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800 font-medium mb-1\">¿Cómo funciona?</p>
                <ul class=\"text-sm text-blue-700 space-y-1\">
                    <li>• Los servicios se guardan automáticamente al seleccionarlos</li>
                    <li>• Te mostraremos cuidadores que ofrezcan estos servicios</li>
                    <li>• Puedes modificarlos en cualquier momento</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function familyServices() {
        return {
            desiredServices: [],

            init() {
                // Map old service keys to new labels
                const serviceMapping = {
                    'autonomy_help': 'Ayuda a la autonomía',
                    'daily_life_help': 'Ayuda en la vida diaria',
                    'companionship': 'Compañía y vida social',
                    'night_presence': 'Presencia nocturna',
                    'post_hospital': 'Apoyo post-hospitalización'
                };

                // Get valid services from config
                const validServices = {{ availableServices|json_encode|raw }};

                const rawServices = {{ family.desiredServices|json_encode|raw }} || [];
                this.desiredServices = rawServices.map(service => {
                    return serviceMapping[service] || service;
                }).filter(service => {
                    // Only keep valid services from config
                    return validServices.includes(service);
                });
            },

            async saveDesiredServices() {
                try {
                    const response = await fetch('/api/family/desired-services', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ desiredServices: this.desiredServices })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: { message: errorData.error || 'Hubo un error al guardar los servicios', type: 'error' }
                        }));
                        return;
                    }

                    const result = await response.json();
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Servicios guardados correctamente', type: 'success' }
                    }));

                } catch (error) {
                    console.error('Error saving desired services:', error);
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: 'Hubo un error al guardar los servicios', type: 'error' }
                    }));
                }
            }
        }
    }
</script>
{% endblock %}
", "family/services.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/services.html.twig");
    }
}
