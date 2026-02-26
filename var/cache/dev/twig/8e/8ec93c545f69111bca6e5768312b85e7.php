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

/* caregiver/_partials/schedule_grid.html.twig */
class __TwigTemplate_7880b4d94a74b40a92bd7bb64af07bc1 extends Template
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

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/_partials/schedule_grid.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/_partials/schedule_grid.html.twig"));

        // line 2
        yield "<div class=\"schedule-grid\">
    <table class=\"w-full border-collapse\">
        <!-- En-tête: jours de la semaine -->
        <thead>
            <tr>
                <th class=\"p-1 sm:p-2 text-left w-20 sm:w-32\"></th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Lun</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Mar</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Mié</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Jue</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Vie</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Sáb</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Dom</th>
            </tr>
        </thead>
        <tbody>
            <!-- Ligne 1: Mañana -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Mañana</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">8:00 - 12:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>

            <!-- Ligne 2: Tarde -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Tarde</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">12:00 - 18:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>

            <!-- Ligne 3: Noche -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Noche</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">18:00 - 22:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>

            <!-- Ligne 4: Madrugada -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Madrugada</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">22:00 - 8:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Légende -->
    <div class=\"mt-4 sm:mt-6 flex items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-600\">
        <div class=\"flex items-center gap-1.5 sm:gap-2\">
            <div class=\"w-6 h-6 sm:w-8 sm:h-8 rounded-lg border-2 border-primary-600 bg-primary-500 flex items-center justify-center flex-shrink-0\">
                <span class=\"text-white text-sm sm:text-lg\">✓</span>
            </div>
            <span class=\"font-medium\">Disponible</span>
        </div>
        <div class=\"flex items-center gap-1.5 sm:gap-2\">
            <div class=\"w-6 h-6 sm:w-8 sm:h-8 rounded-lg border-2 border-gray-300 bg-white flex-shrink-0\"></div>
            <span class=\"font-medium\">No disponible</span>
        </div>
    </div>
</div>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/_partials/schedule_grid.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  48 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Grille de sélection d'horaires - 7 jours x 4 créneaux #}
<div class=\"schedule-grid\">
    <table class=\"w-full border-collapse\">
        <!-- En-tête: jours de la semaine -->
        <thead>
            <tr>
                <th class=\"p-1 sm:p-2 text-left w-20 sm:w-32\"></th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Lun</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Mar</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Mié</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Jue</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Vie</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Sáb</th>
                <th class=\"p-1 sm:p-2 text-center font-bold text-gray-900 text-xs sm:text-sm\">Dom</th>
            </tr>
        </thead>
        <tbody>
            <!-- Ligne 1: Mañana -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Mañana</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">8:00 - 12:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'morning')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'morning') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'morning')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>

            <!-- Ligne 2: Tarde -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Tarde</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">12:00 - 18:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'afternoon')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'afternoon') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'afternoon')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>

            <!-- Ligne 3: Noche -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Noche</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">18:00 - 22:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'evening')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'evening') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'evening')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>

            <!-- Ligne 4: Madrugada -->
            <tr>
                <td class=\"p-1 sm:p-2 pr-2 sm:pr-4\">
                    <div class=\"text-xs sm:text-sm font-semibold text-gray-900\">Madrugada</div>
                    <div class=\"text-[10px] sm:text-xs text-gray-500\">22:00 - 8:00</div>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('monday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('monday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('monday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('tuesday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('tuesday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('tuesday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('wednesday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('wednesday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('wednesday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('thursday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('thursday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('thursday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('friday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('friday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('friday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('saturday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('saturday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('saturday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
                <td class=\"p-0.5 sm:p-2\">
                    <button type=\"button\" @click=\"toggleSlot('sunday', 'night')\"
                            class=\"h-10 sm:h-16 w-full rounded-lg border-2 transition-all duration-150 hover:scale-105 flex items-center justify-center\"
                            :class=\"isSlotSelected('sunday', 'night') ? 'bg-primary-500 border-primary-600 shadow-md' : 'bg-white border-gray-300 hover:border-primary-400 hover:bg-primary-50'\">
                        <span x-show=\"isSlotSelected('sunday', 'night')\" class=\"text-white text-lg sm:text-2xl font-bold\">✓</span>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Légende -->
    <div class=\"mt-4 sm:mt-6 flex items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-600\">
        <div class=\"flex items-center gap-1.5 sm:gap-2\">
            <div class=\"w-6 h-6 sm:w-8 sm:h-8 rounded-lg border-2 border-primary-600 bg-primary-500 flex items-center justify-center flex-shrink-0\">
                <span class=\"text-white text-sm sm:text-lg\">✓</span>
            </div>
            <span class=\"font-medium\">Disponible</span>
        </div>
        <div class=\"flex items-center gap-1.5 sm:gap-2\">
            <div class=\"w-6 h-6 sm:w-8 sm:h-8 rounded-lg border-2 border-gray-300 bg-white flex-shrink-0\"></div>
            <span class=\"font-medium\">No disponible</span>
        </div>
    </div>
</div>
", "caregiver/_partials/schedule_grid.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/_partials/schedule_grid.html.twig");
    }
}
