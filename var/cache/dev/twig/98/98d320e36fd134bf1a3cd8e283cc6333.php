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

/* family/_partials/caregiver_modal.html.twig */
class __TwigTemplate_3f0eb3ba184319dfa11af9b2d794e268 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/_partials/caregiver_modal.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/_partials/caregiver_modal.html.twig"));

        // line 1
        yield "<!-- Modal de detalles del cuidador -->
<div x-show=\"showCaregiverModal\"
     x-cloak
     @click.self=\"showCaregiverModal = false\"
     @keydown.escape.window=\"showCaregiverModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.3);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[95vh] sm:max-h-[90vh] overflow-y-auto\" x-show=\"selectedCaregiver\">
        <div>
                <!-- Header del modal -->
                <div class=\"sticky top-0 bg-white border-b border-gray-200 px-4 sm:px-6 py-3 sm:py-4 flex justify-between items-center z-10\">
                    <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900\">Perfil del cuidador</h3>
                    <button @click=\"showCaregiverModal = false\" class=\"text-gray-400 hover:text-gray-600\">
                        <svg class=\"w-5 h-5 sm:w-6 sm:h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                        </svg>
                    </button>
                </div>

                <!-- Contenido del modal -->
                <div class=\"p-4 sm:p-6 space-y-4 sm:space-y-6\">
                    <!-- Información principal -->
                    <div class=\"flex flex-col sm:flex-row items-start gap-4 sm:gap-6\">
                        <template x-if=\"selectedCaregiver && selectedCaregiver.profilePicture && selectedCaregiver.profilePicture !== '/images/default-avatar.svg'\">
                            <img :src=\"selectedCaregiver.profilePicture\" alt=\"Profile Picture\" class=\"w-24 h-24 sm:w-32 sm:h-32 rounded-full object-cover flex-shrink-0 mx-auto sm:mx-0\">
                        </template>
                        <template x-if=\"selectedCaregiver && (!selectedCaregiver.profilePicture || selectedCaregiver.profilePicture === '/images/default-avatar.svg')\">
                            <img src=\"/images/default-avatar.svg\" alt=\"Avatar por defecto\" class=\"w-24 h-24 sm:w-32 sm:h-32 rounded-full flex-shrink-0 mx-auto sm:mx-0\">
                        </template>
                        <div class=\"flex-1 text-center sm:text-left\">
                            <div class=\"flex flex-col sm:flex-row items-center sm:items-start gap-2 mb-2\">
                                <h4 class=\"text-xl sm:text-2xl font-bold text-gray-900\" x-text=\"selectedCaregiver ? selectedCaregiver.firstName + ' ' + selectedCaregiver.lastName : ''\"></h4>
                                <!-- Badges de verificación -->
                                <div class=\"flex flex-wrap gap-2 justify-center sm:justify-start\">
                                    <template x-if=\"selectedCaregiver && selectedCaregiver.isIdentityVerified\">
                                        <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                            ✓ Identidad verificada
                                        </span>
                                    </template>
                                    <template x-if=\"selectedCaregiver && selectedCaregiver.hasValidVerifiedInsurance\">
                                        <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                            🛡️ Seguro verificado
                                        </span>
                                    </template>
                                    <template x-if=\"selectedCaregiver && selectedCaregiver.hasCertifications\">
                                        <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                            📜 Certificado
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <!-- Valoraciones -->
                            <template x-if=\"selectedCaregiver && selectedCaregiver.reviewCount > 0\">
                                <div class=\"flex items-center justify-center sm:justify-start gap-2 mb-2\">
                                    <div class=\"flex items-center\">
                                        <template x-for=\"i in 5\" :key=\"i\">
                                            <svg class=\"w-4 h-4\" :class=\"i <= Math.round(selectedCaregiver.averageRating) ? 'text-yellow-400' : 'text-gray-300'\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                            </svg>
                                        </template>
                                    </div>
                                    <span class=\"text-sm text-gray-600\" x-text=\"`\${selectedCaregiver.averageRating.toFixed(1)} (\${selectedCaregiver.reviewCount} valoraciones)`\"></span>
                                </div>
                            </template>

                            <div class=\"space-y-1 sm:space-y-2 text-gray-600 text-sm sm:text-base\">
                                <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-primary-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z\"></path>
                                    </svg>
                                    <span x-text=\"selectedCaregiver && selectedCaregiver.yearsOfExperience > 0 ? selectedCaregiver.yearsOfExperience + ' años de experiencia' : '< 1 año de experiencia'\"></span>
                                </p>
                                <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-primary-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z\"></path>
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 11a3 3 0 11-6 0 3 3 0 016 0z\"></path>
                                    </svg>
                                    <span x-text=\"selectedCaregiver ? (selectedCaregiver.city || '') + (selectedCaregiver.postalCode ? ' (' + selectedCaregiver.postalCode + ')' : '') : ''\"></span>
                                </p>

                                <!-- Tipo de trabajo y tarifas -->
                                <template x-if=\"selectedCaregiver && selectedCaregiver.workMode\">
                                    <div class=\"flex flex-col gap-2 mt-2\">
                                        <!-- Trabajo por horas -->
                                        <template x-if=\"selectedCaregiver.workMode === 'hourly' || selectedCaregiver.workMode === 'both'\">
                                            <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                                <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-primary-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"></path>
                                                </svg>
                                                <span class=\"text-lg sm:text-xl font-bold text-primary-600\" x-text=\"selectedCaregiver.hourlyRate + ' €/hora'\"></span>
                                            </p>
                                        </template>

                                        <!-- Trabajo interno -->
                                        <template x-if=\"selectedCaregiver.workMode === 'live-in' || selectedCaregiver.workMode === 'both'\">
                                            <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                                <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-purple-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"></path>
                                                </svg>
                                                <span class=\"text-lg sm:text-xl font-bold text-purple-600\" x-text=\"(selectedCaregiver.monthlyRate || 'N/A') + ' €/mes (interno)'\"></span>
                                            </p>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Trabajo Interno -->
                    <template x-if=\"selectedCaregiver && (selectedCaregiver.workMode === 'live-in' || selectedCaregiver.workMode === 'both')\">
                        <div class=\"bg-purple-50 border-2 border-purple-200 rounded-lg p-4\">
                            <h5 class=\"text-lg font-semibold text-purple-900 mb-4 flex items-center gap-2\">
                                <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"></path>
                                </svg>
                                Información de Trabajo Interno
                            </h5>
                            <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4\">
                                <div class=\"flex items-center gap-3 bg-white rounded-lg p-3 border border-purple-100\">
                                    <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center\">
                                        <span class=\"text-xl\">🚭</span>
                                    </div>
                                    <div>
                                        <p class=\"text-xs text-gray-600 font-medium\">¿Fumador/a?</p>
                                        <p class=\"text-sm font-bold text-gray-900\" x-text=\"selectedCaregiver.isSmoker === true ? 'Sí' : (selectedCaregiver.isSmoker === false ? 'No' : 'No especificado')\"></p>
                                    </div>
                                </div>

                                <div class=\"flex items-center gap-3 bg-white rounded-lg p-3 border border-purple-100\">
                                    <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center\">
                                        <span class=\"text-xl\">🚗</span>
                                    </div>
                                    <div>
                                        <p class=\"text-xs text-gray-600 font-medium\">Carnet de conducir</p>
                                        <p class=\"text-sm font-bold text-gray-900\" x-text=\"selectedCaregiver.hasDriverLicense === true ? '✅ Sí' : (selectedCaregiver.hasDriverLicense === false ? '❌ No' : 'No especificado')\"></p>
                                    </div>
                                </div>

                                <div class=\"flex items-center gap-3 bg-white rounded-lg p-3 border border-purple-100 sm:col-span-2\">
                                    <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center\">
                                        <span class=\"text-xl\">📅</span>
                                    </div>
                                    <div>
                                        <p class=\"text-xs text-gray-600 font-medium\">Disponibilidad</p>
                                        <p class=\"text-sm font-bold text-gray-900\">
                                            <span x-show=\"selectedCaregiver.availableImmediately === true\">✅ Disponible inmediatamente</span>
                                            <span x-show=\"selectedCaregiver.availableImmediately === false && selectedCaregiver.availableFrom\">
                                                Disponible desde: <span x-text=\"selectedCaregiver.availableFrom ? new Date(selectedCaregiver.availableFrom).toLocaleDateString('es-ES') : ''\"></span>
                                            </span>
                                            <span x-show=\"selectedCaregiver.availableImmediately !== true && selectedCaregiver.availableImmediately !== false\">No especificado</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Bio/Presentación -->
                    <div x-show=\"selectedCaregiver && selectedCaregiver.bio\">
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Presentación</h5>
                        <p class=\"text-gray-700 text-sm sm:text-base leading-relaxed\" x-text=\"selectedCaregiver ? selectedCaregiver.bio : ''\"></p>
                    </div>

                    <!-- Servicios -->
                    <div>
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Servicios ofrecidos</h5>
                        <div class=\"flex flex-wrap gap-2\">
                            <template x-for=\"service in (selectedCaregiver && selectedCaregiver.services ? selectedCaregiver.services : [])\" :key=\"service\">
                                <span class=\"px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-medium\" x-text=\"service\"></span>
                            </template>
                        </div>
                    </div>

                    <!-- Idiomas -->
                    <div x-show=\"selectedCaregiver && selectedCaregiver.languages && selectedCaregiver.languages.length > 0\">
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Idiomas</h5>
                        <div class=\"flex flex-wrap gap-2\">
                            <template x-for=\"language in (selectedCaregiver && selectedCaregiver.languages ? selectedCaregiver.languages : [])\" :key=\"language\">
                                <span class=\"px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium flex items-center gap-1\">
                                    <svg class=\"w-4 h-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129\"></path>
                                    </svg>
                                    <span x-text=\"language\"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    <!-- Certificaciones -->
                    <div x-show=\"selectedCaregiver && selectedCaregiver.certifications && selectedCaregiver.certifications.length > 0\">
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Certificaciones</h5>
                        <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-2\">
                            <template x-for=\"(certName, index) in (selectedCaregiver && selectedCaregiver.certifications ? selectedCaregiver.certifications : [])\" :key=\"index\">
                                <div class=\"flex items-center gap-2 px-3 py-2 bg-purple-50 border border-purple-200 rounded-lg\">
                                    <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z\"></path>
                                    </svg>
                                    <span class=\"text-sm font-medium text-purple-900\" x-text=\"certName\"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Mensaje si no hay disponibilidad configurada -->
                    <div x-show=\"proposalWorkMode === 'hourly' && selectedCaregiver && (!selectedCaregiver.availability || !selectedCaregiver.availability.weekly || Object.keys(selectedCaregiver.availability.weekly || {}).length === 0)\">
                        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4\">
                            <div class=\"flex gap-3\">
                                <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <div class=\"flex-1\">
                                    <p class=\"text-sm font-medium text-yellow-800 mb-1\">Disponibilidad no configurada</p>
                                    <p class=\"text-sm text-yellow-700\">
                                        Este cuidador aún no ha configurado su disponibilidad horaria semanal.
                                        <template x-if=\"selectedCaregiver && selectedCaregiver.workMode === 'both'\">
                                            <span class=\"font-medium\">Puedes enviarle una propuesta de trabajo interno.</span>
                                        </template>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Disponibilidad -->
                    <div x-show=\"proposalWorkMode === 'hourly' && selectedCaregiver && selectedCaregiver.availability && selectedCaregiver.availability.weekly && Object.keys(selectedCaregiver.availability.weekly || {}).length > 0\">
                        <div class=\"flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3\">
                            <h5 class=\"text-lg font-semibold text-gray-900\">Disponibilidad semanal</h5>
                            <div class=\"flex flex-wrap gap-2 text-xs\">
                                <span class=\"bg-green-100 text-green-800 px-2 py-1 rounded\">🟢 Disponible</span>
                                <span class=\"bg-red-100 text-red-800 px-2 py-1 rounded border-2 border-red-400\">❌ No disponible</span>
                                <span class=\"bg-red-100 text-red-800 px-2 py-1 rounded\">🔴 Ocupado</span>
                                <span class=\"bg-primary-100 text-primary-800 px-2 py-1 rounded\">🔵 Tu selección</span>
                            </div>
                        </div>

                        <!-- Vista móvil: formato compacto por día -->
                        <div class=\"sm:hidden space-y-3\">
                            <template x-for=\"day in ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']\" :key=\"day\">
                                <div x-show=\"selectedCaregiver && selectedCaregiver.availability && selectedCaregiver.availability.weekly && selectedCaregiver.availability.weekly[day] && selectedCaregiver.availability.weekly[day].length > 0\"
                                     class=\"bg-gray-50 rounded-lg p-3 border border-gray-200\">
                                    <div class=\"font-semibold text-gray-900 mb-2\"
                                         x-text=\"{'monday':'Lunes','tuesday':'Martes','wednesday':'Miércoles','thursday':'Jueves','friday':'Viernes','saturday':'Sábado','sunday':'Domingo'}[day]\"></div>
                                    <div class=\"space-y-2\">
                                        <template x-for=\"(renderableSlot, renderIdx) in getRenderableSlotsForDay(day)\" :key=\"`\${day}_\${renderIdx}`\">
                                            <button type=\"button\"
                                                    @click=\"renderableSlot.type !== 'conflict' && !isSlotBookedByIndex(day, renderableSlot.caregiverIndex) && openTimePickerModalByIndex(day, renderableSlot.caregiverIndex, renderableSlot.compositeKey)\"
                                                    :disabled=\"renderableSlot.type === 'conflict' || isSlotBookedByIndex(day, renderableSlot.caregiverIndex)\"
                                                    class=\"w-full px-3 py-2 rounded text-xs font-medium transition-all text-left\"
                                                    :class=\"renderableSlot.type === 'conflict' ? 'bg-red-100 text-red-800 cursor-not-allowed border-2 border-red-400' :
                                                            isSlotBookedByIndex(day, renderableSlot.caregiverIndex) ? 'bg-red-100 text-red-800 cursor-not-allowed' :
                                                            (renderableSlot.type === 'proposed' ? 'bg-primary-600 text-white ring-2 ring-primary-400 cursor-pointer' : 'bg-green-100 text-green-800 hover:bg-green-200 cursor-pointer')\">
                                                <div class=\"flex justify-between items-center\">
                                                    <template x-if=\"renderableSlot.type === 'conflict' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"font-bold\" x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'string'\" x-text=\"{'morning':'Mañana 8-12h','afternoon':'Tarde 12-18h','evening':'Noche 18-22h','night':'Madrugada 22-8h'}[renderableSlot.caregiverSlot] || renderableSlot.caregiverSlot\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'object' && renderableSlot.caregiverSlot.startTime\" x-text=\"`\${renderableSlot.caregiverSlot.startTime}-\${renderableSlot.caregiverSlot.endTime}`\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type === 'proposed' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"text-[10px] text-white bg-primary-800 px-1.5 py-0.5 rounded\">
                                                            <span x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                        </span>
                                                    </template>
                                                    <span x-show=\"renderableSlot.type === 'proposed'\">🔵</span>
                                                    <span x-show=\"renderableSlot.type === 'conflict'\">❌ Non dispo</span>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Vista desktop: grid flexible par jour -->
                        <div class=\"hidden sm:grid grid-cols-7 gap-3\">
                            <template x-for=\"day in ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']\" :key=\"day\">
                                <div class=\"bg-gray-50 rounded-lg p-3 border border-gray-200 min-h-[200px]\">
                                    <div class=\"font-semibold text-gray-900 mb-2 text-center text-sm border-b border-gray-300 pb-2\"
                                         x-text=\"{'monday':'Lunes','tuesday':'Martes','wednesday':'Miércoles','thursday':'Jueves','friday':'Viernes','saturday':'Sábado','sunday':'Domingo'}[day]\"></div>
                                    <div class=\"space-y-2\">
                                        <template x-for=\"(renderableSlot, renderIdx) in getRenderableSlotsForDay(day)\" :key=\"`\${day}_\${renderIdx}`\">
                                            <button type=\"button\"
                                                    @click=\"renderableSlot.type !== 'conflict' && !isSlotBookedByIndex(day, renderableSlot.caregiverIndex) && openTimePickerModalByIndex(day, renderableSlot.caregiverIndex, renderableSlot.compositeKey)\"
                                                    :disabled=\"renderableSlot.type === 'conflict' || isSlotBookedByIndex(day, renderableSlot.caregiverIndex)\"
                                                    class=\"w-full px-2 py-2 rounded text-xs font-medium transition-all\"
                                                    :class=\"renderableSlot.type === 'conflict' ? 'bg-red-100 text-red-800 cursor-not-allowed border-2 border-red-400' :
                                                            isSlotBookedByIndex(day, renderableSlot.caregiverIndex) ? 'bg-red-100 text-red-800 cursor-not-allowed' :
                                                            (renderableSlot.type === 'proposed' ? 'bg-primary-600 text-white ring-2 ring-primary-400 cursor-pointer' : 'bg-green-100 text-green-800 hover:bg-green-200 cursor-pointer')\">
                                                <div class=\"flex flex-col items-center gap-1\">
                                                    <template x-if=\"renderableSlot.type === 'conflict' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"font-bold\" x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'string'\" x-text=\"{'morning':'Mañana','afternoon':'Tarde','evening':'Noche','night':'Madrugada'}[renderableSlot.caregiverSlot] || renderableSlot.caregiverSlot\" class=\"font-semibold\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'object' && renderableSlot.caregiverSlot.startTime\" x-text=\"`\${renderableSlot.caregiverSlot.startTime}-\${renderableSlot.caregiverSlot.endTime}`\" class=\"font-semibold\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type === 'proposed' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"text-[10px] text-white bg-primary-800 px-1.5 py-0.5 rounded\">
                                                            <span x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                        </span>
                                                    </template>
                                                    <span x-show=\"renderableSlot.type === 'proposed'\">🔵</span>
                                                    <span x-show=\"renderableSlot.type === 'conflict'\">❌</span>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Footer del modal -->
                <div class=\"sticky bottom-0 bg-gray-50 border-t border-gray-200 px-4 sm:px-6 py-3 sm:py-4 flex flex-col sm:flex-row justify-end gap-2 sm:gap-3\">
                    <button @click=\"showCaregiverModal = false\" class=\"w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50\">
                        Cerrar
                    </button>
                    <button @click=\"showMeetingForm = true\"
                            class=\"w-full sm:w-auto px-6 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500\">
                        📤 Enviar propuesta de trabajo
                    </button>
                </div>
            </div>
    </div>
