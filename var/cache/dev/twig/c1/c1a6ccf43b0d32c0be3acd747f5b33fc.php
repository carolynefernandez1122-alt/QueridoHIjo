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

/* blog/show.html.twig */
class __TwigTemplate_b692e1097d2ac928b19f25f5275aebe0 extends Template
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
            'meta_tags' => [$this, 'block_meta_tags'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base_with_nav.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/show.html.twig"));

        $this->parent = $this->load("base_with_nav.html.twig", 1);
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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 3, $this->source); })()), "title", [], "any", false, false, false, 3), "html", null, true);
        yield " - Blog QueridoHijo";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_tags(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_tags"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_tags"));

        // line 6
        yield "    ";
        // line 7
        yield "    <meta name=\"description\" content=\"";
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 7, $this->source); })()), "metaDescription", [], "any", false, false, false, 7)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 7, $this->source); })()), "metaDescription", [], "any", false, false, false, 7), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 7, $this->source); })()), "excerpt", [], "any", false, false, false, 7), "html", null, true)));
        yield "\">
    ";
        // line 8
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 8, $this->source); })()), "metaKeywords", [], "any", false, false, false, 8)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "        <meta name=\"keywords\" content=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 9, $this->source); })()), "metaKeywords", [], "any", false, false, false, 9), ", "), "html", null, true);
            yield "\">
    ";
        }
        // line 11
        yield "    <meta name=\"author\" content=\"";
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 11, $this->source); })()), "author", [], "any", false, false, false, 11)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 11, $this->source); })()), "author", [], "any", false, false, false, 11), "html", null, true)) : ("QueridoHijo"));
        yield "\">
    <link rel=\"canonical\" href=\"";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "request", [], "any", false, false, false, 12), "schemeAndHttpHost", [], "any", false, false, false, 12) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 12, $this->source); })()), "url", [], "any", false, false, false, 12)), "html", null, true);
        yield "\">

    ";
        // line 15
        yield "    <meta property=\"og:title\" content=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 15, $this->source); })()), "title", [], "any", false, false, false, 15), "html", null, true);
        yield "\">
    <meta property=\"og:description\" content=\"";
        // line 16
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 16, $this->source); })()), "excerpt", [], "any", false, false, false, 16)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 16, $this->source); })()), "excerpt", [], "any", false, false, false, 16), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 16, $this->source); })()), "metaDescription", [], "any", false, false, false, 16), "html", null, true)));
        yield "\">
    <meta property=\"og:image\" content=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "request", [], "any", false, false, false, 17), "schemeAndHttpHost", [], "any", false, false, false, 17) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 17, $this->source); })()), "imagePath", [], "any", false, false, false, 17)), "html", null, true);
        yield "\">
    <meta property=\"og:url\" content=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 18, $this->source); })()), "request", [], "any", false, false, false, 18), "schemeAndHttpHost", [], "any", false, false, false, 18) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 18, $this->source); })()), "url", [], "any", false, false, false, 18)), "html", null, true);
        yield "\">
    <meta property=\"og:type\" content=\"article\">
    <meta property=\"og:site_name\" content=\"QueridoHijo\">
    <meta property=\"article:published_time\" content=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 21, $this->source); })()), "publishedAt", [], "any", false, false, false, 21), "c"), "html", null, true);
        yield "\">
    <meta property=\"article:author\" content=\"";
        // line 22
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 22, $this->source); })()), "author", [], "any", false, false, false, 22)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 22, $this->source); })()), "author", [], "any", false, false, false, 22), "html", null, true)) : ("QueridoHijo"));
        yield "\">
    <meta property=\"article:section\" content=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 23, $this->source); })()), "category", [], "any", false, false, false, 23), "html", null, true);
        yield "\">
    ";
        // line 24
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 24, $this->source); })()), "metaKeywords", [], "any", false, false, false, 24)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 25
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 25, $this->source); })()), "metaKeywords", [], "any", false, false, false, 25));
            foreach ($context['_seq'] as $context["_key"] => $context["keyword"]) {
                // line 26
                yield "            <meta property=\"article:tag\" content=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["keyword"], "html", null, true);
                yield "\">
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['keyword'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 28
            yield "    ";
        }
        // line 29
        yield "
    ";
        // line 31
        yield "    <meta name=\"twitter:card\" content=\"summary_large_image\">
    <meta name=\"twitter:title\" content=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 32, $this->source); })()), "title", [], "any", false, false, false, 32), "html", null, true);
        yield "\">
    <meta name=\"twitter:description\" content=\"";
        // line 33
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 33, $this->source); })()), "excerpt", [], "any", false, false, false, 33)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 33, $this->source); })()), "excerpt", [], "any", false, false, false, 33), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 33, $this->source); })()), "metaDescription", [], "any", false, false, false, 33), "html", null, true)));
        yield "\">
    <meta name=\"twitter:image\" content=\"";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 34, $this->source); })()), "request", [], "any", false, false, false, 34), "schemeAndHttpHost", [], "any", false, false, false, 34) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 34, $this->source); })()), "imagePath", [], "any", false, false, false, 34)), "html", null, true);
        yield "\">

    ";
        // line 37
        yield "    <script type=\"application/ld+json\">
    {
      \"@context\": \"https://schema.org\",
      \"@type\": \"Article\",
      \"headline\": \"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 41, $this->source); })()), "title", [], "any", false, false, false, 41), "js"), "html", null, true);
        yield "\",
      \"image\": \"";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 42, $this->source); })()), "request", [], "any", false, false, false, 42), "schemeAndHttpHost", [], "any", false, false, false, 42) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 42, $this->source); })()), "imagePath", [], "any", false, false, false, 42)), "html", null, true);
        yield "\",
      \"datePublished\": \"";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 43, $this->source); })()), "publishedAt", [], "any", false, false, false, 43), "c"), "html", null, true);
        yield "\",
      \"dateModified\": \"";
        // line 44
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 44, $this->source); })()), "updatedAt", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 44, $this->source); })()), "updatedAt", [], "any", false, false, false, 44), "c"), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 44, $this->source); })()), "publishedAt", [], "any", false, false, false, 44), "c"), "html", null, true)));
        yield "\",
      \"author\": {
        \"@type\": \"Organization\",
        \"name\": \"";
        // line 47
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 47, $this->source); })()), "author", [], "any", false, false, false, 47)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 47, $this->source); })()), "author", [], "any", false, false, false, 47), "html", null, true)) : ("QueridoHijo"));
        yield "\"
      },
      \"publisher\": {
        \"@type\": \"Organization\",
        \"name\": \"QueridoHijo\",
        \"logo\": {
          \"@type\": \"ImageObject\",
          \"url\": \"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 54, $this->source); })()), "request", [], "any", false, false, false, 54), "schemeAndHttpHost", [], "any", false, false, false, 54), "html", null, true);
        yield "/images/logo.png\"
        }
      },
      \"description\": \"";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 57, $this->source); })()), "excerpt", [], "any", false, false, false, 57)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 57, $this->source); })()), "excerpt", [], "any", false, false, false, 57)) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 57, $this->source); })()), "metaDescription", [], "any", false, false, false, 57))), "js"), "html", null, true);
        yield "\"
    }
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 62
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

        // line 63
        yield "<div class=\"bg-gray-50 min-h-screen\">
    ";
        // line 65
        yield "    <div class=\"bg-white border-b\">
        <div class=\"container mx-auto px-4 py-4\">
            <nav class=\"flex items-center text-sm text-gray-600\">
                <a href=\"";
        // line 68
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"hover:text-primary-600\">Inicio</a>
                <span class=\"mx-2\">/</span>
                <a href=\"";
        // line 70
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_index");
        yield "\" class=\"hover:text-primary-600\">Blog</a>
                <span class=\"mx-2\">/</span>
                <a href=\"";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_category", ["categorySlug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 72, $this->source); })()), "categorySlug", [], "any", false, false, false, 72)]), "html", null, true);
        yield "\" class=\"hover:text-primary-600\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 72, $this->source); })()), "category", [], "any", false, false, false, 72), "html", null, true);
        yield "</a>
                <span class=\"mx-2\">/</span>
                <span class=\"text-gray-900 truncate\">";
        // line 74
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 74, $this->source); })()), "title", [], "any", false, false, false, 74), 0, 50), "html", null, true);
        yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 74, $this->source); })()), "title", [], "any", false, false, false, 74)) > 50)) ? ("...") : (""));
        yield "</span>
            </nav>
        </div>
    </div>

    ";
        // line 80
        yield "    <div class=\"container mx-auto px-4 py-8 md:py-12\">
        <div class=\"max-w-4xl mx-auto\">
            ";
        // line 83
        yield "            <article class=\"bg-white rounded-lg shadow-lg overflow-hidden\">
                ";
        // line 85
        yield "                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 85, $this->source); })()), "imagePath", [], "any", false, false, false, 85)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 86
            yield "                <div class=\"w-full h-96 overflow-hidden\">
                    <img src=\"";
            // line 87
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 87, $this->source); })()), "imagePath", [], "any", false, false, false, 87), "html", null, true);
            yield "\" alt=\"";
            yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 87, $this->source); })()), "imageAlt", [], "any", false, false, false, 87)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 87, $this->source); })()), "imageAlt", [], "any", false, false, false, 87), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 87, $this->source); })()), "title", [], "any", false, false, false, 87), "html", null, true)));
            yield "\" class=\"w-full h-full object-cover\">
                </div>
                ";
        }
        // line 90
        yield "
                <div class=\"p-6 md:p-10\">
                    ";
        // line 93
        yield "                    <div class=\"flex items-center gap-4 text-sm text-gray-600 mb-4\">
                        <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800\">
                            ";
        // line 95
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 95, $this->source); })()), "category", [], "any", false, false, false, 95), "html", null, true);
        yield "
                        </span>
                        <span>";
        // line 97
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 97, $this->source); })()), "publishedAt", [], "any", false, false, false, 97), "d/m/Y"), "html", null, true);
        yield "</span>
                        <span>•</span>
                        <span>Por ";
        // line 99
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 99, $this->source); })()), "author", [], "any", false, false, false, 99)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 99, $this->source); })()), "author", [], "any", false, false, false, 99), "html", null, true)) : ("QueridoHijo"));
        yield "</span>
                        <span>•</span>
                        <span>";
        // line 101
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 101, $this->source); })()), "views", [], "any", false, false, false, 101), "html", null, true);
        yield " vistas</span>
                    </div>

                    ";
        // line 105
        yield "                    <h1 class=\"text-3xl md:text-4xl font-bold text-gray-900 mb-6\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 105, $this->source); })()), "title", [], "any", false, false, false, 105), "html", null, true);
        yield "</h1>

                    ";
        // line 108
        yield "                    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 108, $this->source); })()), "excerpt", [], "any", false, false, false, 108)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 109
            yield "                    <div class=\"text-xl text-gray-700 mb-8 pb-8 border-b border-gray-200 italic\">
                        ";
            // line 110
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 110, $this->source); })()), "excerpt", [], "any", false, false, false, 110), "html", null, true);
            yield "
                    </div>
                    ";
        }
        // line 113
        yield "
                    ";
        // line 115
        yield "                    <div class=\"blog-content text-lg\">
                        ";
        // line 116
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 116, $this->source); })()), "content", [], "any", false, false, false, 116);
        yield "
                    </div>

                    ";
        // line 120
        yield "                    <div class=\"mt-12 pt-8 border-t border-gray-200\">
                        <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Compartir este artículo</h3>
                        <div class=\"flex gap-3\">
                            <a href=\"https://www.facebook.com/sharer/sharer.php?u=";
        // line 123
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 123, $this->source); })()), "request", [], "any", false, false, false, 123), "schemeAndHttpHost", [], "any", false, false, false, 123) . Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 123, $this->source); })()), "url", [], "any", false, false, false, 123))), "html", null, true);
        yield "\"
                               target=\"_blank\"
                               class=\"inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition\">
                                📘 Facebook
                            </a>
                            <a href=\"https://twitter.com/intent/tweet?url=";
        // line 128
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 128, $this->source); })()), "request", [], "any", false, false, false, 128), "schemeAndHttpHost", [], "any", false, false, false, 128) . Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 128, $this->source); })()), "url", [], "any", false, false, false, 128))), "html", null, true);
        yield "&text=";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 128, $this->source); })()), "title", [], "any", false, false, false, 128)), "html", null, true);
        yield "\"
                               target=\"_blank\"
                               class=\"inline-flex items-center gap-2 px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition\">
                                🐦 Twitter
                            </a>
                            <a href=\"https://wa.me/?text=";
        // line 133
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 133, $this->source); })()), "title", [], "any", false, false, false, 133)), "html", null, true);
        yield "%20";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 133, $this->source); })()), "request", [], "any", false, false, false, 133), "schemeAndHttpHost", [], "any", false, false, false, 133) . Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 133, $this->source); })()), "url", [], "any", false, false, false, 133))), "html", null, true);
        yield "\"
                               target=\"_blank\"
                               class=\"inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition\">
                                💬 WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            ";
        // line 144
        yield "            ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["similarArticles"]) || array_key_exists("similarArticles", $context) ? $context["similarArticles"] : (function () { throw new RuntimeError('Variable "similarArticles" does not exist.', 144, $this->source); })())) > 0)) {
            // line 145
            yield "            <div class=\"mt-12\">
                <h2 class=\"text-2xl font-bold text-gray-900 mb-6\">Artículos relacionados</h2>
                <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
                    ";
            // line 148
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["similarArticles"]) || array_key_exists("similarArticles", $context) ? $context["similarArticles"] : (function () { throw new RuntimeError('Variable "similarArticles" does not exist.', 148, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["similar"]) {
                // line 149
                yield "                    <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_blog_show", ["categorySlug" => CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "categorySlug", [], "any", false, false, false, 149), "slug" => CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "slug", [], "any", false, false, false, 149)]), "html", null, true);
                yield "\"
                       class=\"block bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden\">
                        ";
                // line 151
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "imagePath", [], "any", false, false, false, 151)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 152
                    yield "                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "imagePath", [], "any", false, false, false, 152), "html", null, true);
                    yield "\" alt=\"";
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "imageAlt", [], "any", false, false, false, 152)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "imageAlt", [], "any", false, false, false, 152), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "title", [], "any", false, false, false, 152), "html", null, true)));
                    yield "\" class=\"w-full h-48 object-cover\">
                        ";
                }
                // line 154
                yield "                        <div class=\"p-4\">
                            <h3 class=\"font-semibold text-gray-900 mb-2 line-clamp-2\">";
                // line 155
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "title", [], "any", false, false, false, 155), "html", null, true);
                yield "</h3>
                            <p class=\"text-sm text-gray-600 line-clamp-2\">";
                // line 156
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "excerpt", [], "any", false, false, false, 156), "html", null, true);
                yield "</p>
                            <div class=\"text-xs text-gray-500 mt-2\">";
                // line 157
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["similar"], "publishedAt", [], "any", false, false, false, 157), "d/m/Y"), "html", null, true);
                yield "</div>
                        </div>
                    </a>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['similar'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 161
            yield "                </div>
            </div>
            ";
        }
        // line 164
        yield "
            ";
        // line 166
        yield "            <div class=\"mt-12 bg-gradient-to-r from-primary-50 to-blue-50 rounded-lg shadow-lg p-8 text-center\">
                <h2 class=\"text-2xl font-bold text-gray-900 mb-4\">¿Necesitas un cuidador de confianza?</h2>
                <p class=\"text-gray-700 mb-6\">
                    En QueridoHijo conectamos familias con cuidadores profesionales verificados para el cuidado de tus seres queridos.
                </p>
                <a href=\"";
        // line 171
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_family_caregivers");
        yield "\" class=\"inline-block px-8 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold\">
                    Encontrar un cuidador
                </a>
            </div>
        </div>
    </div>
