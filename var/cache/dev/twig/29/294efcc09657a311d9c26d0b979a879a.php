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

/* admin/testimonials/list.html.twig */
class __TwigTemplate_d31bfa936f7c3b5f70e9e978ee988656 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/testimonials/list.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/testimonials/list.html.twig"));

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

        yield "Administrar Testimonios - Admin";
        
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
        yield "<div class=\"min-h-screen bg-gray-50 py-8\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <!-- Header -->
        <div class=\"mb-8\">
            <h1 class=\"text-3xl font-bold text-gray-900\">Administrar Testimonios</h1>
            <p class=\"text-gray-600 mt-2\">Revisa, aprueba o rechaza los testimonios de usuarios</p>
        </div>

        <!-- Stats -->
        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4 mb-8\">
            ";
        // line 16
        $context["pendingCount"] = Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, (isset($context["testimonials"]) || array_key_exists("testimonials", $context) ? $context["testimonials"] : (function () { throw new RuntimeError('Variable "testimonials" does not exist.', 16, $this->source); })()), function ($__t__) use ($context, $macros) { $context["t"] = $__t__; return  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["t"]) || array_key_exists("t", $context) ? $context["t"] : (function () { throw new RuntimeError('Variable "t" does not exist.', 16, $this->source); })()), "isPublished", [], "any", false, false, false, 16); }));
        // line 17
        yield "            ";
        $context["publishedCount"] = Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, (isset($context["testimonials"]) || array_key_exists("testimonials", $context) ? $context["testimonials"] : (function () { throw new RuntimeError('Variable "testimonials" does not exist.', 17, $this->source); })()), function ($__t__) use ($context, $macros) { $context["t"] = $__t__; return CoreExtension::getAttribute($this->env, $this->source, (isset($context["t"]) || array_key_exists("t", $context) ? $context["t"] : (function () { throw new RuntimeError('Variable "t" does not exist.', 17, $this->source); })()), "isPublished", [], "any", false, false, false, 17); }));
        // line 18
        yield "
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <p class=\"text-sm text-gray-600\">Pendientes</p>
                        <p class=\"text-3xl font-bold text-yellow-600\">";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingCount"]) || array_key_exists("pendingCount", $context) ? $context["pendingCount"] : (function () { throw new RuntimeError('Variable "pendingCount" does not exist.', 23, $this->source); })()), "html", null, true);
        yield "</p>
                    </div>
                    <div class=\"text-4xl\">⏳</div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <p class=\"text-sm text-gray-600\">Publicados</p>
                        <p class=\"text-3xl font-bold text-green-600\">";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["publishedCount"]) || array_key_exists("publishedCount", $context) ? $context["publishedCount"] : (function () { throw new RuntimeError('Variable "publishedCount" does not exist.', 33, $this->source); })()), "html", null, true);
        yield "</p>
                    </div>
                    <div class=\"text-4xl\">✓</div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <p class=\"text-sm text-gray-600\">Total</p>
                        <p class=\"text-3xl font-bold text-gray-900\">";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["testimonials"]) || array_key_exists("testimonials", $context) ? $context["testimonials"] : (function () { throw new RuntimeError('Variable "testimonials" does not exist.', 43, $this->source); })())), "html", null, true);
        yield "</p>
                    </div>
                    <div class=\"text-4xl\">📝</div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6\" x-data=\"{ filter: 'all' }\">
            <div class=\"flex gap-2\">
                <button @click=\"filter = 'all'\"
                        :class=\"filter === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg font-medium text-sm transition\">
                    Todos (";
        // line 56
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["testimonials"]) || array_key_exists("testimonials", $context) ? $context["testimonials"] : (function () { throw new RuntimeError('Variable "testimonials" does not exist.', 56, $this->source); })())), "html", null, true);
        yield ")
                </button>
                <button @click=\"filter = 'pending'\"
                        :class=\"filter === 'pending' ? 'bg-yellow-600 text-white' : 'bg-gray-100 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg font-medium text-sm transition\">
                    Pendientes (";
        // line 61
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingCount"]) || array_key_exists("pendingCount", $context) ? $context["pendingCount"] : (function () { throw new RuntimeError('Variable "pendingCount" does not exist.', 61, $this->source); })()), "html", null, true);
        yield ")
                </button>
                <button @click=\"filter = 'published'\"
                        :class=\"filter === 'published' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg font-medium text-sm transition\">
                    Publicados (";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["publishedCount"]) || array_key_exists("publishedCount", $context) ? $context["publishedCount"] : (function () { throw new RuntimeError('Variable "publishedCount" does not exist.', 66, $this->source); })()), "html", null, true);
        yield ")
                </button>
            </div>

            <!-- Testimonials List -->
            <div class=\"mt-6 space-y-4\">
                ";
        // line 72
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["testimonials"]) || array_key_exists("testimonials", $context) ? $context["testimonials"] : (function () { throw new RuntimeError('Variable "testimonials" does not exist.', 72, $this->source); })())) > 0)) {
            // line 73
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["testimonials"]) || array_key_exists("testimonials", $context) ? $context["testimonials"] : (function () { throw new RuntimeError('Variable "testimonials" does not exist.', 73, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["testimonial"]) {
                // line 74
                yield "                    <div x-show=\"filter === 'all' || (filter === 'pending' && !";
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "isPublished", [], "any", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                yield ") || (filter === 'published' && ";
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "isPublished", [], "any", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                yield ")\"
                         class=\"border border-gray-200 rounded-lg p-6 hover:shadow-md transition\">
                        <div class=\"flex items-start justify-between mb-4\">
                            <div class=\"flex-1\">
                                <div class=\"flex items-center gap-3 mb-2\">
                                    <h3 class=\"text-lg font-semibold text-gray-900\">";
                // line 79
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "displayName", [], "any", false, false, false, 79), "html", null, true);
                yield "</h3>
                                    <span class=\"text-sm text-gray-500\">";
                // line 80
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "city", [], "any", false, false, false, 80), "html", null, true);
                yield "</span>
                                    ";
                // line 81
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "userType", [], "any", false, false, false, 81) == "family")) {
                    // line 82
                    yield "                                        <span class=\"px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium\">Familia</span>
                                    ";
                } else {
                    // line 84
                    yield "                                        <span class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium\">Cuidador</span>
                                    ";
                }
                // line 86
                yield "                                </div>
                                <p class=\"text-sm text-gray-600 mb-3\">";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "content", [], "any", false, false, false, 87), "html", null, true);
                yield "</p>
                                <div class=\"flex items-center gap-4 text-xs text-gray-500\">
                                    <span>Enviado: ";
                // line 89
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "createdAt", [], "any", false, false, false, 89), "d/m/Y H:i"), "html", null, true);
                yield "</span>
                                    ";
                // line 90
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "isPublished", [], "any", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 91
                    yield "                                        <span class=\"text-green-600 font-medium\">✓ Publicado: ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "publishedAt", [], "any", false, false, false, 91), "d/m/Y H:i"), "html", null, true);
                    yield "</span>
                                    ";
                } else {
                    // line 93
                    yield "                                        <span class=\"text-yellow-600 font-medium\">⏳ Pendiente de aprobación</span>
                                    ";
                }
                // line 95
                yield "                                </div>
                            </div>

                            <div>
                                ";
                // line 99
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "isPublished", [], "any", false, false, false, 99)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 100
                    yield "                                    <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800\">
                                        <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Publicado
                                    </span>
                                ";
                } else {
                    // line 107
                    yield "                                    <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800\">
                                        <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Pendiente
                                    </span>
                                ";
                }
                // line 114
                yield "                            </div>
                        </div>

                        <!-- Actions -->
                        <div class=\"flex gap-2 pt-4 border-t border-gray-200\">
                            <a href=\"";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_testimonials_detail", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "id", [], "any", false, false, false, 119)]), "html", null, true);
                yield "\"
                               class=\"flex-1 text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium text-sm transition\">
                                Ver detalles
                            </a>

                            ";
                // line 124
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "isPublished", [], "any", false, false, false, 124)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 125
                    yield "                                <button @click=\"approveTestimonial(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "id", [], "any", false, false, false, 125), "html", null, true);
                    yield ")\"
                                        class=\"flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm transition\">
                                    ✓ Aprobar
                                </button>
                                <button @click=\"rejectTestimonial(";
                    // line 129
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "id", [], "any", false, false, false, 129), "html", null, true);
                    yield ")\"
                                        class=\"flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm transition\">
                                    ✗ Rechazar
                                </button>
                            ";
                } else {
                    // line 134
                    yield "                                <button @click=\"unpublishTestimonial(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["testimonial"], "id", [], "any", false, false, false, 134), "html", null, true);
                    yield ")\"
                                        class=\"flex-1 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium text-sm transition\">
                                    Despublicar
                                </button>
                            ";
                }
                // line 139
                yield "                        </div>
                    </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['testimonial'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 142
            yield "                ";
        } else {
            // line 143
            yield "                    <div class=\"text-center py-12 text-gray-500\">
                        <div class=\"text-6xl mb-4\">📭</div>
                        <p class=\"text-lg\">No hay testimonios aún</p>
                    </div>
                ";
        }
        // line 148
        yield "            </div>
        </div>
    </div>
