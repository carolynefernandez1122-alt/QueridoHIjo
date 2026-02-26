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

/* blog/category.html.twig */
class __TwigTemplate_0a1c6bd1904f4e2fda9388da6882f994 extends Template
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
            'meta_tags' => [$this, 'block_meta_tags'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "blog/index.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/category.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/category.html.twig"));

        $this->parent = $this->load("blog/index.html.twig", 1);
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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 3, $this->source); })()), "html", null, true);
        yield " - Blog QueridoHijo";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_tags(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_tags"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_tags"));

        // line 6
        yield "    <meta name=\"description\" content=\"Artículos sobre ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 6, $this->source); })()), "html", null, true);
        yield " - Blog de QueridoHijo para familias y cuidadores de personas mayores en España.\">
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 9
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

        // line 10
        yield "<div class=\"bg-gray-50 min-h-screen\">
    ";
        // line 12
        yield "    <div class=\"bg-gradient-to-r from-primary-600 to-blue-600 text-white\">
        <div class=\"container mx-auto px-4 py-16 md:py-20 text-center\">
            <div class=\"text-sm text-primary-100 mb-2\">
                <a href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"hover:text-white\">Blog</a> / ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 15, $this->source); })()), "html", null, true);
        yield "
            </div>
            <h1 class=\"text-4xl md:text-5xl font-bold mb-4\">";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 17, $this->source); })()), "html", null, true);
        yield "</h1>
            <p class=\"text-lg text-primary-100\">
                ";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 19, $this->source); })())), "html", null, true);
        yield " artículo";
        yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 19, $this->source); })())) > 1)) ? ("s") : (""));
        yield " en esta categoría
            </p>
        </div>
    </div>

    ";
        // line 25
        yield "    <div class=\"container mx-auto px-4 py-12\">
        <div class=\"grid grid-cols-1 lg:grid-cols-4 gap-8\">
            ";
        // line 28
        yield "            <aside class=\"lg:col-span-1\">
                <div class=\"bg-white rounded-lg shadow p-6 sticky top-4\">
                    <h2 class=\"text-lg font-bold text-gray-900 mb-4\">Categorías</h2>
                    <ul class=\"space-y-2\">
                        <li>
                            <a href=\"";
        // line 33
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition\">
                                <span>Todos los artículos</span>
                            </a>
                        </li>
                        ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 37, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 38
            yield "                        <li>
                            <a href=\"";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_category", ["categorySlug" => CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "slug", [], "any", false, false, false, 39)]), "html", null, true);
            yield "\"
                               class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition ";
            // line 40
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "name", [], "any", false, false, false, 40) == (isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 40, $this->source); })()))) {
                yield "bg-primary-100 text-primary-900 font-semibold";
            }
            yield "\">
                                <span>";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "name", [], "any", false, false, false, 41), "html", null, true);
            yield "</span>
                                <span class=\"text-sm text-gray-500\">";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "count", [], "any", false, false, false, 42), "html", null, true);
            yield "</span>
                            </a>
                        </li>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 46
        yield "                    </ul>
                </div>
            </aside>

            ";
        // line 51
        yield "            <main class=\"lg:col-span-3\">
                ";
        // line 52
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 52, $this->source); })())) > 0)) {
            // line 53
            yield "                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    ";
            // line 54
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 54, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
                // line 55
                yield "                    <article class=\"bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden\">
                        <a href=\"";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_show", ["categorySlug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "categorySlug", [], "any", false, false, false, 56), "slug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "slug", [], "any", false, false, false, 56)]), "html", null, true);
                yield "\" class=\"block\">
                            ";
                // line 57
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imagePath", [], "any", false, false, false, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 58
                    yield "                            <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imagePath", [], "any", false, false, false, 58), "html", null, true);
                    yield "\" alt=\"";
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageAlt", [], "any", false, false, false, 58)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageAlt", [], "any", false, false, false, 58), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 58), "html", null, true)));
                    yield "\" class=\"w-full h-56 object-cover\">
                            ";
                } else {
                    // line 60
                    yield "                            <div class=\"w-full h-56 bg-gradient-to-br from-primary-100 to-blue-100 flex items-center justify-center\">
                                <span class=\"text-6xl\">📝</span>
                            </div>
                            ";
                }
                // line 64
                yield "
                            <div class=\"p-6\">
                                <div class=\"text-xs text-gray-500 mb-3\">";
                // line 66
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedAt", [], "any", false, false, false, 66), "d/m/Y"), "html", null, true);
                yield "</div>

                                <h2 class=\"text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-primary-600 transition\">
                                    ";
                // line 69
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 69), "html", null, true);
                yield "
                                </h2>

                                ";
                // line 72
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "excerpt", [], "any", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 73
                    yield "                                <p class=\"text-gray-600 text-sm line-clamp-3 mb-4\">
                                    ";
                    // line 74
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "excerpt", [], "any", false, false, false, 74), "html", null, true);
                    yield "
                                </p>
                                ";
                }
                // line 77
                yield "
                                <div class=\"flex items-center justify-between text-sm\">
                                    <span class=\"text-primary-600 font-medium hover:underline\">
                                        Leer más →
                                    </span>
                                    <span class=\"text-gray-500\">";
                // line 82
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "views", [], "any", false, false, false, 82), "html", null, true);
                yield " vistas</span>
                                </div>
                            </div>
                        </a>
                    </article>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['article'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 88
            yield "                </div>

                ";
            // line 91
            yield "                ";
            if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 91, $this->source); })()) > 1)) {
                // line 92
                yield "                <div class=\"flex justify-center gap-2 mt-12\">
                    ";
                // line 93
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(range(1, (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 93, $this->source); })())));
                foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
                    // line 94
                    yield "                        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_category", ["categorySlug" => (isset($context["categorySlug"]) || array_key_exists("categorySlug", $context) ? $context["categorySlug"] : (function () { throw new RuntimeError('Variable "categorySlug" does not exist.', 94, $this->source); })()), "page" => $context["page"]]), "html", null, true);
                    yield "\"
                           class=\"px-4 py-2 rounded-lg ";
                    // line 95
                    if (($context["page"] == (isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 95, $this->source); })()))) {
                        yield "bg-primary-600 text-white";
                    } else {
                        yield "bg-white text-gray-700 hover:bg-gray-100";
                    }
                    yield " transition\">
                            ";
                    // line 96
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["page"], "html", null, true);
                    yield "
                        </a>
                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['page'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 99
                yield "                </div>
                ";
            }
            // line 101
            yield "
                ";
        } else {
            // line 103
            yield "                <div class=\"text-center py-16 bg-white rounded-lg shadow\">
                    <div class=\"text-6xl mb-4\">📭</div>
                    <h3 class=\"text-2xl font-bold text-gray-900 mb-2\">No hay artículos en esta categoría</h3>
                    <p class=\"text-gray-600 mb-6\">Vuelve pronto para descubrir nuestros contenidos.</p>
                    <a href=\"";
            // line 107
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
            yield "\" class=\"inline-block px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition\">
                        Ver todos los artículos
                    </a>
                </div>
                ";
        }
        // line 112
        yield "            </main>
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
        return "blog/category.html.twig";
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
        return array (  353 => 112,  345 => 107,  339 => 103,  335 => 101,  331 => 99,  322 => 96,  314 => 95,  309 => 94,  305 => 93,  302 => 92,  299 => 91,  295 => 88,  283 => 82,  276 => 77,  270 => 74,  267 => 73,  265 => 72,  259 => 69,  253 => 66,  249 => 64,  243 => 60,  235 => 58,  233 => 57,  229 => 56,  226 => 55,  222 => 54,  219 => 53,  217 => 52,  214 => 51,  208 => 46,  198 => 42,  194 => 41,  188 => 40,  184 => 39,  181 => 38,  177 => 37,  170 => 33,  163 => 28,  159 => 25,  149 => 19,  144 => 17,  137 => 15,  132 => 12,  129 => 10,  116 => 9,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'blog/index.html.twig' %}

