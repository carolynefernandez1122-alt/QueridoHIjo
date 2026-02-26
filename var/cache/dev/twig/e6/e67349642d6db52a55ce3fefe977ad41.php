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

/* family/profile.html.twig */
class __TwigTemplate_59c56a369f6f5a05fb378303ca88f15b extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/profile.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/profile.html.twig"));

        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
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

        yield "Mi Perfil - Familia";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"mb-6\" x-data=\"familyProfile()\">
    <h1 class=\"text-3xl font-bold text-gray-900\">👤 Mi Perfil</h1>
    <p class=\"text-gray-600 mt-1\">Actualiza tu información personal y necesidades</p>
</div>

<div class=\"space-y-6\" x-data=\"familyProfile()\">
    <!-- Información Personal -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
        <div class=\"bg-primary-50 border-b border-primary-100 px-6 py-4\">
            <h2 class=\"text-xl font-bold text-gray-900\">📋 Información Personal</h2>
        </div>
        <div class=\"p-6\">
            <form @submit.prevent=\"updatePersonalInfo\" class=\"space-y-4\">
                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Nombre *</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.firstName\"
                               required
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Apellido *</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.lastName\"
                               required
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Teléfono *</label>
                    <input type=\"tel\"
                           x-model=\"personalInfo.phone\"
                           required
                           class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Dirección</label>
                    <input type=\"text\"
                           x-model=\"personalInfo.address\"
                           class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Código Postal</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.postalCode\"
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Ciudad</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.city\"
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                </div>

                <div class=\"flex justify-end pt-4\">
                    <button type=\"submit\"
                            :disabled=\"savingPersonal\"
                            class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!savingPersonal\">Guardar cambios</span>
                        <span x-show=\"savingPersonal\">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Información de Necesidades -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
        <div class=\"bg-green-50 border-b border-green-100 px-6 py-4\">
            <h2 class=\"text-xl font-bold text-gray-900\">🏥 Información de Necesidades</h2>
        </div>
        <div class=\"p-6\">
            <form @submit.prevent=\"updateNeedsInfo\" class=\"space-y-4\">
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Situación de la persona mayor</label>
                    <select x-model=\"needsInfo.elderlySituation\"
                            class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                        <option value=\"\">Selecciona una opción</option>
                        <option value=\"autonomo\">Autónomo/a - puede valerse por sí mismo/a</option>
                        <option value=\"ayuda_parcial\">Necesita ayuda parcial</option>
                        <option value=\"ayuda_total\">Necesita ayuda total</option>
                        <option value=\"dependencia_severa\">Dependencia severa</option>
                    </select>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Descripción de necesidades</label>
                    <textarea x-model=\"needsInfo.needsDescription\"
                              rows=\"4\"
                              placeholder=\"Describe las necesidades específicas, rutinas, medicación, preferencias...\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                </div>

                <div class=\"flex justify-end pt-4\">
                    <button type=\"submit\"
                            :disabled=\"savingNeeds\"
                            class=\"px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!savingNeeds\">Guardar cambios</span>
                        <span x-show=\"savingNeeds\">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Email (no editable) -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
        <div class=\"bg-gray-50 border-b border-gray-100 px-6 py-4\">
            <h2 class=\"text-xl font-bold text-gray-900\">📧 Email de la cuenta</h2>
        </div>
        <div class=\"p-6\">
            <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-4\">
                <p class=\"text-sm text-gray-600 mb-2\">Tu email de acceso:</p>
                <p class=\"text-lg font-medium text-gray-900\">";
        // line 125
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 125, $this->source); })()), "email", [], "any", false, false, false, 125), "html", null, true);
        yield "</p>
                <p class=\"text-xs text-gray-500 mt-2\">El email no puede modificarse por razones de seguridad</p>
            </div>
        </div>
    </div>
</div>

<script>
function familyProfile() {
    return {
        personalInfo: {
            firstName: '";
        // line 136
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 136, $this->source); })()), "firstName", [], "any", false, false, false, 136), "html", null, true);
        yield "',
            lastName: '";
        // line 137
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 137, $this->source); })()), "lastName", [], "any", false, false, false, 137), "html", null, true);
        yield "',
            phone: '";
        // line 138
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 138, $this->source); })()), "phone", [], "any", false, false, false, 138), "html", null, true);
        yield "',
            address: '";
        // line 139
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 139, $this->source); })()), "address", [], "any", false, false, false, 139), "html", null, true);
        yield "',
            city: '";
        // line 140
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 140, $this->source); })()), "city", [], "any", false, false, false, 140), "html", null, true);
        yield "',
            postalCode: '";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 141, $this->source); })()), "postalCode", [], "any", false, false, false, 141), "html", null, true);
        yield "'
        },
        needsInfo: {
            elderlySituation: '";
        // line 144
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 144, $this->source); })()), "elderlySituation", [], "any", false, false, false, 144), "html", null, true);
        yield "',
            needsDescription: ";
        // line 145
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, (isset($context["family"]) || array_key_exists("family", $context) ? $context["family"] : (function () { throw new RuntimeError('Variable "family" does not exist.', 145, $this->source); })()), "needsDescription", [], "any", false, false, false, 145));
        yield "
        },
        savingPersonal: false,
        savingNeeds: false,

        async updatePersonalInfo() {
            this.savingPersonal = true;

            try {
                const response = await fetch('/api/family/personal-info', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.personalInfo)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Error al actualizar');
                }

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: result.message, type: 'success' }
                }));
            } catch (error) {
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: error.message, type: 'error' }
                }));
            } finally {
                this.savingPersonal = false;
            }
        },

        async updateNeedsInfo() {
            this.savingNeeds = true;

            try {
                const response = await fetch('/api/family/needs-info', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.needsInfo)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Error al actualizar');
                }

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: result.message, type: 'success' }
                }));
            } catch (error) {
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: error.message, type: 'error' }
                }));
            } finally {
                this.savingNeeds = false;
            }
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
        return "family/profile.html.twig";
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
        return array (  265 => 145,  261 => 144,  255 => 141,  251 => 140,  247 => 139,  243 => 138,  239 => 137,  235 => 136,  221 => 125,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% block title %}Mi Perfil - Familia{% endblock %}