</div>

<script>
function approveTestimonial(id) {
    if (!confirm('¿Aprobar y publicar este testimonio?')) return;

    fetch(`/admin/testimonials/api/approve/\${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al aprobar el testimonio');
    });
}

function rejectTestimonial(id) {
    if (!confirm('¿Rechazar y eliminar este testimonio? Esta acción no se puede deshacer.')) return;

    fetch(`/admin/testimonials/api/reject/\${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al rechazar el testimonio');
    });
}

function unpublishTestimonial(id) {
    if (!confirm('¿Despublicar este testimonio? Dejará de mostrarse en la página principal.')) return;

    fetch(`/admin/testimonials/api/unpublish/\${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al despublicar el testimonio');
    });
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
        return "admin/testimonials/list.html.twig";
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
        return array (  337 => 148,  330 => 143,  327 => 142,  319 => 139,  310 => 134,  302 => 129,  294 => 125,  292 => 124,  284 => 119,  277 => 114,  268 => 107,  259 => 100,  257 => 99,  251 => 95,  247 => 93,  241 => 91,  239 => 90,  235 => 89,  230 => 87,  227 => 86,  223 => 84,  219 => 82,  217 => 81,  213 => 80,  209 => 79,  198 => 74,  193 => 73,  191 => 72,  182 => 66,  174 => 61,  166 => 56,  150 => 43,  137 => 33,  124 => 23,  117 => 18,  114 => 17,  112 => 16,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Administrar Testimonios - Admin{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gray-50 py-8\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <!-- Header -->
        <div class=\"mb-8\">
            <h1 class=\"text-3xl font-bold text-gray-900\">Administrar Testimonios</h1>
            <p class=\"text-gray-600 mt-2\">Revisa, aprueba o rechaza los testimonios de usuarios</p>
        </div>

        <!-- Stats -->
        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4 mb-8\">
            {% set pendingCount = testimonials|filter(t => not t.isPublished)|length %}
            {% set publishedCount = testimonials|filter(t => t.isPublished)|length %}

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <p class=\"text-sm text-gray-600\">Pendientes</p>
                        <p class=\"text-3xl font-bold text-yellow-600\">{{ pendingCount }}</p>
                    </div>
                    <div class=\"text-4xl\">⏳</div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <p class=\"text-sm text-gray-600\">Publicados</p>
                        <p class=\"text-3xl font-bold text-green-600\">{{ publishedCount }}</p>
                    </div>
                    <div class=\"text-4xl\">✓</div>
                </div>
            </div>

            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <p class=\"text-sm text-gray-600\">Total</p>
                        <p class=\"text-3xl font-bold text-gray-900\">{{ testimonials|length }}</p>
                    </div>
                    <div class=\"text-4xl\">📝</div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6\" x-data=\"{ filter: 'all' }\">
            <div class=\"flex gap-2\">
                <button @click=\"filter = 'all'\"
                        :class=\"filter === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg font-medium text-sm transition\">
                    Todos ({{ testimonials|length }})
                </button>
                <button @click=\"filter = 'pending'\"
                        :class=\"filter === 'pending' ? 'bg-yellow-600 text-white' : 'bg-gray-100 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg font-medium text-sm transition\">
                    Pendientes ({{ pendingCount }})
                </button>
                <button @click=\"filter = 'published'\"
                        :class=\"filter === 'published' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg font-medium text-sm transition\">
                    Publicados ({{ publishedCount }})
                </button>
            </div>

            <!-- Testimonials List -->
            <div class=\"mt-6 space-y-4\">
                {% if testimonials|length > 0 %}
                    {% for testimonial in testimonials %}
                    <div x-show=\"filter === 'all' || (filter === 'pending' && !{{ testimonial.isPublished ? 'true' : 'false' }}) || (filter === 'published' && {{ testimonial.isPublished ? 'true' : 'false' }})\"
                         class=\"border border-gray-200 rounded-lg p-6 hover:shadow-md transition\">
                        <div class=\"flex items-start justify-between mb-4\">
                            <div class=\"flex-1\">
                                <div class=\"flex items-center gap-3 mb-2\">
                                    <h3 class=\"text-lg font-semibold text-gray-900\">{{ testimonial.displayName }}</h3>
                                    <span class=\"text-sm text-gray-500\">{{ testimonial.city }}</span>
                                    {% if testimonial.userType == 'family' %}
                                        <span class=\"px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium\">Familia</span>
                                    {% else %}
                                        <span class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium\">Cuidador</span>
                                    {% endif %}
                                </div>
                                <p class=\"text-sm text-gray-600 mb-3\">{{ testimonial.content }}</p>
                                <div class=\"flex items-center gap-4 text-xs text-gray-500\">
                                    <span>Enviado: {{ testimonial.createdAt|date('d/m/Y H:i') }}</span>
                                    {% if testimonial.isPublished %}
                                        <span class=\"text-green-600 font-medium\">✓ Publicado: {{ testimonial.publishedAt|date('d/m/Y H:i') }}</span>
                                    {% else %}
                                        <span class=\"text-yellow-600 font-medium\">⏳ Pendiente de aprobación</span>
                                    {% endif %}
                                </div>
                            </div>

                            <div>
                                {% if testimonial.isPublished %}
                                    <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800\">
                                        <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Publicado
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800\">
                                        <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Pendiente
                                    </span>
                                {% endif %}
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class=\"flex gap-2 pt-4 border-t border-gray-200\">
                            <a href=\"{{ path('admin_testimonials_detail', {id: testimonial.id}) }}\"
                               class=\"flex-1 text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium text-sm transition\">
                                Ver detalles
                            </a>

                            {% if not testimonial.isPublished %}
                                <button @click=\"approveTestimonial({{ testimonial.id }})\"
                                        class=\"flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm transition\">
                                    ✓ Aprobar
                                </button>
                                <button @click=\"rejectTestimonial({{ testimonial.id }})\"
                                        class=\"flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm transition\">
                                    ✗ Rechazar
                                </button>
                            {% else %}
                                <button @click=\"unpublishTestimonial({{ testimonial.id }})\"
                                        class=\"flex-1 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium text-sm transition\">
                                    Despublicar
                                </button>
                            {% endif %}
                        </div>
                    </div>
                    {% endfor %}
                {% else %}
                    <div class=\"text-center py-12 text-gray-500\">
                        <div class=\"text-6xl mb-4\">📭</div>
                        <p class=\"text-lg\">No hay testimonios aún</p>
                    </div>
                {% endif %}
            </div>
        </div>
    </div>
</div>

<script>
function approveTestimonial(id) {
    if (!confirm('¿Aprobar y publicar este testimonio?')) return;

    fetch(`/admin/testimonials/api/approve/\${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al aprobar el testimonio');
    });
}

function rejectTestimonial(id) {
    if (!confirm('¿Rechazar y eliminar este testimonio? Esta acción no se puede deshacer.')) return;

    fetch(`/admin/testimonials/api/reject/\${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al rechazar el testimonio');
    });
}

function unpublishTestimonial(id) {
    if (!confirm('¿Despublicar este testimonio? Dejará de mostrarse en la página principal.')) return;

    fetch(`/admin/testimonials/api/unpublish/\${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al despublicar el testimonio');
    });
}
</script>
{% endblock %}
", "admin/testimonials/list.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/testimonials/list.html.twig");
    }
}
