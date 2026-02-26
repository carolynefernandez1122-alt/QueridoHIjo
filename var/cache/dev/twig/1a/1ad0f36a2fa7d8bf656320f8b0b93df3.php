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

/* caregiver/base_dashboard.html.twig */
class __TwigTemplate_a6023895f1466ce083dc6f395efa3b7e extends Template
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
            'body' => [$this, 'block_body'],
            'content' => [$this, 'block_content'],
            'modals' => [$this, 'block_modals'],
            'javascripts' => [$this, 'block_javascripts'],
            'page_scripts' => [$this, 'block_page_scripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/base_dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/base_dashboard.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"min-h-screen bg-gray-50\" x-data=\"caregiverDashboard()\">
    <!-- Toast notifications -->
    <div class=\"fixed top-4 right-4 z-50 space-y-2\" style=\"max-width: 400px;\">
        <template x-for=\"(toast, index) in toasts\" :key=\"toast && toast.id ? toast.id : index\">
            <div x-show=\"toast && toast.show\"
                 x-transition:enter=\"transition ease-out duration-300\"
                 x-transition:enter-start=\"opacity-0 transform translate-x-full\"
                 x-transition:enter-end=\"opacity-100 transform translate-x-0\"
                 x-transition:leave=\"transition ease-in duration-200\"
                 x-transition:leave-start=\"opacity-100 transform translate-x-0\"
                 x-transition:leave-end=\"opacity-0 transform translate-x-full\"
                 :class=\"{
                    'bg-green-50 border-green-200': toast && toast.type === 'success',
                    'bg-red-50 border-red-200': toast && toast.type === 'error',
                    'bg-blue-50 border-blue-200': toast && toast.type === 'info',
                    'bg-yellow-50 border-yellow-200': toast && toast.type === 'warning'
                 }\"
                 class=\"flex items-start gap-3 p-4 rounded-lg shadow-lg border-2\">
                <span class=\"text-2xl flex-shrink-0\">
                    <template x-if=\"toast && toast.type === 'success'\">✅</template>
                    <template x-if=\"toast && toast.type === 'error'\">❌</template>
                    <template x-if=\"toast && toast.type === 'info'\">ℹ️</template>
                    <template x-if=\"toast && toast.type === 'warning'\">⚠️</template>
                </span>
                <div class=\"flex-1\">
                    <p class=\"font-medium\" :class=\"{
                        'text-green-900': toast && toast.type === 'success',
                        'text-red-900': toast && toast.type === 'error',
                        'text-blue-900': toast && toast.type === 'info',
                        'text-yellow-900': toast && toast.type === 'warning'
                    }\" x-text=\"toast && toast.message ? toast.message : ''\"></p>
                </div>
                <button @click=\"if (toast) toast.show = false\" class=\"text-gray-400 hover:text-gray-600\">
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <!-- Modal de confirmación para eliminar certificación -->
    <div x-show=\"showDeleteCertModal\"
         x-cloak
         @click.self=\"showDeleteCertModal = false\"
         @keydown.escape.window=\"showDeleteCertModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">🗑️ Eliminar Certificación</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Estás seguro de que quieres eliminar esta certificación?</p>
                <p class=\"text-sm text-gray-600 bg-red-50 border border-red-200 rounded p-3\">
                    <strong x-text=\"certToDelete\"></strong> será eliminada permanentemente.
                </p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showDeleteCertModal = false\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmDeleteCertification()\"
                        class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                    🗑️ Sí, eliminar
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu overlay -->
    <div x-show=\"mobileMenuOpen\"
         x-cloak
         @click=\"mobileMenuOpen = false\"
         class=\"fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden\"
         x-transition:enter=\"transition-opacity ease-linear duration-300\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         x-transition:leave=\"transition-opacity ease-linear duration-300\"
         x-transition:leave-start=\"opacity-100\"
         x-transition:leave-end=\"opacity-0\"></div>

    <!-- Mobile sidebar -->
    <div x-show=\"mobileMenuOpen\"
         x-cloak
         class=\"fixed inset-y-0 left-0 flex flex-col w-80 max-w-xs bg-white z-50 lg:hidden\"
         x-transition:enter=\"transition ease-in-out duration-300 transform\"
         x-transition:enter-start=\"-translate-x-full\"
         x-transition:enter-end=\"translate-x-0\"
         x-transition:leave=\"transition ease-in-out duration-300 transform\"
         x-transition:leave-start=\"translate-x-0\"
         x-transition:leave-end=\"-translate-x-full\">

        <!-- Mobile menu header -->
        <div class=\"flex items-center justify-between px-4 py-4 border-b border-gray-200\">
            <span class=\"text-lg font-semibold text-gray-900\">Menú</span>
            <button @click=\"mobileMenuOpen = false\" class=\"p-2 rounded-lg hover:bg-gray-100\">
                <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile navigation -->
        <nav class=\"flex-1 overflow-y-auto py-2\">
            <a href=\"";
        // line 110
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 112
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 112, $this->source); })()) == "dashboard")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">📊</span> Dashboard
            </a>
            <a href=\"";
        // line 115
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 117
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 117, $this->source); })()) == "profile")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">👤</span> Mi perfil
            </a>
            <a href=\"";
        // line 120
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_availability");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 122
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 122, $this->source); })()) == "availability")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">🕐</span> Mi disponibilidad
            </a>
            <a href=\"";
        // line 125
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_bookings");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 127
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 127, $this->source); })()) == "bookings")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">📋</span> Mis reservas
            </a>
            <a href=\"";
        // line 130
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_messages");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 132
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 132, $this->source); })()) == "messages")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">💬</span> Mensajes
            </a>
            <a href=\"";
        // line 135
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_families");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 137
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 137, $this->source); })()) == "families")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">👥</span> Mis Familias
            </a>
            <a href=\"";
        // line 140
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_certifications");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 142
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 142, $this->source); })()) == "certifications")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">📄</span> Certificaciones
            </a>
            <a href=\"";
        // line 145
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_insurance");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 147
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 147, $this->source); })()) == "insurance")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">🛡️</span> Mi Seguro
            </a>
            <a href=\"";
        // line 150
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_identity");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 152
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 152, $this->source); })()) == "identity")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">🪪</span> Identidad
            </a>
            <a href=\"";
        // line 155
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_payments");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 157
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 157, $this->source); })()) == "payments")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">💰</span> Mis Pagos
            </a>
            <a href=\"";
        // line 160
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_settings");
        yield "\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 ";
        // line 162
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 162, $this->source); })()) == "settings")) ? ("bg-primary-50 text-primary-700") : ("text-gray-700 hover:bg-gray-50"));
        yield "\">
                <span class=\"mr-3 text-xl\">⚙️</span> Ajustes
            </a>
        </nav>

        <!-- Mobile menu footer with user info -->
        <div class=\"p-4 border-t border-gray-200 bg-gray-50\">
            <div class=\"flex items-center mb-3\">
                <div class=\"flex-shrink-0 w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center\">
                    <span class=\"text-primary-700 font-semibold\">";
        // line 171
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 171, $this->source); })()), "firstName", [], "any", false, false, false, 171)), "html", null, true);
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 171, $this->source); })()), "lastName", [], "any", false, false, false, 171)), "html", null, true);
        yield "</span>
                </div>
                <div class=\"ml-3\">
                    <div class=\"text-sm font-medium text-gray-900\">";
        // line 174
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 174, $this->source); })()), "firstName", [], "any", false, false, false, 174), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 174, $this->source); })()), "lastName", [], "any", false, false, false, 174), "html", null, true);
        yield "</div>
                    <div class=\"text-xs text-gray-500\">Cuidador</div>
                </div>
            </div>
            <a href=\"";
        // line 178
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\"
               class=\"block w-full text-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium\">
                Cerrar sesión
            </a>
        </div>
    </div>

    <!-- Header -->
    <header class=\"bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30\">
        <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
            <div class=\"flex justify-between items-center py-3 sm:py-4\">
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <!-- Burger menu button (mobile only) -->
                    <button @click=\"mobileMenuOpen = !mobileMenuOpen\"
                            class=\"lg:hidden p-2 rounded-lg hover:bg-gray-100 -ml-2\">
                        <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path x-show=\"!mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"></path>
                            <path x-show=\"mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                        </svg>
                    </button>

                    <a href=\"";
        // line 199
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-xl sm:text-2xl font-bold text-primary-600\">QueridoHijo</a>
                    <span class=\"text-gray-300 hidden sm:inline\">|</span>
                    <span class=\"text-sm sm:text-base text-gray-600 hidden sm:inline\">Dashboard Cuidador</span>
                </div>
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <span class=\"text-sm sm:text-base text-gray-700 hidden md:inline\">";
        // line 204
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 204, $this->source); })()), "firstName", [], "any", false, false, false, 204), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 204, $this->source); })()), "lastName", [], "any", false, false, false, 204), "html", null, true);
        yield "</span>
                    <a href=\"";
        // line 205
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\" class=\"text-xs sm:text-sm text-gray-600 hover:text-gray-900\">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </header>

    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8\">
        <div class=\"lg:grid lg:grid-cols-12 lg:gap-8\">
            <!-- Desktop Sidebar -->
            <aside class=\"hidden lg:block lg:col-span-3 xl:col-span-2\">
                <div class=\"sticky top-24\">
                    <nav class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
                        <a href=\"";
        // line 217
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 217, $this->source); })()) == "dashboard")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            📊 Dashboard
                        </a>
                        <a href=\"";
        // line 220
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_profile");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 220, $this->source); })()) == "profile")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            👤 Mi perfil
                        </a>
                        <a href=\"";
        // line 223
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_availability");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 223, $this->source); })()) == "availability")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            🕐 Mi disponibilidad
                        </a>
                        <a href=\"";
        // line 226
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_bookings");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 226, $this->source); })()) == "bookings")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            📋 Mis reservas
                        </a>
                        <a href=\"";
        // line 229
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_messages");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 229, $this->source); })()) == "messages")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            💬 Mensajes
                        </a>
                        <a href=\"";
        // line 232
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_families");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 232, $this->source); })()) == "families")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            👥 Mis Familias
                        </a>
                        <a href=\"";
        // line 235
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_certifications");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 235, $this->source); })()) == "certifications")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            📄 Certificaciones
                        </a>
                        <a href=\"";
        // line 238
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_insurance");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 238, $this->source); })()) == "insurance")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            🛡️ Mi Seguro
                        </a>
                        <a href=\"";
        // line 241
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_identity");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 241, $this->source); })()) == "identity")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            🪪 Identidad
                        </a>
                        <a href=\"";
        // line 244
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_payments");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 244, $this->source); })()) == "payments")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            💰 Mis Pagos
                        </a>
                        <a href=\"";
        // line 247
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_settings");
        yield "\" class=\"block px-4 py-3 font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 247, $this->source); })()) == "settings")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                            ⚙️ Ajustes
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main content -->
            <main class=\"lg:col-span-9 xl:col-span-10 mt-4 lg:mt-0\">
                ";
        // line 256
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 257
        yield "            </main>
        </div>
    </div>

    ";
        // line 261
        yield from $this->unwrap()->yieldBlock('modals', $context, $blocks);
        // line 264
        yield "</div>

