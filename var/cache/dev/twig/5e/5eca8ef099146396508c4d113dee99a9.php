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

/* caregiver/settings.html.twig */
class __TwigTemplate_3bef18abc721cf38f3b6392981a742c8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/settings.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/settings.html.twig"));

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
        yield "<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">⚙️ Ajustes</h1>
    <p class=\"text-gray-600 mt-1\">Configura tu cuenta y preferencias</p>
</div>

<!-- Cambio de contraseña -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"flex items-center justify-between mb-4\">
        <div>
            <h2 class=\"text-xl font-bold text-gray-900\">🔐 Seguridad</h2>
            <p class=\"text-sm text-gray-600 mt-1\">Cambia tu contraseña y gestiona tu seguridad</p>
        </div>
    </div>

    <div x-data=\"{ showPasswordForm: false }\">
        <button @click=\"showPasswordForm = !showPasswordForm\"
                class=\"px-4 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 font-medium transition\">
            <span x-show=\"!showPasswordForm\">Cambiar contraseña</span>
            <span x-show=\"showPasswordForm\">Cancelar</span>
        </button>

        <div x-show=\"showPasswordForm\"
             x-transition
             class=\"mt-4 bg-gray-50 rounded-lg p-4\">
            <form @submit.prevent=\"changePassword()\" class=\"space-y-4 max-w-md\">
                <div x-data=\"{ showPassword: false }\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Contraseña actual</label>
                    <div class=\"relative\">
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               x-model=\"currentPassword\"
                               class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10\"
                               required>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700\">
                            <svg x-show=\"!showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            <svg x-show=\"showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-data=\"{ showPassword: false }\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nueva contraseña</label>
                    <div class=\"relative\">
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               x-model=\"newPassword\"
                               class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10\"
                               required>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700\">
                            <svg x-show=\"!showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            <svg x-show=\"showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-data=\"{ showPassword: false }\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Confirmar nueva contraseña</label>
                    <div class=\"relative\">
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               x-model=\"confirmPassword\"
                               class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10\"
                               required>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700\">
                            <svg x-show=\"!showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            <svg x-show=\"showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type=\"submit\"
                        class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
                    Cambiar contraseña
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Información bancaria -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"flex items-center justify-between mb-4\">
        <div>
            <h2 class=\"text-xl font-bold text-gray-900\">🏦 Información Bancaria</h2>
            <p class=\"text-sm text-gray-600 mt-1\">Para recibir tus pagos por transferencia bancaria</p>
        </div>
        ";
        // line 102
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 102, $this->source); })()), "hasBankingInfo", [], "method", false, false, false, 102)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 103
            yield "            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                ✓ Configurado
            </span>
        ";
        } else {
            // line 107
            yield "            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                ⚠ Pendiente
            </span>
        ";
        }
        // line 111
        yield "    </div>

    <div x-data=\"{ showBankForm: ";
        // line 113
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 113, $this->source); })()), "hasBankingInfo", [], "method", false, false, false, 113)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("false") : ("true"));
        yield " }\">
        ";
        // line 114
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 114, $this->source); })()), "hasBankingInfo", [], "method", false, false, false, 114)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 115
            yield "        <!-- Información actual -->
        <div class=\"bg-gray-50 rounded-lg p-4 mb-4\">
            <div class=\"space-y-2 text-sm\">
                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">Titular:</span>
                    <span class=\"font-medium text-gray-900\">";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 120, $this->source); })()), "bankAccountHolder", [], "any", false, false, false, 120), "html", null, true);
            yield "</span>
                </div>
                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">IBAN:</span>
                    <span class=\"font-mono font-medium text-gray-900\">";
            // line 124
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 124, $this->source); })()), "maskedIban", [], "any", false, false, false, 124), "html", null, true);
            yield "</span>
                </div>
                ";
            // line 126
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 126, $this->source); })()), "bic", [], "any", false, false, false, 126)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 127
                yield "                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">BIC/SWIFT:</span>
                    <span class=\"font-mono font-medium text-gray-900\">";
                // line 129
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 129, $this->source); })()), "bic", [], "any", false, false, false, 129), "html", null, true);
                yield "</span>
                </div>
                ";
            }
            // line 132
            yield "                ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 132, $this->source); })()), "bankName", [], "any", false, false, false, 132)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 133
                yield "                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">Banco:</span>
                    <span class=\"font-medium text-gray-900\">";
                // line 135
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 135, $this->source); })()), "bankName", [], "any", false, false, false, 135), "html", null, true);
                yield "</span>
                </div>
                ";
            }
            // line 138
            yield "            </div>
        </div>

        <button @click=\"showBankForm = !showBankForm\"
                class=\"px-4 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 font-medium transition\">
            <span x-show=\"!showBankForm\">Modificar</span>
            <span x-show=\"showBankForm\">Cancelar</span>
        </button>
        ";
        } else {
            // line 147
            yield "        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4\">
            <p class=\"text-sm text-yellow-900\">
                <strong>⚠️ Importante:</strong> Debes proporcionar tus datos bancarios para poder recibir tus pagos.
            </p>
        </div>
        ";
        }
        // line 153
        yield "
        <div x-show=\"showBankForm\"
             x-transition
             class=\"mt-4 bg-gray-50 rounded-lg p-4\">
            <form @submit.prevent=\"saveBankInfo()\" class=\"space-y-4 max-w-md\">
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Titular de la cuenta *</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.accountHolder\"
                           value=\"";
        // line 162
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 162, $this->source); })()), "bankAccountHolder", [], "any", false, false, false, 162), "html", null, true);
        yield "\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"
                           placeholder=\"Nombre completo del titular\"
                           required>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">IBAN *</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.iban\"
                           value=\"";
        // line 172
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 172, $this->source); })()), "iban", [], "any", false, false, false, 172), "html", null, true);
        yield "\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-mono\"
                           placeholder=\"ES91 2100 0418 4502 0005 1332\"
                           maxlength=\"34\"
                           required>
                    <p class=\"text-xs text-gray-500 mt-1\">Introduce tu IBAN completo sin espacios</p>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">BIC/SWIFT</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.bic\"
                           value=\"";
        // line 184
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 184, $this->source); })()), "bic", [], "any", false, false, false, 184), "html", null, true);
        yield "\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-mono\"
                           placeholder=\"CAIXESBBXXX\"
                           maxlength=\"11\">
                    <p class=\"text-xs text-gray-500 mt-1\">Opcional - Código BIC de tu banco</p>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nombre del banco</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.bankName\"
                           value=\"";
        // line 195
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 195, $this->source); })()), "bankName", [], "any", false, false, false, 195), "html", null, true);
        yield "\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"
                           placeholder=\"ej: CaixaBank, BBVA, Santander...\">
                </div>

                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3\">
                    <p class=\"text-sm text-blue-900\">
                        <strong>🔒 Seguridad:</strong> Tus datos bancarios están protegidos y solo serán usados para transferirte tus pagos.
                    </p>
                </div>

                <button type=\"submit\"
                        class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
                    Guardar información bancaria
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Notificaciones -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"mb-4\">
        <h2 class=\"text-xl font-bold text-gray-900\">🔔 Notificaciones</h2>
        <p class=\"text-sm text-gray-600 mt-1\">Gestiona cómo quieres recibir notificaciones</p>
    </div>

    <div class=\"space-y-4\">
        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Nuevas solicitudes de reserva</h3>
                <p class=\"text-sm text-gray-600\">Recibe un email cuando una familia solicite una reunión</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.newRequests\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Recordatorios de citas</h3>
                <p class=\"text-sm text-gray-600\">Recibe recordatorios 24 horas antes de tus citas</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.reminders\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Nuevos mensajes</h3>
                <p class=\"text-sm text-gray-600\">Recibe notificaciones cuando tengas mensajes nuevos</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.messages\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Newsletter</h3>
                <p class=\"text-sm text-gray-600\">Recibe consejos y noticias sobre el cuidado de personas mayores</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.newsletter\" class=\"sr-only peer\">
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <button @click=\"saveNotifications()\"
                class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
            Guardar preferencias
        </button>
    </div>
