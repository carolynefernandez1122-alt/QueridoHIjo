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

/* admin/base_admin.html.twig */
class __TwigTemplate_c26ab2c742f5ff212d30cfca0aa4009c extends Template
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
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'breadcrumb' => [$this, 'block_breadcrumb'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base_admin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base_admin.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield " - QueridoHijo</title>

    <link rel=\"stylesheet\" href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/app.css"), "html", null, true);
        yield "\">
    ";
        // line 9
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 10
        yield "</head>
<body class=\"bg-gray-100\" x-data=\"{ sidebarOpen: true }\">
    <div class=\"flex h-screen overflow-hidden\">
        <!-- Sidebar -->
        <aside
            class=\"bg-gradient-to-b from-orange-800 to-orange-900 text-white w-64 flex-shrink-0 transition-all duration-300\"
            :class=\"{ '-ml-64': !sidebarOpen }\"
        >
            <!-- Logo -->
            <div class=\"px-6 py-6 border-b border-orange-700\">
                <h1 class=\"text-xl font-bold text-orange-100\">🔐 Admin</h1>
                <p class=\"text-sm text-orange-300 mt-1\">QueridoHijo</p>
            </div>

            <!-- Navigation -->
            <nav class=\"px-4 py-6 space-y-1\">
                <!-- Dashboard -->
                <a
                    href=\"";
        // line 28
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 29
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 29, $this->source); })()), "request", [], "any", false, false, false, 29), "attributes", [], "any", false, false, false, 29), "get", ["_route"], "method", false, false, false, 29) == "admin_dashboard")) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"/>
                    </svg>
                    <span class=\"font-medium\">Dashboard</span>
                </a>

                <!-- Sección Usuarios -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Usuarios</p>
                </div>

                <a
                    href=\"";
        // line 43
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_caregivers");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 44
        yield (((is_string($_v0 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 44, $this->source); })()), "request", [], "any", false, false, false, 44), "attributes", [], "any", false, false, false, 44), "get", ["_route"], "method", false, false, false, 44)) && is_string($_v1 = "admin_caregivers") && str_starts_with($_v0, $_v1))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z\"/>
                    </svg>
                    <span class=\"font-medium\">Cuidadores</span>
                </a>

                <a
                    href=\"";
        // line 53
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_families");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 54
        yield (((is_string($_v2 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 54, $this->source); })()), "request", [], "any", false, false, false, 54), "attributes", [], "any", false, false, false, 54), "get", ["_route"], "method", false, false, false, 54)) && is_string($_v3 = "admin_families") && str_starts_with($_v2, $_v3))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"/>
                    </svg>
                    <span class=\"font-medium\">Familias</span>
                </a>

                <!-- Section Collaborations -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Collaborations</p>
                </div>

                <a
                    href=\"";
        // line 68
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_work_schedules");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 69
        yield (((is_string($_v4 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 69, $this->source); })()), "request", [], "any", false, false, false, 69), "attributes", [], "any", false, false, false, 69), "get", ["_route"], "method", false, false, false, 69)) && is_string($_v5 = "admin_work_schedules") && str_starts_with($_v4, $_v5))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01\"/>
                    </svg>
                    <span class=\"font-medium\">Plannings de trabajo</span>
                </a>

                <!-- Mensajes -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Comunicación</p>
                </div>

                <a
                    href=\"";
        // line 83
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_messages");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 84
        yield (((is_string($_v6 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 84, $this->source); })()), "request", [], "any", false, false, false, 84), "attributes", [], "any", false, false, false, 84), "get", ["_route"], "method", false, false, false, 84)) && is_string($_v7 = "admin_messages") && str_starts_with($_v6, $_v7))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z\"/>
                    </svg>
                    <span class=\"font-medium\">Mensajes</span>
                </a>

                <!-- Pagos -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Finanzas</p>
                </div>

                <a
                    href=\"";
        // line 98
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_payments");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 99
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 99, $this->source); })()), "request", [], "any", false, false, false, 99), "attributes", [], "any", false, false, false, 99), "get", ["_route"], "method", false, false, false, 99) == "admin_payments")) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z\"/>
                    </svg>
                    <span class=\"font-medium\">Pagos</span>
                </a>

                <a
                    href=\"";
        // line 108
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_live_in_payments");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 109
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 109, $this->source); })()), "request", [], "any", false, false, false, 109), "attributes", [], "any", false, false, false, 109), "get", ["_route"], "method", false, false, false, 109) == "admin_live_in_payments")) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"/>
                    </svg>
                    <span class=\"font-medium\">Pagos Live-in</span>
                </a>

                <a
                    href=\"";
        // line 118
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_insurances");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 119
        yield (((is_string($_v8 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 119, $this->source); })()), "request", [], "any", false, false, false, 119), "attributes", [], "any", false, false, false, 119), "get", ["_route"], "method", false, false, false, 119)) && is_string($_v9 = "admin_insurance") && str_starts_with($_v8, $_v9))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z\"/>
                    </svg>
                    <span class=\"font-medium\">Seguros</span>
                </a>

                <!-- Sistema -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Sistema</p>
                </div>

                <a
                    href=\"";
        // line 133
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_config");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 134
        yield (((is_string($_v10 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 134, $this->source); })()), "request", [], "any", false, false, false, 134), "attributes", [], "any", false, false, false, 134), "get", ["_route"], "method", false, false, false, 134)) && is_string($_v11 = "admin_config") && str_starts_with($_v10, $_v11))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z\"/>
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                    </svg>
                    <span class=\"font-medium\">Configuración</span>
                </a>

                <a
                    href=\"";
        // line 144
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_admins");
        yield "\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition ";
        // line 145
        yield (((is_string($_v12 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 145, $this->source); })()), "request", [], "any", false, false, false, 145), "attributes", [], "any", false, false, false, 145), "get", ["_route"], "method", false, false, false, 145)) && is_string($_v13 = "admin_admin") && str_starts_with($_v12, $_v13))) ? ("bg-orange-700") : (""));
        yield "\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z\"/>
                    </svg>
                    <span class=\"font-medium\">Administradores</span>
                </a>

                <!-- Logout -->
                <div class=\"pt-8\">
                    <a
                        href=\"";
        // line 156
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_logout");
        yield "\"
                        class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 transition text-orange-200 hover:text-white\"
                    >
                        <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1\"/>
                        </svg>
                        <span class=\"font-medium\">Cerrar sesión</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class=\"flex-1 flex flex-col overflow-hidden\">
            <!-- Header -->
            <header class=\"bg-white shadow-sm border-b border-gray-200\">
                <div class=\"px-6 py-4 flex items-center justify-between\">
                    <div class=\"flex items-center gap-4\">
                        <!-- Toggle Sidebar -->
                        <button
                            @click=\"sidebarOpen = !sidebarOpen\"
                            class=\"p-2 rounded-lg hover:bg-gray-100 transition\"
                        >
                            <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"/>
                            </svg>
                        </button>

                        <!-- Breadcrumb -->
                        <div class=\"text-sm text-gray-600\">
                            ";
        // line 186
        yield from $this->unwrap()->yieldBlock('breadcrumb', $context, $blocks);
        // line 189
        yield "                        </div>
                    </div>

                    <!-- User Info -->
                    <div class=\"flex items-center gap-3\">
                        <div class=\"text-right\">
                            <p class=\"text-sm font-medium text-gray-900\">";
        // line 195
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 195, $this->source); })()), "user", [], "any", false, false, false, 195), "fullName", [], "any", false, false, false, 195), "html", null, true);
        yield "</p>
                            <p class=\"text-xs text-gray-500\">";
        // line 196
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 196, $this->source); })()), "user", [], "any", false, false, false, 196), "email", [], "any", false, false, false, 196), "html", null, true);
        yield "</p>
                        </div>
                        <div class=\"w-10 h-10 rounded-full bg-orange-600 text-white flex items-center justify-center font-semibold\">
                            ";
        // line 199
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 199, $this->source); })()), "user", [], "any", false, false, false, 199), "firstName", [], "any", false, false, false, 199))), "html", null, true);
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 199, $this->source); })()), "user", [], "any", false, false, false, 199), "lastName", [], "any", false, false, false, 199))), "html", null, true);
        yield "
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class=\"flex-1 overflow-y-auto bg-gray-50 p-6\">
                ";
        // line 207
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 208
        yield "            </main>
        </div>
    </div>

    ";
        // line 212
        yield $this->env->getRuntime('Symfony\Bridge\Twig\Extension\ImportMapRuntime')->importmap("app");
        yield "
    ";
        // line 213
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 214
        yield "</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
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

        yield "Administración";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 186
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

        // line 187
        yield "                                <span class=\"font-medium text-orange-600\">Dashboard</span>
                            ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 207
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 213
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/base_admin.html.twig";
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
        return array (  463 => 213,  441 => 207,  429 => 187,  416 => 186,  394 => 9,  371 => 6,  358 => 214,  356 => 213,  352 => 212,  346 => 208,  344 => 207,  332 => 199,  326 => 196,  322 => 195,  314 => 189,  312 => 186,  279 => 156,  265 => 145,  261 => 144,  248 => 134,  244 => 133,  227 => 119,  223 => 118,  211 => 109,  207 => 108,  195 => 99,  191 => 98,  174 => 84,  170 => 83,  153 => 69,  149 => 68,  132 => 54,  128 => 53,  116 => 44,  112 => 43,  95 => 29,  91 => 28,  71 => 10,  69 => 9,  65 => 8,  60 => 6,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}Administración{% endblock %} - QueridoHijo</title>

    <link rel=\"stylesheet\" href=\"{{ asset('build/app.css') }}\">
    {% block stylesheets %}{% endblock %}
