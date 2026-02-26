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

/* admin/blog/show.html.twig */
class __TwigTemplate_300944a57a62bc197184e5b9a9def3d2 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/blog/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/blog/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 3, $this->source); })()), "title", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 10, $this->source); })()), "title", [], "any", false, false, false, 10), 0, 50), "html", null, true);
        yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 10, $this->source); })()), "title", [], "any", false, false, false, 10)) > 50)) ? ("...") : (""));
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
        yield "<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 18, $this->source); })()), "title", [], "any", false, false, false, 18), "html", null, true);
        yield "</h1>
            <p class=\"text-gray-600 mt-1\">";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 19, $this->source); })()), "category", [], "any", false, false, false, 19), "html", null, true);
        yield " • ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 19, $this->source); })()), "createdAt", [], "any", false, false, false, 19), "d/m/Y H:i"), "html", null, true);
        yield "</p>
        </div>

        <div class=\"flex gap-3\">
            <a href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 23, $this->source); })()), "id", [], "any", false, false, false, 23)]), "html", null, true);
        yield "\" class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\">
                ✏️ Editar
            </a>

            ";
        // line 27
        if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 27, $this->source); })()), "status", [], "any", false, false, false, 27) == "draft") || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 27, $this->source); })()), "status", [], "any", false, false, false, 27) == "approved"))) {
            // line 28
            yield "                <form method=\"post\" action=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_publish", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 28, $this->source); })()), "id", [], "any", false, false, false, 28)]), "html", null, true);
            yield "\" class=\"inline\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("publish-blog-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 29, $this->source); })()), "id", [], "any", false, false, false, 29))), "html", null, true);
            yield "\">
                    <button type=\"submit\" class=\"px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium\">
                        ✓ Publicar
                    </button>
                </form>
            ";
        }
        // line 35
        yield "
            ";
        // line 36
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 36, $this->source); })()), "status", [], "any", false, false, false, 36) == "published")) {
            // line 37
            yield "                <form method=\"post\" action=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_unpublish", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 37, $this->source); })()), "id", [], "any", false, false, false, 37)]), "html", null, true);
            yield "\" class=\"inline\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("unpublish-blog-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 38, $this->source); })()), "id", [], "any", false, false, false, 38))), "html", null, true);
            yield "\">
                    <button type=\"submit\" class=\"px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition font-medium\">
                        ⏸ Despublicar
                    </button>
                </form>
            ";
        }
        // line 44
        yield "
            <form method=\"post\" action=\"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 45, $this->source); })()), "id", [], "any", false, false, false, 45)]), "html", null, true);
        yield "\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro de eliminar este artículo?')\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-blog-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 46, $this->source); })()), "id", [], "any", false, false, false, 46))), "html", null, true);
        yield "\">
                <button type=\"submit\" class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\">
                    🗑 Eliminar
                </button>
            </form>
        </div>
    </div>

    <!-- Status Badge -->
    <div>
        ";
        // line 56
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 56, $this->source); })()), "status", [], "any", false, false, false, 56) == "published")) {
            // line 57
            yield "            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-green-100 text-green-800\">
                ✓ Publicado el ";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 58, $this->source); })()), "publishedAt", [], "any", false, false, false, 58), "d/m/Y à H:i"), "html", null, true);
            yield "
            </span>
        ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 60
(isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 60, $this->source); })()), "status", [], "any", false, false, false, 60) == "approved")) {
            // line 61
            yield "            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-blue-100 text-blue-800\">
                ✓ Aprobado - Pendiente de publicación
            </span>
        ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 64
(isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 64, $this->source); })()), "status", [], "any", false, false, false, 64) == "draft")) {
            // line 65
            yield "            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-yellow-100 text-yellow-800\">
                ⚠ Borrador
            </span>
        ";
        } else {
            // line 69
            yield "            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-red-100 text-red-800\">
                ✗ Rechazado
            </span>
        ";
        }
        // line 73
        yield "
        ";
        // line 74
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 74, $this->source); })()), "publishedOnFacebook", [], "any", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 75
            yield "            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-blue-100 text-blue-800 ml-2\">
                📘 Publicado en Facebook
            </span>
        ";
        }
        // line 79
        yield "    </div>

    <!-- Main Content Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-3 gap-6\">
        <!-- Content (2/3) -->
        <div class=\"lg:col-span-2 space-y-6\">
            <!-- Image -->
            ";
        // line 86
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 86, $this->source); })()), "imagePath", [], "any", false, false, false, 86)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 87
            yield "            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Imagen principal</h3>
                <img src=\"";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 89, $this->source); })()), "imagePath", [], "any", false, false, false, 89), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 89, $this->source); })()), "imageAlt", [], "any", false, false, false, 89), "html", null, true);
            yield "\" class=\"w-full h-auto rounded-lg shadow\">
                ";
            // line 90
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 90, $this->source); })()), "imageAlt", [], "any", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 91
                yield "                    <p class=\"text-sm text-gray-600 mt-2\"><strong>Alt:</strong> ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 91, $this->source); })()), "imageAlt", [], "any", false, false, false, 91), "html", null, true);
                yield "</p>
                ";
            }
            // line 93
            yield "            </div>
            ";
        }
        // line 95
        yield "
            <!-- Excerpt -->
            ";
        // line 97
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 97, $this->source); })()), "excerpt", [], "any", false, false, false, 97)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 98
            yield "            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Extracto</h3>
                <p class=\"text-gray-700\">";
            // line 100
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 100, $this->source); })()), "excerpt", [], "any", false, false, false, 100), "html", null, true);
            yield "</p>
            </div>
            ";
        }
        // line 103
        yield "
            <!-- Content -->
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Contenido</h3>
                <div class=\"prose max-w-none\">
                    ";
        // line 108
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 108, $this->source); })()), "content", [], "any", false, false, false, 108);
        yield "
                </div>
            </div>

            <!-- Facebook Post -->
            ";
        // line 113
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 113, $this->source); })()), "facebookPostContent", [], "any", false, false, false, 113)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 114
            yield "            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">📘 Post Facebook</h3>
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                    <p class=\"text-gray-700 whitespace-pre-wrap\">";
            // line 117
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 117, $this->source); })()), "facebookPostContent", [], "any", false, false, false, 117), "html", null, true);
            yield "</p>
                </div>
            </div>
            ";
        }
        // line 121
        yield "        </div>

        <!-- Sidebar (1/3) -->
        <div class=\"space-y-6\">
            <!-- Metadatos -->
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Información</h3>
                <dl class=\"space-y-3 text-sm\">
                    <div>
                        <dt class=\"font-medium text-gray-600\">Autor</dt>
                        <dd class=\"text-gray-900\">";
        // line 131
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 131, $this->source); })()), "author", [], "any", false, false, false, 131)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 131, $this->source); })()), "author", [], "any", false, false, false, 131), "html", null, true)) : ("QueridoHijo Blog"));
        yield "</dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Slug</dt>
                        <dd class=\"text-gray-900 font-mono text-xs break-all\">";
        // line 135
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 135, $this->source); })()), "slug", [], "any", false, false, false, 135), "html", null, true);
        yield "</dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">URL</dt>
                        <dd class=\"text-gray-900 text-xs break-all\">
                            <a href=\"";
        // line 140
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 140, $this->source); })()), "url", [], "any", false, false, false, 140), "html", null, true);
        yield "\" target=\"_blank\" class=\"text-blue-600 hover:underline\">
                                ";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 141, $this->source); })()), "url", [], "any", false, false, false, 141), "html", null, true);
        yield "
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Vistas</dt>
                        <dd class=\"text-gray-900\">";
        // line 147
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 147, $this->source); })()), "views", [], "any", false, false, false, 147), "html", null, true);
        yield "</dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Creado</dt>
                        <dd class=\"text-gray-900\">";
        // line 151
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 151, $this->source); })()), "createdAt", [], "any", false, false, false, 151), "d/m/Y H:i"), "html", null, true);
        yield "</dd>
                    </div>
                    ";
        // line 153
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 153, $this->source); })()), "updatedAt", [], "any", false, false, false, 153)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 154
            yield "                    <div>
                        <dt class=\"font-medium text-gray-600\">Actualizado</dt>
                        <dd class=\"text-gray-900\">";
            // line 156
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 156, $this->source); })()), "updatedAt", [], "any", false, false, false, 156), "d/m/Y H:i"), "html", null, true);
            yield "</dd>
                    </div>
                    ";
        }
        // line 159
        yield "                    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 159, $this->source); })()), "validationToken", [], "any", false, false, false, 159)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 160
            yield "                    <div>
                        <dt class=\"font-medium text-gray-600\">Token validación</dt>
                        <dd class=\"text-gray-900 font-mono text-xs break-all\">";
            // line 162
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 162, $this->source); })()), "validationToken", [], "any", false, false, false, 162), "html", null, true);
            yield "</dd>
                    </div>
                    ";
        }
        // line 165
        yield "                </dl>
            </div>

            <!-- SEO -->
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">SEO</h3>
                <dl class=\"space-y-3 text-sm\">
                    <div>
                        <dt class=\"font-medium text-gray-600\">Meta Description</dt>
                        <dd class=\"text-gray-900\">";
        // line 174
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 174, $this->source); })()), "metaDescription", [], "any", false, false, false, 174)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 174, $this->source); })()), "metaDescription", [], "any", false, false, false, 174), "html", null, true)) : ("-"));
        yield "</dd>
                        ";
        // line 175
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 175, $this->source); })()), "metaDescription", [], "any", false, false, false, 175)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 176
            yield "                            <dd class=\"text-xs text-gray-500 mt-1\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 176, $this->source); })()), "metaDescription", [], "any", false, false, false, 176)), "html", null, true);
            yield " caracteres</dd>
                        ";
        }
        // line 178
        yield "                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Palabras clave</dt>
                        <dd class=\"text-gray-900\">
                            ";
        // line 182
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 182, $this->source); })()), "metaKeywords", [], "any", false, false, false, 182)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 183
            yield "                                <div class=\"flex flex-wrap gap-2 mt-2\">
                                    ";
            // line 184
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 184, $this->source); })()), "metaKeywords", [], "any", false, false, false, 184));
            foreach ($context['_seq'] as $context["_key"] => $context["keyword"]) {
                // line 185
                yield "                                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                            ";
                // line 186
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["keyword"], "html", null, true);
                yield "
                                        </span>
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['keyword'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 189
            yield "                                </div>
                            ";
        } else {
            // line 191
            yield "                                -
                            ";
        }
        // line 193
        yield "                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a href=\"";
        // line 202
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_list");
        yield "\" class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\">
            ← Volver a la lista
        </a>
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
        return "admin/blog/show.html.twig";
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
        return array (  484 => 202,  473 => 193,  469 => 191,  465 => 189,  456 => 186,  453 => 185,  449 => 184,  446 => 183,  444 => 182,  438 => 178,  432 => 176,  430 => 175,  426 => 174,  415 => 165,  409 => 162,  405 => 160,  402 => 159,  396 => 156,  392 => 154,  390 => 153,  385 => 151,  378 => 147,  369 => 141,  365 => 140,  357 => 135,  350 => 131,  338 => 121,  331 => 117,  326 => 114,  324 => 113,  316 => 108,  309 => 103,  303 => 100,  299 => 98,  297 => 97,  293 => 95,  289 => 93,  283 => 91,  281 => 90,  275 => 89,  271 => 87,  269 => 86,  260 => 79,  254 => 75,  252 => 74,  249 => 73,  243 => 69,  237 => 65,  235 => 64,  230 => 61,  228 => 60,  223 => 58,  220 => 57,  218 => 56,  205 => 46,  201 => 45,  198 => 44,  189 => 38,  184 => 37,  182 => 36,  179 => 35,  170 => 29,  165 => 28,  163 => 27,  156 => 23,  147 => 19,  143 => 18,  137 => 14,  124 => 13,  110 => 10,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}{{ article.title }}{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Contenido</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <a href=\"{{ path('admin_blog_list') }}\" class=\"text-gray-400 hover:text-orange-600\">Blog</a>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">{{ article.title|slice(0, 50) }}{{ article.title|length > 50 ? '...' : '' }}</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header with actions -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">{{ article.title }}</h1>
            <p class=\"text-gray-600 mt-1\">{{ article.category }} • {{ article.createdAt|date('d/m/Y H:i') }}</p>
        </div>

        <div class=\"flex gap-3\">
            <a href=\"{{ path('admin_blog_edit', {id: article.id}) }}\" class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\">
                ✏️ Editar
            </a>

            {% if article.status == 'draft' or article.status == 'approved' %}
                <form method=\"post\" action=\"{{ path('admin_blog_publish', {id: article.id}) }}\" class=\"inline\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('publish-blog-' ~ article.id) }}\">
                    <button type=\"submit\" class=\"px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium\">
                        ✓ Publicar
                    </button>
                </form>
            {% endif %}

            {% if article.status == 'published' %}
                <form method=\"post\" action=\"{{ path('admin_blog_unpublish', {id: article.id}) }}\" class=\"inline\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('unpublish-blog-' ~ article.id) }}\">
                    <button type=\"submit\" class=\"px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition font-medium\">
                        ⏸ Despublicar
                    </button>
                </form>
            {% endif %}

            <form method=\"post\" action=\"{{ path('admin_blog_delete', {id: article.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro de eliminar este artículo?')\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete-blog-' ~ article.id) }}\">
                <button type=\"submit\" class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium\">
                    🗑 Eliminar
                </button>
            </form>
        </div>
    </div>

    <!-- Status Badge -->
    <div>
        {% if article.status == 'published' %}
            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-green-100 text-green-800\">
                ✓ Publicado el {{ article.publishedAt|date('d/m/Y à H:i') }}
            </span>
        {% elseif article.status == 'approved' %}
            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-blue-100 text-blue-800\">
                ✓ Aprobado - Pendiente de publicación
            </span>
        {% elseif article.status == 'draft' %}
            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-yellow-100 text-yellow-800\">
                ⚠ Borrador
            </span>
        {% else %}
            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-red-100 text-red-800\">
                ✗ Rechazado
            </span>
        {% endif %}

        {% if article.publishedOnFacebook %}
            <span class=\"inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-blue-100 text-blue-800 ml-2\">
                📘 Publicado en Facebook
            </span>
        {% endif %}
    </div>

    <!-- Main Content Grid -->
    <div class=\"grid grid-cols-1 lg:grid-cols-3 gap-6\">
        <!-- Content (2/3) -->
        <div class=\"lg:col-span-2 space-y-6\">
            <!-- Image -->
            {% if article.imagePath %}
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Imagen principal</h3>
                <img src=\"{{ article.imagePath }}\" alt=\"{{ article.imageAlt }}\" class=\"w-full h-auto rounded-lg shadow\">
                {% if article.imageAlt %}
                    <p class=\"text-sm text-gray-600 mt-2\"><strong>Alt:</strong> {{ article.imageAlt }}</p>
                {% endif %}
            </div>
            {% endif %}

            <!-- Excerpt -->
            {% if article.excerpt %}
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Extracto</h3>
                <p class=\"text-gray-700\">{{ article.excerpt }}</p>
            </div>
            {% endif %}

            <!-- Content -->
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Contenido</h3>
                <div class=\"prose max-w-none\">
                    {{ article.content|raw }}
                </div>
            </div>

            <!-- Facebook Post -->
            {% if article.facebookPostContent %}
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">📘 Post Facebook</h3>
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                    <p class=\"text-gray-700 whitespace-pre-wrap\">{{ article.facebookPostContent }}</p>
                </div>
            </div>
            {% endif %}
        </div>

        <!-- Sidebar (1/3) -->
        <div class=\"space-y-6\">
            <!-- Metadatos -->
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Información</h3>
                <dl class=\"space-y-3 text-sm\">
                    <div>
                        <dt class=\"font-medium text-gray-600\">Autor</dt>
                        <dd class=\"text-gray-900\">{{ article.author ?: 'QueridoHijo Blog' }}</dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Slug</dt>
                        <dd class=\"text-gray-900 font-mono text-xs break-all\">{{ article.slug }}</dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">URL</dt>
                        <dd class=\"text-gray-900 text-xs break-all\">
                            <a href=\"{{ article.url }}\" target=\"_blank\" class=\"text-blue-600 hover:underline\">
                                {{ article.url }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Vistas</dt>
                        <dd class=\"text-gray-900\">{{ article.views }}</dd>
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Creado</dt>
                        <dd class=\"text-gray-900\">{{ article.createdAt|date('d/m/Y H:i') }}</dd>
                    </div>
                    {% if article.updatedAt %}
                    <div>
                        <dt class=\"font-medium text-gray-600\">Actualizado</dt>
                        <dd class=\"text-gray-900\">{{ article.updatedAt|date('d/m/Y H:i') }}</dd>
                    </div>
                    {% endif %}
                    {% if article.validationToken %}
                    <div>
                        <dt class=\"font-medium text-gray-600\">Token validación</dt>
                        <dd class=\"text-gray-900 font-mono text-xs break-all\">{{ article.validationToken }}</dd>
                    </div>
                    {% endif %}
                </dl>
            </div>

            <!-- SEO -->
            <div class=\"bg-white rounded-lg shadow p-6\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">SEO</h3>
                <dl class=\"space-y-3 text-sm\">
                    <div>
                        <dt class=\"font-medium text-gray-600\">Meta Description</dt>
                        <dd class=\"text-gray-900\">{{ article.metaDescription ?: '-' }}</dd>
                        {% if article.metaDescription %}
                            <dd class=\"text-xs text-gray-500 mt-1\">{{ article.metaDescription|length }} caracteres</dd>
                        {% endif %}
                    </div>
                    <div>
                        <dt class=\"font-medium text-gray-600\">Palabras clave</dt>
                        <dd class=\"text-gray-900\">
                            {% if article.metaKeywords %}
                                <div class=\"flex flex-wrap gap-2 mt-2\">
                                    {% for keyword in article.metaKeywords %}
                                        <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800\">
                                            {{ keyword }}
                                        </span>
                                    {% endfor %}
                                </div>
                            {% else %}
                                -
                            {% endif %}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div>
        <a href=\"{{ path('admin_blog_list') }}\" class=\"inline-flex items-center px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\">
            ← Volver a la lista
        </a>
    </div>
</div>
{% endblock %}
", "admin/blog/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/blog/show.html.twig");
    }
}
