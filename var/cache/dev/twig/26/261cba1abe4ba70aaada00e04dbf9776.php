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

/* home/index.html.twig */
class __TwigTemplate_245ee85c737b2478eb8b715b36b72960 extends Template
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
            'meta_description' => [$this, 'block_meta_description'],
            'meta_keywords' => [$this, 'block_meta_keywords'],
            'schema_org' => [$this, 'block_schema_org'],
            'body' => [$this, 'block_body'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "QueridoHijo - Encuentra Cuidadores Verificados para Personas Mayores | España";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_description(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        yield "Plataforma líder en España para encontrar cuidadores profesionales verificados. Ayuda a domicilio, compañía, asistencia nocturna. ✓Primera reunión gratis ✓Perfiles verificados ✓Pago seguro";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_keywords(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_keywords"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_keywords"));

        yield "cuidadores personas mayores España, ayuda domicilio ancianos, cuidado tercera edad, asistencia personas mayores, encontrar cuidador, contratar cuidador personas mayores";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_schema_org(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "schema_org"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "schema_org"));

        // line 9
        yield "<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"HomeAndConstructionBusiness\",
    \"name\": \"QueridoHijo\",
    \"description\": \"Plataforma de confianza para encontrar cuidadores verificados para personas mayores en España\",
    \"url\": \"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 15, $this->source); })()), "request", [], "any", false, false, false, 15), "schemeAndHttpHost", [], "any", false, false, false, 15), "html", null, true);
        yield "\",
    \"logo\": \"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "request", [], "any", false, false, false, 16), "schemeAndHttpHost", [], "any", false, false, false, 16), "html", null, true);
        yield "/image/hero-1024w.webp\",
    \"image\": \"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "request", [], "any", false, false, false, 17), "schemeAndHttpHost", [], "any", false, false, false, 17), "html", null, true);
        yield "/image/hero-1920w.webp\",
    \"priceRange\": \"€€\",
    \"areaServed\": {
        \"@type\": \"Country\",
        \"name\": \"España\"
    },
    \"hasOfferCatalog\": {
        \"@type\": \"OfferCatalog\",
        \"name\": \"Servicios de Cuidado\",
        \"itemListElement\": [
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Ayuda a la autonomía\",
                    \"description\": \"Apoyo en la movilidad, higiene personal y otras necesidades diarias\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Ayuda en la vida diaria\",
                    \"description\": \"Asistencia con tareas domésticas, preparación de comidas, compras\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Compañía y vida social\",
                    \"description\": \"Actividades recreativas, conversaciones, paseos\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Presencia nocturna\",
                    \"description\": \"Supervisión y asistencia durante la noche\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Apoyo post-hospitalización\",
                    \"description\": \"Asistencia durante el período de recuperación\"
                }
            }
        ]
    },
    \"aggregateRating\": {
        \"@type\": \"AggregateRating\",
        \"ratingValue\": \"4.8\",
        \"reviewCount\": \"156\",
        \"bestRating\": \"5\",
        \"worstRating\": \"1\"
    }
}
</script>

";
        // line 80
        yield "<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"ItemList\",
    \"itemListElement\": [
        {
            \"@type\": \"Review\",
            \"author\": {
                \"@type\": \"Person\",
                \"name\": \"Isabel D.\"
            },
            \"reviewRating\": {
                \"@type\": \"Rating\",
                \"ratingValue\": \"5\",
                \"bestRating\": \"5\"
            },
            \"reviewBody\": \"Estaba muy preocupada por dejar a mi madre sola. Gracias a QueridoHijo, encontré una cuidadora maravillosa que cuida de ella con mucha dulzura.\"
        },
        {
            \"@type\": \"Review\",
            \"author\": {
                \"@type\": \"Person\",
                \"name\": \"Juan P.\"
            },
            \"reviewRating\": {
                \"@type\": \"Rating\",
                \"ratingValue\": \"5\",
                \"bestRating\": \"5\"
            },
            \"reviewBody\": \"El proceso de verificación de los cuidadores me dio mucha confianza. El encuentro previo fue esencial.\"
        },
        {
            \"@type\": \"Review\",
            \"author\": {
                \"@type\": \"Person\",
                \"name\": \"Carolina S.\"
            },
            \"reviewRating\": {
                \"@type\": \"Rating\",
                \"ratingValue\": \"5\",
                \"bestRating\": \"5\"
            },
            \"reviewBody\": \"Por fin una plataforma que comprende las necesidades específicas de las personas mayores.\"
        }
    ]
}
</script>

";
        // line 129
        yield "<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"BreadcrumbList\",
    \"itemListElement\": [
        {
            \"@type\": \"ListItem\",
            \"position\": 1,
            \"name\": \"Inicio\",
            \"item\": \"";
        // line 138
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 138, $this->source); })()), "request", [], "any", false, false, false, 138), "schemeAndHttpHost", [], "any", false, false, false, 138), "html", null, true);
        yield "\"
        }
    ]
}
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 145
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

        // line 146
        yield "<!-- Navigation -->
