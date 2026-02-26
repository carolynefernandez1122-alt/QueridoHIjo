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

/* caregiver/insurance.html.twig */
class __TwigTemplate_46cd807ded52c330ba9632a801906f7e extends Template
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
            'content' => [$this, 'block_content'],
            'page_scripts' => [$this, 'block_page_scripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "caregiver/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/insurance.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/insurance.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"mb-4 sm:mb-6\">
    <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">🛡️ Seguro de Responsabilidad Civil</h1>
    <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Gestiona tu certificado de seguro profesional</p>
</div>

<div class=\"space-y-4 sm:space-y-6\">
    <!-- Seguro de Responsabilidad Civil -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">Estado del seguro</h2>
            <div class=\"flex flex-col gap-2 items-end\">
                ";
        // line 15
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 15, $this->source); })()), "hasInsurance", [], "any", false, false, false, 15) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 15, $this->source); })()), "isInsuranceValid", [], "any", false, false, false, 15))) {
            // line 16
            yield "                    <span class=\"px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium\">
                        ✓ Válido
                    </span>
                ";
        } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,         // line 19
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 19, $this->source); })()), "hasInsurance", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "                    <span class=\"px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium\">
                        ⚠️ Expirado
                    </span>
                ";
        } else {
            // line 24
            yield "                    <span class=\"px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium\">
                        ⚠️ No cargado
                    </span>
                ";
        }
        // line 28
        yield "
                ";
        // line 29
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 29, $this->source); })()), "hasInsurance", [], "any", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "                    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 30, $this->source); })()), "isInsuranceVerified", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 31
                yield "                        <span class=\"px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium\">
                            ✓ Verificado por QueridoHijo
                        </span>
                    ";
            } else {
                // line 35
                yield "                        <span class=\"px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium\">
                            ⏳ Pendiente de verificación
                        </span>
                    ";
            }
            // line 39
            yield "                ";
        }
        // line 40
        yield "            </div>
        </div>

        <!-- Información importante -->
        <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
            <div class=\"flex\">
                <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"></path>
                </svg>
                <div class=\"ml-3 flex-1\">
                    <h4 class=\"text-sm font-medium text-blue-900\">Seguro obligatorio</h4>
                    <p class=\"mt-1 text-sm text-blue-700\">
                        Para poder aceptar trabajos en QueridoHijo, debes tener un <strong>Seguro de Responsabilidad Civil Profesional</strong> válido con cobertura mínima de 300.000€.
                    </p>
                    <div class=\"mt-3 space-y-1 text-xs text-blue-600\">
                        <p><strong>💡 Compañías recomendadas:</strong></p>
                        <p>• Occident: 180€/año</p>
                        <p>• Axa: 200€/año</p>
                        <p>• Mapfre: 190€/año</p>
                        <p>• Mutua Madrileña: 170€/año</p>
                    </div>
                </div>
            </div>
        </div>

        ";
        // line 65
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 65, $this->source); })()), "hasInsurance", [], "any", false, false, false, 65)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 66
            yield "            <!-- Vista del certificado actual -->
            <div class=\"space-y-6\">
                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Compañía aseguradora</label>
                        <p class=\"text-gray-900 text-lg\">";
            // line 71
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "insuranceCompany", [], "any", true, true, false, 71) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 71, $this->source); })()), "insuranceCompany", [], "any", false, false, false, 71)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 71, $this->source); })()), "insuranceCompany", [], "any", false, false, false, 71), "html", null, true)) : ("No especificada"));
            yield "</p>
                    </div>

                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Fecha de expiración</label>
                        <p class=\"text-lg ";
            // line 76
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 76, $this->source); })()), "isInsuranceValid", [], "any", false, false, false, 76)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "text-gray-900";
            } else {
                yield "text-red-600 font-semibold";
            }
            yield "\">
                            ";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 77, $this->source); })()), "insuranceExpiryDate", [], "any", false, false, false, 77), "d/m/Y"), "html", null, true);
            yield "
                            ";
            // line 78
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 78, $this->source); })()), "isInsuranceValid", [], "any", false, false, false, 78)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 79
                yield "                                <span class=\"text-sm ml-2\">(Expirado)</span>
                            ";
            }
            // line 81
            yield "                        </p>
                    </div>

                    ";
            // line 84
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 84, $this->source); })()), "insuranceCoverageAmount", [], "any", false, false, false, 84)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 85
                yield "                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Cobertura</label>
                        <p class=\"text-gray-900 text-lg font-semibold\">";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 87, $this->source); })()), "insuranceCoverageAmount", [], "any", false, false, false, 87), 0, ",", "."), "html", null, true);
                yield "€</p>
                    </div>
                    ";
            }
            // line 90
            yield "
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Certificado</label>
                        <button @click=\"viewInsuranceCertificate()\"
                                class=\"inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 font-medium\">
                            <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Ver certificado
                        </button>
                    </div>
                </div>

                ";
            // line 103
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 103, $this->source); })()), "isInsuranceValid", [], "any", false, false, false, 103)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 104
                yield "                <div class=\"bg-red-50 border border-red-200 rounded-lg p-4\">
                    <div class=\"flex\">
                        <svg class=\"w-5 h-5 text-red-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <div class=\"ml-3\">
                            <h4 class=\"text-sm font-medium text-red-900\">⚠️ Seguro expirado</h4>
                            <p class=\"mt-1 text-sm text-red-700\">
                                Tu seguro ha expirado. Por favor, sube un nuevo certificado válido para poder seguir aceptando trabajos.
                            </p>
                        </div>
                    </div>
                </div>
                ";
            }
            // line 118
            yield "
                <div class=\"pt-4 border-t border-gray-200 flex justify-between items-center\">
                    <button @click=\"showDeleteInsuranceModal = true\"
                            class=\"inline-flex items-center gap-2 text-sm text-red-600 hover:text-red-700 font-medium\">
                        <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Eliminar certificado
                    </button>
                    <p class=\"text-xs text-gray-500\">
                        Podrás subir un nuevo certificado después
                    </p>
                </div>
            </div>
        ";
        } else {
            // line 133
            yield "            <!-- Formulario de subida -->
            <form @submit.prevent=\"uploadInsurance()\" class=\"space-y-6\">
                <div>
                    <label for=\"insurance-file\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Certificado de seguro <span class=\"text-red-500\">*</span>
                    </label>
                    <input type=\"file\"
                           id=\"insurance-file\"
                           x-ref=\"insuranceFile\"
                           @change=\"handleInsuranceFileUpload(\$event)\"
                           accept=\".pdf,image/jpeg,image/jpg,image/png\"
                           required
                           class=\"block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer\">
                    <p class=\"text-xs text-gray-500 mt-1\">PDF, JPG o PNG (máx. 5MB)</p>
                </div>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    <div>
                        <label for=\"insurance-company\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Compañía aseguradora <span class=\"text-red-500\">*</span>
                        </label>
                        <input type=\"text\"
                               id=\"insurance-company\"
                               x-model=\"insuranceData.company\"
                               placeholder=\"Ej: Occident, Axa, Mapfre...\"
                               required
                               class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                    </div>

                    <div>
                        <label for=\"insurance-expiry\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Fecha de expiración <span class=\"text-red-500\">*</span>
                        </label>
                        <input type=\"date\"
                               id=\"insurance-expiry\"
                               x-model=\"insuranceData.expiryDate\"
                               :min=\"new Date().toISOString().split('T')[0]\"
                               required
                               class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                    </div>

                    <div class=\"md:col-span-2\">
                        <label for=\"insurance-coverage\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Cobertura (€)
                        </label>
                        <input type=\"number\"
                               id=\"insurance-coverage\"
                               x-model=\"insuranceData.coverageAmount\"
                               placeholder=\"300000\"
                               min=\"300000\"
                               step=\"1000\"
                               class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                        <p class=\"text-xs text-gray-500 mt-1\">Mínimo recomendado: 300.000€</p>
                    </div>
                </div>

                <div class=\"flex justify-end pt-4\">
                    <button type=\"submit\"
                            :disabled=\"submittingInsurance\"
                            class=\"px-6 py-3 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2\">
                        <svg x-show=\"!submittingInsurance\" class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <span x-show=\"!submittingInsurance\">Subir certificado</span>
                        <span x-show=\"submittingInsurance\">Subiendo...</span>
                    </button>
                </div>
            </form>
        ";
        }
        // line 202
        yield "    </div>

    <!-- Información adicional -->
    <div class=\"bg-gray-50 rounded-lg border border-gray-200 p-4 sm:p-6\">
        <h3 class=\"text-base font-semibold text-gray-900 mb-3\">ℹ️ Información importante</h3>
        <div class=\"space-y-2 text-sm text-gray-700\">
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>El seguro debe cubrir tu actividad profesional de cuidador/a</span>
            </p>
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>Cobertura mínima recomendada: 300.000€</span>
            </p>
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>Te notificaremos 30 días antes de que expire tu seguro</span>
            </p>
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>Si tu seguro expira, no podrás aceptar nuevos trabajos hasta renovarlo</span>
            </p>
        </div>
    </div>
