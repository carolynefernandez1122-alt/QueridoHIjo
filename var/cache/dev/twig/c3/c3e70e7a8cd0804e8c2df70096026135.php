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

/* family/schedule_propose.html.twig */
class __TwigTemplate_d5f2d8e882e622e68a4a331c6bf08a3d extends Template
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
        return "family/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/schedule_propose.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/schedule_propose.html.twig"));

        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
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

        yield "Definir horarios - Familia";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div x-data=\"schedulePropose()\" class=\"mb-6\">
    <!-- Header -->
    <div class=\"mb-6\">
        <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
        yield "\" class=\"text-primary-600 hover:text-primary-700 font-medium text-sm mb-2 inline-block\">
            ← Volver a Mis Cuidadores
        </a>
        <h1 class=\"text-3xl font-bold text-gray-900\">📅 Definir horarios de trabajo</h1>
        <p class=\"text-gray-600 mt-1\">con ";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 13, $this->source); })()), "firstName", [], "any", false, false, false, 13), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 13, $this->source); })()), "lastName", [], "any", false, false, false, 13), "html", null, true);
        yield "</p>
    </div>

    <!-- Banner planning confirmé existant -->
    ";
        // line 17
        if (((isset($context["confirmedSchedule"]) || array_key_exists("confirmedSchedule", $context) ? $context["confirmedSchedule"] : (function () { throw new RuntimeError('Variable "confirmedSchedule" does not exist.', 17, $this->source); })()) && ((array_key_exists("isModifying", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["isModifying"]) || array_key_exists("isModifying", $context) ? $context["isModifying"] : (function () { throw new RuntimeError('Variable "isModifying" does not exist.', 17, $this->source); })()), false)) : (false)))) {
            // line 18
            yield "    <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-yellow-800\">
                    <strong>⚠️ Modificando planning confirmado</strong> - Estás proponiendo una modificación. El planning actual seguirá activo hasta que ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 25, $this->source); })()), "firstName", [], "any", false, false, false, 25), "html", null, true);
            yield " acepte esta nueva propuesta.
                </p>
                <a href=\"";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_schedule_confirmed", ["workScheduleId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["confirmedSchedule"]) || array_key_exists("confirmedSchedule", $context) ? $context["confirmedSchedule"] : (function () { throw new RuntimeError('Variable "confirmedSchedule" does not exist.', 27, $this->source); })()), "id", [], "any", false, false, false, 27)]), "html", null, true);
            yield "\" class=\"text-sm text-yellow-700 hover:text-yellow-800 font-medium mt-1 inline-block\">
                    ← Volver al planning confirmado
                </a>
            </div>
        </div>
    </div>
    ";
        }
        // line 34
        yield "
    <!-- Info banner -->
    ";
        // line 36
        if (((isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 36, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 36, $this->source); })()), "status", [], "any", false, false, false, 36) == "rejected"))) {
            // line 37
            yield "    <div class=\"bg-red-50 border border-red-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-red-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-red-800\">
                    <strong>❌ Propuesta rechazada</strong> - ";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 44, $this->source); })()), "firstName", [], "any", false, false, false, 44), "html", null, true);
            yield " rechazó tu última propuesta de horarios. Puedes hacer una nueva propuesta adaptada a sus necesidades.
                </p>
            </div>
        </div>
    </div>
    ";
        } else {
            // line 50
            yield "    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800\">
                    📌 Selecciona los horarios que necesitas. <strong>Las zonas en verde claro indican las disponibilidades de ";
            // line 57
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 57, $this->source); })()), "firstName", [], "any", false, false, false, 57), "html", null, true);
            yield "</strong>.
                </p>
            </div>
        </div>
    </div>
    ";
        }
        // line 63
        yield "
    <div class=\"grid grid-cols-1 lg:grid-cols-4 gap-6\">
        <!-- Calendrier principal -->
        <div class=\"lg:col-span-3 bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
            <h2 class=\"text-xl font-semibold text-gray-900 mb-6\">Planning Semanal</h2>

            <!-- Tableau des horaires -->
            <div class=\"overflow-x-auto\">
                <table class=\"w-full border-collapse\">
                    <thead>
                        <tr class=\"bg-gray-50\">
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <th class=\"border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-700\" x-text=\"day.label\"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <td class=\"border border-gray-200 px-2 py-2 align-top\">
                                    <!-- Zone de visualisation des créneaux (timeline 24h) -->
                                    <div class=\"relative h-96 bg-gray-50 rounded-lg mb-2 overflow-hidden\">
                                        <!-- Lignes de repère horaire (0h, 6h, 12h, 18h, 24h) -->
                                        <div class=\"absolute inset-0\">
                                            <div class=\"absolute top-0 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-1/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute top-1/2 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-3/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute bottom-0 left-0 right-0 border-t border-gray-300\"></div>
                                        </div>

                                        <!-- Zones de disponibilité du cuidador (en vert clair) -->
                                        <template x-if=\"caregiverAvailability && caregiverAvailability.weekly && caregiverAvailability.weekly[day.key]\">
                                            <template x-for=\"slot in caregiverAvailability.weekly[day.key]\" :key=\"slot\">
                                                <div :class=\"getAvailabilitySlotPosition(slot)\"
                                                     class=\"absolute left-0 right-0 bg-green-100 border-l-2 border-r-2 border-green-300 opacity-50\"></div>
                                            </template>
                                        </template>

                                        <!-- Créneaux sélectionnés -->
                                        <template x-for=\"(timeSlot, index) in getDaySlots(day.key)\" :key=\"index\">
                                            <div @click=\"editDaySlot(day.key, index)\"
                                                 :style=\"'top: ' + getSlotTopPosition(timeSlot) + '%; height: ' + getSlotHeight(timeSlot) + '%;'\"
                                                 :class=\"isSlotInAvailability(day.key, timeSlot) ? 'bg-primary-100 border-primary-600' : 'bg-red-100 border-red-500'\"
                                                 class=\"absolute left-1 right-1 border-2 rounded cursor-pointer hover:opacity-80 transition flex flex-col items-center justify-center p-1\">
                                                <div class=\"text-xs font-medium text-center\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-primary-700' : 'text-red-700'\"
                                                     x-text=\"timeSlot.startTime + ' - ' + timeSlot.endTime\"></div>
                                                <div class=\"text-[10px] text-center mt-0.5\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-primary-600' : 'text-red-600'\"
                                                     x-text=\"timeSlot.hours + 'h'\"></div>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Bouton ajouter -->
                                    <button @click=\"addDaySlot(day.key)\"
                                            class=\"w-full bg-green-600 text-white rounded-lg py-2 hover:bg-green-700 font-medium text-sm flex items-center justify-center gap-1\">
                                        <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Añadir
                                    </button>
                                </td>
                            </template>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel latéral - Résumé -->
        <div class=\"lg:col-span-1\">
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <h3 class=\"font-semibold text-gray-900 mb-4\">📊 Résumé</h3>

                <div class=\"space-y-4 mb-6\">
                    <div class=\"bg-primary-50 rounded-lg p-3\">
                        <div class=\"text-xs text-gray-600 mb-1\">Total heures/semaine</div>
                        <div class=\"text-2xl font-bold text-primary-700\" x-text=\"totalHours + 'h'\"></div>
                    </div>

                    <div>
                        <div class=\"text-xs font-medium text-gray-700 mb-2\">Répartition:</div>
                        <div class=\"space-y-1 text-sm\">
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <div x-show=\"getDayHours(day.key) > 0\" class=\"flex justify-between\">
                                    <span class=\"text-gray-600\" x-text=\"day.label + ':'\"></span>
                                    <span class=\"font-medium text-gray-900\" x-text=\"getDayHours(day.key) + 'h'\"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class=\"pt-4 border-t border-gray-200\">
                        <div class=\"text-xs text-gray-600 mb-1\">Coût estimé mensuel</div>
                        <div class=\"text-xl font-bold text-gray-900\" x-text=\"'~' + estimatedMonthlyCost + '€'\"></div>
                        <div class=\"text-xs text-gray-500\">(basé sur ";
        // line 160
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 160, $this->source); })()), "hourlyRate", [], "any", false, false, false, 160), "html", null, true);
        yield "€/h)</div>
                    </div>
                </div>

                <div class=\"mb-4\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Mensaje para ";
        // line 165
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 165, $this->source); })()), "firstName", [], "any", false, false, false, 165), "html", null, true);
        yield "</label>
                    <textarea x-model=\"message\"
                              rows=\"3\"
                              placeholder=\"Añadir información adicional...\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\"></textarea>
                </div>

                <div class=\"mb-4\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Fecha de inicio</label>
                    <input type=\"date\" x-model=\"startDate\"
                           class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                </div>

                <button @click=\"submitProposal()\"
                        :disabled=\"totalHours === 0 || submitting\"
                        class=\"w-full bg-primary-600 text-white px-4 py-3 rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!submitting\" x-text=\"(workSchedule && workScheduleStatus !== 'rejected') ? '✏️ Modificar propuesta' : '📤 Enviar propuesta'\"></span>
                    <span x-show=\"submitting\">Enviando...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Historique -->
    ";
        // line 189
        if (((isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 189, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 189, $this->source); })()), "history", [], "any", false, false, false, 189))) {
            // line 190
            yield "    <div class=\"mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <h2 class=\"text-xl font-semibold text-gray-900 mb-4\">📜 Historial de cambios</h2>
        <div class=\"space-y-3\">
            ";
            // line 193
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::reverse($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 193, $this->source); })()), "history", [], "any", false, false, false, 193)));
            foreach ($context['_seq'] as $context["_key"] => $context["entry"]) {
                // line 194
                yield "            ";
                $context["isRejection"] = (CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "action", [], "any", false, false, false, 194) == "rejected");
                // line 195
                yield "            ";
                $context["bgColor"] = (((($tmp = (isset($context["isRejection"]) || array_key_exists("isRejection", $context) ? $context["isRejection"] : (function () { throw new RuntimeError('Variable "isRejection" does not exist.', 195, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-red-50") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 195) == "family")) ? ("bg-blue-50") : ("bg-green-50"))));
                // line 196
                yield "            ";
                $context["iconBg"] = (((($tmp = (isset($context["isRejection"]) || array_key_exists("isRejection", $context) ? $context["isRejection"] : (function () { throw new RuntimeError('Variable "isRejection" does not exist.', 196, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bg-red-200") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 196) == "family")) ? ("bg-blue-200") : ("bg-green-200"))));
                // line 197
                yield "            ";
                $context["iconColor"] = (((($tmp = (isset($context["isRejection"]) || array_key_exists("isRejection", $context) ? $context["isRejection"] : (function () { throw new RuntimeError('Variable "isRejection" does not exist.', 197, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-red-700") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 197) == "family")) ? ("text-blue-700") : ("text-green-700"))));
                // line 198
                yield "            ";
                $context["textColor"] = (((($tmp = (isset($context["isRejection"]) || array_key_exists("isRejection", $context) ? $context["isRejection"] : (function () { throw new RuntimeError('Variable "isRejection" does not exist.', 198, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-red-900") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 198) == "family")) ? ("text-blue-900") : ("text-green-900"))));
                // line 199
                yield "            ";
                $context["textColorLight"] = (((($tmp = (isset($context["isRejection"]) || array_key_exists("isRejection", $context) ? $context["isRejection"] : (function () { throw new RuntimeError('Variable "isRejection" does not exist.', 199, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-red-800") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 199) == "family")) ? ("text-blue-800") : ("text-green-800"))));
                // line 200
                yield "            ";
                $context["messageColor"] = (((($tmp = (isset($context["isRejection"]) || array_key_exists("isRejection", $context) ? $context["isRejection"] : (function () { throw new RuntimeError('Variable "isRejection" does not exist.', 200, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-red-700") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 200) == "family")) ? ("text-blue-700") : ("text-green-700"))));
                // line 201
                yield "
            <div class=\"flex gap-4 items-start p-3 rounded-lg ";
                // line 202
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["bgColor"]) || array_key_exists("bgColor", $context) ? $context["bgColor"] : (function () { throw new RuntimeError('Variable "bgColor" does not exist.', 202, $this->source); })()), "html", null, true);
                yield "\">
                <div class=\"flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center ";
                // line 203
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["iconBg"]) || array_key_exists("iconBg", $context) ? $context["iconBg"] : (function () { throw new RuntimeError('Variable "iconBg" does not exist.', 203, $this->source); })()), "html", null, true);
                yield "\">
                    ";
                // line 204
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 204) == "family")) {
                    // line 205
                    yield "                        <svg class=\"w-5 h-5 ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["iconColor"]) || array_key_exists("iconColor", $context) ? $context["iconColor"] : (function () { throw new RuntimeError('Variable "iconColor" does not exist.', 205, $this->source); })()), "html", null, true);
                    yield "\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z\"/>
                        </svg>
                    ";
                } else {
                    // line 209
                    yield "                        <svg class=\"w-5 h-5 ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["iconColor"]) || array_key_exists("iconColor", $context) ? $context["iconColor"] : (function () { throw new RuntimeError('Variable "iconColor" does not exist.', 209, $this->source); })()), "html", null, true);
                    yield "\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z\" clip-rule=\"evenodd\"/>
                        </svg>
                    ";
                }
                // line 213
                yield "                </div>
                <div class=\"flex-1\">
                    <div class=\"flex items-center gap-2 mb-1\">
                        <span class=\"font-semibold ";
                // line 216
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["textColor"]) || array_key_exists("textColor", $context) ? $context["textColor"] : (function () { throw new RuntimeError('Variable "textColor" does not exist.', 216, $this->source); })()), "html", null, true);
                yield "\">
                            ";
                // line 217
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "actor", [], "any", false, false, false, 217) == "family")) ? ("Familia") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 217, $this->source); })()), "firstName", [], "any", false, false, false, 217), "html", null, true)));
                yield "
                        </span>
                        <span class=\"text-xs text-gray-500\">";
                // line 219
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "timestamp", [], "any", false, false, false, 219), "d/m/Y H:i"), "html", null, true);
                yield "</span>
                    </div>
                    <div class=\"text-sm ";
                // line 221
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["textColorLight"]) || array_key_exists("textColorLight", $context) ? $context["textColorLight"] : (function () { throw new RuntimeError('Variable "textColorLight" does not exist.', 221, $this->source); })()), "html", null, true);
                yield "\">
                        ";
                // line 222
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "action", [], "any", false, false, false, 222) == "proposed")) {
                    // line 223
                    yield "                            📤 Propuso nuevos horarios
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 224
$context["entry"], "action", [], "any", false, false, false, 224) == "modified")) {
                    // line 225
                    yield "                            ✏️ Modificó la propuesta
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 226
$context["entry"], "action", [], "any", false, false, false, 226) == "accepted")) {
                    // line 227
                    yield "                            ✅ Aceptó la propuesta
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 228
$context["entry"], "action", [], "any", false, false, false, 228) == "rejected")) {
                    // line 229
                    yield "                            ❌ Rechazó la propuesta
                        ";
                }
                // line 231
                yield "                    </div>
                    ";
                // line 232
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "message", [], "any", false, false, false, 232)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 233
                    yield "                    <div class=\"text-sm ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["messageColor"]) || array_key_exists("messageColor", $context) ? $context["messageColor"] : (function () { throw new RuntimeError('Variable "messageColor" does not exist.', 233, $this->source); })()), "html", null, true);
                    yield " mt-1 italic\">
                        \"";
                    // line 234
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "message", [], "any", false, false, false, 234), "html", null, true);
                    yield "\"
                    </div>
                    ";
                }
                // line 237
                yield "                </div>
            </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['entry'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 240
            yield "        </div>
    </div>
    ";
        }
        // line 243
        yield "
    <!-- Modal de confirmation -->
    <template x-if=\"showConfirmModal\">
        <div style=\"background-color: rgba(0, 0, 0, 0.35);\"
             class=\"fixed inset-0 flex items-center justify-center z-50\"
             @click.self=\"showConfirmModal = false\">
            <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div class=\"bg-primary-50 border-b border-primary-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"confirmTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700\" x-text=\"confirmMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showConfirmModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"confirmCallback(); showConfirmModal = false\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Confirmar
                </button>
            </div>
            </div>
        </div>
    </template>

    <!-- Modal d'alerte -->
    <template x-if=\"showAlertModal\">
        <div style=\"background-color: rgba(0, 0, 0, 0.35);\"
             class=\"fixed inset-0 flex items-center justify-center z-50\"
             @click.self=\"showAlertModal = false\">
            <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div :class=\"alertType === 'success' ? 'bg-green-50 border-green-200' : alertType === 'error' ? 'bg-red-50 border-red-200' : 'bg-blue-50 border-blue-200'\"
                 class=\"border-b px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"alertTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700\" x-text=\"alertMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end\">
                <button @click=\"showAlertModal = false; if(alertCallback) alertCallback()\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Aceptar
                </button>
            </div>
            </div>
        </div>
    </template>

    <!-- Modal de détails -->
    <template x-if=\"showDetailsModal\">
        <div style=\"background-color: rgba(0, 0, 0, 0.35);\"
             class=\"fixed inset-0 flex items-center justify-center z-50\"
             @click.self=\"showDetailsModal = false\">
            <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
                <div class=\"bg-primary-50 border-b border-primary-200 px-6 py-4 rounded-t-lg\">
                    <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"(editingSlotIndex !== null ? 'Editar horario - ' : 'Añadir horario - ') + selectedDayLabel\"></h3>
                </div>

            <div class=\"p-6 space-y-4\">
                <!-- Hora de inicio -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Hora de inicio</label>
                    <div class=\"flex gap-2\">
                        <select x-model=\"tempStartHour\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <template x-for=\"h in 24\" :key=\"h\">
                                <option :value=\"h-1\" x-text=\"(h-1).toString().padStart(2, '0') + 'h'\"></option>
                            </template>
                        </select>
                        <select x-model=\"tempStartMinute\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <option value=\"0\">00</option>
                            <option value=\"30\">30</option>
                        </select>
                    </div>
                </div>

                <!-- Hora de fin -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Hora de fin</label>
                    <div class=\"flex gap-2\">
                        <select x-model=\"tempEndHour\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <template x-for=\"h in 24\" :key=\"h\">
                                <option :value=\"h-1\" x-text=\"(h-1).toString().padStart(2, '0') + 'h'\"></option>
                            </template>
                        </select>
                        <select x-model=\"tempEndMinute\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <option value=\"0\">00</option>
                            <option value=\"30\">30</option>
                        </select>
                    </div>
                </div>

                <!-- Durée calculée -->
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3\">
                    <div class=\"text-sm text-blue-900\">
                        <span class=\"font-medium\">Duración:</span>
                        <span x-text=\"calculatedDuration\"></span>
                    </div>
                    <div x-show=\"durationError\" class=\"text-xs text-red-600 mt-1\" x-text=\"durationError\"></div>
                </div>

                <!-- Bouton supprimer si on édite un slot existant -->
                <template x-if=\"editingSlotIndex !== null\">
                    <button @click=\"removeSlot()\" class=\"w-full px-4 py-2 text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 font-medium text-sm\">
                        🗑️ Eliminar este horario
                    </button>
                </template>
            </div>

            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showDetailsModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"saveSlotDetails()\"
                        :disabled=\"!!durationError\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    ✓ Confirmar
                </button>
            </div>
            </div>
        </div>
    </template>
</div>

<script>
function schedulePropose() {
    return {
        days: [
            { key: 'monday', label: 'Lun' },
            { key: 'tuesday', label: 'Mar' },
            { key: 'wednesday', label: 'Mié' },
            { key: 'thursday', label: 'Jue' },
            { key: 'friday', label: 'Vie' },
            { key: 'saturday', label: 'Sáb' },
            { key: 'sunday', label: 'Dom' }
        ],
        timeSlots: [
            { key: 'morning', label: 'Mañana', hours: '8h - 12h', icon: '🌅' },
            { key: 'afternoon', label: 'Tarde', hours: '14h - 18h', icon: '☀️' },
            { key: 'evening', label: 'Noche', hours: '19h - 22h', icon: '🌙' },
            { key: 'night', label: 'Madrugada', hours: '23h - 7h', icon: '🌜' }
        ],
        caregiverAvailability: ";
        // line 387
        yield json_encode((isset($context["caregiverAvailability"]) || array_key_exists("caregiverAvailability", $context) ? $context["caregiverAvailability"] : (function () { throw new RuntimeError('Variable "caregiverAvailability" does not exist.', 387, $this->source); })()));
        yield ",
        daySlots: {}, // Structure: { monday: [{hours, startTime, endTime}, ...], ... }
        workSchedule: ";
        // line 389
        yield (((($tmp = (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 389, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 389, $this->source); })()), "schedule", [], "any", false, false, false, 389))) : ("null"));
        yield ",
        workScheduleStatus: ";
        // line 390
        yield (((($tmp = (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 390, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((("'" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 390, $this->source); })()), "status", [], "any", false, false, false, 390)) . "'")) : ("null"));
        yield ",
        message: '',
        startDate: '',
        submitting: false,
        showDetailsModal: false,
        showConfirmModal: false,
        showAlertModal: false,
        confirmTitle: '',
        confirmMessage: '',
        confirmCallback: null,
        alertTitle: '',
        alertMessage: '',
        alertType: 'info', // 'success', 'error', 'info'
        alertCallback: null,
        selectedDay: null,
        selectedDayLabel: '',
        editingSlotIndex: null, // null = nouveau, sinon index du slot à éditer
        tempStartHour: 8,
        tempStartMinute: 0,
        tempEndHour: 10,
        tempEndMinute: 0,
        calculatedDuration: '',
        durationError: '',

        init() {
            // Charger les horaires existants si présents
            if (this.workSchedule) {
                console.log('📅 Loading workSchedule:', this.workSchedule);
                const loadedSlots = {};
                for (const day in this.workSchedule) {
                    loadedSlots[day] = [];
                    for (const slotKey in this.workSchedule[day]) {
                        const slotData = this.workSchedule[day][slotKey];
                        console.log(`Day: \${day}, Slot: \${slotKey}, Data:`, slotData);
                        if (typeof slotData === 'object' && slotData !== null && slotData.hours) {
                            loadedSlots[day].push(slotData);
                        } else {
                            console.warn(`⚠️ Invalid slot data for \${day}/\${slotKey}:`, slotData);
                        }
                    }
                }
                console.log('✅ Loaded slots:', loadedSlots);
                this.daySlots = loadedSlots;
            } else {
                console.log('ℹ️ No workSchedule to load');
            }
        },

        get totalHours() {
            let total = 0;
            for (const day in this.daySlots) {
                for (const slot of this.daySlots[day]) {
                    total += slot.hours;
                }
            }
            return total;
        },

        get estimatedMonthlyCost() {
            const hourlyRate = ";
        // line 449
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 449, $this->source); })()), "hourlyRate", [], "any", false, false, false, 449), "html", null, true);
        yield ";
            return Math.round(this.totalHours * hourlyRate * 4.3);
        },

        showAlert(title, message, type = 'info', callback = null) {
            this.alertTitle = title;
            this.alertMessage = message;
            this.alertType = type;
            this.alertCallback = callback;
            this.showAlertModal = true;
        },

        showConfirm(title, message, callback) {
            this.confirmTitle = title;
            this.confirmMessage = message;
            this.confirmCallback = callback;
            this.showConfirmModal = true;
        },

        getDaySlots(day) {
            return this.daySlots[day] || [];
        },

        getDayHours(day) {
            const slots = this.getDaySlots(day);
            return slots.reduce((total, slot) => total + slot.hours, 0);
        },

        getSlotTopPosition(timeSlot) {
            // Convertir l'heure de début en pourcentage de la journée (0-100%)
            const [hours, minutes] = timeSlot.startTime.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes;
            return (totalMinutes / (24 * 60)) * 100;
        },

        getSlotHeight(timeSlot) {
            // Convertir la durée en pourcentage de la journée
            return (timeSlot.hours / 24) * 100;
        },

        getAvailabilitySlotPosition(slotKey) {
            // Mapper les créneaux aux positions (morning, afternoon, evening, night)
            const positions = {
                morning: 'top-[33.33%] h-[16.67%]',      // 8h-12h = 4h sur 24h
                afternoon: 'top-[58.33%] h-[16.67%]',    // 14h-18h = 4h sur 24h
                evening: 'top-[79.17%] h-[12.5%]',       // 19h-22h = 3h sur 24h
                night: 'top-[95.83%] h-[33.33%]'         // 23h-7h = 8h (wraps around)
            };
            return positions[slotKey] || '';
        },

        isSlotInAvailability(day, timeSlot) {
            if (!this.caregiverAvailability || !this.caregiverAvailability.weekly) {
                return false;
            }

            const availableSlots = this.caregiverAvailability.weekly[day];
            if (!availableSlots || !Array.isArray(availableSlots)) {
                return false;
            }

            // Convertir l'heure de début/fin en minutes
            const [startH, startM] = timeSlot.startTime.split(':').map(Number);
            const [endH, endM] = timeSlot.endTime.split(':').map(Number);
            const slotStart = startH * 60 + startM;
            let slotEnd = endH * 60 + endM;
            if (slotEnd < slotStart) slotEnd += 24 * 60; // Lendemain

            // Vérifier si le créneau est dans l'une des disponibilités
            const slotRanges = {
                morning: { start: 8 * 60, end: 12 * 60 },
                afternoon: { start: 14 * 60, end: 18 * 60 },
                evening: { start: 19 * 60, end: 22 * 60 },
                night: { start: 23 * 60, end: 31 * 60 } // 23h-7h (7h = 24+7)
            };

            for (const availableSlot of availableSlots) {
                const range = slotRanges[availableSlot];
                if (!range) continue;

                // Vérifier si le créneau est complètement dans la disponibilité
                if (slotStart >= range.start && slotEnd <= range.end) {
                    return true;
                }
            }

            return false;
        },

        addDaySlot(day) {
            this.selectedDay = day;
            this.editingSlotIndex = null;

            // Trouver le label du jour
            const dayObj = this.days.find(d => d.key === day);
            this.selectedDayLabel = dayObj ? dayObj.label : day;

            // Valeurs par défaut
            this.tempStartHour = 8;
            this.tempStartMinute = 0;
            this.tempEndHour = 10;
            this.tempEndMinute = 0;

            this.calculateDuration();
            this.showDetailsModal = true;
        },

        editDaySlot(day, slotIndex) {
            this.selectedDay = day;
            this.editingSlotIndex = slotIndex;

            // Trouver le label du jour
            const dayObj = this.days.find(d => d.key === day);
            this.selectedDayLabel = dayObj ? dayObj.label : day;

            // Charger les valeurs du slot existant
            const slot = this.daySlots[day][slotIndex];
            const [startH, startM] = slot.startTime.split(':');
            const [endH, endM] = slot.endTime.split(':');
            this.tempStartHour = parseInt(startH);
            this.tempStartMinute = parseInt(startM);
            this.tempEndHour = parseInt(endH);
            this.tempEndMinute = parseInt(endM);

            this.calculateDuration();
            this.showDetailsModal = true;
        },

        calculateDuration() {
            const startMinutes = this.tempStartHour * 60 + parseInt(this.tempStartMinute);
            let endMinutes = this.tempEndHour * 60 + parseInt(this.tempEndMinute);

            // Gérer le cas où l'heure de fin est le lendemain (pour le créneau nuit)
            if (endMinutes < startMinutes) {
                endMinutes += 24 * 60;
            }

            const durationMinutes = endMinutes - startMinutes;
            const hours = Math.floor(durationMinutes / 60);
            const minutes = durationMinutes % 60;

            if (durationMinutes <= 0) {
                this.calculatedDuration = '-';
                this.durationError = 'La hora de fin debe ser posterior a la hora de inicio';
                return;
            }

            if (minutes !== 0) {
                this.calculatedDuration = `\${hours}h \${minutes}min`;
                this.durationError = 'La duración debe ser un número entero de horas (sin minutos)';
                return;
            }

            this.calculatedDuration = `\${hours}h`;
            this.durationError = '';
        },

        saveSlotDetails() {
            if (this.durationError) return;

            const startTime = `\${this.tempStartHour.toString().padStart(2, '0')}:\${this.tempStartMinute.toString().padStart(2, '0')}`;
            const endTime = `\${this.tempEndHour.toString().padStart(2, '0')}:\${this.tempEndMinute.toString().padStart(2, '0')}`;

            const startMinutes = this.tempStartHour * 60 + parseInt(this.tempStartMinute);
            let endMinutes = this.tempEndHour * 60 + parseInt(this.tempEndMinute);
            if (endMinutes < startMinutes) {
                endMinutes += 24 * 60;
            }
            const hours = (endMinutes - startMinutes) / 60;

            const newSlot = {
                hours: hours,
                startTime: startTime,
                endTime: endTime
            };

            if (!this.daySlots[this.selectedDay]) {
                this.daySlots[this.selectedDay] = [];
            }

            if (this.editingSlotIndex !== null) {
                // Édition d'un slot existant
                this.daySlots[this.selectedDay][this.editingSlotIndex] = newSlot;
            } else {
                // Ajout d'un nouveau slot
                this.daySlots[this.selectedDay].push(newSlot);
            }

            // Forcer la réactivité
            this.daySlots = { ...this.daySlots };
            this.showDetailsModal = false;
        },

        removeSlot() {
            if (this.editingSlotIndex !== null && this.daySlots[this.selectedDay]) {
                this.daySlots[this.selectedDay].splice(this.editingSlotIndex, 1);
                if (this.daySlots[this.selectedDay].length === 0) {
                    delete this.daySlots[this.selectedDay];
                }
                // Forcer la réactivité
                this.daySlots = { ...this.daySlots };
            }
            this.showDetailsModal = false;
        },

        async submitProposal() {
            if (this.totalHours === 0) {
                this.showAlert('Horarios requeridos', 'Debes seleccionar al menos un horario', 'error');
                return;
            }

            this.submitting = true;

            try {
                // Convertir daySlots vers le format attendu par le backend
                const scheduleForBackend = {};
                for (const day in this.daySlots) {
                    scheduleForBackend[day] = {};
                    for (const slot of this.daySlots[day]) {
                        // Générer une clé unique pour chaque slot (slot_0, slot_1, etc.)
                        const slotKey = `slot_\${Object.keys(scheduleForBackend[day]).length}`;
                        scheduleForBackend[day][slotKey] = slot;
                    }
                }

                const response = await fetch('/api/work-schedule/propose', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        caregiverId: ";
        // line 678
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 678, $this->source); })()), "id", [], "any", false, false, false, 678), "html", null, true);
        yield ",
                        schedule: scheduleForBackend,
                        message: this.message,
                        startDate: this.startDate || null
                    })
                });

                if (!response.ok) throw new Error('Error al enviar propuesta');

                const result = await response.json();

                this.showAlert(
                    '✅ Propuesta enviada',
                    '";
        // line 691
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 691, $this->source); })()), "firstName", [], "any", false, false, false, 691), "html", null, true);
        yield " recibirá una notificación de tu propuesta de horarios.',
                    'success',
                    () => { window.location.href = '";
        // line 693
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
        yield "'; }
                );
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('Error', 'No se pudo enviar la propuesta. Intenta de nuevo.', 'error');
            } finally {
                this.submitting = false;
            }
        }
    };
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
        return "family/schedule_propose.html.twig";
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
        return array (  927 => 693,  922 => 691,  906 => 678,  674 => 449,  612 => 390,  608 => 389,  603 => 387,  457 => 243,  452 => 240,  444 => 237,  438 => 234,  433 => 233,  431 => 232,  428 => 231,  424 => 229,  422 => 228,  419 => 227,  417 => 226,  414 => 225,  412 => 224,  409 => 223,  407 => 222,  403 => 221,  398 => 219,  393 => 217,  389 => 216,  384 => 213,  376 => 209,  368 => 205,  366 => 204,  362 => 203,  358 => 202,  355 => 201,  352 => 200,  349 => 199,  346 => 198,  343 => 197,  340 => 196,  337 => 195,  334 => 194,  330 => 193,  325 => 190,  323 => 189,  296 => 165,  288 => 160,  189 => 63,  180 => 57,  171 => 50,  162 => 44,  153 => 37,  151 => 36,  147 => 34,  137 => 27,  132 => 25,  123 => 18,  121 => 17,  112 => 13,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% block title %}Definir horarios - Familia{% endblock %}