<nav class=\"bg-white shadow-sm sticky top-0 z-50\" role=\"navigation\" aria-label=\"Navegación principal\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"flex justify-between items-center h-16\">
            <div class=\"flex items-center\">
                <a href=\"";
        // line 151
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-xl sm:text-2xl font-bold text-primary-600\" aria-label=\"QueridoHijo - Inicio\">👵 QueridoHijo</a>
            </div>
            <div class=\"hidden lg:flex space-x-6 xl:space-x-8\">
                <a href=\"#como-funciona\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Cómo funciona</a>
                <a href=\"#nuestros-servicios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestros Servicios</a>
                <a href=\"#confianza\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestra garantía</a>
                <a href=\"#testimonios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Testimonios</a>
                <a href=\"";
        // line 158
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Blog</a>
            </div>
            <div class=\"flex items-center gap-2 sm:gap-4\">
                ";
        // line 161
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 161, $this->source); })()), "user", [], "any", false, false, false, 161)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 162
            yield "                    ";
            // line 163
            yield "                    <span class=\"text-sm sm:text-base text-gray-700 hidden sm:inline\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 163, $this->source); })()), "user", [], "any", false, false, false, 163), "firstName", [], "any", false, false, false, 163), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 163, $this->source); })()), "user", [], "any", false, false, false, 163), "lastName", [], "any", false, false, false, 163), "html", null, true);
            yield "</span>
                    <a href=\"";
            // line 164
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 164, $this->source); })()), "user", [], "any", false, false, false, 164), "roles", [], "any", false, false, false, 164), 0, [], "array", false, false, false, 164) == "ROLE_FAMILY")) {
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_dashboard");
            } else {
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_caregiver_dashboard");
            }
            yield "\"
                       class=\"text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition font-medium\">
                        Dashboard
                    </a>
                ";
        } else {
            // line 169
            yield "                    ";
            // line 170
            yield "                    <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"text-sm sm:text-base text-gray-700 hover:text-primary-600 transition font-medium\">
                        Iniciar sesión
                    </a>
                    <a href=\"";
            // line 173
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_choice");
            yield "\" class=\"hidden sm:inline-block text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition\">
                        Registrarse
                    </a>
                ";
        }
        // line 177
        yield "            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class=\"relative min-h-[600px] sm:h-screen flex items-center overflow-hidden w-screen -ml-[50vw] left-[50%]\" aria-labelledby=\"hero-heading\">
    <!-- Background Image (Optimized for LCP) -->
    <div class=\"absolute inset-0 z-0\">
        <picture>
            <!-- WebP moderne (94% plus léger) -->
            <source
                type=\"image/webp\"
                srcset=\"/image/hero-640w.webp 640w,
                        /image/hero-1024w.webp 1024w,
                        /image/hero-1920w.webp 1920w\"
                sizes=\"100vw\">
            <!-- PNG fallback pour navigateurs anciens -->
            <img
                src=\"/image/hero-fallback.png\"
                alt=\"Cuidadora profesional sonriente ayudando a una persona mayor en su hogar - Servicios de cuidado QueridoHijo\"
                class=\"w-full h-full object-cover\"
                width=\"1920\"
                height=\"1280\"
                loading=\"eager\"
                fetchpriority=\"high\">
        </picture>
        <div class=\"absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/50 sm:to-transparent\"></div>
    </div>

    <!-- Content -->
    <div class=\"relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 w-full\">
        <div class=\"max-w-2xl\">
            <h1 id=\"hero-heading\" class=\"text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4 sm:mb-6 text-gray-900\">
                Cuidado y Compañía para sus Seres Queridos Mayores
            </h1>
            <p class=\"text-base sm:text-lg md:text-xl text-gray-700 mb-6 sm:mb-8\">
                Encuentre cuidadores verificados y de confianza para garantizar el bienestar de sus seres queridos en un entorno seguro.
            </p>

            <div class=\"flex flex-col sm:flex-row gap-3 sm:gap-4\">
                <a href=\"";
        // line 218
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_family_step1");
        yield "\" class=\"bg-primary-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg text-base sm:text-lg font-semibold hover:bg-primary-700 transition shadow-lg text-center\">
                    Encontrar un Cuidador
                </a>
                <a href=\"";
        // line 221
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_caregiver_step1");
        yield "\" class=\"bg-white text-primary-600 px-6 sm:px-8 py-3 sm:py-4 rounded-lg text-base sm:text-lg font-semibold hover:bg-gray-50 transition border-2 border-primary-600 shadow-md text-center\">
                    Convertirse en Cuidador
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Cómo funciona -->
<section id=\"como-funciona\" class=\"py-12 sm:py-16 md:py-20 bg-white\" aria-labelledby=\"como-funciona-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-10 sm:mb-12 md:mb-16\">
            <h2 id=\"como-funciona-heading\" class=\"text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4\">¿Cómo funciona?</h2>
            <p class=\"text-lg sm:text-xl text-gray-600\">En 3 sencillos pasos</p>
        </header>
        <div class=\"grid sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8\">
            <div class=\"text-center p-6 sm:p-8 rounded-xl hover:shadow-lg transition\">
                <div class=\"bg-primary-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6\">
                    <span class=\"text-3xl sm:text-4xl\">🔍</span>
                </div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4\">1. Busque</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Explore perfiles de cuidadores cualificados cerca de usted. Consulte sus experiencias y especialidades.</p>
            </div>
            <div class=\"text-center p-6 sm:p-8 rounded-xl hover:shadow-lg transition\">
                <div class=\"bg-primary-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6\">
                    <span class=\"text-3xl sm:text-4xl\">🤝</span>
                </div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4\">2. Conozca</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Organice una primera reunión gratuita con el cuidador para discutir las necesidades de su ser querido.</p>
            </div>
            <div class=\"text-center p-6 sm:p-8 rounded-xl hover:shadow-lg transition sm:col-span-2 md:col-span-1\">
                <div class=\"bg-primary-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6\">
                    <span class=\"text-3xl sm:text-4xl\">😊</span>
                </div>
                <h3 class=\"text-2xl font-bold text-gray-900 mb-4\">3. Disfrute</h3>
                <p class=\"text-gray-600\">Asegure el bienestar de sus mayores con total tranquilidad. Reciba actualizaciones regulares y personalizadas.</p>
            </div>
        </div>
    </div>
</section>

