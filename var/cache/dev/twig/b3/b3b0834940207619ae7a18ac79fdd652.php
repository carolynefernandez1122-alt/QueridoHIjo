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

/* caregiver/_partials/modals.html.twig */
class __TwigTemplate_7344ba4648d5aada0fee4eab4314dcca extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/_partials/modals.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/_partials/modals.html.twig"));

        // line 1
        yield "<!-- Modal de Cámara (DNI y Selfie) -->
<div x-show=\"showCameraModal\"
     x-cloak
     @keydown.escape.window=\"closeCameraModal()\"
     style=\"background-color: rgba(0, 0, 0, 0.9);\"
     class=\"fixed inset-0 flex items-center justify-center z-50 p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-2xl w-full\">
        <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
            <div>
                <h3 class=\"text-xl font-bold\" x-text=\"cameraType === 'dni' ? 'Toma foto de tu DNI' : 'Toma tu Selfie'\"></h3>
                <p class=\"text-sm text-primary-100 mt-1\" x-text=\"cameraType === 'dni' ? 'Asegúrate de que el documento se vea claro' : 'Asegúrate de que tu rostro esté bien iluminado'\"></p>
            </div>
            <button @click=\"closeCameraModal()\" class=\"text-white hover:text-primary-100\">
                <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <div class=\"p-6\">
            <div class=\"relative bg-black rounded-lg overflow-hidden\" style=\"aspect-ratio: 3/4; max-height: 500px;\">
                <video x-ref=\"selfieVideo\" autoplay playsinline class=\"w-full h-full object-cover transform scale-x-[-1]\"></video>
                <canvas x-ref=\"selfieCanvas\" class=\"hidden\"></canvas>

                <!-- Guía de rostro -->
                <div class=\"absolute inset-0 flex items-center justify-center pointer-events-none\">
                    <div class=\"w-64 h-80 border-4 border-white border-dashed rounded-full opacity-50\"></div>
                </div>
            </div>

            <div class=\"mt-6 flex justify-center gap-3\">
                <button @click=\"closeCameraModal()\" class=\"px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"captureSelfie()\" class=\"px-6 py-3 text-base font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 flex items-center gap-2\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z\"/>
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 13a3 3 0 11-6 0 3 3 0 016 0z\"/>
                    </svg>
                    <span x-text=\"cameraType === 'dni' ? 'Capturar DNI' : 'Capturar Selfie'\"></span>
                </button>
            </div>

            <div class=\"mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-3\">
                <div class=\"flex gap-2\">
                    <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <div class=\"text-sm text-yellow-800\">
                        <p class=\"font-medium\" x-text=\"cameraType === 'dni' ? 'Consejos para una buena foto:' : 'Consejos para una buena selfie:'\"></p>
                        <ul class=\"mt-1 space-y-1 text-xs\">
                            <template x-if=\"cameraType === 'dni'\">
                                <div>
                                    <li>• Coloca el DNI en una superficie plana</li>
                                    <li>• Asegúrate de que se vea todo el documento</li>
                                    <li>• Evita reflejos y sombras</li>
                                    <li>• La foto debe estar enfocada y clara</li>
                                </div>
                            </template>
                            <template x-if=\"cameraType === 'selfie'\">
                                <div>
                                    <li>• Mira directamente a la cámara</li>
                                    <li>• Asegúrate de tener buena iluminación</li>
                                    <li>• Mantén una expresión neutra</li>
                                    <li>• Centra tu rostro en el círculo guía</li>
                                </div>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de añadir certificación -->
<div x-show=\"showAddCertModal\"
     x-cloak
     @click.self=\"showAddCertModal = false\"
     @keydown.escape.window=\"showAddCertModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.3);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
        <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
            <h3 class=\"text-xl font-bold\">Añadir Certificación</h3>
            <button @click=\"showAddCertModal = false\" class=\"text-white hover:text-primary-100\">
                <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <form @submit.prevent=\"addCertification()\" class=\"p-6 space-y-4\">
            <div>
                <label for=\"certName\" class=\"block text-sm font-medium text-gray-700 mb-2\">Nombre de la certificación</label>
                <input type=\"text\"
                       x-ref=\"certName\"
                       x-model=\"newCertification.name\"
                       required
                       placeholder=\"Ej: Primeros auxilios, Curso de Alzheimer...\"
                       class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Archivo del certificado (PDF o imagen)</label>
                <div class=\"mt-1\">
                    <input type=\"file\"
                           x-ref=\"certFile\"
                           @change=\"handleCertificationFileUpload(\$event)\"
                           accept=\".pdf,.jpg,.jpeg,.png\"
                           class=\"block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100\">
                    <p class=\"mt-1 text-xs text-gray-500\">PDF, JPG o PNG (máx. 5MB)</p>
                </div>

                <div x-show=\"newCertification.file && !submittingCertification\" class=\"mt-2 flex items-center gap-2 text-sm text-green-600\">
                    <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span x-text=\"newCertification.file && newCertification.file.name ? newCertification.file.name : ''\"></span>
                </div>
            </div>

            <div class=\"flex justify-end gap-3 pt-4\">
                <button type=\"button\" @click=\"resetCertificationForm(); showAddCertModal = false\" class=\"px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" :disabled=\"!newCertification.name || !newCertification.file || submittingCertification\" class=\"px-6 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!submittingCertification\">Añadir</span>
                    <span x-show=\"submittingCertification\">Añadiendo...</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de edición de disponibilidad -->
