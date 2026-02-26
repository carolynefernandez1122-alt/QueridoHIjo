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

/* admin/admins/index.html.twig */
class __TwigTemplate_b63b824d35f9e34e87f035d411213318 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admins/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admins/index.html.twig"));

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

        yield "Administradores";
        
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
        yield "    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Administradores</span>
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
    <!-- Page Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Administradores</h1>
            <p class=\"text-gray-600 mt-1\">";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 17, $this->source); })()), "html", null, true);
        yield " administrador(es) encontrado(s)</p>
        </div>
        <a
            href=\"";
        // line 20
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admin_create");
        yield "\"
            class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
        >
            + Nuevo administrador
        </a>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Total</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 38, $this->source); })()), "total", [], "any", false, false, false, 38), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Activos</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 52, $this->source); })()), "active", [], "any", false, false, false, 52), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Inactivos</p>
                    <p class=\"text-2xl font-bold text-gray-900\">";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 66, $this->source); })()), "inactive", [], "any", false, false, false, 66), "html", null, true);
        yield "</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"";
        // line 82
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 82, $this->source); })()), "html", null, true);
        yield "\"
                        placeholder=\"Nombre, email...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Active Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                    <select
                        name=\"active\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todos</option>
                        <option value=\"1\" ";
        // line 96
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 96, $this->source); })()), "active", [], "any", false, false, false, 96) == "1")) ? ("selected") : (""));
        yield ">Activos</option>
                        <option value=\"0\" ";
        // line 97
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 97, $this->source); })()), "active", [], "any", false, false, false, 97) == "0")) ? ("selected") : (""));
        yield ">Inactivos</option>
                    </select>
                </div>
            </div>

            <div class=\"flex gap-3\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    Filtrar
                </button>
                <a
                    href=\"";
        // line 110
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins");
        yield "\"
                    class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                >
                    Restablecer
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Nombre</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Email</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Estado</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Última conexión</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Creado el</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    ";
        // line 135
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["admins"]) || array_key_exists("admins", $context) ? $context["admins"] : (function () { throw new RuntimeError('Variable "admins" does not exist.', 135, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["admin"]) {
            // line 136
            yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #";
            // line 138
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "id", [], "any", false, false, false, 138), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"flex items-center gap-3\">
                                    <div class=\"w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center font-semibold text-orange-700 text-sm\">
                                        ";
            // line 143
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "firstName", [], "any", false, false, false, 143))), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "lastName", [], "any", false, false, false, 143))), "html", null, true);
            yield "
                                    </div>
                                    <div>
                                        <p class=\"text-sm font-medium text-gray-900\">";
            // line 146
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "firstName", [], "any", false, false, false, 146), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "lastName", [], "any", false, false, false, 146), "html", null, true);
            yield "</p>
                                    </div>
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 151
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "email", [], "any", false, false, false, 151), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
            // line 154
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "isActive", [], "any", false, false, false, 154)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 155
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Activo
                                    </span>
                                ";
            } else {
                // line 159
                yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Inactivo
                                    </span>
                                ";
            }
            // line 163
            yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 165
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "lastLoginAt", [], "any", false, false, false, 165)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "lastLoginAt", [], "any", false, false, false, 165), "d/m/Y H:i"), "html", null, true)) : ("Nunca"));
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 168
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "createdAt", [], "any", false, false, false, 168), "d/m/Y"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"";
            // line 172
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admin_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["admin"], "id", [], "any", false, false, false, 172)]), "html", null, true);
            yield "\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Ver detalles →
                                </a>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 179
        if (!$context['_iterated']) {
            // line 180
            yield "                        <tr>
                            <td colspan=\"7\" class=\"px-6 py-12 text-center text-gray-500\">
                                Ningún administrador encontrado
                            </td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['admin'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 186
        yield "                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        ";
        // line 191
        if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 191, $this->source); })()) > 1)) {
            // line 192
            yield "            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Elementos por página:</label>
                    <select
                        onchange=\"window.location.href = '";
            // line 196
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 196, $this->source); })()), ["page" => 1, "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 196, $this->source); })())])), "html", null, true);
            yield "&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" ";
            // line 199
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 199, $this->source); })()) == 10)) ? ("selected") : (""));
            yield ">10</option>
                        <option value=\"25\" ";
            // line 200
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 200, $this->source); })()) == 25)) ? ("selected") : (""));
            yield ">25</option>
                        <option value=\"50\" ";
            // line 201
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 201, $this->source); })()) == 50)) ? ("selected") : (""));
            yield ">50</option>
                        <option value=\"100\" ";
            // line 202
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 202, $this->source); })()) == 100)) ? ("selected") : (""));
            yield ">100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    ";
            // line 207
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 207, $this->source); })()) > 1)) {
                // line 208
                yield "                        <a
                            href=\"";
                // line 209
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 209, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 209, $this->source); })()) - 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 209, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 209, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Anterior
                        </a>
                    ";
            }
            // line 215
            yield "
                    <span class=\"px-4 py-2 text-gray-600\">
                        Página ";
            // line 217
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 217, $this->source); })()), "html", null, true);
            yield " de ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 217, $this->source); })()), "html", null, true);
            yield "
                    </span>

                    ";
            // line 220
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 220, $this->source); })()) < (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 220, $this->source); })()))) {
                // line 221
                yield "                        <a
                            href=\"";
                // line 222
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 222, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 222, $this->source); })()) + 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 222, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 222, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Siguiente →
                        </a>
                    ";
            }
            // line 228
            yield "                </div>
            </div>
        ";
        }
        // line 231
        yield "    </div>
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
        return "admin/admins/index.html.twig";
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
        return array (  462 => 231,  457 => 228,  448 => 222,  445 => 221,  443 => 220,  435 => 217,  431 => 215,  422 => 209,  419 => 208,  417 => 207,  409 => 202,  405 => 201,  401 => 200,  397 => 199,  391 => 196,  385 => 192,  383 => 191,  376 => 186,  365 => 180,  363 => 179,  351 => 172,  344 => 168,  338 => 165,  334 => 163,  328 => 159,  322 => 155,  320 => 154,  314 => 151,  304 => 146,  297 => 143,  289 => 138,  285 => 136,  280 => 135,  252 => 110,  236 => 97,  232 => 96,  215 => 82,  196 => 66,  179 => 52,  162 => 38,  141 => 20,  135 => 17,  128 => 12,  115 => 11,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Administradores{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Sistema</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Administradores</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Page Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Administradores</h1>
            <p class=\"text-gray-600 mt-1\">{{ total }} administrador(es) encontrado(s)</p>
        </div>
        <a
            href=\"{{ path('admin_admin_create') }}\"
            class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
        >
            + Nuevo administrador
        </a>
    </div>

    <!-- Stats Cards -->
    <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Total</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.total }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-green-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Activos</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.active }}</p>
                </div>
            </div>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6\">
            <div class=\"flex items-center gap-4\">
                <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center\">
                    <svg class=\"w-6 h-6 text-red-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636\"/>
                    </svg>
                </div>
                <div>
                    <p class=\"text-sm font-medium text-gray-600\">Inactivos</p>
                    <p class=\"text-2xl font-bold text-gray-900\">{{ stats.inactive }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"{{ search }}\"
                        placeholder=\"Nombre, email...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- Active Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Estado</label>
                    <select
                        name=\"active\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todos</option>
                        <option value=\"1\" {{ filters.active == '1' ? 'selected' : '' }}>Activos</option>
                        <option value=\"0\" {{ filters.active == '0' ? 'selected' : '' }}>Inactivos</option>
                    </select>
                </div>
            </div>

            <div class=\"flex gap-3\">
                <button
                    type=\"submit\"
                    class=\"px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium\"
                >
                    Filtrar
                </button>
                <a
                    href=\"{{ path('admin_admins') }}\"
                    class=\"px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium\"
                >
                    Restablecer
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full\">
                <thead class=\"bg-gray-50 border-b border-gray-200\">
                    <tr>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Nombre</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Email</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Estado</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Última conexión</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Creado el</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    {% for admin in admins %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #{{ admin.id }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"flex items-center gap-3\">
                                    <div class=\"w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center font-semibold text-orange-700 text-sm\">
                                        {{ admin.firstName|first|upper }}{{ admin.lastName|first|upper }}
                                    </div>
                                    <div>
                                        <p class=\"text-sm font-medium text-gray-900\">{{ admin.firstName }} {{ admin.lastName }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ admin.email }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if admin.isActive %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        Activo
                                    </span>
                                {% else %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800\">
                                        Inactivo
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ admin.lastLoginAt ? admin.lastLoginAt|date('d/m/Y H:i') : 'Nunca' }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ admin.createdAt|date('d/m/Y') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"{{ path('admin_admin_show', {id: admin.id}) }}\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Ver detalles →
                                </a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"7\" class=\"px-6 py-12 text-center text-gray-500\">
                                Ningún administrador encontrado
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        {% if totalPages > 1 %}
            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Elementos por página:</label>
                    <select
                        onchange=\"window.location.href = '{{ path('admin_admins', filters|merge({page: 1, search: search})) }}&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" {{ perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value=\"25\" {{ perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value=\"50\" {{ perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value=\"100\" {{ perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    {% if page > 1 %}
                        <a
                            href=\"{{ path('admin_admins', filters|merge({page: page - 1, per_page: perPage, search: search})) }}\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Anterior
                        </a>
                    {% endif %}

                    <span class=\"px-4 py-2 text-gray-600\">
                        Página {{ page }} de {{ totalPages }}
                    </span>

                    {% if page < totalPages %}
                        <a
                            href=\"{{ path('admin_admins', filters|merge({page: page + 1, per_page: perPage, search: search})) }}\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Siguiente →
                        </a>
                    {% endif %}
                </div>
            </div>
        {% endif %}
    </div>
</div>
{% endblock %}
", "admin/admins/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/admins/index.html.twig");
    }
}