</div>

<!-- Privacidad -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"mb-4\">
        <h2 class=\"text-xl font-bold text-gray-900\">🔒 Privacidad</h2>
        <p class=\"text-sm text-gray-600 mt-1\">Controla quién puede ver tu información</p>
    </div>

    <div class=\"space-y-4\">
        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Mostrar mi perfil en búsquedas</h3>
                <p class=\"text-sm text-gray-600\">Las familias podrán encontrarte cuando busquen cuidadores</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"privacy.showInSearch\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Mostrar número de teléfono</h3>
                <p class=\"text-sm text-gray-600\">Las familias podrán ver tu número de teléfono en tu perfil</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"privacy.showPhone\" class=\"sr-only peer\">
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <button @click=\"savePrivacy()\"
                class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
            Guardar configuración
        </button>
    </div>
</div>

<!-- Eliminar cuenta -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
    <div x-data=\"{ showDeleteConfirm: false }\">
        <button @click=\"showDeleteConfirm = true\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition\">
            Eliminar cuenta
        </button>

        <!-- Modal de confirmación -->
        <div x-show=\"showDeleteConfirm\"
             x-transition
             class=\"mt-4 bg-red-50 rounded-lg p-4 border border-red-200\">
            <h3 class=\"font-bold text-red-900 mb-2\">⚠️ ¿Estás absolutamente seguro?</h3>
            <p class=\"text-sm text-gray-700 mb-3\">
                Esta acción <strong class=\"text-red-900\">eliminará permanentemente tu cuenta</strong> y todos tus datos asociados:
            </p>
            <ul class=\"text-sm text-gray-700 mb-4 list-disc list-inside space-y-1\">
                <li>Tu perfil y toda tu información personal</li>
                <li>Tu historial de reservas y servicios</li>
                <li>Tus certificaciones y documentos</li>
                <li>Tus valoraciones y comentarios</li>
            </ul>
            <div class=\"bg-yellow-50 border border-yellow-200 rounded p-3 mb-4\">
                <p class=\"text-sm text-yellow-900 font-medium\">
                    💡 Esta acción NO se puede deshacer. Si solo quieres tomarte un descanso, considera desactivar tu perfil temporalmente contactando con soporte.
                </p>
            </div>
            <div class=\"flex gap-3\">
                <button @click=\"showDeleteConfirm = false\"
                        class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition\">
                    Cancelar
                </button>
                <button @click=\"deleteAccount()\"
                        class=\"px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition\">
                    Sí, eliminar permanentemente
                </button>
            </div>
        </div>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 353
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

        // line 354
        yield from $this->load("caregiver/_partials/dashboard_script.js.twig", 354)->unwrap()->yield($context);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/settings.html.twig";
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
        return array (  498 => 354,  485 => 353,  317 => 195,  303 => 184,  288 => 172,  275 => 162,  264 => 153,  256 => 147,  245 => 138,  239 => 135,  235 => 133,  232 => 132,  226 => 129,  222 => 127,  220 => 126,  215 => 124,  208 => 120,  201 => 115,  199 => 114,  195 => 113,  191 => 111,  185 => 107,  179 => 103,  177 => 102,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block content %}
