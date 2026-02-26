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

/* family/dashboard.html.twig */
class __TwigTemplate_244a895f9907fd40340deee24c67646e extends Template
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
            'page_scripts' => [$this, 'block_page_scripts'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/dashboard.html.twig"));

        // line 3
        $context["currentPage"] = "dashboard";
        // line 1
        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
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

        yield "Dashboard Familiar";
        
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
        yield "<div x-data=\"familyDashboardData()\" data-turbo-cache=\"false\">
    <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900 mb-2\">Cuidadores disponibles</h3>
    <p class=\"text-sm sm:text-base text-gray-600 mb-6\">Encuentra el cuidador perfecto para tu ser querido</p>

    <!-- Message si pas de préférences configurées -->
    ";
        // line 13
        if ((((null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 13, $this->source); })()), "desiredServices", [], "any", false, false, false, 13)) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 13, $this->source); })()), "desiredServices", [], "any", false, false, false, 13))) || (((null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 13, $this->source); })()), "desiredSchedule", [], "any", false, false, false, 13)) ||  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["family"] ?? null), "desiredSchedule", [], "any", false, true, false, 13), "weekly", [], "any", true, true, false, 13)) || Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 13, $this->source); })()), "desiredSchedule", [], "any", false, false, false, 13), "weekly", [], "any", false, false, false, 13))))) {
            // line 14
            yield "    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800 font-medium mb-1\">💡 Consejo</p>
                <p class=\"text-sm text-blue-700 mb-2\">Configura tus preferencias (servicios y horarios) para ver los cuidadores más compatibles con tus necesidades.</p>
                <a href=\"";
            // line 22
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_schedule");
            yield "\" class=\"inline-flex items-center text-sm font-medium text-blue-800 hover:text-blue-900\">
                    Configurar mis preferencias →
                </a>
            </div>
        </div>
    </div>
    ";
        }
        // line 29
        yield "
    <!-- Filtros -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6\">
        <h3 class=\"text-sm sm:text-base font-semibold text-gray-900 mb-3 sm:mb-4\">Filtros adicionales</h3>
        <form x-ref=\"searchForm\" @submit.prevent=\"fetchCaregivers()\" class=\"space-y-4\">
            <!-- Tipo de trabajo -->
            <div>
                <label class=\"block text-xs font-medium text-gray-700 mb-2\">Tipo de trabajo</label>
                <div class=\"flex flex-wrap gap-3\">
                    <label class=\"inline-flex items-center cursor-pointer\">
                        <input type=\"checkbox\" name=\"work_mode[]\" value=\"hourly\" x-model=\"filters.workMode\" class=\"rounded border-gray-300 text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-2 text-sm text-gray-700\">Por horas</span>
                    </label>
                    <label class=\"inline-flex items-center cursor-pointer\">
                        <input type=\"checkbox\" name=\"work_mode[]\" value=\"live-in\" x-model=\"filters.workMode\" class=\"rounded border-gray-300 text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-2 text-gray-700\">🏠 Trabajo interno</span>
                    </label>
                </div>
            </div>

            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4\">
                <div>
                    <label for=\"experience\" class=\"block text-xs font-medium text-gray-700 mb-1.5\">Experiencia mínima</label>
                    <input type=\"number\" id=\"experience\" name=\"experience\" min=\"0\" class=\"block w-full px-3 py-2 text-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 rounded-md\" placeholder=\"Años\">
                </div>
                <div>
                    <label for=\"max_rate\" class=\"block text-xs font-medium text-gray-700 mb-1.5\">
                        <span x-text=\"getRateLabel()\"></span>
                    </label>
                    <input type=\"number\" id=\"max_rate\" name=\"max_rate\" min=\"0\" class=\"block w-full px-3 py-2 text-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 rounded-md\" :placeholder=\"getRatePlaceholder()\">
                </div>
                <div class=\"flex items-center gap-2 sm:gap-3 pt-3 sm:pt-6\">
                    <button type=\"button\"
                            @click=\"toggleCertificationFilter()\"
                            :class=\"withCertifications ? 'bg-primary-600' : 'bg-gray-200'\"
                            class=\"relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2\">
                        <span :class=\"withCertifications ? 'translate-x-5' : 'translate-x-0'\"
                              class=\"pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out\"></span>
                    </button>
                    <label class=\"text-xs sm:text-sm font-medium text-gray-700\">Solo con certificaciones</label>
                </div>
            </div>

            <div class=\"flex flex-col sm:flex-row items-stretch gap-2\">
                <button type=\"submit\" class=\"flex-1 px-4 py-2 text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500\">
                    Aplicar filtros
                </button>
                <button type=\"button\" @click=\"resetFilters()\" class=\"flex-1 px-4 py-2 text-sm font-medium rounded-md text-gray-700 bg-white border border-gray-300 hover:bg-gray-50\">
                    Limpiar
                </button>
            </div>
        </form>
    </div>

    <!-- Testimonial card -->
    <div class=\"bg-gradient-to-r from-primary-50 to-blue-50 rounded-lg shadow-sm border-2 border-primary-200 p-4 sm:p-6 mb-6\">
        <div class=\"flex items-start gap-4\">
            <div class=\"text-4xl flex-shrink-0\">💙</div>
            <div class=\"flex-1\">
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Ayuda a otras familias</h3>
                <p class=\"text-sm text-gray-700 mb-3\">
                    ¿Estás contento con QueridoHijo? Tu testimonio puede ayudar a otras familias a encontrar el cuidado que necesitan.
                </p>
                <a href=\"";
        // line 92
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_testimonial_form");
        yield "\"
                   class=\"inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm transition\">
                    <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z\"/>
                        <path d=\"M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z\"/>
                    </svg>
                    Comparte tu experiencia
                </a>
            </div>
        </div>
    </div>

    <!-- Caregiver List -->
    <div>
        <div x-show=\"loading\" class=\"text-center text-sm sm:text-base text-gray-600 py-8\">Cargando cuidadores...</div>
        <div x-show=\"!loading && caregivers.length === 0\" class=\"bg-gray-50 border border-gray-200 rounded-lg p-4 sm:p-6 text-center text-sm sm:text-base text-gray-600\">
            No se encontraron cuidadores. Ajusta tus filtros.
        </div>
        <div x-show=\"!loading && caregivers.length > 0\" class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6\">
            <template x-for=\"caregiver in caregivers\" :key=\"caregiver?.id\">
                <div @click=\"openCaregiverDetails(caregiver)\" class=\"bg-white shadow-md rounded-lg p-4 sm:p-6 flex flex-col items-center text-center cursor-pointer hover:shadow-lg transition-shadow relative\">
                    <!-- Badges en haut à gauche -->
                    <div class=\"absolute top-2 sm:top-4 left-2 sm:left-4 flex flex-col gap-1\">
                        <!-- Badge tipo de trabajo -->
                        <div x-show=\"caregiver && caregiver.workMode === 'live-in'\"
                             class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            🏠 Trabajo interno
                        </div>
                        <div x-show=\"caregiver && caregiver.workMode === 'both'\"
                             class=\"px-2 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            Ambos
                        </div>
                        <!-- Badge de certificación -->
                        <div x-show=\"caregiver && caregiver.hasCertifications\"
                             class=\"px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Certificado
                        </div>
                        <!-- Badge identité vérifiée -->
                        <div x-show=\"caregiver && caregiver.isIdentityVerified\"
                             class=\"px-2 py-1 bg-teal-100 text-teal-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Verificado
                        </div>
                        <!-- Badge assurance -->
                        <div x-show=\"caregiver && caregiver.hasValidVerifiedInsurance\"
                             class=\"px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Asegurado
                        </div>
                    </div>

                    <!-- Badge de compatibilité -->
                    <div x-show=\"caregiver && caregiver.compatibilityRate > 0\"
                         class=\"absolute top-2 sm:top-4 right-2 sm:right-4 px-2 sm:px-3 py-1 rounded-full text-xs font-bold\"
                         :class=\"{
                             'bg-green-100 text-green-800': caregiver && caregiver.compatibilityRate >= 80,
                             'bg-yellow-100 text-yellow-800': caregiver && caregiver.compatibilityRate >= 50 && caregiver.compatibilityRate < 80,
                             'bg-orange-100 text-orange-800': caregiver && caregiver.compatibilityRate > 0 && caregiver.compatibilityRate < 50
                         }\">
                        <span x-text=\"caregiver ? caregiver.compatibilityRate + '%' : ''\"></span> match
                    </div>

                    <template x-if=\"caregiver && caregiver.profilePicture && caregiver.profilePicture !== '/images/default-avatar.svg'\">
                        <img :src=\"caregiver.profilePicture\" alt=\"Profile Picture\" class=\"w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover mb-3 sm:mb-4\">
                    </template>
                    <template x-if=\"caregiver && (!caregiver.profilePicture || caregiver.profilePicture === '/images/default-avatar.svg')\">
                        <img src=\"/images/default-avatar.svg\" alt=\"Avatar por defecto\" class=\"w-20 h-20 sm:w-24 sm:h-24 rounded-full mb-3 sm:mb-4\">
                    </template>
                    <h5 class=\"text-base sm:text-lg font-semibold text-gray-800\" x-text=\"caregiver ? caregiver.firstName + ' ' + caregiver.lastName : ''\"></h5>
                    <!-- Tarifa dinámica según workMode -->
                    <p class=\"text-xs sm:text-sm text-gray-500\">
                        <template x-if=\"caregiver && caregiver.workMode === 'hourly'\">
                            <span>Tarifa: <span x-text=\"caregiver.hourlyRate\"></span> €/hora</span>
                        </template>
                        <template x-if=\"caregiver && caregiver.workMode === 'live-in'\">
                            <span>🏠 <span x-text=\"caregiver.monthlyRate\"></span> €/mes</span>
                        </template>
                        <template x-if=\"caregiver && caregiver.workMode === 'both'\">
                            <span><span x-text=\"caregiver.hourlyRate\"></span> €/h o <span x-text=\"caregiver.monthlyRate\"></span> €/mes 🏠</span>
                        </template>
                    </p>
                    <p class=\"text-xs sm:text-sm text-gray-500 truncate w-full px-2\">Ubicación: <span x-text=\"caregiver ? (caregiver.city || '') + (caregiver.postalCode ? ' (' + caregiver.postalCode + ')' : '') : ''\"></span></p>
                    <!-- Valoración -->
                    <div x-show=\"caregiver && caregiver.averageRating > 0\" class=\"flex items-center gap-1 mt-2\">
                        <span class=\"text-yellow-500 font-bold text-sm\" x-text=\"caregiver ? caregiver.averageRating : 0\"></span>
                        <span class=\"text-yellow-500\">⭐</span>
                        <span class=\"text-xs text-gray-500\" x-text=\"caregiver && caregiver.reviewCount ? '(' + caregiver.reviewCount + ')' : ''\"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Modal de sélection du mode de travail (pour cuidadores \"both\") -->
    <div x-show=\"showWorkModeSelectionModal\"
         x-cloak
         @click.self=\"showWorkModeSelectionModal = false; document.body.style.overflow = ''\"
         @keydown.escape.window=\"showWorkModeSelectionModal = false; document.body.style.overflow = ''\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 sm:p-8\" x-show=\"selectedCaregiver\">
            <!-- Header -->
            <div class=\"text-center mb-6\">
                <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900 mb-2\">Elige el tipo de trabajo</h3>
                <p class=\"text-gray-600\">
                    <span class=\"font-semibold\" x-text=\"selectedCaregiver ? selectedCaregiver.firstName + ' ' + selectedCaregiver.lastName : ''\"></span>
                    ofrece ambas modalidades
                </p>
            </div>

            <!-- Opciones -->
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 mb-6\">
                <!-- Trabajo por horas -->
                <button @click=\"selectWorkModeAndContinue('hourly')\"
                        class=\"group relative bg-gradient-to-br from-primary-50 to-blue-50 border-2 border-primary-200 hover:border-primary-500 rounded-xl p-6 text-left transition-all hover:shadow-lg\">
                    <div class=\"flex items-start gap-4\">
                        <div class=\"flex-shrink-0 w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white text-2xl\">
                            ⏰
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg font-bold text-gray-900 mb-2\">Trabajo por horas</h4>
                            <p class=\"text-sm text-gray-700 mb-3\">Horarios flexibles según tu disponibilidad</p>
                            <div class=\"flex items-center gap-2\">
                                <span class=\"text-xl font-bold text-primary-600\" x-text=\"selectedCaregiver ? selectedCaregiver.hourlyRate + ' €/hora' : ''\"></span>
                            </div>
                        </div>
                    </div>
                    <div class=\"absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity\">
                        <svg class=\"w-6 h-6 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"></path>
                        </svg>
                    </div>
                </button>

                <!-- Trabajo interno -->
                <button @click=\"selectWorkModeAndContinue('live-in')\"
                        class=\"group relative bg-gradient-to-br from-purple-50 to-pink-50 border-2 border-purple-200 hover:border-purple-500 rounded-xl p-6 text-left transition-all hover:shadow-lg\">
                    <div class=\"flex items-start gap-4\">
                        <div class=\"flex-shrink-0 w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white text-2xl\">
                            🏠
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg font-bold text-gray-900 mb-2\">Trabajo interno</h4>
                            <p class=\"text-sm text-gray-700 mb-3\">Cuidado 24/7 viviendo en tu hogar</p>
                            <div class=\"flex items-center gap-2\">
                                <span class=\"text-xl font-bold text-purple-600\" x-text=\"selectedCaregiver ? selectedCaregiver.monthlyRate + ' €/mes' : ''\"></span>
                            </div>
                        </div>
                    </div>
                    <div class=\"absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity\">
                        <svg class=\"w-6 h-6 text-purple-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"></path>
                        </svg>
                    </div>
                </button>
            </div>

            <!-- Botón cancelar -->
            <div class=\"text-center\">
                <button @click=\"showWorkModeSelectionModal = false; document.body.style.overflow = ''\"
                        class=\"px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de detalles del cuidador -->
    ";
        // line 267
        yield from $this->load("family/_partials/caregiver_modal.html.twig", 267)->unwrap()->yield($context);
        // line 268
        yield "
    <!-- Modal de solicitud de reunión -->
    ";
        // line 270
        yield from $this->load("family/_partials/meeting_modal.html.twig", 270)->unwrap()->yield($context);
        // line 271
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 274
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

        // line 275
        yield "<script>
    function familyDashboardData() {
        return {
            caregivers: [],
            loading: false,
            withCertifications: false,
            filters: {
                workMode: []
            },
            showCaregiverModal: false,
            showWorkModeSelectionModal: false,
            showMeetingForm: false,
            showConfirmationModal: false,
            acceptedTerms: false,
            selectedCaregiver: null,
            submittingMeeting: false,
            proposalWorkMode: null, // 'hourly' ou 'live-in'
            meetingData: {
                date: '',
                timeSlot: '',
                address: '',
                postalCode: '',
                city: '',
                notes: ''
            },
            liveInData: {
                startDate: '',
                daysOff: '',
                agreedRate: '',
                privateRoom: false,
                privateBathroom: false,
                mealsIncluded: false,
                notes: ''
            },
            proposedSchedule: {
                monday: [],
                tuesday: [],
                wednesday: [],
                thursday: [],
                friday: [],
                saturday: [],
                sunday: []
            },
            conflictSchedule: {
                monday: [],
                tuesday: [],
                wednesday: [],
                thursday: [],
                friday: [],
                saturday: [],
                sunday: []
            },
            customTimes: {},
            conflictTimes: {},
            showTimePickerModal: false,
            currentTimePickerDay: null,
            currentTimePickerSlot: null,
            currentTimePickerIndex: null,
            customTime: {start: '', end: ''},
            openTimePickerModal: function(day, slot) {
                this.currentTimePickerDay = day;
                this.currentTimePickerSlot = slot;
                this.currentTimePickerIndex = null;

                // Pre-remplir avec l'horaire existant si disponible
                const key = `\${day}_\${slot}`;
                if (this.customTimes[key]) {
                    this.customTime = {...this.customTimes[key]};
                } else {
                    // Horaires par défaut selon la plage
                    const defaults = {
                        morning: {start: '08:00', end: '12:00'},
                        afternoon: {start: '12:00', end: '18:00'},
                        evening: {start: '18:00', end: '22:00'},
                        night: {start: '22:00', end: '08:00'}
                    };
                    this.customTime = defaults[slot] || {start: '', end: ''};
                }

                this.showTimePickerModal = true;
            },
            openTimePickerModalByIndex: function(day, slotIndex, compositeKey = null) {
                this.currentTimePickerDay = day;
                this.currentTimePickerSlot = null;

                // Si compositeKey est fourni, l'utiliser ; sinon utiliser juste l'index
                this.currentTimePickerIndex = compositeKey || slotIndex;

                // Récupérer le slot du cuidador
                const caregiverSlot = this.selectedCaregiver.availability.weekly[day][slotIndex];

                // Pre-remplir avec l'horaire existant si disponible
                const key = `\${day}_\${this.currentTimePickerIndex}`;
                if (this.customTimes[key]) {
                    this.customTime = {...this.customTimes[key]};
                } else {
                    // Déterminer les horaires par défaut selon le slot du cuidador
                    if (typeof caregiverSlot === 'object' && caregiverSlot.startTime) {
                        this.customTime = {
                            start: caregiverSlot.startTime,
                            end: caregiverSlot.endTime
                        };
                    } else if (typeof caregiverSlot === 'string') {
                        const defaults = {
                            morning: {start: '08:00', end: '12:00'},
                            afternoon: {start: '12:00', end: '18:00'},
                            evening: {start: '18:00', end: '22:00'},
                            night: {start: '22:00', end: '08:00'}
                        };
                        this.customTime = defaults[caregiverSlot] || {start: '08:00', end: '12:00'};
                    }
                }

                this.showTimePickerModal = true;
            },
            saveCustomTime: function() {
                // Valider que l'horaire est dans la disponibilité du cuidador
                let caregiverSlot = null;
                if (this.currentTimePickerIndex !== null) {
                    // Index-based system
                    const caregiverIndex = this.extractCaregiverIndex(this.currentTimePickerIndex);
                    caregiverSlot = this.selectedCaregiver.availability.weekly[this.currentTimePickerDay][caregiverIndex];
                }

                if (caregiverSlot) {
                    const isWithin = this.isTimeWithinCaregiverSlot(this.customTime, caregiverSlot);
                    if (!isWithin) {
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: {
                                message: '⚠️ El horario seleccionado está fuera de la disponibilidad del cuidador',
                                type: 'error'
                            }
                        }));
                        return;
                    }
                }

                // Support both old (slot-based) and new (index-based) systems
                if (this.currentTimePickerIndex !== null) {
                    // New index-based/composite key system
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerIndex}`;
                    this.customTimes[key] = {
                        start: this.customTime.start,
                        end: this.customTime.end
                    };

                    // Ajouter au proposedSchedule si pas déjà présent
                    if (!this.proposedSchedule[this.currentTimePickerDay]) {
                        this.proposedSchedule[this.currentTimePickerDay] = [];
                    }

                    // Si c'est un composite key, il faut s'assurer qu'on ne l'ajoute qu'une fois
                    if (!this.proposedSchedule[this.currentTimePickerDay].includes(this.currentTimePickerIndex)) {
                        this.proposedSchedule[this.currentTimePickerDay].push(this.currentTimePickerIndex);
                    }
                } else {
                    // Old slot-based system (for mobile view)
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerSlot}`;
                    this.customTimes[key] = {
                        start: this.customTime.start,
                        end: this.customTime.end
                    };

                    // Ajouter au proposedSchedule si pas déjà présent
                    if (!this.proposedSchedule[this.currentTimePickerDay]) {
                        this.proposedSchedule[this.currentTimePickerDay] = [];
                    }
                    if (!this.proposedSchedule[this.currentTimePickerDay].includes(this.currentTimePickerSlot)) {
                        this.proposedSchedule[this.currentTimePickerDay].push(this.currentTimePickerSlot);
                    }
                }

                this.showTimePickerModal = false;
            },
            removeCustomTime: function() {
                // Support both old (slot-based) and new (index-based/composite key) systems
                if (this.currentTimePickerIndex !== null) {
                    // New index-based/composite key system
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerIndex}`;
                    delete this.customTimes[key];

                    // Retirer du proposedSchedule
                    if (this.proposedSchedule[this.currentTimePickerDay]) {
                        // Find the exact composite key to remove
                        const index = this.proposedSchedule[this.currentTimePickerDay].indexOf(this.currentTimePickerIndex);
                        if (index > -1) {
                            this.proposedSchedule[this.currentTimePickerDay].splice(index, 1);
                        }
                    }
                } else {
                    // Old slot-based system (for mobile view)
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerSlot}`;
                    delete this.customTimes[key];

                    // Retirer du proposedSchedule
                    if (this.proposedSchedule[this.currentTimePickerDay]) {
                        const index = this.proposedSchedule[this.currentTimePickerDay].indexOf(this.currentTimePickerSlot);
                        if (index > -1) {
                            this.proposedSchedule[this.currentTimePickerDay].splice(index, 1);
                        }
                    }
                }

                this.showTimePickerModal = false;
            },
            // Helper function to extract caregiver index from slot key (supports both \"index\" and \"index_familyIndex\")
            extractCaregiverIndex: function(slotKey) {
                if (typeof slotKey === 'number') {
                    return slotKey;
                }
                if (typeof slotKey === 'string' && slotKey.includes('_')) {
                    return parseInt(slotKey.split('_')[0]);
                }
                return slotKey;
            },

            // New index-based helper functions
            isSlotProposedByIndex: function(day, slotIndex) {
                if (!this.proposedSchedule[day]) return false;
                // Check for exact match or composite key match (slotIndex_*)
                return this.proposedSchedule[day].some(key => {
                    const extractedIndex = this.extractCaregiverIndex(key);
                    return extractedIndex === slotIndex;
                });
            },
            isSlotBookedByIndex: function(day, slotIndex) {
                // NOTE: We don't check bookings at the caregiver slot level anymore
                // because a caregiver slot (e.g., afternoon 12-18h) might be partially booked
                // (e.g., 12-14h) but still available for other times (e.g., 17-18h).
                // Instead, we check for specific time range overlaps in prefillFamilySchedule.
                return false;
            },

            // NEW: Check if a specific time range overlaps with booked time ranges
            isTimeRangeBooked: function(day, timeRange) {
                if (!this.selectedCaregiver || !this.selectedCaregiver.bookedTimeRanges) {
                    return false;
                }

                const bookedRanges = this.selectedCaregiver.bookedTimeRanges[day] || [];
                for (const bookedRange of bookedRanges) {
                    if (this.slotsOverlapJS(timeRange, bookedRange)) {
                        return true;
                    }
                }

                return false;
            },

            // NEW: Check if a slot is FULLY booked (completely covered by booked ranges)
            isSlotFullyBooked: function(day, slot) {
                if (!this.selectedCaregiver || !this.selectedCaregiver.bookedTimeRanges) {
                    return false;
                }

                const bookedRanges = this.selectedCaregiver.bookedTimeRanges[day] || [];
                if (bookedRanges.length === 0) return false;

                const slotStart = this.timeToMinutesJS(slot.startTime);
                const slotEnd = this.timeToMinutesJS(slot.endTime);

                // Check if the entire slot is covered by booked ranges
                // We need to find if there's a booked range that completely covers this slot
                for (const bookedRange of bookedRanges) {
                    const bookedStart = this.timeToMinutesJS(bookedRange.startTime);
                    const bookedEnd = this.timeToMinutesJS(bookedRange.endTime);

                    // If a booked range completely covers the slot
                    if (bookedStart <= slotStart && bookedEnd >= slotEnd) {
                        return true;
                    }
                }

                return false;
            },
            hasCustomTimeForSlotByIndex: function(day, slotIndex) {
                // Check all custom times for this day that match the caregiver index
                for (const key in this.customTimes) {
                    if (key.startsWith(`\${day}_`)) {
                        const slotKey = key.substring(day.length + 1);  // Remove \"day_\" prefix
                        const extractedIndex = this.extractCaregiverIndex(slotKey);
                        if (extractedIndex === slotIndex) {
                            return true;
                        }
                    }
                }
                return false;
            },
            getCustomTimeDisplayByIndex: function(day, slotIndex) {
                // Get the first matching custom time for this caregiver slot index
                for (const key in this.customTimes) {
                    if (key.startsWith(`\${day}_`)) {
                        const slotKey = key.substring(day.length + 1);
                        const extractedIndex = this.extractCaregiverIndex(slotKey);
                        if (extractedIndex === slotIndex) {
                            const time = this.customTimes[key];
                            return `\${time.start}-\${time.end}`;
                        }
                    }
                }
                return '';
            },
            hasCustomTimeForSlot: function(day, slot) {
                const key = `\${day}_\${slot}`;
                return !!this.customTimes[key];
            },
            getCustomTimeDisplay: function(day, slot) {
                const key = `\${day}_\${slot}`;
                const time = this.customTimes[key];
                if (time) {
                    return `\${time.start}-\${time.end}`;
                }
                return '';
            },
            getTimePickerTitle: function() {
                const dayLabels = {
                    'monday': 'Lunes',
                    'tuesday': 'Martes',
                    'wednesday': 'Miércoles',
                    'thursday': 'Jueves',
                    'friday': 'Viernes',
                    'saturday': 'Sábado',
                    'sunday': 'Domingo'
                };

                let slotLabel = '';
                if (this.currentTimePickerIndex !== null) {
                    // Index-based system: récupérer le slot du cuidador
                    const caregiverSlot = this.selectedCaregiver.availability.weekly[this.currentTimePickerDay][this.currentTimePickerIndex];
                    if (typeof caregiverSlot === 'string') {
                        const slotLabels = {
                            'morning': 'Mañana',
                            'afternoon': 'Tarde',
                            'evening': 'Noche',
                            'night': 'Madrugada'
                        };
                        slotLabel = slotLabels[caregiverSlot] || caregiverSlot;
                    } else if (caregiverSlot.startTime) {
                        slotLabel = `\${caregiverSlot.startTime} - \${caregiverSlot.endTime}`;
                    }
                } else {
                    // Slot-based system (mobile view)
                    const slotLabels = {
                        'morning': 'Mañana',
                        'afternoon': 'Tarde',
                        'evening': 'Noche',
                        'night': 'Madrugada'
                    };
                    slotLabel = slotLabels[this.currentTimePickerSlot] || this.currentTimePickerSlot;
                }

                return `\${dayLabels[this.currentTimePickerDay]} - \${slotLabel}`;
            },
            isSlotBooked: function(day, slot) {
                // Check if this slot (string-based, used in mobile view) is booked
                // We now check precise time overlaps instead of generic slot keys
                const slotTimeRange = this.normalizeSlotJS(slot);
                if (!slotTimeRange) return false;

                return this.isTimeRangeBooked(day, slotTimeRange);
            },
            toggleProposedSlot: function(day, slot) {
                if (!this.proposedSchedule[day]) {
                    this.proposedSchedule[day] = [];
                }
                const index = this.proposedSchedule[day].indexOf(slot);
                if (index > -1) {
                    this.proposedSchedule[day].splice(index, 1);
                } else {
                    this.proposedSchedule[day].push(slot);
                }
            },
            isSlotProposed: function(day, slot) {
                return this.proposedSchedule[day] && this.proposedSchedule[day].includes(slot);
            },
            isSlotAvailable: function(day, slot) {
                return this.selectedCaregiver &&
                       this.selectedCaregiver.availability &&
                       this.selectedCaregiver.availability.weekly &&
                       this.selectedCaregiver.availability.weekly[day] &&
                       this.selectedCaregiver.availability.weekly[day].includes(slot);
            },
            getDayLabel: function(day) {
                const labels = {
                    'monday': 'Lunes',
                    'tuesday': 'Martes',
                    'wednesday': 'Miércoles',
                    'thursday': 'Jueves',
                    'friday': 'Viernes',
                    'saturday': 'Sábado',
                    'sunday': 'Domingo'
                };
                return labels[day] || day;
            },
            getTimeSlotLabel: function(slot) {
                if (typeof slot === 'object' && slot !== null) {
                    if (slot.type === 'quick') {
                        const labels = {
                            'morning': 'Mañana (8:00 - 12:00)',
                            'afternoon': 'Tarde (12:00 - 18:00)',
                            'evening': 'Noche (18:00 - 22:00)',
                            'night': 'Madrugada (22:00 - 8:00)'
                        };
                        return labels[slot.slot] || slot.slot;
                    } else if (slot.type === 'custom') {
                        return `\${slot.start} - \${slot.end}`;
                    }
                }
                const labels = {
                    'morning': 'Mañana (8:00 - 12:00)',
                    'afternoon': 'Tarde (12:00 - 18:00)',
                    'evening': 'Noche (18:00 - 22:00)',
                    'night': 'Madrugada (22:00 - 8:00)'
                };
                return labels[slot] || slot;
            },
            getSlotValue: function(slot) {
                if (typeof slot === 'object' && slot !== null) {
                    if (slot.type === 'quick') {
                        return slot.slot;
                    } else if (slot.type === 'custom') {
                        return `\${slot.start}-\${slot.end}`;
                    }
                }
                return slot;
            },
            getAvailableTimeSlotsForDate: function() {
                if (!this.meetingData.date || !this.selectedCaregiver) {
                    return [];
                }

                const availability = this.selectedCaregiver.availability;

                // Format weekly
                if (availability && availability.weekly && typeof availability.weekly === 'object') {
                    // Convertir la date sélectionnée en jour de la semaine
                    const date = new Date(this.meetingData.date);
                    const dayOfWeek = date.getDay(); // 0 = dimanche, 1 = lundi, etc.

                    // Mapper le numéro de jour vers le nom de jour
                    const dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
                    const dayKey = dayNames[dayOfWeek];

                    // Récupérer les slots pour ce jour
                    if (availability.weekly[dayKey] && Array.isArray(availability.weekly[dayKey])) {
                        return availability.weekly[dayKey].map(slot => ({
                            value: this.getSlotValue(slot),
                            label: this.getTimeSlotLabel(slot)
                        }));
                    }
                }

                return [];
            },
            getRateLabel: function() {
                // Si aucun filtre sélectionné, afficher \"Tarifa máxima\"
                if (this.filters.workMode.length === 0) {
                    return 'Tarifa máxima';
                }
                // Si les deux types sont sélectionnés
                if (this.filters.workMode.length === 2) {
                    return 'Tarifa máxima';
                }
                // Si seulement trabajo interno
                if (this.filters.workMode.includes('live-in')) {
                    return 'Tarifa máxima mensual';
                }
                // Si seulement trabajo por horas
                return 'Tarifa máxima por hora';
            },
            getRatePlaceholder: function() {
                if (this.filters.workMode.length === 0 || this.filters.workMode.length === 2) {
                    return 'Ej: 15 o 2000';
                }
                if (this.filters.workMode.includes('live-in')) {
                    return 'Ej: 2000 (€/mes)';
                }
                return 'Ej: 15 (€/hora)';
            },
            fetchCaregivers: async function() {
                this.loading = true;
                const form = this.\$refs.searchForm;
                const formData = new FormData(form);

                // Ajouter le filtre de certification directement depuis la variable Alpine
                if (this.withCertifications) {
                    formData.set('with_certifications', '1');
                } else {
                    formData.delete('with_certifications');
                }

                const params = new URLSearchParams(formData).toString();
                try {
                    const response = await fetch(`/api/caregivers?\${params}`);
                    if (!response.ok) throw new Error(`HTTP error! status: \${response.status}`);
                    this.caregivers = await response.json();
                } catch (error) {
                    console.error('Error fetching caregivers:', error);
                    this.caregivers = [];
                } finally {
                    this.loading = false;
                }
            },
            resetFilters: function() {
                const form = this.\$refs.searchForm;
                form.reset();
                this.withCertifications = false;
                this.filters.workMode = [];
                this.fetchCaregivers();
            },
            toggleCertificationFilter: function() {
                this.withCertifications = !this.withCertifications;
                this.fetchCaregivers();
            },
            openCaregiverDetails: async function(caregiver) {
                try {
                    const response = await fetch(`/api/caregivers/\${caregiver.id}`);
                    if (!response.ok) throw new Error(`HTTP error! status: \${response.status}`);
                    this.selectedCaregiver = await response.json();

                    // Si le cuidador propose \"both\", afficher le modal de sélection EN PREMIER
                    if (this.selectedCaregiver.workMode === 'both') {
                        this.proposalWorkMode = null;
                        this.showWorkModeSelectionModal = true;
                        document.body.style.overflow = 'hidden';
                        return; // Ne pas ouvrir le modal principal tout de suite
                    }

                    // Initialiser le mode de propuesta selon le workMode du cuidador
                    if (this.selectedCaregiver.workMode === 'hourly') {
                        this.proposalWorkMode = 'hourly';
                    } else if (this.selectedCaregiver.workMode === 'live-in') {
                        this.proposalWorkMode = 'live-in';
                    }

                    // Pré-remplir les données de trabajo interno si applicable
                    if (this.selectedCaregiver.workMode === 'live-in') {
                        this.liveInData.agreedRate = this.selectedCaregiver.monthlyRate || '';
                    }

                    // Auto-remplir les horaires de la famille dans proposedSchedule (seulement si hourly)
                    if (this.selectedCaregiver.workMode === 'hourly') {
                        this.prefillFamilySchedule();
                    }

                    this.showCaregiverModal = true;
                    document.body.style.overflow = 'hidden';
                } catch (error) {
                    console.error('Error fetching caregiver details:', error);
                    this.selectedCaregiver = caregiver;
                    this.showCaregiverModal = true;
                    document.body.style.overflow = 'hidden';
                }
            },
            selectWorkModeAndContinue: function(mode) {
                this.proposalWorkMode = mode;
                this.showWorkModeSelectionModal = false;

                // Pré-remplir les données selon le mode choisi
                if (mode === 'live-in') {
                    this.liveInData.agreedRate = this.selectedCaregiver.monthlyRate || '';
                } else if (mode === 'hourly') {
                    // Auto-remplir les horaires de la famille
                    this.prefillFamilySchedule();
                }

                // Ouvrir le modal principal
                this.showCaregiverModal = true;
            },
            prefillFamilySchedule: function() {
                // Récupérer les horaires désirés de la famille depuis le backend
                const familyDesiredSchedule = ";
        // line 846
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 846, $this->source); })()), "desiredSchedule", [], "any", false, false, false, 846));
        yield ";

                console.log('🔍 Family desired schedule:', familyDesiredSchedule);

                // Réinitialiser proposedSchedule, conflictSchedule et customTimes
                this.proposedSchedule = {
                    monday: [],
                    tuesday: [],
                    wednesday: [],
                    thursday: [],
                    friday: [],
                    saturday: [],
                    sunday: []
                };
                this.conflictSchedule = {
                    monday: [],
                    tuesday: [],
                    wednesday: [],
                    thursday: [],
                    friday: [],
                    saturday: [],
                    sunday: []
                };
                this.customTimes = {};
                this.conflictTimes = {};

                // Pré-remplir l'adresse de travail avec les données de la famille
                this.meetingData.address = ";
        // line 873
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 873, $this->source); })()), "address", [], "any", false, false, false, 873));
        yield " || '';
                this.meetingData.postalCode = ";
        // line 874
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 874, $this->source); })()), "postalCode", [], "any", false, false, false, 874));
        yield " || '';
                this.meetingData.city = ";
        // line 875
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 875, $this->source); })()), "city", [], "any", false, false, false, 875));
        yield " || '';

                // Si la famille n'a pas configuré d'horaires, ne rien faire
                if (!familyDesiredSchedule || !familyDesiredSchedule.weekly) {
                    return;
                }

                // Pré-remplir avec les horaires de la famille
                for (const day in familyDesiredSchedule.weekly) {
                    const familySlots = familyDesiredSchedule.weekly[day];
                    if (!Array.isArray(familySlots)) continue;

                    console.log(`📅 \${day}:`, familySlots);

                    // Pour chaque créneau de la famille
                    familySlots.forEach((familySlot, familyIndex) => {
                        console.log(`  👨‍👩‍👧 Family slot \${familyIndex}:`, familySlot);

                        // Vérifier si le cuidador est disponible pour ce créneau
                        if (this.selectedCaregiver &&
                            this.selectedCaregiver.availability &&
                            this.selectedCaregiver.availability.weekly &&
                            this.selectedCaregiver.availability.weekly[day]) {

                            const caregiverSlots = this.selectedCaregiver.availability.weekly[day];
                            console.log(`  👴 Caregiver available slots for \${day}:`, caregiverSlots);

                            // Trouver l'index du slot du cuidador qui chevauche avec ce créneau famille
                            let matchFound = false;
                            caregiverSlots.forEach((caregiverSlot, caregiverIndex) => {
                                if (matchFound) return; // Ne traiter que le premier match

                                // Diviser le créneau famille en parties disponible et conflit
                                const split = this.splitFamilySlotByAvailability(familySlot, caregiverSlot);
                                console.log(`    🔀 Split result for family slot \${familyIndex} vs caregiver slot \${caregiverIndex}:`, split);

                                // Si on a une partie disponible, l'ajouter au proposedSchedule
                                if (split.available) {
                                    const isBooked = this.isTimeRangeBooked(day, split.available);
                                    console.log(`      📌 Is available part \${split.available.startTime}-\${split.available.endTime} booked?`, isBooked);

                                    if (!isBooked) {
                                        const uniqueKey = `\${caregiverIndex}_\${familyIndex}_avail`;
                                        this.proposedSchedule[day].push(uniqueKey);
                                        console.log(`      ✅ Added available part \${uniqueKey} to proposedSchedule`);

                                        const key = `\${day}_\${uniqueKey}`;
                                        this.customTimes[key] = {
                                            start: split.available.startTime,
                                            end: split.available.endTime,
                                            caregiverIndex: caregiverIndex
                                        };
                                        console.log(`      ⏰ Set custom time for \${key}:`, this.customTimes[key]);
                                        matchFound = true;
                                    }
                                }

                                // Si on a une partie en conflit, l'ajouter au conflictSchedule
                                if (split.conflict) {
                                    const conflictKey = `\${caregiverIndex}_\${familyIndex}_conflict`;
                                    this.conflictSchedule[day].push(conflictKey);
                                    console.log(`      🔴 Added conflict part \${conflictKey} to conflictSchedule`);

                                    const key = `\${day}_\${conflictKey}`;
                                    this.conflictTimes[key] = {
                                        start: split.conflict.startTime,
                                        end: split.conflict.endTime,
                                        caregiverIndex: caregiverIndex
                                    };
                                    console.log(`      ⚠️ Set conflict time for \${key}:`, this.conflictTimes[key]);
                                }
                            });
                        }
                    });
                }

                console.log('✅ Final proposedSchedule:', this.proposedSchedule);
                console.log('✅ Final customTimes:', this.customTimes);
            },

            slotsOverlapJS: function(slot1, slot2) {
                // Normaliser les slots
                const normalized1 = this.normalizeSlotJS(slot1);
                const normalized2 = this.normalizeSlotJS(slot2);

                if (!normalized1 || !normalized2) return false;

                // Convertir en minutes
                const start1 = this.timeToMinutesJS(normalized1.startTime);
                const end1 = this.timeToMinutesJS(normalized1.endTime);
                const start2 = this.timeToMinutesJS(normalized2.startTime);
                const end2 = this.timeToMinutesJS(normalized2.endTime);

                // Gérer les créneaux de nuit
                const isOvernight1 = end1 < start1;
                const isOvernight2 = end2 < start2;

                if (isOvernight1 && isOvernight2) return true;
                if (isOvernight1) return start2 < end1 || end2 > start1;
                if (isOvernight2) return start1 < end2 || end1 > start2;

                return start1 < end2 && start2 < end1;
            },

            normalizeSlotJS: function(slot) {
                if (typeof slot === 'object' && slot.startTime && slot.endTime) {
                    return { startTime: slot.startTime, endTime: slot.endTime };
                }
                if (typeof slot === 'object' && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return {
                        startTime: this.hourToTimeJS(slot.startHour),
                        endTime: this.hourToTimeJS(slot.endHour)
                    };
                }
                if (typeof slot === 'string') {
                    const slotMap = {
                        'morning': { startTime: '08:00', endTime: '12:00' },
                        'afternoon': { startTime: '12:00', endTime: '18:00' },
                        'evening': { startTime: '18:00', endTime: '22:00' },
                        'night': { startTime: '22:00', endTime: '08:00' }
                    };
                    return slotMap[slot] || null;
                }
                return null;
            },

            timeToMinutesJS: function(time) {
                const [hours, minutes] = time.split(':').map(Number);
                return hours * 60 + minutes;
            },

            hourToTimeJS: function(hour) {
                const hours = Math.floor(hour);
                const minutes = Math.round((hour - hours) * 60);
                return String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
            },

            // Vérifie que l'horaire proposé est entièrement contenu dans le slot du cuidador
            isTimeWithinCaregiverSlot: function(proposedTime, caregiverSlot) {
                // Vérifier que proposedTime est valide
                if (!proposedTime || !proposedTime.start || !proposedTime.end) {
                    return false;
                }

                const normalizedCaregiverSlot = this.normalizeSlotJS(caregiverSlot);
                if (!normalizedCaregiverSlot) return false;

                const proposedStart = this.timeToMinutesJS(proposedTime.start);
                const proposedEnd = this.timeToMinutesJS(proposedTime.end);
                const caregiverStart = this.timeToMinutesJS(normalizedCaregiverSlot.startTime);
                const caregiverEnd = this.timeToMinutesJS(normalizedCaregiverSlot.endTime);

                // Gérer les créneaux de nuit (qui traversent minuit)
                const isOvernightCaregiver = caregiverEnd < caregiverStart;
                const isOvernightProposed = proposedEnd < proposedStart;

                if (isOvernightCaregiver) {
                    // Le slot du cuidador traverse minuit (ex: 22h-8h)
                    if (isOvernightProposed) {
                        // L'horaire proposé traverse aussi minuit
                        return proposedStart >= caregiverStart && proposedEnd <= caregiverEnd;
                    } else {
                        // L'horaire proposé ne traverse pas minuit
                        // Il doit être soit après le début, soit avant la fin
                        return proposedStart >= caregiverStart || proposedEnd <= caregiverEnd;
                    }
                } else {
                    // Slot normal du cuidador (ne traverse pas minuit)
                    if (isOvernightProposed) {
                        // L'horaire proposé traverse minuit mais pas le slot du cuidador -> invalide
                        return false;
                    } else {
                        // Les deux ne traversent pas minuit -> simple comparaison
                        return proposedStart >= caregiverStart && proposedEnd <= caregiverEnd;
                    }
                }
            },

            // Divise un créneau famille en deux parties : disponible et conflit
            splitFamilySlotByAvailability: function(familySlot, caregiverSlot) {
                const normalizedFamilySlot = this.normalizeSlotJS(familySlot);
                const normalizedCaregiverSlot = this.normalizeSlotJS(caregiverSlot);

                if (!normalizedFamilySlot || !normalizedCaregiverSlot) {
                    return { available: null, conflict: null };
                }

                const familyStart = this.timeToMinutesJS(normalizedFamilySlot.startTime);
                const familyEnd = this.timeToMinutesJS(normalizedFamilySlot.endTime);
                const caregiverStart = this.timeToMinutesJS(normalizedCaregiverSlot.startTime);
                const caregiverEnd = this.timeToMinutesJS(normalizedCaregiverSlot.endTime);

                // Cas simple : pas de créneaux de nuit
                if (familyEnd >= familyStart && caregiverEnd >= caregiverStart) {
                    // Le créneau famille est entièrement dans la dispo ?
                    if (familyStart >= caregiverStart && familyEnd <= caregiverEnd) {
                        return { available: normalizedFamilySlot, conflict: null };
                    }

                    // Le créneau famille chevauche la dispo ?
                    const overlapStart = Math.max(familyStart, caregiverStart);
                    const overlapEnd = Math.min(familyEnd, caregiverEnd);

                    if (overlapStart < overlapEnd) {
                        // Il y a un chevauchement
                        const available = {
                            startTime: this.minutesToTimeJS(overlapStart),
                            endTime: this.minutesToTimeJS(overlapEnd)
                        };

                        // Calculer la partie en conflit
                        let conflict = null;
                        if (familyEnd > caregiverEnd) {
                            // La famille demande au-delà de la fin de dispo
                            conflict = {
                                startTime: this.minutesToTimeJS(caregiverEnd),
                                endTime: normalizedFamilySlot.endTime
                            };
                        } else if (familyStart < caregiverStart) {
                            // La famille demande avant le début de dispo
                            conflict = {
                                startTime: normalizedFamilySlot.startTime,
                                endTime: this.minutesToTimeJS(caregiverStart)
                            };
                        }

                        return { available, conflict };
                    }
                }

                // Pas de chevauchement du tout
                return { available: null, conflict: normalizedFamilySlot };
            },

            minutesToTimeJS: function(minutes) {
                const hours = Math.floor(minutes / 60);
                const mins = minutes % 60;
                return String(hours).padStart(2, '0') + ':' + String(mins).padStart(2, '0');
            },

            getSlotKey: function(slot) {
                // Retourner la clé du créneau pour l'interface (morning, afternoon, etc.)
                if (typeof slot === 'string') {
                    return slot;
                }
                if (typeof slot === 'object' && slot.startTime && slot.endTime) {
                    // Mapper vers un créneau standard si possible
                    const start = slot.startTime;
                    const end = slot.endTime;

                    // Créneaux standards
                    if (start === '08:00' && end === '12:00') return 'morning';
                    if (start === '12:00' && end === '18:00') return 'afternoon';
                    if (start === '18:00' && end === '22:00') return 'evening';
                    if (start === '22:00' && end === '08:00') return 'night';

                    // Sinon, trouver le créneau le plus proche
                    const startMinutes = this.timeToMinutesJS(start);
                    if (startMinutes >= 0 && startMinutes < 720) return 'morning';    // 0-12h
                    if (startMinutes >= 720 && startMinutes < 1080) return 'afternoon'; // 12-18h
                    if (startMinutes >= 1080 && startMinutes < 1320) return 'evening';  // 18-22h
                    return 'night'; // 22h+
                }
                return null;
            },

            // NEW: Generate renderable slots for display (includes ALL proposed slots AND conflicts)
            getRenderableSlotsForDay: function(day) {
                if (!this.selectedCaregiver || !this.selectedCaregiver.availability || !this.selectedCaregiver.availability.weekly) {
                    return [];
                }

                const caregiverSlots = this.selectedCaregiver.availability.weekly[day] || [];
                const proposedForDay = this.proposedSchedule[day] || [];
                const conflictsForDay = this.conflictSchedule[day] || [];

                const renderableSlots = [];

                // Group proposed slots by caregiver index
                const proposedByCaregiverIndex = {};
                proposedForDay.forEach(compositeKey => {
                    const caregiverIndex = this.extractCaregiverIndex(compositeKey);
                    if (!proposedByCaregiverIndex[caregiverIndex]) {
                        proposedByCaregiverIndex[caregiverIndex] = [];
                    }
                    proposedByCaregiverIndex[caregiverIndex].push(compositeKey);
                });

                // Group conflict slots by caregiver index
                const conflictsByCaregiverIndex = {};
                conflictsForDay.forEach(compositeKey => {
                    const caregiverIndex = this.extractCaregiverIndex(compositeKey);
                    if (!conflictsByCaregiverIndex[caregiverIndex]) {
                        conflictsByCaregiverIndex[caregiverIndex] = [];
                    }
                    conflictsByCaregiverIndex[caregiverIndex].push(compositeKey);
                });

                // Build renderable slots
                caregiverSlots.forEach((caregiverSlot, caregiverIndex) => {
                    const proposed = proposedByCaregiverIndex[caregiverIndex] || [];
                    const conflicts = conflictsByCaregiverIndex[caregiverIndex] || [];

                    // Check if the entire caregiver slot is fully booked
                    const normalizedSlot = this.normalizeSlotJS(caregiverSlot);
                    const isFullyBooked = normalizedSlot && this.isSlotFullyBooked(day, normalizedSlot);

                    // Don't render slots that are fully booked
                    if (isFullyBooked) {
                        return;
                    }

                    if (proposed.length === 0 && conflicts.length === 0) {
                        // No proposed slots or conflicts for this caregiver slot - render it normally
                        renderableSlots.push({
                            type: 'caregiver',
                            caregiverSlot: caregiverSlot,
                            caregiverIndex: caregiverIndex,
                            compositeKey: null
                        });
                    } else {
                        // Render each proposed slot separately
                        proposed.forEach(compositeKey => {
                            renderableSlots.push({
                                type: 'proposed',
                                caregiverSlot: caregiverSlot,
                                caregiverIndex: caregiverIndex,
                                compositeKey: compositeKey
                            });
                        });

                        // Render each conflict slot separately
                        conflicts.forEach(compositeKey => {
                            renderableSlots.push({
                                type: 'conflict',
                                caregiverSlot: caregiverSlot,
                                caregiverIndex: caregiverIndex,
                                compositeKey: compositeKey
                            });
                        });
                    }
                });

                // Sort renderable slots by start time
                renderableSlots.sort((a, b) => {
                    const timeA = this.normalizeSlotJS(a.caregiverSlot);
                    const timeB = this.normalizeSlotJS(b.caregiverSlot);
                    if (!timeA || !timeB) return 0;

                    const startA = this.timeToMinutesJS(timeA.startTime);
                    const startB = this.timeToMinutesJS(timeB.startTime);
                    return startA - startB;
                });

                return renderableSlots;
            },

            // Check if a specific composite key is proposed
            isCompositeKeyProposed: function(day, compositeKey) {
                return this.proposedSchedule[day] && this.proposedSchedule[day].includes(compositeKey);
            },

            // Get custom time for a composite key
            getCustomTimeForCompositeKey: function(day, compositeKey) {
                const key = `\${day}_\${compositeKey}`;
                // Vérifier d'abord dans customTimes, puis dans conflictTimes
                return this.customTimes[key] || this.conflictTimes[key];
            },

            submitMeetingRequest: function() {
                // Validar que al menos un horario esté seleccionado
                const hasSchedule = Object.values(this.proposedSchedule).some(slots => slots.length > 0);
                if (!hasSchedule) {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Por favor, selecciona al menos un horario semanal en el calendario',
                            type: 'warning'
                        }
                    }));
                    return;
                }

                // Mostrar modal de confirmación
                this.showConfirmationModal = true;
                this.acceptedTerms = false;
            },
            submitLiveInRequest: function() {
                // Validar que al menos un checkbox de alojamiento esté marcado
                if (!this.liveInData.privateRoom && !this.liveInData.privateBathroom && !this.liveInData.mealsIncluded) {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Por favor, marca al menos una opción de alojamiento',
                            type: 'warning'
                        }
                    }));
                    return;
                }

                // Mostrar modal de confirmación
                this.showConfirmationModal = true;
                this.acceptedTerms = false;
            },
            confirmAndSubmitMeeting: async function() {
                this.submittingMeeting = true;

                // Determinar si es trabajo interno o por horas
                if (this.proposalWorkMode === 'live-in') {
                    await this.submitLiveInToBackend();
                } else {
                    await this.submitHourlyToBackend();
                }
            },

            submitLiveInToBackend: async function() {
                const requestData = {
                    caregiverId: this.selectedCaregiver.id,
                    workMode: 'live-in',
                    startDate: this.liveInData.startDate,
                    daysOff: this.liveInData.daysOff,
                    agreedRate: this.liveInData.agreedRate,
                    accommodationDetails: {
                        privateRoom: this.liveInData.privateRoom,
                        privateBathroom: this.liveInData.privateBathroom,
                        mealsIncluded: this.liveInData.mealsIncluded
                    },
                    message: this.liveInData.notes
                };

                try {
                    const response = await fetch('/api/work-schedule/propose', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(requestData)
                    });

                    // Check if response is HTML (likely a redirect to login page)
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('text/html')) {
                        window.location.href = '/iniciar-sesion';
                        return;
                    }

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();

                    // Reiniciar formulario
                    this.liveInData = {
                        startDate: '',
                        daysOff: '',
                        agreedRate: '',
                        privateRoom: false,
                        privateBathroom: false,
                        mealsIncluded: false,
                        notes: ''
                    };
                    this.showMeetingForm = false;
                    this.showCaregiverModal = false;
                    this.showConfirmationModal = false;
                    this.acceptedTerms = false;
                    this.proposalWorkMode = null;
                    document.body.style.overflow = '';

                    // Mostrar toast de éxito
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: '¡Propuesta de trabajo interno enviada con éxito! El cuidador recibirá tu propuesta y podrá aceptarla o rechazarla.',
                            type: 'success'
                        }
                    }));
                } catch (error) {
                    console.error('Error submitting live-in request:', error);

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: `Hubo un error al enviar la propuesta: \${error.message}`,
                            type: 'error'
                        }
                    }));
                } finally {
                    this.submittingMeeting = false;
                }
            },

            submitHourlyToBackend: async function() {
                // Convertir proposedSchedule al formato esperado por el backend
                const scheduleForBackend = {};
                for (const day in this.proposedSchedule) {
                    if (this.proposedSchedule[day] && this.proposedSchedule[day].length > 0) {
                        scheduleForBackend[day] = {};
                        for (let i = 0; i < this.proposedSchedule[day].length; i++) {
                            const slotOrIndex = this.proposedSchedule[day][i];
                            const customTimeKey = `\${day}_\${slotOrIndex}`;

                            // Extraire l'index réel du cuidador (supporte \"1\" ou \"1_0\")
                            const caregiverIndex = this.extractCaregiverIndex(slotOrIndex);

                            // Si tiene tiempo personalizado, usarlo
                            if (this.customTimes[customTimeKey]) {
                                const customTime = this.customTimes[customTimeKey];
                                // Determiner la clé de slot pour le backend
                                let slotKey;
                                if (typeof caregiverIndex === 'number') {
                                    // Index-based: récupérer le slot du cuidador
                                    const caregiverSlot = this.selectedCaregiver.availability.weekly[day][caregiverIndex];
                                    slotKey = typeof caregiverSlot === 'string' ? caregiverSlot : this.getSlotKey(caregiverSlot);
                                } else {
                                    // String-based slot key
                                    slotKey = caregiverIndex;
                                }
                                scheduleForBackend[day][`slot_\${i}`] = {
                                    startTime: customTime.start,
                                    endTime: customTime.end,
                                    slot: slotKey
                                };
                            } else {
                                // Pas de temps personnalisé, utiliser les horaires par défaut
                                if (typeof caregiverIndex === 'number') {
                                    // Index-based: récupérer le slot du cuidador
                                    const caregiverSlot = this.selectedCaregiver.availability.weekly[day][caregiverIndex];
                                    if (typeof caregiverSlot === 'object' && caregiverSlot.startTime) {
                                        const slotKey = this.getSlotKey(caregiverSlot);
                                        scheduleForBackend[day][`slot_\${i}`] = {
                                            startTime: caregiverSlot.startTime,
                                            endTime: caregiverSlot.endTime,
                                            slot: slotKey
                                        };
                                    } else {
                                        // String slot from caregiver
                                        const defaultTimes = {
                                            morning: { startTime: '08:00', endTime: '12:00', slot: 'morning' },
                                            afternoon: { startTime: '12:00', endTime: '18:00', slot: 'afternoon' },
                                            evening: { startTime: '18:00', endTime: '22:00', slot: 'evening' },
                                            night: { startTime: '22:00', endTime: '08:00', slot: 'night' }
                                        };
                                        scheduleForBackend[day][`slot_\${i}`] = defaultTimes[caregiverSlot] || { startTime: '08:00', endTime: '12:00', slot: 'morning' };
                                    }
                                } else {
                                    // String-based slot key (old mobile system)
                                    const defaultTimes = {
                                        morning: { startTime: '08:00', endTime: '12:00', slot: 'morning' },
                                        afternoon: { startTime: '12:00', endTime: '18:00', slot: 'afternoon' },
                                        evening: { startTime: '18:00', endTime: '22:00', slot: 'evening' },
                                        night: { startTime: '22:00', endTime: '08:00', slot: 'night' }
                                    };
                                    scheduleForBackend[day][`slot_\${i}`] = defaultTimes[caregiverIndex] || { startTime: '08:00', endTime: '12:00', slot: 'morning' };
                                }
                            }
                        }
                    }
                }

                // Construir mensaje con dirección y notas
                let message = this.meetingData.notes;
                if (this.meetingData.address) {
                    message += `\\n\\nDirección de trabajo: \${this.meetingData.address}, \${this.meetingData.postalCode} \${this.meetingData.city}`;
                }

                const requestData = {
                    caregiverId: this.selectedCaregiver.id,
                    workMode: 'hourly',
                    schedule: { weekly: scheduleForBackend },
                    message: message,
                    startDate: this.meetingData.date || null
                };

                try {
                    const response = await fetch('/api/work-schedule/propose', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(requestData)
                    });

                    // Check if response is HTML (likely a redirect to login page)
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('text/html')) {
                        // Session expired or user not authenticated
                        window.location.href = '/iniciar-sesion';
                        return;
                    }

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    this.meetingData = { date: '', timeSlot: '', address: '', postalCode: '', city: '', notes: '' };
                    this.proposedSchedule = { monday: [], tuesday: [], wednesday: [], thursday: [], friday: [], saturday: [], sunday: [] };
                    this.customTimes = {};
                    this.showMeetingForm = false;
                    this.showCaregiverModal = false;
                    this.showConfirmationModal = false;
                    this.acceptedTerms = false;
                    document.body.style.overflow = '';

                    // Mostrar toast de éxito
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: '¡Propuesta enviada con éxito! El cuidador recibirá tu propuesta de trabajo y podrá aceptarla o rechazarla.',
                            type: 'success'
                        }
                    }));
                } catch (error) {
                    console.error('Error submitting meeting request:', error);

                    // Mostrar toast de error
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: `Hubo un error al enviar la propuesta: \${error.message}`,
                            type: 'error'
                        }
                    }));
                } finally {
                    this.submittingMeeting = false;
                }
            },
            addressAutocompleteInstance: null,
            initAddressAutocomplete: async function() {
                // Only initialize once
                if (this.addressAutocompleteInstance) {
                    return;
                }

                try {
                    // Check if Google Maps is loaded
                    if (typeof google === 'undefined' || !google.maps) {
                        console.warn('Google Maps not loaded yet');
                        return;
                    }

                    // Only import Places library if not already loaded
                    if (!google.maps.places || !google.maps.places.Autocomplete) {
                        await google.maps.importLibrary(\"places\");
                    }

                    const addressInput = this.\$refs.addressInput;
                    if (!addressInput) {
                        console.error('Address input not found');
                        return;
                    }

                    this.addressAutocompleteInstance = new google.maps.places.Autocomplete(addressInput, {
                        types: ['address'],
                        componentRestrictions: { country: 'es' },
                        fields: ['address_components', 'formatted_address']
                    });

                    // Listen for place selection
                    this.addressAutocompleteInstance.addListener('place_changed', () => {
                        const place = this.addressAutocompleteInstance.getPlace();

                        if (!place.address_components) {
                            return;
                        }

                        // Extract address components
                        let streetNumber = '';
                        let route = '';
                        let postalCode = '';
                        let city = '';

                        place.address_components.forEach(component => {
                            const types = component.types;

                            if (types.includes('street_number')) {
                                streetNumber = component.long_name;
                            }
                            if (types.includes('route')) {
                                route = component.long_name;
                            }
                            if (types.includes('postal_code')) {
                                postalCode = component.long_name;
                            }
                            if (types.includes('locality')) {
                                city = component.long_name;
                            }
                        });

                        // Update meetingData directly
                        const fullAddress = `\${route} \${streetNumber}`.trim();
                        this.meetingData.address = fullAddress;
                        this.meetingData.postalCode = postalCode;
                        this.meetingData.city = city;
                    });
                } catch (error) {
                    console.error('Error initializing Google Places autocomplete:', error);
                }
            },
            init() {
                this.fetchCaregivers();
                this.\$watch('showCaregiverModal', value => {
                    if (!value) {
                        document.body.style.overflow = '';
                        this.showMeetingForm = false;
                    }
                });
                this.\$watch('showWorkModeSelectionModal', value => {
                    if (!value && !this.showCaregiverModal) {
                        document.body.style.overflow = '';
                    }
                });
                this.\$watch('showMeetingForm', value => {
                    if (value) {
                        document.body.style.overflow = 'hidden';
                        // Pré-remplir la date avec demain (aujourd'hui + 1 jour)
                        // Use \$nextTick to ensure DOM is ready before setting the date
                        this.\$nextTick(() => {
                            if (!this.meetingData.date) {
                                const tomorrow = new Date();
                                tomorrow.setDate(tomorrow.getDate() + 1);
                                // Format the date manually to avoid timezone issues
                                const year = tomorrow.getFullYear();
                                const month = String(tomorrow.getMonth() + 1).padStart(2, '0');
                                const day = String(tomorrow.getDate()).padStart(2, '0');
                                this.meetingData.date = `\${year}-\${month}-\${day}`;
                            }
                        });
                    } else if (!this.showCaregiverModal) {
                        document.body.style.overflow = '';
                    }
                });
                this.\$watch('meetingData.date', (newDate, oldDate) => {
                    if (newDate !== oldDate) {
                        this.meetingData.timeSlot = '';
                    }
                });
                this.\$watch('showConfirmationModal', value => {
                    if (value) {
                        document.body.style.overflow = 'hidden';
                    } else if (!this.showMeetingForm && !this.showCaregiverModal) {
                        document.body.style.overflow = '';
                    }
                });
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
        return "family/dashboard.html.twig";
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
        return array (  1020 => 875,  1016 => 874,  1012 => 873,  982 => 846,  409 => 275,  396 => 274,  384 => 271,  382 => 270,  378 => 268,  376 => 267,  198 => 92,  133 => 29,  123 => 22,  113 => 14,  111 => 13,  104 => 8,  91 => 7,  68 => 5,  57 => 1,  55 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% set currentPage = 'dashboard' %}

{% block title %}Dashboard Familiar{% endblock %}

{% block content %}
<div x-data=\"familyDashboardData()\" data-turbo-cache=\"false\">
    <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900 mb-2\">Cuidadores disponibles</h3>
    <p class=\"text-sm sm:text-base text-gray-600 mb-6\">Encuentra el cuidador perfecto para tu ser querido</p>

    <!-- Message si pas de préférences configurées -->
    {% if (family.desiredServices is null or family.desiredServices is empty) or (family.desiredSchedule is null or family.desiredSchedule.weekly is not defined or family.desiredSchedule.weekly is empty) %}
    <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800 font-medium mb-1\">💡 Consejo</p>
                <p class=\"text-sm text-blue-700 mb-2\">Configura tus preferencias (servicios y horarios) para ver los cuidadores más compatibles con tus necesidades.</p>
                <a href=\"{{ path('app_family_schedule') }}\" class=\"inline-flex items-center text-sm font-medium text-blue-800 hover:text-blue-900\">
                    Configurar mis preferencias →
                </a>
            </div>
        </div>
    </div>
    {% endif %}

    <!-- Filtros -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6\">
        <h3 class=\"text-sm sm:text-base font-semibold text-gray-900 mb-3 sm:mb-4\">Filtros adicionales</h3>
        <form x-ref=\"searchForm\" @submit.prevent=\"fetchCaregivers()\" class=\"space-y-4\">
            <!-- Tipo de trabajo -->
            <div>
                <label class=\"block text-xs font-medium text-gray-700 mb-2\">Tipo de trabajo</label>
                <div class=\"flex flex-wrap gap-3\">
                    <label class=\"inline-flex items-center cursor-pointer\">
                        <input type=\"checkbox\" name=\"work_mode[]\" value=\"hourly\" x-model=\"filters.workMode\" class=\"rounded border-gray-300 text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-2 text-sm text-gray-700\">Por horas</span>
                    </label>
                    <label class=\"inline-flex items-center cursor-pointer\">
                        <input type=\"checkbox\" name=\"work_mode[]\" value=\"live-in\" x-model=\"filters.workMode\" class=\"rounded border-gray-300 text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-2 text-gray-700\">🏠 Trabajo interno</span>
                    </label>
                </div>
            </div>

            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4\">
                <div>
                    <label for=\"experience\" class=\"block text-xs font-medium text-gray-700 mb-1.5\">Experiencia mínima</label>
                    <input type=\"number\" id=\"experience\" name=\"experience\" min=\"0\" class=\"block w-full px-3 py-2 text-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 rounded-md\" placeholder=\"Años\">
                </div>
                <div>
                    <label for=\"max_rate\" class=\"block text-xs font-medium text-gray-700 mb-1.5\">
                        <span x-text=\"getRateLabel()\"></span>
                    </label>
                    <input type=\"number\" id=\"max_rate\" name=\"max_rate\" min=\"0\" class=\"block w-full px-3 py-2 text-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 rounded-md\" :placeholder=\"getRatePlaceholder()\">
                </div>
                <div class=\"flex items-center gap-2 sm:gap-3 pt-3 sm:pt-6\">
                    <button type=\"button\"
                            @click=\"toggleCertificationFilter()\"
                            :class=\"withCertifications ? 'bg-primary-600' : 'bg-gray-200'\"
                            class=\"relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2\">
                        <span :class=\"withCertifications ? 'translate-x-5' : 'translate-x-0'\"
                              class=\"pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out\"></span>
                    </button>
                    <label class=\"text-xs sm:text-sm font-medium text-gray-700\">Solo con certificaciones</label>
                </div>
            </div>

            <div class=\"flex flex-col sm:flex-row items-stretch gap-2\">
                <button type=\"submit\" class=\"flex-1 px-4 py-2 text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500\">
                    Aplicar filtros
                </button>
                <button type=\"button\" @click=\"resetFilters()\" class=\"flex-1 px-4 py-2 text-sm font-medium rounded-md text-gray-700 bg-white border border-gray-300 hover:bg-gray-50\">
                    Limpiar
                </button>
            </div>
        </form>
    </div>

    <!-- Testimonial card -->
    <div class=\"bg-gradient-to-r from-primary-50 to-blue-50 rounded-lg shadow-sm border-2 border-primary-200 p-4 sm:p-6 mb-6\">
        <div class=\"flex items-start gap-4\">
            <div class=\"text-4xl flex-shrink-0\">💙</div>
            <div class=\"flex-1\">
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Ayuda a otras familias</h3>
                <p class=\"text-sm text-gray-700 mb-3\">
                    ¿Estás contento con QueridoHijo? Tu testimonio puede ayudar a otras familias a encontrar el cuidado que necesitan.
                </p>
                <a href=\"{{ path('app_testimonial_form') }}\"
                   class=\"inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium text-sm transition\">
                    <svg class=\"w-4 h-4\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path d=\"M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z\"/>
                        <path d=\"M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z\"/>
                    </svg>
                    Comparte tu experiencia
                </a>
            </div>
        </div>
    </div>

    <!-- Caregiver List -->
    <div>
        <div x-show=\"loading\" class=\"text-center text-sm sm:text-base text-gray-600 py-8\">Cargando cuidadores...</div>
        <div x-show=\"!loading && caregivers.length === 0\" class=\"bg-gray-50 border border-gray-200 rounded-lg p-4 sm:p-6 text-center text-sm sm:text-base text-gray-600\">
            No se encontraron cuidadores. Ajusta tus filtros.
        </div>
        <div x-show=\"!loading && caregivers.length > 0\" class=\"grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6\">
            <template x-for=\"caregiver in caregivers\" :key=\"caregiver?.id\">
                <div @click=\"openCaregiverDetails(caregiver)\" class=\"bg-white shadow-md rounded-lg p-4 sm:p-6 flex flex-col items-center text-center cursor-pointer hover:shadow-lg transition-shadow relative\">
                    <!-- Badges en haut à gauche -->
                    <div class=\"absolute top-2 sm:top-4 left-2 sm:left-4 flex flex-col gap-1\">
                        <!-- Badge tipo de trabajo -->
                        <div x-show=\"caregiver && caregiver.workMode === 'live-in'\"
                             class=\"px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            🏠 Trabajo interno
                        </div>
                        <div x-show=\"caregiver && caregiver.workMode === 'both'\"
                             class=\"px-2 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            Ambos
                        </div>
                        <!-- Badge de certificación -->
                        <div x-show=\"caregiver && caregiver.hasCertifications\"
                             class=\"px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Certificado
                        </div>
                        <!-- Badge identité vérifiée -->
                        <div x-show=\"caregiver && caregiver.isIdentityVerified\"
                             class=\"px-2 py-1 bg-teal-100 text-teal-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Verificado
                        </div>
                        <!-- Badge assurance -->
                        <div x-show=\"caregiver && caregiver.hasValidVerifiedInsurance\"
                             class=\"px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold flex items-center gap-1\">
                            <svg class=\"w-3 h-3\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                <path fill-rule=\"evenodd\" d=\"M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                            </svg>
                            Asegurado
                        </div>
                    </div>

                    <!-- Badge de compatibilité -->
                    <div x-show=\"caregiver && caregiver.compatibilityRate > 0\"
                         class=\"absolute top-2 sm:top-4 right-2 sm:right-4 px-2 sm:px-3 py-1 rounded-full text-xs font-bold\"
                         :class=\"{
                             'bg-green-100 text-green-800': caregiver && caregiver.compatibilityRate >= 80,
                             'bg-yellow-100 text-yellow-800': caregiver && caregiver.compatibilityRate >= 50 && caregiver.compatibilityRate < 80,
                             'bg-orange-100 text-orange-800': caregiver && caregiver.compatibilityRate > 0 && caregiver.compatibilityRate < 50
                         }\">
                        <span x-text=\"caregiver ? caregiver.compatibilityRate + '%' : ''\"></span> match
                    </div>

                    <template x-if=\"caregiver && caregiver.profilePicture && caregiver.profilePicture !== '/images/default-avatar.svg'\">
                        <img :src=\"caregiver.profilePicture\" alt=\"Profile Picture\" class=\"w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover mb-3 sm:mb-4\">
                    </template>
                    <template x-if=\"caregiver && (!caregiver.profilePicture || caregiver.profilePicture === '/images/default-avatar.svg')\">
                        <img src=\"/images/default-avatar.svg\" alt=\"Avatar por defecto\" class=\"w-20 h-20 sm:w-24 sm:h-24 rounded-full mb-3 sm:mb-4\">
                    </template>
                    <h5 class=\"text-base sm:text-lg font-semibold text-gray-800\" x-text=\"caregiver ? caregiver.firstName + ' ' + caregiver.lastName : ''\"></h5>
                    <!-- Tarifa dinámica según workMode -->
                    <p class=\"text-xs sm:text-sm text-gray-500\">
                        <template x-if=\"caregiver && caregiver.workMode === 'hourly'\">
                            <span>Tarifa: <span x-text=\"caregiver.hourlyRate\"></span> €/hora</span>
                        </template>
                        <template x-if=\"caregiver && caregiver.workMode === 'live-in'\">
                            <span>🏠 <span x-text=\"caregiver.monthlyRate\"></span> €/mes</span>
                        </template>
                        <template x-if=\"caregiver && caregiver.workMode === 'both'\">
                            <span><span x-text=\"caregiver.hourlyRate\"></span> €/h o <span x-text=\"caregiver.monthlyRate\"></span> €/mes 🏠</span>
                        </template>
                    </p>
                    <p class=\"text-xs sm:text-sm text-gray-500 truncate w-full px-2\">Ubicación: <span x-text=\"caregiver ? (caregiver.city || '') + (caregiver.postalCode ? ' (' + caregiver.postalCode + ')' : '') : ''\"></span></p>
                    <!-- Valoración -->
                    <div x-show=\"caregiver && caregiver.averageRating > 0\" class=\"flex items-center gap-1 mt-2\">
                        <span class=\"text-yellow-500 font-bold text-sm\" x-text=\"caregiver ? caregiver.averageRating : 0\"></span>
                        <span class=\"text-yellow-500\">⭐</span>
                        <span class=\"text-xs text-gray-500\" x-text=\"caregiver && caregiver.reviewCount ? '(' + caregiver.reviewCount + ')' : ''\"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Modal de sélection du mode de travail (pour cuidadores \"both\") -->
    <div x-show=\"showWorkModeSelectionModal\"
         x-cloak
         @click.self=\"showWorkModeSelectionModal = false; document.body.style.overflow = ''\"
         @keydown.escape.window=\"showWorkModeSelectionModal = false; document.body.style.overflow = ''\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 sm:p-8\" x-show=\"selectedCaregiver\">
            <!-- Header -->
            <div class=\"text-center mb-6\">
                <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900 mb-2\">Elige el tipo de trabajo</h3>
                <p class=\"text-gray-600\">
                    <span class=\"font-semibold\" x-text=\"selectedCaregiver ? selectedCaregiver.firstName + ' ' + selectedCaregiver.lastName : ''\"></span>
                    ofrece ambas modalidades
                </p>
            </div>

            <!-- Opciones -->
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 mb-6\">
                <!-- Trabajo por horas -->
                <button @click=\"selectWorkModeAndContinue('hourly')\"
                        class=\"group relative bg-gradient-to-br from-primary-50 to-blue-50 border-2 border-primary-200 hover:border-primary-500 rounded-xl p-6 text-left transition-all hover:shadow-lg\">
                    <div class=\"flex items-start gap-4\">
                        <div class=\"flex-shrink-0 w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white text-2xl\">
                            ⏰
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg font-bold text-gray-900 mb-2\">Trabajo por horas</h4>
                            <p class=\"text-sm text-gray-700 mb-3\">Horarios flexibles según tu disponibilidad</p>
                            <div class=\"flex items-center gap-2\">
                                <span class=\"text-xl font-bold text-primary-600\" x-text=\"selectedCaregiver ? selectedCaregiver.hourlyRate + ' €/hora' : ''\"></span>
                            </div>
                        </div>
                    </div>
                    <div class=\"absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity\">
                        <svg class=\"w-6 h-6 text-primary-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"></path>
                        </svg>
                    </div>
                </button>

                <!-- Trabajo interno -->
                <button @click=\"selectWorkModeAndContinue('live-in')\"
                        class=\"group relative bg-gradient-to-br from-purple-50 to-pink-50 border-2 border-purple-200 hover:border-purple-500 rounded-xl p-6 text-left transition-all hover:shadow-lg\">
                    <div class=\"flex items-start gap-4\">
                        <div class=\"flex-shrink-0 w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white text-2xl\">
                            🏠
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg font-bold text-gray-900 mb-2\">Trabajo interno</h4>
                            <p class=\"text-sm text-gray-700 mb-3\">Cuidado 24/7 viviendo en tu hogar</p>
                            <div class=\"flex items-center gap-2\">
                                <span class=\"text-xl font-bold text-purple-600\" x-text=\"selectedCaregiver ? selectedCaregiver.monthlyRate + ' €/mes' : ''\"></span>
                            </div>
                        </div>
                    </div>
                    <div class=\"absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity\">
                        <svg class=\"w-6 h-6 text-purple-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"></path>
                        </svg>
                    </div>
                </button>
            </div>

            <!-- Botón cancelar -->
            <div class=\"text-center\">
                <button @click=\"showWorkModeSelectionModal = false; document.body.style.overflow = ''\"
                        class=\"px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de detalles del cuidador -->
    {% include 'family/_partials/caregiver_modal.html.twig' %}

    <!-- Modal de solicitud de reunión -->
    {% include 'family/_partials/meeting_modal.html.twig' %}
</div>
{% endblock %}

{% block page_scripts %}
<script>
    function familyDashboardData() {
        return {
            caregivers: [],
            loading: false,
            withCertifications: false,
            filters: {
                workMode: []
            },
            showCaregiverModal: false,
            showWorkModeSelectionModal: false,
            showMeetingForm: false,
            showConfirmationModal: false,
            acceptedTerms: false,
            selectedCaregiver: null,
            submittingMeeting: false,
            proposalWorkMode: null, // 'hourly' ou 'live-in'
            meetingData: {
                date: '',
                timeSlot: '',
                address: '',
                postalCode: '',
                city: '',
                notes: ''
            },
            liveInData: {
                startDate: '',
                daysOff: '',
                agreedRate: '',
                privateRoom: false,
                privateBathroom: false,
                mealsIncluded: false,
                notes: ''
            },
            proposedSchedule: {
                monday: [],
                tuesday: [],
                wednesday: [],
                thursday: [],
                friday: [],
                saturday: [],
                sunday: []
            },
            conflictSchedule: {
                monday: [],
                tuesday: [],
                wednesday: [],
                thursday: [],
                friday: [],
                saturday: [],
                sunday: []
            },
            customTimes: {},
            conflictTimes: {},
            showTimePickerModal: false,
            currentTimePickerDay: null,
            currentTimePickerSlot: null,
            currentTimePickerIndex: null,
            customTime: {start: '', end: ''},
            openTimePickerModal: function(day, slot) {
                this.currentTimePickerDay = day;
                this.currentTimePickerSlot = slot;
                this.currentTimePickerIndex = null;

                // Pre-remplir avec l'horaire existant si disponible
                const key = `\${day}_\${slot}`;
                if (this.customTimes[key]) {
                    this.customTime = {...this.customTimes[key]};
                } else {
                    // Horaires par défaut selon la plage
                    const defaults = {
                        morning: {start: '08:00', end: '12:00'},
                        afternoon: {start: '12:00', end: '18:00'},
                        evening: {start: '18:00', end: '22:00'},
                        night: {start: '22:00', end: '08:00'}
                    };
                    this.customTime = defaults[slot] || {start: '', end: ''};
                }

                this.showTimePickerModal = true;
            },
            openTimePickerModalByIndex: function(day, slotIndex, compositeKey = null) {
                this.currentTimePickerDay = day;
                this.currentTimePickerSlot = null;

                // Si compositeKey est fourni, l'utiliser ; sinon utiliser juste l'index
                this.currentTimePickerIndex = compositeKey || slotIndex;

                // Récupérer le slot du cuidador
                const caregiverSlot = this.selectedCaregiver.availability.weekly[day][slotIndex];

                // Pre-remplir avec l'horaire existant si disponible
                const key = `\${day}_\${this.currentTimePickerIndex}`;
                if (this.customTimes[key]) {
                    this.customTime = {...this.customTimes[key]};
                } else {
                    // Déterminer les horaires par défaut selon le slot du cuidador
                    if (typeof caregiverSlot === 'object' && caregiverSlot.startTime) {
                        this.customTime = {
                            start: caregiverSlot.startTime,
                            end: caregiverSlot.endTime
                        };
                    } else if (typeof caregiverSlot === 'string') {
                        const defaults = {
                            morning: {start: '08:00', end: '12:00'},
                            afternoon: {start: '12:00', end: '18:00'},
                            evening: {start: '18:00', end: '22:00'},
                            night: {start: '22:00', end: '08:00'}
                        };
                        this.customTime = defaults[caregiverSlot] || {start: '08:00', end: '12:00'};
                    }
                }

                this.showTimePickerModal = true;
            },
            saveCustomTime: function() {
                // Valider que l'horaire est dans la disponibilité du cuidador
                let caregiverSlot = null;
                if (this.currentTimePickerIndex !== null) {
                    // Index-based system
                    const caregiverIndex = this.extractCaregiverIndex(this.currentTimePickerIndex);
                    caregiverSlot = this.selectedCaregiver.availability.weekly[this.currentTimePickerDay][caregiverIndex];
                }

                if (caregiverSlot) {
                    const isWithin = this.isTimeWithinCaregiverSlot(this.customTime, caregiverSlot);
                    if (!isWithin) {
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: {
                                message: '⚠️ El horario seleccionado está fuera de la disponibilidad del cuidador',
                                type: 'error'
                            }
                        }));
                        return;
                    }
                }

                // Support both old (slot-based) and new (index-based) systems
                if (this.currentTimePickerIndex !== null) {
                    // New index-based/composite key system
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerIndex}`;
                    this.customTimes[key] = {
                        start: this.customTime.start,
                        end: this.customTime.end
                    };

                    // Ajouter au proposedSchedule si pas déjà présent
                    if (!this.proposedSchedule[this.currentTimePickerDay]) {
                        this.proposedSchedule[this.currentTimePickerDay] = [];
                    }

                    // Si c'est un composite key, il faut s'assurer qu'on ne l'ajoute qu'une fois
                    if (!this.proposedSchedule[this.currentTimePickerDay].includes(this.currentTimePickerIndex)) {
                        this.proposedSchedule[this.currentTimePickerDay].push(this.currentTimePickerIndex);
                    }
                } else {
                    // Old slot-based system (for mobile view)
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerSlot}`;
                    this.customTimes[key] = {
                        start: this.customTime.start,
                        end: this.customTime.end
                    };

                    // Ajouter au proposedSchedule si pas déjà présent
                    if (!this.proposedSchedule[this.currentTimePickerDay]) {
                        this.proposedSchedule[this.currentTimePickerDay] = [];
                    }
                    if (!this.proposedSchedule[this.currentTimePickerDay].includes(this.currentTimePickerSlot)) {
                        this.proposedSchedule[this.currentTimePickerDay].push(this.currentTimePickerSlot);
                    }
                }

                this.showTimePickerModal = false;
            },
            removeCustomTime: function() {
                // Support both old (slot-based) and new (index-based/composite key) systems
                if (this.currentTimePickerIndex !== null) {
                    // New index-based/composite key system
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerIndex}`;
                    delete this.customTimes[key];

                    // Retirer du proposedSchedule
                    if (this.proposedSchedule[this.currentTimePickerDay]) {
                        // Find the exact composite key to remove
                        const index = this.proposedSchedule[this.currentTimePickerDay].indexOf(this.currentTimePickerIndex);
                        if (index > -1) {
                            this.proposedSchedule[this.currentTimePickerDay].splice(index, 1);
                        }
                    }
                } else {
                    // Old slot-based system (for mobile view)
                    const key = `\${this.currentTimePickerDay}_\${this.currentTimePickerSlot}`;
                    delete this.customTimes[key];

                    // Retirer du proposedSchedule
                    if (this.proposedSchedule[this.currentTimePickerDay]) {
                        const index = this.proposedSchedule[this.currentTimePickerDay].indexOf(this.currentTimePickerSlot);
                        if (index > -1) {
                            this.proposedSchedule[this.currentTimePickerDay].splice(index, 1);
                        }
                    }
                }

                this.showTimePickerModal = false;
            },
            // Helper function to extract caregiver index from slot key (supports both \"index\" and \"index_familyIndex\")
            extractCaregiverIndex: function(slotKey) {
                if (typeof slotKey === 'number') {
                    return slotKey;
                }
                if (typeof slotKey === 'string' && slotKey.includes('_')) {
                    return parseInt(slotKey.split('_')[0]);
                }
                return slotKey;
            },

            // New index-based helper functions
            isSlotProposedByIndex: function(day, slotIndex) {
                if (!this.proposedSchedule[day]) return false;
                // Check for exact match or composite key match (slotIndex_*)
                return this.proposedSchedule[day].some(key => {
                    const extractedIndex = this.extractCaregiverIndex(key);
                    return extractedIndex === slotIndex;
                });
            },
            isSlotBookedByIndex: function(day, slotIndex) {
                // NOTE: We don't check bookings at the caregiver slot level anymore
                // because a caregiver slot (e.g., afternoon 12-18h) might be partially booked
                // (e.g., 12-14h) but still available for other times (e.g., 17-18h).
                // Instead, we check for specific time range overlaps in prefillFamilySchedule.
                return false;
            },

            // NEW: Check if a specific time range overlaps with booked time ranges
            isTimeRangeBooked: function(day, timeRange) {
                if (!this.selectedCaregiver || !this.selectedCaregiver.bookedTimeRanges) {
                    return false;
                }

                const bookedRanges = this.selectedCaregiver.bookedTimeRanges[day] || [];
                for (const bookedRange of bookedRanges) {
                    if (this.slotsOverlapJS(timeRange, bookedRange)) {
                        return true;
                    }
                }

                return false;
            },

            // NEW: Check if a slot is FULLY booked (completely covered by booked ranges)
            isSlotFullyBooked: function(day, slot) {
                if (!this.selectedCaregiver || !this.selectedCaregiver.bookedTimeRanges) {
                    return false;
                }

                const bookedRanges = this.selectedCaregiver.bookedTimeRanges[day] || [];
                if (bookedRanges.length === 0) return false;

                const slotStart = this.timeToMinutesJS(slot.startTime);
                const slotEnd = this.timeToMinutesJS(slot.endTime);

                // Check if the entire slot is covered by booked ranges
                // We need to find if there's a booked range that completely covers this slot
                for (const bookedRange of bookedRanges) {
                    const bookedStart = this.timeToMinutesJS(bookedRange.startTime);
                    const bookedEnd = this.timeToMinutesJS(bookedRange.endTime);

                    // If a booked range completely covers the slot
                    if (bookedStart <= slotStart && bookedEnd >= slotEnd) {
                        return true;
                    }
                }

                return false;
            },
            hasCustomTimeForSlotByIndex: function(day, slotIndex) {
                // Check all custom times for this day that match the caregiver index
                for (const key in this.customTimes) {
                    if (key.startsWith(`\${day}_`)) {
                        const slotKey = key.substring(day.length + 1);  // Remove \"day_\" prefix
                        const extractedIndex = this.extractCaregiverIndex(slotKey);
                        if (extractedIndex === slotIndex) {
                            return true;
                        }
                    }
                }
                return false;
            },
            getCustomTimeDisplayByIndex: function(day, slotIndex) {
                // Get the first matching custom time for this caregiver slot index
                for (const key in this.customTimes) {
                    if (key.startsWith(`\${day}_`)) {
                        const slotKey = key.substring(day.length + 1);
                        const extractedIndex = this.extractCaregiverIndex(slotKey);
                        if (extractedIndex === slotIndex) {
                            const time = this.customTimes[key];
                            return `\${time.start}-\${time.end}`;
                        }
                    }
                }
                return '';
            },
            hasCustomTimeForSlot: function(day, slot) {
                const key = `\${day}_\${slot}`;
                return !!this.customTimes[key];
            },
            getCustomTimeDisplay: function(day, slot) {
                const key = `\${day}_\${slot}`;
                const time = this.customTimes[key];
                if (time) {
                    return `\${time.start}-\${time.end}`;
                }
                return '';
            },
            getTimePickerTitle: function() {
                const dayLabels = {
                    'monday': 'Lunes',
                    'tuesday': 'Martes',
                    'wednesday': 'Miércoles',
                    'thursday': 'Jueves',
                    'friday': 'Viernes',
                    'saturday': 'Sábado',
                    'sunday': 'Domingo'
                };

                let slotLabel = '';
                if (this.currentTimePickerIndex !== null) {
                    // Index-based system: récupérer le slot du cuidador
                    const caregiverSlot = this.selectedCaregiver.availability.weekly[this.currentTimePickerDay][this.currentTimePickerIndex];
                    if (typeof caregiverSlot === 'string') {
                        const slotLabels = {
                            'morning': 'Mañana',
                            'afternoon': 'Tarde',
                            'evening': 'Noche',
                            'night': 'Madrugada'
                        };
                        slotLabel = slotLabels[caregiverSlot] || caregiverSlot;
                    } else if (caregiverSlot.startTime) {
                        slotLabel = `\${caregiverSlot.startTime} - \${caregiverSlot.endTime}`;
                    }
                } else {
                    // Slot-based system (mobile view)
                    const slotLabels = {
                        'morning': 'Mañana',
                        'afternoon': 'Tarde',
                        'evening': 'Noche',
                        'night': 'Madrugada'
                    };
                    slotLabel = slotLabels[this.currentTimePickerSlot] || this.currentTimePickerSlot;
                }

                return `\${dayLabels[this.currentTimePickerDay]} - \${slotLabel}`;
            },
            isSlotBooked: function(day, slot) {
                // Check if this slot (string-based, used in mobile view) is booked
                // We now check precise time overlaps instead of generic slot keys
                const slotTimeRange = this.normalizeSlotJS(slot);
                if (!slotTimeRange) return false;

                return this.isTimeRangeBooked(day, slotTimeRange);
            },
            toggleProposedSlot: function(day, slot) {
                if (!this.proposedSchedule[day]) {
                    this.proposedSchedule[day] = [];
                }
                const index = this.proposedSchedule[day].indexOf(slot);
                if (index > -1) {
                    this.proposedSchedule[day].splice(index, 1);
                } else {
                    this.proposedSchedule[day].push(slot);
                }
            },
            isSlotProposed: function(day, slot) {
                return this.proposedSchedule[day] && this.proposedSchedule[day].includes(slot);
            },
            isSlotAvailable: function(day, slot) {
                return this.selectedCaregiver &&
                       this.selectedCaregiver.availability &&
                       this.selectedCaregiver.availability.weekly &&
                       this.selectedCaregiver.availability.weekly[day] &&
                       this.selectedCaregiver.availability.weekly[day].includes(slot);
            },
            getDayLabel: function(day) {
                const labels = {
                    'monday': 'Lunes',
                    'tuesday': 'Martes',
                    'wednesday': 'Miércoles',
                    'thursday': 'Jueves',
                    'friday': 'Viernes',
                    'saturday': 'Sábado',
                    'sunday': 'Domingo'
                };
                return labels[day] || day;
            },
            getTimeSlotLabel: function(slot) {
                if (typeof slot === 'object' && slot !== null) {
                    if (slot.type === 'quick') {
                        const labels = {
                            'morning': 'Mañana (8:00 - 12:00)',
                            'afternoon': 'Tarde (12:00 - 18:00)',
                            'evening': 'Noche (18:00 - 22:00)',
                            'night': 'Madrugada (22:00 - 8:00)'
                        };
                        return labels[slot.slot] || slot.slot;
                    } else if (slot.type === 'custom') {
                        return `\${slot.start} - \${slot.end}`;
                    }
                }
                const labels = {
                    'morning': 'Mañana (8:00 - 12:00)',
                    'afternoon': 'Tarde (12:00 - 18:00)',
                    'evening': 'Noche (18:00 - 22:00)',
                    'night': 'Madrugada (22:00 - 8:00)'
                };
                return labels[slot] || slot;
            },
            getSlotValue: function(slot) {
                if (typeof slot === 'object' && slot !== null) {
                    if (slot.type === 'quick') {
                        return slot.slot;
                    } else if (slot.type === 'custom') {
                        return `\${slot.start}-\${slot.end}`;
                    }
                }
                return slot;
            },
            getAvailableTimeSlotsForDate: function() {
                if (!this.meetingData.date || !this.selectedCaregiver) {
                    return [];
                }

                const availability = this.selectedCaregiver.availability;

                // Format weekly
                if (availability && availability.weekly && typeof availability.weekly === 'object') {
                    // Convertir la date sélectionnée en jour de la semaine
                    const date = new Date(this.meetingData.date);
                    const dayOfWeek = date.getDay(); // 0 = dimanche, 1 = lundi, etc.

                    // Mapper le numéro de jour vers le nom de jour
                    const dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
                    const dayKey = dayNames[dayOfWeek];

                    // Récupérer les slots pour ce jour
                    if (availability.weekly[dayKey] && Array.isArray(availability.weekly[dayKey])) {
                        return availability.weekly[dayKey].map(slot => ({
                            value: this.getSlotValue(slot),
                            label: this.getTimeSlotLabel(slot)
                        }));
                    }
                }

                return [];
            },
            getRateLabel: function() {
                // Si aucun filtre sélectionné, afficher \"Tarifa máxima\"
                if (this.filters.workMode.length === 0) {
                    return 'Tarifa máxima';
                }
                // Si les deux types sont sélectionnés
                if (this.filters.workMode.length === 2) {
                    return 'Tarifa máxima';
                }
                // Si seulement trabajo interno
                if (this.filters.workMode.includes('live-in')) {
                    return 'Tarifa máxima mensual';
                }
                // Si seulement trabajo por horas
                return 'Tarifa máxima por hora';
            },
            getRatePlaceholder: function() {
                if (this.filters.workMode.length === 0 || this.filters.workMode.length === 2) {
                    return 'Ej: 15 o 2000';
                }
                if (this.filters.workMode.includes('live-in')) {
                    return 'Ej: 2000 (€/mes)';
                }
                return 'Ej: 15 (€/hora)';
            },
            fetchCaregivers: async function() {
                this.loading = true;
                const form = this.\$refs.searchForm;
                const formData = new FormData(form);

                // Ajouter le filtre de certification directement depuis la variable Alpine
                if (this.withCertifications) {
                    formData.set('with_certifications', '1');
                } else {
                    formData.delete('with_certifications');
                }

                const params = new URLSearchParams(formData).toString();
                try {
                    const response = await fetch(`/api/caregivers?\${params}`);
                    if (!response.ok) throw new Error(`HTTP error! status: \${response.status}`);
                    this.caregivers = await response.json();
                } catch (error) {
                    console.error('Error fetching caregivers:', error);
                    this.caregivers = [];
                } finally {
                    this.loading = false;
                }
            },
            resetFilters: function() {
                const form = this.\$refs.searchForm;
                form.reset();
                this.withCertifications = false;
                this.filters.workMode = [];
                this.fetchCaregivers();
            },
            toggleCertificationFilter: function() {
                this.withCertifications = !this.withCertifications;
                this.fetchCaregivers();
            },
            openCaregiverDetails: async function(caregiver) {
                try {
                    const response = await fetch(`/api/caregivers/\${caregiver.id}`);
                    if (!response.ok) throw new Error(`HTTP error! status: \${response.status}`);
                    this.selectedCaregiver = await response.json();

                    // Si le cuidador propose \"both\", afficher le modal de sélection EN PREMIER
                    if (this.selectedCaregiver.workMode === 'both') {
                        this.proposalWorkMode = null;
                        this.showWorkModeSelectionModal = true;
                        document.body.style.overflow = 'hidden';
                        return; // Ne pas ouvrir le modal principal tout de suite
                    }

                    // Initialiser le mode de propuesta selon le workMode du cuidador
                    if (this.selectedCaregiver.workMode === 'hourly') {
                        this.proposalWorkMode = 'hourly';
                    } else if (this.selectedCaregiver.workMode === 'live-in') {
                        this.proposalWorkMode = 'live-in';
                    }

                    // Pré-remplir les données de trabajo interno si applicable
                    if (this.selectedCaregiver.workMode === 'live-in') {
                        this.liveInData.agreedRate = this.selectedCaregiver.monthlyRate || '';
                    }

                    // Auto-remplir les horaires de la famille dans proposedSchedule (seulement si hourly)
                    if (this.selectedCaregiver.workMode === 'hourly') {
                        this.prefillFamilySchedule();
                    }

                    this.showCaregiverModal = true;
                    document.body.style.overflow = 'hidden';
                } catch (error) {
                    console.error('Error fetching caregiver details:', error);
                    this.selectedCaregiver = caregiver;
                    this.showCaregiverModal = true;
                    document.body.style.overflow = 'hidden';
                }
            },
            selectWorkModeAndContinue: function(mode) {
                this.proposalWorkMode = mode;
                this.showWorkModeSelectionModal = false;

                // Pré-remplir les données selon le mode choisi
                if (mode === 'live-in') {
                    this.liveInData.agreedRate = this.selectedCaregiver.monthlyRate || '';
                } else if (mode === 'hourly') {
                    // Auto-remplir les horaires de la famille
                    this.prefillFamilySchedule();
                }

                // Ouvrir le modal principal
                this.showCaregiverModal = true;
            },
            prefillFamilySchedule: function() {
                // Récupérer les horaires désirés de la famille depuis le backend
                const familyDesiredSchedule = {{ family.desiredSchedule|json_encode|raw }};

                console.log('🔍 Family desired schedule:', familyDesiredSchedule);

                // Réinitialiser proposedSchedule, conflictSchedule et customTimes
                this.proposedSchedule = {
                    monday: [],
                    tuesday: [],
                    wednesday: [],
                    thursday: [],
                    friday: [],
                    saturday: [],
                    sunday: []
                };
                this.conflictSchedule = {
                    monday: [],
                    tuesday: [],
                    wednesday: [],
                    thursday: [],
                    friday: [],
                    saturday: [],
                    sunday: []
                };
                this.customTimes = {};
                this.conflictTimes = {};

                // Pré-remplir l'adresse de travail avec les données de la famille
                this.meetingData.address = {{ family.address|json_encode|raw }} || '';
                this.meetingData.postalCode = {{ family.postalCode|json_encode|raw }} || '';
                this.meetingData.city = {{ family.city|json_encode|raw }} || '';

                // Si la famille n'a pas configuré d'horaires, ne rien faire
                if (!familyDesiredSchedule || !familyDesiredSchedule.weekly) {
                    return;
                }

                // Pré-remplir avec les horaires de la famille
                for (const day in familyDesiredSchedule.weekly) {
                    const familySlots = familyDesiredSchedule.weekly[day];
                    if (!Array.isArray(familySlots)) continue;

                    console.log(`📅 \${day}:`, familySlots);

                    // Pour chaque créneau de la famille
                    familySlots.forEach((familySlot, familyIndex) => {
                        console.log(`  👨‍👩‍👧 Family slot \${familyIndex}:`, familySlot);

                        // Vérifier si le cuidador est disponible pour ce créneau
                        if (this.selectedCaregiver &&
                            this.selectedCaregiver.availability &&
                            this.selectedCaregiver.availability.weekly &&
                            this.selectedCaregiver.availability.weekly[day]) {

                            const caregiverSlots = this.selectedCaregiver.availability.weekly[day];
                            console.log(`  👴 Caregiver available slots for \${day}:`, caregiverSlots);

                            // Trouver l'index du slot du cuidador qui chevauche avec ce créneau famille
                            let matchFound = false;
                            caregiverSlots.forEach((caregiverSlot, caregiverIndex) => {
                                if (matchFound) return; // Ne traiter que le premier match

                                // Diviser le créneau famille en parties disponible et conflit
                                const split = this.splitFamilySlotByAvailability(familySlot, caregiverSlot);
                                console.log(`    🔀 Split result for family slot \${familyIndex} vs caregiver slot \${caregiverIndex}:`, split);

                                // Si on a une partie disponible, l'ajouter au proposedSchedule
                                if (split.available) {
                                    const isBooked = this.isTimeRangeBooked(day, split.available);
                                    console.log(`      📌 Is available part \${split.available.startTime}-\${split.available.endTime} booked?`, isBooked);

                                    if (!isBooked) {
                                        const uniqueKey = `\${caregiverIndex}_\${familyIndex}_avail`;
                                        this.proposedSchedule[day].push(uniqueKey);
                                        console.log(`      ✅ Added available part \${uniqueKey} to proposedSchedule`);

                                        const key = `\${day}_\${uniqueKey}`;
                                        this.customTimes[key] = {
                                            start: split.available.startTime,
                                            end: split.available.endTime,
                                            caregiverIndex: caregiverIndex
                                        };
                                        console.log(`      ⏰ Set custom time for \${key}:`, this.customTimes[key]);
                                        matchFound = true;
                                    }
                                }

                                // Si on a une partie en conflit, l'ajouter au conflictSchedule
                                if (split.conflict) {
                                    const conflictKey = `\${caregiverIndex}_\${familyIndex}_conflict`;
                                    this.conflictSchedule[day].push(conflictKey);
                                    console.log(`      🔴 Added conflict part \${conflictKey} to conflictSchedule`);

                                    const key = `\${day}_\${conflictKey}`;
                                    this.conflictTimes[key] = {
                                        start: split.conflict.startTime,
                                        end: split.conflict.endTime,
                                        caregiverIndex: caregiverIndex
                                    };
                                    console.log(`      ⚠️ Set conflict time for \${key}:`, this.conflictTimes[key]);
                                }
                            });
                        }
                    });
                }

                console.log('✅ Final proposedSchedule:', this.proposedSchedule);
                console.log('✅ Final customTimes:', this.customTimes);
            },

            slotsOverlapJS: function(slot1, slot2) {
                // Normaliser les slots
                const normalized1 = this.normalizeSlotJS(slot1);
                const normalized2 = this.normalizeSlotJS(slot2);

                if (!normalized1 || !normalized2) return false;

                // Convertir en minutes
                const start1 = this.timeToMinutesJS(normalized1.startTime);
                const end1 = this.timeToMinutesJS(normalized1.endTime);
                const start2 = this.timeToMinutesJS(normalized2.startTime);
                const end2 = this.timeToMinutesJS(normalized2.endTime);

                // Gérer les créneaux de nuit
                const isOvernight1 = end1 < start1;
                const isOvernight2 = end2 < start2;

                if (isOvernight1 && isOvernight2) return true;
                if (isOvernight1) return start2 < end1 || end2 > start1;
                if (isOvernight2) return start1 < end2 || end1 > start2;

                return start1 < end2 && start2 < end1;
            },

            normalizeSlotJS: function(slot) {
                if (typeof slot === 'object' && slot.startTime && slot.endTime) {
                    return { startTime: slot.startTime, endTime: slot.endTime };
                }
                if (typeof slot === 'object' && slot.startHour !== undefined && slot.endHour !== undefined) {
                    return {
                        startTime: this.hourToTimeJS(slot.startHour),
                        endTime: this.hourToTimeJS(slot.endHour)
                    };
                }
                if (typeof slot === 'string') {
                    const slotMap = {
                        'morning': { startTime: '08:00', endTime: '12:00' },
                        'afternoon': { startTime: '12:00', endTime: '18:00' },
                        'evening': { startTime: '18:00', endTime: '22:00' },
                        'night': { startTime: '22:00', endTime: '08:00' }
                    };
                    return slotMap[slot] || null;
                }
                return null;
            },

            timeToMinutesJS: function(time) {
                const [hours, minutes] = time.split(':').map(Number);
                return hours * 60 + minutes;
            },

            hourToTimeJS: function(hour) {
                const hours = Math.floor(hour);
                const minutes = Math.round((hour - hours) * 60);
                return String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
            },

            // Vérifie que l'horaire proposé est entièrement contenu dans le slot du cuidador
            isTimeWithinCaregiverSlot: function(proposedTime, caregiverSlot) {
                // Vérifier que proposedTime est valide
                if (!proposedTime || !proposedTime.start || !proposedTime.end) {
                    return false;
                }

                const normalizedCaregiverSlot = this.normalizeSlotJS(caregiverSlot);
                if (!normalizedCaregiverSlot) return false;

                const proposedStart = this.timeToMinutesJS(proposedTime.start);
                const proposedEnd = this.timeToMinutesJS(proposedTime.end);
                const caregiverStart = this.timeToMinutesJS(normalizedCaregiverSlot.startTime);
                const caregiverEnd = this.timeToMinutesJS(normalizedCaregiverSlot.endTime);

                // Gérer les créneaux de nuit (qui traversent minuit)
                const isOvernightCaregiver = caregiverEnd < caregiverStart;
                const isOvernightProposed = proposedEnd < proposedStart;

                if (isOvernightCaregiver) {
                    // Le slot du cuidador traverse minuit (ex: 22h-8h)
                    if (isOvernightProposed) {
                        // L'horaire proposé traverse aussi minuit
                        return proposedStart >= caregiverStart && proposedEnd <= caregiverEnd;
                    } else {
                        // L'horaire proposé ne traverse pas minuit
                        // Il doit être soit après le début, soit avant la fin
                        return proposedStart >= caregiverStart || proposedEnd <= caregiverEnd;
                    }
                } else {
                    // Slot normal du cuidador (ne traverse pas minuit)
                    if (isOvernightProposed) {
                        // L'horaire proposé traverse minuit mais pas le slot du cuidador -> invalide
                        return false;
                    } else {
                        // Les deux ne traversent pas minuit -> simple comparaison
                        return proposedStart >= caregiverStart && proposedEnd <= caregiverEnd;
                    }
                }
            },

            // Divise un créneau famille en deux parties : disponible et conflit
            splitFamilySlotByAvailability: function(familySlot, caregiverSlot) {
                const normalizedFamilySlot = this.normalizeSlotJS(familySlot);
                const normalizedCaregiverSlot = this.normalizeSlotJS(caregiverSlot);

                if (!normalizedFamilySlot || !normalizedCaregiverSlot) {
                    return { available: null, conflict: null };
                }

                const familyStart = this.timeToMinutesJS(normalizedFamilySlot.startTime);
                const familyEnd = this.timeToMinutesJS(normalizedFamilySlot.endTime);
                const caregiverStart = this.timeToMinutesJS(normalizedCaregiverSlot.startTime);
                const caregiverEnd = this.timeToMinutesJS(normalizedCaregiverSlot.endTime);

                // Cas simple : pas de créneaux de nuit
                if (familyEnd >= familyStart && caregiverEnd >= caregiverStart) {
                    // Le créneau famille est entièrement dans la dispo ?
                    if (familyStart >= caregiverStart && familyEnd <= caregiverEnd) {
                        return { available: normalizedFamilySlot, conflict: null };
                    }

                    // Le créneau famille chevauche la dispo ?
                    const overlapStart = Math.max(familyStart, caregiverStart);
                    const overlapEnd = Math.min(familyEnd, caregiverEnd);

                    if (overlapStart < overlapEnd) {
                        // Il y a un chevauchement
                        const available = {
                            startTime: this.minutesToTimeJS(overlapStart),
                            endTime: this.minutesToTimeJS(overlapEnd)
                        };

                        // Calculer la partie en conflit
                        let conflict = null;
                        if (familyEnd > caregiverEnd) {
                            // La famille demande au-delà de la fin de dispo
                            conflict = {
                                startTime: this.minutesToTimeJS(caregiverEnd),
                                endTime: normalizedFamilySlot.endTime
                            };
                        } else if (familyStart < caregiverStart) {
                            // La famille demande avant le début de dispo
                            conflict = {
                                startTime: normalizedFamilySlot.startTime,
                                endTime: this.minutesToTimeJS(caregiverStart)
                            };
                        }

                        return { available, conflict };
                    }
                }

                // Pas de chevauchement du tout
                return { available: null, conflict: normalizedFamilySlot };
            },

            minutesToTimeJS: function(minutes) {
                const hours = Math.floor(minutes / 60);
                const mins = minutes % 60;
                return String(hours).padStart(2, '0') + ':' + String(mins).padStart(2, '0');
            },

            getSlotKey: function(slot) {
                // Retourner la clé du créneau pour l'interface (morning, afternoon, etc.)
                if (typeof slot === 'string') {
                    return slot;
                }
                if (typeof slot === 'object' && slot.startTime && slot.endTime) {
                    // Mapper vers un créneau standard si possible
                    const start = slot.startTime;
                    const end = slot.endTime;

                    // Créneaux standards
                    if (start === '08:00' && end === '12:00') return 'morning';
                    if (start === '12:00' && end === '18:00') return 'afternoon';
                    if (start === '18:00' && end === '22:00') return 'evening';
                    if (start === '22:00' && end === '08:00') return 'night';

                    // Sinon, trouver le créneau le plus proche
                    const startMinutes = this.timeToMinutesJS(start);
                    if (startMinutes >= 0 && startMinutes < 720) return 'morning';    // 0-12h
                    if (startMinutes >= 720 && startMinutes < 1080) return 'afternoon'; // 12-18h
                    if (startMinutes >= 1080 && startMinutes < 1320) return 'evening';  // 18-22h
                    return 'night'; // 22h+
                }
                return null;
            },

            // NEW: Generate renderable slots for display (includes ALL proposed slots AND conflicts)
            getRenderableSlotsForDay: function(day) {
                if (!this.selectedCaregiver || !this.selectedCaregiver.availability || !this.selectedCaregiver.availability.weekly) {
                    return [];
                }

                const caregiverSlots = this.selectedCaregiver.availability.weekly[day] || [];
                const proposedForDay = this.proposedSchedule[day] || [];
                const conflictsForDay = this.conflictSchedule[day] || [];

                const renderableSlots = [];

                // Group proposed slots by caregiver index
                const proposedByCaregiverIndex = {};
                proposedForDay.forEach(compositeKey => {
                    const caregiverIndex = this.extractCaregiverIndex(compositeKey);
                    if (!proposedByCaregiverIndex[caregiverIndex]) {
                        proposedByCaregiverIndex[caregiverIndex] = [];
                    }
                    proposedByCaregiverIndex[caregiverIndex].push(compositeKey);
                });

                // Group conflict slots by caregiver index
                const conflictsByCaregiverIndex = {};
                conflictsForDay.forEach(compositeKey => {
                    const caregiverIndex = this.extractCaregiverIndex(compositeKey);
                    if (!conflictsByCaregiverIndex[caregiverIndex]) {
                        conflictsByCaregiverIndex[caregiverIndex] = [];
                    }
                    conflictsByCaregiverIndex[caregiverIndex].push(compositeKey);
                });

                // Build renderable slots
                caregiverSlots.forEach((caregiverSlot, caregiverIndex) => {
                    const proposed = proposedByCaregiverIndex[caregiverIndex] || [];
                    const conflicts = conflictsByCaregiverIndex[caregiverIndex] || [];

                    // Check if the entire caregiver slot is fully booked
                    const normalizedSlot = this.normalizeSlotJS(caregiverSlot);
                    const isFullyBooked = normalizedSlot && this.isSlotFullyBooked(day, normalizedSlot);

                    // Don't render slots that are fully booked
                    if (isFullyBooked) {
                        return;
                    }

                    if (proposed.length === 0 && conflicts.length === 0) {
                        // No proposed slots or conflicts for this caregiver slot - render it normally
                        renderableSlots.push({
                            type: 'caregiver',
                            caregiverSlot: caregiverSlot,
                            caregiverIndex: caregiverIndex,
                            compositeKey: null
                        });
                    } else {
                        // Render each proposed slot separately
                        proposed.forEach(compositeKey => {
                            renderableSlots.push({
                                type: 'proposed',
                                caregiverSlot: caregiverSlot,
                                caregiverIndex: caregiverIndex,
                                compositeKey: compositeKey
                            });
                        });

                        // Render each conflict slot separately
                        conflicts.forEach(compositeKey => {
                            renderableSlots.push({
                                type: 'conflict',
                                caregiverSlot: caregiverSlot,
                                caregiverIndex: caregiverIndex,
                                compositeKey: compositeKey
                            });
                        });
                    }
                });

                // Sort renderable slots by start time
                renderableSlots.sort((a, b) => {
                    const timeA = this.normalizeSlotJS(a.caregiverSlot);
                    const timeB = this.normalizeSlotJS(b.caregiverSlot);
                    if (!timeA || !timeB) return 0;

                    const startA = this.timeToMinutesJS(timeA.startTime);
                    const startB = this.timeToMinutesJS(timeB.startTime);
                    return startA - startB;
                });

                return renderableSlots;
            },

            // Check if a specific composite key is proposed
            isCompositeKeyProposed: function(day, compositeKey) {
                return this.proposedSchedule[day] && this.proposedSchedule[day].includes(compositeKey);
            },

            // Get custom time for a composite key
            getCustomTimeForCompositeKey: function(day, compositeKey) {
                const key = `\${day}_\${compositeKey}`;
                // Vérifier d'abord dans customTimes, puis dans conflictTimes
                return this.customTimes[key] || this.conflictTimes[key];
            },

            submitMeetingRequest: function() {
                // Validar que al menos un horario esté seleccionado
                const hasSchedule = Object.values(this.proposedSchedule).some(slots => slots.length > 0);
                if (!hasSchedule) {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Por favor, selecciona al menos un horario semanal en el calendario',
                            type: 'warning'
                        }
                    }));
                    return;
                }

                // Mostrar modal de confirmación
                this.showConfirmationModal = true;
                this.acceptedTerms = false;
            },
            submitLiveInRequest: function() {
                // Validar que al menos un checkbox de alojamiento esté marcado
                if (!this.liveInData.privateRoom && !this.liveInData.privateBathroom && !this.liveInData.mealsIncluded) {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: 'Por favor, marca al menos una opción de alojamiento',
                            type: 'warning'
                        }
                    }));
                    return;
                }

                // Mostrar modal de confirmación
                this.showConfirmationModal = true;
                this.acceptedTerms = false;
            },
            confirmAndSubmitMeeting: async function() {
                this.submittingMeeting = true;

                // Determinar si es trabajo interno o por horas
                if (this.proposalWorkMode === 'live-in') {
                    await this.submitLiveInToBackend();
                } else {
                    await this.submitHourlyToBackend();
                }
            },

            submitLiveInToBackend: async function() {
                const requestData = {
                    caregiverId: this.selectedCaregiver.id,
                    workMode: 'live-in',
                    startDate: this.liveInData.startDate,
                    daysOff: this.liveInData.daysOff,
                    agreedRate: this.liveInData.agreedRate,
                    accommodationDetails: {
                        privateRoom: this.liveInData.privateRoom,
                        privateBathroom: this.liveInData.privateBathroom,
                        mealsIncluded: this.liveInData.mealsIncluded
                    },
                    message: this.liveInData.notes
                };

                try {
                    const response = await fetch('/api/work-schedule/propose', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(requestData)
                    });

                    // Check if response is HTML (likely a redirect to login page)
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('text/html')) {
                        window.location.href = '/iniciar-sesion';
                        return;
                    }

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();

                    // Reiniciar formulario
                    this.liveInData = {
                        startDate: '',
                        daysOff: '',
                        agreedRate: '',
                        privateRoom: false,
                        privateBathroom: false,
                        mealsIncluded: false,
                        notes: ''
                    };
                    this.showMeetingForm = false;
                    this.showCaregiverModal = false;
                    this.showConfirmationModal = false;
                    this.acceptedTerms = false;
                    this.proposalWorkMode = null;
                    document.body.style.overflow = '';

                    // Mostrar toast de éxito
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: '¡Propuesta de trabajo interno enviada con éxito! El cuidador recibirá tu propuesta y podrá aceptarla o rechazarla.',
                            type: 'success'
                        }
                    }));
                } catch (error) {
                    console.error('Error submitting live-in request:', error);

                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: `Hubo un error al enviar la propuesta: \${error.message}`,
                            type: 'error'
                        }
                    }));
                } finally {
                    this.submittingMeeting = false;
                }
            },

            submitHourlyToBackend: async function() {
                // Convertir proposedSchedule al formato esperado por el backend
                const scheduleForBackend = {};
                for (const day in this.proposedSchedule) {
                    if (this.proposedSchedule[day] && this.proposedSchedule[day].length > 0) {
                        scheduleForBackend[day] = {};
                        for (let i = 0; i < this.proposedSchedule[day].length; i++) {
                            const slotOrIndex = this.proposedSchedule[day][i];
                            const customTimeKey = `\${day}_\${slotOrIndex}`;

                            // Extraire l'index réel du cuidador (supporte \"1\" ou \"1_0\")
                            const caregiverIndex = this.extractCaregiverIndex(slotOrIndex);

                            // Si tiene tiempo personalizado, usarlo
                            if (this.customTimes[customTimeKey]) {
                                const customTime = this.customTimes[customTimeKey];
                                // Determiner la clé de slot pour le backend
                                let slotKey;
                                if (typeof caregiverIndex === 'number') {
                                    // Index-based: récupérer le slot du cuidador
                                    const caregiverSlot = this.selectedCaregiver.availability.weekly[day][caregiverIndex];
                                    slotKey = typeof caregiverSlot === 'string' ? caregiverSlot : this.getSlotKey(caregiverSlot);
                                } else {
                                    // String-based slot key
                                    slotKey = caregiverIndex;
                                }
                                scheduleForBackend[day][`slot_\${i}`] = {
                                    startTime: customTime.start,
                                    endTime: customTime.end,
                                    slot: slotKey
                                };
                            } else {
                                // Pas de temps personnalisé, utiliser les horaires par défaut
                                if (typeof caregiverIndex === 'number') {
                                    // Index-based: récupérer le slot du cuidador
                                    const caregiverSlot = this.selectedCaregiver.availability.weekly[day][caregiverIndex];
                                    if (typeof caregiverSlot === 'object' && caregiverSlot.startTime) {
                                        const slotKey = this.getSlotKey(caregiverSlot);
                                        scheduleForBackend[day][`slot_\${i}`] = {
                                            startTime: caregiverSlot.startTime,
                                            endTime: caregiverSlot.endTime,
                                            slot: slotKey
                                        };
                                    } else {
                                        // String slot from caregiver
                                        const defaultTimes = {
                                            morning: { startTime: '08:00', endTime: '12:00', slot: 'morning' },
                                            afternoon: { startTime: '12:00', endTime: '18:00', slot: 'afternoon' },
                                            evening: { startTime: '18:00', endTime: '22:00', slot: 'evening' },
                                            night: { startTime: '22:00', endTime: '08:00', slot: 'night' }
                                        };
                                        scheduleForBackend[day][`slot_\${i}`] = defaultTimes[caregiverSlot] || { startTime: '08:00', endTime: '12:00', slot: 'morning' };
                                    }
                                } else {
                                    // String-based slot key (old mobile system)
                                    const defaultTimes = {
                                        morning: { startTime: '08:00', endTime: '12:00', slot: 'morning' },
                                        afternoon: { startTime: '12:00', endTime: '18:00', slot: 'afternoon' },
                                        evening: { startTime: '18:00', endTime: '22:00', slot: 'evening' },
                                        night: { startTime: '22:00', endTime: '08:00', slot: 'night' }
                                    };
                                    scheduleForBackend[day][`slot_\${i}`] = defaultTimes[caregiverIndex] || { startTime: '08:00', endTime: '12:00', slot: 'morning' };
                                }
                            }
                        }
                    }
                }

                // Construir mensaje con dirección y notas
                let message = this.meetingData.notes;
                if (this.meetingData.address) {
                    message += `\\n\\nDirección de trabajo: \${this.meetingData.address}, \${this.meetingData.postalCode} \${this.meetingData.city}`;
                }

                const requestData = {
                    caregiverId: this.selectedCaregiver.id,
                    workMode: 'hourly',
                    schedule: { weekly: scheduleForBackend },
                    message: message,
                    startDate: this.meetingData.date || null
                };

                try {
                    const response = await fetch('/api/work-schedule/propose', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(requestData)
                    });

                    // Check if response is HTML (likely a redirect to login page)
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('text/html')) {
                        // Session expired or user not authenticated
                        window.location.href = '/iniciar-sesion';
                        return;
                    }

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('Server error:', errorData);
                        throw new Error(errorData.error || `HTTP error! status: \${response.status}`);
                    }

                    const result = await response.json();
                    this.meetingData = { date: '', timeSlot: '', address: '', postalCode: '', city: '', notes: '' };
                    this.proposedSchedule = { monday: [], tuesday: [], wednesday: [], thursday: [], friday: [], saturday: [], sunday: [] };
                    this.customTimes = {};
                    this.showMeetingForm = false;
                    this.showCaregiverModal = false;
                    this.showConfirmationModal = false;
                    this.acceptedTerms = false;
                    document.body.style.overflow = '';

                    // Mostrar toast de éxito
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: '¡Propuesta enviada con éxito! El cuidador recibirá tu propuesta de trabajo y podrá aceptarla o rechazarla.',
                            type: 'success'
                        }
                    }));
                } catch (error) {
                    console.error('Error submitting meeting request:', error);

                    // Mostrar toast de error
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: {
                            message: `Hubo un error al enviar la propuesta: \${error.message}`,
                            type: 'error'
                        }
                    }));
                } finally {
                    this.submittingMeeting = false;
                }
            },
            addressAutocompleteInstance: null,
            initAddressAutocomplete: async function() {
                // Only initialize once
                if (this.addressAutocompleteInstance) {
                    return;
                }

                try {
                    // Check if Google Maps is loaded
                    if (typeof google === 'undefined' || !google.maps) {
                        console.warn('Google Maps not loaded yet');
                        return;
                    }

                    // Only import Places library if not already loaded
                    if (!google.maps.places || !google.maps.places.Autocomplete) {
                        await google.maps.importLibrary(\"places\");
                    }

                    const addressInput = this.\$refs.addressInput;
                    if (!addressInput) {
                        console.error('Address input not found');
                        return;
                    }

                    this.addressAutocompleteInstance = new google.maps.places.Autocomplete(addressInput, {
                        types: ['address'],
                        componentRestrictions: { country: 'es' },
                        fields: ['address_components', 'formatted_address']
                    });

                    // Listen for place selection
                    this.addressAutocompleteInstance.addListener('place_changed', () => {
                        const place = this.addressAutocompleteInstance.getPlace();

                        if (!place.address_components) {
                            return;
                        }

                        // Extract address components
                        let streetNumber = '';
                        let route = '';
                        let postalCode = '';
                        let city = '';

                        place.address_components.forEach(component => {
                            const types = component.types;

                            if (types.includes('street_number')) {
                                streetNumber = component.long_name;
                            }
                            if (types.includes('route')) {
                                route = component.long_name;
                            }
                            if (types.includes('postal_code')) {
                                postalCode = component.long_name;
                            }
                            if (types.includes('locality')) {
                                city = component.long_name;
                            }
                        });

                        // Update meetingData directly
                        const fullAddress = `\${route} \${streetNumber}`.trim();
                        this.meetingData.address = fullAddress;
                        this.meetingData.postalCode = postalCode;
                        this.meetingData.city = city;
                    });
                } catch (error) {
                    console.error('Error initializing Google Places autocomplete:', error);
                }
            },
            init() {
                this.fetchCaregivers();
                this.\$watch('showCaregiverModal', value => {
                    if (!value) {
                        document.body.style.overflow = '';
                        this.showMeetingForm = false;
                    }
                });
                this.\$watch('showWorkModeSelectionModal', value => {
                    if (!value && !this.showCaregiverModal) {
                        document.body.style.overflow = '';
                    }
                });
                this.\$watch('showMeetingForm', value => {
                    if (value) {
                        document.body.style.overflow = 'hidden';
                        // Pré-remplir la date avec demain (aujourd'hui + 1 jour)
                        // Use \$nextTick to ensure DOM is ready before setting the date
                        this.\$nextTick(() => {
                            if (!this.meetingData.date) {
                                const tomorrow = new Date();
                                tomorrow.setDate(tomorrow.getDate() + 1);
                                // Format the date manually to avoid timezone issues
                                const year = tomorrow.getFullYear();
                                const month = String(tomorrow.getMonth() + 1).padStart(2, '0');
                                const day = String(tomorrow.getDate()).padStart(2, '0');
                                this.meetingData.date = `\${year}-\${month}-\${day}`;
                            }
                        });
                    } else if (!this.showCaregiverModal) {
                        document.body.style.overflow = '';
                    }
                });
                this.\$watch('meetingData.date', (newDate, oldDate) => {
                    if (newDate !== oldDate) {
                        this.meetingData.timeSlot = '';
                    }
                });
                this.\$watch('showConfirmationModal', value => {
                    if (value) {
                        document.body.style.overflow = 'hidden';
                    } else if (!this.showMeetingForm && !this.showCaregiverModal) {
                        document.body.style.overflow = '';
                    }
                });
            }
        }
    }
</script>
{% endblock %}
", "family/dashboard.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/dashboard.html.twig");
    }
}
