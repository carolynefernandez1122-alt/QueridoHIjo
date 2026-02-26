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

/* admin/blog/index.html.twig */
class __TwigTemplate_c12eecbda13e7cacb1edbcade8de69ed extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/blog/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/blog/index.html.twig"));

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

        yield "Gestión Blog";
        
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
    <span class=\"font-medium text-orange-600\">Blog</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 11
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

        // line 12
        yield "<div class=\"space-y-6\">
    <!-- Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Gestión del Blog</h1>
            <p class=\"text-gray-600 mt-1\">";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 17, $this->source); })()), "total", [], "any", false, false, false, 17), "html", null, true);
        yield " artículos totales</p>
        </div>
        <a href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_create");
        yield "\" class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium inline-flex items-center gap-2\">
            <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4v16m8-8H4\"/>
            </svg>
            Nuevo Artículo
        </a>
    </div>

    <!-- Stats -->
    <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Total</div>
            <div class=\"text-3xl font-bold text-gray-900 mt-2\">";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 31, $this->source); })()), "total", [], "any", false, false, false, 31), "html", null, true);
        yield "</div>
        </div>
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Publicados</div>
            <div class=\"text-3xl font-bold text-green-600 mt-2\">";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 35, $this->source); })()), "published", [], "any", false, false, false, 35), "html", null, true);
        yield "</div>
        </div>
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Borrador</div>
            <div class=\"text-3xl font-bold text-yellow-600 mt-2\">";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 39, $this->source); })()), "draft", [], "any", false, false, false, 39), "html", null, true);
        yield "</div>
        </div>
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Rechazados</div>
            <div class=\"text-3xl font-bold text-red-600 mt-2\">";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 43, $this->source); })()), "rejected", [], "any", false, false, false, 43), "html", null, true);
        yield "</div>
        </div>
    </div>

    <!-- Filters -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                <input type=\"text\" name=\"search\" value=\"";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 52, $this->source); })()), "search", [], "any", false, false, false, 52), "html", null, true);
        yield "\" placeholder=\"Buscar...\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
            </div>
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                <select name=\"status\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"\">Todos</option>
                    <option value=\"published\" ";
        // line 58
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 58, $this->source); })()), "status", [], "any", false, false, false, 58) == "published")) {
            yield "selected";
        }
        yield ">Publicado</option>
                    <option value=\"draft\" ";
        // line 59
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 59, $this->source); })()), "status", [], "any", false, false, false, 59) == "draft")) {
            yield "selected";
        }
        yield ">Borrador</option>
                    <option value=\"approved\" ";
        // line 60
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 60, $this->source); })()), "status", [], "any", false, false, false, 60) == "approved")) {
            yield "selected";
        }
        yield ">Aprobado</option>
                    <option value=\"rejected\" ";
        // line 61
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 61, $this->source); })()), "status", [], "any", false, false, false, 61) == "rejected")) {
            yield "selected";
        }
        yield ">Rechazado</option>
                </select>
            </div>
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Categoría</label>
                <select name=\"category\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"\">Todas</option>
                    ";
        // line 68
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 68, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 69
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cat"], "html", null, true);
            yield "\" ";
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 69, $this->source); })()), "category", [], "any", false, false, false, 69) == $context["cat"])) {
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
        // line 71
        yield "                </select>
            </div>
            <div class=\"flex items-end\">
                <button type=\"submit\" class=\"w-full px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition\">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Articles List -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <table class=\"min-w-full divide-y divide-gray-200\">
            <thead class=\"bg-gray-50\">
                <tr>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Artículo</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Categoría</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Estado</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Vistas</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Facebook</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Fecha</th>
                    <th class=\"px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                </tr>
            </thead>
            <tbody class=\"bg-white divide-y divide-gray-200\">
                ";
        // line 96
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 96, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
            // line 97
            yield "                <tr class=\"hover:bg-gray-50\">
                    <td class=\"px-6 py-4\">
                        <div class=\"flex items-center\">
                            ";
            // line 100
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imagePath", [], "any", false, false, false, 100)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 101
                yield "                                <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imagePath", [], "any", false, false, false, 101), "html", null, true);
                yield "\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageAlt", [], "any", false, false, false, 101), "html", null, true);
                yield "\" class=\"w-16 h-16 object-cover rounded mr-4\">
                            ";
            } else {
                // line 103
                yield "                                <div class=\"w-16 h-16 bg-gray-200 rounded mr-4 flex items-center justify-center\">
                                    <svg class=\"w-8 h-8 text-gray-400\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\"/>
                                    </svg>
                                </div>
                            ";
            }
            // line 109
            yield "                            <div>
                                <div class=\"font-medium text-gray-900\">";
            // line 110
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 110), "html", null, true);
            yield "</div>
                                <div class=\"text-sm text-gray-500\">";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "slug", [], "any", false, false, false, 111), "html", null, true);
            yield "</div>
                            </div>
                        </div>
                    </td>
                    <td class=\"px-6 py-4 text-sm text-gray-900\">";
            // line 115
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 115), "html", null, true);
            yield "</td>
                    <td class=\"px-6 py-4\">
                        ";
            // line 117
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["article"], "status", [], "any", false, false, false, 117) == "published")) {
                // line 118
                yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                ✓ Publicado
                            </span>
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 121
$context["article"], "status", [], "any", false, false, false, 121) == "approved")) {
                // line 122
                yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                ✓ Aprobado
                            </span>
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 125
$context["article"], "status", [], "any", false, false, false, 125) == "draft")) {
                // line 126
                yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                ⚠ Borrador
                            </span>
                        ";
            } else {
                // line 130
                yield "                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                ✗ Rechazado
                            </span>
                        ";
            }
            // line 134
            yield "                    </td>
                    <td class=\"px-6 py-4 text-sm text-gray-900\">";
            // line 135
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "views", [], "any", false, false, false, 135), "html", null, true);
            yield "</td>
                    <td class=\"px-6 py-4\">
                        ";
            // line 137
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedOnFacebook", [], "any", false, false, false, 137)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 138
                yield "                            <span class=\"text-green-600\">✓</span>
                        ";
            } else {
                // line 140
                yield "                            <span class=\"text-gray-400\">-</span>
                        ";
            }
            // line 142
            yield "                    </td>
                    <td class=\"px-6 py-4 text-sm text-gray-500\">
                        ";
            // line 144
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedAt", [], "any", false, false, false, 144)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedAt", [], "any", false, false, false, 144), "d/m/Y"), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "createdAt", [], "any", false, false, false, 144), "d/m/Y"), "html", null, true)));
            yield "
                    </td>
                    <td class=\"px-6 py-4 text-right text-sm font-medium space-x-2\">
                        <a href=\"";
            // line 147
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "id", [], "any", false, false, false, 147)]), "html", null, true);
            yield "\" class=\"text-blue-600 hover:text-blue-900\">Ver</a>
                        <a href=\"";
            // line 148
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "id", [], "any", false, false, false, 148)]), "html", null, true);
            yield "\" class=\"text-orange-600 hover:text-orange-900\">Editar</a>
                        <form method=\"post\" action=\"";
            // line 149
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "id", [], "any", false, false, false, 149)]), "html", null, true);
            yield "\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro?')\">
                            <input type=\"hidden\" name=\"_token\" value=\"";
            // line 150
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-blog-" . CoreExtension::getAttribute($this->env, $this->source, $context["article"], "id", [], "any", false, false, false, 150))), "html", null, true);
            yield "\">
                            <button type=\"submit\" class=\"text-red-600 hover:text-red-900\">Eliminar</button>
                        </form>
                    </td>
                </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 155
        if (!$context['_iterated']) {
            // line 156
            yield "                <tr>
                    <td colspan=\"7\" class=\"px-6 py-8 text-center text-gray-500\">
                        No hay artículos que mostrar
                    </td>
                </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['article'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 162
        yield "            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    ";
        // line 167
        if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 167, $this->source); })()) > 1)) {
            // line 168
            yield "    <div class=\"flex justify-center gap-2\">
        ";
            // line 169
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(1, (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 169, $this->source); })())));
            foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
                // line 170
                yield "            <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_blog_list", ["page" => $context["page"], "status" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 170, $this->source); })()), "status", [], "any", false, false, false, 170), "category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 170, $this->source); })()), "category", [], "any", false, false, false, 170), "search" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 170, $this->source); })()), "search", [], "any", false, false, false, 170)]), "html", null, true);
                yield "\"
               class=\"px-4 py-2 rounded-lg ";
                // line 171
                if (($context["page"] == (isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 171, $this->source); })()))) {
                    yield "bg-orange-600 text-white";
                } else {
                    yield "bg-white text-gray-700 hover:bg-gray-100";
                }
                yield "\">
                ";
                // line 172
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["page"], "html", null, true);
                yield "
            </a>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['page'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 175
            yield "    </div>
    ";
        }
        // line 177
        yield "</div>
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
        return "admin/blog/index.html.twig";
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
        return array (  453 => 177,  449 => 175,  440 => 172,  432 => 171,  427 => 170,  423 => 169,  420 => 168,  418 => 167,  411 => 162,  400 => 156,  398 => 155,  388 => 150,  384 => 149,  380 => 148,  376 => 147,  370 => 144,  366 => 142,  362 => 140,  358 => 138,  356 => 137,  351 => 135,  348 => 134,  342 => 130,  336 => 126,  334 => 125,  329 => 122,  327 => 121,  322 => 118,  320 => 117,  315 => 115,  308 => 111,  304 => 110,  301 => 109,  293 => 103,  285 => 101,  283 => 100,  278 => 97,  273 => 96,  246 => 71,  231 => 69,  227 => 68,  215 => 61,  209 => 60,  203 => 59,  197 => 58,  188 => 52,  176 => 43,  169 => 39,  162 => 35,  155 => 31,  140 => 19,  135 => 17,  128 => 12,  115 => 11,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestión Blog{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Contenido</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Blog</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Gestión del Blog</h1>
            <p class=\"text-gray-600 mt-1\">{{ stats.total }} artículos totales</p>
        </div>
        <a href=\"{{ path('admin_blog_create') }}\" class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium inline-flex items-center gap-2\">
            <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4v16m8-8H4\"/>
            </svg>
            Nuevo Artículo
        </a>
    </div>

    <!-- Stats -->
    <div class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Total</div>
            <div class=\"text-3xl font-bold text-gray-900 mt-2\">{{ stats.total }}</div>
        </div>
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Publicados</div>
            <div class=\"text-3xl font-bold text-green-600 mt-2\">{{ stats.published }}</div>
        </div>
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Borrador</div>
            <div class=\"text-3xl font-bold text-yellow-600 mt-2\">{{ stats.draft }}</div>
        </div>
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"text-sm font-medium text-gray-600\">Rechazados</div>
            <div class=\"text-3xl font-bold text-red-600 mt-2\">{{ stats.rejected }}</div>
        </div>
    </div>

    <!-- Filters -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"grid grid-cols-1 md:grid-cols-4 gap-4\">
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                <input type=\"text\" name=\"search\" value=\"{{ filters.search }}\" placeholder=\"Buscar...\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
            </div>
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                <select name=\"status\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"\">Todos</option>
                    <option value=\"published\" {% if filters.status == 'published' %}selected{% endif %}>Publicado</option>
                    <option value=\"draft\" {% if filters.status == 'draft' %}selected{% endif %}>Borrador</option>
                    <option value=\"approved\" {% if filters.status == 'approved' %}selected{% endif %}>Aprobado</option>
                    <option value=\"rejected\" {% if filters.status == 'rejected' %}selected{% endif %}>Rechazado</option>
                </select>
            </div>
            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Categoría</label>
                <select name=\"category\" class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\">
                    <option value=\"\">Todas</option>
                    {% for cat in categories %}
                        <option value=\"{{ cat }}\" {% if filters.category == cat %}selected{% endif %}>{{ cat }}</option>
                    {% endfor %}
                </select>
            </div>
            <div class=\"flex items-end\">
                <button type=\"submit\" class=\"w-full px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition\">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Articles List -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <table class=\"min-w-full divide-y divide-gray-200\">
            <thead class=\"bg-gray-50\">
                <tr>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Artículo</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Categoría</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Estado</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Vistas</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Facebook</th>
                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Fecha</th>
                    <th class=\"px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                </tr>
            </thead>
            <tbody class=\"bg-white divide-y divide-gray-200\">
                {% for article in articles %}
                <tr class=\"hover:bg-gray-50\">
                    <td class=\"px-6 py-4\">
                        <div class=\"flex items-center\">
                            {% if article.imagePath %}
                                <img src=\"{{ article.imagePath }}\" alt=\"{{ article.imageAlt }}\" class=\"w-16 h-16 object-cover rounded mr-4\">
                            {% else %}
                                <div class=\"w-16 h-16 bg-gray-200 rounded mr-4 flex items-center justify-center\">
                                    <svg class=\"w-8 h-8 text-gray-400\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\"/>
                                    </svg>
                                </div>
                            {% endif %}
                            <div>
                                <div class=\"font-medium text-gray-900\">{{ article.title }}</div>
                                <div class=\"text-sm text-gray-500\">{{ article.slug }}</div>
                            </div>
                        </div>
                    </td>
                    <td class=\"px-6 py-4 text-sm text-gray-900\">{{ article.category }}</td>
                    <td class=\"px-6 py-4\">
                        {% if article.status == 'published' %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                ✓ Publicado
                            </span>
                        {% elseif article.status == 'approved' %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                ✓ Aprobado
                            </span>
                        {% elseif article.status == 'draft' %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                                ⚠ Borrador
                            </span>
                        {% else %}
                            <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                ✗ Rechazado
                            </span>
                        {% endif %}
                    </td>
                    <td class=\"px-6 py-4 text-sm text-gray-900\">{{ article.views }}</td>
                    <td class=\"px-6 py-4\">
                        {% if article.publishedOnFacebook %}
                            <span class=\"text-green-600\">✓</span>
                        {% else %}
                            <span class=\"text-gray-400\">-</span>
                        {% endif %}
                    </td>
                    <td class=\"px-6 py-4 text-sm text-gray-500\">
                        {{ article.publishedAt ? article.publishedAt|date('d/m/Y') : article.createdAt|date('d/m/Y') }}
                    </td>
                    <td class=\"px-6 py-4 text-right text-sm font-medium space-x-2\">
                        <a href=\"{{ path('admin_blog_show', {id: article.id}) }}\" class=\"text-blue-600 hover:text-blue-900\">Ver</a>
                        <a href=\"{{ path('admin_blog_edit', {id: article.id}) }}\" class=\"text-orange-600 hover:text-orange-900\">Editar</a>
                        <form method=\"post\" action=\"{{ path('admin_blog_delete', {id: article.id}) }}\" class=\"inline\" onsubmit=\"return confirm('¿Estás seguro?')\">
                            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete-blog-' ~ article.id) }}\">
                            <button type=\"submit\" class=\"text-red-600 hover:text-red-900\">Eliminar</button>
                        </form>
                    </td>
                </tr>
                {% else %}
                <tr>
                    <td colspan=\"7\" class=\"px-6 py-8 text-center text-gray-500\">
                        No hay artículos que mostrar
                    </td>
                </tr>
                {% endfor %}
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    {% if totalPages > 1 %}
    <div class=\"flex justify-center gap-2\">
        {% for page in 1..totalPages %}
            <a href=\"{{ path('admin_blog_list', {page: page, status: filters.status, category: filters.category, search: filters.search}) }}\"
               class=\"px-4 py-2 rounded-lg {% if page == currentPage %}bg-orange-600 text-white{% else %}bg-white text-gray-700 hover:bg-gray-100{% endif %}\">
                {{ page }}
            </a>
        {% endfor %}
    </div>
    {% endif %}
</div>
{% endblock %}
", "admin/blog/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/blog/index.html.twig");
    }
}