</head>
<body class=\"bg-gray-100\" x-data=\"{ sidebarOpen: true }\">
    <div class=\"flex h-screen overflow-hidden\">
        <!-- Sidebar -->
        <aside
            class=\"bg-gradient-to-b from-orange-800 to-orange-900 text-white w-64 flex-shrink-0 transition-all duration-300\"
            :class=\"{ '-ml-64': !sidebarOpen }\"
        >
            <!-- Logo -->
            <div class=\"px-6 py-6 border-b border-orange-700\">
                <h1 class=\"text-xl font-bold text-orange-100\">🔐 Admin</h1>
                <p class=\"text-sm text-orange-300 mt-1\">QueridoHijo</p>
            </div>

            <!-- Navigation -->
            <nav class=\"px-4 py-6 space-y-1\">
                <!-- Dashboard -->
                <a
                    href=\"{{ path('admin_dashboard') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') == 'admin_dashboard' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"/>
                    </svg>
                    <span class=\"font-medium\">Dashboard</span>
                </a>

                <!-- Sección Usuarios -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Usuarios</p>
                </div>

                <a
                    href=\"{{ path('admin_caregivers') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_caregivers' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z\"/>
                    </svg>
                    <span class=\"font-medium\">Cuidadores</span>
                </a>

                <a
                    href=\"{{ path('admin_families') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_families' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"/>
                    </svg>
                    <span class=\"font-medium\">Familias</span>
                </a>

                <!-- Section Collaborations -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Collaborations</p>
                </div>

                <a
                    href=\"{{ path('admin_work_schedules') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_work_schedules' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01\"/>
                    </svg>
                    <span class=\"font-medium\">Plannings de trabajo</span>
                </a>

                <!-- Mensajes -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Comunicación</p>
                </div>

                <a
                    href=\"{{ path('admin_messages') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_messages' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z\"/>
                    </svg>
                    <span class=\"font-medium\">Mensajes</span>
                </a>

                <!-- Pagos -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Finanzas</p>
                </div>

                <a
                    href=\"{{ path('admin_payments') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') == 'admin_payments' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z\"/>
                    </svg>
                    <span class=\"font-medium\">Pagos</span>
                </a>

                <a
                    href=\"{{ path('admin_live_in_payments') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') == 'admin_live_in_payments' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"/>
                    </svg>
                    <span class=\"font-medium\">Pagos Live-in</span>
                </a>

                <a
                    href=\"{{ path('admin_insurances') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_insurance' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z\"/>
                    </svg>
                    <span class=\"font-medium\">Seguros</span>
                </a>

                <!-- Sistema -->
                <div class=\"pt-4 pb-2\">
                    <p class=\"px-4 text-xs font-semibold text-orange-400 uppercase tracking-wider\">Sistema</p>
                </div>

                <a
                    href=\"{{ path('admin_config') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_config' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z\"/>
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                    </svg>
                    <span class=\"font-medium\">Configuración</span>
                </a>

                <a
                    href=\"{{ path('admin_admins') }}\"
                    class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-orange-700 transition {{ app.request.attributes.get('_route') starts with 'admin_admin' ? 'bg-orange-700' : '' }}\"
                >
                    <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z\"/>
                    </svg>
                    <span class=\"font-medium\">Administradores</span>
                </a>

                <!-- Logout -->
                <div class=\"pt-8\">
                    <a
                        href=\"{{ path('admin_logout') }}\"
                        class=\"flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 transition text-orange-200 hover:text-white\"
                    >
                        <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1\"/>
                        </svg>
                        <span class=\"font-medium\">Cerrar sesión</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class=\"flex-1 flex flex-col overflow-hidden\">
            <!-- Header -->
            <header class=\"bg-white shadow-sm border-b border-gray-200\">
                <div class=\"px-6 py-4 flex items-center justify-between\">
                    <div class=\"flex items-center gap-4\">
                        <!-- Toggle Sidebar -->
                        <button
                            @click=\"sidebarOpen = !sidebarOpen\"
                            class=\"p-2 rounded-lg hover:bg-gray-100 transition\"
                        >
                            <svg class=\"w-6 h-6 text-gray-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\"/>
                            </svg>
                        </button>

                        <!-- Breadcrumb -->
                        <div class=\"text-sm text-gray-600\">
                            {% block breadcrumb %}
                                <span class=\"font-medium text-orange-600\">Dashboard</span>
                            {% endblock %}
                        </div>
                    </div>

                    <!-- User Info -->
                    <div class=\"flex items-center gap-3\">
                        <div class=\"text-right\">
                            <p class=\"text-sm font-medium text-gray-900\">{{ app.user.fullName }}</p>
                            <p class=\"text-xs text-gray-500\">{{ app.user.email }}</p>
                        </div>
                        <div class=\"w-10 h-10 rounded-full bg-orange-600 text-white flex items-center justify-center font-semibold\">
                            {{ app.user.firstName|first|upper }}{{ app.user.lastName|first|upper }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class=\"flex-1 overflow-y-auto bg-gray-50 p-6\">
                {% block body %}{% endblock %}
            </main>
        </div>
    </div>

    {{ importmap('app') }}
    {% block javascripts %}{% endblock %}
</body>
</html>
", "admin/base_admin.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/admin/base_admin.html.twig");
    }
}
