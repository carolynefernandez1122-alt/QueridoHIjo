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

/* legal/terms.html.twig */
class __TwigTemplate_cc818751fea353b485ea336678a8f33e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "legal/terms.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "legal/terms.html.twig"));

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

        yield "Términos y Condiciones - QueridoHijo";
        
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
        yield "<div class=\"min-h-screen bg-gray-50\">
    <!-- Header -->
    <header class=\"bg-white shadow-sm\">
        <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6\">
            <div class=\"flex items-center justify-between\">
                <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"text-primary-600 hover:text-primary-700 font-medium\">
                    ← Volver al inicio
                </a>
                <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Términos y Condiciones</h1>
                <div class=\"w-24\"></div> <!-- Spacer for centering -->
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12\">
        <div class=\"bg-white rounded-lg shadow-sm p-6 sm:p-8 space-y-8\">

            <div class=\"prose prose-primary max-w-none\">
                <p class=\"text-sm text-gray-600 mb-8\">Última actualización: ";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "d/m/Y"), "html", null, true);
        yield "</p>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">1. Aceptación de los términos</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Al acceder y utilizar la plataforma QueridoHijo, usted acepta estar sujeto a estos Términos y Condiciones,
                        todas las leyes y regulaciones aplicables, y acepta que es responsable del cumplimiento de todas las leyes
                        locales aplicables. Si no está de acuerdo con alguno de estos términos, tiene prohibido usar o acceder a este sitio.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">2. Descripción del servicio</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        QueridoHijo es una plataforma marketplace que conecta familias con cuidadores profesionales independientes
                        para el cuidado de personas mayores. Actuamos como intermediarios facilitando:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>La búsqueda y selección de cuidadores verificados</li>
                        <li>La comunicación entre familias y cuidadores</li>
                        <li>La gestión de horarios y planificación de servicios</li>
                        <li>El sistema de valoraciones y reseñas</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">3. Naturaleza de la relación</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        Es importante comprender que:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Los cuidadores son profesionales independientes (autónomos), no empleados de QueridoHijo</li>
                        <li>QueridoHijo actúa únicamente como plataforma de conexión y no es parte del contrato de servicios entre familia y cuidador</li>
                        <li>La relación contractual de prestación de servicios se establece directamente entre la familia y el cuidador</li>
                        <li>QueridoHijo cobra una comisión del 10% sobre cada transacción por los servicios de la plataforma:
                            <ul class=\"list-circle pl-6 mt-2 space-y-1\">
                                <li>Trabajo por horas: 10% de cada transacción</li>
                                <li>Trabajo interno: 10% del primer mes de salario únicamente</li>
                            </ul>
                        </li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">4. Registro y cuentas de usuario</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">4.1 Para Familias:</h3>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Debe proporcionar información veraz y completa</li>
                        <li>Es responsable de mantener la confidencialidad de su cuenta</li>
                        <li>Debe notificar inmediatamente cualquier uso no autorizado</li>
                        <li>Debe tener capacidad legal para contratar servicios</li>
                    </ul>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">4.2 Para Cuidadores:</h3>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Debe ser mayor de 18 años y tener capacidad legal para trabajar en España</li>
                        <li>Debe estar registrado como autónomo o tener la capacidad legal de prestar servicios</li>
                        <li>Debe proporcionar documentación veraz para verificación</li>
                        <li>Debe mantener un seguro de responsabilidad profesional vigente</li>
                        <li>Debe completar la formación obligatoria proporcionada por QueridoHijo</li>
                        <li>Acepta cumplir con los estándares de calidad establecidos por la plataforma</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">5. Verificación y estándares de calidad</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        QueridoHijo implementa un proceso de verificación que incluye:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Verificación de identidad y documentación</li>
                        <li>Comprobación de referencias y experiencia profesional</li>
                        <li>Formación obligatoria en estándares de cuidado</li>
                        <li>Evaluación continua basada en valoraciones de familias</li>
                        <li>Derecho a suspender o eliminar cuentas que no cumplan los estándares</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">6. Uso de la plataforma</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">Está prohibido:</h3>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Proporcionar información falsa o engañosa</li>
                        <li>Contactar con cuidadores/familias fuera de la plataforma para evitar comisiones</li>
                        <li>Acosar, amenazar o discriminar a otros usuarios</li>
                        <li>Usar la plataforma para fines ilegales</li>
                        <li>Intentar acceder a cuentas de otros usuarios</li>
                        <li>Publicar contenido ofensivo, difamatorio o inapropiado</li>
                        <li>Realizar scraping o extracción automatizada de datos</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">7. Pagos y comisiones</h2>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Las familias pagan por los servicios a través de la plataforma</li>
                        <li>QueridoHijo retiene una comisión del 10% que varía según el tipo de trabajo:
                            <ul class=\"list-circle pl-6 mt-2 space-y-1\">
                                <li><strong>Trabajo por horas:</strong> 10% de cada transacción</li>
                                <li><strong>Trabajo interno (con residencia):</strong> 10% del primer mes de salario únicamente</li>
                            </ul>
                        </li>
                        <li>Los cuidadores reciben el pago neto después de deducir la comisión</li>
                        <li>Los pagos se procesan según los términos acordados en cada reserva</li>
                        <li>Todas las transacciones deben realizarse a través de la plataforma</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">8. Cancelaciones y reembolsos</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        Las políticas de cancelación dependen del timing:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li><strong>Más de 48 horas antes:</strong> Reembolso completo</li>
                        <li><strong>24-48 horas antes:</strong> Reembolso del 50%</li>
                        <li><strong>Menos de 24 horas:</strong> Sin reembolso, salvo causa justificada</li>
                        <li><strong>Emergencias médicas:</strong> Evaluadas caso por caso</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">9. Responsabilidad y limitación de responsabilidad</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">9.1 Limitaciones:</h3>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        QueridoHijo no se responsabiliza de:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>La calidad de los servicios prestados por los cuidadores independientes</li>
                        <li>Daños, lesiones o pérdidas derivadas de los servicios de cuidado</li>
                        <li>Disputas entre familias y cuidadores</li>
                        <li>Información proporcionada por los usuarios que resulte ser falsa</li>
                        <li>Interrupciones del servicio de la plataforma</li>
                    </ul>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">9.2 Obligaciones:</h3>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Sin embargo, QueridoHijo se compromete a:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Verificar la documentación de los cuidadores</li>
                        <li>Proporcionar formación en estándares de calidad</li>
                        <li>Mediar en conflictos cuando sea posible</li>
                        <li>Eliminar cuidadores que no cumplan los estándares</li>
                        <li>Mantener un sistema de valoraciones transparente</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">10. Seguros</h2>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Los cuidadores deben mantener un seguro de responsabilidad profesional</li>
                        <li>Las familias son responsables de cualquier seguro adicional que deseen contratar</li>
                        <li>QueridoHijo puede ofrecer información sobre opciones de seguro, pero no es una aseguradora</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">11. Propiedad intelectual</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Todo el contenido de la plataforma (diseño, textos, gráficos, logos, código) es propiedad de QueridoHijo
                        o sus licenciantes y está protegido por las leyes de propiedad intelectual. No puede copiar, modificar o
                        distribuir ningún contenido sin autorización expresa.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">12. Protección de datos</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        El tratamiento de datos personales cumple con el RGPD (Reglamento General de Protección de Datos) y la LOPD española.
                        Nos comprometemos a proteger su privacidad y manejar sus datos con total transparencia y seguridad.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">13. Modificaciones de los términos</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        QueridoHijo se reserva el derecho de modificar estos términos en cualquier momento. Las modificaciones
                        se notificarán a los usuarios con al menos 15 días de antelación. El uso continuado de la plataforma
                        después de la modificación constituye la aceptación de los nuevos términos.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">14. Terminación de la cuenta</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">14.1 Por el usuario:</h3>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Puede cerrar su cuenta en cualquier momento desde la configuración. Debe cumplir con todas las
                        obligaciones pendientes antes del cierre.
                    </p>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">14.2 Por QueridoHijo:</h3>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        Podemos suspender o eliminar cuentas por:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Violación de estos términos</li>
                        <li>Conducta inapropiada o peligrosa</li>
                        <li>Valoraciones consistentemente negativas</li>
                        <li>Actividad fraudulenta o ilegal</li>
                        <li>Inactividad prolongada</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">15. Resolución de disputas</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        En caso de disputa:
                    </p>
                    <ol class=\"list-decimal pl-6 space-y-2 text-gray-700\">
                        <li>Primero intente resolverla directamente con la otra parte</li>
                        <li>Si no es posible, contacte con nuestro servicio de mediación</li>
                        <li>Como último recurso, las disputas se resolverán según la legislación española</li>
                        <li>Jurisdicción: Tribunales de [Ciudad donde esté registrada la empresa]</li>
                    </ol>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">16. Legislación aplicable</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Estos términos se rigen por la legislación española, incluyendo pero no limitado a:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Ley de Servicios de la Sociedad de la Información (LSSI)</li>
                        <li>Ley General para la Defensa de los Consumidores y Usuarios</li>
                        <li>Código Civil español</li>
                        <li>RGPD y LOPD en materia de protección de datos</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">17. Contacto</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Para cualquier consulta sobre estos términos, puede contactarnos en:
                    </p>
                    <div class=\"mt-4 p-4 bg-gray-50 rounded-lg\">
                        <p class=\"text-gray-700\"><strong>Email:</strong> contact@queridohijo.es</p>
                    </div>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">18. Disposiciones generales</h2>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li><strong>Divisibilidad:</strong> Si alguna disposición de estos términos es inválida, el resto permanece en vigor</li>
                        <li><strong>Renuncia:</strong> La falta de ejercicio de un derecho no constituye renuncia al mismo</li>
                        <li><strong>Integridad:</strong> Estos términos constituyen el acuerdo completo entre las partes</li>
                        <li><strong>Cesión:</strong> No puede transferir sus derechos u obligaciones sin nuestro consentimiento</li>
                    </ul>
                </section>

                <div class=\"mt-12 pt-8 border-t border-gray-200\">
                    <p class=\"text-sm text-gray-600\">
                        Al hacer clic en \"Aceptar\" o al utilizar nuestros servicios, usted reconoce que ha leído,
                        comprendido y acepta estar sujeto a estos Términos y Condiciones.
                    </p>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class=\"bg-white border-t border-gray-200 mt-12\">
        <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8\">
            <div class=\"text-center text-sm text-gray-600\">
                <p>&copy; ";
        // line 294
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " QueridoHijo. Todos los derechos reservados.</p>
                <div class=\"mt-4 space-x-4\">
                    <a href=\"";
        // line 296
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms");
        yield "\" class=\"text-primary-600 hover:text-primary-700\">Términos y Condiciones</a>
                </div>
            </div>
        </div>
    </footer>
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
        return "legal/terms.html.twig";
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
        return array (  401 => 296,  396 => 294,  124 => 25,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Términos y Condiciones - QueridoHijo{% endblock %}

{% block body %}
<div class=\"min-h-screen bg-gray-50\">
    <!-- Header -->
    <header class=\"bg-white shadow-sm\">
        <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6\">
            <div class=\"flex items-center justify-between\">
                <a href=\"{{ path('app_home') }}\" class=\"text-primary-600 hover:text-primary-700 font-medium\">
                    ← Volver al inicio
                </a>
                <h1 class=\"text-2xl sm:text-3xl font-bold text-gray-900\">Términos y Condiciones</h1>
                <div class=\"w-24\"></div> <!-- Spacer for centering -->
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12\">
        <div class=\"bg-white rounded-lg shadow-sm p-6 sm:p-8 space-y-8\">

            <div class=\"prose prose-primary max-w-none\">
                <p class=\"text-sm text-gray-600 mb-8\">Última actualización: {{ \"now\"|date(\"d/m/Y\") }}</p>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">1. Aceptación de los términos</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Al acceder y utilizar la plataforma QueridoHijo, usted acepta estar sujeto a estos Términos y Condiciones,
                        todas las leyes y regulaciones aplicables, y acepta que es responsable del cumplimiento de todas las leyes
                        locales aplicables. Si no está de acuerdo con alguno de estos términos, tiene prohibido usar o acceder a este sitio.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">2. Descripción del servicio</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        QueridoHijo es una plataforma marketplace que conecta familias con cuidadores profesionales independientes
                        para el cuidado de personas mayores. Actuamos como intermediarios facilitando:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>La búsqueda y selección de cuidadores verificados</li>
                        <li>La comunicación entre familias y cuidadores</li>
                        <li>La gestión de horarios y planificación de servicios</li>
                        <li>El sistema de valoraciones y reseñas</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">3. Naturaleza de la relación</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        Es importante comprender que:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Los cuidadores son profesionales independientes (autónomos), no empleados de QueridoHijo</li>
                        <li>QueridoHijo actúa únicamente como plataforma de conexión y no es parte del contrato de servicios entre familia y cuidador</li>
                        <li>La relación contractual de prestación de servicios se establece directamente entre la familia y el cuidador</li>
                        <li>QueridoHijo cobra una comisión del 10% sobre cada transacción por los servicios de la plataforma:
                            <ul class=\"list-circle pl-6 mt-2 space-y-1\">
                                <li>Trabajo por horas: 10% de cada transacción</li>
                                <li>Trabajo interno: 10% del primer mes de salario únicamente</li>
                            </ul>
                        </li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">4. Registro y cuentas de usuario</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">4.1 Para Familias:</h3>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Debe proporcionar información veraz y completa</li>
                        <li>Es responsable de mantener la confidencialidad de su cuenta</li>
                        <li>Debe notificar inmediatamente cualquier uso no autorizado</li>
                        <li>Debe tener capacidad legal para contratar servicios</li>
                    </ul>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">4.2 Para Cuidadores:</h3>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Debe ser mayor de 18 años y tener capacidad legal para trabajar en España</li>
                        <li>Debe estar registrado como autónomo o tener la capacidad legal de prestar servicios</li>
                        <li>Debe proporcionar documentación veraz para verificación</li>
                        <li>Debe mantener un seguro de responsabilidad profesional vigente</li>
                        <li>Debe completar la formación obligatoria proporcionada por QueridoHijo</li>
                        <li>Acepta cumplir con los estándares de calidad establecidos por la plataforma</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">5. Verificación y estándares de calidad</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        QueridoHijo implementa un proceso de verificación que incluye:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Verificación de identidad y documentación</li>
                        <li>Comprobación de referencias y experiencia profesional</li>
                        <li>Formación obligatoria en estándares de cuidado</li>
                        <li>Evaluación continua basada en valoraciones de familias</li>
                        <li>Derecho a suspender o eliminar cuentas que no cumplan los estándares</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">6. Uso de la plataforma</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">Está prohibido:</h3>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Proporcionar información falsa o engañosa</li>
                        <li>Contactar con cuidadores/familias fuera de la plataforma para evitar comisiones</li>
                        <li>Acosar, amenazar o discriminar a otros usuarios</li>
                        <li>Usar la plataforma para fines ilegales</li>
                        <li>Intentar acceder a cuentas de otros usuarios</li>
                        <li>Publicar contenido ofensivo, difamatorio o inapropiado</li>
                        <li>Realizar scraping o extracción automatizada de datos</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">7. Pagos y comisiones</h2>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Las familias pagan por los servicios a través de la plataforma</li>
                        <li>QueridoHijo retiene una comisión del 10% que varía según el tipo de trabajo:
                            <ul class=\"list-circle pl-6 mt-2 space-y-1\">
                                <li><strong>Trabajo por horas:</strong> 10% de cada transacción</li>
                                <li><strong>Trabajo interno (con residencia):</strong> 10% del primer mes de salario únicamente</li>
                            </ul>
                        </li>
                        <li>Los cuidadores reciben el pago neto después de deducir la comisión</li>
                        <li>Los pagos se procesan según los términos acordados en cada reserva</li>
                        <li>Todas las transacciones deben realizarse a través de la plataforma</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">8. Cancelaciones y reembolsos</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        Las políticas de cancelación dependen del timing:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li><strong>Más de 48 horas antes:</strong> Reembolso completo</li>
                        <li><strong>24-48 horas antes:</strong> Reembolso del 50%</li>
                        <li><strong>Menos de 24 horas:</strong> Sin reembolso, salvo causa justificada</li>
                        <li><strong>Emergencias médicas:</strong> Evaluadas caso por caso</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">9. Responsabilidad y limitación de responsabilidad</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">9.1 Limitaciones:</h3>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        QueridoHijo no se responsabiliza de:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>La calidad de los servicios prestados por los cuidadores independientes</li>
                        <li>Daños, lesiones o pérdidas derivadas de los servicios de cuidado</li>
                        <li>Disputas entre familias y cuidadores</li>
                        <li>Información proporcionada por los usuarios que resulte ser falsa</li>
                        <li>Interrupciones del servicio de la plataforma</li>
                    </ul>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">9.2 Obligaciones:</h3>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Sin embargo, QueridoHijo se compromete a:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Verificar la documentación de los cuidadores</li>
                        <li>Proporcionar formación en estándares de calidad</li>
                        <li>Mediar en conflictos cuando sea posible</li>
                        <li>Eliminar cuidadores que no cumplan los estándares</li>
                        <li>Mantener un sistema de valoraciones transparente</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">10. Seguros</h2>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Los cuidadores deben mantener un seguro de responsabilidad profesional</li>
                        <li>Las familias son responsables de cualquier seguro adicional que deseen contratar</li>
                        <li>QueridoHijo puede ofrecer información sobre opciones de seguro, pero no es una aseguradora</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">11. Propiedad intelectual</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Todo el contenido de la plataforma (diseño, textos, gráficos, logos, código) es propiedad de QueridoHijo
                        o sus licenciantes y está protegido por las leyes de propiedad intelectual. No puede copiar, modificar o
                        distribuir ningún contenido sin autorización expresa.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">12. Protección de datos</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        El tratamiento de datos personales cumple con el RGPD (Reglamento General de Protección de Datos) y la LOPD española.
                        Nos comprometemos a proteger su privacidad y manejar sus datos con total transparencia y seguridad.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">13. Modificaciones de los términos</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        QueridoHijo se reserva el derecho de modificar estos términos en cualquier momento. Las modificaciones
                        se notificarán a los usuarios con al menos 15 días de antelación. El uso continuado de la plataforma
                        después de la modificación constituye la aceptación de los nuevos términos.
                    </p>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">14. Terminación de la cuenta</h2>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">14.1 Por el usuario:</h3>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Puede cerrar su cuenta en cualquier momento desde la configuración. Debe cumplir con todas las
                        obligaciones pendientes antes del cierre.
                    </p>

                    <h3 class=\"text-lg font-semibold text-gray-900 mt-6 mb-3\">14.2 Por QueridoHijo:</h3>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        Podemos suspender o eliminar cuentas por:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Violación de estos términos</li>
                        <li>Conducta inapropiada o peligrosa</li>
                        <li>Valoraciones consistentemente negativas</li>
                        <li>Actividad fraudulenta o ilegal</li>
                        <li>Inactividad prolongada</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">15. Resolución de disputas</h2>
                    <p class=\"text-gray-700 leading-relaxed mb-4\">
                        En caso de disputa:
                    </p>
                    <ol class=\"list-decimal pl-6 space-y-2 text-gray-700\">
                        <li>Primero intente resolverla directamente con la otra parte</li>
                        <li>Si no es posible, contacte con nuestro servicio de mediación</li>
                        <li>Como último recurso, las disputas se resolverán según la legislación española</li>
                        <li>Jurisdicción: Tribunales de [Ciudad donde esté registrada la empresa]</li>
                    </ol>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">16. Legislación aplicable</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Estos términos se rigen por la legislación española, incluyendo pero no limitado a:
                    </p>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li>Ley de Servicios de la Sociedad de la Información (LSSI)</li>
                        <li>Ley General para la Defensa de los Consumidores y Usuarios</li>
                        <li>Código Civil español</li>
                        <li>RGPD y LOPD en materia de protección de datos</li>
                    </ul>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">17. Contacto</h2>
                    <p class=\"text-gray-700 leading-relaxed\">
                        Para cualquier consulta sobre estos términos, puede contactarnos en:
                    </p>
                    <div class=\"mt-4 p-4 bg-gray-50 rounded-lg\">
                        <p class=\"text-gray-700\"><strong>Email:</strong> contact@queridohijo.es</p>
                    </div>
                </section>

                <section class=\"mb-8\">
                    <h2 class=\"text-xl font-bold text-gray-900 mb-4\">18. Disposiciones generales</h2>
                    <ul class=\"list-disc pl-6 space-y-2 text-gray-700\">
                        <li><strong>Divisibilidad:</strong> Si alguna disposición de estos términos es inválida, el resto permanece en vigor</li>
                        <li><strong>Renuncia:</strong> La falta de ejercicio de un derecho no constituye renuncia al mismo</li>
                        <li><strong>Integridad:</strong> Estos términos constituyen el acuerdo completo entre las partes</li>
                        <li><strong>Cesión:</strong> No puede transferir sus derechos u obligaciones sin nuestro consentimiento</li>
                    </ul>
                </section>

                <div class=\"mt-12 pt-8 border-t border-gray-200\">
                    <p class=\"text-sm text-gray-600\">
                        Al hacer clic en \"Aceptar\" o al utilizar nuestros servicios, usted reconoce que ha leído,
                        comprendido y acepta estar sujeto a estos Términos y Condiciones.
                    </p>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class=\"bg-white border-t border-gray-200 mt-12\">
        <div class=\"max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8\">
            <div class=\"text-center text-sm text-gray-600\">
                <p>&copy; {{ \"now\"|date(\"Y\") }} QueridoHijo. Todos los derechos reservados.</p>
                <div class=\"mt-4 space-x-4\">
                    <a href=\"{{ path('app_terms') }}\" class=\"text-primary-600 hover:text-primary-700\">Términos y Condiciones</a>
                </div>
            </div>
        </div>
    </footer>
</div>
{% endblock %}
", "legal/terms.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/legal/terms.html.twig");
    }
}