<!-- Por qué elegirnos - Ventajas -->
<section class=\"py-12 sm:py-16 md:py-20 bg-gradient-to-br from-primary-50 to-white\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"text-center mb-10 sm:mb-12 md:mb-16\">
            <h2 class=\"text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4\">¿Por qué elegir QueridoHijo?</h2>
            <p class=\"text-base sm:text-lg md:text-xl text-gray-600\">Ventajas reales para familias y cuidadores</p>
        </div>

        <div class=\"grid lg:grid-cols-2 gap-8 lg:gap-12\">
            <!-- Ventajas para Familias -->
            <div class=\"bg-white rounded-2xl shadow-lg p-6 sm:p-8 hover:shadow-xl transition\">
                <div class=\"flex items-center gap-3 mb-6\">
                    <div class=\"bg-primary-100 w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center flex-shrink-0\">
                        <span class=\"text-2xl sm:text-3xl\">👨‍👩‍👧</span>
                    </div>
                    <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Para Familias</h3>
                </div>

                <div class=\"space-y-6\">
                    <!-- Ventaja 1 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M5 13l4 4L19 7\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Encuentra el match perfecto</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Experiencia verificada de cada cuidador</li>
                                <li>• Especialidades claras (Alzheimer, movilidad, etc.)</li>
                                <li>• Idiomas y disponibilidad horaria</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 2 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Múltiples opciones en tu zona</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Varios cuidadores cualificados disponibles</li>
                                <li>• Compara perfiles y elige el que prefieras</li>
                                <li>• Flexibilidad si tus necesidades cambian</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 3 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-purple-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Pago seguro y sin sorpresas</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Bizum o tarjeta bancaria</li>
                                <li>• Precio claro antes de contratar</li>
                                <li>• Pago protegido por la plataforma</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ventajas para Cuidadores -->
            <div class=\"bg-white rounded-2xl shadow-lg p-6 sm:p-8 hover:shadow-xl transition\">
                <div class=\"flex items-center gap-3 mb-6\">
                    <div class=\"bg-primary-100 w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center flex-shrink-0\">
                        <span class=\"text-2xl sm:text-3xl\">👨‍⚕️</span>
                    </div>
                    <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Para Cuidadores</h3>
                </div>

                <div class=\"space-y-6\">
                    <!-- Ventaja 1 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Cobro garantizado</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Las familias pagan antes de la prestación</li>
                                <li>• No persigues pagos, cobras seguro</li>
                                <li>• Dinero protegido en la plataforma</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 2 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"></path>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Familias que te buscan activamente</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Tu perfil visible cuando buscan en tu zona</li>
                                <li>• Familias motivadas y listas para contratar</li>
                                <li>• Sin necesidad de hacer publicidad</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 3 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-indigo-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Tú decides cómo trabajas</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Fijas tu tarifa horaria</li>
                                <li>• Eliges tus horarios disponibles</li>
                                <li>• Aceptas las familias que quieras</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nuestros Servicios -->
<section id=\"nuestros-servicios\" class=\"py-12 sm:py-16 md:py-20 bg-gray-50\" aria-labelledby=\"servicios-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-10 sm:mb-12 md:mb-16\">
            <h2 id=\"servicios-heading\" class=\"text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4\">Nuestros Servicios</h2>
            <p class=\"text-base sm:text-lg md:text-xl text-gray-600\">Ofrecemos una gama completa de servicios para el bienestar de sus seres queridos</p>
        </header>
        <div class=\"grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8\">
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🚶‍♀️</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Ayuda a la autonomía</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Apoyo en la movilidad, higiene personal y otras necesidades diarias para mantener la independencia.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🏠</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Ayuda en la vida diaria</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Asistencia con tareas domésticas, preparación de comidas, compras y gestión del hogar.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🤝</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Compañía y vida social</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Actividades recreativas, conversaciones, paseos y acompañamiento a eventos sociales.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🌙</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Presencia nocturna</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Supervisión y asistencia durante la noche para garantizar la seguridad y tranquilidad.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🏥</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Apoyo post-hospitalización</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Asistencia durante el período de recuperación después de una hospitalización.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">✨</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Servicios a definir</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Adaptamos nuestros servicios a sus necesidades específicas. Contáctenos para más información.</p>
            </div>
        </div>
    </div>
</section>

<!-- Nuestra garantía de confianza -->
<section id=\"confianza\" class=\"py-20 bg-gray-50\" aria-labelledby=\"confianza-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-16\">
            <h2 id=\"confianza-heading\" class=\"text-4xl font-bold text-gray-900 mb-4\">Nuestra garantía de confianza</h2>
            <p class=\"text-xl text-gray-600\">Su tranquilidad es nuestra prioridad</p>
        </header>
        <div class=\"grid md:grid-cols-2 lg:grid-cols-4 gap-6\">
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">✓</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Identidad verificada</h3>
                <p class=\"text-gray-600\">Todos nuestros cuidadores pasan una verificación de identidad y antecedentes completa</p>
            </div>
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">⭐</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Opiniones certificadas</h3>
                <p class=\"text-gray-600\">Solo las familias que han utilizado el servicio pueden dejar una opinión</p>
            </div>
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">🏅</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Distintivos de calidad</h3>
                <p class=\"text-gray-600\">Formaciones específicas, certificaciones y experiencia validadas</p>
            </div>
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">📸</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Seguimiento regular</h3>
                <p class=\"text-gray-600\">Los cuidadores comparten actualizaciones y fotos de sus seres queridos cada día</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonios -->
<section id=\"testimonios\" class=\"py-20 bg-white\" aria-labelledby=\"testimonios-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-16\">
            <h2 id=\"testimonios-heading\" class=\"text-4xl font-bold text-gray-900 mb-4\">Confían en nosotros</h2>
            <p class=\"text-xl text-gray-600\">Miles de familias satisfechas</p>
        </header>
        <div class=\"grid md:grid-cols-3 gap-8\" x-data=\"{ currentTestimonial: 0 }\">
            <div class=\"bg-gray-50 p-8 rounded-xl\">
                <div class=\"flex items-center mb-4\">
                    <div class=\"text-yellow-400 flex\">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class=\"text-gray-700 mb-6 italic\">\"Estaba muy preocupada por dejar a mi madre sola. Gracias a QueridoHijo, encontré una cuidadora maravillosa que cuida de ella con mucha dulzura. Las actualizaciones regulares son muy tranquilizadoras.\"</p>
                <div class=\"flex items-center\">
                    <div class=\"w-12 h-12 bg-primary-200 rounded-full flex items-center justify-center mr-4\">
                        <span class=\"text-xl\">👩‍🦰</span>
                    </div>
                    <div>
                        <p class=\"font-bold text-gray-900\">Isabel D.</p>
                        <p class=\"text-sm text-gray-600\">Hija de la Sra. Díaz</p>
                    </div>
                </div>
            </div>
            <div class=\"bg-gray-50 p-8 rounded-xl\">
                <div class=\"flex items-center mb-4\">
                    <div class=\"text-yellow-400 flex\">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class=\"text-gray-700 mb-6 italic\">\"El proceso de verificación de los cuidadores me dio mucha confianza. El encuentro previo fue esencial para asegurar una buena relación. ¡Recomiendo encarecidamente QueridoHijo!\"</p>
                <div class=\"flex items-center\">
                    <div class=\"w-12 h-12 bg-primary-200 rounded-full flex items-center justify-center mr-4\">
                        <span class=\"text-xl\">👨‍🦳</span>
                    </div>
                    <div>
                        <p class=\"font-bold text-gray-900\">Juan P.</p>
                        <p class=\"text-sm text-gray-600\">Hijo del Sr. Pérez</p>
                    </div>
                </div>
            </div>
            <div class=\"bg-gray-50 p-8 rounded-xl\">
                <div class=\"flex items-center mb-4\">
                    <div class=\"text-yellow-400 flex\">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class=\"text-gray-700 mb-6 italic\">\"Por fin una plataforma que comprende las necesidades específicas de las personas mayores. Los perfiles detallados y las certificaciones de los cuidadores son muy útiles. Mi padre está en buenas manos.\"</p>
                <div class=\"flex items-center\">
                    <div class=\"w-12 h-12 bg-primary-200 rounded-full flex items-center justify-center mr-4\">
                        <span class=\"text-xl\">👩‍🦱</span>
                    </div>
                    <div>
                        <p class=\"font-bold text-gray-900\">Carolina S.</p>
                        <p class=\"text-sm text-gray-600\">Hija del Sr. Simón</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class=\"py-20 bg-gradient-to-br from-primary-600 to-primary-800 text-white\">
    <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center\">
        <h2 class=\"text-4xl font-bold mb-6\">¿Listo para asegurar el bienestar de sus seres queridos con total tranquilidad?</h2>
        <p class=\"text-xl mb-8 text-primary-100\">Únase a miles de familias que han encontrado el cuidador perfecto</p>
        <a href=\"";
        // line 543
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_choice");
        yield "\" class=\"inline-block bg-white text-primary-600 px-10 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition shadow-lg\">
            Comenzar ahora
        </a>
    </div>
