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

/* admin/insurances/index.html.twig */
class __TwigTemplate_c1b6e36ece20118131b7fe5f8806d148 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/insurances/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/insurances/index.html.twig"));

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

        yield "Gestión de Seguros";
        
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
        yield "    <span class=\"font-medium text-orange-600\">Seguros</span>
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
        yield "<div class=\"space-y-6\" x-data=\"insuranceAdmin()\">
    <!-- En-tête -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">🛡️ Gestión de Seguros</h1>
            <p class=\"text-gray-600 mt-1\">Verificación de certificados de seguros de cuidadores</p>
        </div>
    </div>
    <!-- Estadísticas -->
    <div class=\"grid grid-cols-1 md:grid-cols-5 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-blue-500\">
                <p class=\"text-sm font-medium text-gray-600\">Total con seguro</p>
                <p class=\"text-3xl font-bold text-gray-900 mt-1\">";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 22, $this->source); })()), "total", [], "any", false, false, false, 22), "html", null, true);
        yield "</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-amber-500\">
                <p class=\"text-sm font-medium text-gray-600\">Pendientes verificación</p>
                <p class=\"text-3xl font-bold text-amber-600 mt-1\">";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 27, $this->source); })()), "pending", [], "any", false, false, false, 27), "html", null, true);
        yield "</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-green-500\">
                <p class=\"text-sm font-medium text-gray-600\">Verificados</p>
                <p class=\"text-3xl font-bold text-green-600 mt-1\">";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 32, $this->source); })()), "verified", [], "any", false, false, false, 32), "html", null, true);
        yield "</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-red-500\">
                <p class=\"text-sm font-medium text-gray-600\">Expirados</p>
                <p class=\"text-3xl font-bold text-red-600 mt-1\">";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 37, $this->source); })()), "expired", [], "any", false, false, false, 37), "html", null, true);
        yield "</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-orange-500\">
                <p class=\"text-sm font-medium text-gray-600\">Expiran pronto (30d)</p>
                <p class=\"text-3xl font-bold text-orange-600 mt-1\">";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 42, $this->source); })()), "expiringSoon", [], "any", false, false, false, 42), "html", null, true);
        yield "</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class=\"bg-white rounded-lg shadow-sm p-4\">
            <div class=\"flex flex-wrap gap-2\">
                <button @click=\"filter = 'all'\"
                        :class=\"filter === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Todos (";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 52, $this->source); })()), "total", [], "any", false, false, false, 52), "html", null, true);
        yield ")
                </button>
                <button @click=\"filter = 'pending'\"
                        :class=\"filter === 'pending' ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Pendientes (";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 57, $this->source); })()), "pending", [], "any", false, false, false, 57), "html", null, true);
        yield ")
                </button>
                <button @click=\"filter = 'verified'\"
                        :class=\"filter === 'verified' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Verificados (";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 62, $this->source); })()), "verified", [], "any", false, false, false, 62), "html", null, true);
        yield ")
                </button>
                <button @click=\"filter = 'expired'\"
                        :class=\"filter === 'expired' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Expirados (";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 67, $this->source); })()), "expired", [], "any", false, false, false, 67), "html", null, true);
        yield ")
                </button>
        </div>
    </div>

    <!-- Liste des cuidadores -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h2 class=\"text-lg font-semibold text-gray-900\">Todos los seguros</h2>
        </div>

        ";
        // line 78
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["caregivers"]) || array_key_exists("caregivers", $context) ? $context["caregivers"] : (function () { throw new RuntimeError('Variable "caregivers" does not exist.', 78, $this->source); })())) > 0)) {
            // line 79
            yield "            <div class=\"overflow-x-auto\">
                <table class=\"min-w-full divide-y divide-gray-200\">
                    <thead class=\"bg-gray-50\">
                        <tr>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cuidador
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Compañía
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Expiración
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cobertura
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Estado
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class=\"bg-white divide-y divide-gray-200\">
                        ";
            // line 104
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["caregivers"]) || array_key_exists("caregivers", $context) ? $context["caregivers"] : (function () { throw new RuntimeError('Variable "caregivers" does not exist.', 104, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["caregiver"]) {
                // line 105
                yield "                        <tr class=\"hover:bg-gray-50\"
                            x-show=\"shouldShow(";
                // line 106
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "isInsuranceVerified", [], "any", false, false, false, 106)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                yield ", ";
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "isInsuranceValid", [], "any", false, false, false, 106)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                yield ")\">
                            <td class=\"px-6 py-4\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    ";
                // line 109
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "firstName", [], "any", false, false, false, 109), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "lastName", [], "any", false, false, false, 109), "html", null, true);
                yield "
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    ";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "email", [], "any", false, false, false, 112), "html", null, true);
                yield "
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm text-gray-900\">
                                    ";
                // line 117
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceCompany", [], "any", true, true, false, 117) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceCompany", [], "any", false, false, false, 117)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceCompany", [], "any", false, false, false, 117), "html", null, true)) : ("-"));
                yield "
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm ";
                // line 121
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "isInsuranceValid", [], "any", false, false, false, 121)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "text-gray-900";
                } else {
                    yield "text-red-600 font-semibold";
                }
                yield "\">
                                    ";
                // line 122
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceExpiryDate", [], "any", false, false, false, 122), "d/m/Y"), "html", null, true);
                yield "
                                </div>
                                ";
                // line 124
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "isInsuranceValid", [], "any", false, false, false, 124)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 125
                    yield "                                    <span class=\"text-xs text-red-600\">Expirado</span>
                                ";
                }
                // line 127
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm text-gray-900\">
                                    ";
                // line 130
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceCoverageAmount", [], "any", false, false, false, 130)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 131
                    yield "                                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceCoverageAmount", [], "any", false, false, false, 131), 0, ",", "."), "html", null, true);
                    yield "€
                                    ";
                } else {
                    // line 133
                    yield "                                        -
                                    ";
                }
                // line 135
                yield "                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                ";
                // line 138
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "isInsuranceVerified", [], "any", false, false, false, 138)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 139
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        ✓ Verificado
                                    </span>
                                    ";
                    // line 142
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceVerifiedAt", [], "any", false, false, false, 142)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 143
                        yield "                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            ";
                        // line 144
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "insuranceVerifiedAt", [], "any", false, false, false, 144), "d/m/Y"), "html", null, true);
                        yield "
                                        </div>
                                    ";
                    }
                    // line 147
                    yield "                                ";
                } else {
                    // line 148
                    yield "                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800\">
                                        ⏳ Pendiente
                                    </span>
                                ";
                }
                // line 152
                yield "                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <button @click=\"viewCertificate(";
                // line 154
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "id", [], "any", false, false, false, 154), "html", null, true);
                yield ")\"
                                        class=\"text-blue-600 hover:text-blue-900 mr-3\">
                                    👁️ Ver
                                </button>
                                ";
                // line 158
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "isInsuranceVerified", [], "any", false, false, false, 158)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 159
                    yield "                                    <button @click=\"openVerifyModal(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "id", [], "any", false, false, false, 159), "html", null, true);
                    yield ", '";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "firstName", [], "any", false, false, false, 159), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "lastName", [], "any", false, false, false, 159), "html", null, true);
                    yield "')\"
                                            class=\"text-green-600 hover:text-green-900 mr-3\">
                                        ✓ Verificar
                                    </button>
                                    <button @click=\"openRejectModal(";
                    // line 163
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "id", [], "any", false, false, false, 163), "html", null, true);
                    yield ", '";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "firstName", [], "any", false, false, false, 163), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["caregiver"], "lastName", [], "any", false, false, false, 163), "html", null, true);
                    yield "')\"
                                            class=\"text-red-600 hover:text-red-900\">
                                        ✗ Rechazar
                                    </button>
                                ";
                }
                // line 168
                yield "                            </td>
                        </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['caregiver'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 171
            yield "                    </tbody>
                </table>
            </div>
        ";
        } else {
            // line 175
            yield "            <div class=\"p-12 text-center\">
                <div class=\"text-6xl mb-4\">🛡️</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">No hay seguros cargados</h3>
                <p class=\"text-gray-600\">
                    Cuando los cuidadores suban sus certificados de seguro, aparecerán aquí.
                </p>
            </div>
        ";
        }
        // line 183
        yield "    </div>

    <!-- Modal Ver Certificado -->
    <div x-show=\"showCertificateModal\"
         x-cloak
         @click.self=\"showCertificateModal = false\"
         class=\"fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto\">
            <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
                <h3 class=\"text-lg font-bold\">📄 Certificado de Seguro</h3>
                <button @click=\"showCertificateModal = false\" class=\"text-white hover:text-gray-200\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                    </svg>
                </button>
            </div>
            <div class=\"p-6\">
                <div x-show=\"certificateData\" class=\"space-y-4\">
                    <!-- Info del cuidador -->
                    <div class=\"bg-gray-50 rounded-lg p-4\">
                        <h4 class=\"font-semibold text-gray-900 mb-2\">Información del cuidador</h4>
                        <div class=\"grid grid-cols-2 gap-2 text-sm\">
                            <div><span class=\"font-medium\">Nombre:</span> <span x-text=\"certificateData?.caregiver?.name\"></span></div>
                            <div><span class=\"font-medium\">Email:</span> <span x-text=\"certificateData?.caregiver?.email\"></span></div>
                            <div><span class=\"font-medium\">Teléfono:</span> <span x-text=\"certificateData?.caregiver?.phone\"></span></div>
                        </div>
                    </div>

                    <!-- Info del seguro -->
                    <div class=\"bg-blue-50 rounded-lg p-4\">
                        <h4 class=\"font-semibold text-gray-900 mb-2\">Información del seguro</h4>
                        <div class=\"grid grid-cols-2 gap-2 text-sm\">
                            <div><span class=\"font-medium\">Compañía:</span> <span x-text=\"certificateData?.insurance?.company\"></span></div>
                            <div><span class=\"font-medium\">Expiración:</span> <span x-text=\"certificateData?.insurance?.expiry_date\"></span></div>
                            <div><span class=\"font-medium\">Cobertura:</span> <span x-text=\"certificateData?.insurance?.coverage_amount ? certificateData.insurance.coverage_amount.toLocaleString() + '€' : '-'\"></span></div>
                            <div>
                                <span class=\"font-medium\">Estado:</span>
                                <span x-text=\"certificateData?.insurance?.is_valid ? '✓ Válido' : '⚠️ Expirado'\"
                                      :class=\"certificateData?.insurance?.is_valid ? 'text-green-600' : 'text-red-600'\"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Preview del certificado -->
                    <div class=\"border-2 border-gray-300 rounded-lg p-4\">
                        <iframe x-bind:src=\"certificateData?.url\" class=\"w-full h-[500px]\" frameborder=\"0\"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Verificar -->
    <div x-show=\"showVerifyModal\"
         x-cloak
         @click.self=\"showVerifyModal = false\"
         class=\"fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-green-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✓ Verificar Seguro</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Verificar el seguro de <strong x-text=\"selectedCaregiver\"></strong>?</p>
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Notas (opcional)</label>
                    <textarea x-model=\"verifyNotes\" rows=\"3\" class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg\" placeholder=\"Ej: Certificado válido, todo correcto\"></textarea>
                </div>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showVerifyModal = false\" class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmVerify()\" class=\"px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700\">
                    ✓ Verificar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Rechazar -->
    <div x-show=\"showRejectModal\"
         x-cloak
         @click.self=\"showRejectModal = false\"
         class=\"fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✗ Rechazar Seguro</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Rechazar el seguro de <strong x-text=\"selectedCaregiver\"></strong>?</p>
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Motivo del rechazo *</label>
                    <textarea x-model=\"rejectReason\" rows=\"3\" class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg\" placeholder=\"Ej: Certificado ilegible, fecha incorrecta...\" required></textarea>
                </div>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showRejectModal = false\" class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmReject()\" class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                    ✗ Rechazar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function insuranceAdmin() {
    return {
        filter: 'all',
        showCertificateModal: false,
        showVerifyModal: false,
        showRejectModal: false,
        selectedId: null,
        selectedCaregiver: '',
        certificateData: null,
        verifyNotes: '',
        rejectReason: '',

        shouldShow(isVerified, isValid) {
            if (this.filter === 'all') return true;
            if (this.filter === 'pending') return !isVerified;
            if (this.filter === 'verified') return isVerified;
            if (this.filter === 'expired') return !isValid;
            return true;
        },

        async viewCertificate(id) {
            try {
                const response = await fetch(`/admin/seguros/\${id}/view-certificate`);
                const data = await response.json();

                if (response.ok) {
                    this.certificateData = data;
                    this.showCertificateModal = true;
                } else {
                    alert('Error: ' + (data.error || 'No se pudo cargar el certificado'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar el certificado');
            }
        },

        openVerifyModal(id, name) {
            this.selectedId = id;
            this.selectedCaregiver = name;
            this.verifyNotes = '';
            this.showVerifyModal = true;
        },

        async confirmVerify() {
            try {
                const response = await fetch(`/admin/seguros/\${this.selectedId}/verify`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({notes: this.verifyNotes})
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ ' + data.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.error || 'No se pudo verificar'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al verificar el seguro');
            }
        },

        openRejectModal(id, name) {
            this.selectedId = id;
            this.selectedCaregiver = name;
            this.rejectReason = '';
            this.showRejectModal = true;
        },

        async confirmReject() {
            if (!this.rejectReason) {
                alert('Por favor indica el motivo del rechazo');
                return;
            }

            try {
                const response = await fetch(`/admin/seguros/\${this.selectedId}/reject`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({reason: this.rejectReason})
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ ' + data.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.error || 'No se pudo rechazar'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al rechazar el seguro');
            }
        }
    }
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
        return "admin/insurances/index.html.twig";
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
        return array (  419 => 183,  409 => 175,  403 => 171,  395 => 168,  383 => 163,  371 => 159,  369 => 158,  362 => 154,  358 => 152,  352 => 148,  349 => 147,  343 => 144,  340 => 143,  338 => 142,  333 => 139,  331 => 138,  326 => 135,  322 => 133,  316 => 131,  314 => 130,  309 => 127,  305 => 125,  303 => 124,  298 => 122,  290 => 121,  283 => 117,  275 => 112,  267 => 109,  259 => 106,  256 => 105,  252 => 104,  225 => 79,  223 => 78,  209 => 67,  201 => 62,  193 => 57,  185 => 52,  172 => 42,  164 => 37,  156 => 32,  148 => 27,  140 => 22,  126 => 10,  113 => 9,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestión de Seguros{% endblock %}

{% block breadcrumb %}
    <span class=\"font-medium text-orange-600\">Seguros</span>
{% endblock %}

{% block body %}
<div class=\"space-y-6\" x-data=\"insuranceAdmin()\">
    <!-- En-tête -->
    <div class=\"flex items-center justify-between\">
        <div>
            <h1 class=\"text-3xl font-bold text-gray-900\">🛡️ Gestión de Seguros</h1>
            <p class=\"text-gray-600 mt-1\">Verificación de certificados de seguros de cuidadores</p>
        </div>
    </div>
    <!-- Estadísticas -->
    <div class=\"grid grid-cols-1 md:grid-cols-5 gap-4\">
        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-blue-500\">
                <p class=\"text-sm font-medium text-gray-600\">Total con seguro</p>
                <p class=\"text-3xl font-bold text-gray-900 mt-1\">{{ stats.total }}</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-amber-500\">
                <p class=\"text-sm font-medium text-gray-600\">Pendientes verificación</p>
                <p class=\"text-3xl font-bold text-amber-600 mt-1\">{{ stats.pending }}</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-green-500\">
                <p class=\"text-sm font-medium text-gray-600\">Verificados</p>
                <p class=\"text-3xl font-bold text-green-600 mt-1\">{{ stats.verified }}</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-red-500\">
                <p class=\"text-sm font-medium text-gray-600\">Expirados</p>
                <p class=\"text-3xl font-bold text-red-600 mt-1\">{{ stats.expired }}</p>
        </div>

        <div class=\"bg-white rounded-lg shadow p-6 border-l-4 border-orange-500\">
                <p class=\"text-sm font-medium text-gray-600\">Expiran pronto (30d)</p>
                <p class=\"text-3xl font-bold text-orange-600 mt-1\">{{ stats.expiringSoon }}</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class=\"bg-white rounded-lg shadow-sm p-4\">
            <div class=\"flex flex-wrap gap-2\">
                <button @click=\"filter = 'all'\"
                        :class=\"filter === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Todos ({{ stats.total }})
                </button>
                <button @click=\"filter = 'pending'\"
                        :class=\"filter === 'pending' ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Pendientes ({{ stats.pending }})
                </button>
                <button @click=\"filter = 'verified'\"
                        :class=\"filter === 'verified' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Verificados ({{ stats.verified }})
                </button>
                <button @click=\"filter = 'expired'\"
                        :class=\"filter === 'expired' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700'\"
                        class=\"px-4 py-2 rounded-lg text-sm font-medium\">
                    Expirados ({{ stats.expired }})
                </button>
        </div>
    </div>

    <!-- Liste des cuidadores -->
    <div class=\"bg-white rounded-lg shadow overflow-hidden\">
        <div class=\"px-6 py-4 border-b border-gray-200\">
            <h2 class=\"text-lg font-semibold text-gray-900\">Todos los seguros</h2>
        </div>

        {% if caregivers|length > 0 %}
            <div class=\"overflow-x-auto\">
                <table class=\"min-w-full divide-y divide-gray-200\">
                    <thead class=\"bg-gray-50\">
                        <tr>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cuidador
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Compañía
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Expiración
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Cobertura
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Estado
                            </th>
                            <th scope=\"col\" class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class=\"bg-white divide-y divide-gray-200\">
                        {% for caregiver in caregivers %}
                        <tr class=\"hover:bg-gray-50\"
                            x-show=\"shouldShow({{ caregiver.isInsuranceVerified ? 'true' : 'false' }}, {{ caregiver.isInsuranceValid ? 'true' : 'false' }})\">
                            <td class=\"px-6 py-4\">
                                <div class=\"text-sm font-medium text-gray-900\">
                                    {{ caregiver.firstName }} {{ caregiver.lastName }}
                                </div>
                                <div class=\"text-xs text-gray-500\">
                                    {{ caregiver.email }}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm text-gray-900\">
                                    {{ caregiver.insuranceCompany ?? '-' }}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm {% if caregiver.isInsuranceValid %}text-gray-900{% else %}text-red-600 font-semibold{% endif %}\">
                                    {{ caregiver.insuranceExpiryDate|date('d/m/Y') }}
                                </div>
                                {% if not caregiver.isInsuranceValid %}
                                    <span class=\"text-xs text-red-600\">Expirado</span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                <div class=\"text-sm text-gray-900\">
                                    {% if caregiver.insuranceCoverageAmount %}
                                        {{ caregiver.insuranceCoverageAmount|number_format(0, ',', '.') }}€
                                    {% else %}
                                        -
                                    {% endif %}
                                </div>
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap\">
                                {% if caregiver.isInsuranceVerified %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                        ✓ Verificado
                                    </span>
                                    {% if caregiver.insuranceVerifiedAt %}
                                        <div class=\"text-xs text-gray-500 mt-1\">
                                            {{ caregiver.insuranceVerifiedAt|date('d/m/Y') }}
                                        </div>
                                    {% endif %}
                                {% else %}
                                    <span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800\">
                                        ⏳ Pendiente
                                    </span>
                                {% endif %}
                            </td>
                            <td class=\"px-6 py-4 whitespace-nowrap text-sm\">
                                <button @click=\"viewCertificate({{ caregiver.id }})\"
                                        class=\"text-blue-600 hover:text-blue-900 mr-3\">
                                    👁️ Ver
                                </button>
                                {% if not caregiver.isInsuranceVerified %}
                                    <button @click=\"openVerifyModal({{ caregiver.id }}, '{{ caregiver.firstName }} {{ caregiver.lastName }}')\"
                                            class=\"text-green-600 hover:text-green-900 mr-3\">
                                        ✓ Verificar
                                    </button>
                                    <button @click=\"openRejectModal({{ caregiver.id }}, '{{ caregiver.firstName }} {{ caregiver.lastName }}')\"
                                            class=\"text-red-600 hover:text-red-900\">
                                        ✗ Rechazar
                                    </button>
                                {% endif %}
                            </td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        {% else %}
            <div class=\"p-12 text-center\">
                <div class=\"text-6xl mb-4\">🛡️</div>
                <h3 class=\"text-lg font-medium text-gray-900 mb-2\">No hay seguros cargados</h3>
                <p class=\"text-gray-600\">
                    Cuando los cuidadores suban sus certificados de seguro, aparecerán aquí.
                </p>
            </div>
        {% endif %}
    </div>

    <!-- Modal Ver Certificado -->
    <div x-show=\"showCertificateModal\"
         x-cloak
         @click.self=\"showCertificateModal = false\"
         class=\"fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto\">
            <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
                <h3 class=\"text-lg font-bold\">📄 Certificado de Seguro</h3>
                <button @click=\"showCertificateModal = false\" class=\"text-white hover:text-gray-200\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                    </svg>
                </button>
            </div>
            <div class=\"p-6\">
                <div x-show=\"certificateData\" class=\"space-y-4\">
                    <!-- Info del cuidador -->
                    <div class=\"bg-gray-50 rounded-lg p-4\">
                        <h4 class=\"font-semibold text-gray-900 mb-2\">Información del cuidador</h4>
                        <div class=\"grid grid-cols-2 gap-2 text-sm\">
                            <div><span class=\"font-medium\">Nombre:</span> <span x-text=\"certificateData?.caregiver?.name\"></span></div>
                            <div><span class=\"font-medium\">Email:</span> <span x-text=\"certificateData?.caregiver?.email\"></span></div>
                            <div><span class=\"font-medium\">Teléfono:</span> <span x-text=\"certificateData?.caregiver?.phone\"></span></div>
                        </div>
                    </div>

                    <!-- Info del seguro -->
                    <div class=\"bg-blue-50 rounded-lg p-4\">
                        <h4 class=\"font-semibold text-gray-900 mb-2\">Información del seguro</h4>
                        <div class=\"grid grid-cols-2 gap-2 text-sm\">
                            <div><span class=\"font-medium\">Compañía:</span> <span x-text=\"certificateData?.insurance?.company\"></span></div>
                            <div><span class=\"font-medium\">Expiración:</span> <span x-text=\"certificateData?.insurance?.expiry_date\"></span></div>
                            <div><span class=\"font-medium\">Cobertura:</span> <span x-text=\"certificateData?.insurance?.coverage_amount ? certificateData.insurance.coverage_amount.toLocaleString() + '€' : '-'\"></span></div>
                            <div>
                                <span class=\"font-medium\">Estado:</span>
                                <span x-text=\"certificateData?.insurance?.is_valid ? '✓ Válido' : '⚠️ Expirado'\"
                                      :class=\"certificateData?.insurance?.is_valid ? 'text-green-600' : 'text-red-600'\"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Preview del certificado -->
                    <div class=\"border-2 border-gray-300 rounded-lg p-4\">
                        <iframe x-bind:src=\"certificateData?.url\" class=\"w-full h-[500px]\" frameborder=\"0\"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Verificar -->
    <div x-show=\"showVerifyModal\"
         x-cloak
         @click.self=\"showVerifyModal = false\"
         class=\"fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-green-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✓ Verificar Seguro</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Verificar el seguro de <strong x-text=\"selectedCaregiver\"></strong>?</p>
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Notas (opcional)</label>
                    <textarea x-model=\"verifyNotes\" rows=\"3\" class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg\" placeholder=\"Ej: Certificado válido, todo correcto\"></textarea>
                </div>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showVerifyModal = false\" class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmVerify()\" class=\"px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700\">
                    ✓ Verificar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Rechazar -->
    <div x-show=\"showRejectModal\"
         x-cloak
         @click.self=\"showRejectModal = false\"
         class=\"fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">✗ Rechazar Seguro</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Rechazar el seguro de <strong x-text=\"selectedCaregiver\"></strong>?</p>
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Motivo del rechazo *</label>
                    <textarea x-model=\"rejectReason\" rows=\"3\" class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg\" placeholder=\"Ej: Certificado ilegible, fecha incorrecta...\" required></textarea>
                </div>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showRejectModal = false\" class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmReject()\" class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                    ✗ Rechazar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function insuranceAdmin() {
    return {
        filter: 'all',
        showCertificateModal: false,
        showVerifyModal: false,
        showRejectModal: false,
        selectedId: null,
        selectedCaregiver: '',
        certificateData: null,
        verifyNotes: '',
        rejectReason: '',

        shouldShow(isVerified, isValid) {
            if (this.filter === 'all') return true;
            if (this.filter === 'pending') return !isVerified;
            if (this.filter === 'verified') return isVerified;
            if (this.filter === 'expired') return !isValid;
            return true;
        },

        async viewCertificate(id) {
            try {
                const response = await fetch(`/admin/seguros/\${id}/view-certificate`);
                const data = await response.json();

                if (response.ok) {
                    this.certificateData = data;
                    this.showCertificateModal = true;
                } else {
                    alert('Error: ' + (data.error || 'No se pudo cargar el certificado'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar el certificado');
            }
        },

        openVerifyModal(id, name) {
            this.selectedId = id;
            this.selectedCaregiver = name;
            this.verifyNotes = '';
            this.showVerifyModal = true;
        },

        async confirmVerify() {
            try {
                const response = await fetch(`/admin/seguros/\${this.selectedId}/verify`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({notes: this.verifyNotes})
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ ' + data.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.error || 'No se pudo verificar'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al verificar el seguro');
            }
        },

        openRejectModal(id, name) {
            this.selectedId = id;
            this.selectedCaregiver = name;
            this.rejectReason = '';
            this.showRejectModal = true;
        },

        async confirmReject() {
            if (!this.rejectReason) {
                alert('Por favor indica el motivo del rechazo');
                return;
            }

            try {
                const response = await fetch(`/admin/seguros/\${this.selectedId}/reject`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({reason: this.rejectReason})
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ ' + data.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.error || 'No se pudo rechazar'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al rechazar el seguro');
            }
        }
    }
}
</script>
{% endblock %}
", "admin/insurances/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/insurances/index.html.twig");
    }
}