{% block content %}
<div x-data=\"schedulePropose()\" class=\"mb-6\">
    <!-- Header -->
    <div class=\"mb-6\">
        <a href=\"{{ path('app_family_caregivers') }}\" class=\"text-primary-600 hover:text-primary-700 font-medium text-sm mb-2 inline-block\">
            ← Volver a Mis Cuidadores
        </a>
        <h1 class=\"text-3xl font-bold text-gray-900\">📅 Definir horarios de trabajo</h1>
        <p class=\"text-gray-600 mt-1\">con {{ caregiver.firstName }} {{ caregiver.lastName }}</p>
    </div>

    <!-- Banner planning confirmé existant -->
    {% if confirmedSchedule and isModifying|default(false) %}
    <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-yellow-800\">
                    <strong>⚠️ Modificando planning confirmado</strong> - Estás proponiendo una modificación. El planning actual seguirá activo hasta que {{ caregiver.firstName }} acepte esta nueva propuesta.
                </p>
                <a href=\"{{ path('app_schedule_confirmed', {workScheduleId: confirmedSchedule.id}) }}\" class=\"text-sm text-yellow-700 hover:text-yellow-800 font-medium mt-1 inline-block\">
                    ← Volver al planning confirmado
                </a>
            </div>
        </div>
    </div>
    {% endif %}

    <!-- Info banner -->
    {% if workSchedule and workSchedule.status == 'rejected' %}
    <div class=\"bg-red-50 border border-red-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-red-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-red-800\">
                    <strong>❌ Propuesta rechazada</strong> - {{ caregiver.firstName }} rechazó tu última propuesta de horarios. Puedes hacer una nueva propuesta adaptada a sus necesidades.
                </p>
            </div>
        </div>
    </div>
    {% else %}
    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800\">
                    📌 Selecciona los horarios que necesitas. <strong>Las zonas en verde claro indican las disponibilidades de {{ caregiver.firstName }}</strong>.
                </p>
            </div>
        </div>
    </div>
    {% endif %}

    <div class=\"grid grid-cols-1 lg:grid-cols-4 gap-6\">
        <!-- Calendrier principal -->
        <div class=\"lg:col-span-3 bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
            <h2 class=\"text-xl font-semibold text-gray-900 mb-6\">Planning Semanal</h2>

            <!-- Tableau des horaires -->
            <div class=\"overflow-x-auto\">
                <table class=\"w-full border-collapse\">
                    <thead>
                        <tr class=\"bg-gray-50\">
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <th class=\"border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-700\" x-text=\"day.label\"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <td class=\"border border-gray-200 px-2 py-2 align-top\">
                                    <!-- Zone de visualisation des créneaux (timeline 24h) -->
                                    <div class=\"relative h-96 bg-gray-50 rounded-lg mb-2 overflow-hidden\">
                                        <!-- Lignes de repère horaire (0h, 6h, 12h, 18h, 24h) -->
                                        <div class=\"absolute inset-0\">
                                            <div class=\"absolute top-0 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-1/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute top-1/2 left-0 right-0 border-t border-gray-300\"></div>
                                            <div class=\"absolute top-3/4 left-0 right-0 border-t border-gray-200\"></div>
                                            <div class=\"absolute bottom-0 left-0 right-0 border-t border-gray-300\"></div>
                                        </div>

                                        <!-- Zones de disponibilité du cuidador (en vert clair) -->
                                        <template x-if=\"caregiverAvailability && caregiverAvailability.weekly && caregiverAvailability.weekly[day.key]\">
                                            <template x-for=\"slot in caregiverAvailability.weekly[day.key]\" :key=\"slot\">
                                                <div :class=\"getAvailabilitySlotPosition(slot)\"
                                                     class=\"absolute left-0 right-0 bg-green-100 border-l-2 border-r-2 border-green-300 opacity-50\"></div>
                                            </template>
                                        </template>

                                        <!-- Créneaux sélectionnés -->
                                        <template x-for=\"(timeSlot, index) in getDaySlots(day.key)\" :key=\"index\">
                                            <div @click=\"editDaySlot(day.key, index)\"
                                                 :style=\"'top: ' + getSlotTopPosition(timeSlot) + '%; height: ' + getSlotHeight(timeSlot) + '%;'\"
                                                 :class=\"isSlotInAvailability(day.key, timeSlot) ? 'bg-primary-100 border-primary-600' : 'bg-red-100 border-red-500'\"
                                                 class=\"absolute left-1 right-1 border-2 rounded cursor-pointer hover:opacity-80 transition flex flex-col items-center justify-center p-1\">
                                                <div class=\"text-xs font-medium text-center\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-primary-700' : 'text-red-700'\"
                                                     x-text=\"timeSlot.startTime + ' - ' + timeSlot.endTime\"></div>
                                                <div class=\"text-[10px] text-center mt-0.5\"
                                                     :class=\"isSlotInAvailability(day.key, timeSlot) ? 'text-primary-600' : 'text-red-600'\"
                                                     x-text=\"timeSlot.hours + 'h'\"></div>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Bouton ajouter -->
                                    <button @click=\"addDaySlot(day.key)\"
                                            class=\"w-full bg-green-600 text-white rounded-lg py-2 hover:bg-green-700 font-medium text-sm flex items-center justify-center gap-1\">
                                        <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                            <path fill-rule=\"evenodd\" d=\"M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z\" clip-rule=\"evenodd\"/>
                                        </svg>
                                        Añadir
                                    </button>
                                </td>
                            </template>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel latéral - Résumé -->
        <div class=\"lg:col-span-1\">
            <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
                <h3 class=\"font-semibold text-gray-900 mb-4\">📊 Résumé</h3>

                <div class=\"space-y-4 mb-6\">
                    <div class=\"bg-primary-50 rounded-lg p-3\">
                        <div class=\"text-xs text-gray-600 mb-1\">Total heures/semaine</div>
                        <div class=\"text-2xl font-bold text-primary-700\" x-text=\"totalHours + 'h'\"></div>
                    </div>

                    <div>
                        <div class=\"text-xs font-medium text-gray-700 mb-2\">Répartition:</div>
                        <div class=\"space-y-1 text-sm\">
                            <template x-for=\"day in days\" :key=\"day.key\">
                                <div x-show=\"getDayHours(day.key) > 0\" class=\"flex justify-between\">
                                    <span class=\"text-gray-600\" x-text=\"day.label + ':'\"></span>
                                    <span class=\"font-medium text-gray-900\" x-text=\"getDayHours(day.key) + 'h'\"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class=\"pt-4 border-t border-gray-200\">
                        <div class=\"text-xs text-gray-600 mb-1\">Coût estimé mensuel</div>
                        <div class=\"text-xl font-bold text-gray-900\" x-text=\"'~' + estimatedMonthlyCost + '€'\"></div>
                        <div class=\"text-xs text-gray-500\">(basé sur {{ caregiver.hourlyRate }}€/h)</div>
                    </div>
                </div>

                <div class=\"mb-4\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Mensaje para {{ caregiver.firstName }}</label>
                    <textarea x-model=\"message\"
                              rows=\"3\"
                              placeholder=\"Añadir información adicional...\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\"></textarea>
                </div>

                <div class=\"mb-4\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Fecha de inicio</label>
                    <input type=\"date\" x-model=\"startDate\"
                           class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                </div>

                <button @click=\"submitProposal()\"
                        :disabled=\"totalHours === 0 || submitting\"
                        class=\"w-full bg-primary-600 text-white px-4 py-3 rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!submitting\" x-text=\"(workSchedule && workScheduleStatus !== 'rejected') ? '✏️ Modificar propuesta' : '📤 Enviar propuesta'\"></span>
                    <span x-show=\"submitting\">Enviando...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Historique -->
    {% if workSchedule and workSchedule.history %}
    <div class=\"mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
        <h2 class=\"text-xl font-semibold text-gray-900 mb-4\">📜 Historial de cambios</h2>
        <div class=\"space-y-3\">
            {% for entry in workSchedule.history|reverse %}
            {% set isRejection = entry.action == 'rejected' %}
            {% set bgColor = isRejection ? 'bg-red-50' : (entry.actor == 'family' ? 'bg-blue-50' : 'bg-green-50') %}
            {% set iconBg = isRejection ? 'bg-red-200' : (entry.actor == 'family' ? 'bg-blue-200' : 'bg-green-200') %}
            {% set iconColor = isRejection ? 'text-red-700' : (entry.actor == 'family' ? 'text-blue-700' : 'text-green-700') %}
            {% set textColor = isRejection ? 'text-red-900' : (entry.actor == 'family' ? 'text-blue-900' : 'text-green-900') %}
            {% set textColorLight = isRejection ? 'text-red-800' : (entry.actor == 'family' ? 'text-blue-800' : 'text-green-800') %}
            {% set messageColor = isRejection ? 'text-red-700' : (entry.actor == 'family' ? 'text-blue-700' : 'text-green-700') %}

            <div class=\"flex gap-4 items-start p-3 rounded-lg {{ bgColor }}\">
                <div class=\"flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center {{ iconBg }}\">
                    {% if entry.actor == 'family' %}
                        <svg class=\"w-5 h-5 {{ iconColor }}\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path d=\"M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z\"/>
                        </svg>
                    {% else %}
                        <svg class=\"w-5 h-5 {{ iconColor }}\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z\" clip-rule=\"evenodd\"/>
                        </svg>
                    {% endif %}
                </div>
                <div class=\"flex-1\">
                    <div class=\"flex items-center gap-2 mb-1\">
                        <span class=\"font-semibold {{ textColor }}\">
                            {{ entry.actor == 'family' ? 'Familia' : caregiver.firstName }}
                        </span>
                        <span class=\"text-xs text-gray-500\">{{ entry.timestamp|date('d/m/Y H:i') }}</span>
                    </div>
                    <div class=\"text-sm {{ textColorLight }}\">
                        {% if entry.action == 'proposed' %}
                            📤 Propuso nuevos horarios
                        {% elseif entry.action == 'modified' %}
                            ✏️ Modificó la propuesta
                        {% elseif entry.action == 'accepted' %}
                            ✅ Aceptó la propuesta
                        {% elseif entry.action == 'rejected' %}
                            ❌ Rechazó la propuesta
                        {% endif %}
                    </div>
                    {% if entry.message %}
                    <div class=\"text-sm {{ messageColor }} mt-1 italic\">
                        \"{{ entry.message }}\"
                    </div>
                    {% endif %}
                </div>
            </div>
            {% endfor %}
        </div>
    </div>
    {% endif %}

    <!-- Modal de confirmation -->
    <template x-if=\"showConfirmModal\">
        <div style=\"background-color: rgba(0, 0, 0, 0.35);\"
             class=\"fixed inset-0 flex items-center justify-center z-50\"
             @click.self=\"showConfirmModal = false\">
            <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div class=\"bg-primary-50 border-b border-primary-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"confirmTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700\" x-text=\"confirmMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showConfirmModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"confirmCallback(); showConfirmModal = false\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Confirmar
                </button>
            </div>
            </div>
        </div>
    </template>

    <!-- Modal d'alerte -->
    <template x-if=\"showAlertModal\">
        <div style=\"background-color: rgba(0, 0, 0, 0.35);\"
             class=\"fixed inset-0 flex items-center justify-center z-50\"
             @click.self=\"showAlertModal = false\">
            <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
            <div :class=\"alertType === 'success' ? 'bg-green-50 border-green-200' : alertType === 'error' ? 'bg-red-50 border-red-200' : 'bg-blue-50 border-blue-200'\"
                 class=\"border-b px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"alertTitle\"></h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700\" x-text=\"alertMessage\"></p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end\">
                <button @click=\"showAlertModal = false; if(alertCallback) alertCallback()\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium\">
                    Aceptar
                </button>
            </div>
            </div>
        </div>
    </template>

    <!-- Modal de détails -->
    <template x-if=\"showDetailsModal\">
        <div style=\"background-color: rgba(0, 0, 0, 0.35);\"
             class=\"fixed inset-0 flex items-center justify-center z-50\"
             @click.self=\"showDetailsModal = false\">
            <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\" @click.stop>
                <div class=\"bg-primary-50 border-b border-primary-200 px-6 py-4 rounded-t-lg\">
                    <h3 class=\"text-lg font-semibold text-gray-900\" x-text=\"(editingSlotIndex !== null ? 'Editar horario - ' : 'Añadir horario - ') + selectedDayLabel\"></h3>
                </div>

            <div class=\"p-6 space-y-4\">
                <!-- Hora de inicio -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Hora de inicio</label>
                    <div class=\"flex gap-2\">
                        <select x-model=\"tempStartHour\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <template x-for=\"h in 24\" :key=\"h\">
                                <option :value=\"h-1\" x-text=\"(h-1).toString().padStart(2, '0') + 'h'\"></option>
                            </template>
                        </select>
                        <select x-model=\"tempStartMinute\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <option value=\"0\">00</option>
                            <option value=\"30\">30</option>
                        </select>
                    </div>
                </div>

                <!-- Hora de fin -->
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Hora de fin</label>
                    <div class=\"flex gap-2\">
                        <select x-model=\"tempEndHour\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <template x-for=\"h in 24\" :key=\"h\">
                                <option :value=\"h-1\" x-text=\"(h-1).toString().padStart(2, '0') + 'h'\"></option>
                            </template>
                        </select>
                        <select x-model=\"tempEndMinute\" @change=\"calculateDuration()\" class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                            <option value=\"0\">00</option>
                            <option value=\"30\">30</option>
                        </select>
                    </div>
                </div>

                <!-- Durée calculée -->
                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3\">
                    <div class=\"text-sm text-blue-900\">
                        <span class=\"font-medium\">Duración:</span>
                        <span x-text=\"calculatedDuration\"></span>
                    </div>
                    <div x-show=\"durationError\" class=\"text-xs text-red-600 mt-1\" x-text=\"durationError\"></div>
                </div>

                <!-- Bouton supprimer si on édite un slot existant -->
                <template x-if=\"editingSlotIndex !== null\">
                    <button @click=\"removeSlot()\" class=\"w-full px-4 py-2 text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 font-medium text-sm\">
                        🗑️ Eliminar este horario
                    </button>
                </template>
            </div>

            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showDetailsModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"saveSlotDetails()\"
                        :disabled=\"!!durationError\"
                        class=\"px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    ✓ Confirmar
                </button>
            </div>
            </div>
        </div>
    </template>
