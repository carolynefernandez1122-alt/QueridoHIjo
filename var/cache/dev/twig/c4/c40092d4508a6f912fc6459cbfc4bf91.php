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

/* caregiver/profile.html.twig */
class __TwigTemplate_5d62c69dffdcdd79d310922f701083be extends Template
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
            'content' => [$this, 'block_content'],
            'page_scripts' => [$this, 'block_page_scripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "caregiver/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/profile.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/profile.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"mb-4 sm:mb-6\">
    <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Mi Perfil</h1>
    <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Gestiona tu información personal y profesional</p>
</div>

<div class=\"space-y-4 sm:space-y-6\">
    <!-- Información Personal -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">👤 Información Personal</h2>
            <button @click=\"editingPersonal = !editingPersonal\" class=\"text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                <span x-show=\"!editingPersonal\">✏️ Editar</span>
                <span x-show=\"editingPersonal\">❌ Cancelar</span>
            </button>
        </div>

        <!-- Vista de lectura -->
        <div x-show=\"!editingPersonal\" class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
            <div class=\"flex items-start gap-3 sm:gap-4 col-span-2\">
                <div class=\"relative flex-shrink-0\">
                    <template x-if=\"'";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 24, $this->source); })()), "profilePicture", [], "any", false, false, false, 24), "html", null, true);
        yield "' && '";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 24, $this->source); })()), "profilePicture", [], "any", false, false, false, 24), "html", null, true);
        yield "' !== '/images/default-avatar.svg'\">
                        <img src=\"";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 25, $this->source); })()), "profilePicture", [], "any", false, false, false, 25), "html", null, true);
        yield "\" alt=\"Foto de perfil\" class=\"w-16 h-16 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-primary-100\">
                    </template>
                    <template x-if=\"!'";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 27, $this->source); })()), "profilePicture", [], "any", false, false, false, 27), "html", null, true);
        yield "' || '";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 27, $this->source); })()), "profilePicture", [], "any", false, false, false, 27), "html", null, true);
        yield "' === '/images/default-avatar.svg'\">
                        <img src=\"/images/default-avatar.svg\" alt=\"Avatar por defecto\" class=\"w-16 h-16 sm:w-24 sm:h-24 rounded-full border-4 border-gray-200\">
                    </template>
                </div>
                <div class=\"flex-1 min-w-0\">
                    <h3 class=\"text-lg sm:text-2xl font-bold text-gray-900 truncate\">";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 32, $this->source); })()), "firstName", [], "any", false, false, false, 32), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 32, $this->source); })()), "lastName", [], "any", false, false, false, 32), "html", null, true);
        yield "</h3>
                    <p class=\"text-sm sm:text-base text-gray-600 truncate\">";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 33, $this->source); })()), "email", [], "any", false, false, false, 33), "html", null, true);
        yield "</p>
                    <div class=\"flex flex-wrap gap-2 mt-1 sm:mt-2\">
                        <span class=\"inline-block px-2 sm:px-3 py-1 ";
        // line 35
        if (((isset($context["profileCompletion"]) || array_key_exists("profileCompletion", $context) ? $context["profileCompletion"] : (function () { throw new RuntimeError('Variable "profileCompletion" does not exist.', 35, $this->source); })()) == 100)) {
            yield "bg-green-100 text-green-700";
        } else {
            yield "bg-yellow-100 text-yellow-700";
        }
        yield " rounded-full text-xs sm:text-sm font-medium\">
                            ";
        // line 36
        if (((isset($context["profileCompletion"]) || array_key_exists("profileCompletion", $context) ? $context["profileCompletion"] : (function () { throw new RuntimeError('Variable "profileCompletion" does not exist.', 36, $this->source); })()) == 100)) {
            yield "✓ Perfil completo";
        } else {
            yield "⚠️ Perfil ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["profileCompletion"]) || array_key_exists("profileCompletion", $context) ? $context["profileCompletion"] : (function () { throw new RuntimeError('Variable "profileCompletion" does not exist.', 36, $this->source); })()), "html", null, true);
            yield "% completo";
        }
        // line 37
        yield "                        </span>
                        ";
        // line 38
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 38, $this->source); })()), "hasValidVerifiedInsurance", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "                            <span class=\"inline-block px-2 sm:px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs sm:text-sm font-medium\">
                                🛡️ Asegurado verificado
                            </span>
                        ";
        } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,         // line 42
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 42, $this->source); })()), "hasInsurance", [], "any", false, false, false, 42)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 43
            yield "                            <span class=\"inline-block px-2 sm:px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs sm:text-sm font-medium\">
                                ⏳ Seguro pendiente
                            </span>
                        ";
        }
        // line 47
        yield "                        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 47, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 47)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 48
            yield "                            <span class=\"inline-block px-2 sm:px-3 py-1 bg-teal-100 text-teal-700 rounded-full text-xs sm:text-sm font-medium\">
                                ✓ Identidad verificada
                            </span>
                        ";
        }
        // line 52
        yield "                    </div>
                </div>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Nombre</label>
                <p class=\"text-gray-900\">";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 58, $this->source); })()), "firstName", [], "any", false, false, false, 58), "html", null, true);
        yield "</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Apellidos</label>
                <p class=\"text-gray-900\">";
        // line 63
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 63, $this->source); })()), "lastName", [], "any", false, false, false, 63), "html", null, true);
        yield "</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Email</label>
                <p class=\"text-gray-900\">";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 68, $this->source); })()), "email", [], "any", false, false, false, 68), "html", null, true);
        yield "</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Teléfono</label>
                <p class=\"text-gray-900\">";
        // line 73
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "phone", [], "any", true, true, false, 73) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 73, $this->source); })()), "phone", [], "any", false, false, false, 73)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 73, $this->source); })()), "phone", [], "any", false, false, false, 73), "html", null, true)) : ("No especificado"));
        yield "</p>
            </div>

            <div class=\"col-span-2\">
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Dirección</label>
                <p class=\"text-gray-900\">";
        // line 78
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "address", [], "any", true, true, false, 78) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 78, $this->source); })()), "address", [], "any", false, false, false, 78)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 78, $this->source); })()), "address", [], "any", false, false, false, 78), "html", null, true)) : ("No especificada"));
        yield "</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Ciudad</label>
                <p class=\"text-gray-900\">";
        // line 83
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "city", [], "any", true, true, false, 83) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 83, $this->source); })()), "city", [], "any", false, false, false, 83)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 83, $this->source); })()), "city", [], "any", false, false, false, 83), "html", null, true)) : ("No especificado"));
        yield "</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Código Postal</label>
                <p class=\"text-gray-900\">";
        // line 88
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "postalCode", [], "any", true, true, false, 88) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 88, $this->source); })()), "postalCode", [], "any", false, false, false, 88)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 88, $this->source); })()), "postalCode", [], "any", false, false, false, 88), "html", null, true)) : ("No especificado"));
        yield "</p>
            </div>
        </div>

        <!-- Formulario de edición -->
        <form x-show=\"editingPersonal\" @submit.prevent=\"updatePersonalInfo()\" class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
            <div class=\"col-span-2\">
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Foto de perfil</label>
                <input type=\"file\" accept=\"image/*\" x-ref=\"profilePictureInput\" @change=\"handleProfilePictureUpload(\$event)\" class=\"block w-full text-xs sm:text-sm text-gray-500 file:mr-3 sm:file:mr-4 file:py-2 file:px-3 sm:file:px-4 file:rounded-lg file:border-0 file:text-xs sm:file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100\">
                <p class=\"text-xs text-gray-500 mt-1\">JPG, PNG o GIF (máx. 2MB)</p>
            </div>

            <div>
                <label for=\"firstName\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Nombre</label>
                <input type=\"text\" id=\"firstName\" x-model=\"personalForm.firstName\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"lastName\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Apellidos</label>
                <input type=\"text\" id=\"lastName\" x-model=\"personalForm.lastName\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"phone\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Teléfono</label>
                <input type=\"tel\" id=\"phone\" x-model=\"personalForm.phone\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div class=\"col-span-2\">
                <label for=\"address\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Dirección</label>
                <input type=\"text\" id=\"address\" x-model=\"personalForm.address\" placeholder=\"Calle, número, piso...\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"city\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Ciudad</label>
                <input type=\"text\" id=\"city\" x-model=\"personalForm.city\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"postalCode\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Código Postal</label>
                <input type=\"text\" id=\"postalCode\" x-model=\"personalForm.postalCode\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div class=\"col-span-2 flex justify-end gap-3\">
                <button type=\"button\" @click=\"editingPersonal = false\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Información Profesional -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">💼 Información Profesional</h2>
            <button @click=\"editingProfessional = !editingProfessional\" class=\"text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                <span x-show=\"!editingProfessional\">✏️ Editar</span>
                <span x-show=\"editingProfessional\">❌ Cancelar</span>
            </button>
        </div>

        <!-- Vista de lectura -->
        <div x-show=\"!editingProfessional\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Biografía</label>
                <p class=\"text-gray-900 whitespace-pre-wrap\">";
        // line 155
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "bio", [], "any", true, true, false, 155) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 155, $this->source); })()), "bio", [], "any", false, false, false, 155)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 155, $this->source); })()), "bio", [], "any", false, false, false, 155), "html", null, true)) : ("No has añadido una biografía todavía."));
        yield "</p>
            </div>

            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
                <div>
                    <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Años de experiencia</label>
                    <p class=\"text-xl sm:text-2xl font-bold text-primary-600\">
                        ";
        // line 162
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 162, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 162) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 162, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 162) > 0))) {
            // line 163
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 163, $this->source); })()), "yearsOfExperience", [], "any", false, false, false, 163), "html", null, true);
            yield " años
                        ";
        } else {
            // line 165
            yield "                            &lt; 1 año
                        ";
        }
        // line 167
        yield "                    </p>
                </div>

                <div>
                    <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa por hora</label>
                    <p class=\"text-xl sm:text-2xl font-bold text-green-600\">";
        // line 172
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "hourlyRate", [], "any", true, true, false, 172) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 172, $this->source); })()), "hourlyRate", [], "any", false, false, false, 172)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 172, $this->source); })()), "hourlyRate", [], "any", false, false, false, 172), "html", null, true)) : (0));
        yield "€</p>
                </div>
            </div>

            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Servicios que ofreces</label>
                <div class=\"flex flex-wrap gap-2\">
                    ";
        // line 179
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 179, $this->source); })()), "services", [], "any", false, false, false, 179)) > 0)) {
            // line 180
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 180, $this->source); })()), "services", [], "any", false, false, false, 180));
            foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
                // line 181
                yield "                            <span class=\"px-2 sm:px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-xs sm:text-sm font-medium\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
                yield "</span>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['service'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 183
            yield "                    ";
        } else {
            // line 184
            yield "                        <p class=\"text-gray-500\">No has añadido servicios todavía.</p>
                    ";
        }
        // line 186
        yield "                </div>
            </div>

        </div>

        <!-- Formulario de edición -->
        <form x-show=\"editingProfessional\" @submit.prevent=\"updateProfessionalInfo()\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label for=\"bio\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Biografía</label>
                <textarea id=\"bio\" x-model=\"professionalForm.bio\" rows=\"5\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\" placeholder=\"Cuéntanos sobre ti, tu experiencia y por qué te apasiona cuidar personas mayores...\"></textarea>
            </div>

            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
                <div>
                    <label for=\"yearsOfExperience\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Años de experiencia</label>
                    <input type=\"number\" id=\"yearsOfExperience\" x-model=\"professionalForm.yearsOfExperience\" min=\"0\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                </div>

                <div>
                    <label for=\"hourlyRate\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa por hora (€)</label>
                    <input type=\"number\" id=\"hourlyRate\" x-model=\"professionalForm.hourlyRate\" min=\"0\" step=\"0.5\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                </div>
            </div>

            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Servicios que ofreces</label>
                <div class=\"space-y-2\">
                    ";
        // line 213
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["availableServices"]) || array_key_exists("availableServices", $context) ? $context["availableServices"] : (function () { throw new RuntimeError('Variable "availableServices" does not exist.', 213, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["service"]) {
            // line 214
            yield "                    <label class=\"flex items-center\">
                        <input type=\"checkbox\" value=\"";
            // line 215
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "\" x-model=\"professionalForm.services\" class=\"rounded border-gray-300 text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-2 text-gray-700\">";
            // line 216
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["service"], "html", null, true);
            yield "</span>
                    </label>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['service'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 219
        yield "                </div>
            </div>

            <div class=\"flex justify-end gap-3\">
                <button type=\"button\" @click=\"editingProfessional = false\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Modalidad de Trabajo (Trabajo Interno) -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">🏠 Modalidad de Trabajo</h2>
            <button @click=\"editingWorkMode = !editingWorkMode\" class=\"text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                <span x-show=\"!editingWorkMode\">✏️ Editar</span>
                <span x-show=\"editingWorkMode\">❌ Cancelar</span>
            </button>
        </div>

        <!-- Vista de lectura -->
        <div x-show=\"!editingWorkMode\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tipo de trabajo que ofreces</label>
                ";
        // line 247
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 247, $this->source); })()), "workMode", [], "any", false, false, false, 247) == "hourly")) {
            // line 248
            yield "                    <span class=\"inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium\">Solo por horas</span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 249
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 249, $this->source); })()), "workMode", [], "any", false, false, false, 249) == "live-in")) {
            // line 250
            yield "                    <span class=\"inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium\">🏠 Solo trabajo interno</span>
                ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 251
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 251, $this->source); })()), "workMode", [], "any", false, false, false, 251) == "both")) {
            // line 252
            yield "                    <span class=\"inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium\">Por horas</span>
                    <span class=\"inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium\">🏠 Trabajo interno</span>
                ";
        }
        // line 255
        yield "            </div>

            ";
        // line 257
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 257, $this->source); })()), "offersLiveInWork", [], "any", false, false, false, 257)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 258
            yield "            <div class=\"border-t border-gray-200 pt-4\">
                <h3 class=\"text-sm font-semibold text-gray-900 mb-3\">Información para trabajo interno</h3>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa mensual</label>
                        <p class=\"text-xl sm:text-2xl font-bold text-green-600\">";
            // line 264
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["caregiver"] ?? null), "monthlyRate", [], "any", true, true, false, 264) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 264, $this->source); })()), "monthlyRate", [], "any", false, false, false, 264)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 264, $this->source); })()), "monthlyRate", [], "any", false, false, false, 264), "html", null, true)) : ("No especificada"));
            yield "€/mes</p>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">¿Fumador/a?</label>
                        <p class=\"text-gray-900\">
                            ";
            // line 270
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 270, $this->source); })()), "isSmoker", [], "any", false, false, false, 270) == true)) {
                yield "Sí
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 271
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 271, $this->source); })()), "isSmoker", [], "any", false, false, false, 271) == false)) {
                yield "No
                            ";
            } else {
                // line 272
                yield "No especificado";
            }
            // line 273
            yield "                        </p>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Carnet de conducir</label>
                        <p class=\"text-gray-900\">
                            ";
            // line 279
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 279, $this->source); })()), "hasDriverLicense", [], "any", false, false, false, 279) == true)) {
                yield "✅ Sí
                            ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 280
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 280, $this->source); })()), "hasDriverLicense", [], "any", false, false, false, 280) == false)) {
                yield "❌ No
                            ";
            } else {
                // line 281
                yield "No especificado";
            }
            // line 282
            yield "                        </p>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Disponibilidad</label>
                        <p class=\"text-gray-900\">
                            ";
            // line 288
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 288, $this->source); })()), "availableImmediately", [], "any", false, false, false, 288) == true)) {
                yield "✅ Disponible inmediatamente
                            ";
            } elseif (((CoreExtension::getAttribute($this->env, $this->source,             // line 289
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 289, $this->source); })()), "availableImmediately", [], "any", false, false, false, 289) == false) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 289, $this->source); })()), "availableFrom", [], "any", false, false, false, 289))) {
                // line 290
                yield "                                Disponible desde: ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 290, $this->source); })()), "availableFrom", [], "any", false, false, false, 290), "d/m/Y"), "html", null, true);
                yield "
                            ";
            } else {
                // line 291
                yield "No especificado";
            }
            // line 292
            yield "                        </p>
                    </div>
                </div>
            </div>
            ";
        }
        // line 297
        yield "        </div>

        <!-- Formulario de edición -->
        <form x-show=\"editingWorkMode\" @submit.prevent=\"updateWorkMode()\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-3\">¿Qué tipo de trabajo ofreces?</label>
                <div class=\"space-y-2\">
                    <label class=\"flex items-center p-3 border rounded-lg cursor-pointer\" :class=\"workModeForm.workMode === 'hourly' ? 'border-primary-500 bg-primary-50' : 'border-gray-300'\">
                        <input type=\"radio\" x-model=\"workModeForm.workMode\" value=\"hourly\" class=\"text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-3 text-sm font-medium text-gray-900\">Solo por horas</span>
                    </label>
                    <label class=\"flex items-center p-3 border rounded-lg cursor-pointer\" :class=\"workModeForm.workMode === 'live-in' ? 'border-primary-500 bg-primary-50' : 'border-gray-300'\">
                        <input type=\"radio\" x-model=\"workModeForm.workMode\" value=\"live-in\" class=\"text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-3 text-sm font-medium text-gray-900\">🏠 Solo trabajo interno (interna/o)</span>
                    </label>
                    <label class=\"flex items-center p-3 border rounded-lg cursor-pointer\" :class=\"workModeForm.workMode === 'both' ? 'border-primary-500 bg-primary-50' : 'border-gray-300'\">
                        <input type=\"radio\" x-model=\"workModeForm.workMode\" value=\"both\" class=\"text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-3 text-sm font-medium text-gray-900\">Ambos (por horas y trabajo interno)</span>
                    </label>
                </div>
            </div>

            <!-- Campos condicionales para trabajo interno -->
            <div x-show=\"workModeForm.workMode === 'live-in' || workModeForm.workMode === 'both'\" class=\"space-y-4 border-t border-gray-200 pt-4\">
                <h3 class=\"text-sm font-semibold text-gray-900\">Información para trabajo interno</h3>

                <div>
                    <label for=\"monthlyRate\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa mensual (€) *</label>
                    <input type=\"number\" id=\"monthlyRate\" x-model=\"workModeForm.monthlyRate\" min=\"1000\" step=\"50\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\" placeholder=\"ej. 2000\">
                    <p class=\"text-xs text-gray-500 mt-1\">Mínimo 1.000€/mes (salario mínimo en España)</p>
                </div>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">¿Eres fumador/a? *</label>
                        <div class=\"flex gap-4\">
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.isSmoker\" :value=\"true\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">Sí</span>
                            </label>
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.isSmoker\" :value=\"false\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">No</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">¿Tiene carnet de conducir? *</label>
                        <div class=\"flex gap-4\">
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.hasDriverLicense\" :value=\"true\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">Sí</span>
                            </label>
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.hasDriverLicense\" :value=\"false\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">No</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Disponibilidad *</label>
                    <div class=\"space-y-2\">
                        <label class=\"flex items-center\">
                            <input type=\"radio\" x-model=\"workModeForm.availableImmediately\" :value=\"true\" class=\"text-primary-600 focus:ring-primary-500\">
                            <span class=\"ml-2 text-sm\">Disponible inmediatamente</span>
                        </label>
                        <label class=\"flex items-center\">
                            <input type=\"radio\" x-model=\"workModeForm.availableImmediately\" :value=\"false\" class=\"text-primary-600 focus:ring-primary-500\">
                            <span class=\"ml-2 text-sm\">Disponible desde una fecha específica</span>
                        </label>
                    </div>
                    <div x-show=\"workModeForm.availableImmediately === false\" class=\"mt-2\">
                        <input type=\"date\" x-model=\"workModeForm.availableFrom\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                    </div>
                </div>
            </div>

            <div class=\"flex justify-end gap-3\">
                <button type=\"button\" @click=\"editingWorkMode = false\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 390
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

        // line 391
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 391)->unwrap()->yield($context);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/profile.html.twig";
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
        return array (  658 => 391,  645 => 390,  543 => 297,  536 => 292,  533 => 291,  527 => 290,  525 => 289,  521 => 288,  513 => 282,  510 => 281,  505 => 280,  501 => 279,  493 => 273,  490 => 272,  485 => 271,  481 => 270,  472 => 264,  464 => 258,  462 => 257,  458 => 255,  453 => 252,  451 => 251,  448 => 250,  446 => 249,  443 => 248,  441 => 247,  411 => 219,  402 => 216,  398 => 215,  395 => 214,  391 => 213,  362 => 186,  358 => 184,  355 => 183,  346 => 181,  341 => 180,  339 => 179,  329 => 172,  322 => 167,  318 => 165,  312 => 163,  310 => 162,  300 => 155,  230 => 88,  222 => 83,  214 => 78,  206 => 73,  198 => 68,  190 => 63,  182 => 58,  174 => 52,  168 => 48,  165 => 47,  159 => 43,  157 => 42,  152 => 39,  150 => 38,  147 => 37,  139 => 36,  131 => 35,  126 => 33,  120 => 32,  110 => 27,  105 => 25,  99 => 24,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block content %}