<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">⚙️ Ajustes</h1>
    <p class=\"text-gray-600 mt-1\">Configura tu cuenta y preferencias</p>
</div>

<!-- Cambio de contraseña -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"flex items-center justify-between mb-4\">
        <div>
            <h2 class=\"text-xl font-bold text-gray-900\">🔐 Seguridad</h2>
            <p class=\"text-sm text-gray-600 mt-1\">Cambia tu contraseña y gestiona tu seguridad</p>
        </div>
    </div>

    <div x-data=\"{ showPasswordForm: false }\">
        <button @click=\"showPasswordForm = !showPasswordForm\"
                class=\"px-4 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 font-medium transition\">
            <span x-show=\"!showPasswordForm\">Cambiar contraseña</span>
            <span x-show=\"showPasswordForm\">Cancelar</span>
        </button>

        <div x-show=\"showPasswordForm\"
             x-transition
             class=\"mt-4 bg-gray-50 rounded-lg p-4\">
            <form @submit.prevent=\"changePassword()\" class=\"space-y-4 max-w-md\">
                <div x-data=\"{ showPassword: false }\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Contraseña actual</label>
                    <div class=\"relative\">
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               x-model=\"currentPassword\"
                               class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10\"
                               required>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700\">
                            <svg x-show=\"!showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            <svg x-show=\"showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-data=\"{ showPassword: false }\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nueva contraseña</label>
                    <div class=\"relative\">
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               x-model=\"newPassword\"
                               class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10\"
                               required>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700\">
                            <svg x-show=\"!showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            <svg x-show=\"showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-data=\"{ showPassword: false }\">
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Confirmar nueva contraseña</label>
                    <div class=\"relative\">
                        <input :type=\"showPassword ? 'text' : 'password'\"
                               x-model=\"confirmPassword\"
                               class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10\"
                               required>
                        <button type=\"button\" @click=\"showPassword = !showPassword\" class=\"absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700\">
                            <svg x-show=\"!showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>
                            </svg>
                            <svg x-show=\"showPassword\" class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type=\"submit\"
                        class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
                    Cambiar contraseña
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Información bancaria -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"flex items-center justify-between mb-4\">
        <div>
            <h2 class=\"text-xl font-bold text-gray-900\">🏦 Información Bancaria</h2>
            <p class=\"text-sm text-gray-600 mt-1\">Para recibir tus pagos por transferencia bancaria</p>
        </div>
        {% if caregiver.hasBankingInfo() %}
            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                ✓ Configurado
            </span>
        {% else %}
            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800\">
                ⚠ Pendiente
            </span>
        {% endif %}
    </div>

    <div x-data=\"{ showBankForm: {{ caregiver.hasBankingInfo() ? 'false' : 'true' }} }\">
        {% if caregiver.hasBankingInfo() %}
        <!-- Información actual -->
        <div class=\"bg-gray-50 rounded-lg p-4 mb-4\">
            <div class=\"space-y-2 text-sm\">
                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">Titular:</span>
                    <span class=\"font-medium text-gray-900\">{{ caregiver.bankAccountHolder }}</span>
                </div>
                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">IBAN:</span>
                    <span class=\"font-mono font-medium text-gray-900\">{{ caregiver.maskedIban }}</span>
                </div>
                {% if caregiver.bic %}
                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">BIC/SWIFT:</span>
                    <span class=\"font-mono font-medium text-gray-900\">{{ caregiver.bic }}</span>
                </div>
                {% endif %}
                {% if caregiver.bankName %}
                <div class=\"flex justify-between\">
                    <span class=\"text-gray-600\">Banco:</span>
                    <span class=\"font-medium text-gray-900\">{{ caregiver.bankName }}</span>
                </div>
                {% endif %}
            </div>
        </div>

        <button @click=\"showBankForm = !showBankForm\"
                class=\"px-4 py-2 bg-primary-100 text-primary-700 rounded-lg hover:bg-primary-200 font-medium transition\">
            <span x-show=\"!showBankForm\">Modificar</span>
            <span x-show=\"showBankForm\">Cancelar</span>
        </button>
        {% else %}
        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4\">
            <p class=\"text-sm text-yellow-900\">
                <strong>⚠️ Importante:</strong> Debes proporcionar tus datos bancarios para poder recibir tus pagos.
            </p>
        </div>
        {% endif %}

        <div x-show=\"showBankForm\"
             x-transition
             class=\"mt-4 bg-gray-50 rounded-lg p-4\">
            <form @submit.prevent=\"saveBankInfo()\" class=\"space-y-4 max-w-md\">
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Titular de la cuenta *</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.accountHolder\"
                           value=\"{{ caregiver.bankAccountHolder }}\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"
                           placeholder=\"Nombre completo del titular\"
                           required>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">IBAN *</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.iban\"
                           value=\"{{ caregiver.iban }}\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-mono\"
                           placeholder=\"ES91 2100 0418 4502 0005 1332\"
                           maxlength=\"34\"
                           required>
                    <p class=\"text-xs text-gray-500 mt-1\">Introduce tu IBAN completo sin espacios</p>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">BIC/SWIFT</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.bic\"
                           value=\"{{ caregiver.bic }}\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-mono\"
                           placeholder=\"CAIXESBBXXX\"
                           maxlength=\"11\">
                    <p class=\"text-xs text-gray-500 mt-1\">Opcional - Código BIC de tu banco</p>
                </div>

                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">Nombre del banco</label>
                    <input type=\"text\"
                           x-model=\"bankInfo.bankName\"
                           value=\"{{ caregiver.bankName }}\"
                           class=\"w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\"
                           placeholder=\"ej: CaixaBank, BBVA, Santander...\">
                </div>

                <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3\">
                    <p class=\"text-sm text-blue-900\">
                        <strong>🔒 Seguridad:</strong> Tus datos bancarios están protegidos y solo serán usados para transferirte tus pagos.
                    </p>
                </div>

                <button type=\"submit\"
                        class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
                    Guardar información bancaria
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Notificaciones -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"mb-4\">
        <h2 class=\"text-xl font-bold text-gray-900\">🔔 Notificaciones</h2>
        <p class=\"text-sm text-gray-600 mt-1\">Gestiona cómo quieres recibir notificaciones</p>
    </div>

    <div class=\"space-y-4\">
        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Nuevas solicitudes de reserva</h3>
                <p class=\"text-sm text-gray-600\">Recibe un email cuando una familia solicite una reunión</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.newRequests\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Recordatorios de citas</h3>
                <p class=\"text-sm text-gray-600\">Recibe recordatorios 24 horas antes de tus citas</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.reminders\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Nuevos mensajes</h3>
                <p class=\"text-sm text-gray-600\">Recibe notificaciones cuando tengas mensajes nuevos</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.messages\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Newsletter</h3>
                <p class=\"text-sm text-gray-600\">Recibe consejos y noticias sobre el cuidado de personas mayores</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"notifications.newsletter\" class=\"sr-only peer\">
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <button @click=\"saveNotifications()\"
                class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
            Guardar preferencias
        </button>
    </div>
