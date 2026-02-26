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

/* caregiver/identity.html.twig */
class __TwigTemplate_473b9d3b08f25e3ee9cf4d25e8911473 extends Template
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
        return "caregiver/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/identity.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/identity.html.twig"));

        $this->parent = $this->load("caregiver/base_dashboard.html.twig", 1);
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

        yield "Documento de Identidad - Cuidador";
        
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
        yield "<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">🪪 Documento de Identidad</h1>
    <p class=\"text-gray-600 mt-1\">Sube tu documento de identidad para verificar tu cuenta</p>
</div>

<!-- Estado actual -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"flex items-center justify-between mb-4\">
        <h2 class=\"text-xl font-bold text-gray-900\">Estado de verificación</h2>
        ";
        // line 15
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 15, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 15)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 16
            yield "            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800\">
                ✓ Verificado
            </span>
        ";
        } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,         // line 19
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 19, $this->source); })()), "hasIdentityDocument", [], "method", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800\">
                ⏳ En revisión
            </span>
        ";
        } else {
            // line 24
            yield "            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800\">
                ⚠ Pendiente
            </span>
        ";
        }
        // line 28
        yield "    </div>

    ";
        // line 30
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 30, $this->source); })()), "isIdentityVerified", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 31
            yield "        <div class=\"bg-green-50 border border-green-200 rounded-lg p-4\">
            <p class=\"text-sm text-green-900\">
                <strong>✓ Tu identidad ha sido verificada</strong><br>
                Has completado el proceso de verificación de identidad correctamente.
            </p>
        </div>
    ";
        } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,         // line 37
(isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 37, $this->source); })()), "hasIdentityDocument", [], "method", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 38
            yield "        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4\">
            <p class=\"text-sm text-yellow-900\">
                <strong>⏳ Documento en revisión</strong><br>
                Tu documento está siendo revisado por nuestro equipo. Te notificaremos cuando se complete la verificación.
            </p>
        </div>
    ";
        } else {
            // line 45
            yield "        <div class=\"bg-red-50 border border-red-200 rounded-lg p-4\">
            <p class=\"text-sm text-red-900\">
                <strong>⚠ Verificación pendiente</strong><br>
                Debes subir tu documento de identidad para poder trabajar en la plataforma.
            </p>
        </div>
    ";
        }
        // line 52
        yield "</div>

<!-- Upload/Gestión del documento -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">Documento de identidad</h2>

    ";
        // line 58
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 58, $this->source); })()), "hasIdentityDocument", [], "method", false, false, false, 58)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 59
            yield "        <!-- Documento cargado -->
        <div class=\"bg-gray-50 rounded-lg p-4 mb-4\">
            <div class=\"flex items-center justify-between\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-blue-100 rounded-full\">
                        <svg class=\"w-6 h-6 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"font-medium text-gray-900\">Documento de identidad subido</p>
                        <p class=\"text-sm text-gray-500\">DNI, NIE o Pasaporte</p>
                    </div>
                </div>
                <div class=\"flex gap-2\">
                    <button onclick=\"viewIdentityDocument()\"
                            class=\"px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700\">
                        👁️ Ver
                    </button>
                    <button onclick=\"if(confirm('¿Estás seguro de eliminar este documento?')) deleteIdentityDocument()\"
                            class=\"px-4 py-2 text-sm font-medium text-red-600 hover:text-red-700\">
                        🗑️ Eliminar
                    </button>
                </div>
            </div>
        </div>

        <!-- Reemplazar documento -->
        <div x-data=\"{ showReplace: false }\">
            <button @click=\"showReplace = !showReplace\"
                    class=\"text-sm text-gray-600 hover:text-gray-900\">
                ↻ Reemplazar documento
            </button>

            <div x-show=\"showReplace\" x-transition class=\"mt-4\">
                <form @submit.prevent=\"uploadIdentityDocument()\" id=\"replaceIdentityForm\" class=\"space-y-4\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Nuevo documento (PDF, JPG, PNG - máx. 5MB)
                        </label>
                        <input type=\"file\"
                               id=\"replaceIdentityFile\"
                               accept=\".pdf,.jpg,.jpeg,.png\"
                               class=\"block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100\"
                               required>
                    </div>
                    <button type=\"submit\"
                            class=\"px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium\">
                        📤 Subir nuevo documento
                    </button>
                </form>
            </div>
        </div>
    ";
        } else {
            // line 118
            yield "        <!-- Subir documento -->
        <div class=\"space-y-4\">
            <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4\">
                <p class=\"text-sm text-blue-900\">
                    <strong>Documentos aceptados:</strong> DNI, NIE o Pasaporte<br>
                    <strong>Formatos:</strong> PDF, JPG, PNG (máximo 5MB)
                </p>
            </div>

            <form @submit.prevent=\"uploadIdentityDocument()\" id=\"identityForm\" class=\"space-y-4\">
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Documento de identidad *
                    </label>
                    <input type=\"file\"
                           id=\"identityFile\"
                           accept=\".pdf,.jpg,.jpeg,.png\"
                           class=\"block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100\"
                           required>
                    <p class=\"text-xs text-gray-500 mt-1\">
                        Asegúrate de que todos los datos sean legibles
                    </p>
                </div>

                <div class=\"bg-gray-50 border border-gray-300 rounded-lg p-4\">
                    <p class=\"text-sm text-gray-700 mb-2\"><strong>Importante:</strong></p>
                    <ul class=\"text-sm text-gray-600 space-y-1 list-disc list-inside\">
                        <li>La foto debe ser clara y legible</li>
                        <li>Todos los datos deben ser visibles</li>
                        <li>El documento debe estar vigente</li>
                        <li>No se aceptan documentos editados o modificados</li>
                    </ul>
                </div>

                <button type=\"submit\"
                        class=\"w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium\">
                    📤 Subir documento de identidad
                </button>
            </form>
        </div>
    ";
        }
        // line 164
        yield "</div>