</div>

<!-- Modal de selección de horarios precisos -->
<div x-show=\"showTimePickerModal\"
     x-cloak
     @click.self=\"showTimePickerModal = false\"
     @keydown.escape.window=\"showTimePickerModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-[60] p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
        <!-- Header -->
        <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
            <div>
                <h3 class=\"text-lg font-bold\">Seleccionar horario exacto</h3>
                <p class=\"text-sm text-primary-100 mt-1\" x-text=\"getTimePickerTitle()\"></p>
            </div>
            <button @click=\"showTimePickerModal = false\" class=\"text-white hover:text-primary-100\">
                <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <!-- Contenido -->
        <div class=\"p-6 space-y-4\">
            <div class=\"grid grid-cols-2 gap-4\">
                <div>
                    <label class=\"block text-sm font-semibold text-gray-900 mb-2\">Hora de inicio</label>
                    <input type=\"time\"
                           x-model=\"customTime.start\"
                           class=\"block w-full px-3 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>
                <div>
                    <label class=\"block text-sm font-semibold text-gray-900 mb-2\">Hora de fin</label>
                    <input type=\"time\"
                           x-model=\"customTime.end\"
                           class=\"block w-full px-3 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>
            </div>

            <!-- Avertissement si hors disponibilité -->
            <template x-if=\"currentTimePickerIndex !== null && selectedCaregiver && selectedCaregiver.availability\">
                <div x-show=\"customTime.start && customTime.end && !isTimeWithinCaregiverSlot(customTime, selectedCaregiver.availability.weekly[currentTimePickerDay][extractCaregiverIndex(currentTimePickerIndex)])\"
                     class=\"bg-red-50 border-2 border-red-200 rounded-lg p-3\">
                    <div class=\"flex gap-2 items-start\">
                        <svg class=\"w-5 h-5 text-red-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <div>
                            <p class=\"text-sm font-semibold text-red-800\">⚠️ Horario fuera de disponibilidad</p>
                            <p class=\"text-sm text-red-700 mt-1\">
                                El horario seleccionado está fuera de la disponibilidad del cuidador. Por favor, ajusta las horas dentro de la franja disponible.
                            </p>
                        </div>
                    </div>
                </div>
            </template>

            <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3\">
                <p class=\"text-sm text-blue-800\">
                    💡 Especifica el horario exacto que necesitas dentro de esta franja
                </p>
            </div>
        </div>

        <!-- Botones -->
        <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
            <button type=\"button\"
                    @click=\"showTimePickerModal = false\"
                    class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                Cancelar
            </button>
            <button type=\"button\"
                    @click=\"removeCustomTime()\"
                    x-show=\"currentTimePickerIndex !== null ? hasCustomTimeForSlotByIndex(currentTimePickerDay, currentTimePickerIndex) : hasCustomTimeForSlot(currentTimePickerDay, currentTimePickerSlot)\"
                    class=\"px-4 py-2 text-sm font-medium text-red-700 bg-red-50 border border-red-300 rounded-lg hover:bg-red-100\">
                Eliminar
            </button>
            <button type=\"button\"
                    @click=\"saveCustomTime()\"
                    :disabled=\"!customTime.start || !customTime.end || (currentTimePickerIndex !== null && selectedCaregiver && selectedCaregiver.availability && !isTimeWithinCaregiverSlot(customTime, selectedCaregiver.availability.weekly[currentTimePickerDay][extractCaregiverIndex(currentTimePickerIndex)]))\"
                    class=\"px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed\">
                ✓ Confirmar
            </button>
        </div>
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
        return "family/_partials/caregiver_modal.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!-- Modal de detalles del cuidador -->
