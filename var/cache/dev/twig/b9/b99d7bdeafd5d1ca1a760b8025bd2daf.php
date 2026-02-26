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

/* family/base_dashboard.html.twig */
class __TwigTemplate_7637c1bbf5ae3067a5d64bd75eefb500 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/base_dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/base_dashboard.html.twig"));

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
        yield "<div class=\"min-h-screen bg-gray-50\" x-data=\"familyDashboardLayout()\" @keydown.escape=\"mobileMenuOpen = false\">
    <!-- Toast notifications -->
    <div class=\"fixed top-4 right-4 z-50 space-y-2 max-w-[calc(100vw-2rem)] sm:max-w-md\">
        <template x-for=\"(toast, index) in toasts\" :key=\"toast.id\">
            <div x-show=\"toast.show && !toast.removed\"
                 x-transition:enter=\"transition ease-out duration-300\"
                 x-transition:enter-start=\"opacity-0 transform translate-x-full\"
                 x-transition:enter-end=\"opacity-100 transform translate-x-0\"
                 x-transition:leave=\"transition ease-in duration-200\"
                 x-transition:leave-start=\"opacity-100 transform translate-x-0\"
                 x-transition:leave-end=\"opacity-0 transform translate-x-full\"
                 :class=\"{
                    'bg-green-50 border-green-200': toast.type === 'success',
                    'bg-red-50 border-red-200': toast.type === 'error',
                    'bg-blue-50 border-blue-200': toast.type === 'info',
                    'bg-yellow-50 border-yellow-200': toast.type === 'warning'
                 }\"
                 class=\"flex items-start gap-2 sm:gap-3 p-3 sm:p-4 rounded-lg shadow-lg border-2\">
                <span class=\"text-xl sm:text-2xl flex-shrink-0\">
                    <span x-show=\"toast.type === 'success'\">✅</span>
                    <span x-show=\"toast.type === 'error'\">❌</span>
                    <span x-show=\"toast.type === 'info'\">ℹ️</span>
                    <span x-show=\"toast.type === 'warning'\">⚠️</span>
                </span>
                <div class=\"flex-1 min-w-0\">
                    <p class=\"text-sm sm:text-base font-medium break-words\" :class=\"{
                        'text-green-900': toast.type === 'success',
                        'text-red-900': toast.type === 'error',
                        'text-blue-900': toast.type === 'info',
                        'text-yellow-900': toast.type === 'warning'
                    }\" x-text=\"toast.message\"></p>
                </div>
                <button @click=\"hideToast(toast.id)\" class=\"text-gray-400 hover:text-gray-600\">
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <!-- Header -->
    <header class=\"bg-white shadow-sm border-b border-gray-200\">
        <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
            <div class=\"flex justify-between items-center py-3 sm:py-4\">
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <!-- Burger menu button (mobile only) -->
                    <button @click=\"mobileMenuOpen = !mobileMenuOpen\"
                            class=\"lg:hidden p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path x-show=\"!mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"/>
                            <path x-show=\"mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                        </svg>
                    </button>

                    <a href=\"";
        // line 59
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-xl sm:text-2xl font-bold text-primary-600\">QueridoHijo</a>
                    <span class=\"text-gray-300 hidden sm:inline\">|</span>
                    <span class=\"text-sm sm:text-base text-gray-600 hidden sm:inline\">Dashboard Familiar</span>
                </div>
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <span class=\"text-sm sm:text-base text-gray-700 hidden sm:inline\">";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 64, $this->source); })()), "user", [], "any", false, false, false, 64), "firstName", [], "any", false, false, false, 64), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 64, $this->source); })()), "user", [], "any", false, false, false, 64), "lastName", [], "any", false, false, false, 64), "html", null, true);
        yield "</span>
                    <a href=\"";
        // line 65
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\" class=\"text-xs sm:text-sm text-gray-600 hover:text-gray-900\">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile menu overlay -->
    <div x-show=\"mobileMenuOpen\"
         x-transition:enter=\"transition-opacity ease-linear duration-300\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         x-transition:leave=\"transition-opacity ease-linear duration-300\"
         x-transition:leave-start=\"opacity-100\"
         x-transition:leave-end=\"opacity-0\"
         @click=\"mobileMenuOpen = false\"
         class=\"fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden\"
         style=\"display: none;\"></div>

    <!-- Mobile sidebar -->
    <aside x-show=\"mobileMenuOpen\"
           x-transition:enter=\"transition ease-in-out duration-300 transform\"
           x-transition:enter-start=\"-translate-x-full\"
           x-transition:enter-end=\"translate-x-0\"
           x-transition:leave=\"transition ease-in-out duration-300 transform\"
           x-transition:leave-start=\"translate-x-0\"
           x-transition:leave-end=\"-translate-x-full\"
           @click.away=\"mobileMenuOpen = false\"
           class=\"fixed inset-y-0 left-0 w-64 bg-white shadow-xl z-50 lg:hidden overflow-y-auto\"
           style=\"display: none;\">
        <div class=\"p-4 border-b border-gray-200\">
            <div class=\"flex items-center justify-between\">
                <span class=\"text-lg font-bold text-primary-600\">Menú</span>
                <button @click=\"mobileMenuOpen = false\" class=\"p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </button>
            </div>
        </div>
        <nav class=\"py-4\">
            ";
        // line 105
        $context["currentPage"] = ((array_key_exists("currentPage", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 105, $this->source); })()), "")) : (""));
        // line 106
        yield "            <a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 106, $this->source); })()) == "dashboard")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                🔍 Buscar Cuidadores
            </a>
            <a href=\"";
        // line 109
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_schedule");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 109, $this->source); })()) == "schedule")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                ⏰ Mis Horarios
            </a>
            <a href=\"";
        // line 112
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_services");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 112, $this->source); })()) == "services")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                🩺 Mis Servicios
            </a>
            <a href=\"";
        // line 115
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 115, $this->source); })()) == "caregivers")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                👥 Mis Cuidadores
            </a>
            <a href=\"";
        // line 118
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_profile");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 118, $this->source); })()) == "profile")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                👤 Mi Perfil
            </a>
            <a href=\"";
        // line 121
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_identity");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 121, $this->source); })()) == "identity")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                🪪 Documento de Identidad
            </a>
            <a href=\"";
        // line 124
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_messages");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 124, $this->source); })()) == "messages")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                💬 Mensajes
            </a>
            <a href=\"";
        // line 127
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_payments");
        yield "\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 127, $this->source); })()) == "payments")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                💳 Mis Pagos
            </a>
        </nav>
    </aside>

    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8\">
        <div class=\"flex flex-col lg:flex-row gap-4 sm:gap-8\">
            <!-- Desktop Sidebar -->
            <aside class=\"hidden lg:block w-64 flex-shrink-0\">
                <nav class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden sticky top-4\">
                    ";
        // line 138
        $context["currentPage"] = ((array_key_exists("currentPage", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 138, $this->source); })()), "")) : (""));
        // line 139
        yield "                    <a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 139, $this->source); })()) == "dashboard")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        🔍 Buscar Cuidadores
                    </a>
                    <a href=\"";
        // line 142
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_schedule");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 142, $this->source); })()) == "schedule")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        ⏰ Mis Horarios
                    </a>
                    <a href=\"";
        // line 145
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_services");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 145, $this->source); })()) == "services")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        🩺 Mis Servicios
                    </a>
                    <a href=\"";
        // line 148
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 148, $this->source); })()) == "caregivers")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        👥 Mis Cuidadores
                    </a>
                    <a href=\"";
        // line 151
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_profile");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 151, $this->source); })()) == "profile")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        👤 Mi Perfil
                    </a>
                    <a href=\"";
        // line 154
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_identity");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 154, $this->source); })()) == "identity")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        🪪 Documento de Identidad
                    </a>
                    <a href=\"";
        // line 157
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_messages");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 157, $this->source); })()) == "messages")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        💬 Mensajes
                    </a>
                    <a href=\"";
        // line 160
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_payments");
        yield "\" class=\"block px-4 py-3 text-base font-medium border-l-4 ";
        yield ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 160, $this->source); })()) == "payments")) ? ("bg-primary-50 text-primary-700 border-primary-600") : ("text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300"));
        yield "\">
                        💳 Mis Pagos
                    </a>
                </nav>
            </aside>

            <!-- Main content -->
            <main class=\"flex-1 min-w-0\">
                ";
        // line 168
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 169
        yield "            </main>
        </div>
    </div>