<div class=\"mb-4 sm:mb-6\">
    <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Mi Perfil</h1>
    <p class=\"text-sm sm:text-base text-gray-600 mt-1\">Gestiona tu información personal y profesional</p>
</div>

<div class=\"space-y-4 sm:space-y-6\">
    <!-- Información Personal -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">👤 Información Personal</h2>
            <button @click=\"editingPersonal = !editingPersonal\" class=\"text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                <span x-show=\"!editingPersonal\">✏️ Editar</span>
                <span x-show=\"editingPersonal\">❌ Cancelar</span>
            </button>
        </div>

        <!-- Vista de lectura -->
        <div x-show=\"!editingPersonal\" class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
            <div class=\"flex items-start gap-3 sm:gap-4 col-span-2\">
                <div class=\"relative flex-shrink-0\">
                    <template x-if=\"'{{ caregiver.profilePicture }}' && '{{ caregiver.profilePicture }}' !== '/images/default-avatar.svg'\">
                        <img src=\"{{ caregiver.profilePicture }}\" alt=\"Foto de perfil\" class=\"w-16 h-16 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-primary-100\">
                    </template>
                    <template x-if=\"!'{{ caregiver.profilePicture }}' || '{{ caregiver.profilePicture }}' === '/images/default-avatar.svg'\">
                        <img src=\"/images/default-avatar.svg\" alt=\"Avatar por defecto\" class=\"w-16 h-16 sm:w-24 sm:h-24 rounded-full border-4 border-gray-200\">
                    </template>
                </div>
                <div class=\"flex-1 min-w-0\">
                    <h3 class=\"text-lg sm:text-2xl font-bold text-gray-900 truncate\">{{ caregiver.firstName }} {{ caregiver.lastName }}</h3>
                    <p class=\"text-sm sm:text-base text-gray-600 truncate\">{{ caregiver.email }}</p>
                    <div class=\"flex flex-wrap gap-2 mt-1 sm:mt-2\">
                        <span class=\"inline-block px-2 sm:px-3 py-1 {% if profileCompletion == 100 %}bg-green-100 text-green-700{% else %}bg-yellow-100 text-yellow-700{% endif %} rounded-full text-xs sm:text-sm font-medium\">
                            {% if profileCompletion == 100 %}✓ Perfil completo{% else %}⚠️ Perfil {{ profileCompletion }}% completo{% endif %}
                        </span>
                        {% if caregiver.hasValidVerifiedInsurance %}
                            <span class=\"inline-block px-2 sm:px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs sm:text-sm font-medium\">
                                🛡️ Asegurado verificado
                            </span>
                        {% elseif caregiver.hasInsurance %}
                            <span class=\"inline-block px-2 sm:px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs sm:text-sm font-medium\">
                                ⏳ Seguro pendiente
                            </span>
                        {% endif %}
                        {% if caregiver.isIdentityVerified %}
                            <span class=\"inline-block px-2 sm:px-3 py-1 bg-teal-100 text-teal-700 rounded-full text-xs sm:text-sm font-medium\">
                                ✓ Identidad verificada
                            </span>
                        {% endif %}
                    </div>
                </div>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Nombre</label>
                <p class=\"text-gray-900\">{{ caregiver.firstName }}</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Apellidos</label>
                <p class=\"text-gray-900\">{{ caregiver.lastName }}</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Email</label>
                <p class=\"text-gray-900\">{{ caregiver.email }}</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Teléfono</label>
                <p class=\"text-gray-900\">{{ caregiver.phone ?? 'No especificado' }}</p>
            </div>

            <div class=\"col-span-2\">
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Dirección</label>
                <p class=\"text-gray-900\">{{ caregiver.address ?? 'No especificada' }}</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Ciudad</label>
                <p class=\"text-gray-900\">{{ caregiver.city ?? 'No especificado' }}</p>
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-1\">Código Postal</label>
                <p class=\"text-gray-900\">{{ caregiver.postalCode ?? 'No especificado' }}</p>
            </div>
        </div>

        <!-- Formulario de edición -->
        <form x-show=\"editingPersonal\" @submit.prevent=\"updatePersonalInfo()\" class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
            <div class=\"col-span-2\">
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Foto de perfil</label>
                <input type=\"file\" accept=\"image/*\" x-ref=\"profilePictureInput\" @change=\"handleProfilePictureUpload(\$event)\" class=\"block w-full text-xs sm:text-sm text-gray-500 file:mr-3 sm:file:mr-4 file:py-2 file:px-3 sm:file:px-4 file:rounded-lg file:border-0 file:text-xs sm:file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100\">
                <p class=\"text-xs text-gray-500 mt-1\">JPG, PNG o GIF (máx. 2MB)</p>
            </div>

            <div>
                <label for=\"firstName\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Nombre</label>
                <input type=\"text\" id=\"firstName\" x-model=\"personalForm.firstName\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"lastName\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Apellidos</label>
                <input type=\"text\" id=\"lastName\" x-model=\"personalForm.lastName\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"phone\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Teléfono</label>
                <input type=\"tel\" id=\"phone\" x-model=\"personalForm.phone\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div class=\"col-span-2\">
                <label for=\"address\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Dirección</label>
                <input type=\"text\" id=\"address\" x-model=\"personalForm.address\" placeholder=\"Calle, número, piso...\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"city\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Ciudad</label>
                <input type=\"text\" id=\"city\" x-model=\"personalForm.city\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div>
                <label for=\"postalCode\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Código Postal</label>
                <input type=\"text\" id=\"postalCode\" x-model=\"personalForm.postalCode\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
            </div>

            <div class=\"col-span-2 flex justify-end gap-3\">
                <button type=\"button\" @click=\"editingPersonal = false\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Información Profesional -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">💼 Información Profesional</h2>
            <button @click=\"editingProfessional = !editingProfessional\" class=\"text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                <span x-show=\"!editingProfessional\">✏️ Editar</span>
                <span x-show=\"editingProfessional\">❌ Cancelar</span>
            </button>
        </div>

        <!-- Vista de lectura -->
        <div x-show=\"!editingProfessional\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Biografía</label>
                <p class=\"text-gray-900 whitespace-pre-wrap\">{{ caregiver.bio ?? 'No has añadido una biografía todavía.' }}</p>
            </div>

            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
                <div>
                    <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Años de experiencia</label>
                    <p class=\"text-xl sm:text-2xl font-bold text-primary-600\">
                        {% if caregiver.yearsOfExperience and caregiver.yearsOfExperience > 0 %}
                            {{ caregiver.yearsOfExperience }} años
                        {% else %}
                            &lt; 1 año
                        {% endif %}
                    </p>
                </div>

                <div>
                    <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa por hora</label>
                    <p class=\"text-xl sm:text-2xl font-bold text-green-600\">{{ caregiver.hourlyRate ?? 0 }}€</p>
                </div>
            </div>

            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Servicios que ofreces</label>
                <div class=\"flex flex-wrap gap-2\">
                    {% if caregiver.services|length > 0 %}
                        {% for service in caregiver.services %}
                            <span class=\"px-2 sm:px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-xs sm:text-sm font-medium\">{{ service }}</span>
                        {% endfor %}
                    {% else %}
                        <p class=\"text-gray-500\">No has añadido servicios todavía.</p>
                    {% endif %}
                </div>
            </div>

        </div>

        <!-- Formulario de edición -->
        <form x-show=\"editingProfessional\" @submit.prevent=\"updateProfessionalInfo()\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label for=\"bio\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Biografía</label>
                <textarea id=\"bio\" x-model=\"professionalForm.bio\" rows=\"5\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\" placeholder=\"Cuéntanos sobre ti, tu experiencia y por qué te apasiona cuidar personas mayores...\"></textarea>
            </div>

            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
                <div>
                    <label for=\"yearsOfExperience\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Años de experiencia</label>
                    <input type=\"number\" id=\"yearsOfExperience\" x-model=\"professionalForm.yearsOfExperience\" min=\"0\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                </div>

                <div>
                    <label for=\"hourlyRate\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa por hora (€)</label>
                    <input type=\"number\" id=\"hourlyRate\" x-model=\"professionalForm.hourlyRate\" min=\"0\" step=\"0.5\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                </div>
            </div>

            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Servicios que ofreces</label>
                <div class=\"space-y-2\">
                    {% for service in availableServices %}
                    <label class=\"flex items-center\">
                        <input type=\"checkbox\" value=\"{{ service }}\" x-model=\"professionalForm.services\" class=\"rounded border-gray-300 text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-2 text-gray-700\">{{ service }}</span>
                    </label>
                    {% endfor %}
                </div>
            </div>

            <div class=\"flex justify-end gap-3\">
                <button type=\"button\" @click=\"editingProfessional = false\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Modalidad de Trabajo (Trabajo Interno) -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6\">
        <div class=\"flex items-center justify-between mb-4 sm:mb-6\">
            <h2 class=\"text-lg sm:text-xl font-bold text-gray-900\">🏠 Modalidad de Trabajo</h2>
            <button @click=\"editingWorkMode = !editingWorkMode\" class=\"text-xs sm:text-sm text-primary-600 hover:text-primary-700 font-medium\">
                <span x-show=\"!editingWorkMode\">✏️ Editar</span>
                <span x-show=\"editingWorkMode\">❌ Cancelar</span>
            </button>
        </div>

        <!-- Vista de lectura -->
        <div x-show=\"!editingWorkMode\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tipo de trabajo que ofreces</label>
                {% if caregiver.workMode == 'hourly' %}
                    <span class=\"inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium\">Solo por horas</span>
                {% elseif caregiver.workMode == 'live-in' %}
                    <span class=\"inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium\">🏠 Solo trabajo interno</span>
                {% elseif caregiver.workMode == 'both' %}
                    <span class=\"inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium\">Por horas</span>
                    <span class=\"inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium\">🏠 Trabajo interno</span>
                {% endif %}
            </div>

            {% if caregiver.offersLiveInWork %}
            <div class=\"border-t border-gray-200 pt-4\">
                <h3 class=\"text-sm font-semibold text-gray-900 mb-3\">Información para trabajo interno</h3>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6\">
                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa mensual</label>
                        <p class=\"text-xl sm:text-2xl font-bold text-green-600\">{{ caregiver.monthlyRate ?? 'No especificada' }}€/mes</p>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">¿Fumador/a?</label>
                        <p class=\"text-gray-900\">
                            {% if caregiver.isSmoker == true %}Sí
                            {% elseif caregiver.isSmoker == false %}No
                            {% else %}No especificado{% endif %}
                        </p>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Carnet de conducir</label>
                        <p class=\"text-gray-900\">
                            {% if caregiver.hasDriverLicense == true %}✅ Sí
                            {% elseif caregiver.hasDriverLicense == false %}❌ No
                            {% else %}No especificado{% endif %}
                        </p>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Disponibilidad</label>
                        <p class=\"text-gray-900\">
                            {% if caregiver.availableImmediately == true %}✅ Disponible inmediatamente
                            {% elseif caregiver.availableImmediately == false and caregiver.availableFrom %}
                                Disponible desde: {{ caregiver.availableFrom|date('d/m/Y') }}
                            {% else %}No especificado{% endif %}
                        </p>
                    </div>
                </div>
            </div>
            {% endif %}
        </div>

        <!-- Formulario de edición -->
        <form x-show=\"editingWorkMode\" @submit.prevent=\"updateWorkMode()\" class=\"space-y-4 sm:space-y-6\">
            <div>
                <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-3\">¿Qué tipo de trabajo ofreces?</label>
                <div class=\"space-y-2\">
                    <label class=\"flex items-center p-3 border rounded-lg cursor-pointer\" :class=\"workModeForm.workMode === 'hourly' ? 'border-primary-500 bg-primary-50' : 'border-gray-300'\">
                        <input type=\"radio\" x-model=\"workModeForm.workMode\" value=\"hourly\" class=\"text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-3 text-sm font-medium text-gray-900\">Solo por horas</span>
                    </label>
                    <label class=\"flex items-center p-3 border rounded-lg cursor-pointer\" :class=\"workModeForm.workMode === 'live-in' ? 'border-primary-500 bg-primary-50' : 'border-gray-300'\">
                        <input type=\"radio\" x-model=\"workModeForm.workMode\" value=\"live-in\" class=\"text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-3 text-sm font-medium text-gray-900\">🏠 Solo trabajo interno (interna/o)</span>
                    </label>
                    <label class=\"flex items-center p-3 border rounded-lg cursor-pointer\" :class=\"workModeForm.workMode === 'both' ? 'border-primary-500 bg-primary-50' : 'border-gray-300'\">
                        <input type=\"radio\" x-model=\"workModeForm.workMode\" value=\"both\" class=\"text-primary-600 focus:ring-primary-500\">
                        <span class=\"ml-3 text-sm font-medium text-gray-900\">Ambos (por horas y trabajo interno)</span>
                    </label>
                </div>
            </div>

            <!-- Campos condicionales para trabajo interno -->
            <div x-show=\"workModeForm.workMode === 'live-in' || workModeForm.workMode === 'both'\" class=\"space-y-4 border-t border-gray-200 pt-4\">
                <h3 class=\"text-sm font-semibold text-gray-900\">Información para trabajo interno</h3>

                <div>
                    <label for=\"monthlyRate\" class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Tarifa mensual (€) *</label>
                    <input type=\"number\" id=\"monthlyRate\" x-model=\"workModeForm.monthlyRate\" min=\"1000\" step=\"50\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\" placeholder=\"ej. 2000\">
                    <p class=\"text-xs text-gray-500 mt-1\">Mínimo 1.000€/mes (salario mínimo en España)</p>
                </div>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">¿Eres fumador/a? *</label>
                        <div class=\"flex gap-4\">
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.isSmoker\" :value=\"true\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">Sí</span>
                            </label>
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.isSmoker\" :value=\"false\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">No</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">¿Tiene carnet de conducir? *</label>
                        <div class=\"flex gap-4\">
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.hasDriverLicense\" :value=\"true\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">Sí</span>
                            </label>
                            <label class=\"flex items-center\">
                                <input type=\"radio\" x-model=\"workModeForm.hasDriverLicense\" :value=\"false\" class=\"text-primary-600 focus:ring-primary-500\">
                                <span class=\"ml-2 text-sm\">No</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class=\"block text-xs sm:text-sm font-medium text-gray-700 mb-2\">Disponibilidad *</label>
                    <div class=\"space-y-2\">
                        <label class=\"flex items-center\">
                            <input type=\"radio\" x-model=\"workModeForm.availableImmediately\" :value=\"true\" class=\"text-primary-600 focus:ring-primary-500\">
                            <span class=\"ml-2 text-sm\">Disponible inmediatamente</span>
                        </label>
                        <label class=\"flex items-center\">
                            <input type=\"radio\" x-model=\"workModeForm.availableImmediately\" :value=\"false\" class=\"text-primary-600 focus:ring-primary-500\">
                            <span class=\"ml-2 text-sm\">Disponible desde una fecha específica</span>
                        </label>
                    </div>
                    <div x-show=\"workModeForm.availableImmediately === false\" class=\"mt-2\">
                        <input type=\"date\" x-model=\"workModeForm.availableFrom\" class=\"block w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm\">
                    </div>
                </div>
            </div>

            <div class=\"flex justify-end gap-3\">
                <button type=\"button\" @click=\"editingWorkMode = false\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" class=\"px-4 sm:px-6 py-2 text-xs sm:text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700\">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
{% endblock %}

{% block page_scripts %}
{% include 'caregiver/_partials/dashboard_script.js.twig' %}
{% endblock %}
", "caregiver/profile.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/profile.html.twig");
    }
}