<script>
function showToast(message, type = 'info') {
    window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message, type }
    }));
}

async function uploadIdentityDocument() {
    const fileInput = document.getElementById('";
        // line 174
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 174, $this->source); })()), "hasIdentityDocument", [], "method", false, false, false, 174)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("replaceIdentityFile") : ("identityFile"));
        yield "');
    const file = fileInput.files[0];

    if (!file) {
        showToast('Por favor selecciona un archivo', 'warning');
        return;
    }

    // Validar tamaño
    if (file.size > 5 * 1024 * 1024) {
        showToast('El archivo es demasiado grande. Máximo 5MB', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('file', file);

    try {
        const response = await fetch('/api/caregiver/identity-document', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (response.ok) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showToast(data.error || 'No se pudo subir el documento', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al subir el documento', 'error');
    }
}

async function deleteIdentityDocument() {
    try {
        const response = await fetch('/api/caregiver/identity-document', {
            method: 'DELETE'
        });

        const data = await response.json();

        if (response.ok) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showToast(data.error || 'No se pudo eliminar', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al eliminar el documento', 'error');
    }
}

async function viewIdentityDocument() {
    try {
        const response = await fetch('/api/caregiver/identity-document/view');
        const data = await response.json();

        if (response.ok && data.url) {
            window.open(data.url, '_blank');
        } else {
            showToast(data.error || 'No se pudo abrir el documento', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al abrir el documento', 'error');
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
        return "caregiver/identity.html.twig";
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
        return array (  297 => 174,  285 => 164,  237 => 118,  176 => 59,  174 => 58,  166 => 52,  157 => 45,  148 => 38,  146 => 37,  138 => 31,  136 => 30,  132 => 28,  126 => 24,  120 => 20,  118 => 19,  113 => 16,  111 => 15,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block title %}Documento de Identidad - Cuidador{% endblock %}

{% block content %}
<div class=\"mb-6\">
    <h1 class=\"text-3xl font-bold text-gray-900\">🪪 Documento de Identidad</h1>
    <p class=\"text-gray-600 mt-1\">Sube tu documento de identidad para verificar tu cuenta</p>
</div>

<!-- Estado actual -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6\">
    <div class=\"flex items-center justify-between mb-4\">
        <h2 class=\"text-xl font-bold text-gray-900\">Estado de verificación</h2>
        {% if caregiver.isIdentityVerified %}
            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800\">
                ✓ Verificado
            </span>
        {% elseif caregiver.hasIdentityDocument() %}
            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800\">
                ⏳ En revisión
            </span>
        {% else %}
            <span class=\"inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800\">
                ⚠ Pendiente
            </span>
        {% endif %}
    </div>

    {% if caregiver.isIdentityVerified %}
        <div class=\"bg-green-50 border border-green-200 rounded-lg p-4\">
            <p class=\"text-sm text-green-900\">
                <strong>✓ Tu identidad ha sido verificada</strong><br>
                Has completado el proceso de verificación de identidad correctamente.
            </p>
        </div>
    {% elseif caregiver.hasIdentityDocument() %}
        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4\">
            <p class=\"text-sm text-yellow-900\">
                <strong>⏳ Documento en revisión</strong><br>
                Tu documento está siendo revisado por nuestro equipo. Te notificaremos cuando se complete la verificación.
            </p>
        </div>
    {% else %}
        <div class=\"bg-red-50 border border-red-200 rounded-lg p-4\">
            <p class=\"text-sm text-red-900\">
                <strong>⚠ Verificación pendiente</strong><br>
                Debes subir tu documento de identidad para poder trabajar en la plataforma.
            </p>
        </div>
    {% endif %}
</div>

<!-- Upload/Gestión del documento -->
<div class=\"bg-white rounded-lg shadow-sm border border-gray-200 p-6\">
    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">Documento de identidad</h2>

    {% if caregiver.hasIdentityDocument() %}
        <!-- Documento cargado -->
        <div class=\"bg-gray-50 rounded-lg p-4 mb-4\">
            <div class=\"flex items-center justify-between\">
                <div class=\"flex items-center gap-3\">
                    <div class=\"p-3 bg-blue-100 rounded-full\">
                        <svg class=\"w-6 h-6 text-blue-600\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z\" clip-rule=\"evenodd\"/>
                        </svg>
                    </div>
                    <div>
                        <p class=\"font-medium text-gray-900\">Documento de identidad subido</p>
                        <p class=\"text-sm text-gray-500\">DNI, NIE o Pasaporte</p>
                    </div>
                </div>
                <div class=\"flex gap-2\">
                    <button onclick=\"viewIdentityDocument()\"
                            class=\"px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700\">
                        👁️ Ver
                    </button>
                    <button onclick=\"if(confirm('¿Estás seguro de eliminar este documento?')) deleteIdentityDocument()\"
                            class=\"px-4 py-2 text-sm font-medium text-red-600 hover:text-red-700\">
                        🗑️ Eliminar
                    </button>
                </div>
            </div>
        </div>

        <!-- Reemplazar documento -->
        <div x-data=\"{ showReplace: false }\">
            <button @click=\"showReplace = !showReplace\"
                    class=\"text-sm text-gray-600 hover:text-gray-900\">
                ↻ Reemplazar documento
            </button>

            <div x-show=\"showReplace\" x-transition class=\"mt-4\">
                <form @submit.prevent=\"uploadIdentityDocument()\" id=\"replaceIdentityForm\" class=\"space-y-4\">
                    <div>
                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">
                            Nuevo documento (PDF, JPG, PNG - máx. 5MB)
                        </label>
                        <input type=\"file\"
                               id=\"replaceIdentityFile\"
                               accept=\".pdf,.jpg,.jpeg,.png\"
                               class=\"block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100\"
                               required>
                    </div>
                    <button type=\"submit\"
                            class=\"px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium\">
                        📤 Subir nuevo documento
                    </button>
                </form>
            </div>
        </div>
    {% else %}
        <!-- Subir documento -->
        <div class=\"space-y-4\">
            <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4\">
                <p class=\"text-sm text-blue-900\">
                    <strong>Documentos aceptados:</strong> DNI, NIE o Pasaporte<br>
                    <strong>Formatos:</strong> PDF, JPG, PNG (máximo 5MB)
                </p>
            </div>

            <form @submit.prevent=\"uploadIdentityDocument()\" id=\"identityForm\" class=\"space-y-4\">
                <div>
                    <label class=\"block text-sm font-medium text-gray-700 mb-2\">
                        Documento de identidad *
                    </label>
                    <input type=\"file\"
                           id=\"identityFile\"
                           accept=\".pdf,.jpg,.jpeg,.png\"
                           class=\"block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100\"
                           required>
                    <p class=\"text-xs text-gray-500 mt-1\">
                        Asegúrate de que todos los datos sean legibles
                    </p>
                </div>

                <div class=\"bg-gray-50 border border-gray-300 rounded-lg p-4\">
                    <p class=\"text-sm text-gray-700 mb-2\"><strong>Importante:</strong></p>
                    <ul class=\"text-sm text-gray-600 space-y-1 list-disc list-inside\">
                        <li>La foto debe ser clara y legible</li>
                        <li>Todos los datos deben ser visibles</li>
                        <li>El documento debe estar vigente</li>
                        <li>No se aceptan documentos editados o modificados</li>
                    </ul>
                </div>

                <button type=\"submit\"
                        class=\"w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium\">
                    📤 Subir documento de identidad
                </button>
            </form>
        </div>
    {% endif %}
</div>

<script>
function showToast(message, type = 'info') {
    window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message, type }
    }));
}

async function uploadIdentityDocument() {
    const fileInput = document.getElementById('{{ caregiver.hasIdentityDocument() ? \"replaceIdentityFile\" : \"identityFile\" }}');
    const file = fileInput.files[0];

    if (!file) {
        showToast('Por favor selecciona un archivo', 'warning');
        return;
    }

    // Validar tamaño
    if (file.size > 5 * 1024 * 1024) {
        showToast('El archivo es demasiado grande. Máximo 5MB', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('file', file);

    try {
        const response = await fetch('/api/caregiver/identity-document', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (response.ok) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showToast(data.error || 'No se pudo subir el documento', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al subir el documento', 'error');
    }
}

async function deleteIdentityDocument() {
    try {
        const response = await fetch('/api/caregiver/identity-document', {
            method: 'DELETE'
        });

        const data = await response.json();

        if (response.ok) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showToast(data.error || 'No se pudo eliminar', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al eliminar el documento', 'error');
    }
}

async function viewIdentityDocument() {
    try {
        const response = await fetch('/api/caregiver/identity-document/view');
        const data = await response.json();

        if (response.ok && data.url) {
            window.open(data.url, '_blank');
        } else {
            showToast(data.error || 'No se pudo abrir el documento', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error al abrir el documento', 'error');
    }
}
</script>
{% endblock %}
", "caregiver/identity.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/identity.html.twig");
    }
}