</div>

<!-- Modal de confirmación de eliminación -->
<div x-show=\"showDeleteInsuranceModal\"
     x-cloak
     @click.self=\"showDeleteInsuranceModal = false\"
     @keydown.escape.window=\"showDeleteInsuranceModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
        <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
            <h3 class=\"text-lg font-bold\">⚠️ Eliminar Certificado de Seguro</h3>
        </div>
        <div class=\"p-6\">
            <p class=\"text-gray-700 mb-4\">¿Estás seguro de que quieres eliminar tu certificado de seguro?</p>
            <p class=\"text-sm text-red-600 bg-red-50 border border-red-200 rounded p-3\">
                <strong>⚠️ Importante:</strong> No podrás aceptar nuevos trabajos hasta que subas un nuevo certificado válido.
            </p>
        </div>
        <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
            <button @click=\"showDeleteInsuranceModal = false\"
                    class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                Cancelar
            </button>
            <button @click=\"confirmDeleteInsurance()\"
                    class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                Sí, eliminar
            </button>
        </div>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 259
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_scripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_scripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_scripts"));

        // line 260
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 260)->unwrap()->yield($context);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/insurance.html.twig";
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
        return array (  413 => 260,  400 => 259,  334 => 202,  263 => 133,  246 => 118,  230 => 104,  228 => 103,  213 => 90,  207 => 87,  203 => 85,  201 => 84,  196 => 81,  192 => 79,  190 => 78,  186 => 77,  178 => 76,  170 => 71,  163 => 66,  161 => 65,  134 => 40,  131 => 39,  125 => 35,  119 => 31,  116 => 30,  114 => 29,  111 => 28,  105 => 24,  99 => 20,  97 => 19,  92 => 16,  90 => 15,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block content %}