{% block content %}
<div class=\"mb-6\" x-data=\"familyProfile()\">
    <h1 class=\"text-3xl font-bold text-gray-900\">👤 Mi Perfil</h1>
    <p class=\"text-gray-600 mt-1\">Actualiza tu información personal y necesidades</p>
</div>

<div class=\"space-y-6\" x-data=\"familyProfile()\">
    <!-- Información Personal -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
        <div class=\"bg-primary-50 border-b border-primary-100 px-6 py-4\">
            <h2 class=\"text-xl font-bold text-gray-900\">📋 Información Personal</h2>
        </div>
        <div class=\"p-6\">
            <form @submit.prevent=\"updatePersonalInfo\" class=\"space-y-4\">
                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Nombre *</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.firstName\"
                               required
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Apellido *</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.lastName\"
                               required
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Teléfono *</label>
                    <input type=\"tel\"
                           x-model=\"personalInfo.phone\"
                           required
                           class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Dirección</label>
                    <input type=\"text\"
                           x-model=\"personalInfo.address\"
                           class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>

                <div class=\"grid grid-cols-1 md:grid-cols-2 gap-4\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Código Postal</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.postalCode\"
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-1\">Ciudad</label>
                        <input type=\"text\"
                               x-model=\"personalInfo.city\"
                               class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                    </div>
                </div>

                <div class=\"flex justify-end pt-4\">
                    <button type=\"submit\"
                            :disabled=\"savingPersonal\"
                            class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!savingPersonal\">Guardar cambios</span>
                        <span x-show=\"savingPersonal\">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Información de Necesidades -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
        <div class=\"bg-green-50 border-b border-green-100 px-6 py-4\">
            <h2 class=\"text-xl font-bold text-gray-900\">🏥 Información de Necesidades</h2>
        </div>
        <div class=\"p-6\">
            <form @submit.prevent=\"updateNeedsInfo\" class=\"space-y-4\">
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Situación de la persona mayor</label>
                    <select x-model=\"needsInfo.elderlySituation\"
                            class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                        <option value=\"\">Selecciona una opción</option>
                        <option value=\"autonomo\">Autónomo/a - puede valerse por sí mismo/a</option>
                        <option value=\"ayuda_parcial\">Necesita ayuda parcial</option>
                        <option value=\"ayuda_total\">Necesita ayuda total</option>
                        <option value=\"dependencia_severa\">Dependencia severa</option>
                    </select>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Descripción de necesidades</label>
                    <textarea x-model=\"needsInfo.needsDescription\"
                              rows=\"4\"
                              placeholder=\"Describe las necesidades específicas, rutinas, medicación, preferencias...\"
                              class=\"w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"></textarea>
                </div>

                <div class=\"flex justify-end pt-4\">
                    <button type=\"submit\"
                            :disabled=\"savingNeeds\"
                            class=\"px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                        <span x-show=\"!savingNeeds\">Guardar cambios</span>
                        <span x-show=\"savingNeeds\">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Email (no editable) -->
    <div class=\"bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden\">
        <div class=\"bg-gray-50 border-b border-gray-100 px-6 py-4\">
            <h2 class=\"text-xl font-bold text-gray-900\">📧 Email de la cuenta</h2>
        </div>
        <div class=\"p-6\">
            <div class=\"bg-gray-50 border border-gray-200 rounded-lg p-4\">
                <p class=\"text-sm text-gray-600 mb-2\">Tu email de acceso:</p>
                <p class=\"text-lg font-medium text-gray-900\">{{ family.email }}</p>
                <p class=\"text-xs text-gray-500 mt-2\">El email no puede modificarse por razones de seguridad</p>
            </div>
        </div>
    </div>
</div>

<script>
function familyProfile() {
    return {
        personalInfo: {
            firstName: '{{ family.firstName }}',
            lastName: '{{ family.lastName }}',
            phone: '{{ family.phone }}',
            address: '{{ family.address }}',
            city: '{{ family.city }}',
            postalCode: '{{ family.postalCode }}'
        },
        needsInfo: {
            elderlySituation: '{{ family.elderlySituation }}',
            needsDescription: {{ family.needsDescription|json_encode|raw }}
        },
        savingPersonal: false,
        savingNeeds: false,

        async updatePersonalInfo() {
            this.savingPersonal = true;

            try {
                const response = await fetch('/api/family/personal-info', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.personalInfo)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Error al actualizar');
                }

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: result.message, type: 'success' }
                }));
            } catch (error) {
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: error.message, type: 'error' }
                }));
            } finally {
                this.savingPersonal = false;
            }
        },

        async updateNeedsInfo() {
            this.savingNeeds = true;

            try {
                const response = await fetch('/api/family/needs-info', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.needsInfo)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Error al actualizar');
                }

                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: result.message, type: 'success' }
                }));
            } catch (error) {
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: error.message, type: 'error' }
                }));
            } finally {
                this.savingNeeds = false;
            }
        }
    }
}
</script>
{% endblock %}
", "family/profile.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/profile.html.twig");
    }
}
