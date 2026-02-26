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

/* admin/families/index.html.twig */
class __TwigTemplate_5a4d057ff56dd6a8733cef50adfbc9e9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/families/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/families/index.html.twig"));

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

        yield "Familias";
        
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
        yield "    <span class=\"text-gray-400\">Usuarios</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Familias</span>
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
            <h1 class=\"text-3xl font-bold text-gray-900\">Familias</h1>
            <p class=\"text-gray-600 mt-1\">";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 17, $this->source); })()), "html", null, true);
        yield " familia(s) encontrada(s)</p>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 31, $this->source); })()), "html", null, true);
        yield "\"
                        placeholder=\"Nombre, email, ciudad...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- City Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Ciudad</label>
                    <select
                        name=\"city\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todas las ciudades</option>
                        ";
        // line 45
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cities"]) || array_key_exists("cities", $context) ? $context["cities"] : (function () { throw new RuntimeError('Variable "cities" does not exist.', 45, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["city_option"]) {
            // line 46
            yield "                            <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["city_option"], "html", null, true);
            yield "\" ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 46, $this->source); })()), "city", [], "any", false, false, false, 46) == $context["city_option"])) ? ("selected") : (""));
            yield ">
                                ";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["city_option"], "html", null, true);
            yield "
                            </option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['city_option'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 50
        yield "                    </select>
                </div>

                <!-- Service Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Servicio buscado</label>
                    <select
                        name=\"service\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todos los servicios</option>
                        ";
        // line 61
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["availableServices"]) || array_key_exists("availableServices", $context) ? $context["availableServices"] : (function () { throw new RuntimeError('Variable "availableServices" does not exist.', 61, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
            // line 62
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "\" ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 62, $this->source); })()), "service", [], "any", false, false, false, 62) == $context["service"])) ? ("selected") : (""));
            yield ">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "</option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['service'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 64
        yield "                    </select>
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
        // line 76
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families");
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
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Ciudad</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Teléfono</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Inscrito el</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    ";
        // line 101
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["families"]) || array_key_exists("families", $context) ? $context["families"] : (function () { throw new RuntimeError('Variable "families" does not exist.', 101, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["family"]) {
            // line 102
            yield "                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #";
            // line 104
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["family"], "id", [], "any", false, false, false, 104), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"flex items-center gap-3\">
                                    <div class=\"w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center font-semibold text-purple-700 text-sm\">
                                        ";
            // line 109
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["family"], "firstName", [], "any", false, false, false, 109))), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["family"], "lastName", [], "any", false, false, false, 109))), "html", null, true);
            yield "
                                    </div>
                                    <div>
                                        <p class=\"text-sm font-medium text-gray-900\">";
            // line 112
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["family"], "fullName", [], "any", false, false, false, 112), "html", null, true);
            yield "</p>
                                    </div>
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 117
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["family"], "email", [], "any", false, false, false, 117), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 120
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["family"], "city", [], "any", true, true, false, 120) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["family"], "city", [], "any", false, false, false, 120)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["family"], "city", [], "any", false, false, false, 120), "html", null, true)) : ("-"));
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 123
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["family"], "phone", [], "any", true, true, false, 123) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["family"], "phone", [], "any", false, false, false, 123)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["family"], "phone", [], "any", false, false, false, 123), "html", null, true)) : ("-"));
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                ";
            // line 126
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["family"], "createdAt", [], "any", false, false, false, 126), "d/m/Y"), "html", null, true);
            yield "
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"";
            // line 130
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_family_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["family"], "id", [], "any", false, false, false, 130)]), "html", null, true);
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
        // line 137
        if (!$context['_iterated']) {
            // line 138
            yield "                        <tr>
                            <td colspan=\"7\" class=\"px-6 py-12 text-center text-gray-500\">
                                Ninguna familia encontrada
                            </td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['family'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 144
        yield "                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        ";
        // line 149
        if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 149, $this->source); })()) > 1)) {
            // line 150
            yield "            <div class=\"px-6 py-4 border-t border-gray-200 flex items-center justify-between\">
                <div class=\"flex items-center gap-2\">
                    <label class=\"text-sm text-gray-600\">Elementos por página:</label>
                    <select
                        onchange=\"window.location.href = '";
            // line 154
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 154, $this->source); })()), ["page" => 1, "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 154, $this->source); })())])), "html", null, true);
            yield "&per_page=' + this.value\"
                        class=\"px-3 py-1 border border-gray-300 rounded-lg text-sm\"
                    >
                        <option value=\"10\" ";
            // line 157
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 157, $this->source); })()) == 10)) ? ("selected") : (""));
            yield ">10</option>
                        <option value=\"25\" ";
            // line 158
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 158, $this->source); })()) == 25)) ? ("selected") : (""));
            yield ">25</option>
                        <option value=\"50\" ";
            // line 159
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 159, $this->source); })()) == 50)) ? ("selected") : (""));
            yield ">50</option>
                        <option value=\"100\" ";
            // line 160
            yield ((((isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 160, $this->source); })()) == 100)) ? ("selected") : (""));
            yield ">100</option>
                    </select>
                </div>

                <div class=\"flex gap-2\">
                    ";
            // line 165
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 165, $this->source); })()) > 1)) {
                // line 166
                yield "                        <a
                            href=\"";
                // line 167
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 167, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 167, $this->source); })()) - 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 167, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 167, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition\"
                        >
                            ← Anterior
                        </a>
                    ";
            }
            // line 173
            yield "
                    <span class=\"px-4 py-2 text-gray-600\">
                        Página ";
            // line 175
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 175, $this->source); })()), "html", null, true);
            yield " de ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 175, $this->source); })()), "html", null, true);
            yield "
                    </span>

                    ";
            // line 178
            if (((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 178, $this->source); })()) < (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 178, $this->source); })()))) {
                // line 179
                yield "                        <a
                            href=\"";
                // line 180
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families", Twig\Extension\CoreExtension::merge((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 180, $this->source); })()), ["page" => ((isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 180, $this->source); })()) + 1), "per_page" => (isset($context["perPage"]) || array_key_exists("perPage", $context) ? $context["perPage"] : (function () { throw new RuntimeError('Variable "perPage" does not exist.', 180, $this->source); })()), "search" => (isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 180, $this->source); })())])), "html", null, true);
                yield "\"
                            class=\"px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition\"
                        >
                            Siguiente →
                        </a>
                    ";
            }
            // line 186
            yield "                </div>
            </div>
        ";
        }
        // line 189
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
        return "admin/families/index.html.twig";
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
        return array (  429 => 189,  424 => 186,  415 => 180,  412 => 179,  410 => 178,  402 => 175,  398 => 173,  389 => 167,  386 => 166,  384 => 165,  376 => 160,  372 => 159,  368 => 158,  364 => 157,  358 => 154,  352 => 150,  350 => 149,  343 => 144,  332 => 138,  330 => 137,  318 => 130,  311 => 126,  305 => 123,  299 => 120,  293 => 117,  285 => 112,  278 => 109,  270 => 104,  266 => 102,  261 => 101,  233 => 76,  219 => 64,  206 => 62,  202 => 61,  189 => 50,  180 => 47,  173 => 46,  169 => 45,  152 => 31,  135 => 17,  128 => 12,  115 => 11,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Familias{% endblock %}

{% block breadcrumb %}
    <span class=\"text-gray-400\">Usuarios</span>
    <span class=\"text-gray-400 mx-2\">/</span>
    <span class=\"font-medium text-orange-600\">Familias</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\">
    <!-- Page Header -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">Familias</h1>
            <p class=\"text-gray-600 mt-1\">{{ total }} familia(s) encontrada(s)</p>
        </div>
    </div>

    <!-- Filters Card -->
    <div class=\"bg-white rounded-lg shadow p-6\">
        <form method=\"get\" class=\"space-y-4\">
            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-4\">
                <!-- Search -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Búsqueda</label>
                    <input
                        type=\"text\"
                        name=\"search\"
                        value=\"{{ search }}\"
                        placeholder=\"Nombre, email, ciudad...\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                </div>

                <!-- City Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Ciudad</label>
                    <select
                        name=\"city\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todas las ciudades</option>
                        {% for city_option in cities %}
                            <option value=\"{{ city_option }}\" {{ filters.city == city_option ? 'selected' : '' }}>
                                {{ city_option }}
                            </option>
                        {% endfor %}
                    </select>
                </div>

                <!-- Service Filter -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Servicio buscado</label>
                    <select
                        name=\"service\"
                        class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent\"
                    >
                        <option value=\"\">Todos los servicios</option>
                        {% for service in availableServices %}
                        <option value=\"{{ service }}\" {{ filters.service == service ? 'selected' : '' }}>{{ service }}</option>
                        {% endfor %}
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
                    href=\"{{ path('admin_families') }}\"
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
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Ciudad</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Teléfono</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Inscrito el</th>
                        <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">Acciones</th>
                    </tr>
                </thead>
                <tbody class=\"bg-white divide-y divide-gray-200\">
                    {% for family in families %}
                        <tr class=\"hover:bg-gray-50\">
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">
                                #{{ family.id }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"flex items-center gap-3\">
                                    <div class=\"w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center font-semibold text-purple-700 text-sm\">
                                        {{ family.firstName|first|upper }}{{ family.lastName|first|upper }}
                                    </div>
                                    <div>
                                        <p class=\"text-sm font-medium text-gray-900\">{{ family.fullName }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ family.email }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ family.city ?? '-' }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ family.phone ?? '-' }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-600\">
                                {{ family.createdAt|date('d/m/Y') }}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <a
                                    href=\"{{ path('admin_family_show', {id: family.id}) }}\"
                                    class=\"text-orange-600 hover:text-orange-900 font-medium\"
                                >
                                    Ver detalles →
                                </a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"7\" class=\"px-6 py-12 text-center text-gray-500\">
                                Ninguna familia encontrada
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
                        onchange=\"window.location.href = '{{ path('admin_families', filters|merge({page: 1, search: search})) }}&per_page=' + this.value\"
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
                            href=\"{{ path('admin_families', filters|merge({page: page - 1, per_page: perPage, search: search})) }}\"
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
                            href=\"{{ path('admin_families', filters|merge({page: page + 1, per_page: perPage, search: search})) }}\"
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
", "admin/families/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/families/index.html.twig");
    }
}
