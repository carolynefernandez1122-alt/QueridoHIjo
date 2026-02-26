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

/* work_schedule/confirmed.html.twig */
class __TwigTemplate_3c01ededb2232b78e031070788e77c4c extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->load((((($tmp = (isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 1, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("family/base_dashboard.html.twig") : ("caregiver/base_dashboard.html.twig")), 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "work_schedule/confirmed.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "work_schedule/confirmed.html.twig"));

        // line 3
        $context["currentPage"] = "bookings";
        // line 1
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 5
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

        yield "Planning Confirmado";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 7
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

        // line 8
        yield "<div class=\"mb-4 sm:mb-6\" x-data=\"{
    showEndMissionModal: false,
    endReason: '',
    submitting: false,

    async endMission() {
        if (!this.endReason.trim()) {
            alert('Por favor, indica el motivo de la finalización');
            return;
        }

        this.submitting = true;

        try {
            const response = await fetch('/api/work-schedule/";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 22, $this->source); })()), "id", [], "any", false, false, false, 22), "html", null, true);
        yield "/end', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reason: this.endReason })
            });

            if (!response.ok) throw new Error('Error al finalizar trabajo');

            const result = await response.json();

            // Redireccionar al dashboard
            window.location.href = '";
        // line 33
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard");
        yield "';
        } catch (error) {
            console.error('Error:', error);
            alert('Hubo un error al finalizar el trabajo. Intenta de nuevo.');
            this.submitting = false;
        }
    }
}\">
    <!-- Header -->
    <div class=\"mb-4 sm:mb-6\">
        <a href=\"";
        // line 43
        yield (((($tmp = (isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 43, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard")) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_bookings")));
        yield "\" class=\"text-primary-600 hover:text-primary-700 font-medium text-sm mb-2 inline-block\">
            ← Volver a Mis Reservas
        </a>
        <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">✅ Planning confirmado</h1>
        <p class=\"text-sm sm:text-base text-gray-600 mt-1\">
            ";
        // line 48
        if ((($tmp = (isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 48, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 49
            yield "                con ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 49, $this->source); })()), "caregiver", [], "any", false, false, false, 49), "firstName", [], "any", false, false, false, 49), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 49, $this->source); })()), "caregiver", [], "any", false, false, false, 49), "lastName", [], "any", false, false, false, 49), "html", null, true);
            yield "
            ";
        } else {
            // line 51
            yield "                con la familia ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 51, $this->source); })()), "family", [], "any", false, false, false, 51), "firstName", [], "any", false, false, false, 51), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 51, $this->source); })()), "family", [], "any", false, false, false, 51), "lastName", [], "any", false, false, false, 51), "html", null, true);
            yield "
            ";
        }
        // line 53
        yield "        </p>
    </div>

    <!-- Info banner -->
    ";
        // line 57
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 57, $this->source); })()), "workMode", [], "any", false, false, false, 57) == "live-in")) {
            // line 58
            yield "    <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6\">
        <div class=\"flex gap-2 sm:gap-3\">
            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1 min-w-0\">
                <p class=\"text-xs sm:text-sm text-purple-800\">
                    <strong>🏠 Trabajo interno confirmado</strong> - Contrato de cuidado con residencia acordado entre ambas partes.
                </p>
                <p class=\"text-xs text-purple-700 mt-1\">
                    📅 Inicio: ";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 68, $this->source); })()), "startDate", [], "any", false, false, false, 68), "d/m/Y"), "html", null, true);
            yield "
                </p>
            </div>
        </div>
    </div>
    ";
        } else {
            // line 74
            yield "    <div class=\"bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6\">
        <div class=\"flex gap-2 sm:gap-3\">
            <svg class=\"w-5 h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1 min-w-0\">
                <p class=\"text-xs sm:text-sm text-green-800\">
                    <strong>⏰ Trabajo por horas confirmado</strong> - Horario de trabajo acordado entre ambas partes.
                </p>
                <p class=\"text-xs text-green-700 mt-1\">
                    📅 Desde: ";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 84, $this->source); })()), "startDate", [], "any", false, false, false, 84), "d/m/Y"), "html", null, true);
            yield "
                    ";
            // line 85
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 85, $this->source); })()), "nextReviewDate", [], "any", false, false, false, 85)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 86
                yield "                    <span class=\"hidden sm:inline\">|</span>
                    <span class=\"block sm:inline mt-0.5 sm:mt-0\">⏰ Próxima revisión: ";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 87, $this->source); })()), "nextReviewDate", [], "any", false, false, false, 87), "d/m/Y"), "html", null, true);
                yield "</span>
                    ";
            }
            // line 89
            yield "                </p>
            </div>
        </div>
    </div>
    ";
        }
        // line 94
        yield "
    <div class=\"flex flex-col lg:flex-row gap-6\">
        <!-- Vista Live-in o Hourly -->
        ";
        // line 97
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 97, $this->source); })()), "workMode", [], "any", false, false, false, 97) == "live-in")) {
            // line 98
            yield "        <!-- Vista para trabajo interno -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
            <h2 class=\"text-lg sm:text-xl font-semibold text-gray-900 mb-4 sm:mb-6\">🏠 Detalles del Trabajo Interno</h2>

            <div class=\"space-y-6\">
                <!-- Fecha de inicio -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-2\">📅 Fecha de inicio</h3>
                    <p class=\"text-base text-purple-800\">";
            // line 106
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 106, $this->source); })()), "startDate", [], "any", false, false, false, 106), "d/m/Y"), "html", null, true);
            yield "</p>
                </div>

                <!-- Días libres -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-2\">🗓️ Días libres acordados</h3>
                    <p class=\"text-base text-purple-800\">";
            // line 112
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 112, $this->source); })()), "daysOff", [], "any", false, false, false, 112), "html", null, true);
            yield "</p>
                </div>

                <!-- Tarifa mensual -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-2\">💰 Tarifa mensual</h3>
                    <p class=\"text-2xl font-bold text-purple-900\">";
            // line 118
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 118, $this->source); })()), "agreedRate", [], "any", false, false, false, 118), "html", null, true);
            yield "€<span class=\"text-base font-normal text-purple-700\">/mes</span></p>
                </div>

                <!-- Alojamiento incluido -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-3\">🏡 Alojamiento incluido</h3>
                    <div class=\"space-y-2\">
                        ";
            // line 125
            $context["accommodation"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 125, $this->source); })()), "accommodationDetails", [], "any", false, false, false, 125);
            // line 126
            yield "                        <div class=\"flex items-center gap-2\">
                            ";
            // line 127
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["accommodation"]) || array_key_exists("accommodation", $context) ? $context["accommodation"] : (function () { throw new RuntimeError('Variable "accommodation" does not exist.', 127, $this->source); })()), "privateRoom", [], "any", false, false, false, 127)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 128
                yield "                                <svg class=\"w-5 h-5 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-purple-800\">Habitación individual</span>
                            ";
            } else {
                // line 133
                yield "                                <svg class=\"w-5 h-5 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-gray-500\">Habitación individual (no incluida)</span>
                            ";
            }
            // line 138
            yield "                        </div>
                        <div class=\"flex items-center gap-2\">
                            ";
            // line 140
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["accommodation"]) || array_key_exists("accommodation", $context) ? $context["accommodation"] : (function () { throw new RuntimeError('Variable "accommodation" does not exist.', 140, $this->source); })()), "privateBathroom", [], "any", false, false, false, 140)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 141
                yield "                                <svg class=\"w-5 h-5 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-purple-800\">Baño privado</span>
                            ";
            } else {
                // line 146
                yield "                                <svg class=\"w-5 h-5 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-gray-500\">Baño privado (no incluido)</span>
                            ";
            }
            // line 151
            yield "                        </div>
                        <div class=\"flex items-center gap-2\">
                            ";
            // line 153
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["accommodation"]) || array_key_exists("accommodation", $context) ? $context["accommodation"] : (function () { throw new RuntimeError('Variable "accommodation" does not exist.', 153, $this->source); })()), "mealsIncluded", [], "any", false, false, false, 153)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 154
                yield "                                <svg class=\"w-5 h-5 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-purple-800\">Comidas incluidas</span>
                            ";
            } else {
                // line 159
                yield "                                <svg class=\"w-5 h-5 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-gray-500\">Comidas incluidas (no)</span>
                            ";
            }
            // line 164
            yield "                        </div>
                    </div>
                </div>

                <!-- Descripción del trabajo (si existe en familyMessage) -->
                ";
            // line 169
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 169, $this->source); })()), "familyMessage", [], "any", false, false, false, 169)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 170
                yield "                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-blue-900 mb-2\">📝 Descripción del trabajo</h3>
                    <p class=\"text-sm text-blue-800 whitespace-pre-line\">";
                // line 172
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 172, $this->source); })()), "familyMessage", [], "any", false, false, false, 172), "html", null, true);
                yield "</p>
                </div>
                ";
            }
            // line 175
            yield "            </div>
        </div>
        ";
        } else {
            // line 178
            yield "        <!-- Vista para trabajo por horas (original) -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
            <h2 class=\"text-lg sm:text-xl font-semibold text-gray-900 mb-4 sm:mb-6\">📋 Planning Semanal</h2>

            ";
            // line 182
            $context["days"] = [["key" => "monday", "label" => "Lunes"], ["key" => "tuesday", "label" => "Martes"], ["key" => "wednesday", "label" => "Miércoles"], ["key" => "thursday", "label" => "Jueves"], ["key" => "friday", "label" => "Viernes"], ["key" => "saturday", "label" => "Sábado"], ["key" => "sunday", "label" => "Domingo"]];
            // line 191
            yield "
            <div class=\"space-y-3 sm:space-y-4\">
                ";
            // line 193
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["days"]) || array_key_exists("days", $context) ? $context["days"] : (function () { throw new RuntimeError('Variable "days" does not exist.', 193, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["day"]) {
                // line 194
                yield "                    ";
                if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "schedule", [], "any", false, true, false, 194), "weekly", [], "any", true, true, false, 194) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "schedule", [], "any", false, true, false, 194), "weekly", [], "any", false, true, false, 194), CoreExtension::getAttribute($this->env, $this->source, $context["day"], "key", [], "any", false, false, false, 194), [], "array", true, true, false, 194)) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 194, $this->source); })()), "schedule", [], "any", false, false, false, 194), "weekly", [], "any", false, false, false, 194), CoreExtension::getAttribute($this->env, $this->source, $context["day"], "key", [], "any", false, false, false, 194), [], "array", false, false, false, 194)) > 0))) {
                    // line 195
                    yield "                        <!-- Día de la semana -->
                        <div>
                            <div class=\"bg-primary-100 px-3 sm:px-4 py-2 rounded-t-lg border-b-2 border-primary-300\">
                                <h3 class=\"text-sm sm:text-base font-semibold text-primary-900\">";
                    // line 198
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["day"], "label", [], "any", false, false, false, 198), "html", null, true);
                    yield "</h3>
                            </div>

                            <!-- Horarios del día -->
                            <div class=\"bg-white border border-gray-200 rounded-b-lg divide-y divide-gray-100\">
                                ";
                    // line 203
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 203, $this->source); })()), "schedule", [], "any", false, false, false, 203), "weekly", [], "any", false, false, false, 203), CoreExtension::getAttribute($this->env, $this->source, $context["day"], "key", [], "any", false, false, false, 203), [], "array", false, false, false, 203));
                    foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                        // line 204
                        yield "                                    ";
                        if ((is_iterable($context["slot"]) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", true, true, false, 204))) {
                            // line 205
                            yield "                                        ";
                            // line 206
                            yield "                                        ";
                            $context["startParts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 206), ":");
                            // line 207
                            yield "                                        ";
                            $context["endParts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 207), ":");
                            // line 208
                            yield "                                        ";
                            $context["startMinutes"] = (($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["startParts"]) || array_key_exists("startParts", $context) ? $context["startParts"] : (function () { throw new RuntimeError('Variable "startParts" does not exist.', 208, $this->source); })()), 0, [], "array", false, false, false, 208)) * 60) + $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["startParts"]) || array_key_exists("startParts", $context) ? $context["startParts"] : (function () { throw new RuntimeError('Variable "startParts" does not exist.', 208, $this->source); })()), 1, [], "array", false, false, false, 208)));
                            // line 209
                            yield "                                        ";
                            $context["endMinutes"] = (($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["endParts"]) || array_key_exists("endParts", $context) ? $context["endParts"] : (function () { throw new RuntimeError('Variable "endParts" does not exist.', 209, $this->source); })()), 0, [], "array", false, false, false, 209)) * 60) + $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["endParts"]) || array_key_exists("endParts", $context) ? $context["endParts"] : (function () { throw new RuntimeError('Variable "endParts" does not exist.', 209, $this->source); })()), 1, [], "array", false, false, false, 209)));
                            // line 210
                            yield "                                        ";
                            if (((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 210, $this->source); })()) < (isset($context["startMinutes"]) || array_key_exists("startMinutes", $context) ? $context["startMinutes"] : (function () { throw new RuntimeError('Variable "startMinutes" does not exist.', 210, $this->source); })()))) {
                                // line 211
                                yield "                                            ";
                                $context["endMinutes"] = ((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 211, $this->source); })()) + (24 * 60));
                                // line 212
                                yield "                                        ";
                            }
                            // line 213
                            yield "                                        ";
                            $context["slotHours"] = (((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 213, $this->source); })()) - (isset($context["startMinutes"]) || array_key_exists("startMinutes", $context) ? $context["startMinutes"] : (function () { throw new RuntimeError('Variable "startMinutes" does not exist.', 213, $this->source); })())) / 60);
                            // line 214
                            yield "
                                        <div class=\"px-3 sm:px-4 py-3 hover:bg-gray-50 transition\">
                                            <div class=\"flex items-start sm:items-center gap-2 sm:gap-3\">
                                                <!-- Indicador verde -->
                                                <div class=\"w-3 h-3 bg-green-500 rounded-full flex-shrink-0 mt-1 sm:mt-0\"></div>

                                                <!-- Horario y detalles -->
                                                <div class=\"flex-1 min-w-0\">
                                                    <div class=\"font-medium text-gray-900 text-sm sm:text-base\">
                                                        ";
                            // line 223
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 223), "html", null, true);
                            yield " - ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 223), "html", null, true);
                            yield "
                                                    </div>
                                                    <div class=\"text-xs sm:text-sm text-gray-600 mt-0.5\">
                                                        ";
                            // line 226
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["slotHours"]) || array_key_exists("slotHours", $context) ? $context["slotHours"] : (function () { throw new RuntimeError('Variable "slotHours" does not exist.', 226, $this->source); })()), "html", null, true);
                            yield " hora";
                            if (((isset($context["slotHours"]) || array_key_exists("slotHours", $context) ? $context["slotHours"] : (function () { throw new RuntimeError('Variable "slotHours" does not exist.', 226, $this->source); })()) > 1)) {
                                yield "s";
                            }
                            // line 227
                            yield "                                                    </div>
                                                </div>

                                                <!-- Ingresos/Costo por turno -->
                                                <div class=\"text-right flex-shrink-0\">
                                                    <div class=\"text-sm sm:text-base font-medium text-gray-900\">
                                                        ~";
                            // line 233
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round(((isset($context["slotHours"]) || array_key_exists("slotHours", $context) ? $context["slotHours"] : (function () { throw new RuntimeError('Variable "slotHours" does not exist.', 233, $this->source); })()) * CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 233, $this->source); })()), "caregiver", [], "any", false, false, false, 233), "hourlyRate", [], "any", false, false, false, 233))), "html", null, true);
                            yield "€
                                                    </div>
                                                    <div class=\"text-xs text-gray-500 hidden sm:block\">por turno</div>
                                                </div>
                                            </div>
                                        </div>
                                    ";
                        }
                        // line 240
                        yield "                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 241
                    yield "                            </div>
                        </div>
                    ";
                }
                // line 244
                yield "                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['day'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 245
            yield "            </div>

            <!-- Si no hay horarios -->
            ";
            // line 248
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 248, $this->source); })()), "schedule", [], "any", false, false, false, 248)) == 0)) {
                // line 249
                yield "                <div class=\"text-center py-12 text-gray-500\">
                    <svg class=\"w-16 h-16 mx-auto text-gray-300 mb-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <p>No hay horarios definidos</p>
                </div>
            ";
            }
            // line 256
            yield "        </div>
        ";
        }
        // line 257
        yield " ";
        // line 258
        yield "
        <!-- Panel lateral - Resumen y acciones -->
        <div class=\"lg:w-80 flex-shrink-0\">
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 space-y-4\">
                <h3 class=\"text-base sm:text-lg font-semibold text-gray-900 mb-4\">📊 Resumen</h3>

                ";
        // line 264
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 264, $this->source); })()), "workMode", [], "any", false, false, false, 264) == "live-in")) {
            // line 265
            yield "                <!-- Resumen para trabajo interno -->
                <div class=\"bg-purple-50 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-xs text-purple-700 mb-1\">Tipo de trabajo</div>
                    <div class=\"text-xl sm:text-2xl font-bold text-purple-900\">🏠 Interno</div>
                </div>

                <div class=\"bg-purple-50 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-xs text-purple-700 mb-1\">Tarifa mensual</div>
                    <div class=\"text-2xl sm:text-3xl font-bold text-purple-900\">";
            // line 273
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 273, $this->source); })()), "agreedRate", [], "any", false, false, false, 273), "html", null, true);
            yield "€</div>
                </div>

                <div class=\"space-y-2 text-xs sm:text-sm\">
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">Inicio:</span>
                        <span class=\"font-medium text-gray-900\">";
            // line 279
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 279, $this->source); })()), "startDate", [], "any", false, false, false, 279), "d/m/Y"), "html", null, true);
            yield "</span>
                    </div>
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">Disponibilidad:</span>
                        <span class=\"font-medium text-gray-900\">24/7</span>
                    </div>
                </div>

                ";
            // line 287
            if ((($tmp = (isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 287, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 288
                yield "                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Costo mensual</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">";
                // line 290
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 290, $this->source); })()), "agreedRate", [], "any", false, false, false, 290), "html", null, true);
                yield "€</div>
                    <div class=\"text-xs text-gray-500\">(tarifa fija mensual)</div>
                </div>
                ";
            } else {
                // line 294
                yield "                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Ingresos mensuales</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">";
                // line 296
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 296, $this->source); })()), "agreedRate", [], "any", false, false, false, 296), "html", null, true);
                yield "€</div>
                    <div class=\"text-xs text-gray-500\">(tarifa fija mensual)</div>
                </div>
                ";
            }
            // line 300
            yield "
                ";
        } else {
            // line 302
            yield "                <!-- Resumen para trabajo por horas (original) -->
                ";
            // line 303
            $context["totalHours"] = 0;
            // line 304
            yield "                ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "schedule", [], "any", false, true, false, 304), "weekly", [], "any", true, true, false, 304)) {
                // line 305
                yield "                    ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 305, $this->source); })()), "schedule", [], "any", false, false, false, 305), "weekly", [], "any", false, false, false, 305));
                foreach ($context['_seq'] as $context["day"] => $context["slots"]) {
                    // line 306
                    yield "                        ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable($context["slots"]);
                    foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                        // line 307
                        yield "                            ";
                        if ((is_iterable($context["slot"]) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", true, true, false, 307))) {
                            // line 308
                            yield "                                ";
                            // line 309
                            yield "                                ";
                            $context["startParts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 309), ":");
                            // line 310
                            yield "                                ";
                            $context["endParts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 310), ":");
                            // line 311
                            yield "                                ";
                            $context["startMinutes"] = (($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["startParts"]) || array_key_exists("startParts", $context) ? $context["startParts"] : (function () { throw new RuntimeError('Variable "startParts" does not exist.', 311, $this->source); })()), 0, [], "array", false, false, false, 311)) * 60) + $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["startParts"]) || array_key_exists("startParts", $context) ? $context["startParts"] : (function () { throw new RuntimeError('Variable "startParts" does not exist.', 311, $this->source); })()), 1, [], "array", false, false, false, 311)));
                            // line 312
                            yield "                                ";
                            $context["endMinutes"] = (($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["endParts"]) || array_key_exists("endParts", $context) ? $context["endParts"] : (function () { throw new RuntimeError('Variable "endParts" does not exist.', 312, $this->source); })()), 0, [], "array", false, false, false, 312)) * 60) + $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["endParts"]) || array_key_exists("endParts", $context) ? $context["endParts"] : (function () { throw new RuntimeError('Variable "endParts" does not exist.', 312, $this->source); })()), 1, [], "array", false, false, false, 312)));
                            // line 313
                            yield "                                ";
                            if (((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 313, $this->source); })()) < (isset($context["startMinutes"]) || array_key_exists("startMinutes", $context) ? $context["startMinutes"] : (function () { throw new RuntimeError('Variable "startMinutes" does not exist.', 313, $this->source); })()))) {
                                // line 314
                                yield "                                    ";
                                $context["endMinutes"] = ((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 314, $this->source); })()) + (24 * 60));
                                // line 315
                                yield "                                ";
                            }
                            // line 316
                            yield "                                ";
                            $context["hours"] = (((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 316, $this->source); })()) - (isset($context["startMinutes"]) || array_key_exists("startMinutes", $context) ? $context["startMinutes"] : (function () { throw new RuntimeError('Variable "startMinutes" does not exist.', 316, $this->source); })())) / 60);
                            // line 317
                            yield "                                ";
                            $context["totalHours"] = ((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 317, $this->source); })()) + (isset($context["hours"]) || array_key_exists("hours", $context) ? $context["hours"] : (function () { throw new RuntimeError('Variable "hours" does not exist.', 317, $this->source); })()));
                            // line 318
                            yield "                            ";
                        } else {
                            // line 319
                            yield "                                ";
                            // line 320
                            yield "                                ";
                            $context["defaultHours"] = ["morning" => 4, "afternoon" => 6, "evening" => 4, "night" => 10];
                            // line 326
                            yield "                                ";
                            $context["totalHours"] = ((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 326, $this->source); })()) + (((CoreExtension::getAttribute($this->env, $this->source, ($context["defaultHours"] ?? null), $context["slot"], [], "array", true, true, false, 326) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["defaultHours"]) || array_key_exists("defaultHours", $context) ? $context["defaultHours"] : (function () { throw new RuntimeError('Variable "defaultHours" does not exist.', 326, $this->source); })()), $context["slot"], [], "array", false, false, false, 326)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["defaultHours"]) || array_key_exists("defaultHours", $context) ? $context["defaultHours"] : (function () { throw new RuntimeError('Variable "defaultHours" does not exist.', 326, $this->source); })()), $context["slot"], [], "array", false, false, false, 326)) : (0)));
                            // line 327
                            yield "                            ";
                        }
                        // line 328
                        yield "                        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 329
                    yield "                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['day'], $context['slots'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 330
                yield "                ";
            }
            // line 331
            yield "
                <div class=\"bg-primary-50 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-xs text-gray-600 mb-1\">Total horas/semana</div>
                    <div class=\"text-2xl sm:text-3xl font-bold text-primary-700\">";
            // line 334
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 334, $this->source); })()), "html", null, true);
            yield "h</div>
                </div>

                <div class=\"space-y-2 text-xs sm:text-sm\">
                    ";
            // line 338
            $context["dayHours"] = ["monday" => 0, "tuesday" => 0, "wednesday" => 0, "thursday" => 0, "friday" => 0, "saturday" => 0, "sunday" => 0];
            // line 347
            yield "                    ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["workSchedule"] ?? null), "schedule", [], "any", false, true, false, 347), "weekly", [], "any", true, true, false, 347)) {
                // line 348
                yield "                        ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 348, $this->source); })()), "schedule", [], "any", false, false, false, 348), "weekly", [], "any", false, false, false, 348));
                foreach ($context['_seq'] as $context["day"] => $context["slots"]) {
                    // line 349
                    yield "                            ";
                    $context["dayTotal"] = 0;
                    // line 350
                    yield "                            ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable($context["slots"]);
                    foreach ($context['_seq'] as $context["_key"] => $context["slot"]) {
                        // line 351
                        yield "                                ";
                        if ((is_iterable($context["slot"]) && CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", true, true, false, 351))) {
                            // line 352
                            yield "                                    ";
                            // line 353
                            yield "                                    ";
                            $context["startParts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "startTime", [], "any", false, false, false, 353), ":");
                            // line 354
                            yield "                                    ";
                            $context["endParts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["slot"], "endTime", [], "any", false, false, false, 354), ":");
                            // line 355
                            yield "                                    ";
                            $context["startMinutes"] = (($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["startParts"]) || array_key_exists("startParts", $context) ? $context["startParts"] : (function () { throw new RuntimeError('Variable "startParts" does not exist.', 355, $this->source); })()), 0, [], "array", false, false, false, 355)) * 60) + $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["startParts"]) || array_key_exists("startParts", $context) ? $context["startParts"] : (function () { throw new RuntimeError('Variable "startParts" does not exist.', 355, $this->source); })()), 1, [], "array", false, false, false, 355)));
                            // line 356
                            yield "                                    ";
                            $context["endMinutes"] = (($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["endParts"]) || array_key_exists("endParts", $context) ? $context["endParts"] : (function () { throw new RuntimeError('Variable "endParts" does not exist.', 356, $this->source); })()), 0, [], "array", false, false, false, 356)) * 60) + $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["endParts"]) || array_key_exists("endParts", $context) ? $context["endParts"] : (function () { throw new RuntimeError('Variable "endParts" does not exist.', 356, $this->source); })()), 1, [], "array", false, false, false, 356)));
                            // line 357
                            yield "                                    ";
                            if (((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 357, $this->source); })()) < (isset($context["startMinutes"]) || array_key_exists("startMinutes", $context) ? $context["startMinutes"] : (function () { throw new RuntimeError('Variable "startMinutes" does not exist.', 357, $this->source); })()))) {
                                // line 358
                                yield "                                        ";
                                $context["endMinutes"] = ((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 358, $this->source); })()) + (24 * 60));
                                // line 359
                                yield "                                    ";
                            }
                            // line 360
                            yield "                                    ";
                            $context["hours"] = (((isset($context["endMinutes"]) || array_key_exists("endMinutes", $context) ? $context["endMinutes"] : (function () { throw new RuntimeError('Variable "endMinutes" does not exist.', 360, $this->source); })()) - (isset($context["startMinutes"]) || array_key_exists("startMinutes", $context) ? $context["startMinutes"] : (function () { throw new RuntimeError('Variable "startMinutes" does not exist.', 360, $this->source); })())) / 60);
                            // line 361
                            yield "                                    ";
                            $context["dayTotal"] = ((isset($context["dayTotal"]) || array_key_exists("dayTotal", $context) ? $context["dayTotal"] : (function () { throw new RuntimeError('Variable "dayTotal" does not exist.', 361, $this->source); })()) + (isset($context["hours"]) || array_key_exists("hours", $context) ? $context["hours"] : (function () { throw new RuntimeError('Variable "hours" does not exist.', 361, $this->source); })()));
                            // line 362
                            yield "                                ";
                        } else {
                            // line 363
                            yield "                                    ";
                            // line 364
                            yield "                                    ";
                            $context["defaultHours"] = ["morning" => 4, "afternoon" => 6, "evening" => 4, "night" => 10];
                            // line 370
                            yield "                                    ";
                            $context["dayTotal"] = ((isset($context["dayTotal"]) || array_key_exists("dayTotal", $context) ? $context["dayTotal"] : (function () { throw new RuntimeError('Variable "dayTotal" does not exist.', 370, $this->source); })()) + (((CoreExtension::getAttribute($this->env, $this->source, ($context["defaultHours"] ?? null), $context["slot"], [], "array", true, true, false, 370) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["defaultHours"]) || array_key_exists("defaultHours", $context) ? $context["defaultHours"] : (function () { throw new RuntimeError('Variable "defaultHours" does not exist.', 370, $this->source); })()), $context["slot"], [], "array", false, false, false, 370)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["defaultHours"]) || array_key_exists("defaultHours", $context) ? $context["defaultHours"] : (function () { throw new RuntimeError('Variable "defaultHours" does not exist.', 370, $this->source); })()), $context["slot"], [], "array", false, false, false, 370)) : (0)));
                            // line 371
                            yield "                                ";
                        }
                        // line 372
                        yield "                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['slot'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 373
                    yield "                            ";
                    if (((isset($context["dayTotal"]) || array_key_exists("dayTotal", $context) ? $context["dayTotal"] : (function () { throw new RuntimeError('Variable "dayTotal" does not exist.', 373, $this->source); })()) > 0)) {
                        // line 374
                        yield "                                <div class=\"flex justify-between\">
                                    <span class=\"text-gray-600\">
                                        ";
                        // line 376
                        if (($context["day"] == "monday")) {
                            yield "Lun";
                        }
                        // line 377
                        yield "                                        ";
                        if (($context["day"] == "tuesday")) {
                            yield "Mar";
                        }
                        // line 378
                        yield "                                        ";
                        if (($context["day"] == "wednesday")) {
                            yield "Mié";
                        }
                        // line 379
                        yield "                                        ";
                        if (($context["day"] == "thursday")) {
                            yield "Jue";
                        }
                        // line 380
                        yield "                                        ";
                        if (($context["day"] == "friday")) {
                            yield "Vie";
                        }
                        // line 381
                        yield "                                        ";
                        if (($context["day"] == "saturday")) {
                            yield "Sáb";
                        }
                        // line 382
                        yield "                                        ";
                        if (($context["day"] == "sunday")) {
                            yield "Dom";
                        }
                        yield ":
                                    </span>
                                    <span class=\"font-medium text-gray-900\">";
                        // line 384
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["dayTotal"]) || array_key_exists("dayTotal", $context) ? $context["dayTotal"] : (function () { throw new RuntimeError('Variable "dayTotal" does not exist.', 384, $this->source); })()), "html", null, true);
                        yield "h</span>
                                </div>
                            ";
                    }
                    // line 387
                    yield "                        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['day'], $context['slots'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 388
                yield "                    ";
            }
            // line 389
            yield "                </div>

                ";
            // line 391
            if ((($tmp = (isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 391, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 392
                yield "                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Costo mensual estimado</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">~";
                // line 394
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 394, $this->source); })()) * CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 394, $this->source); })()), "caregiver", [], "any", false, false, false, 394), "hourlyRate", [], "any", false, false, false, 394)) * 4.3)), "html", null, true);
                yield "€</div>
                    <div class=\"text-xs text-gray-500\">(";
                // line 395
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 395, $this->source); })()), "caregiver", [], "any", false, false, false, 395), "hourlyRate", [], "any", false, false, false, 395), "html", null, true);
                yield "€/h)</div>
                </div>
                ";
            } else {
                // line 398
                yield "                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Ingresos mensuales estimados</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">~";
                // line 400
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 400, $this->source); })()) * CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 400, $this->source); })()), "caregiver", [], "any", false, false, false, 400), "hourlyRate", [], "any", false, false, false, 400)) * 4.3)), "html", null, true);
                yield "€</div>
                    <div class=\"text-xs text-gray-500\">(";
                // line 401
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 401, $this->source); })()), "caregiver", [], "any", false, false, false, 401), "hourlyRate", [], "any", false, false, false, 401), "html", null, true);
                yield "€/h)</div>
                </div>
                ";
            }
            // line 404
            yield "                ";
        }
        yield " ";
        // line 405
        yield "
                <div class=\"pt-3 sm:pt-4 border-t border-gray-200 space-y-2\">
                    ";
        // line 407
        if (((isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 407, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 407, $this->source); })()), "workMode", [], "any", false, false, false, 407) != "live-in"))) {
            // line 408
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_schedule_modify", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 408, $this->source); })()), "id", [], "any", false, false, false, 408)]), "html", null, true);
            yield "\"
                       class=\"w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium text-sm\">
                        <svg class=\"w-4 h-4 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z\"/>
                        </svg>
                        <span class=\"truncate\">Proponer modificación</span>
                    </a>
                    ";
        }
        // line 416
        yield "
                    <a href=\"";
        // line 417
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_conversation_start", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 417, $this->source); })()), "id", [], "any", false, false, false, 417)]), "html", null, true);
        yield "\"
                       class=\"w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm\">
                        <svg class=\"w-4 h-4 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                            <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                        </svg>
                        <span class=\"truncate\">Enviar mensaje</span>
                    </a>

                    ";
        // line 426
        if ((($tmp =  !(isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 426, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 427
            yield "                    <button @click=\"showEndMissionModal = true\"
                            class=\"w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm\">
                        <svg class=\"w-4 h-4 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <span class=\"truncate\">Finalizar trabajo</span>
                    </button>
                    ";
        }
        // line 435
        yield "                </div>
            </div>
        </div>
    </div>

    <!-- Messages section -->
    ";
        // line 441
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 441, $this->source); })()), "familyMessage", [], "any", false, false, false, 441) || CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 441, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 441))) {
            // line 442
            yield "    <div class=\"mt-4 sm:mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h3 class=\"text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4\">💬 Mensajes</h3>
        <div class=\"space-y-3 sm:space-y-4\">
            ";
            // line 445
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 445, $this->source); })()), "familyMessage", [], "any", false, false, false, 445)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 446
                yield "                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-sm sm:text-base font-medium text-blue-900 mb-1\">Familia:</div>
                    <p class=\"text-xs sm:text-sm text-blue-800\">";
                // line 448
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 448, $this->source); })()), "familyMessage", [], "any", false, false, false, 448), "html", null, true);
                yield "</p>
                </div>
            ";
            }
            // line 451
            yield "            ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 451, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 451)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 452
                yield "                <div class=\"bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-sm sm:text-base font-medium text-green-900 mb-1\">Cuidador:</div>
                    <p class=\"text-xs sm:text-sm text-green-800\">";
                // line 454
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 454, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 454), "html", null, true);
                yield "</p>
                </div>
            ";
            }
            // line 457
            yield "        </div>
    </div>
    ";
        }
        // line 460
        yield "
    <!-- Modal de confirmación para finalizar trabajo -->
    ";
        // line 462
        if ((($tmp =  !(isset($context["isFamily"]) || array_key_exists("isFamily", $context) ? $context["isFamily"] : (function () { throw new RuntimeError('Variable "isFamily" does not exist.', 462, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 463
            yield "    <template x-if=\"showEndMissionModal\">
            <div style=\"background-color: rgba(0, 0, 0, 0.5);\"
                 class=\"fixed inset-0 flex items-center justify-center z-50 p-4\"
                 @click.self=\"showEndMissionModal = false\">
                <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
                    <div class=\"bg-red-600 border-b border-red-700 px-6 py-4 rounded-t-lg\">
                        <h3 class=\"text-lg font-bold text-white\">⚠️ Finalizar trabajo</h3>
                    </div>

                    <div class=\"p-6\">
                        <p class=\"text-gray-700 mb-4\">
                            ¿Estás seguro de que quieres finalizar este trabajo con la familia ";
            // line 474
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 474, $this->source); })()), "family", [], "any", false, false, false, 474), "firstName", [], "any", false, false, false, 474), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 474, $this->source); })()), "family", [], "any", false, false, false, 474), "lastName", [], "any", false, false, false, 474), "html", null, true);
            yield "?
                        </p>

                        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4\">
                            <p class=\"text-sm text-yellow-800\">
                                Esta acción marcará el planning como finalizado y notificará a la familia.
                            </p>
                        </div>

                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">Motivo de finalización *</label>
                            <textarea x-model=\"endReason\"
                                      rows=\"3\"
                                      placeholder=\"Explica brevemente por qué finalizas este trabajo...\"
                                      class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500\"></textarea>
                        </div>
                    </div>

                    <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                        <button @click=\"showEndMissionModal = false\"
                                :disabled=\"submitting\"
                                class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium disabled:opacity-50\">
                            Cancelar
                        </button>
                        <button @click=\"endMission()\"
                                :disabled=\"submitting || !endReason.trim()\"
                                class=\"px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                            <span x-show=\"!submitting\">Finalizar trabajo</span>
                            <span x-show=\"submitting\">Finalizando...</span>
                        </button>
                    </div>
                </div>
            </div>
    </template>
    ";
        }
        // line 509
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
        return "work_schedule/confirmed.html.twig";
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
        return array (  985 => 509,  945 => 474,  932 => 463,  930 => 462,  926 => 460,  921 => 457,  915 => 454,  911 => 452,  908 => 451,  902 => 448,  898 => 446,  896 => 445,  891 => 442,  889 => 441,  881 => 435,  871 => 427,  869 => 426,  857 => 417,  854 => 416,  842 => 408,  840 => 407,  836 => 405,  832 => 404,  826 => 401,  822 => 400,  818 => 398,  812 => 395,  808 => 394,  804 => 392,  802 => 391,  798 => 389,  795 => 388,  789 => 387,  783 => 384,  775 => 382,  770 => 381,  765 => 380,  760 => 379,  755 => 378,  750 => 377,  746 => 376,  742 => 374,  739 => 373,  733 => 372,  730 => 371,  727 => 370,  724 => 364,  722 => 363,  719 => 362,  716 => 361,  713 => 360,  710 => 359,  707 => 358,  704 => 357,  701 => 356,  698 => 355,  695 => 354,  692 => 353,  690 => 352,  687 => 351,  682 => 350,  679 => 349,  674 => 348,  671 => 347,  669 => 338,  662 => 334,  657 => 331,  654 => 330,  648 => 329,  642 => 328,  639 => 327,  636 => 326,  633 => 320,  631 => 319,  628 => 318,  625 => 317,  622 => 316,  619 => 315,  616 => 314,  613 => 313,  610 => 312,  607 => 311,  604 => 310,  601 => 309,  599 => 308,  596 => 307,  591 => 306,  586 => 305,  583 => 304,  581 => 303,  578 => 302,  574 => 300,  567 => 296,  563 => 294,  556 => 290,  552 => 288,  550 => 287,  539 => 279,  530 => 273,  520 => 265,  518 => 264,  510 => 258,  508 => 257,  504 => 256,  495 => 249,  493 => 248,  488 => 245,  482 => 244,  477 => 241,  471 => 240,  461 => 233,  453 => 227,  447 => 226,  439 => 223,  428 => 214,  425 => 213,  422 => 212,  419 => 211,  416 => 210,  413 => 209,  410 => 208,  407 => 207,  404 => 206,  402 => 205,  399 => 204,  395 => 203,  387 => 198,  382 => 195,  379 => 194,  375 => 193,  371 => 191,  369 => 182,  363 => 178,  358 => 175,  352 => 172,  348 => 170,  346 => 169,  339 => 164,  332 => 159,  325 => 154,  323 => 153,  319 => 151,  312 => 146,  305 => 141,  303 => 140,  299 => 138,  292 => 133,  285 => 128,  283 => 127,  280 => 126,  278 => 125,  268 => 118,  259 => 112,  250 => 106,  240 => 98,  238 => 97,  233 => 94,  226 => 89,  221 => 87,  218 => 86,  216 => 85,  212 => 84,  200 => 74,  191 => 68,  179 => 58,  177 => 57,  171 => 53,  163 => 51,  155 => 49,  153 => 48,  145 => 43,  132 => 33,  118 => 22,  102 => 8,  89 => 7,  66 => 5,  56 => 1,  54 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends isFamily ? 'family/base_dashboard.html.twig' : 'caregiver/base_dashboard.html.twig' %}