<div x-show=\"showCaregiverModal\"
     x-cloak
     @click.self=\"showCaregiverModal = false\"
     @keydown.escape.window=\"showCaregiverModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.3);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-50 p-2 sm:p-4 overflow-y-auto\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[95vh] sm:max-h-[90vh] overflow-y-auto\" x-show=\"selectedCaregiver\">
        <div>
                <!-- Header del modal -->
                <div class=\"sticky top-0 bg-white border-b border-gray-200 px-4 sm:px-6 py-3 sm:py-4 flex justify-between items-center z-10\">
                    <h3 class=\"text-xl sm:text-2xl font-bold text-gray-900\">Perfil del cuidador</h3>
                    <button @click=\"showCaregiverModal = false\" class=\"text-gray-400 hover:text-gray-600\">
                        <svg class=\"w-5 h-5 sm:w-6 sm:h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                        </svg>
                    </button>
                </div>

                <!-- Contenido del modal -->
                <div class=\"p-4 sm:p-6 space-y-4 sm:space-y-6\">
                    <!-- Información principal -->
                    <div class=\"flex flex-col sm:flex-row items-start gap-4 sm:gap-6\">
                        <template x-if=\"selectedCaregiver && selectedCaregiver.profilePicture && selectedCaregiver.profilePicture !== '/images/default-avatar.svg'\">
                            <img :src=\"selectedCaregiver.profilePicture\" alt=\"Profile Picture\" class=\"w-24 h-24 sm:w-32 sm:h-32 rounded-full object-cover flex-shrink-0 mx-auto sm:mx-0\">
                        </template>
                        <template x-if=\"selectedCaregiver && (!selectedCaregiver.profilePicture || selectedCaregiver.profilePicture === '/images/default-avatar.svg')\">
                            <img src=\"/images/default-avatar.svg\" alt=\"Avatar por defecto\" class=\"w-24 h-24 sm:w-32 sm:h-32 rounded-full flex-shrink-0 mx-auto sm:mx-0\">
                        </template>
                        <div class=\"flex-1 text-center sm:text-left\">
                            <div class=\"flex flex-col sm:flex-row items-center sm:items-start gap-2 mb-2\">
                                <h4 class=\"text-xl sm:text-2xl font-bold text-gray-900\" x-text=\"selectedCaregiver ? selectedCaregiver.firstName + ' ' + selectedCaregiver.lastName : ''\"></h4>
                                <!-- Badges de verificación -->
                                <div class=\"flex flex-wrap gap-2 justify-center sm:justify-start\">
                                    <template x-if=\"selectedCaregiver && selectedCaregiver.isIdentityVerified\">
                                        <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800\">
                                            ✓ Identidad verificada
                                        </span>
                                    </template>
                                    <template x-if=\"selectedCaregiver && selectedCaregiver.hasValidVerifiedInsurance\">
                                        <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800\">
                                            🛡️ Seguro verificado
                                        </span>
                                    </template>
                                    <template x-if=\"selectedCaregiver && selectedCaregiver.hasCertifications\">
                                        <span class=\"inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800\">
                                            📜 Certificado
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <!-- Valoraciones -->
                            <template x-if=\"selectedCaregiver && selectedCaregiver.reviewCount > 0\">
                                <div class=\"flex items-center justify-center sm:justify-start gap-2 mb-2\">
                                    <div class=\"flex items-center\">
                                        <template x-for=\"i in 5\" :key=\"i\">
                                            <svg class=\"w-4 h-4\" :class=\"i <= Math.round(selectedCaregiver.averageRating) ? 'text-yellow-400' : 'text-gray-300'\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                                <path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\"/>
                                            </svg>
                                        </template>
                                    </div>
                                    <span class=\"text-sm text-gray-600\" x-text=\"`\${selectedCaregiver.averageRating.toFixed(1)} (\${selectedCaregiver.reviewCount} valoraciones)`\"></span>
                                </div>
                            </template>

                            <div class=\"space-y-1 sm:space-y-2 text-gray-600 text-sm sm:text-base\">
                                <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-primary-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z\"></path>
                                    </svg>
                                    <span x-text=\"selectedCaregiver && selectedCaregiver.yearsOfExperience > 0 ? selectedCaregiver.yearsOfExperience + ' años de experiencia' : '< 1 año de experiencia'\"></span>
                                </p>
                                <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                    <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-primary-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z\"></path>
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 11a3 3 0 11-6 0 3 3 0 016 0z\"></path>
                                    </svg>
                                    <span x-text=\"selectedCaregiver ? (selectedCaregiver.city || '') + (selectedCaregiver.postalCode ? ' (' + selectedCaregiver.postalCode + ')' : '') : ''\"></span>
                                </p>

                                <!-- Tipo de trabajo y tarifas -->
                                <template x-if=\"selectedCaregiver && selectedCaregiver.workMode\">
                                    <div class=\"flex flex-col gap-2 mt-2\">
                                        <!-- Trabajo por horas -->
                                        <template x-if=\"selectedCaregiver.workMode === 'hourly' || selectedCaregiver.workMode === 'both'\">
                                            <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                                <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-primary-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\"></path>
                                                </svg>
                                                <span class=\"text-lg sm:text-xl font-bold text-primary-600\" x-text=\"selectedCaregiver.hourlyRate + ' €/hora'\"></span>
                                            </p>
                                        </template>

                                        <!-- Trabajo interno -->
                                        <template x-if=\"selectedCaregiver.workMode === 'live-in' || selectedCaregiver.workMode === 'both'\">
                                            <p class=\"flex items-center justify-center sm:justify-start gap-2\">
                                                <svg class=\"w-4 h-4 sm:w-5 sm:h-5 text-purple-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"></path>
                                                </svg>
                                                <span class=\"text-lg sm:text-xl font-bold text-purple-600\" x-text=\"(selectedCaregiver.monthlyRate || 'N/A') + ' €/mes (interno)'\"></span>
                                            </p>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Trabajo Interno -->
                    <template x-if=\"selectedCaregiver && (selectedCaregiver.workMode === 'live-in' || selectedCaregiver.workMode === 'both')\">
                        <div class=\"bg-purple-50 border-2 border-purple-200 rounded-lg p-4\">
                            <h5 class=\"text-lg font-semibold text-purple-900 mb-4 flex items-center gap-2\">
                                <svg class=\"w-5 h-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6\"></path>
                                </svg>
                                Información de Trabajo Interno
                            </h5>
                            <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4\">
                                <div class=\"flex items-center gap-3 bg-white rounded-lg p-3 border border-purple-100\">
                                    <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center\">
                                        <span class=\"text-xl\">🚭</span>
                                    </div>
                                    <div>
                                        <p class=\"text-xs text-gray-600 font-medium\">¿Fumador/a?</p>
                                        <p class=\"text-sm font-bold text-gray-900\" x-text=\"selectedCaregiver.isSmoker === true ? 'Sí' : (selectedCaregiver.isSmoker === false ? 'No' : 'No especificado')\"></p>
                                    </div>
                                </div>

                                <div class=\"flex items-center gap-3 bg-white rounded-lg p-3 border border-purple-100\">
                                    <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center\">
                                        <span class=\"text-xl\">🚗</span>
                                    </div>
                                    <div>
                                        <p class=\"text-xs text-gray-600 font-medium\">Carnet de conducir</p>
                                        <p class=\"text-sm font-bold text-gray-900\" x-text=\"selectedCaregiver.hasDriverLicense === true ? '✅ Sí' : (selectedCaregiver.hasDriverLicense === false ? '❌ No' : 'No especificado')\"></p>
                                    </div>
                                </div>

                                <div class=\"flex items-center gap-3 bg-white rounded-lg p-3 border border-purple-100 sm:col-span-2\">
                                    <div class=\"flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center\">
                                        <span class=\"text-xl\">📅</span>
                                    </div>
                                    <div>
                                        <p class=\"text-xs text-gray-600 font-medium\">Disponibilidad</p>
                                        <p class=\"text-sm font-bold text-gray-900\">
                                            <span x-show=\"selectedCaregiver.availableImmediately === true\">✅ Disponible inmediatamente</span>
                                            <span x-show=\"selectedCaregiver.availableImmediately === false && selectedCaregiver.availableFrom\">
                                                Disponible desde: <span x-text=\"selectedCaregiver.availableFrom ? new Date(selectedCaregiver.availableFrom).toLocaleDateString('es-ES') : ''\"></span>
                                            </span>
                                            <span x-show=\"selectedCaregiver.availableImmediately !== true && selectedCaregiver.availableImmediately !== false\">No especificado</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Bio/Presentación -->
                    <div x-show=\"selectedCaregiver && selectedCaregiver.bio\">
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Presentación</h5>
                        <p class=\"text-gray-700 text-sm sm:text-base leading-relaxed\" x-text=\"selectedCaregiver ? selectedCaregiver.bio : ''\"></p>
                    </div>

                    <!-- Servicios -->
                    <div>
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Servicios ofrecidos</h5>
                        <div class=\"flex flex-wrap gap-2\">
                            <template x-for=\"service in (selectedCaregiver && selectedCaregiver.services ? selectedCaregiver.services : [])\" :key=\"service\">
                                <span class=\"px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-medium\" x-text=\"service\"></span>
                            </template>
                        </div>
                    </div>

                    <!-- Idiomas -->
                    <div x-show=\"selectedCaregiver && selectedCaregiver.languages && selectedCaregiver.languages.length > 0\">
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Idiomas</h5>
                        <div class=\"flex flex-wrap gap-2\">
                            <template x-for=\"language in (selectedCaregiver && selectedCaregiver.languages ? selectedCaregiver.languages : [])\" :key=\"language\">
                                <span class=\"px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium flex items-center gap-1\">
                                    <svg class=\"w-4 h-4\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129\"></path>
                                    </svg>
                                    <span x-text=\"language\"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    <!-- Certificaciones -->
                    <div x-show=\"selectedCaregiver && selectedCaregiver.certifications && selectedCaregiver.certifications.length > 0\">
                        <h5 class=\"text-lg font-semibold text-gray-900 mb-3\">Certificaciones</h5>
                        <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-2\">
                            <template x-for=\"(certName, index) in (selectedCaregiver && selectedCaregiver.certifications ? selectedCaregiver.certifications : [])\" :key=\"index\">
                                <div class=\"flex items-center gap-2 px-3 py-2 bg-purple-50 border border-purple-200 rounded-lg\">
                                    <svg class=\"w-5 h-5 text-purple-600 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z\"></path>
                                    </svg>
                                    <span class=\"text-sm font-medium text-purple-900\" x-text=\"certName\"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Mensaje si no hay disponibilidad configurada -->
                    <div x-show=\"proposalWorkMode === 'hourly' && selectedCaregiver && (!selectedCaregiver.availability || !selectedCaregiver.availability.weekly || Object.keys(selectedCaregiver.availability.weekly || {}).length === 0)\">
                        <div class=\"bg-yellow-50 border border-yellow-200 rounded-lg p-4\">
                            <div class=\"flex gap-3\">
                                <svg class=\"w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                                    <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                                </svg>
                                <div class=\"flex-1\">
                                    <p class=\"text-sm font-medium text-yellow-800 mb-1\">Disponibilidad no configurada</p>
                                    <p class=\"text-sm text-yellow-700\">
                                        Este cuidador aún no ha configurado su disponibilidad horaria semanal.
                                        <template x-if=\"selectedCaregiver && selectedCaregiver.workMode === 'both'\">
                                            <span class=\"font-medium\">Puedes enviarle una propuesta de trabajo interno.</span>
                                        </template>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Disponibilidad -->
                    <div x-show=\"proposalWorkMode === 'hourly' && selectedCaregiver && selectedCaregiver.availability && selectedCaregiver.availability.weekly && Object.keys(selectedCaregiver.availability.weekly || {}).length > 0\">
                        <div class=\"flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3\">
                            <h5 class=\"text-lg font-semibold text-gray-900\">Disponibilidad semanal</h5>
                            <div class=\"flex flex-wrap gap-2 text-xs\">
                                <span class=\"bg-green-100 text-green-800 px-2 py-1 rounded\">🟢 Disponible</span>
                                <span class=\"bg-red-100 text-red-800 px-2 py-1 rounded border-2 border-red-400\">❌ No disponible</span>
                                <span class=\"bg-red-100 text-red-800 px-2 py-1 rounded\">🔴 Ocupado</span>
                                <span class=\"bg-primary-100 text-primary-800 px-2 py-1 rounded\">🔵 Tu selección</span>
                            </div>
                        </div>

                        <!-- Vista móvil: formato compacto por día -->
                        <div class=\"sm:hidden space-y-3\">
                            <template x-for=\"day in ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']\" :key=\"day\">
                                <div x-show=\"selectedCaregiver && selectedCaregiver.availability && selectedCaregiver.availability.weekly && selectedCaregiver.availability.weekly[day] && selectedCaregiver.availability.weekly[day].length > 0\"
                                     class=\"bg-gray-50 rounded-lg p-3 border border-gray-200\">
                                    <div class=\"font-semibold text-gray-900 mb-2\"
                                         x-text=\"{'monday':'Lunes','tuesday':'Martes','wednesday':'Miércoles','thursday':'Jueves','friday':'Viernes','saturday':'Sábado','sunday':'Domingo'}[day]\"></div>
                                    <div class=\"space-y-2\">
                                        <template x-for=\"(renderableSlot, renderIdx) in getRenderableSlotsForDay(day)\" :key=\"`\${day}_\${renderIdx}`\">
                                            <button type=\"button\"
                                                    @click=\"renderableSlot.type !== 'conflict' && !isSlotBookedByIndex(day, renderableSlot.caregiverIndex) && openTimePickerModalByIndex(day, renderableSlot.caregiverIndex, renderableSlot.compositeKey)\"
                                                    :disabled=\"renderableSlot.type === 'conflict' || isSlotBookedByIndex(day, renderableSlot.caregiverIndex)\"
                                                    class=\"w-full px-3 py-2 rounded text-xs font-medium transition-all text-left\"
                                                    :class=\"renderableSlot.type === 'conflict' ? 'bg-red-100 text-red-800 cursor-not-allowed border-2 border-red-400' :
                                                            isSlotBookedByIndex(day, renderableSlot.caregiverIndex) ? 'bg-red-100 text-red-800 cursor-not-allowed' :
                                                            (renderableSlot.type === 'proposed' ? 'bg-primary-600 text-white ring-2 ring-primary-400 cursor-pointer' : 'bg-green-100 text-green-800 hover:bg-green-200 cursor-pointer')\">
                                                <div class=\"flex justify-between items-center\">
                                                    <template x-if=\"renderableSlot.type === 'conflict' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"font-bold\" x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'string'\" x-text=\"{'morning':'Mañana 8-12h','afternoon':'Tarde 12-18h','evening':'Noche 18-22h','night':'Madrugada 22-8h'}[renderableSlot.caregiverSlot] || renderableSlot.caregiverSlot\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'object' && renderableSlot.caregiverSlot.startTime\" x-text=\"`\${renderableSlot.caregiverSlot.startTime}-\${renderableSlot.caregiverSlot.endTime}`\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type === 'proposed' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"text-[10px] text-white bg-primary-800 px-1.5 py-0.5 rounded\">
                                                            <span x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                        </span>
                                                    </template>
                                                    <span x-show=\"renderableSlot.type === 'proposed'\">🔵</span>
                                                    <span x-show=\"renderableSlot.type === 'conflict'\">❌ Non dispo</span>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Vista desktop: grid flexible par jour -->
                        <div class=\"hidden sm:grid grid-cols-7 gap-3\">
                            <template x-for=\"day in ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']\" :key=\"day\">
                                <div class=\"bg-gray-50 rounded-lg p-3 border border-gray-200 min-h-[200px]\">
                                    <div class=\"font-semibold text-gray-900 mb-2 text-center text-sm border-b border-gray-300 pb-2\"
                                         x-text=\"{'monday':'Lunes','tuesday':'Martes','wednesday':'Miércoles','thursday':'Jueves','friday':'Viernes','saturday':'Sábado','sunday':'Domingo'}[day]\"></div>
                                    <div class=\"space-y-2\">
                                        <template x-for=\"(renderableSlot, renderIdx) in getRenderableSlotsForDay(day)\" :key=\"`\${day}_\${renderIdx}`\">
                                            <button type=\"button\"
                                                    @click=\"renderableSlot.type !== 'conflict' && !isSlotBookedByIndex(day, renderableSlot.caregiverIndex) && openTimePickerModalByIndex(day, renderableSlot.caregiverIndex, renderableSlot.compositeKey)\"
                                                    :disabled=\"renderableSlot.type === 'conflict' || isSlotBookedByIndex(day, renderableSlot.caregiverIndex)\"
                                                    class=\"w-full px-2 py-2 rounded text-xs font-medium transition-all\"
                                                    :class=\"renderableSlot.type === 'conflict' ? 'bg-red-100 text-red-800 cursor-not-allowed border-2 border-red-400' :
                                                            isSlotBookedByIndex(day, renderableSlot.caregiverIndex) ? 'bg-red-100 text-red-800 cursor-not-allowed' :
                                                            (renderableSlot.type === 'proposed' ? 'bg-primary-600 text-white ring-2 ring-primary-400 cursor-pointer' : 'bg-green-100 text-green-800 hover:bg-green-200 cursor-pointer')\">
                                                <div class=\"flex flex-col items-center gap-1\">
                                                    <template x-if=\"renderableSlot.type === 'conflict' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"font-bold\" x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'string'\" x-text=\"{'morning':'Mañana','afternoon':'Tarde','evening':'Noche','night':'Madrugada'}[renderableSlot.caregiverSlot] || renderableSlot.caregiverSlot\" class=\"font-semibold\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type !== 'conflict'\">
                                                        <span x-show=\"typeof renderableSlot.caregiverSlot === 'object' && renderableSlot.caregiverSlot.startTime\" x-text=\"`\${renderableSlot.caregiverSlot.startTime}-\${renderableSlot.caregiverSlot.endTime}`\" class=\"font-semibold\"></span>
                                                    </template>
                                                    <template x-if=\"renderableSlot.type === 'proposed' && getCustomTimeForCompositeKey(day, renderableSlot.compositeKey)\">
                                                        <span class=\"text-[10px] text-white bg-primary-800 px-1.5 py-0.5 rounded\">
                                                            <span x-text=\"`\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).start}-\${getCustomTimeForCompositeKey(day, renderableSlot.compositeKey).end}`\"></span>
                                                        </span>
                                                    </template>
                                                    <span x-show=\"renderableSlot.type === 'proposed'\">🔵</span>
                                                    <span x-show=\"renderableSlot.type === 'conflict'\">❌</span>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Footer del modal -->
                <div class=\"sticky bottom-0 bg-gray-50 border-t border-gray-200 px-4 sm:px-6 py-3 sm:py-4 flex flex-col sm:flex-row justify-end gap-2 sm:gap-3\">
                    <button @click=\"showCaregiverModal = false\" class=\"w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50\">
                        Cerrar
                    </button>
                    <button @click=\"showMeetingForm = true\"
                            class=\"w-full sm:w-auto px-6 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500\">
                        📤 Enviar propuesta de trabajo
                    </button>
                </div>
            </div>
    </div>