</div>

<script>
    function familyDashboardLayout() {
        return {
            toasts: [],
            mobileMenuOpen: false,

            init() {
                // Listen for toast events from child components
                window.addEventListener('show-toast', (event) => {
                    this.showToast(event.detail.message, event.detail.type);
                });

                // Close mobile menu on navigation
                this.\$watch('mobileMenuOpen', (value) => {
                    if (value) {
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                });
            },

            showToast(message, type = 'info') {
                if (!this.toasts) {
                    this.toasts = [];
                }
                const toastId = Date.now();
                const toast = { message, type, show: true, removed: false, id: toastId };
                this.toasts.push(toast);

                setTimeout(() => {
                    // Find and update the toast by recreating the array to trigger reactivity
                    const toastIndex = this.toasts.findIndex(t => t.id === toastId);
                    if (toastIndex > -1) {
                        // Create a new array with the updated toast to trigger Alpine reactivity
                        this.toasts = this.toasts.map(t =>
                            t.id === toastId ? { ...t, show: false } : t
                        );

                        // Mark as removed after transition completes
                        setTimeout(() => {
                            const toastIndex2 = this.toasts.findIndex(t => t.id === toastId);
                            if (toastIndex2 > -1) {
                                this.toasts = this.toasts.map(t =>
                                    t.id === toastId ? { ...t, removed: true } : t
                                );
                            }

                            // Cleanup old toasts periodically
                            if (this.toasts.length > 20) {
                                this.toasts = this.toasts.filter(t => !t.removed).slice(-10);
                            }
                        }, 500);
                    }
                }, 3000);
            },

            hideToast(toastId) {
                // Hide toast immediately when clicking the close button
                this.toasts = this.toasts.map(t =>
                    t.id === toastId ? { ...t, show: false, removed: true } : t
                );
            }
        }
    }
</script>

";
        // line 241
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 168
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

    // line 241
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

        // line 242
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script>
        (g=>{var h,a,k,p=\"The Google Maps JavaScript API\",c=\"google\",l=\"importLibrary\",q=\"__ib__\",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement(\"script\"));e.set(\"libraries\",[...r]+\"\");for(k in g)e.set(k.replace(/[A-Z]/g,t=>\"_\"+t[0].toLowerCase()),g[k]);e.set(\"callback\",c+\".maps.\"+q);a.src=`https://maps.\${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+\" could not load.\"));a.nonce=m.querySelector(\"script[nonce]\")?.nonce||\"\";m.head.append(a)}));d[l]?console.warn(p+\" only loads once. Ignoring:\",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})({
            key: \"";
        // line 245
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["google_places_api_key"]) || array_key_exists("google_places_api_key", $context) ? $context["google_places_api_key"] : (function () { throw new RuntimeError('Variable "google_places_api_key" does not exist.', 245, $this->source); })()), "html", null, true);
        yield "\",
            v: \"weekly\",
            language: \"es\"
        });
    </script>
    ";
        // line 250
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
        return "family/base_dashboard.html.twig";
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
        return array (  477 => 250,  469 => 245,  462 => 242,  449 => 241,  427 => 168,  416 => 241,  342 => 169,  340 => 168,  327 => 160,  319 => 157,  311 => 154,  303 => 151,  295 => 148,  287 => 145,  279 => 142,  270 => 139,  268 => 138,  252 => 127,  244 => 124,  236 => 121,  228 => 118,  220 => 115,  212 => 112,  204 => 109,  195 => 106,  193 => 105,  150 => 65,  144 => 64,  136 => 59,  79 => 4,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
<div class=\"min-h-screen bg-gray-50\" x-data=\"familyDashboardLayout()\" @keydown.escape=\"mobileMenuOpen = false\">
    <!-- Toast notifications -->
    <div class=\"fixed top-4 right-4 z-50 space-y-2 max-w-[calc(100vw-2rem)] sm:max-w-md\">
        <template x-for=\"(toast, index) in toasts\" :key=\"toast.id\">
            <div x-show=\"toast.show && !toast.removed\"
                 x-transition:enter=\"transition ease-out duration-300\"
                 x-transition:enter-start=\"opacity-0 transform translate-x-full\"
                 x-transition:enter-end=\"opacity-100 transform translate-x-0\"
                 x-transition:leave=\"transition ease-in duration-200\"
                 x-transition:leave-start=\"opacity-100 transform translate-x-0\"
                 x-transition:leave-end=\"opacity-0 transform translate-x-full\"
                 :class=\"{
                    'bg-green-50 border-green-200': toast.type === 'success',
                    'bg-red-50 border-red-200': toast.type === 'error',
                    'bg-blue-50 border-blue-200': toast.type === 'info',
                    'bg-yellow-50 border-yellow-200': toast.type === 'warning'
                 }\"
                 class=\"flex items-start gap-2 sm:gap-3 p-3 sm:p-4 rounded-lg shadow-lg border-2\">
                <span class=\"text-xl sm:text-2xl flex-shrink-0\">
                    <span x-show=\"toast.type === 'success'\">✅</span>
                    <span x-show=\"toast.type === 'error'\">❌</span>
                    <span x-show=\"toast.type === 'info'\">ℹ️</span>
                    <span x-show=\"toast.type === 'warning'\">⚠️</span>
                </span>
                <div class=\"flex-1 min-w-0\">
                    <p class=\"text-sm sm:text-base font-medium break-words\" :class=\"{
                        'text-green-900': toast.type === 'success',
                        'text-red-900': toast.type === 'error',
                        'text-blue-900': toast.type === 'info',
                        'text-yellow-900': toast.type === 'warning'
                    }\" x-text=\"toast.message\"></p>
                </div>
                <button @click=\"hideToast(toast.id)\" class=\"text-gray-400 hover:text-gray-600\">
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <!-- Header -->
    <header class=\"bg-white shadow-sm border-b border-gray-200\">
        <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
            <div class=\"flex justify-between items-center py-3 sm:py-4\">
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <!-- Burger menu button (mobile only) -->
                    <button @click=\"mobileMenuOpen = !mobileMenuOpen\"
                            class=\"lg:hidden p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors\">
                        <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path x-show=\"!mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"/>
                            <path x-show=\"mobileMenuOpen\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                        </svg>
                    </button>

                    <a href=\"{{ path('app_home') }}\" class=\"text-xl sm:text-2xl font-bold text-primary-600\">QueridoHijo</a>
                    <span class=\"text-gray-300 hidden sm:inline\">|</span>
                    <span class=\"text-sm sm:text-base text-gray-600 hidden sm:inline\">Dashboard Familiar</span>
                </div>
                <div class=\"flex items-center space-x-2 sm:space-x-4\">
                    <span class=\"text-sm sm:text-base text-gray-700 hidden sm:inline\">{{ app.user.firstName }} {{ app.user.lastName }}</span>
                    <a href=\"{{ path('app_logout') }}\" class=\"text-xs sm:text-sm text-gray-600 hover:text-gray-900\">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile menu overlay -->
    <div x-show=\"mobileMenuOpen\"
         x-transition:enter=\"transition-opacity ease-linear duration-300\"
         x-transition:enter-start=\"opacity-0\"
         x-transition:enter-end=\"opacity-100\"
         x-transition:leave=\"transition-opacity ease-linear duration-300\"
         x-transition:leave-start=\"opacity-100\"
         x-transition:leave-end=\"opacity-0\"
         @click=\"mobileMenuOpen = false\"
         class=\"fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden\"
         style=\"display: none;\"></div>

    <!-- Mobile sidebar -->
    <aside x-show=\"mobileMenuOpen\"
           x-transition:enter=\"transition ease-in-out duration-300 transform\"
           x-transition:enter-start=\"-translate-x-full\"
           x-transition:enter-end=\"translate-x-0\"
           x-transition:leave=\"transition ease-in-out duration-300 transform\"
           x-transition:leave-start=\"translate-x-0\"
           x-transition:leave-end=\"-translate-x-full\"
           @click.away=\"mobileMenuOpen = false\"
           class=\"fixed inset-y-0 left-0 w-64 bg-white shadow-xl z-50 lg:hidden overflow-y-auto\"
           style=\"display: none;\">
        <div class=\"p-4 border-b border-gray-200\">
            <div class=\"flex items-center justify-between\">
                <span class=\"text-lg font-bold text-primary-600\">Menú</span>
                <button @click=\"mobileMenuOpen = false\" class=\"p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/>
                    </svg>
                </button>
            </div>
        </div>
        <nav class=\"py-4\">
            {% set currentPage = currentPage|default('') %}
            <a href=\"{{ path('app_family_dashboard') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'dashboard' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                🔍 Buscar Cuidadores
            </a>
            <a href=\"{{ path('app_family_schedule') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'schedule' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                ⏰ Mis Horarios
            </a>
            <a href=\"{{ path('app_family_services') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'services' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                🩺 Mis Servicios
            </a>
            <a href=\"{{ path('app_family_caregivers') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'caregivers' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                👥 Mis Cuidadores
            </a>
            <a href=\"{{ path('app_family_profile') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'profile' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                👤 Mi Perfil
            </a>
            <a href=\"{{ path('app_family_identity') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'identity' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                🪪 Documento de Identidad
            </a>
            <a href=\"{{ path('app_family_messages') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'messages' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                💬 Mensajes
            </a>
            <a href=\"{{ path('app_family_payments') }}\" @click=\"mobileMenuOpen = false\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'payments' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                💳 Mis Pagos
            </a>
        </nav>
    </aside>

    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8\">
        <div class=\"flex flex-col lg:flex-row gap-4 sm:gap-8\">
            <!-- Desktop Sidebar -->
            <aside class=\"hidden lg:block w-64 flex-shrink-0\">
                <nav class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden sticky top-4\">
                    {% set currentPage = currentPage|default('') %}
                    <a href=\"{{ path('app_family_dashboard') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'dashboard' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        🔍 Buscar Cuidadores
                    </a>
                    <a href=\"{{ path('app_family_schedule') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'schedule' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        ⏰ Mis Horarios
                    </a>
                    <a href=\"{{ path('app_family_services') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'services' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        🩺 Mis Servicios
                    </a>
                    <a href=\"{{ path('app_family_caregivers') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'caregivers' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        👥 Mis Cuidadores
                    </a>
                    <a href=\"{{ path('app_family_profile') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'profile' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        👤 Mi Perfil
                    </a>
                    <a href=\"{{ path('app_family_identity') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'identity' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        🪪 Documento de Identidad
                    </a>
                    <a href=\"{{ path('app_family_messages') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'messages' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        💬 Mensajes
                    </a>
                    <a href=\"{{ path('app_family_payments') }}\" class=\"block px-4 py-3 text-base font-medium border-l-4 {{ currentPage == 'payments' ? 'bg-primary-50 text-primary-700 border-primary-600' : 'text-gray-700 hover:bg-gray-50 border-transparent hover:border-gray-300' }}\">
                        💳 Mis Pagos
                    </a>
                </nav>
            </aside>

            <!-- Main content -->
            <main class=\"flex-1 min-w-0\">
                {% block content %}{% endblock %}
            </main>
        </div>
    </div>
