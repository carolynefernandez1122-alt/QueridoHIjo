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

/* admin/blog/form.html.twig */
class __TwigTemplate_ee4ad8decccc40131b506c996b06aa0d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/blog/form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/blog/form.html.twig"));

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

        yield (((($tmp = (isset($context["isEdit"]) || array_key_exists("isEdit", $context) ? $context["isEdit"] : (function () { throw new RuntimeError('Variable "isEdit" does not exist.', 3, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Editar") : ("Crear"));
        yield " Artículo";
        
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
        yield "    <span class=\"text-gray-400\">Contenido</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_list");
        yield "\" class=\"text-gray-400 hover:text-orange-600\">Blog</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">";
        // line 10
        yield (((($tmp = (isset($context["isEdit"]) || array_key_exists("isEdit", $context) ? $context["isEdit"] : (function () { throw new RuntimeError('Variable "isEdit" does not exist.', 10, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Editar") : ("Crear"));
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
        yield "<div class=\"max-w-4xl mx-auto\">
    <div class=\"bg-white rounded-lg shadow p-8\">
        <h1 class=\"text-2xl font-bold text-gray-900 mb-6\">";
        // line 16
        yield (((($tmp = (isset($context["isEdit"]) || array_key_exists("isEdit", $context) ? $context["isEdit"] : (function () { throw new RuntimeError('Variable "isEdit" does not exist.', 16, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Editar Artículo") : ("Nuevo Artículo"));
        yield "</h1>

        <form method=\"post\" enctype=\"multipart/form-data\" class=\"space-y-6\">
            <input type=\"hidden\" name=\"_token\" value=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken((((($tmp = (isset($context["isEdit"]) || array_key_exists("isEdit", $context) ? $context["isEdit"] : (function () { throw new RuntimeError('Variable "isEdit" does not exist.', 19, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("edit-blog-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 19, $this->source); })()), "id", [], "any", false, false, false, 19))) : ("create-blog"))), "html", null, true);
        yield "\">

            <!-- Titre -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Título *</label>
                <input type=\"text\" name=\"title\" value=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 24, $this->source); })()), "title", [], "any", false, false, false, 24), "html", null, true);
        yield "\" required
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                       placeholder=\"Título del artículo\">
            </div>

            <!-- Catégorie -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Categoría *</label>
                <select name=\"category\" required
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"\">Seleccionar categoría</option>
                    ";
        // line 35
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 35, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 36
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cat"], "html", null, true);
            yield "\" ";
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 36, $this->source); })()), "category", [], "any", false, false, false, 36) == $context["cat"])) {
                yield "selected";
            }
            yield ">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cat"], "html", null, true);
            yield "</option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 38
        yield "                </select>
            </div>

            <!-- Image -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Imagen principal</label>
                ";
        // line 44
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 44, $this->source); })()), "imagePath", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "                    <div class=\"mb-4\">
                        <img src=\"";
            // line 46
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 46, $this->source); })()), "imagePath", [], "any", false, false, false, 46), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 46, $this->source); })()), "imageAlt", [], "any", false, false, false, 46), "html", null, true);
            yield "\" class=\"w-64 h-auto rounded shadow\">
                    </div>
                ";
        }
        // line 49
        yield "                <input type=\"file\" name=\"image\" accept=\"image/*\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                <p class=\"text-sm text-gray-500 mt-1\">JPG, PNG ou WebP. Max 5MB</p>
            </div>

            <!-- Image Alt Text -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Texto alternativo imagen (SEO)</label>
                <input type=\"text\" name=\"imageAlt\" value=\"";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 57, $this->source); })()), "imageAlt", [], "any", false, false, false, 57), "html", null, true);
        yield "\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                       placeholder=\"Descripción de la imagen para accesibilidad\">
            </div>

            <!-- Extrait -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Extracto</label>
                <textarea name=\"excerpt\" rows=\"3\"
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                          placeholder=\"Resumen corto del artículo (opcional)\">";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 67, $this->source); })()), "excerpt", [], "any", false, false, false, 67), "html", null, true);
        yield "</textarea>
            </div>

            <!-- Contenu -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Contenido *</label>
                <textarea name=\"content\" rows=\"15\" required
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\"
                          placeholder=\"Contenido del artículo (HTML/Markdown)\">";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 75, $this->source); })()), "content", [], "any", false, false, false, 75), "html", null, true);
        yield "</textarea>
                <p class=\"text-sm text-gray-500 mt-1\">Puedes usar HTML o Markdown</p>
            </div>

            <!-- Meta Description -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Meta Description (SEO)</label>
                <textarea name=\"metaDescription\" rows=\"2\" maxlength=\"160\"
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                          placeholder=\"Descripción para motores de búsqueda (150-160 caracteres)\">";
        // line 84
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 84, $this->source); })()), "metaDescription", [], "any", false, false, false, 84), "html", null, true);
        yield "</textarea>
                <p class=\"text-sm text-gray-500 mt-1\">Óptimo: 150-160 caracteres</p>
            </div>

            <!-- Meta Keywords -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Palabras clave (SEO)</label>
                <input type=\"text\" name=\"metaKeywords\" value=\"";
        // line 91
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 91, $this->source); })()), "metaKeywords", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 91, $this->source); })()), "metaKeywords", [], "any", false, false, false, 91), ", "), "html", null, true);
        }
        yield "\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                       placeholder=\"palabra1, palabra2, palabra3\">
                <p class=\"text-sm text-gray-500 mt-1\">Separadas por comas</p>
            </div>

            <!-- Facebook Post Content -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Contenido Post Facebook</label>
                <textarea name=\"facebookPostContent\" rows=\"4\"
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                          placeholder=\"Texto para publicar en Facebook (opcional, se genera automáticamente)\">";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 102, $this->source); })()), "facebookPostContent", [], "any", false, false, false, 102), "html", null, true);
        yield "</textarea>
            </div>

            <!-- Auteur -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Autor</label>
                <input type=\"text\" name=\"author\" value=\"";
        // line 108
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 108, $this->source); })()), "author", [], "any", false, false, false, 108)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 108, $this->source); })()), "author", [], "any", false, false, false, 108), "html", null, true)) : ("QueridoHijo Blog"));
        yield "\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
            </div>

            <!-- Statut -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                <select name=\"status\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"draft\" ";
        // line 117
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 117, $this->source); })()), "status", [], "any", false, false, false, 117) == "draft")) {
            yield "selected";
        }
        yield ">Borrador</option>
                    <option value=\"published\" ";
        // line 118
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 118, $this->source); })()), "status", [], "any", false, false, false, 118) == "published")) {
            yield "selected";
        }
        yield ">Publicado</option>
                </select>
            </div>

            <!-- Actions -->
            <div class=\"flex gap-4 pt-4 border-t\">
                <button type=\"submit\" class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\">
                    ";
        // line 125
        yield (((($tmp = (isset($context["isEdit"]) || array_key_exists("isEdit", $context) ? $context["isEdit"] : (function () { throw new RuntimeError('Variable "isEdit" does not exist.', 125, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Guardar Cambios") : ("Crear Artículo"));
        yield "
                </button>
                <a href=\"";
        // line 127
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_list");
        yield "\" class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\">
                    Cancelar
                </a>
            </div>
        </form>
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
        return "admin/blog/form.html.twig";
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
        return array (  325 => 127,  320 => 125,  308 => 118,  302 => 117,  290 => 108,  281 => 102,  265 => 91,  255 => 84,  243 => 75,  232 => 67,  219 => 57,  209 => 49,  201 => 46,  198 => 45,  196 => 44,  188 => 38,  173 => 36,  169 => 35,  155 => 24,  147 => 19,  141 => 16,  137 => 14,  124 => 13,  111 => 10,  106 => 8,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}{{ isEdit ? 'Editar' : 'Crear' }} Artículo{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Contenido</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_blog_list') }}\" class=\"text-gray-400 hover:text-orange-600\">Blog</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">{{ isEdit ? 'Editar' : 'Crear' }}</span>
{% endblock %}

{% block body %}
<div class=\"max-w-4xl mx-auto\">
    <div class=\"bg-white rounded-lg shadow p-8\">
        <h1 class=\"text-2xl font-bold text-gray-900 mb-6\">{{ isEdit ? 'Editar Artículo' : 'Nuevo Artículo' }}</h1>

        <form method=\"post\" enctype=\"multipart/form-data\" class=\"space-y-6\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(isEdit ? 'edit-blog-' ~ article.id : 'create-blog') }}\">

            <!-- Titre -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Título *</label>
                <input type=\"text\" name=\"title\" value=\"{{ article.title }}\" required
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                       placeholder=\"Título del artículo\">
            </div>

            <!-- Catégorie -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Categoría *</label>
                <select name=\"category\" required
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"\">Seleccionar categoría</option>
                    {% for cat in categories %}
                        <option value=\"{{ cat }}\" {% if article.category == cat %}selected{% endif %}>{{ cat }}</option>
                    {% endfor %}
                </select>
            </div>

            <!-- Image -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Imagen principal</label>
                {% if article.imagePath %}
                    <div class=\"mb-4\">
                        <img src=\"{{ article.imagePath }}\" alt=\"{{ article.imageAlt }}\" class=\"w-64 h-auto rounded shadow\">
                    </div>
                {% endif %}
                <input type=\"file\" name=\"image\" accept=\"image/*\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                <p class=\"text-sm text-gray-500 mt-1\">JPG, PNG ou WebP. Max 5MB</p>
            </div>

            <!-- Image Alt Text -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Texto alternativo imagen (SEO)</label>
                <input type=\"text\" name=\"imageAlt\" value=\"{{ article.imageAlt }}\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                       placeholder=\"Descripción de la imagen para accesibilidad\">
            </div>

            <!-- Extrait -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Extracto</label>
                <textarea name=\"excerpt\" rows=\"3\"
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                          placeholder=\"Resumen corto del artículo (opcional)\">{{ article.excerpt }}</textarea>
            </div>

            <!-- Contenu -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Contenido *</label>
                <textarea name=\"content\" rows=\"15\" required
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent font-mono text-sm\"
                          placeholder=\"Contenido del artículo (HTML/Markdown)\">{{ article.content }}</textarea>
                <p class=\"text-sm text-gray-500 mt-1\">Puedes usar HTML o Markdown</p>
            </div>

            <!-- Meta Description -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Meta Description (SEO)</label>
                <textarea name=\"metaDescription\" rows=\"2\" maxlength=\"160\"
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                          placeholder=\"Descripción para motores de búsqueda (150-160 caracteres)\">{{ article.metaDescription }}</textarea>
                <p class=\"text-sm text-gray-500 mt-1\">Óptimo: 150-160 caracteres</p>
            </div>

            <!-- Meta Keywords -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Palabras clave (SEO)</label>
                <input type=\"text\" name=\"metaKeywords\" value=\"{% if article.metaKeywords %}{{ article.metaKeywords|join(', ') }}{% endif %}\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                       placeholder=\"palabra1, palabra2, palabra3\">
                <p class=\"text-sm text-gray-500 mt-1\">Separadas por comas</p>
            </div>

            <!-- Facebook Post Content -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Contenido Post Facebook</label>
                <textarea name=\"facebookPostContent\" rows=\"4\"
                          class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                          placeholder=\"Texto para publicar en Facebook (opcional, se genera automáticamente)\">{{ article.facebookPostContent }}</textarea>
            </div>

            <!-- Auteur -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Autor</label>
                <input type=\"text\" name=\"author\" value=\"{{ article.author ?: 'QueridoHijo Blog' }}\"
                       class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
            </div>

            <!-- Statut -->
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                <select name=\"status\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"draft\" {% if article.status == 'draft' %}selected{% endif %}>Borrador</option>
                    <option value=\"published\" {% if article.status == 'published' %}selected{% endif %}>Publicado</option>
                </select>
            </div>

            <!-- Actions -->
            <div class=\"flex gap-4 pt-4 border-t\">
                <button type=\"submit\" class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\">
                    {{ isEdit ? 'Guardar Cambios' : 'Crear Artículo' }}
                </button>
                <a href=\"{{ path('admin_blog_list') }}\" class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
{% endblock %}
", "admin/blog/form.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/blog/form.html.twig");
    }
}