{% set currentPage = 'bookings' %}

{% block title %}Planning Confirmado{% endblock %}

{% block content %}
<div class=\"mb-4 sm:mb-6\" x-data=\"{
    showEndMissionModal: false,
    endReason: '',
    submitting: false,

    async endMission() {
        if (!this.endReason.trim()) {
            alert('Por favor, indica el motivo de la finalización');
            return;
        }

        this.submitting = true;

        try {
            const response = await fetch('/api/work-schedule/{{ workSchedule.id }}/end', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reason: this.endReason })
            });

            if (!response.ok) throw new Error('Error al finalizar trabajo');

            const result = await response.json();

            // Redireccionar al dashboard
            window.location.href = '{{ path('app_caregiver_dashboard') }}';
        } catch (error) {
            console.error('Error:', error);
            alert('Hubo un error al finalizar el trabajo. Intenta de nuevo.');
            this.submitting = false;
        }
    }
}\">
    <!-- Header -->
    <div class=\"mb-4 sm:mb-6\">
        <a href=\"{{ isFamily ? path('app_family_dashboard') : path('app_caregiver_bookings') }}\" class=\"text-primary-600 hover:text-primary-700 font-medium text-sm mb-2 inline-block\">
            ← Volver a Mis Reservas
        </a>
        <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">✅ Planning confirmado</h1>
        <p class=\"text-sm sm:text-base text-gray-600 mt-1\">
            {% if isFamily %}
                con {{ workSchedule.caregiver.firstName }} {{ workSchedule.caregiver.lastName }}
            {% else %}
                con la familia {{ workSchedule.family.firstName }} {{ workSchedule.family.lastName }}
            {% endif %}
        </p>
    </div>

    <!-- Info banner -->
    {% if workSchedule.workMode == 'live-in' %}
    <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6\">
        <div class=\"flex gap-2 sm:gap-3\">
            <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1 min-w-0\">
                <p class=\"text-xs sm:text-sm text-purple-800\">
                    <strong>🏠 Trabajo interno confirmado</strong> - Contrato de cuidado con residencia acordado entre ambas partes.
                </p>
                <p class=\"text-xs text-purple-700 mt-1\">
                    📅 Inicio: {{ workSchedule.startDate|date('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>
    {% else %}
    <div class=\"bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6\">
        <div class=\"flex gap-2 sm:gap-3\">
            <svg class=\"w-5 h-5 text-green-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1 min-w-0\">
                <p class=\"text-xs sm:text-sm text-green-800\">
                    <strong>⏰ Trabajo por horas confirmado</strong> - Horario de trabajo acordado entre ambas partes.
                </p>
                <p class=\"text-xs text-green-700 mt-1\">
                    📅 Desde: {{ workSchedule.startDate|date('d/m/Y') }}
                    {% if workSchedule.nextReviewDate %}
                    <span class=\"hidden sm:inline\">|</span>
                    <span class=\"block sm:inline mt-0.5 sm:mt-0\">⏰ Próxima revisión: {{ workSchedule.nextReviewDate|date('d/m/Y') }}</span>
                    {% endif %}
                </p>
            </div>
        </div>
    </div>
    {% endif %}

    <div class=\"flex flex-col lg:flex-row gap-6\">
        <!-- Vista Live-in o Hourly -->
        {% if workSchedule.workMode == 'live-in' %}
        <!-- Vista para trabajo interno -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
            <h2 class=\"text-lg sm:text-xl font-semibold text-gray-900 mb-4 sm:mb-6\">🏠 Detalles del Trabajo Interno</h2>

            <div class=\"space-y-6\">
                <!-- Fecha de inicio -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-2\">📅 Fecha de inicio</h3>
                    <p class=\"text-base text-purple-800\">{{ workSchedule.startDate|date('d/m/Y') }}</p>
                </div>

                <!-- Días libres -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-2\">🗓️ Días libres acordados</h3>
                    <p class=\"text-base text-purple-800\">{{ workSchedule.daysOff }}</p>
                </div>

                <!-- Tarifa mensual -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-2\">💰 Tarifa mensual</h3>
                    <p class=\"text-2xl font-bold text-purple-900\">{{ workSchedule.agreedRate }}€<span class=\"text-base font-normal text-purple-700\">/mes</span></p>
                </div>

                <!-- Alojamiento incluido -->
                <div class=\"bg-purple-50 border border-purple-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-purple-900 mb-3\">🏡 Alojamiento incluido</h3>
                    <div class=\"space-y-2\">
                        {% set accommodation = workSchedule.accommodationDetails %}
                        <div class=\"flex items-center gap-2\">
                            {% if accommodation.privateRoom %}
                                <svg class=\"w-5 h-5 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-purple-800\">Habitación individual</span>
                            {% else %}
                                <svg class=\"w-5 h-5 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-gray-500\">Habitación individual (no incluida)</span>
                            {% endif %}
                        </div>
                        <div class=\"flex items-center gap-2\">
                            {% if accommodation.privateBathroom %}
                                <svg class=\"w-5 h-5 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-purple-800\">Baño privado</span>
                            {% else %}
                                <svg class=\"w-5 h-5 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-gray-500\">Baño privado (no incluido)</span>
                            {% endif %}
                        </div>
                        <div class=\"flex items-center gap-2\">
                            {% if accommodation.mealsIncluded %}
                                <svg class=\"w-5 h-5 text-green-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-purple-800\">Comidas incluidas</span>
                            {% else %}
                                <svg class=\"w-5 h-5 text-gray-400\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <span class=\"text-gray-500\">Comidas incluidas (no)</span>
                            {% endif %}
                        </div>
                    </div>
                </div>

                <!-- Descripción del trabajo (si existe en familyMessage) -->
                {% if workSchedule.familyMessage %}
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                    <h3 class=\"text-sm font-semibold text-blue-900 mb-2\">📝 Descripción del trabajo</h3>
                    <p class=\"text-sm text-blue-800 whitespace-pre-line\">{{ workSchedule.familyMessage }}</p>
                </div>
                {% endif %}
            </div>
        </div>
        {% else %}
        <!-- Vista para trabajo por horas (original) -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
            <h2 class=\"text-lg sm:text-xl font-semibold text-gray-900 mb-4 sm:mb-6\">📋 Planning Semanal</h2>

            {% set days = [
                {key: 'monday', label: 'Lunes'},
                {key: 'tuesday', label: 'Martes'},
                {key: 'wednesday', label: 'Miércoles'},
                {key: 'thursday', label: 'Jueves'},
                {key: 'friday', label: 'Viernes'},
                {key: 'saturday', label: 'Sábado'},
                {key: 'sunday', label: 'Domingo'}
            ] %}

            <div class=\"space-y-3 sm:space-y-4\">
                {% for day in days %}
                    {% if workSchedule.schedule.weekly is defined and workSchedule.schedule.weekly[day.key] is defined and workSchedule.schedule.weekly[day.key]|length > 0 %}
                        <!-- Día de la semana -->
                        <div>
                            <div class=\"bg-primary-100 px-3 sm:px-4 py-2 rounded-t-lg border-b-2 border-primary-300\">
                                <h3 class=\"text-sm sm:text-base font-semibold text-primary-900\">{{ day.label }}</h3>
                            </div>

                            <!-- Horarios del día -->
                            <div class=\"bg-white border border-gray-200 rounded-b-lg divide-y divide-gray-100\">
                                {% for slot in workSchedule.schedule.weekly[day.key] %}
                                    {% if slot is iterable and slot.startTime is defined %}
                                        {# Calculer les heures #}
                                        {% set startParts = slot.startTime|split(':') %}
                                        {% set endParts = slot.endTime|split(':') %}
                                        {% set startMinutes = (startParts[0]|number_format * 60) + startParts[1]|number_format %}
                                        {% set endMinutes = (endParts[0]|number_format * 60) + endParts[1]|number_format %}
                                        {% if endMinutes < startMinutes %}
                                            {% set endMinutes = endMinutes + (24 * 60) %}
                                        {% endif %}
                                        {% set slotHours = (endMinutes - startMinutes) / 60 %}

                                        <div class=\"px-3 sm:px-4 py-3 hover:bg-gray-50 transition\">
                                            <div class=\"flex items-start sm:items-center gap-2 sm:gap-3\">
                                                <!-- Indicador verde -->
                                                <div class=\"w-3 h-3 bg-green-500 rounded-full flex-shrink-0 mt-1 sm:mt-0\"></div>

                                                <!-- Horario y detalles -->
                                                <div class=\"flex-1 min-w-0\">
                                                    <div class=\"font-medium text-gray-900 text-sm sm:text-base\">
                                                        {{ slot.startTime }} - {{ slot.endTime }}
                                                    </div>
                                                    <div class=\"text-xs sm:text-sm text-gray-600 mt-0.5\">
                                                        {{ slotHours }} hora{% if slotHours > 1 %}s{% endif %}
                                                    </div>
                                                </div>

                                                <!-- Ingresos/Costo por turno -->
                                                <div class=\"text-right flex-shrink-0\">
                                                    <div class=\"text-sm sm:text-base font-medium text-gray-900\">
                                                        ~{{ (slotHours * workSchedule.caregiver.hourlyRate)|round }}€
                                                    </div>
                                                    <div class=\"text-xs text-gray-500 hidden sm:block\">por turno</div>
                                                </div>
                                            </div>
                                        </div>
                                    {% endif %}
                                {% endfor %}
                            </div>
                        </div>
                    {% endif %}
                {% endfor %}
            </div>

            <!-- Si no hay horarios -->
            {% if workSchedule.schedule|length == 0 %}
                <div class=\"text-center py-12 text-gray-500\">
                    <svg class=\"w-16 h-16 mx-auto text-gray-300 mb-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <p>No hay horarios definidos</p>
                </div>
            {% endif %}
        </div>
        {% endif %} {# End hourly/live-in conditional #}

        <!-- Panel lateral - Resumen y acciones -->
        <div class=\"lg:w-80 flex-shrink-0\">
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 space-y-4\">
                <h3 class=\"text-base sm:text-lg font-semibold text-gray-900 mb-4\">📊 Resumen</h3>

                {% if workSchedule.workMode == 'live-in' %}
                <!-- Resumen para trabajo interno -->
                <div class=\"bg-purple-50 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-xs text-purple-700 mb-1\">Tipo de trabajo</div>
                    <div class=\"text-xl sm:text-2xl font-bold text-purple-900\">🏠 Interno</div>
                </div>

                <div class=\"bg-purple-50 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-xs text-purple-700 mb-1\">Tarifa mensual</div>
                    <div class=\"text-2xl sm:text-3xl font-bold text-purple-900\">{{ workSchedule.agreedRate }}€</div>
                </div>

                <div class=\"space-y-2 text-xs sm:text-sm\">
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">Inicio:</span>
                        <span class=\"font-medium text-gray-900\">{{ workSchedule.startDate|date('d/m/Y') }}</span>
                    </div>
                    <div class=\"flex justify-between\">
                        <span class=\"text-gray-600\">Disponibilidad:</span>
                        <span class=\"font-medium text-gray-900\">24/7</span>
                    </div>
                </div>

                {% if isFamily %}
                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Costo mensual</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">{{ workSchedule.agreedRate }}€</div>
                    <div class=\"text-xs text-gray-500\">(tarifa fija mensual)</div>
                </div>
                {% else %}
                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Ingresos mensuales</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">{{ workSchedule.agreedRate }}€</div>
                    <div class=\"text-xs text-gray-500\">(tarifa fija mensual)</div>
                </div>
                {% endif %}

                {% else %}
                <!-- Resumen para trabajo por horas (original) -->
                {% set totalHours = 0 %}
                {% if workSchedule.schedule.weekly is defined %}
                    {% for day, slots in workSchedule.schedule.weekly %}
                        {% for slot in slots %}
                            {% if slot is iterable and slot.startTime is defined %}
                                {# Calculer les heures à partir des horaires précis #}
                                {% set startParts = slot.startTime|split(':') %}
                                {% set endParts = slot.endTime|split(':') %}
                                {% set startMinutes = (startParts[0]|number_format * 60) + startParts[1]|number_format %}
                                {% set endMinutes = (endParts[0]|number_format * 60) + endParts[1]|number_format %}
                                {% if endMinutes < startMinutes %}
                                    {% set endMinutes = endMinutes + (24 * 60) %}
                                {% endif %}
                                {% set hours = (endMinutes - startMinutes) / 60 %}
                                {% set totalHours = totalHours + hours %}
                            {% else %}
                                {# Horaires par défaut selon le slot #}
                                {% set defaultHours = {
                                    'morning': 4,
                                    'afternoon': 6,
                                    'evening': 4,
                                    'night': 10
                                } %}
                                {% set totalHours = totalHours + (defaultHours[slot] ?? 0) %}
                            {% endif %}
                        {% endfor %}
                    {% endfor %}
                {% endif %}

                <div class=\"bg-primary-50 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-xs text-gray-600 mb-1\">Total horas/semana</div>
                    <div class=\"text-2xl sm:text-3xl font-bold text-primary-700\">{{ totalHours }}h</div>
                </div>

                <div class=\"space-y-2 text-xs sm:text-sm\">
                    {% set dayHours = {
                        monday: 0,
                        tuesday: 0,
                        wednesday: 0,
                        thursday: 0,
                        friday: 0,
                        saturday: 0,
                        sunday: 0
                    } %}
                    {% if workSchedule.schedule.weekly is defined %}
                        {% for day, slots in workSchedule.schedule.weekly %}
                            {% set dayTotal = 0 %}
                            {% for slot in slots %}
                                {% if slot is iterable and slot.startTime is defined %}
                                    {# Calculer les heures #}
                                    {% set startParts = slot.startTime|split(':') %}
                                    {% set endParts = slot.endTime|split(':') %}
                                    {% set startMinutes = (startParts[0]|number_format * 60) + startParts[1]|number_format %}
                                    {% set endMinutes = (endParts[0]|number_format * 60) + endParts[1]|number_format %}
                                    {% if endMinutes < startMinutes %}
                                        {% set endMinutes = endMinutes + (24 * 60) %}
                                    {% endif %}
                                    {% set hours = (endMinutes - startMinutes) / 60 %}
                                    {% set dayTotal = dayTotal + hours %}
                                {% else %}
                                    {# Horaires par défaut #}
                                    {% set defaultHours = {
                                        'morning': 4,
                                        'afternoon': 6,
                                        'evening': 4,
                                        'night': 10
                                    } %}
                                    {% set dayTotal = dayTotal + (defaultHours[slot] ?? 0) %}
                                {% endif %}
                            {% endfor %}
                            {% if dayTotal > 0 %}
                                <div class=\"flex justify-between\">
                                    <span class=\"text-gray-600\">
                                        {% if day == 'monday' %}Lun{% endif %}
                                        {% if day == 'tuesday' %}Mar{% endif %}
                                        {% if day == 'wednesday' %}Mié{% endif %}
                                        {% if day == 'thursday' %}Jue{% endif %}
                                        {% if day == 'friday' %}Vie{% endif %}
                                        {% if day == 'saturday' %}Sáb{% endif %}
                                        {% if day == 'sunday' %}Dom{% endif %}:
                                    </span>
                                    <span class=\"font-medium text-gray-900\">{{ dayTotal }}h</span>
                                </div>
                            {% endif %}
                        {% endfor %}
                    {% endif %}
                </div>

                {% if isFamily %}
                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Costo mensual estimado</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">~{{ (totalHours * workSchedule.caregiver.hourlyRate * 4.3)|round }}€</div>
                    <div class=\"text-xs text-gray-500\">({{ workSchedule.caregiver.hourlyRate }}€/h)</div>
                </div>
                {% else %}
                <div class=\"pt-3 sm:pt-4 border-t border-gray-200\">
                    <div class=\"text-xs text-gray-600 mb-1\">Ingresos mensuales estimados</div>
                    <div class=\"text-lg sm:text-xl font-bold text-gray-900\">~{{ (totalHours * workSchedule.caregiver.hourlyRate * 4.3)|round }}€</div>
                    <div class=\"text-xs text-gray-500\">({{ workSchedule.caregiver.hourlyRate }}€/h)</div>
                </div>
                {% endif %}
                {% endif %} {# End live-in/hourly summary conditional #}

                <div class=\"pt-3 sm:pt-4 border-t border-gray-200 space-y-2\">
                    {% if isFamily and workSchedule.workMode != 'live-in' %}
                    <a href=\"{{ path('app_family_schedule_modify', {workScheduleId: workSchedule.id}) }}\"
                       class=\"w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium text-sm\">
                        <svg class=\"w-4 h-4 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z\"/>
                        </svg>
                        <span class=\"truncate\">Proponer modificación</span>
                    </a>
                    {% endif %}

                    <a href=\"{{ path('app_conversation_start', {workScheduleId: workSchedule.id}) }}\"
                       class=\"w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm\">
                        <svg class=\"w-4 h-4 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z\"/>
                            <path d=\"M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z\"/>
                        </svg>
                        <span class=\"truncate\">Enviar mensaje</span>
                    </a>

                    {% if not isFamily %}
                    <button @click=\"showEndMissionModal = true\"
                            class=\"w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm\">
                        <svg class=\"w-4 h-4 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <span class=\"truncate\">Finalizar trabajo</span>
                    </button>
                    {% endif %}
                </div>
            </div>
        </div>
    </div>

    <!-- Messages section -->
    {% if workSchedule.familyMessage or workSchedule.caregiverMessage %}
    <div class=\"mt-4 sm:mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <h3 class=\"text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4\">💬 Mensajes</h3>
        <div class=\"space-y-3 sm:space-y-4\">
            {% if workSchedule.familyMessage %}
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-sm sm:text-base font-medium text-blue-900 mb-1\">Familia:</div>
                    <p class=\"text-xs sm:text-sm text-blue-800\">{{ workSchedule.familyMessage }}</p>
                </div>
            {% endif %}
            {% if workSchedule.caregiverMessage %}
                <div class=\"bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4\">
                    <div class=\"text-sm sm:text-base font-medium text-green-900 mb-1\">Cuidador:</div>
                    <p class=\"text-xs sm:text-sm text-green-800\">{{ workSchedule.caregiverMessage }}</p>
                </div>
            {% endif %}
        </div>
    </div>
    {% endif %}

    <!-- Modal de confirmación para finalizar trabajo -->
    {% if not isFamily %}
    <template x-if=\"showEndMissionModal\">
            <div style=\"background-color: rgba(0, 0, 0, 0.5);\"
                 class=\"fixed inset-0 flex items-center justify-center z-50 p-4\"
                 @click.self=\"showEndMissionModal = false\">
                <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
                    <div class=\"bg-red-600 border-b border-red-700 px-6 py-4 rounded-t-lg\">
                        <h3 class=\"text-lg font-bold text-white\">⚠️ Finalizar trabajo</h3>
                    </div>

                    <div class=\"p-6\">
                        <p class=\"text-gray-700 mb-4\">
                            ¿Estás seguro de que quieres finalizar este trabajo con la familia {{ workSchedule.family.firstName }} {{ workSchedule.family.lastName }}?
                        </p>

                        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4\">
                            <p class=\"text-sm text-yellow-800\">
                                Esta acción marcará el planning como finalizado y notificará a la familia.
                            </p>
                        </div>

                        <div>
                            <label class=\"block text-sm font-medium text-gray-700 mb-2\">Motivo de finalización *</label>
                            <textarea x-model=\"endReason\"
                                      rows=\"3\"
                                      placeholder=\"Explica brevemente por qué finalizas este trabajo...\"
                                      class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500\"></textarea>
                        </div>
                    </div>

                    <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                        <button @click=\"showEndMissionModal = false\"
                                :disabled=\"submitting\"
                                class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium disabled:opacity-50\">
                            Cancelar
                        </button>
                        <button @click=\"endMission()\"
                                :disabled=\"submitting || !endReason.trim()\"
                                class=\"px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                            <span x-show=\"!submitting\">Finalizar trabajo</span>
                            <span x-show=\"submitting\">Finalizando...</span>
                        </button>
                    </div>
                </div>
            </div>
    </template>
    {% endif %}
</div>
{% endblock %}
", "work_schedule/confirmed.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/work_schedule/confirmed.html.twig");
    }
}