<div class=\"mb-4 sm:mb-6\">
    <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">🛡️ Seguro de Responsabilidad Civil</h1>
    <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Gestiona tu certificado de seguro profesional</p>
</div>

<div class=\"space-y-4 sm:space-y-6\">
    <!-- Seguro de Responsabilidad Civil -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">Estado del seguro</h2>
            <div class=\"flex flex-col gap-2 items-end\">
                {% if caregiver.hasInsurance and caregiver.isInsuranceValid %}
                    <span class=\"px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium\">
                        ✓ Válido
                    </span>
                {% elseif caregiver.hasInsurance %}
                    <span class=\"px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium\">
                        ⚠️ Expirado
                    </span>
                {% else %}
                    <span class=\"px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium\">
                        ⚠️ No cargado
                    </span>
                {% endif %}

                {% if caregiver.hasInsurance %}
                    {% if caregiver.isInsuranceVerified %}
                        <span class=\"px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium\">
                            ✓ Verificado por QueridoHijo
                        </span>
                    {% else %}
                        <span class=\"px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium\">
                            ⏳ Pendiente de verificación
                        </span>
                    {% endif %}
                {% endif %}
            </div>
        </div>

        <!-- Información importante -->
        <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
            <div class=\"flex\">
                <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                    <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"></path>
                </svg>
                <div class=\"ml-3 flex-1\">
                    <h4 class=\"text-sm font-medium text-blue-900\">Seguro obligatorio</h4>
                    <p class=\"mt-1 text-sm text-blue-700\">
                        Para poder aceptar trabajos en QueridoHijo, debes tener un <strong>Seguro de Responsabilidad Civil Profesional</strong> válido con cobertura mínima de 300.000€.
                    </p>
                    <div class=\"mt-3 space-y-1 text-xs text-blue-600\">
                        <p><strong>💡 Compañías recomendadas:</strong></p>
                        <p>• Occident: 180€/año</p>
                        <p>• Axa: 200€/año</p>
                        <p>• Mapfre: 190€/año</p>
                        <p>• Mutua Madrileña: 170€/año</p>
                    </div>
                </div>
            </div>
        </div>

        {% if caregiver.hasInsurance %}
            <!-- Vista del certificado actual -->
            <div class=\"space-y-6\">
                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Compañía aseguradora</label>
                        <p class=\"text-gray-900 text-lg\">{{ caregiver.insuranceCompany ?? 'No especificada' }}</p>
                    </div>

                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Fecha de expiración</label>
                        <p class=\"text-lg {% if caregiver.isInsuranceValid %}text-gray-900{% else %}text-red-600 font-semibold{% endif %}\">
                            {{ caregiver.insuranceExpiryDate|date('d/m/Y') }}
                            {% if not caregiver.isInsuranceValid %}
                                <span class=\"text-sm ml-2\">(Expirado)</span>
                            {% endif %}
                        </p>
                    </div>

                    {% if caregiver.insuranceCoverageAmount %}
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Cobertura</label>
                        <p class=\"text-gray-900 text-lg font-semibold\">{{ caregiver.insuranceCoverageAmount|number_format(0, ',', '.') }}€</p>
                    </div>
                    {% endif %}

                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Certificado</label>
                        <button @click=\"viewInsuranceCertificate()\"
                                class=\"inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 font-medium\">
                            <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Ver certificado
                        </button>
                    </div>
                </div>

                {% if not caregiver.isInsuranceValid %}
                <div class=\"bg-red-50 border border-red-200 rounded-lg p-4\">
                    <div class=\"flex\">
                        <svg class=\"w-5 h-5 text-red-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <div class=\"ml-3\">
                            <h4 class=\"text-sm font-medium text-red-900\">⚠️ Seguro expirado</h4>
                            <p class=\"mt-1 text-sm text-red-700\">
                                Tu seguro ha expirado. Por favor, sube un nuevo certificado válido para poder seguir aceptando trabajos.
                            </p>
                        </div>
                    </div>
                </div>
                {% endif %}

                <div class=\"pt-4 border-t border-gray-200 flex justify-between items-center\">
                    <button @click=\"showDeleteInsuranceModal = true\"
                            class=\"inline-flex items-center gap-2 text-sm text-red-600 hover:text-red-700 font-medium\">
                        <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                        </svg>
                        Eliminar certificado
                    </button>
                    <p class=\"text-xs text-gray-500\">
                        Podrás subir un nuevo certificado después
                    </p>
                </div>
            </div>
        {% else %}
            <!-- Formulario de subida -->
            <form @submit.prevent=\"uploadInsurance()\" class=\"space-y-6\">
                <div>
                    <label for=\"insurance-file\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Certificado de seguro <span class=\"text-red-500\">*</span>
                    </label>
                    <input type=\"file\"
                           id=\"insurance-file\"
                           x-ref=\"insuranceFile\"
                           @change=\"handleInsuranceFileUpload(\$event)\"
                           accept=\".pdf,image/jpeg,image/jpg,image/png\"
                           required
                           class=\"block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer\">
                    <p class=\"text-xs text-gray-500 mt-1\">PDF, JPG o PNG (máx. 5MB)</p>
                </div>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6\">
                    <div>
                        <label for=\"insurance-company\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Compañía aseguradora <span class=\"text-red-500\">*</span>
                        </label>
                        <input type=\"text\"
                               id=\"insurance-company\"
                               x-model=\"insuranceData.company\"
                               placeholder=\"Ej: Occident, Axa, Mapfre...\"
                               required
                               class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                    </div>

                    <div>
                        <label for=\"insurance-expiry\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Fecha de expiración <span class=\"text-red-500\">*</span>
                        </label>
                        <input type=\"date\"
                               id=\"insurance-expiry\"
                               x-model=\"insuranceData.expiryDate\"
                               :min=\"new Date().toISOString().split('T')[0]\"
                               required
                               class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                    </div>

                    <div class=\"md:col-span-2\">
                        <label for=\"insurance-coverage\" class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Cobertura (€)
                        </label>
                        <input type=\"number\"
                               id=\"insurance-coverage\"
                               x-model=\"insuranceData.coverageAmount\"
                               placeholder=\"300000\"
                               min=\"300000\"
                               step=\"1000\"
                               class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                        <p class=\"text-xs text-gray-500 mt-1\">Mínimo recomendado: 300.000€</p>
                    </div>
                </div>

                <div class=\"flex justify-end pt-4\">
                    <button type=\"submit\"
                            :disabled=\"submittingInsurance\"
                            class=\"px-6 py-3 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2\">
                        <svg x-show=\"!submittingInsurance\" class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <span x-show=\"!submittingInsurance\">Subir certificado</span>
                        <span x-show=\"submittingInsurance\">Subiendo...</span>
                    </button>
                </div>
            </form>
        {% endif %}
    </div>

    <!-- Información adicional -->
    <div class=\"bg-gray-50 rounded-lg border border-gray-200 p-4 sm:p-6\">
        <h3 class=\"text-base font-semibold text-gray-900 mb-3\">ℹ️ Información importante</h3>
        <div class=\"space-y-2 text-sm text-gray-700\">
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>El seguro debe cubrir tu actividad profesional de cuidador/a</span>
            </p>
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>Cobertura mínima recomendada: 300.000€</span>
            </p>
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>Te notificaremos 30 días antes de que expire tu seguro</span>
            </p>
            <p class=\"flex items-start gap-2\">
                <span class=\"text-primary-600 font-bold\">•</span>
                <span>Si tu seguro expira, no podrás aceptar nuevos trabajos hasta renovarlo</span>
            </p>
        </div>
    </div>
</div>

<!-- Modal de confirmación de eliminación -->
<div x-show=\"showDeleteInsuranceModal\"
     x-cloak
     @click.self=\"showDeleteInsuranceModal = false\"
     @keydown.escape.window=\"showDeleteInsuranceModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
        <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
            <h3 class=\"text-lg font-bold\">⚠️ Eliminar Certificado de Seguro</h3>
        </div>
        <div class=\"p-6\">
            <p class=\"text-gray-700 mb-4\">¿Estás seguro de que quieres eliminar tu certificado de seguro?</p>
            <p class=\"text-sm text-red-600 bg-red-50 border border-red-200 rounded p-3\">
                <strong>⚠️ Importante:</strong> No podrás aceptar nuevos trabajos hasta que subas un nuevo certificado válido.
            </p>
        </div>
        <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
            <button @click=\"showDeleteInsuranceModal = false\"
                    class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                Cancelar
            </button>
            <button @click=\"confirmDeleteInsurance()\"
                    class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                Sí, eliminar
            </button>
        </div>
    </div>
</div>
{% endblock %}

{% block page_scripts %}
{% include 'caregiver/_partials/dashboard_script.js.twig' %}
{% endblock %}
", "caregiver/insurance.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/insurance.html.twig");
    }
}