</section>

<!-- Contacto -->
<section id=\"contacto\" class=\"py-20 bg-white\" aria-labelledby=\"contacto-heading\">
    <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-16\">
            <h2 id=\"contacto-heading\" class=\"text-4xl font-bold text-gray-900 mb-4\">Contáctenos</h2>
            <p class=\"text-xl text-gray-600\">¿Tiene alguna pregunta o necesita ayuda? Estamos aquí para usted.</p>
        </header>
        <!-- Mensajes Flash -->
        ";
        // line 557
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 557, $this->source); })()), "flashes", [], "any", false, false, false, 557));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 558
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 559
                yield "                <div class=\"mb-6 p-4 rounded-lg ";
                if (($context["label"] == "success")) {
                    yield "bg-green-100 border border-green-400 text-green-700";
                } else {
                    yield "bg-red-100 border border-red-400 text-red-700";
                }
                yield "\">
                    ";
                // line 560
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 563
            yield "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 564
        yield "
        <form action=\"";
        // line 565
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_contact");
        yield "\" method=\"POST\" class=\"bg-gray-50 p-8 rounded-xl shadow-lg\">
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6 mb-6\">
                <div>
                    <label for=\"name\" class=\"block text-gray-700 text-sm font-bold mb-2\">Nombre:</label>
                    <input type=\"text\" id=\"name\" name=\"name\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"Su nombre\">
                </div>
                <div>
                    <label for=\"email\" class=\"block text-gray-700 text-sm font-bold mb-2\">Correo Electrónico:</label>
                    <input type=\"email\" id=\"email\" name=\"email\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"su.email@ejemplo.com\">
                </div>
            </div>
            <div class=\"mb-6\">
                <label for=\"subject\" class=\"block text-gray-700 text-sm font-bold mb-2\">Asunto:</label>
                <input type=\"text\" id=\"subject\" name=\"subject\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"Asunto del mensaje\">
            </div>
            <div class=\"mb-6\">
                <label for=\"message\" class=\"block text-gray-700 text-sm font-bold mb-2\">Mensaje:</label>
                <textarea id=\"message\" name=\"message\" rows=\"6\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"Escriba su mensaje aquí...\"></textarea>
            </div>
            <div class=\"text-center\">
                <button type=\"submit\" class=\"bg-primary-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary-700 transition shadow-lg\">Enviar Mensaje</button>
            </div>
        </form>
    </div>
</section>

<!-- Footer -->
<footer class=\"bg-gray-900 text-white py-12\" role=\"contentinfo\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"grid md:grid-cols-4 gap-8\">
            <div>
                <h3 class=\"text-xl font-bold mb-4\">👵 QueridoHijo</h3>
                <p class=\"text-gray-400\">La plataforma de confianza para el cuidado y atención de personas mayores.</p>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Plataforma</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"";
        // line 602
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_family_step1");
        yield "\" class=\"hover:text-white transition\">Encontrar un cuidador</a></li>
                    <li><a href=\"";
        // line 603
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register_caregiver_step1");
        yield "\" class=\"hover:text-white transition\">Convertirse en cuidador</a></li>
                    <li><a href=\"#como-funciona\" class=\"hover:text-white transition\">Cómo funciona</a></li>
                    <li><a href=\"#nuestros-servicios\" class=\"hover:text-white transition\">Nuestros Servicios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Recursos</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"#contacto\" class=\"hover:text-white transition\">Centro de ayuda</a></li>
                    <li><a href=\"";
        // line 612
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"hover:text-white transition\">Blog</a></li>
                    <li><a href=\"#testimonios\" class=\"hover:text-white transition\">Testimonios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Legal</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"";
        // line 619
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms");
        yield "\" class=\"hover:text-white transition\">Términos y Condiciones</a></li>
                    <li><a href=\"#contacto\" class=\"hover:text-white transition\">Contacto</a></li>
                </ul>
            </div>
        </div>
        <div class=\"border-t border-gray-800 mt-8 pt-8 text-center text-gray-400\">
            <p>&copy; 2025 QueridoHijo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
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
        return "home/index.html.twig";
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
        return array (  876 => 619,  866 => 612,  854 => 603,  850 => 602,  810 => 565,  807 => 564,  801 => 563,  792 => 560,  783 => 559,  778 => 558,  774 => 557,  757 => 543,  432 => 221,  426 => 218,  383 => 177,  376 => 173,  369 => 170,  367 => 169,  355 => 164,  348 => 163,  346 => 162,  344 => 161,  338 => 158,  328 => 151,  321 => 146,  308 => 145,  291 => 138,  280 => 129,  230 => 80,  165 => 17,  161 => 16,  157 => 15,  149 => 9,  136 => 7,  113 => 5,  90 => 4,  67 => 3,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}QueridoHijo - Encuentra Cuidadores Verificados para Personas Mayores | España{% endblock %}
{% block meta_description %}Plataforma líder en España para encontrar cuidadores profesionales verificados. Ayuda a domicilio, compañía, asistencia nocturna. ✓Primera reunión gratis ✓Perfiles verificados ✓Pago seguro{% endblock %}
{% block meta_keywords %}cuidadores personas mayores España, ayuda domicilio ancianos, cuidado tercera edad, asistencia personas mayores, encontrar cuidador, contratar cuidador personas mayores{% endblock %}

