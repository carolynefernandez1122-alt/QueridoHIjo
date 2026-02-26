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

/* caregiver/certifications.html.twig */
class __TwigTemplate_6c6bbb39ae8e1849f5d9e23c7049db95 extends Template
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
            'content' => [$this, 'block_content'],
            'page_scripts' => [$this, 'block_page_scripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "caregiver/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/certifications.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/certifications.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">📄 Certificaciones</h1>
    <p class=\"text-gray-600 mt-1\">Gestiona tus certificados y documentos profesionales</p>
</div>

<!-- Certificaciones -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\" id=\"certifications-section\">
    <div class=\"flex items-center justify-between mb-6\">
        <h2 class=\"text-xl font-bold text-gray-900\">📜 Mis Certificaciones</h2>
        <button @click=\"showAddCertModal = true\" class=\"px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
            ➕ Añadir certificación
        </button>
    </div>
    <div class=\"space-y-4\">
        ";
        // line 18
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 18, $this->source); })()), "certifications", [], "any", false, false, false, 18)) > 0)) {
            // line 19
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 19, $this->source); })()), "certifications", [], "any", false, false, false, 19));
            foreach ($context['_seq'] as $context["_key"] => $context["cert"]) {
                // line 20
                yield "            <div class=\"flex items-center justify-between p-4 bg-purple-50 border border-purple-200 rounded-lg\">
                <div class=\"flex items-center gap-3\">
                    <span class=\"text-2xl\">🏆</span>
                    <span class=\"font-medium text-gray-900\">";
                // line 23
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cert"], "html", null, true);
                yield "</span>
                </div>
                <div class=\"flex items-center gap-2\">
                    <button @click=\"viewCertification('";
                // line 26
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cert"], "js"), "html", null, true);
                yield "')\" class=\"px-3 py-1.5 text-sm font-medium text-primary-600 bg-white border border-primary-300 rounded-lg hover:bg-primary-50\">
                        👁️ Ver
                    </button>
                    <button @click=\"removeCertification('";
                // line 29
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cert"], "js"), "html", null, true);
                yield "')\" class=\"px-3 py-1.5 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-50\">
                        🗑️ Eliminar
                    </button>
                </div>
            </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['cert'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 35
            yield "        ";
        } else {
            // line 36
            yield "            <div class=\"text-center py-12 text-gray-500\">
                <div class=\"text-6xl mb-4\">📜</div>
                <p class=\"text-lg font-medium mb-2\">No has añadido certificaciones todavía</p>
                <p class=\"text-sm mb-6\">Añade tus certificados para aumentar tu credibilidad profesional</p>
                <button @click=\"showAddCertModal = true\" class=\"px-6 py-3 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Añadir tu primera certificación
                </button>
            </div>
        ";
        }
        // line 45
        yield "    </div>
</div>

<!-- Info box -->
<div class=\"mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4\">
    <div class=\"flex gap-3\">
        <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
            <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
        </svg>
        <div class=\"flex-1\">
            <p class=\"text-sm text-blue-800 font-medium mb-1\">¿Qué certificaciones puedes añadir?</p>
            <ul class=\"text-sm text-blue-700 space-y-1\">
                <li>• Certificados de formación profesional (primeros auxilios, cuidados geriátricos, etc.)</li>
                <li>• Diplomas y títulos académicos relacionados con el cuidado</li>
                <li>• Certificaciones de cursos especializados (Alzheimer, movilidad reducida, etc.)</li>
                <li>• Otros documentos que respalden tu experiencia profesional</li>
            </ul>
        </div>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 67
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_scripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_scripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_scripts"));

        // line 68
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 68)->unwrap()->yield($context);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/certifications.html.twig";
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
        return array (  187 => 68,  174 => 67,  143 => 45,  132 => 36,  129 => 35,  117 => 29,  111 => 26,  105 => 23,  100 => 20,  95 => 19,  93 => 18,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block content %}
<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">📄 Certificaciones</h1>
    <p class=\"text-gray-600 mt-1\">Gestiona tus certificados y documentos profesionales</p>
</div>

<!-- Certificaciones -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\" id=\"certifications-section\">
    <div class=\"flex items-center justify-between mb-6\">
        <h2 class=\"text-xl font-bold text-gray-900\">📜 Mis Certificaciones</h2>
        <button @click=\"showAddCertModal = true\" class=\"px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
            ➕ Añadir certificación
        </button>
    </div>
    <div class=\"space-y-4\">
        {% if caregiver.certifications|length > 0 %}
            {% for cert in caregiver.certifications %}
            <div class=\"flex items-center justify-between p-4 bg-purple-50 border border-purple-200 rounded-lg\">
                <div class=\"flex items-center gap-3\">
                    <span class=\"text-2xl\">🏆</span>
                    <span class=\"font-medium text-gray-900\">{{ cert }}</span>
                </div>
                <div class=\"flex items-center gap-2\">
                    <button @click=\"viewCertification('{{ cert|e('js') }}')\" class=\"px-3 py-1.5 text-sm font-medium text-primary-600 bg-white border border-primary-300 rounded-lg hover:bg-primary-50\">
                        👁️ Ver
                    </button>
                    <button @click=\"removeCertification('{{ cert|e('js') }}')\" class=\"px-3 py-1.5 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-50\">
                        🗑️ Eliminar
                    </button>
                </div>
            </div>
            {% endfor %}
        {% else %}
            <div class=\"text-center py-12 text-gray-500\">
                <div class=\"text-6xl mb-4\">📜</div>
                <p class=\"text-lg font-medium mb-2\">No has añadido certificaciones todavía</p>
                <p class=\"text-sm mb-6\">Añade tus certificados para aumentar tu credibilidad profesional</p>
                <button @click=\"showAddCertModal = true\" class=\"px-6 py-3 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Añadir tu primera certificación
                </button>
            </div>
        {% endif %}
    </div>
</div>

<!-- Info box -->
<div class=\"mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4\">
    <div class=\"flex gap-3\">
        <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
            <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
        </svg>
        <div class=\"flex-1\">
            <p class=\"text-sm text-blue-800 font-medium mb-1\">¿Qué certificaciones puedes añadir?</p>
            <ul class=\"text-sm text-blue-700 space-y-1\">
                <li>• Certificados de formación profesional (primeros auxilios, cuidados geriátricos, etc.)</li>
                <li>• Diplomas y títulos académicos relacionados con el cuidado</li>
                <li>• Certificaciones de cursos especializados (Alzheimer, movilidad reducida, etc.)</li>
                <li>• Otros documentos que respalden tu experiencia profesional</li>
            </ul>
        </div>
    </div>
</div>
{% endblock %}

{% block page_scripts %}
{% include 'caregiver/_partials/dashboard_script.js.twig' %}
{% endblock %}
", "caregiver/certifications.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/certifications.html.twig");
    }
}
