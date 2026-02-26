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

/* registration/_step_layout.html.twig */
class __TwigTemplate_de87a27e87a278fcc16a3a918171e873 extends Template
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
            'form_content' => [$this, 'block_form_content'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/_step_layout.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/_step_layout.html.twig"));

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
        yield "<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-2xl mx-auto\">
        <!-- Header -->
        <div class=\"text-center mb-8\">
            <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-2xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-3xl font-bold text-gray-900\">";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 9, $this->source); })()), "html", null, true);
        yield "</h1>
        </div>

        <!-- Progress Steps -->
        <div class=\"flex items-center justify-center mb-8\">
            ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(range(1, (isset($context["totalSteps"]) || array_key_exists("totalSteps", $context) ? $context["totalSteps"] : (function () { throw new RuntimeError('Variable "totalSteps" does not exist.', 14, $this->source); })())));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
            // line 15
            yield "                <div class=\"flex items-center ";
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 15)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "flex-1";
            }
            yield "\">
                    <div class=\"flex flex-col items-center\">
                        <div class=\"w-10 h-10 rounded-full flex items-center justify-center font-semibold
                            ";
            // line 18
            if (($context["i"] < (isset($context["currentStep"]) || array_key_exists("currentStep", $context) ? $context["currentStep"] : (function () { throw new RuntimeError('Variable "currentStep" does not exist.', 18, $this->source); })()))) {
                yield "bg-primary-600 text-white";
            } elseif (($context["i"] == (isset($context["currentStep"]) || array_key_exists("currentStep", $context) ? $context["currentStep"] : (function () { throw new RuntimeError('Variable "currentStep" does not exist.', 18, $this->source); })()))) {
                yield "bg-primary-600 text-white ring-4 ring-primary-200";
            } else {
                yield "bg-gray-200 text-gray-500";
            }
            yield "\">
                            ";
            // line 19
            if (($context["i"] < (isset($context["currentStep"]) || array_key_exists("currentStep", $context) ? $context["currentStep"] : (function () { throw new RuntimeError('Variable "currentStep" does not exist.', 19, $this->source); })()))) {
                // line 20
                yield "                                <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z\" clip-rule=\"evenodd\"></path>
                                </svg>
                            ";
            } else {
                // line 24
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
                yield "
                            ";
            }
            // line 26
            yield "                        </div>
                        <span class=\"text-xs mt-1 ";
            // line 27
            if (($context["i"] <= (isset($context["currentStep"]) || array_key_exists("currentStep", $context) ? $context["currentStep"] : (function () { throw new RuntimeError('Variable "currentStep" does not exist.', 27, $this->source); })()))) {
                yield "text-primary-600 font-medium";
            } else {
                yield "text-gray-400";
            }
            yield "\">
                            ";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["steps"]) || array_key_exists("steps", $context) ? $context["steps"] : (function () { throw new RuntimeError('Variable "steps" does not exist.', 28, $this->source); })()), ($context["i"] - 1), [], "array", false, false, false, 28), "html", null, true);
            yield "
                        </span>
                    </div>
                    ";
            // line 31
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 32
                yield "                        <div class=\"flex-1 h-1 mx-2 ";
                if (($context["i"] < (isset($context["currentStep"]) || array_key_exists("currentStep", $context) ? $context["currentStep"] : (function () { throw new RuntimeError('Variable "currentStep" does not exist.', 32, $this->source); })()))) {
                    yield "bg-primary-600";
                } else {
                    yield "bg-gray-200";
                }
                yield "\"></div>
                    ";
            }
            // line 34
            yield "                </div>
            ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 36
        yield "        </div>

        <!-- Form Card -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            ";
        // line 40
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 40, $this->source); })()), "flashes", ["error"], "method", false, false, false, 40));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 41
            yield "                <div class=\"mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    ";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 45
        yield "
            ";
        // line 46
        yield from $this->unwrap()->yieldBlock('form_content', $context, $blocks);
        // line 47
        yield "        </div>

        <p class=\"text-center mt-6 text-gray-600\">
            ¿Ya tienes una cuenta?
            <a href=\"";
        // line 51
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"text-primary-600 hover:text-primary-700 font-semibold\">Inicia sesión</a>
        </p>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 46
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_form_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "form_content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "form_content"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "registration/_step_layout.html.twig";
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
        return array (  238 => 46,  222 => 51,  216 => 47,  214 => 46,  211 => 45,  202 => 42,  199 => 41,  195 => 40,  189 => 36,  174 => 34,  164 => 32,  162 => 31,  156 => 28,  148 => 27,  145 => 26,  139 => 24,  133 => 20,  131 => 19,  121 => 18,  112 => 15,  95 => 14,  87 => 9,  83 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
<div class=\"min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-2xl mx-auto\">
        <!-- Header -->
        <div class=\"text-center mb-8\">
            <a href=\"{{ path('app_home') }}\" class=\"text-2xl font-bold text-primary-600\">👵 QueridoHijo</a>
            <h1 class=\"mt-6 text-3xl font-bold text-gray-900\">{{ title }}</h1>
        </div>

        <!-- Progress Steps -->
        <div class=\"flex items-center justify-center mb-8\">
            {% for i in 1..totalSteps %}
                <div class=\"flex items-center {% if not loop.last %}flex-1{% endif %}\">
                    <div class=\"flex flex-col items-center\">
                        <div class=\"w-10 h-10 rounded-full flex items-center justify-center font-semibold
                            {% if i < currentStep %}bg-primary-600 text-white{% elseif i == currentStep %}bg-primary-600 text-white ring-4 ring-primary-200{% else %}bg-gray-200 text-gray-500{% endif %}\">
                            {% if i < currentStep %}
                                <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z\" clip-rule=\"evenodd\"></path>
                                </svg>
                            {% else %}
                                {{ i }}
                            {% endif %}
                        </div>
                        <span class=\"text-xs mt-1 {% if i <= currentStep %}text-primary-600 font-medium{% else %}text-gray-400{% endif %}\">
                            {{ steps[i-1] }}
                        </span>
                    </div>
                    {% if not loop.last %}
                        <div class=\"flex-1 h-1 mx-2 {% if i < currentStep %}bg-primary-600{% else %}bg-gray-200{% endif %}\"></div>
                    {% endif %}
                </div>
            {% endfor %}
        </div>

        <!-- Form Card -->
        <div class=\"bg-white rounded-xl shadow-lg p-8\">
            {% for message in app.flashes('error') %}
                <div class=\"mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg\">
                    {{ message }}
                </div>
            {% endfor %}

            {% block form_content %}{% endblock %}
        </div>

        <p class=\"text-center mt-6 text-gray-600\">
            ¿Ya tienes una cuenta?
            <a href=\"{{ path('app_login') }}\" class=\"text-primary-600 hover:text-primary-700 font-semibold\">Inicia sesión</a>
        </p>
    </div>
</div>
{% endblock %}
", "registration/_step_layout.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/registration/_step_layout.html.twig");
    }
}