{% block schema_org %}
{# Schema.org para la homepage con servicios específicos #}
<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"HomeAndConstructionBusiness\",
    \"name\": \"QueridoHijo\",
    \"description\": \"Plataforma de confianza para encontrar cuidadores verificados para personas mayores en España\",
    \"url\": \"{{ app.request.schemeAndHttpHost }}\",
    \"logo\": \"{{ app.request.schemeAndHttpHost }}/image/hero-1024w.webp\",
    \"image\": \"{{ app.request.schemeAndHttpHost }}/image/hero-1920w.webp\",
    \"priceRange\": \"€€\",
    \"areaServed\": {
        \"@type\": \"Country\",
        \"name\": \"España\"
    },
    \"hasOfferCatalog\": {
        \"@type\": \"OfferCatalog\",
        \"name\": \"Servicios de Cuidado\",
        \"itemListElement\": [
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Ayuda a la autonomía\",
                    \"description\": \"Apoyo en la movilidad, higiene personal y otras necesidades diarias\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Ayuda en la vida diaria\",
                    \"description\": \"Asistencia con tareas domésticas, preparación de comidas, compras\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Compañía y vida social\",
                    \"description\": \"Actividades recreativas, conversaciones, paseos\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Presencia nocturna\",
                    \"description\": \"Supervisión y asistencia durante la noche\"
                }
            },
            {
                \"@type\": \"Offer\",
                \"itemOffered\": {
                    \"@type\": \"Service\",
                    \"name\": \"Apoyo post-hospitalización\",
                    \"description\": \"Asistencia durante el período de recuperación\"
                }
            }
        ]
    },
    \"aggregateRating\": {
        \"@type\": \"AggregateRating\",
        \"ratingValue\": \"4.8\",
        \"reviewCount\": \"156\",
        \"bestRating\": \"5\",
        \"worstRating\": \"1\"
    }
}
</script>

{# Schema.org para testimonios/reviews #}
<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"ItemList\",
    \"itemListElement\": [
        {
            \"@type\": \"Review\",
            \"author\": {
                \"@type\": \"Person\",
                \"name\": \"Isabel D.\"
            },
            \"reviewRating\": {
                \"@type\": \"Rating\",
                \"ratingValue\": \"5\",
                \"bestRating\": \"5\"
            },
            \"reviewBody\": \"Estaba muy preocupada por dejar a mi madre sola. Gracias a QueridoHijo, encontré una cuidadora maravillosa que cuida de ella con mucha dulzura.\"
        },
        {
            \"@type\": \"Review\",
            \"author\": {
                \"@type\": \"Person\",
                \"name\": \"Juan P.\"
            },
            \"reviewRating\": {
                \"@type\": \"Rating\",
                \"ratingValue\": \"5\",
                \"bestRating\": \"5\"
            },
            \"reviewBody\": \"El proceso de verificación de los cuidadores me dio mucha confianza. El encuentro previo fue esencial.\"
        },
        {
            \"@type\": \"Review\",
            \"author\": {
                \"@type\": \"Person\",
                \"name\": \"Carolina S.\"
            },
            \"reviewRating\": {
                \"@type\": \"Rating\",
                \"ratingValue\": \"5\",
                \"bestRating\": \"5\"
            },
            \"reviewBody\": \"Por fin una plataforma que comprende las necesidades específicas de las personas mayores.\"
        }
    ]
}
</script>

{# Schema.org para BreadcrumbList #}
<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"BreadcrumbList\",
    \"itemListElement\": [
        {
            \"@type\": \"ListItem\",
            \"position\": 1,
            \"name\": \"Inicio\",
            \"item\": \"{{ app.request.schemeAndHttpHost }}\"
        }
    ]
}
</script>
{% endblock %}

