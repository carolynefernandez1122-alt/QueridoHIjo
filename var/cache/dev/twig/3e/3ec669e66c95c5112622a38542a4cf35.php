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

/* admin/testimonials/detail.html.twig */
class __TwigTemplate_c06747ad6b4c1c3a72f5dd7060b91f03 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/testimonials/detail.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/testimonials/detail.html.twig"));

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

        yield "Detalle Testimonio - Admin";
        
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
    <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8\">
        <!-- Back button -->
        <div class=\"mb-6\">
            <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_testimonials_list");
        yield "\" class=\"inline-flex items-center text-sm text-gray-600 hover:text-gray-900\">
                <svg class=\"w-4 h-4 mr-2\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M10 19l-7-7m0 0l7-7m-7 7h18\"/>
                </svg>
                Volver a la lista
            </a>
        </div>

        <!-- Header -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-6\">
            <div class=\"flex items-start justify-between mb-6\">
                <div>
                    <h1 class=\"text-3xl font-bold text-gray-900 mb-2\">Detalle del Testimonio</h1>
                    ";
        // line 23
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 23, $this->source); })()), "isPublished", [], "any", false, false, false, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 24
            yield "                        <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800\">
                            <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Publicado
                        </span>
                    ";
        } else {
            // line 31
            yield "                        <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800\">
                            <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Pendiente de aprobación
                        </span>
                    ";
        }
        // line 38
        yield "                </div>
            </div>

            <!-- User Info -->
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6 mb-8\">
                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Usuario</h3>
                    <p class=\"text-lg font-semibold text-gray-900\">";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 45, $this->source); })()), "user", [], "any", false, false, false, 45), "firstName", [], "any", false, false, false, 45), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 45, $this->source); })()), "user", [], "any", false, false, false, 45), "lastName", [], "any", false, false, false, 45), "html", null, true);
        yield "</p>
                    <p class=\"text-sm text-gray-600\">";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 46, $this->source); })()), "user", [], "any", false, false, false, 46), "email", [], "any", false, false, false, 46), "html", null, true);
        yield "</p>
                </div>

                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Tipo de usuario</h3>
                    ";
        // line 51
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 51, $this->source); })()), "userType", [], "any", false, false, false, 51) == "family")) {
            // line 52
            yield "                        <span class=\"inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium\">
                            <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z\"/>
                            </svg>
                            Familia
                        </span>
                    ";
        } else {
            // line 59
            yield "                        <span class=\"inline-flex items-center px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium\">
                            <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z\"/>
                            </svg>
                            Cuidador
                        </span>
                    ";
        }
        // line 66
        yield "                </div>

                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Nombre de visualización</h3>
                    <p class=\"text-lg text-gray-900\">";
        // line 70
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 70, $this->source); })()), "displayName", [], "any", false, false, false, 70), "html", null, true);
        yield "</p>
                </div>

                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Ciudad</h3>
                    <p class=\"text-lg text-gray-900\">";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 75, $this->source); })()), "city", [], "any", false, false, false, 75), "html", null, true);
        yield "</p>
                </div>
            </div>

            <!-- Testimonial Content -->
            <div class=\"mb-8\">
                <h3 class=\"text-sm font-medium text-gray-500 mb-2\">Contenido del testimonio</h3>
                <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-6\">
                    <p class=\"text-gray-900 text-lg leading-relaxed\">\"";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 83, $this->source); })()), "content", [], "any", false, false, false, 83), "html", null, true);
        yield "\"</p>
                </div>
                <p class=\"text-sm text-gray-500 mt-2\">";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 85, $this->source); })()), "content", [], "any", false, false, false, 85)), "html", null, true);
        yield " caracteres</p>
            </div>

            <!-- Dates -->
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 pb-8 border-b border-gray-200\">
                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Fecha de envío</h3>
                    <p class=\"text-lg text-gray-900\">";
        // line 92
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 92, $this->source); })()), "createdAt", [], "any", false, false, false, 92), "d/m/Y H:i"), "html", null, true);
        yield "</p>
                </div>

                ";
        // line 95
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 95, $this->source); })()), "isPublished", [], "any", false, false, false, 95) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 95, $this->source); })()), "publishedAt", [], "any", false, false, false, 95))) {
            // line 96
            yield "                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Fecha de publicación</h3>
                    <p class=\"text-lg text-gray-900\">";
            // line 98
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 98, $this->source); })()), "publishedAt", [], "any", false, false, false, 98), "d/m/Y H:i"), "html", null, true);
            yield "</p>
                </div>
                ";
        }
        // line 101
        yield "            </div>

            <!-- Actions -->
            <div class=\"flex gap-4\">
                ";
        // line 105
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 105, $this->source); })()), "isPublished", [], "any", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 106
            yield "                    <button onclick=\"approveTestimonial(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 106, $this->source); })()), "id", [], "any", false, false, false, 106), "html", null, true);
            yield ")\"
                            class=\"flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition\">
                        <svg class=\"w-5 h-5 inline mr-2\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Aprobar y Publicar
                    </button>
                    <button onclick=\"rejectTestimonial(";
            // line 113
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 113, $this->source); })()), "id", [], "any", false, false, false, 113), "html", null, true);
            yield ")\"
                            class=\"flex-1 px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition\">
                        <svg class=\"w-5 h-5 inline mr-2\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Rechazar y Eliminar
                    </button>
                ";
        } else {
            // line 121
            yield "                    <button onclick=\"unpublishTestimonial(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 121, $this->source); })()), "id", [], "any", false, false, false, 121), "html", null, true);
            yield ")\"
                            class=\"flex-1 px-6 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium transition\">
                        <svg class=\"w-5 h-5 inline mr-2\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Despublicar
                    </button>
                ";
        }
        // line 129
        yield "            </div>
        </div>

        <!-- Preview -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-8\">
            <h2 class=\"text-xl font-bold text-gray-900 mb-4\">Vista previa (cómo aparecerá en la homepage)</h2>
            <div class=\"bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6\">
                <div class=\"flex items-start gap-4\">
                    <div class=\"text-4xl text-primary-600\">\"</div>
                    <div class=\"flex-1\">
                        <p class=\"text-gray-900 italic mb-4\">";
        // line 139
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 139, $this->source); })()), "content", [], "any", false, false, false, 139), "html", null, true);
        yield "</p>
                        <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                            <span class=\"font-semibold\">";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 141, $this->source); })()), "displayName", [], "any", false, false, false, 141), "html", null, true);
        yield "</span>
                            <span>•</span>
                            <span>";
        // line 143
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["testimonial"]) || array_key_exists("testimonial", $context) ? $context["testimonial"] : (function () { throw new RuntimeError('Variable "testimonial" does not exist.', 143, $this->source); })()), "city", [], "any", false, false, false, 143), "html", null, true);
        yield "</span>
                        </div>
                    </div>
                </div>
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
            window.location.href = '";
        // line 166
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_testimonials_list");
        yield "';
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
            window.location.href = '";
        // line 190
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_testimonials_list");
        yield "';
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
            window.location.href = '";
        // line 214
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_testimonials_list");
        yield "';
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
        return "admin/testimonials/detail.html.twig";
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
        return array (  387 => 214,  360 => 190,  333 => 166,  307 => 143,  302 => 141,  297 => 139,  285 => 129,  273 => 121,  262 => 113,  251 => 106,  249 => 105,  243 => 101,  237 => 98,  233 => 96,  231 => 95,  225 => 92,  215 => 85,  210 => 83,  199 => 75,  191 => 70,  185 => 66,  176 => 59,  167 => 52,  165 => 51,  157 => 46,  151 => 45,  142 => 38,  133 => 31,  124 => 24,  122 => 23,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Detalle Testimonio - Admin{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gray-50 py-8\">
    <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8\">
        <!-- Back button -->
        <div class=\"mb-6\">
            <a href=\"{{ path('admin_testimonials_list') }}\" class=\"inline-flex items-center text-sm text-gray-600 hover:text-gray-900\">
                <svg class=\"w-4 h-4 mr-2\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M10 19l-7-7m0 0l7-7m-7 7h18\"/>
                </svg>
                Volver a la lista
            </a>
        </div>

        <!-- Header -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-6\">
            <div class=\"flex items-start justify-between mb-6\">
                <div>
                    <h1 class=\"text-3xl font-bold text-gray-900 mb-2\">Detalle del Testimonio</h1>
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
                            Pendiente de aprobación
                        </span>
                    {% endif %}
                </div>
            </div>

            <!-- User Info -->
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6 mb-8\">
                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Usuario</h3>
                    <p class=\"text-lg font-semibold text-gray-900\">{{ testimonial.user.firstName }} {{ testimonial.user.lastName }}</p>
                    <p class=\"text-sm text-gray-600\">{{ testimonial.user.email }}</p>
                </div>

                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Tipo de usuario</h3>
                    {% if testimonial.userType == 'family' %}
                        <span class=\"inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium\">
                            <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z\"/>
                            </svg>
                            Familia
                        </span>
                    {% else %}
                        <span class=\"inline-flex items-center px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium\">
                            <svg class=\"w-4 h-4 mr-1\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path d=\"M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z\"/>
                            </svg>
                            Cuidador
                        </span>
                    {% endif %}
                </div>

                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Nombre de visualización</h3>
                    <p class=\"text-lg text-gray-900\">{{ testimonial.displayName }}</p>
                </div>

                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Ciudad</h3>
                    <p class=\"text-lg text-gray-900\">{{ testimonial.city }}</p>
                </div>
            </div>

            <!-- Testimonial Content -->
            <div class=\"mb-8\">
                <h3 class=\"text-sm font-medium text-gray-500 mb-2\">Contenido del testimonio</h3>
                <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-6\">
                    <p class=\"text-gray-900 text-lg leading-relaxed\">\"{{ testimonial.content }}\"</p>
                </div>
                <p class=\"text-sm text-gray-500 mt-2\">{{ testimonial.content|length }} caracteres</p>
            </div>

            <!-- Dates -->
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 pb-8 border-b border-gray-200\">
                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Fecha de envío</h3>
                    <p class=\"text-lg text-gray-900\">{{ testimonial.createdAt|date('d/m/Y H:i') }}</p>
                </div>

                {% if testimonial.isPublished and testimonial.publishedAt %}
                <div>
                    <h3 class=\"text-sm font-medium text-gray-500 mb-1\">Fecha de publicación</h3>
                    <p class=\"text-lg text-gray-900\">{{ testimonial.publishedAt|date('d/m/Y H:i') }}</p>
                </div>
                {% endif %}
            </div>

            <!-- Actions -->
            <div class=\"flex gap-4\">
                {% if not testimonial.isPublished %}
                    <button onclick=\"approveTestimonial({{ testimonial.id }})\"
                            class=\"flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition\">
                        <svg class=\"w-5 h-5 inline mr-2\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Aprobar y Publicar
                    </button>
                    <button onclick=\"rejectTestimonial({{ testimonial.id }})\"
                            class=\"flex-1 px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition\">
                        <svg class=\"w-5 h-5 inline mr-2\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Rechazar y Eliminar
                    </button>
                {% else %}
                    <button onclick=\"unpublishTestimonial({{ testimonial.id }})\"
                            class=\"flex-1 px-6 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium transition\">
                        <svg class=\"w-5 h-5 inline mr-2\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Despublicar
                    </button>
                {% endif %}
            </div>
        </div>

        <!-- Preview -->
        <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-8\">
            <h2 class=\"text-xl font-bold text-gray-900 mb-4\">Vista previa (cómo aparecerá en la homepage)</h2>
            <div class=\"bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6\">
                <div class=\"flex items-start gap-4\">
                    <div class=\"text-4xl text-primary-600\">\"</div>
                    <div class=\"flex-1\">
                        <p class=\"text-gray-900 italic mb-4\">{{ testimonial.content }}</p>
                        <div class=\"flex items-center gap-2 text-sm text-gray-600\">
                            <span class=\"font-semibold\">{{ testimonial.displayName }}</span>
                            <span>•</span>
                            <span>{{ testimonial.city }}</span>
                        </div>
                    </div>
                </div>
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
            window.location.href = '{{ path('admin_testimonials_list') }}';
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
            window.location.href = '{{ path('admin_testimonials_list') }}';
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
            window.location.href = '{{ path('admin_testimonials_list') }}';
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
", "admin/testimonials/detail.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/testimonials/detail.html.twig");
    }
}