";
        // line 266
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 256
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 261
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_modals(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "modals"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "modals"));

        // line 262
        yield "        ";
        yield from $this->load("caregiver/_partials/modals.html.twig", 262)->unwrap()->yield($context);
        // line 263
        yield "    ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 266
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 267
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    ";
        // line 268
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 268)->unwrap()->yield($context);
        // line 269
        yield "    ";
        yield from $this->unwrap()->yieldBlock('page_scripts', $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/base_dashboard.html.twig";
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
        return array (  572 => 269,  570 => 268,  565 => 267,  552 => 266,  541 => 263,  538 => 262,  525 => 261,  503 => 256,  492 => 266,  488 => 264,  486 => 261,  480 => 257,  478 => 256,  464 => 247,  456 => 244,  448 => 241,  440 => 238,  432 => 235,  424 => 232,  416 => 229,  408 => 226,  400 => 223,  392 => 220,  384 => 217,  369 => 205,  363 => 204,  355 => 199,  331 => 178,  322 => 174,  315 => 171,  303 => 162,  298 => 160,  292 => 157,  287 => 155,  281 => 152,  276 => 150,  270 => 147,  265 => 145,  259 => 142,  254 => 140,  248 => 137,  243 => 135,  237 => 132,  232 => 130,  226 => 127,  221 => 125,  215 => 122,  210 => 120,  204 => 117,  199 => 115,  193 => 112,  188 => 110,  80 => 4,  67 => 3,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
<div class=\"min-h-screen bg-gray-50\" x-data=\"caregiverDashboard()\">
    <!-- Toast notifications -->
    <div class=\"fixed top-4 right-4 z-50 space-y-2\" style=\"max-width: 400px;\">
        <template x-for=\"(toast, index) in toasts\" :key=\"toast && toast.id ? toast.id : index\">
            <div x-show=\"toast && toast.show\"
                 x-transition:enter=\"transition ease-out duration-300\"
                 x-transition:enter-start=\"opacity-0 transform translate-x-full\"
                 x-transition:enter-end=\"opacity-100 transform translate-x-0\"
                 x-transition:leave=\"transition ease-in duration-200\"
                 x-transition:leave-start=\"opacity-100 transform translate-x-0\"
                 x-transition:leave-end=\"opacity-0 transform translate-x-full\"
                 :class=\"{
                    'bg-green-50 border-green-200': toast && toast.type === 'success',
                    'bg-red-50 border-red-200': toast && toast.type === 'error',
                    'bg-blue-50 border-blue-200': toast && toast.type === 'info',
                    'bg-yellow-50 border-yellow-200': toast && toast.type === 'warning'
                 }\"
                 class=\"flex items-start gap-3 p-4 rounded-lg shadow-lg border-2\">
                <span class=\"text-2xl flex-shrink-0\">
                    <template x-if=\"toast && toast.type === 'success'\">✅</template>
                    <template x-if=\"toast && toast.type === 'error'\">❌</template>
                    <template x-if=\"toast && toast.type === 'info'\">ℹ️</template>
                    <template x-if=\"toast && toast.type === 'warning'\">⚠️</template>
                </span>
                <div class=\"flex-1\">
                    <p class=\"font-medium\" :class=\"{
                        'text-green-900': toast && toast.type === 'success',
                        'text-red-900': toast && toast.type === 'error',
                        'text-blue-900': toast && toast.type === 'info',
                        'text-yellow-900': toast && toast.type === 'warning'
                    }\" x-text=\"toast && toast.message ? toast.message : ''\"></p>
                </div>
                <button @click=\"if (toast) toast.show = false\" class=\"text-gray-400 hover:text-gray-600\">
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <!-- Modal de confirmación para eliminar certificación -->
    <div x-show=\"showDeleteCertModal\"
         x-cloak
         @click.self=\"showDeleteCertModal = false\"
         @keydown.escape.window=\"showDeleteCertModal = false\"
         style=\"background-color: rgba(0, 0, 0, 0.5);\"
         class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
            <div class=\"bg-red-600 text-white px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-bold\">🗑️ Eliminar Certificación</h3>
            </div>
            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">¿Estás seguro de que quieres eliminar esta certificación?</p>
                <p class=\"text-sm text-gray-600 bg-red-50 border border-red-200 rounded p-3\">
                    <strong x-text=\"certToDelete\"></strong> será eliminada permanentemente.
                </p>
            </div>
            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
                <button @click=\"showDeleteCertModal = false\"
                        class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"confirmDeleteCertification()\"
                        class=\"px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700\">
                    🗑️ Sí, eliminar
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu overlay -->
    <div x-show=\"mobileMenuOpen\"
         x-cloak
         @click=\"mobileMenuOpen = false\"
         class=\"fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden\"
         x-transition:enter=\"transition-opacity ease-linear duration-300\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         x-transition:leave=\"transition-opacity ease-linear duration-300\"
         x-transition:leave-start=\"opacity-100\"
         x-transition:leave-end=\"opacity-0\"></div>

    <!-- Mobile sidebar -->
    <div x-show=\"mobileMenuOpen\"
         x-cloak
         class=\"fixed inset-y-0 left-0 flex flex-col w-80 max-w-xs bg-white z-50 lg:hidden\"
         x-transition:enter=\"transition ease-in-out duration-300 transform\"
         x-transition:enter-start=\"-translate-x-full\"
         x-transition:enter-end=\"translate-x-0\"
         x-transition:leave=\"transition ease-in-out duration-300 transform\"
         x-transition:leave-start=\"translate-x-0\"
         x-transition:leave-end=\"-translate-x-full\">

        <!-- Mobile menu header -->
        <div class=\"flex items-center justify-between px-4 py-4 border-b border-gray-200\">
            <span class=\"text-lg font-semibold text-gray-900\">Menú</span>
            <button @click=\"mobileMenuOpen = false\" class=\"p-2 rounded-lg hover:bg-gray-100\">
                <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile navigation -->
        <nav class=\"flex-1 overflow-y-auto py-2\">
            <a href=\"{{ path('app_caregiver_dashboard') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'dashboard' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">📊</span> Dashboard
            </a>
            <a href=\"{{ path('app_caregiver_profile') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'profile' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">👤</span> Mi perfil
            </a>
            <a href=\"{{ path('app_caregiver_availability') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'availability' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">🕐</span> Mi disponibilidad
            </a>
            <a href=\"{{ path('app_caregiver_bookings') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'bookings' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">📋</span> Mis reservas
            </a>
            <a href=\"{{ path('app_caregiver_messages') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'messages' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">💬</span> Mensajes
            </a>
            <a href=\"{{ path('app_caregiver_families') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'families' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">👥</span> Mis Familias
            </a>
            <a href=\"{{ path('app_caregiver_certifications') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'certifications' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">📄</span> Certificaciones
            </a>
            <a href=\"{{ path('app_caregiver_insurance') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'insurance' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">🛡️</span> Mi Seguro
            </a>
            <a href=\"{{ path('app_caregiver_identity') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'identity' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">🪪</span> Identidad
            </a>
            <a href=\"{{ path('app_caregiver_payments') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'payments' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">💰</span> Mis Pagos
            </a>
            <a href=\"{{ path('app_caregiver_settings') }}\"
               @click=\"mobileMenuOpen = false\"
               class=\"flex items-center px-4 py-3 {{ currentPage == 'settings' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-50' }}\">
                <span class=\"mr-3 text-xl\">⚙️</span> Ajustes
            </a>
        </nav>

        <!-- Mobile menu footer with user info -->
        <div class=\"p-4 border-t border-gray-200 bg-gray-50\">
            <div class=\"flex items-center mb-3\">
                <div class=\"flex-shrink-0 w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center\">
                    <span class=\"text-primary-700 font-semibold\">{{ caregiver.firstName|first }}{{ caregiver.lastName|first }}</span>
                </div>
                <div class=\"ml-3\">
                    <div class=\"text-sm font-medium text-gray-900\">{{ caregiver.firstName }} {{ caregiver.lastName }}</div>
                    <div class=\"text-xs text-gray-500\">Cuidador</div>
                </div>
            </div>
            <a href=\"{{ path('app_logout') }}\"
               class=\"block w-full text-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium\">
                Cerrar sesión
            </a>
        </div>
    </div>

    <!-- Header -->
    <header class=\"bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30\">
        <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
            <div class=\"flex justify-between items-center py-3 sm:py-4\">
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <!-- Burger menu button (mobile only) -->
                    <button @click=\"mobileMenuOpen = !mobileMenuOpen\"
                            class=\"lg:hidden p-2 rounded-lg hover:bg-gray-100 -ml-2\">
                        <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path x-show=\"!mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"></path>
                            <path x-show=\"mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                        </svg>
                    </button>

                    <a href=\"{{ path('app_home') }}\" class=\"text-xl sm:text-2xl font-bold text-primary-600\">QueridoHijo</a>
                    <span class=\"text-gray-300 hidden sm:inline\">|</span>
                    <span class=\"text-sm sm:text-base text-gray-600 hidden sm:inline\">Dashboard Cuidador</span>
                </div>
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <span class=\"text-sm sm:text-base text-gray-700 hidden md:inline\">{{ caregiver.firstName }} {{ caregiver.lastName }}</span>
                    <a href=\"{{ path('app_logout') }}\" class=\"text-xs sm:text-sm text-gray-600 hover:text-gray-900\">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </header>

    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8\">
        <div class=\"lg:grid lg:grid-cols-12 lg:gap-8\">
            <!-- Desktop Sidebar -->
            <aside class=\"hidden lg:block lg:col-span-3 xl:col-span-2\">
                <div class=\"sticky top-24\">
                    <nav class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
                        <a href=\"{{ path('app_caregiver_dashboard') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'dashboard' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            📊 Dashboard
                        </a>
                        <a href=\"{{ path('app_caregiver_profile') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'profile' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            👤 Mi perfil
                        </a>
                        <a href=\"{{ path('app_caregiver_availability') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'availability' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            🕐 Mi disponibilidad
                        </a>
                        <a href=\"{{ path('app_caregiver_bookings') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'bookings' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            📋 Mis reservas
                        </a>
                        <a href=\"{{ path('app_caregiver_messages') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'messages' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            💬 Mensajes
                        </a>
                        <a href=\"{{ path('app_caregiver_families') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'families' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            👥 Mis Familias
                        </a>
                        <a href=\"{{ path('app_caregiver_certifications') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'certifications' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            📄 Certificaciones
                        </a>
                        <a href=\"{{ path('app_caregiver_insurance') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'insurance' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            🛡️ Mi Seguro
                        </a>
                        <a href=\"{{ path('app_caregiver_identity') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'identity' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            🪪 Identidad
                        </a>
                        <a href=\"{{ path('app_caregiver_payments') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'payments' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            💰 Mis Pagos
                        </a>
                        <a href=\"{{ path('app_caregiver_settings') }}\" class=\"block px-4 py-3 font-medium border-l-4 {{ currentPage == 'settings' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                            ⚙️ Ajustes
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main content -->
            <main class=\"lg:col-span-9 xl:col-span-10 mt-4 lg:mt-0\">
                {% block content %}{% endblock %}
            </main>
        </div>
    </div>

    {% block modals %}
        {% include 'caregiver/_partials/modals.html.twig' %}
    {% endblock %}
</div>

{% block javascripts %}
    {{ parent() }}
    {% include 'caregiver/_partials/dashboard_script.js.twig' %}
    {% block page_scripts %}{% endblock %}
{% endblock %}
{% endblock %}
", "caregiver/base_dashboard.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/base_dashboard.html.twig");
    }
}
