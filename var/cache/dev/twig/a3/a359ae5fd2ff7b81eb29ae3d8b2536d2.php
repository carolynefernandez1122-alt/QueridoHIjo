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

/* blog/index.html.twig */
class __TwigTemplate_e3c3322504462830dc64a7dcf9e12972 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base_with_nav.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/index.html.twig"));

        $this->parent = $this->load("base_with_nav.html.twig", 1);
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

        yield "Blog - QueridoHijo";
        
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
        yield "    <meta name=\"description\" content=\"Blog de QueridoHijo : conseils, astuces et informations pour les familles et les soignants de personnes âgées en Espagne.\">
    <meta name=\"keywords\" content=\"cuidado personas mayores, cuidadores, familias, consejos, salud senior, España\">
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 10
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

        // line 11
        yield "<div class=\"bg-gray-50 min-h-screen\">
    ";
        // line 13
        yield "    <div class=\"bg-gradient-to-r from-primary-600 to-blue-600 text-white\">
        <div class=\"container mx-auto px-4 py-16 md:py-24 text-center\">
            <h1 class=\"text-4xl md:text-5xl font-bold mb-4\">Blog QueridoHijo</h1>
            <p class=\"text-xl md:text-2xl text-primary-100 max-w-3xl mx-auto\">
                Consejos, información y recursos para el cuidado de personas mayores
            </p>

            ";
        // line 21
        yield "            <form action=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_search");
        yield "\" method=\"get\" class=\"max-w-2xl mx-auto mt-8\">
                <div class=\"flex gap-2\">
                    <input type=\"text\" name=\"q\" placeholder=\"Buscar artículos...\" required
                           class=\"flex-1 px-6 py-3 rounded-lg text-gray-900 focus:ring-2 focus:ring-white\">
                    <button type=\"submit\" class=\"px-6 py-3 bg-white text-primary-600 rounded-lg hover:bg-gray-100 transition font-semibold\">
                        Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    ";
        // line 34
        yield "    <div class=\"container mx-auto px-4 py-12\">
        <div class=\"grid grid-cols-1 lg:grid-cols-4 gap-8\">
            ";
        // line 37
        yield "            <aside class=\"lg:col-span-1\">
                <div class=\"bg-white rounded-lg shadow p-6 sticky top-4\">
                    <h2 class=\"text-lg font-bold text-gray-900 mb-4\">Categorías</h2>
                    <ul class=\"space-y-2\">
                        <li>
                            <a href=\"";
        // line 42
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition font-medium text-primary-600\">
                                <span>Todos los artículos</span>
                                <span class=\"text-sm text-gray-500\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 44, $this->source); })())), "html", null, true);
        yield "</span>
                            </a>
                        </li>
                        ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 47, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 48
            yield "                        <li>
                            <a href=\"";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_category", ["categorySlug" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "slug", [], "any", false, false, false, 49)]), "html", null, true);
            yield "\"
                               class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition\">
                                <span>";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 51), "html", null, true);
            yield "</span>
                                <span class=\"text-sm text-gray-500\">";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "count", [], "any", false, false, false, 52), "html", null, true);
            yield "</span>
                            </a>
                        </li>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 56
        yield "                    </ul>
                </div>
            </aside>

            ";
        // line 61
        yield "            <main class=\"lg:col-span-3\">
                ";
        // line 62
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 62, $this->source); })())) > 0)) {
            // line 63
            yield "                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    ";
            // line 64
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 64, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
                // line 65
                yield "                    <article class=\"bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden\">
                        <a href=\"";
                // line 66
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_show", ["categorySlug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "categorySlug", [], "any", false, false, false, 66), "slug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "slug", [], "any", false, false, false, 66)]), "html", null, true);
                yield "\" class=\"block\">
                            ";
                // line 67
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imagePath", [], "any", false, false, false, 67)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 68
                    yield "                            <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imagePath", [], "any", false, false, false, 68), "html", null, true);
                    yield "\" alt=\"";
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageAlt", [], "any", false, false, false, 68)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageAlt", [], "any", false, false, false, 68), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 68), "html", null, true)));
                    yield "\" class=\"w-full h-56 object-cover\">
                            ";
                } else {
                    // line 70
                    yield "                            <div class=\"w-full h-56 bg-gradient-to-br from-primary-100 to-blue-100 flex items-center justify-center\">
                                <span class=\"text-6xl\">📝</span>
                            </div>
                            ";
                }
                // line 74
                yield "
                            <div class=\"p-6\">
                                <div class=\"flex items-center gap-2 mb-3\">
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800\">
                                        ";
                // line 78
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 78), "html", null, true);
                yield "
                                    </span>
                                    <span class=\"text-xs text-gray-500\">";
                // line 80
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedAt", [], "any", false, false, false, 80), "d/m/Y"), "html", null, true);
                yield "</span>
                                </div>

                                <h2 class=\"text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-primary-600 transition\">
                                    ";
                // line 84
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 84), "html", null, true);
                yield "
                                </h2>

                                ";
                // line 87
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "excerpt", [], "any", false, false, false, 87)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 88
                    yield "                                <p class=\"text-gray-600 text-sm line-clamp-3 mb-4\">
                                    ";
                    // line 89
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "excerpt", [], "any", false, false, false, 89), "html", null, true);
                    yield "
                                </p>
                                ";
                }
                // line 92
                yield "
                                <div class=\"flex items-center justify-between text-sm\">
                                    <span class=\"text-primary-600 font-medium hover:underline\">
                                        Leer más →
                                    </span>
                                    <span class=\"text-gray-500\">";
                // line 97
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "views", [], "any", false, false, false, 97), "html", null, true);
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
            // line 103
            yield "                </div>

                ";
            // line 106
            yield "                ";
            if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 106, $this->source); })()) > 1)) {
                // line 107
                yield "                <div class=\"flex justify-center gap-2 mt-12\">
                    ";
                // line 108
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(range(1, (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 108, $this->source); })())));
                foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
                    // line 109
                    yield "                        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index", ["page" => $context["page"]]), "html", null, true);
                    yield "\"
                           class=\"px-4 py-2 rounded-lg ";
                    // line 110
                    if (($context["page"] == (isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 110, $this->source); })()))) {
                        yield "bg-primary-600 text-white";
                    } else {
                        yield "bg-white text-gray-700 hover:bg-gray-100";
                    }
                    yield " transition\">
                            ";
                    // line 111
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["page"], "html", null, true);
                    yield "
                        </a>
                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['page'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 114
                yield "                </div>
                ";
            }
            // line 116
            yield "
                ";
        } else {
            // line 118
            yield "                <div class=\"text-center py-16\">
                    <div class=\"text-6xl mb-4\">📭</div>
                    <h3 class=\"text-2xl font-bold text-gray-900 mb-2\">No hay artículos aún</h3>
                    <p class=\"text-gray-600\">Vuelve pronto para descubrir nuestros contenidos.</p>
                </div>
                ";
        }
        // line 124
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
        return "blog/index.html.twig";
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
        return array (  350 => 124,  342 => 118,  338 => 116,  334 => 114,  325 => 111,  317 => 110,  312 => 109,  308 => 108,  305 => 107,  302 => 106,  298 => 103,  286 => 97,  279 => 92,  273 => 89,  270 => 88,  268 => 87,  262 => 84,  255 => 80,  250 => 78,  244 => 74,  238 => 70,  230 => 68,  228 => 67,  224 => 66,  221 => 65,  217 => 64,  214 => 63,  212 => 62,  209 => 61,  203 => 56,  193 => 52,  189 => 51,  184 => 49,  181 => 48,  177 => 47,  171 => 44,  166 => 42,  159 => 37,  155 => 34,  139 => 21,  130 => 13,  127 => 11,  114 => 10,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base_with_nav.html.twig' %}

{% block title %}Blog - QueridoHijo{% endblock %}

{% block meta_tags %}
    <meta name=\"description\" content=\"Blog de QueridoHijo : conseils, astuces et informations pour les familles et les soignants de personnes âgées en Espagne.\">
    <meta name=\"keywords\" content=\"cuidado personas mayores, cuidadores, familias, consejos, salud senior, España\">
{% endblock %}

{% block content %}
<div class=\"bg-gray-50 min-h-screen\">
    {# Hero Section #}
    <div class=\"bg-gradient-to-r from-primary-600 to-blue-600 text-white\">
        <div class=\"container mx-auto px-4 py-16 md:py-24 text-center\">
            <h1 class=\"text-4xl md:text-5xl font-bold mb-4\">Blog QueridoHijo</h1>
            <p class=\"text-xl md:text-2xl text-primary-100 max-w-3xl mx-auto\">
                Consejos, información y recursos para el cuidado de personas mayores
            </p>

            {# Search bar #}
            <form action=\"{{ path('app_blog_search') }}\" method=\"get\" class=\"max-w-2xl mx-auto mt-8\">
                <div class=\"flex gap-2\">
                    <input type=\"text\" name=\"q\" placeholder=\"Buscar artículos...\" required
                           class=\"flex-1 px-6 py-3 rounded-lg text-gray-900 focus:ring-2 focus:ring-white\">
                    <button type=\"submit\" class=\"px-6 py-3 bg-white text-primary-600 rounded-lg hover:bg-gray-100 transition font-semibold\">
                        Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    {# Content #}
    <div class=\"container mx-auto px-4 py-12\">
        <div class=\"grid grid-cols-1 lg:grid-cols-4 gap-8\">
            {# Sidebar - Categories #}
            <aside class=\"lg:col-span-1\">
                <div class=\"bg-white rounded-lg shadow p-6 sticky top-4\">
                    <h2 class=\"text-lg font-bold text-gray-900 mb-4\">Categorías</h2>
                    <ul class=\"space-y-2\">
                        <li>
                            <a href=\"{{ path('app_blog_index') }}\" class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition font-medium text-primary-600\">
                                <span>Todos los artículos</span>
                                <span class=\"text-sm text-gray-500\">{{ articles|length }}</span>
                            </a>
                        </li>
                        {% for category in categories %}
                        <li>
                            <a href=\"{{ path('app_blog_category', {categorySlug: category.slug}) }}\"
                               class=\"flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 transition\">
                                <span>{{ category.name }}</span>
                                <span class=\"text-sm text-gray-500\">{{ category.count }}</span>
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
                                <div class=\"flex items-center gap-2 mb-3\">
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800\">
                                        {{ article.category }}
                                    </span>
                                    <span class=\"text-xs text-gray-500\">{{ article.publishedAt|date('d/m/Y') }}</span>
                                </div>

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
                        <a href=\"{{ path('app_blog_index', {page: page}) }}\"
                           class=\"px-4 py-2 rounded-lg {% if page == currentPage %}bg-primary-600 text-white{% else %}bg-white text-gray-700 hover:bg-gray-100{% endif %} transition\">
                            {{ page }}
                        </a>
                    {% endfor %}
                </div>
                {% endif %}

                {% else %}
                <div class=\"text-center py-16\">
                    <div class=\"text-6xl mb-4\">📭</div>
                    <h3 class=\"text-2xl font-bold text-gray-900 mb-2\">No hay artículos aún</h3>
                    <p class=\"text-gray-600\">Vuelve pronto para descubrir nuestros contenidos.</p>
                </div>
                {% endif %}
            </main>
        </div>
    </div>
</div>
{% endblock %}
", "blog/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/blog/index.html.twig");
    }
}