</div>

<script>
function schedulePropose() {
    return {
        days: [
            { key: 'monday', label: 'Lun' },
            { key: 'tuesday', label: 'Mar' },
            { key: 'wednesday', label: 'Mié' },
            { key: 'thursday', label: 'Jue' },
            { key: 'friday', label: 'Vie' },
            { key: 'saturday', label: 'Sáb' },
            { key: 'sunday', label: 'Dom' }
        ],
        timeSlots: [
            { key: 'morning', label: 'Mañana', hours: '8h - 12h', icon: '🌅' },
            { key: 'afternoon', label: 'Tarde', hours: '14h - 18h', icon: '☀️' },
            { key: 'evening', label: 'Noche', hours: '19h - 22h', icon: '🌙' },
            { key: 'night', label: 'Madrugada', hours: '23h - 7h', icon: '🌜' }
        ],
        caregiverAvailability: {{ caregiverAvailability|json_encode|raw }},
        daySlots: {}, // Structure: { monday: [{hours, startTime, endTime}, ...], ... }
        workSchedule: {{ (workSchedule ? workSchedule.schedule|json_encode : 'null')|raw }},
        workScheduleStatus: {{ workSchedule ? (\"'\" ~ workSchedule.status ~ \"'\")|raw : 'null' }},
        message: '',
        startDate: '',
        submitting: false,
        showDetailsModal: false,
        showConfirmModal: false,
        showAlertModal: false,
        confirmTitle: '',
        confirmMessage: '',
        confirmCallback: null,
        alertTitle: '',
        alertMessage: '',
        alertType: 'info', // 'success', 'error', 'info'
        alertCallback: null,
        selectedDay: null,
        selectedDayLabel: '',
        editingSlotIndex: null, // null = nouveau, sinon index du slot à éditer
        tempStartHour: 8,
        tempStartMinute: 0,
        tempEndHour: 10,
        tempEndMinute: 0,
        calculatedDuration: '',
        durationError: '',

        init() {
            // Charger les horaires existants si présents
            if (this.workSchedule) {
                console.log('📅 Loading workSchedule:', this.workSchedule);
                const loadedSlots = {};
                for (const day in this.workSchedule) {
                    loadedSlots[day] = [];
                    for (const slotKey in this.workSchedule[day]) {
                        const slotData = this.workSchedule[day][slotKey];
                        console.log(`Day: \${day}, Slot: \${slotKey}, Data:`, slotData);
                        if (typeof slotData === 'object' && slotData !== null && slotData.hours) {
                            loadedSlots[day].push(slotData);
                        } else {
                            console.warn(`⚠️ Invalid slot data for \${day}/\${slotKey}:`, slotData);
                        }
                    }
                }
                console.log('✅ Loaded slots:', loadedSlots);
                this.daySlots = loadedSlots;
            } else {
                console.log('ℹ️ No workSchedule to load');
            }
        },

        get totalHours() {
            let total = 0;
            for (const day in this.daySlots) {
                for (const slot of this.daySlots[day]) {
                    total += slot.hours;
                }
            }
            return total;
        },

        get estimatedMonthlyCost() {
            const hourlyRate = {{ caregiver.hourlyRate }};
            return Math.round(this.totalHours * hourlyRate * 4.3);
        },

        showAlert(title, message, type = 'info', callback = null) {
            this.alertTitle = title;
            this.alertMessage = message;
            this.alertType = type;
            this.alertCallback = callback;
            this.showAlertModal = true;
        },

        showConfirm(title, message, callback) {
            this.confirmTitle = title;
            this.confirmMessage = message;
            this.confirmCallback = callback;
            this.showConfirmModal = true;
        },

        getDaySlots(day) {
            return this.daySlots[day] || [];
        },

        getDayHours(day) {
            const slots = this.getDaySlots(day);
            return slots.reduce((total, slot) => total + slot.hours, 0);
        },

        getSlotTopPosition(timeSlot) {
            // Convertir l'heure de début en pourcentage de la journée (0-100%)
            const [hours, minutes] = timeSlot.startTime.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes;
            return (totalMinutes / (24 * 60)) * 100;
        },

        getSlotHeight(timeSlot) {
            // Convertir la durée en pourcentage de la journée
            return (timeSlot.hours / 24) * 100;
        },

        getAvailabilitySlotPosition(slotKey) {
            // Mapper les créneaux aux positions (morning, afternoon, evening, night)
            const positions = {
                morning: 'top-[33.33%] h-[16.67%]',      // 8h-12h = 4h sur 24h
                afternoon: 'top-[58.33%] h-[16.67%]',    // 14h-18h = 4h sur 24h
                evening: 'top-[79.17%] h-[12.5%]',       // 19h-22h = 3h sur 24h
                night: 'top-[95.83%] h-[33.33%]'         // 23h-7h = 8h (wraps around)
            };
            return positions[slotKey] || '';
        },

        isSlotInAvailability(day, timeSlot) {
            if (!this.caregiverAvailability || !this.caregiverAvailability.weekly) {
                return false;
            }

            const availableSlots = this.caregiverAvailability.weekly[day];
            if (!availableSlots || !Array.isArray(availableSlots)) {
                return false;
            }

            // Convertir l'heure de début/fin en minutes
            const [startH, startM] = timeSlot.startTime.split(':').map(Number);
            const [endH, endM] = timeSlot.endTime.split(':').map(Number);
            const slotStart = startH * 60 + startM;
            let slotEnd = endH * 60 + endM;
            if (slotEnd < slotStart) slotEnd += 24 * 60; // Lendemain

            // Vérifier si le créneau est dans l'une des disponibilités
            const slotRanges = {
                morning: { start: 8 * 60, end: 12 * 60 },
                afternoon: { start: 14 * 60, end: 18 * 60 },
                evening: { start: 19 * 60, end: 22 * 60 },
                night: { start: 23 * 60, end: 31 * 60 } // 23h-7h (7h = 24+7)
            };

            for (const availableSlot of availableSlots) {
                const range = slotRanges[availableSlot];
                if (!range) continue;

                // Vérifier si le créneau est complètement dans la disponibilité
                if (slotStart >= range.start && slotEnd <= range.end) {
                    return true;
                }
            }

            return false;
        },

        addDaySlot(day) {
            this.selectedDay = day;
            this.editingSlotIndex = null;

            // Trouver le label du jour
            const dayObj = this.days.find(d => d.key === day);
            this.selectedDayLabel = dayObj ? dayObj.label : day;

            // Valeurs par défaut
            this.tempStartHour = 8;
            this.tempStartMinute = 0;
            this.tempEndHour = 10;
            this.tempEndMinute = 0;

            this.calculateDuration();
            this.showDetailsModal = true;
        },

        editDaySlot(day, slotIndex) {
            this.selectedDay = day;
            this.editingSlotIndex = slotIndex;

            // Trouver le label du jour
            const dayObj = this.days.find(d => d.key === day);
            this.selectedDayLabel = dayObj ? dayObj.label : day;

            // Charger les valeurs du slot existant
            const slot = this.daySlots[day][slotIndex];
            const [startH, startM] = slot.startTime.split(':');
            const [endH, endM] = slot.endTime.split(':');
            this.tempStartHour = parseInt(startH);
            this.tempStartMinute = parseInt(startM);
            this.tempEndHour = parseInt(endH);
            this.tempEndMinute = parseInt(endM);

            this.calculateDuration();
            this.showDetailsModal = true;
        },

        calculateDuration() {
            const startMinutes = this.tempStartHour * 60 + parseInt(this.tempStartMinute);
            let endMinutes = this.tempEndHour * 60 + parseInt(this.tempEndMinute);

            // Gérer le cas où l'heure de fin est le lendemain (pour le créneau nuit)
            if (endMinutes < startMinutes) {
                endMinutes += 24 * 60;
            }

            const durationMinutes = endMinutes - startMinutes;
            const hours = Math.floor(durationMinutes / 60);
            const minutes = durationMinutes % 60;

            if (durationMinutes <= 0) {
                this.calculatedDuration = '-';
                this.durationError = 'La hora de fin debe ser posterior a la hora de inicio';
                return;
            }

            if (minutes !== 0) {
                this.calculatedDuration = `\${hours}h \${minutes}min`;
                this.durationError = 'La duración debe ser un número entero de horas (sin minutos)';
                return;
            }

            this.calculatedDuration = `\${hours}h`;
            this.durationError = '';
        },

        saveSlotDetails() {
            if (this.durationError) return;

            const startTime = `\${this.tempStartHour.toString().padStart(2, '0')}:\${this.tempStartMinute.toString().padStart(2, '0')}`;
            const endTime = `\${this.tempEndHour.toString().padStart(2, '0')}:\${this.tempEndMinute.toString().padStart(2, '0')}`;

            const startMinutes = this.tempStartHour * 60 + parseInt(this.tempStartMinute);
            let endMinutes = this.tempEndHour * 60 + parseInt(this.tempEndMinute);
            if (endMinutes < startMinutes) {
                endMinutes += 24 * 60;
            }
            const hours = (endMinutes - startMinutes) / 60;

            const newSlot = {
                hours: hours,
                startTime: startTime,
                endTime: endTime
            };

            if (!this.daySlots[this.selectedDay]) {
                this.daySlots[this.selectedDay] = [];
            }

            if (this.editingSlotIndex !== null) {
                // Édition d'un slot existant
                this.daySlots[this.selectedDay][this.editingSlotIndex] = newSlot;
            } else {
                // Ajout d'un nouveau slot
                this.daySlots[this.selectedDay].push(newSlot);
            }

            // Forcer la réactivité
            this.daySlots = { ...this.daySlots };
            this.showDetailsModal = false;
        },

        removeSlot() {
            if (this.editingSlotIndex !== null && this.daySlots[this.selectedDay]) {
                this.daySlots[this.selectedDay].splice(this.editingSlotIndex, 1);
                if (this.daySlots[this.selectedDay].length === 0) {
                    delete this.daySlots[this.selectedDay];
                }
                // Forcer la réactivité
                this.daySlots = { ...this.daySlots };
            }
            this.showDetailsModal = false;
        },

        async submitProposal() {
            if (this.totalHours === 0) {
                this.showAlert('Horarios requeridos', 'Debes seleccionar al menos un horario', 'error');
                return;
            }

            this.submitting = true;

            try {
                // Convertir daySlots vers le format attendu par le backend
                const scheduleForBackend = {};
                for (const day in this.daySlots) {
                    scheduleForBackend[day] = {};
                    for (const slot of this.daySlots[day]) {
                        // Générer une clé unique pour chaque slot (slot_0, slot_1, etc.)
                        const slotKey = `slot_\${Object.keys(scheduleForBackend[day]).length}`;
                        scheduleForBackend[day][slotKey] = slot;
                    }
                }

                const response = await fetch('/api/work-schedule/propose', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        caregiverId: {{ caregiver.id }},
                        schedule: scheduleForBackend,
                        message: this.message,
                        startDate: this.startDate || null
                    })
                });

                if (!response.ok) throw new Error('Error al enviar propuesta');

                const result = await response.json();

                this.showAlert(
                    '✅ Propuesta enviada',
                    '{{ caregiver.firstName }} recibirá una notificación de tu propuesta de horarios.',
                    'success',
                    () => { window.location.href = '{{ path('app_family_caregivers') }}'; }
                );
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('Error', 'No se pudo enviar la propuesta. Intenta de nuevo.', 'error');
            } finally {
                this.submitting = false;
            }
        }
    };
}
</script>
{% endblock %}
", "family/schedule_propose.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/schedule_propose.html.twig");
    }
}