</div>

<script>
    function familyDashboardLayout() {
        return {
            toasts: [],
            mobileMenuOpen: false,

            init() {
                // Listen for toast events from child components
                window.addEventListener('show-toast', (event) => {
                    this.showToast(event.detail.message, event.detail.type);
                });

                // Close mobile menu on navigation
                this.\$watch('mobileMenuOpen', (value) => {
                    if (value) {
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                });
            },

            showToast(message, type = 'info') {
                if (!this.toasts) {
                    this.toasts = [];
                }
                const toastId = Date.now();
                const toast = { message, type, show: true, removed: false, id: toastId };
                this.toasts.push(toast);

                setTimeout(() => {
                    // Find and update the toast by recreating the array to trigger reactivity
                    const toastIndex = this.toasts.findIndex(t => t.id === toastId);
                    if (toastIndex > -1) {
                        // Create a new array with the updated toast to trigger Alpine reactivity
                        this.toasts = this.toasts.map(t =>
                            t.id === toastId ? { ...t, show: false } : t
                        );

                        // Mark as removed after transition completes
                        setTimeout(() => {
                            const toastIndex2 = this.toasts.findIndex(t => t.id === toastId);
                            if (toastIndex2 > -1) {
                                this.toasts = this.toasts.map(t =>
                                    t.id === toastId ? { ...t, removed: true } : t
                                );
                            }

                            // Cleanup old toasts periodically
                            if (this.toasts.length > 20) {
                                this.toasts = this.toasts.filter(t => !t.removed).slice(-10);
                            }
                        }, 500);
                    }
                }, 3000);
            },

            hideToast(toastId) {
                // Hide toast immediately when clicking the close button
                this.toasts = this.toasts.map(t =>
                    t.id === toastId ? { ...t, show: false, removed: true } : t
                );
            }
        }
    }
</script>

{% block javascripts %}
    {{ parent() }}
    <script>
        (g=>{var h,a,k,p=\"The Google Maps JavaScript API\",c=\"google\",l=\"importLibrary\",q=\"__ib__\",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement(\"script\"));e.set(\"libraries\",[...r]+\"\");for(k in g)e.set(k.replace(/[A-Z]/g,t=>\"_\"+t[0].toLowerCase()),g[k]);e.set(\"callback\",c+\".maps.\"+q);a.src=`https://maps.\${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+\" could not load.\"));a.nonce=m.querySelector(\"script[nonce]\")?.nonce||\"\";m.head.append(a)}));d[l]?console.warn(p+\" only loads once. Ignoring:\",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})({
            key: \"{{ google_places_api_key }}\",
            v: \"weekly\",
            language: \"es\"
        });
    </script>
    {% block page_scripts %}{% endblock %}
{% endblock %}
{% endblock %}
", "family/base_dashboard.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/base_dashboard.html.twig");
    }
}