{% block title %}{{ category }} - Blog QueridoHijo{% endblock %}

{% block meta_tags %}
    <meta name=\"description\" content=\"Artículos sobre {{ category }} - Blog de QueridoHijo para familias y cuidadores de personas mayores en España.\">
{% endblock %}

{% block body %}
<div class=\"bg-gray-50 min-h-screen\">
    {# Hero Section #}
    <div class=\"bg-gradient-to-r from-primary-600 to-blue-600 text-white\">
        <div class=\"container mx-auto px-4 py-16 md:py-20 text-center\">
            <div class=\"text-sm text-primary-100 mb-2\">
                <a href=\"{{ path('app_blog_index') }}\" class=\"hover:text-white\">Blog</a> / {{ category }}
            </div>
            <h1 class=\"text-4xl md:text-5xl font-bold mb-4\">{{ category }}</h1>
            <p class=\"text-lg text-primary-100\">
                {{ articles|length }} artículo{{ articles|length > 1 ? 's' : '' }} en esta categoría
            </p>
        </div>
    </div>

    {# Content - Same as index #}
    <div class=\"container mx-auto px-4 py-12\">
        <div class=\"grid grid-cols-1 lg:grid-cols-4 gap-8\">
            {# Sidebar - Categories #}
            <aside class=\"lg:col-span-1\">
                <div class=\"bg-white rounded-lg shadow p-6 sticky top-4\">
                    <h2 class=\"text-lg font-bold text-gray-900 mb-4\">Categorías</h2>
                    <ul class=\"space-y-2\">
                        <li>
                            <a href=\"{{ path('app_blog_index') }}\" class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition\">
                                <span>Todos los artículos</span>
                            </a>
                        </li>
                        {% for cat in categories %}
                        <li>
                            <a href=\"{{ path('app_blog_category', {categorySlug: cat.slug}) }}\"
                               class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition {% if cat.name == category %}bg-primary-100 text-primary-900 font-semibold{% endif %}\">
                                <span>{{ cat.name }}</span>
                                <span class=\"text-sm text-gray-500\">{{ cat.count }}</span>
                            </a>
                        </li>
                        {% endfor %}
                    </ul>
                </div>
            </aside>

            {# Articles Grid #}
            <main class=\"lg:col-span-3\">
                {% if articles|length > 0 %}
                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    {% for article in articles %}
                    <article class=\"bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden\">
                        <a href=\"{{ path('app_blog_show', {categorySlug: article.categorySlug, slug: article.slug}) }}\" class=\"block\">
                            {% if article.imagePath %}
                            <img src=\"{{ article.imagePath }}\" alt=\"{{ article.imageAlt ?: article.title }}\" class=\"w-full h-56 object-cover\">
                            {% else %}
                            <div class=\"w-full h-56 bg-gradient-to-br from-primary-100 to-blue-100 flex items-center justify-center\">
                                <span class=\"text-6xl\">📝</span>
                            </div>
                            {% endif %}

                            <div class=\"p-6\">
                                <div class=\"text-xs text-gray-500 mb-3\">{{ article.publishedAt|date('d/m/Y') }}</div>

                                <h2 class=\"text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-primary-600 transition\">
                                    {{ article.title }}
                                </h2>

                                {% if article.excerpt %}
                                <p class=\"text-gray-600 text-sm line-clamp-3 mb-4\">
                                    {{ article.excerpt }}
                                </p>
                                {% endif %}

                                <div class=\"flex items-center justify-between text-sm\">
                                    <span class=\"text-primary-600 font-medium hover:underline\">
                                        Leer más →
                                    </span>
                                    <span class=\"text-gray-500\">{{ article.views }} vistas</span>
                                </div>
                            </div>
                        </a>
                    </article>
                    {% endfor %}
                </div>

                {# Pagination #}
                {% if totalPages > 1 %}
                <div class=\"flex justify-center gap-2 mt-12\">
                    {% for page in 1..totalPages %}
                        <a href=\"{{ path('app_blog_category', {categorySlug: categorySlug, page: page}) }}\"
                           class=\"px-4 py-2 rounded-lg {% if page == currentPage %}bg-primary-600 text-white{% else %}bg-white text-gray-700 hover:bg-gray-100{% endif %} transition\">
                            {{ page }}
                        </a>
                    {% endfor %}
                </div>
                {% endif %}

                {% else %}
                <div class=\"text-center py-16 bg-white rounded-lg shadow\">
                    <div class=\"text-6xl mb-4\">📭</div>
                    <h3 class=\"text-2xl font-bold text-gray-900 mb-2\">No hay artículos en esta categoría</h3>
                    <p class=\"text-gray-600 mb-6\">Vuelve pronto para descubrir nuestros contenidos.</p>
                    <a href=\"{{ path('app_blog_index') }}\" class=\"inline-block px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition\">
                        Ver todos los artículos
                    </a>
                </div>
                {% endif %}
            </main>
        </div>
    </div>
</div>
{% endblock %}
", "blog/category.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/blog/category.html.twig");
    }
}