</div>

<!-- Modal de selección de horarios precisos -->
<div x-show=\"showTimePickerModal\"
     x-cloak
     @click.self=\"showTimePickerModal = false\"
     @keydown.escape.window=\"showTimePickerModal = false\"
     style=\"background-color: rgba(0, 0, 0, 0.5);\"
     class=\"fixed inset-0 backdrop-blur-sm flex items-center justify-center z-[60] p-4\">
    <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full\">
        <!-- Header -->
        <div class=\"bg-primary-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center\">
            <div>
                <h3 class=\"text-lg font-bold\">Seleccionar horario exacto</h3>
                <p class=\"text-sm text-primary-100 mt-1\" x-text=\"getTimePickerTitle()\"></p>
            </div>
            <button @click=\"showTimePickerModal = false\" class=\"text-white hover:text-primary-100\">
                <svg class=\"w-6 h-6\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"></path>
                </svg>
            </button>
        </div>

        <!-- Contenido -->
        <div class=\"p-6 space-y-4\">
            <div class=\"grid grid-cols-2 gap-4\">
                <div>
                    <label class=\"block text-sm font-semibold text-gray-900 mb-2\">Hora de inicio</label>
                    <input type=\"time\"
                           x-model=\"customTime.start\"
                           class=\"block w-full px-3 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>
                <div>
                    <label class=\"block text-sm font-semibold text-gray-900 mb-2\">Hora de fin</label>
                    <input type=\"time\"
                           x-model=\"customTime.end\"
                           class=\"block w-full px-3 py-2 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500\">
                </div>
            </div>

            <!-- Avertissement si hors disponibilité -->
            <template x-if=\"currentTimePickerIndex !== null && selectedCaregiver && selectedCaregiver.availability\">
                <div x-show=\"customTime.start && customTime.end && !isTimeWithinCaregiverSlot(customTime, selectedCaregiver.availability.weekly[currentTimePickerDay][extractCaregiverIndex(currentTimePickerIndex)])\"
                     class=\"bg-red-50 border-2 border-red-200 rounded-lg p-3\">
                    <div class=\"flex gap-2 items-start\">
                        <svg class=\"w-5 h-5 text-red-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                            <path fill-rule=\"evenodd\" d=\"M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z\" clip-rule=\"evenodd\"/>
                        </svg>
                        <div>
                            <p class=\"text-sm font-semibold text-red-800\">⚠️ Horario fuera de disponibilidad</p>
                            <p class=\"text-sm text-red-700 mt-1\">
                                El horario seleccionado está fuera de la disponibilidad del cuidador. Por favor, ajusta las horas dentro de la franja disponible.
                            </p>
                        </div>
                    </div>
                </div>
            </template>

            <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-3\">
                <p class=\"text-sm text-blue-800\">
                    💡 Especifica el horario exacto que necesitas dentro de esta franja
                </p>
            </div>
        </div>

        <!-- Botones -->
        <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end gap-3\">
            <button type=\"button\"
                    @click=\"showTimePickerModal = false\"
                    class=\"px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50\">
                Cancelar
            </button>
            <button type=\"button\"
                    @click=\"removeCustomTime()\"
                    x-show=\"currentTimePickerIndex !== null ? hasCustomTimeForSlotByIndex(currentTimePickerDay, currentTimePickerIndex) : hasCustomTimeForSlot(currentTimePickerDay, currentTimePickerSlot)\"
                    class=\"px-4 py-2 text-sm font-medium text-red-700 bg-red-50 border border-red-300 rounded-lg hover:bg-red-100\">
                Eliminar
            </button>
            <button type=\"button\"
                    @click=\"saveCustomTime()\"
                    :disabled=\"!customTime.start || !customTime.end || (currentTimePickerIndex !== null && selectedCaregiver && selectedCaregiver.availability && !isTimeWithinCaregiverSlot(customTime, selectedCaregiver.availability.weekly[currentTimePickerDay][extractCaregiverIndex(currentTimePickerIndex)]))\"
                    class=\"px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed\">
                ✓ Confirmar
            </button>
        </div>
    </div>
</div>
", "family/_partials/caregiver_modal.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/_partials/caregiver_modal.html.twig");
    }
}