</div>

<!-- Privacidad -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"mb-4\">
        <h2 class=\"text-xl font-bold text-gray-900\">🔒 Privacidad</h2>
        <p class=\"text-sm text-gray-600 mt-1\">Controla quién puede ver tu información</p>
    </div>

    <div class=\"space-y-4\">
        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Mostrar mi perfil en búsquedas</h3>
                <p class=\"text-sm text-gray-600\">Las familias podrán encontrarte cuando busquen cuidadores</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"privacy.showInSearch\" class=\"sr-only peer\" checked>
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <div class=\"flex items-center justify-between p-4 bg-gray-50 rounded-lg\">
            <div class=\"flex-1\">
                <h3 class=\"font-medium text-gray-900\">Mostrar número de teléfono</h3>
                <p class=\"text-sm text-gray-600\">Las familias podrán ver tu número de teléfono en tu perfil</p>
            </div>
            <label class=\"relative inline-flex items-center cursor-pointer\">
                <input type=\"checkbox\" x-model=\"privacy.showPhone\" class=\"sr-only peer\">
                <div class=\"w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600\"></div>
            </label>
        </div>

        <button @click=\"savePrivacy()\"
                class=\"px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 font-medium transition\">
            Guardar configuración
        </button>
    </div>
</div>

<!-- Eliminar cuenta -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
    <div x-data=\"{ showDeleteConfirm: false }\">
        <button @click=\"showDeleteConfirm = true\"
                class=\"px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition\">
            Eliminar cuenta
        </button>

        <!-- Modal de confirmación -->
        <div x-show=\"showDeleteConfirm\"
             x-transition
             class=\"mt-4 bg-red-50 rounded-lg p-4 border border-red-200\">
            <h3 class=\"font-bold text-red-900 mb-2\">⚠️ ¿Estás absolutamente seguro?</h3>
            <p class=\"text-sm text-gray-700 mb-3\">
                Esta acción <strong class=\"text-red-900\">eliminará permanentemente tu cuenta</strong> y todos tus datos asociados:
            </p>
            <ul class=\"text-sm text-gray-700 mb-4 list-disc list-inside space-y-1\">
                <li>Tu perfil y toda tu información personal</li>
                <li>Tu historial de reservas y servicios</li>
                <li>Tus certificaciones y documentos</li>
                <li>Tus valoraciones y comentarios</li>
            </ul>
            <div class=\"bg-yellow-50 border border-yellow-200 rounded p-3 mb-4\">
                <p class=\"text-sm text-yellow-900 font-medium\">
                    💡 Esta acción NO se puede deshacer. Si solo quieres tomarte un descanso, considera desactivar tu perfil temporalmente contactando con soporte.
                </p>
            </div>
            <div class=\"flex gap-3\">
                <button @click=\"showDeleteConfirm = false\"
                        class=\"px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition\">
                    Cancelar
                </button>
                <button @click=\"deleteAccount()\"
                        class=\"px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition\">
                    Sí, eliminar permanentemente
                </button>
            </div>
        </div>
    </div>
</div>
{% endblock %}

{% block page_scripts %}
{% include 'caregiver/_partials/dashboard_script.js.twig' %}
{% endblock %}
", "caregiver/settings.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/settings.html.twig");
    }
}