<div x-show=\"showAvailabilityModal\"
     x-cloak
     @click.self=\"showAvailabilityModal = false\"
     @keydown.escape.window=\"showAvailabilityModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.3);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-5xl w-full my-4 sm:my-8\">
        <div class=\"bg-primary-600 text-white px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg flex justify-between items-center\">
            <div>
                <h3 class=\"text-base sm:text-lg font-bold\">🕐 Mi Disponibilidad Semanal</h3>
                <p class=\"text-xs sm:text-sm text-primary-100 hidden sm:block\">Configura tu horario habitual de trabajo</p>
            </div>
            <button @click=\"showAvailabilityModal = false\" class=\"text-white hover:text-primary-100 flex-shrink-0\">
                <svg class=\"w-5 h-5 sm:w-6 sm:h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <form @submit.prevent=\"updateWeeklyAvailability()\" class=\"p-3 sm:p-6\">
            <p class=\"text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4\">Haz clic en las franjas horarias en las que estás disponible para trabajar</p>

            ";
        // line 159
        yield from $this->load("caregiver/_partials/schedule_grid.html.twig", 159)->unwrap()->yield($context);
        // line 160
        yield "
            <div class=\"flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-gray-200\">
                <p class=\"text-xs sm:text-sm text-gray-500\">💡 Las familias verán tu disponibilidad semanal</p>
                <div class=\"flex gap-2 sm:gap-3\">
                    <button type=\"button\"
                            @click=\"showAvailabilityModal = false\"
                            class=\"flex-1 sm:flex-none px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200\">
                        Cancelar
                    </button>
                    <button type=\"submit\"
                            :disabled=\"submitting\"
                            class=\"flex-1 sm:flex-none px-4 sm:px-6 py-2 text-xs sm:text-sm font-bold text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50\">
                        <span x-show=\"!submitting\">✓ Guardar</span>
                        <span x-show=\"submitting\">⏳ Guardando...</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "caregiver/_partials/modals.html.twig";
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
        return array (  210 => 160,  208 => 159,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!-- Modal de Cámara (DNI y Selfie) -->
<div x-show=\"showCameraModal\"
     x-cloak
     @keydown.escape.window=\"closeCameraModal()\"
     style=\"background-color: rgba(0, 0, 0, 0.9);\"
     class=\"fixed inset-0 flex items-center justify-center z-50 p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-2xl w-full\">
        <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
            <div>
                <h3 class=\"text-xl font-bold\" x-text=\"cameraType === 'dni' ? 'Toma foto de tu DNI' : 'Toma tu Selfie'\"></h3>
                <p class=\"text-sm text-primary-100 mt-1\" x-text=\"cameraType === 'dni' ? 'Asegúrate de que el documento se vea claro' : 'Asegúrate de que tu rostro esté bien iluminado'\"></p>
            </div>
            <button @click=\"closeCameraModal()\" class=\"text-white hover:text-primary-100\">
                <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <div class=\"p-6\">
            <div class=\"relative bg-black rounded-lg overflow-hidden\" style=\"aspect-ratio: 3/4; max-height: 500px;\">
                <video x-ref=\"selfieVideo\" autoplay playsinline class=\"w-full h-full object-cover transform scale-x-[-1]\"></video>
                <canvas x-ref=\"selfieCanvas\" class=\"hidden\"></canvas>

                <!-- Guía de rostro -->
                <div class=\"absolute inset-0 flex items-center justify-center pointer-events-none\">
                    <div class=\"w-64 h-80 border-4 border-white border-dashed rounded-full opacity-50\"></div>
                </div>
            </div>

            <div class=\"mt-6 flex justify-center gap-3\">
                <button @click=\"closeCameraModal()\" class=\"px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button @click=\"captureSelfie()\" class=\"px-6 py-3 text-base font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 flex items-center gap-2\">
                    <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z\"/>
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 13a3 3 0 11-6 0 3 3 0 016 0z\"/>
                    </svg>
                    <span x-text=\"cameraType === 'dni' ? 'Capturar DNI' : 'Capturar Selfie'\"></span>
                </button>
            </div>

            <div class=\"mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-3\">
                <div class=\"flex gap-2\">
                    <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <div class=\"text-sm text-yellow-800\">
                        <p class=\"font-medium\" x-text=\"cameraType === 'dni' ? 'Consejos para una buena foto:' : 'Consejos para una buena selfie:'\"></p>
                        <ul class=\"mt-1 space-y-1 text-xs\">
                            <template x-if=\"cameraType === 'dni'\">
                                <div>
                                    <li>• Coloca el DNI en una superficie plana</li>
                                    <li>• Asegúrate de que se vea todo el documento</li>
                                    <li>• Evita reflejos y sombras</li>
                                    <li>• La foto debe estar enfocada y clara</li>
                                </div>
                            </template>
                            <template x-if=\"cameraType === 'selfie'\">
                                <div>
                                    <li>• Mira directamente a la cámara</li>
                                    <li>• Asegúrate de tener buena iluminación</li>
                                    <li>• Mantén una expresión neutra</li>
                                    <li>• Centra tu rostro en el círculo guía</li>
                                </div>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de añadir certificación -->
<div x-show=\"showAddCertModal\"
     x-cloak
     @click.self=\"showAddCertModal = false\"
     @keydown.escape.window=\"showAddCertModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.3);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
        <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
            <h3 class=\"text-xl font-bold\">Añadir Certificación</h3>
            <button @click=\"showAddCertModal = false\" class=\"text-white hover:text-primary-100\">
                <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <form @submit.prevent=\"addCertification()\" class=\"p-6 space-y-4\">
            <div>
                <label for=\"certName\" class=\"block text-sm font-medium text-gray-700 mb-2\">Nombre de la certificación</label>
                <input type=\"text\"
                       x-ref=\"certName\"
                       x-model=\"newCertification.name\"
                       required
                       placeholder=\"Ej: Primeros auxilios, Curso de Alzheimer...\"
                       class=\"block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
            </div>

            <div>
                <label class=\"block text-sm font-medium text-gray-700 mb-2\">Archivo del certificado (PDF o imagen)</label>
                <div class=\"mt-1\">
                    <input type=\"file\"
                           x-ref=\"certFile\"
                           @change=\"handleCertificationFileUpload(\$event)\"
                           accept=\".pdf,.jpg,.jpeg,.png\"
                           class=\"block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100\">
                    <p class=\"mt-1 text-xs text-gray-500\">PDF, JPG o PNG (máx. 5MB)</p>
                </div>

                <div x-show=\"newCertification.file && !submittingCertification\" class=\"mt-2 flex items-center gap-2 text-sm text-green-600\">
                    <svg class=\"w-5 h-5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                        <path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z\" clip-rule=\"evenodd\"/>
                    </svg>
                    <span x-text=\"newCertification.file && newCertification.file.name ? newCertification.file.name : ''\"></span>
                </div>
            </div>

            <div class=\"flex justify-end gap-3 pt-4\">
                <button type=\"button\" @click=\"resetCertificationForm(); showAddCertModal = false\" class=\"px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                    Cancelar
                </button>
                <button type=\"submit\" :disabled=\"!newCertification.name || !newCertification.file || submittingCertification\" class=\"px-6 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!submittingCertification\">Añadir</span>
                    <span x-show=\"submittingCertification\">Añadiendo...</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de edición de disponibilidad -->
<div x-show=\"showAvailabilityModal\"
     x-cloak
     @click.self=\"showAvailabilityModal = false\"
     @keydown.escape.window=\"showAvailabilityModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.3);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-5xl w-full my-4 sm:my-8\">
        <div class=\"bg-primary-600 text-white px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg flex justify-between items-center\">
            <div>
                <h3 class=\"text-base sm:text-lg font-bold\">🕐 Mi Disponibilidad Semanal</h3>
                <p class=\"text-xs sm:text-sm text-primary-100 hidden sm:block\">Configura tu horario habitual de trabajo</p>
            </div>
            <button @click=\"showAvailabilityModal = false\" class=\"text-white hover:text-primary-100 flex-shrink-0\">
                <svg class=\"w-5 h-5 sm:w-6 sm:h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <form @submit.prevent=\"updateWeeklyAvailability()\" class=\"p-3 sm:p-6\">
            <p class=\"text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4\">Haz clic en las franjas horarias en las que estás disponible para trabajar</p>

            {% include 'caregiver/_partials/schedule_grid.html.twig' %}

            <div class=\"flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-gray-200\">
                <p class=\"text-xs sm:text-sm text-gray-500\">💡 Las familias verán tu disponibilidad semanal</p>
                <div class=\"flex gap-2 sm:gap-3\">
                    <button type=\"button\"
                            @click=\"showAvailabilityModal = false\"
                            class=\"flex-1 sm:flex-none px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200\">
                        Cancelar
                    </button>
                    <button type=\"submit\"
                            :disabled=\"submitting\"
                            class=\"flex-1 sm:flex-none px-4 sm:px-6 py-2 text-xs sm:text-sm font-bold text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50\">
                        <span x-show=\"!submitting\">✓ Guardar</span>
                        <span x-show=\"submitting\">⏳ Guardando...</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
", "caregiver/_partials/modals.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/_partials/modals.html.twig");
    }
}