{% block body %}
<!-- Navigation -->
<nav class=\"bg-white shadow-sm sticky top-0 z-50\" role=\"navigation\" aria-label=\"Navegación principal\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"flex justify-between items-center h-16\">
            <div class=\"flex items-center\">
                <a href=\"{{ path('app_home') }}\" class=\"text-xl sm:text-2xl font-bold text-primary-600\" aria-label=\"QueridoHijo - Inicio\">👵 QueridoHijo</a>
            </div>
            <div class=\"hidden lg:flex space-x-6 xl:space-x-8\">
                <a href=\"#como-funciona\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Cómo funciona</a>
                <a href=\"#nuestros-servicios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestros Servicios</a>
                <a href=\"#confianza\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Nuestra garantía</a>
                <a href=\"#testimonios\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Testimonios</a>
                <a href=\"{{ path('app_blog_index') }}\" class=\"text-sm xl:text-base text-gray-700 hover:text-primary-600 transition\">Blog</a>
            </div>
            <div class=\"flex items-center gap-2 sm:gap-4\">
                {% if app.user %}
                    {# Usuario autenticado #}
                    <span class=\"text-sm sm:text-base text-gray-700 hidden sm:inline\">{{ app.user.firstName }} {{ app.user.lastName }}</span>
                    <a href=\"{% if app.user.roles[0] == 'ROLE_FAMILY' %}{{ path('app_family_dashboard') }}{% else %}{{ path('app_caregiver_dashboard') }}{% endif %}\"
                       class=\"text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition font-medium\">
                        Dashboard
                    </a>
                {% else %}
                    {# Usuario no autenticado #}
                    <a href=\"{{ path('app_login') }}\" class=\"text-sm sm:text-base text-gray-700 hover:text-primary-600 transition font-medium\">
                        Iniciar sesión
                    </a>
                    <a href=\"{{ path('app_register_choice') }}\" class=\"hidden sm:inline-block text-sm sm:text-base bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-primary-700 transition\">
                        Registrarse
                    </a>
                {% endif %}
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class=\"relative min-h-[600px] sm:h-screen flex items-center overflow-hidden w-screen -ml-[50vw] left-[50%]\" aria-labelledby=\"hero-heading\">
    <!-- Background Image (Optimized for LCP) -->
    <div class=\"absolute inset-0 z-0\">
        <picture>
            <!-- WebP moderne (94% plus léger) -->
            <source
                type=\"image/webp\"
                srcset=\"/image/hero-640w.webp 640w,
                        /image/hero-1024w.webp 1024w,
                        /image/hero-1920w.webp 1920w\"
                sizes=\"100vw\">
            <!-- PNG fallback pour navigateurs anciens -->
            <img
                src=\"/image/hero-fallback.png\"
                alt=\"Cuidadora profesional sonriente ayudando a una persona mayor en su hogar - Servicios de cuidado QueridoHijo\"
                class=\"w-full h-full object-cover\"
                width=\"1920\"
                height=\"1280\"
                loading=\"eager\"
                fetchpriority=\"high\">
        </picture>
        <div class=\"absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/50 sm:to-transparent\"></div>
    </div>

    <!-- Content -->
    <div class=\"relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 w-full\">
        <div class=\"max-w-2xl\">
            <h1 id=\"hero-heading\" class=\"text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4 sm:mb-6 text-gray-900\">
                Cuidado y Compañía para sus Seres Queridos Mayores
            </h1>
            <p class=\"text-base sm:text-lg md:text-xl text-gray-700 mb-6 sm:mb-8\">
                Encuentre cuidadores verificados y de confianza para garantizar el bienestar de sus seres queridos en un entorno seguro.
            </p>

            <div class=\"flex flex-col sm:flex-row gap-3 sm:gap-4\">
                <a href=\"{{ path('app_register_family_step1') }}\" class=\"bg-primary-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg text-base sm:text-lg font-semibold hover:bg-primary-700 transition shadow-lg text-center\">
                    Encontrar un Cuidador
                </a>
                <a href=\"{{ path('app_register_caregiver_step1') }}\" class=\"bg-white text-primary-600 px-6 sm:px-8 py-3 sm:py-4 rounded-lg text-base sm:text-lg font-semibold hover:bg-gray-50 transition border-2 border-primary-600 shadow-md text-center\">
                    Convertirse en Cuidador
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Cómo funciona -->
<section id=\"como-funciona\" class=\"py-12 sm:py-16 md:py-20 bg-white\" aria-labelledby=\"como-funciona-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-10 sm:mb-12 md:mb-16\">
            <h2 id=\"como-funciona-heading\" class=\"text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4\">¿Cómo funciona?</h2>
            <p class=\"text-lg sm:text-xl text-gray-600\">En 3 sencillos pasos</p>
        </header>
        <div class=\"grid sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8\">
            <div class=\"text-center p-6 sm:p-8 rounded-xl hover:shadow-lg transition\">
                <div class=\"bg-primary-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6\">
                    <span class=\"text-3xl sm:text-4xl\">🔍</span>
                </div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4\">1. Busque</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Explore perfiles de cuidadores cualificados cerca de usted. Consulte sus experiencias y especialidades.</p>
            </div>
            <div class=\"text-center p-6 sm:p-8 rounded-xl hover:shadow-lg transition\">
                <div class=\"bg-primary-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6\">
                    <span class=\"text-3xl sm:text-4xl\">🤝</span>
                </div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4\">2. Conozca</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Organice una primera reunión gratuita con el cuidador para discutir las necesidades de su ser querido.</p>
            </div>
            <div class=\"text-center p-6 sm:p-8 rounded-xl hover:shadow-lg transition sm:col-span-2 md:col-span-1\">
                <div class=\"bg-primary-100 w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6\">
                    <span class=\"text-3xl sm:text-4xl\">😊</span>
                </div>
                <h3 class=\"text-2xl font-bold text-gray-900 mb-4\">3. Disfrute</h3>
                <p class=\"text-gray-600\">Asegure el bienestar de sus mayores con total tranquilidad. Reciba actualizaciones regulares y personalizadas.</p>
            </div>
        </div>
    </div>
</section>

<!-- Por qué elegirnos - Ventajas -->
<section class=\"py-12 sm:py-16 md:py-20 bg-gradient-to-br from-primary-50 to-white\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"text-center mb-10 sm:mb-12 md:mb-16\">
            <h2 class=\"text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4\">¿Por qué elegir QueridoHijo?</h2>
            <p class=\"text-base sm:text-lg md:text-xl text-gray-600\">Ventajas reales para familias y cuidadores</p>
        </div>

        <div class=\"grid lg:grid-cols-2 gap-8 lg:gap-12\">
            <!-- Ventajas para Familias -->
            <div class=\"bg-white rounded-2xl shadow-lg p-6 sm:p-8 hover:shadow-xl transition\">
                <div class=\"flex items-center gap-3 mb-6\">
                    <div class=\"bg-primary-100 w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center flex-shrink-0\">
                        <span class=\"text-2xl sm:text-3xl\">👨‍👩‍👧</span>
                    </div>
                    <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Para Familias</h3>
                </div>

                <div class=\"space-y-6\">
                    <!-- Ventaja 1 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M5 13l4 4L19 7\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Encuentra el match perfecto</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Experiencia verificada de cada cuidador</li>
                                <li>• Especialidades claras (Alzheimer, movilidad, etc.)</li>
                                <li>• Idiomas y disponibilidad horaria</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 2 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-blue-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Múltiples opciones en tu zona</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Varios cuidadores cualificados disponibles</li>
                                <li>• Compara perfiles y elige el que prefieras</li>
                                <li>• Flexibilidad si tus necesidades cambian</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 3 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-purple-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Pago seguro y sin sorpresas</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Bizum o tarjeta bancaria</li>
                                <li>• Precio claro antes de contratar</li>
                                <li>• Pago protegido por la plataforma</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ventajas para Cuidadores -->
            <div class=\"bg-white rounded-2xl shadow-lg p-6 sm:p-8 hover:shadow-xl transition\">
                <div class=\"flex items-center gap-3 mb-6\">
                    <div class=\"bg-primary-100 w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center flex-shrink-0\">
                        <span class=\"text-2xl sm:text-3xl\">👨‍⚕️</span>
                    </div>
                    <h3 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Para Cuidadores</h3>
                </div>

                <div class=\"space-y-6\">
                    <!-- Ventaja 1 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-green-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Cobro garantizado</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Las familias pagan antes de la prestación</li>
                                <li>• No persigues pagos, cobras seguro</li>
                                <li>• Dinero protegido en la plataforma</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 2 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-orange-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"></path>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Familias que te buscan activamente</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Tu perfil visible cuando buscan en tu zona</li>
                                <li>• Familias motivadas y listas para contratar</li>
                                <li>• Sin necesidad de hacer publicidad</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ventaja 3 -->
                    <div class=\"flex gap-4\">
                        <div class=\"flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center\">
                            <svg class=\"w-6 h-6 text-indigo-600\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4\"></path>
                            </svg>
                        </div>
                        <div class=\"flex-1\">
                            <h4 class=\"text-lg sm:text-xl font-bold text-gray-900 mb-2\">Tú decides cómo trabajas</h4>
                            <ul class=\"space-y-1 text-sm sm:text-base text-gray-600\">
                                <li>• Fijas tu tarifa horaria</li>
                                <li>• Eliges tus horarios disponibles</li>
                                <li>• Aceptas las familias que quieras</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nuestros Servicios -->
<section id=\"nuestros-servicios\" class=\"py-12 sm:py-16 md:py-20 bg-gray-50\" aria-labelledby=\"servicios-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-10 sm:mb-12 md:mb-16\">
            <h2 id=\"servicios-heading\" class=\"text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4\">Nuestros Servicios</h2>
            <p class=\"text-base sm:text-lg md:text-xl text-gray-600\">Ofrecemos una gama completa de servicios para el bienestar de sus seres queridos</p>
        </header>
        <div class=\"grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8\">
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🚶‍♀️</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Ayuda a la autonomía</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Apoyo en la movilidad, higiene personal y otras necesidades diarias para mantener la independencia.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🏠</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Ayuda en la vida diaria</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Asistencia con tareas domésticas, preparación de comidas, compras y gestión del hogar.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🤝</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Compañía y vida social</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Actividades recreativas, conversaciones, paseos y acompañamiento a eventos sociales.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🌙</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Presencia nocturna</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Supervisión y asistencia durante la noche para garantizar la seguridad y tranquilidad.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">🏥</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Apoyo post-hospitalización</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Asistencia durante el período de recuperación después de una hospitalización.</p>
            </div>
            <div class=\"bg-white p-6 sm:p-8 rounded-xl shadow-sm hover:shadow-md transition text-center\">
                <div class=\"text-4xl sm:text-5xl mb-3 sm:mb-4\">✨</div>
                <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900 mb-2\">Servicios a definir</h3>
                <p class=\"text-sm sm:text-base text-gray-600\">Adaptamos nuestros servicios a sus necesidades específicas. Contáctenos para más información.</p>
            </div>
        </div>
    </div>
</section>

<!-- Nuestra garantía de confianza -->
<section id=\"confianza\" class=\"py-20 bg-gray-50\" aria-labelledby=\"confianza-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-16\">
            <h2 id=\"confianza-heading\" class=\"text-4xl font-bold text-gray-900 mb-4\">Nuestra garantía de confianza</h2>
            <p class=\"text-xl text-gray-600\">Su tranquilidad es nuestra prioridad</p>
        </header>
        <div class=\"grid md:grid-cols-2 lg:grid-cols-4 gap-6\">
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">✓</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Identidad verificada</h3>
                <p class=\"text-gray-600\">Todos nuestros cuidadores pasan una verificación de identidad y antecedentes completa</p>
            </div>
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">⭐</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Opiniones certificadas</h3>
                <p class=\"text-gray-600\">Solo las familias que han utilizado el servicio pueden dejar una opinión</p>
            </div>
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">🏅</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Distintivos de calidad</h3>
                <p class=\"text-gray-600\">Formaciones específicas, certificaciones y experiencia validadas</p>
            </div>
            <div class=\"bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition\">
                <div class=\"text-3xl mb-4\">📸</div>
                <h3 class=\"text-lg font-bold text-gray-900 mb-2\">Seguimiento regular</h3>
                <p class=\"text-gray-600\">Los cuidadores comparten actualizaciones y fotos de sus seres queridos cada día</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonios -->
<section id=\"testimonios\" class=\"py-20 bg-white\" aria-labelledby=\"testimonios-heading\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-16\">
            <h2 id=\"testimonios-heading\" class=\"text-4xl font-bold text-gray-900 mb-4\">Confían en nosotros</h2>
            <p class=\"text-xl text-gray-600\">Miles de familias satisfechas</p>
        </header>
        <div class=\"grid md:grid-cols-3 gap-8\" x-data=\"{ currentTestimonial: 0 }\">
            <div class=\"bg-gray-50 p-8 rounded-xl\">
                <div class=\"flex items-center mb-4\">
                    <div class=\"text-yellow-400 flex\">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class=\"text-gray-700 mb-6 italic\">\"Estaba muy preocupada por dejar a mi madre sola. Gracias a QueridoHijo, encontré una cuidadora maravillosa que cuida de ella con mucha dulzura. Las actualizaciones regulares son muy tranquilizadoras.\"</p>
                <div class=\"flex items-center\">
                    <div class=\"w-12 h-12 bg-primary-200 rounded-full flex items-center justify-center mr-4\">
                        <span class=\"text-xl\">👩‍🦰</span>
                    </div>
                    <div>
                        <p class=\"font-bold text-gray-900\">Isabel D.</p>
                        <p class=\"text-sm text-gray-600\">Hija de la Sra. Díaz</p>
                    </div>
                </div>
            </div>
            <div class=\"bg-gray-50 p-8 rounded-xl\">
                <div class=\"flex items-center mb-4\">
                    <div class=\"text-yellow-400 flex\">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class=\"text-gray-700 mb-6 italic\">\"El proceso de verificación de los cuidadores me dio mucha confianza. El encuentro previo fue esencial para asegurar una buena relación. ¡Recomiendo encarecidamente QueridoHijo!\"</p>
                <div class=\"flex items-center\">
                    <div class=\"w-12 h-12 bg-primary-200 rounded-full flex items-center justify-center mr-4\">
                        <span class=\"text-xl\">👨‍🦳</span>
                    </div>
                    <div>
                        <p class=\"font-bold text-gray-900\">Juan P.</p>
                        <p class=\"text-sm text-gray-600\">Hijo del Sr. Pérez</p>
                    </div>
                </div>
            </div>
            <div class=\"bg-gray-50 p-8 rounded-xl\">
                <div class=\"flex items-center mb-4\">
                    <div class=\"text-yellow-400 flex\">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <p class=\"text-gray-700 mb-6 italic\">\"Por fin una plataforma que comprende las necesidades específicas de las personas mayores. Los perfiles detallados y las certificaciones de los cuidadores son muy útiles. Mi padre está en buenas manos.\"</p>
                <div class=\"flex items-center\">
                    <div class=\"w-12 h-12 bg-primary-200 rounded-full flex items-center justify-center mr-4\">
                        <span class=\"text-xl\">👩‍🦱</span>
                    </div>
                    <div>
                        <p class=\"font-bold text-gray-900\">Carolina S.</p>
                        <p class=\"text-sm text-gray-600\">Hija del Sr. Simón</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class=\"py-20 bg-gradient-to-br from-primary-600 to-primary-800 text-white\">
    <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center\">
        <h2 class=\"text-4xl font-bold mb-6\">¿Listo para asegurar el bienestar de sus seres queridos con total tranquilidad?</h2>
        <p class=\"text-xl mb-8 text-primary-100\">Únase a miles de familias que han encontrado el cuidador perfecto</p>
        <a href=\"{{ path('app_register_choice') }}\" class=\"inline-block bg-white text-primary-600 px-10 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition shadow-lg\">
            Comenzar ahora
        </a>
    </div>
</section>

<!-- Contacto -->
<section id=\"contacto\" class=\"py-20 bg-white\" aria-labelledby=\"contacto-heading\">
    <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8\">
        <header class=\"text-center mb-16\">
            <h2 id=\"contacto-heading\" class=\"text-4xl font-bold text-gray-900 mb-4\">Contáctenos</h2>
            <p class=\"text-xl text-gray-600\">¿Tiene alguna pregunta o necesita ayuda? Estamos aquí para usted.</p>
        </header>
        <!-- Mensajes Flash -->
        {% for label, messages in app.flashes %}
            {% for message in messages %}
                <div class=\"mb-6 p-4 rounded-lg {% if label == 'success' %}bg-green-100 border border-green-400 text-green-700{% else %}bg-red-100 border border-red-400 text-red-700{% endif %}\">
                    {{ message }}
                </div>
            {% endfor %}
        {% endfor %}

        <form action=\"{{ path('app_contact') }}\" method=\"POST\" class=\"bg-gray-50 p-8 rounded-xl shadow-lg\">
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-6 mb-6\">
                <div>
                    <label for=\"name\" class=\"block text-gray-700 text-sm font-bold mb-2\">Nombre:</label>
                    <input type=\"text\" id=\"name\" name=\"name\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"Su nombre\">
                </div>
                <div>
                    <label for=\"email\" class=\"block text-gray-700 text-sm font-bold mb-2\">Correo Electrónico:</label>
                    <input type=\"email\" id=\"email\" name=\"email\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"su.email@ejemplo.com\">
                </div>
            </div>
            <div class=\"mb-6\">
                <label for=\"subject\" class=\"block text-gray-700 text-sm font-bold mb-2\">Asunto:</label>
                <input type=\"text\" id=\"subject\" name=\"subject\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"Asunto del mensaje\">
            </div>
            <div class=\"mb-6\">
                <label for=\"message\" class=\"block text-gray-700 text-sm font-bold mb-2\">Mensaje:</label>
                <textarea id=\"message\" name=\"message\" rows=\"6\" required class=\"shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline\" placeholder=\"Escriba su mensaje aquí...\"></textarea>
            </div>
            <div class=\"text-center\">
                <button type=\"submit\" class=\"bg-primary-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary-700 transition shadow-lg\">Enviar Mensaje</button>
            </div>
        </form>
    </div>
</section>

<!-- Footer -->
<footer class=\"bg-gray-900 text-white py-12\" role=\"contentinfo\">
    <div class=\"max-w-7xl mx-auto px-4 sm:px-6 lg:px-8\">
        <div class=\"grid md:grid-cols-4 gap-8\">
            <div>
                <h3 class=\"text-xl font-bold mb-4\">👵 QueridoHijo</h3>
                <p class=\"text-gray-400\">La plataforma de confianza para el cuidado y atención de personas mayores.</p>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Plataforma</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"{{ path('app_register_family_step1') }}\" class=\"hover:text-white transition\">Encontrar un cuidador</a></li>
                    <li><a href=\"{{ path('app_register_caregiver_step1') }}\" class=\"hover:text-white transition\">Convertirse en cuidador</a></li>
                    <li><a href=\"#como-funciona\" class=\"hover:text-white transition\">Cómo funciona</a></li>
                    <li><a href=\"#nuestros-servicios\" class=\"hover:text-white transition\">Nuestros Servicios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Recursos</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"#contacto\" class=\"hover:text-white transition\">Centro de ayuda</a></li>
                    <li><a href=\"{{ path('app_blog_index') }}\" class=\"hover:text-white transition\">Blog</a></li>
                    <li><a href=\"#testimonios\" class=\"hover:text-white transition\">Testimonios</a></li>
                </ul>
            </div>
            <div>
                <h4 class=\"font-bold mb-4\">Legal</h4>
                <ul class=\"space-y-2 text-gray-400\">
                    <li><a href=\"{{ path('app_terms') }}\" class=\"hover:text-white transition\">Términos y Condiciones</a></li>
                    <li><a href=\"#contacto\" class=\"hover:text-white transition\">Contacto</a></li>
                </ul>
            </div>
        </div>
        <div class=\"border-t border-gray-800 mt-8 pt-8 text-center text-gray-400\">
            <p>&copy; 2025 QueridoHijo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
{% endblock %}
", "home/index.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/home/index.html.twig");
    }
}