</div>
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
        return "blog/show.html.twig";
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
        return array (  480 => 171,  473 => 166,  470 => 164,  465 => 161,  455 => 157,  451 => 156,  447 => 155,  444 => 154,  436 => 152,  434 => 151,  428 => 149,  424 => 148,  419 => 145,  416 => 144,  401 => 133,  391 => 128,  383 => 123,  378 => 120,  372 => 116,  369 => 115,  366 => 113,  360 => 110,  357 => 109,  354 => 108,  348 => 105,  342 => 101,  337 => 99,  332 => 97,  327 => 95,  323 => 93,  319 => 90,  311 => 87,  308 => 86,  305 => 85,  302 => 83,  298 => 80,  289 => 74,  282 => 72,  277 => 70,  272 => 68,  267 => 65,  264 => 63,  251 => 62,  236 => 57,  230 => 54,  220 => 47,  214 => 44,  210 => 43,  206 => 42,  202 => 41,  196 => 37,  191 => 34,  187 => 33,  183 => 32,  180 => 31,  177 => 29,  174 => 28,  165 => 26,  160 => 25,  158 => 24,  154 => 23,  150 => 22,  146 => 21,  140 => 18,  136 => 17,  132 => 16,  127 => 15,  122 => 12,  117 => 11,  111 => 9,  109 => 8,  104 => 7,  102 => 6,  89 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base_with_nav.html.twig' %}

{% block title %}{{ article.title }} - Blog QueridoHijo{% endblock %}

{% block meta_tags %}
    {# Meta SEO #}
    <meta name=\"description\" content=\"{{ article.metaDescription ?: article.excerpt }}\">
    {% if article.metaKeywords %}
        <meta name=\"keywords\" content=\"{{ article.metaKeywords|join(', ') }}\">
    {% endif %}
    <meta name=\"author\" content=\"{{ article.author ?: 'QueridoHijo' }}\">
    <link rel=\"canonical\" href=\"{{ app.request.schemeAndHttpHost ~ article.url }}\">

    {# Open Graph tags #}
    <meta property=\"og:title\" content=\"{{ article.title }}\">
    <meta property=\"og:description\" content=\"{{ article.excerpt ?: article.metaDescription }}\">
    <meta property=\"og:image\" content=\"{{ app.request.schemeAndHttpHost ~ article.imagePath }}\">
    <meta property=\"og:url\" content=\"{{ app.request.schemeAndHttpHost ~ article.url }}\">
    <meta property=\"og:type\" content=\"article\">
    <meta property=\"og:site_name\" content=\"QueridoHijo\">
    <meta property=\"article:published_time\" content=\"{{ article.publishedAt|date('c') }}\">
    <meta property=\"article:author\" content=\"{{ article.author ?: 'QueridoHijo' }}\">
    <meta property=\"article:section\" content=\"{{ article.category }}\">
    {% if article.metaKeywords %}
        {% for keyword in article.metaKeywords %}
            <meta property=\"article:tag\" content=\"{{ keyword }}\">
        {% endfor %}
    {% endif %}

    {# Twitter Card tags #}
    <meta name=\"twitter:card\" content=\"summary_large_image\">
    <meta name=\"twitter:title\" content=\"{{ article.title }}\">
    <meta name=\"twitter:description\" content=\"{{ article.excerpt ?: article.metaDescription }}\">
    <meta name=\"twitter:image\" content=\"{{ app.request.schemeAndHttpHost ~ article.imagePath }}\">

    {# Schema.org JSON-LD #}
    <script type=\"application/ld+json\">
    {
      \"@context\": \"https://schema.org\",
      \"@type\": \"Article\",
      \"headline\": \"{{ article.title|e('js') }}\",
      \"image\": \"{{ app.request.schemeAndHttpHost ~ article.imagePath }}\",
      \"datePublished\": \"{{ article.publishedAt|date('c') }}\",
      \"dateModified\": \"{{ article.updatedAt ? article.updatedAt|date('c') : article.publishedAt|date('c') }}\",
      \"author\": {
        \"@type\": \"Organization\",
        \"name\": \"{{ article.author ?: 'QueridoHijo' }}\"
      },
      \"publisher\": {
        \"@type\": \"Organization\",
        \"name\": \"QueridoHijo\",
        \"logo\": {
          \"@type\": \"ImageObject\",
          \"url\": \"{{ app.request.schemeAndHttpHost }}/images/logo.png\"
        }
      },
      \"description\": \"{{ (article.excerpt ?: article.metaDescription)|e('js') }}\"
    }
    </script>
{% endblock %}

{% block content %}
<div class=\"bg-gray-50 min-h-screen\">
    {# Breadcrumb #}
    <div class=\"bg-white border-b\">
        <div class=\"container mx-auto px-4 py-4\">
            <nav class=\"flex items-center text-sm text-gray-600\">
                <a href=\"{{ path('app_home') }}\" class=\"hover:text-primary-600\">Inicio</a>
                <span class=\"mx-2\">/</span>
                <a href=\"{{ path('app_blog_index') }}\" class=\"hover:text-primary-600\">Blog</a>
                <span class=\"mx-2\">/</span>
                <a href=\"{{ path('app_blog_category', {categorySlug: article.categorySlug}) }}\" class=\"hover:text-primary-600\">{{ article.category }}</a>
                <span class=\"mx-2\">/</span>
                <span class=\"text-gray-900 truncate\">{{ article.title|slice(0, 50) }}{{ article.title|length > 50 ? '...' : '' }}</span>
            </nav>
        </div>
    </div>

    {# Article Content #}
    <div class=\"container mx-auto px-4 py-8 md:py-12\">
        <div class=\"max-w-4xl mx-auto\">
            {# Header #}
            <article class=\"bg-white rounded-lg shadow-lg overflow-hidden\">
                {# Image principale #}
                {% if article.imagePath %}
                <div class=\"w-full h-96 overflow-hidden\">
                    <img src=\"{{ article.imagePath }}\" alt=\"{{ article.imageAlt ?: article.title }}\" class=\"w-full h-full object-cover\">
                </div>
                {% endif %}

                <div class=\"p-6 md:p-10\">
                    {# Meta info #}
                    <div class=\"flex items-center gap-4 text-sm text-gray-600 mb-4\">
                        <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800\">
                            {{ article.category }}
                        </span>
                        <span>{{ article.publishedAt|date('d/m/Y') }}</span>
                        <span>•</span>
                        <span>Por {{ article.author ?: 'QueridoHijo' }}</span>
                        <span>•</span>
                        <span>{{ article.views }} vistas</span>
                    </div>

                    {# Title #}
                    <h1 class=\"text-3xl md:text-4xl font-bold text-gray-900 mb-6\">{{ article.title }}</h1>

                    {# Excerpt #}
                    {% if article.excerpt %}
                    <div class=\"text-xl text-gray-700 mb-8 pb-8 border-b border-gray-200 italic\">
                        {{ article.excerpt }}
                    </div>
                    {% endif %}

                    {# Content #}
                    <div class=\"blog-content text-lg\">
                        {{ article.content|raw }}
                    </div>

                    {# Share buttons #}
                    <div class=\"mt-12 pt-8 border-t border-gray-200\">
                        <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Compartir este artículo</h3>
                        <div class=\"flex gap-3\">
                            <a href=\"https://www.facebook.com/sharer/sharer.php?u={{ app.request.schemeAndHttpHost ~ article.url|url_encode }}\"
                               target=\"_blank\"
                               class=\"inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition\">
                                📘 Facebook
                            </a>
                            <a href=\"https://twitter.com/intent/tweet?url={{ app.request.schemeAndHttpHost ~ article.url|url_encode }}&text={{ article.title|url_encode }}\"
                               target=\"_blank\"
                               class=\"inline-flex items-center gap-2 px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition\">
                                🐦 Twitter
                            </a>
                            <a href=\"https://wa.me/?text={{ article.title|url_encode }}%20{{ app.request.schemeAndHttpHost ~ article.url|url_encode }}\"
                               target=\"_blank\"
                               class=\"inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition\">
                                💬 WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            {# Similar articles #}
            {% if similarArticles|length > 0 %}
            <div class=\"mt-12\">
                <h2 class=\"text-2xl font-bold text-gray-900 mb-6\">Artículos relacionados</h2>
                <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">
                    {% for similar in similarArticles %}
                    <a href=\"{{ path('app_blog_show', {categorySlug: similar.categorySlug, slug: similar.slug}) }}\"
                       class=\"block bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden\">
                        {% if similar.imagePath %}
                        <img src=\"{{ similar.imagePath }}\" alt=\"{{ similar.imageAlt ?: similar.title }}\" class=\"w-full h-48 object-cover\">
                        {% endif %}
                        <div class=\"p-4\">
                            <h3 class=\"font-semibold text-gray-900 mb-2 line-clamp-2\">{{ similar.title }}</h3>
                            <p class=\"text-sm text-gray-600 line-clamp-2\">{{ similar.excerpt }}</p>
                            <div class=\"text-xs text-gray-500 mt-2\">{{ similar.publishedAt|date('d/m/Y') }}</div>
                        </div>
                    </a>
                    {% endfor %}
                </div>
            </div>
            {% endif %}

            {# CTA #}
            <div class=\"mt-12 bg-gradient-to-r from-primary-50 to-blue-50 rounded-lg shadow-lg p-8 text-center\">
                <h2 class=\"text-2xl font-bold text-gray-900 mb-4\">¿Necesitas un cuidador de confianza?</h2>
                <p class=\"text-gray-700 mb-6\">
                    En QueridoHijo conectamos familias con cuidadores profesionales verificados para el cuidado de tus seres queridos.
                </p>
                <a href=\"{{ path('app_family_caregivers') }}\" class=\"inline-block px-8 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold\">
                    Encontrar un cuidador
                </a>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "blog/show.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/blog/show.html.twig");
    }
}
