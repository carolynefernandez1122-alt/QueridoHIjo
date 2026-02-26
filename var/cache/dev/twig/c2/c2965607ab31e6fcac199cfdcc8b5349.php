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

/* blog/preview.html.twig */
class __TwigTemplate_55c4371256ba045d16b55e3e8f4d326f extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/preview.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "blog/preview.html.twig"));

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

        yield "Preview: ";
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
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<div class=\"bg-gray-50 min-h-screen\">
    ";
        // line 8
        yield "    <div class=\"bg-yellow-500 text-white py-3\">
        <div class=\"container mx-auto px-4 text-center\">
            <div class=\"flex items-center justify-center gap-3\">
                <span class=\"text-2xl\">👁️</span>
                <div>
                    <div class=\"font-bold\">MODO PREVIEW - Artículo no publicado</div>
                    <div class=\"text-sm\">Este artículo está pendiente de validación</div>
                </div>
            </div>
        </div>
    </div>

    ";
        // line 21
        yield "    <div class=\"container mx-auto px-4 py-4\">
        <div class=\"max-w-4xl mx-auto\">
            ";
        // line 23
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 23, $this->source); })()), "status", [], "any", false, false, false, 23) == "draft")) {
            // line 24
            yield "            <div class=\"bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded\">
                <div class=\"flex items-center\">
                    <span class=\"text-2xl mr-3\">⏳</span>
                    <div>
                        <p class=\"font-semibold text-yellow-800\">Pendiente de validación</p>
                        <p class=\"text-sm text-yellow-700\">Este artículo espera aprobación para ser publicado a las 10h.</p>
                    </div>
                </div>
            </div>
            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 33
(isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 33, $this->source); })()), "status", [], "any", false, false, false, 33) == "approved")) {
            // line 34
            yield "            <div class=\"bg-green-50 border-l-4 border-green-400 p-4 rounded\">
                <div class=\"flex items-center\">
                    <span class=\"text-2xl mr-3\">✅</span>
                    <div>
                        <p class=\"font-semibold text-green-800\">Aprobado</p>
                        <p class=\"text-sm text-green-700\">Este artículo será publicado automáticamente a las 10h.</p>
                    </div>
                </div>
            </div>
            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 43
(isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 43, $this->source); })()), "status", [], "any", false, false, false, 43) == "rejected")) {
            // line 44
            yield "            <div class=\"bg-red-50 border-l-4 border-red-400 p-4 rounded\">
                <div class=\"flex items-center\">
                    <span class=\"text-2xl mr-3\">❌</span>
                    <div>
                        <p class=\"font-semibold text-red-800\">Rechazado</p>
                        <p class=\"text-sm text-red-700\">Este artículo ha sido rechazado y no será publicado.</p>
                    </div>
                </div>
            </div>
            ";
        }
        // line 54
        yield "        </div>
    </div>

    ";
        // line 58
        yield "    <div class=\"container mx-auto px-4 py-8\">
        <div class=\"max-w-4xl mx-auto\">
            ";
        // line 61
        yield "            <article class=\"bg-white rounded-lg shadow-lg overflow-hidden\">
                ";
        // line 63
        yield "                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 63, $this->source); })()), "imagePath", [], "any", false, false, false, 63)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 64
            yield "                <div class=\"w-full h-96 overflow-hidden\">
                    <img src=\"";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 65, $this->source); })()), "imagePath", [], "any", false, false, false, 65), "html", null, true);
            yield "\" alt=\"";
            yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 65, $this->source); })()), "imageAlt", [], "any", false, false, false, 65)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 65, $this->source); })()), "imageAlt", [], "any", false, false, false, 65), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 65, $this->source); })()), "title", [], "any", false, false, false, 65), "html", null, true)));
            yield "\" class=\"w-full h-full object-cover\">
                </div>
                ";
        }
        // line 68
        yield "
                <div class=\"p-6 md:p-10\">
                    ";
        // line 71
        yield "                    <div class=\"flex items-center gap-4 text-sm text-gray-600 mb-4\">
                        <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800\">
                            ";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 73, $this->source); })()), "category", [], "any", false, false, false, 73), "html", null, true);
        yield "
                        </span>
                        <span>";
        // line 75
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 75, $this->source); })()), "publishedAt", [], "any", false, false, false, 75)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 75, $this->source); })()), "publishedAt", [], "any", false, false, false, 75), "d/m/Y"), "html", null, true)) : ("Fecha pendiente"));
        yield "</span>
                        <span>•</span>
                        <span>Por ";
        // line 77
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 77, $this->source); })()), "author", [], "any", false, false, false, 77)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 77, $this->source); })()), "author", [], "any", false, false, false, 77), "html", null, true)) : ("QueridoHijo Blog"));
        yield "</span>
                    </div>

                    ";
        // line 81
        yield "                    <h1 class=\"text-3xl md:text-4xl font-bold text-gray-900 mb-6\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 81, $this->source); })()), "title", [], "any", false, false, false, 81), "html", null, true);
        yield "</h1>

                    ";
        // line 84
        yield "                    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 84, $this->source); })()), "excerpt", [], "any", false, false, false, 84)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 85
            yield "                    <div class=\"text-xl text-gray-700 mb-8 pb-8 border-b border-gray-200 italic\">
                        ";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 86, $this->source); })()), "excerpt", [], "any", false, false, false, 86), "html", null, true);
            yield "
                    </div>
                    ";
        }
        // line 89
        yield "
                    ";
        // line 91
        yield "                    <div class=\"prose prose-lg max-w-none\">
                        ";
        // line 92
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 92, $this->source); })()), "content", [], "any", false, false, false, 92);
        yield "
                    </div>

                    ";
        // line 96
        yield "                    <div class=\"mt-12 pt-8 border-t border-gray-200 bg-gray-50 p-6 rounded-lg\">
                        <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Meta información SEO</h3>

                        <div class=\"space-y-3 text-sm\">
                            <div>
                                <span class=\"font-medium text-gray-700\">Meta Description:</span>
                                <p class=\"text-gray-600 mt-1\">";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 102, $this->source); })()), "metaDescription", [], "any", false, false, false, 102), "html", null, true);
        yield "</p>
                            </div>

                            ";
        // line 105
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 105, $this->source); })()), "metaKeywords", [], "any", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 106
            yield "                            <div>
                                <span class=\"font-medium text-gray-700\">Meta Keywords:</span>
                                <div class=\"flex flex-wrap gap-2 mt-2\">
                                    ";
            // line 109
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 109, $this->source); })()), "metaKeywords", [], "any", false, false, false, 109));
            foreach ($context['_seq'] as $context["_key"] => $context["keyword"]) {
                // line 110
                yield "                                    <span class=\"px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["keyword"], "html", null, true);
                yield "</span>
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['keyword'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 112
            yield "                                </div>
                            </div>
                            ";
        }
        // line 115
        yield "
                            <div>
                                <span class=\"font-medium text-gray-700\">Image Alt:</span>
                                <p class=\"text-gray-600 mt-1\">";
        // line 118
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 118, $this->source); })()), "imageAlt", [], "any", false, false, false, 118)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 118, $this->source); })()), "imageAlt", [], "any", false, false, false, 118), "html", null, true)) : ("No definido"));
        yield "</p>
                            </div>
                        </div>
                    </div>

                    ";
        // line 124
        yield "                    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 124, $this->source); })()), "facebookPostContent", [], "any", false, false, false, 124)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 125
            yield "                    <div class=\"mt-6 pt-8 border-t border-gray-200 bg-blue-50 p-6 rounded-lg\">
                        <h3 class=\"text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2\">
                            <span class=\"text-xl\">📘</span> Post Facebook
                        </h3>
                        <div class=\"bg-white p-4 rounded border border-blue-200\">
                            <p class=\"text-gray-800 whitespace-pre-line\">";
            // line 130
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 130, $this->source); })()), "facebookPostContent", [], "any", false, false, false, 130), "html", null, true);
            yield "</p>
                            <div class=\"mt-3 text-sm text-blue-600\">
                                ";
            // line 132
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 132, $this->source); })()), "request", [], "any", false, false, false, 132), "schemeAndHttpHost", [], "any", false, false, false, 132), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 132, $this->source); })()), "url", [], "any", false, false, false, 132), "html", null, true);
            yield "
                            </div>
                        </div>
                    </div>
                    ";
        }
        // line 137
        yield "                </div>
            </article>

            ";
        // line 141
        yield "            ";
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 141, $this->source); })()), "status", [], "any", false, false, false, 141) == "draft")) {
            // line 142
            yield "            <div class=\"mt-8 bg-white rounded-lg shadow-lg p-6 text-center\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Validar este artículo</h3>
                <p class=\"text-gray-600 mb-6\">Este artículo ha sido generado automáticamente por IA. Revisa el contenido y decide si publicarlo.</p>

                <div class=\"flex gap-4 justify-center\">
                    <form action=\"";
            // line 147
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("api_blog_approve", ["token" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 147, $this->source); })()), "validationToken", [], "any", false, false, false, 147)]), "html", null, true);
            yield "\" method=\"POST\">
                        <button type=\"submit\" class=\"px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center gap-2\">
                            ✅ Aprobar y publicar
                        </button>
                    </form>

                    <form action=\"";
            // line 153
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("api_blog_reject", ["token" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 153, $this->source); })()), "validationToken", [], "any", false, false, false, 153)]), "html", null, true);
            yield "\" method=\"POST\">
                        <button type=\"submit\" class=\"px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold flex items-center gap-2\">
                            ❌ Rechazar
                        </button>
                    </form>
                </div>
            </div>
            ";
        }
        // line 161
        yield "        </div>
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
        return "blog/preview.html.twig";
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
        return array (  354 => 161,  343 => 153,  334 => 147,  327 => 142,  324 => 141,  319 => 137,  310 => 132,  305 => 130,  298 => 125,  295 => 124,  287 => 118,  282 => 115,  277 => 112,  268 => 110,  264 => 109,  259 => 106,  257 => 105,  251 => 102,  243 => 96,  237 => 92,  234 => 91,  231 => 89,  225 => 86,  222 => 85,  219 => 84,  213 => 81,  207 => 77,  202 => 75,  197 => 73,  193 => 71,  189 => 68,  181 => 65,  178 => 64,  175 => 63,  172 => 61,  168 => 58,  163 => 54,  151 => 44,  149 => 43,  138 => 34,  136 => 33,  125 => 24,  123 => 23,  119 => 21,  105 => 8,  102 => 6,  89 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Preview: {{ article.title }} - Blog QueridoHijo{% endblock %}

{% block body %}
<div class=\"bg-gray-50 min-h-screen\">
    {# Banner de preview #}
    <div class=\"bg-yellow-500 text-white py-3\">
        <div class=\"container mx-auto px-4 text-center\">
            <div class=\"flex items-center justify-center gap-3\">
                <span class=\"text-2xl\">👁️</span>
                <div>
                    <div class=\"font-bold\">MODO PREVIEW - Artículo no publicado</div>
                    <div class=\"text-sm\">Este artículo está pendiente de validación</div>
                </div>
            </div>
        </div>
    </div>

    {# Status Badge #}
    <div class=\"container mx-auto px-4 py-4\">
        <div class=\"max-w-4xl mx-auto\">
            {% if article.status == 'draft' %}
            <div class=\"bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded\">
                <div class=\"flex items-center\">
                    <span class=\"text-2xl mr-3\">⏳</span>
                    <div>
                        <p class=\"font-semibold text-yellow-800\">Pendiente de validación</p>
                        <p class=\"text-sm text-yellow-700\">Este artículo espera aprobación para ser publicado a las 10h.</p>
                    </div>
                </div>
            </div>
            {% elseif article.status == 'approved' %}
            <div class=\"bg-green-50 border-l-4 border-green-400 p-4 rounded\">
                <div class=\"flex items-center\">
                    <span class=\"text-2xl mr-3\">✅</span>
                    <div>
                        <p class=\"font-semibold text-green-800\">Aprobado</p>
                        <p class=\"text-sm text-green-700\">Este artículo será publicado automáticamente a las 10h.</p>
                    </div>
                </div>
            </div>
            {% elseif article.status == 'rejected' %}
            <div class=\"bg-red-50 border-l-4 border-red-400 p-4 rounded\">
                <div class=\"flex items-center\">
                    <span class=\"text-2xl mr-3\">❌</span>
                    <div>
                        <p class=\"font-semibold text-red-800\">Rechazado</p>
                        <p class=\"text-sm text-red-700\">Este artículo ha sido rechazado y no será publicado.</p>
                    </div>
                </div>
            </div>
            {% endif %}
        </div>
    </div>

    {# Article Content #}
    <div class=\"container mx-auto px-4 py-8\">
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
                        <span>{{ article.publishedAt ? article.publishedAt|date('d/m/Y') : 'Fecha pendiente' }}</span>
                        <span>•</span>
                        <span>Por {{ article.author ?: 'QueridoHijo Blog' }}</span>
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
                    <div class=\"prose prose-lg max-w-none\">
                        {{ article.content|raw }}
                    </div>

                    {# Meta SEO info (visible en preview) #}
                    <div class=\"mt-12 pt-8 border-t border-gray-200 bg-gray-50 p-6 rounded-lg\">
                        <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Meta información SEO</h3>

                        <div class=\"space-y-3 text-sm\">
                            <div>
                                <span class=\"font-medium text-gray-700\">Meta Description:</span>
                                <p class=\"text-gray-600 mt-1\">{{ article.metaDescription }}</p>
                            </div>

                            {% if article.metaKeywords %}
                            <div>
                                <span class=\"font-medium text-gray-700\">Meta Keywords:</span>
                                <div class=\"flex flex-wrap gap-2 mt-2\">
                                    {% for keyword in article.metaKeywords %}
                                    <span class=\"px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs\">{{ keyword }}</span>
                                    {% endfor %}
                                </div>
                            </div>
                            {% endif %}

                            <div>
                                <span class=\"font-medium text-gray-700\">Image Alt:</span>
                                <p class=\"text-gray-600 mt-1\">{{ article.imageAlt ?: 'No definido' }}</p>
                            </div>
                        </div>
                    </div>

                    {# Facebook Post Preview #}
                    {% if article.facebookPostContent %}
                    <div class=\"mt-6 pt-8 border-t border-gray-200 bg-blue-50 p-6 rounded-lg\">
                        <h3 class=\"text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2\">
                            <span class=\"text-xl\">📘</span> Post Facebook
                        </h3>
                        <div class=\"bg-white p-4 rounded border border-blue-200\">
                            <p class=\"text-gray-800 whitespace-pre-line\">{{ article.facebookPostContent }}</p>
                            <div class=\"mt-3 text-sm text-blue-600\">
                                {{ app.request.schemeAndHttpHost }}{{ article.url }}
                            </div>
                        </div>
                    </div>
                    {% endif %}
                </div>
            </article>

            {# Action Buttons (si todavía está en draft) #}
            {% if article.status == 'draft' %}
            <div class=\"mt-8 bg-white rounded-lg shadow-lg p-6 text-center\">
                <h3 class=\"text-lg font-semibold text-gray-900 mb-4\">Validar este artículo</h3>
                <p class=\"text-gray-600 mb-6\">Este artículo ha sido generado automáticamente por IA. Revisa el contenido y decide si publicarlo.</p>

                <div class=\"flex gap-4 justify-center\">
                    <form action=\"{{ path('api_blog_approve', {token: article.validationToken}) }}\" method=\"POST\">
                        <button type=\"submit\" class=\"px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center gap-2\">
                            ✅ Aprobar y publicar
                        </button>
                    </form>

                    <form action=\"{{ path('api_blog_reject', {token: article.validationToken}) }}\" method=\"POST\">
                        <button type=\"submit\" class=\"px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold flex items-center gap-2\">
                            ❌ Rechazar
                        </button>
                    </form>
                </div>
            </div>
            {% endif %}
        </div>
    </div>
</div>
{% endblock %}
", "blog/preview.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/blog/preview.html.twig");
    }
}
