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

/* emails/live_in_payment_request.html.twig */
class __TwigTemplate_91bdf4e102cd8a48157f924e4f7e0c05 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/live_in_payment_request.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/live_in_payment_request.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Pago requerido - Trabajo interno confirmado</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f3f4f6;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #9333ea;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .success-box {
            background-color: #f0fdf4;
            border-left: 4px solid #16a34a;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success-title {
            font-weight: bold;
            color: #15803d;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .payment-box {
            background-color: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: center;
        }
        .payment-title {
            font-weight: bold;
            color: #92400e;
            margin-bottom: 15px;
            font-size: 20px;
        }
        .payment-amount {
            font-size: 32px;
            font-weight: bold;
            color: #9333ea;
            margin: 15px 0;
        }
        .caregiver-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .work-details {
            background-color: #ede9fe;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #9333ea;
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 600;
            font-size: 18px;
            box-shadow: 0 4px 6px rgba(147, 51, 234, 0.3);
            transition: all 0.3s;
        }
        .button:hover {
            background-color: #7c3aed;
            box-shadow: 0 6px 8px rgba(147, 51, 234, 0.4);
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .info-label {
            font-weight: 600;
            color: #374151;
        }
        .info-value {
            color: #6b7280;
        }
        .warning-text {
            font-size: 12px;
            color: #92400e;
            margin-top: 10px;
            font-style: italic;
        }
        .highlight {
            background-color: #fef3c7;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"logo\">QueridoHijo</div>
            <p style=\"color: #6b7280; margin: 0;\">Tu plataforma de cuidado de confianza</p>
        </div>

        <div class=\"success-box\">
            <div class=\"success-title\">✅ ¡Propuesta de trabajo interno aceptada!</div>
            <p style=\"margin: 0;\">
                El cuidador <strong>";
        // line 136
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 136, $this->source); })()), "firstName", [], "any", false, false, false, 136), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 136, $this->source); })()), "lastName", [], "any", false, false, false, 136), "html", null, true);
        yield "</strong> ha aceptado tu propuesta de trabajo interno. ¡Felicidades!
            </p>
        </div>

        <div class=\"caregiver-info\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">Cuidador:</span> <span class=\"info-value\">";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 141, $this->source); })()), "firstName", [], "any", false, false, false, 141), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 141, $this->source); })()), "lastName", [], "any", false, false, false, 141), "html", null, true);
        yield "</span></p>
            <p><span class=\"info-label\">Email:</span> <span class=\"info-value\">";
        // line 142
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 142, $this->source); })()), "email", [], "any", false, false, false, 142), "html", null, true);
        yield "</span></p>
            <p><span class=\"info-label\">Teléfono:</span> <span class=\"info-value\">";
        // line 143
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 143, $this->source); })()), "phone", [], "any", false, false, false, 143), "html", null, true);
        yield "</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">Fecha de inicio:</span> <span class=\"info-value\">";
        // line 144
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 144, $this->source); })()), "startDate", [], "any", false, false, false, 144), "d/m/Y"), "html", null, true);
        yield "</span></p>
        </div>

        <div class=\"work-details\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">💼 Tipo de trabajo:</span> <span class=\"info-value\">Trabajo interno (live-in)</span></p>
            <p><span class=\"info-label\">💰 Salario mensual acordado:</span> <span class=\"info-value\">";
        // line 149
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["agreedRate"]) || array_key_exists("agreedRate", $context) ? $context["agreedRate"] : (function () { throw new RuntimeError('Variable "agreedRate" does not exist.', 149, $this->source); })()), 2, ",", "."), "html", null, true);
        yield " €</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">📅 Días libres:</span> <span class=\"info-value\">";
        // line 150
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 150, $this->source); })()), "daysOff", [], "any", false, false, false, 150), "html", null, true);
        yield "</span></p>
        </div>

        <div class=\"payment-box\">
            <div class=\"payment-title\">💳 Pago único de puesta en relación</div>
            <p style=\"margin: 10px 0; color: #78350f;\">
                Para completar la contratación, debes abonar <strong>un pago único</strong> por la gestión de la puesta en relación:
            </p>
            <div class=\"payment-amount\">";
        // line 158
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["serviceFee"]) || array_key_exists("serviceFee", $context) ? $context["serviceFee"] : (function () { throw new RuntimeError('Variable "serviceFee" does not exist.', 158, $this->source); })()), 2, ",", "."), "html", null, true);
        yield " €</div>
            <p style=\"margin: 10px 0; font-size: 14px; color: #78350f;\">
                (10% del salario mensual acordado - <strong>pago único, no mensual</strong>)
            </p>
            <p class=\"warning-text\">
                ⏰ Este link de pago expira en 24 horas
            </p>
        </div>

        <p style=\"font-size: 15px; line-height: 1.7;\">
            Esta tarifa única cubre la <strong>gestión de la puesta en relación y protección</strong> de tu contratación, incluyendo:
        </p>

        <ul style=\"color: #374151; line-height: 1.8;\">
            <li>✅ Verificación completa del cuidador</li>
            <li>✅ Soporte durante toda la colaboración</li>
            <li>✅ Mediación en caso de conflictos</li>
            <li>✅ Garantía de calidad del servicio</li>
        </ul>

        <div style=\"text-align: center; margin: 30px 0;\">
            <a href=\"";
        // line 179
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["paymentLink"]) || array_key_exists("paymentLink", $context) ? $context["paymentLink"] : (function () { throw new RuntimeError('Variable "paymentLink" does not exist.', 179, $this->source); })()), "html", null, true);
        yield "\" class=\"button\">💳 Pagar ahora con Stripe</a>
        </div>

        <p style=\"background-color: #f3f4f6; padding: 15px; border-radius: 6px; font-size: 14px; color: #4b5563;\">
            <strong>💡 Importante:</strong> Una vez realizado el pago, podrás coordinar directamente con el cuidador los detalles finales del trabajo.
            Te recomendamos establecer un acuerdo por escrito sobre las responsabilidades y condiciones específicas.
        </p>

        <div style=\"background-color: #eff6ff; border-left: 4px solid #2563eb; padding: 15px; margin: 20px 0; border-radius: 4px;\">
            <p style=\"margin: 0; color: #1e40af; font-size: 14px;\">
                <strong>🔒 Pago seguro:</strong> Todos los pagos se procesan de forma segura a través de Stripe,
                líder mundial en procesamiento de pagos online. Nunca almacenamos tu información bancaria.
            </p>
        </div>

        ";
        // line 194
        if ((($tmp = (isset($context["caregiverMessage"]) || array_key_exists("caregiverMessage", $context) ? $context["caregiverMessage"] : (function () { throw new RuntimeError('Variable "caregiverMessage" does not exist.', 194, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 195
            yield "        <div style=\"background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 15px; border-radius: 6px; margin: 20px 0;\">
            <p style=\"margin-top: 0; font-weight: 600; color: #15803d;\">💬 Mensaje del cuidador:</p>
            <p style=\"margin-bottom: 0; font-style: italic; color: #166534;\">\"";
            // line 197
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["caregiverMessage"]) || array_key_exists("caregiverMessage", $context) ? $context["caregiverMessage"] : (function () { throw new RuntimeError('Variable "caregiverMessage" does not exist.', 197, $this->source); })()), "html", null, true);
            yield "\"</p>
        </div>
        ";
        }
        // line 200
        yield "
        <div style=\"text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;\">
            <p style=\"color: #6b7280; margin-bottom: 15px;\">¿Necesitas ayuda?</p>
            <p style=\"color: #2563eb; font-weight: 500; margin: 5px 0;\">
                📧 ";
        // line 204
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["senderEmail"]) || array_key_exists("senderEmail", $context) ? $context["senderEmail"] : (function () { throw new RuntimeError('Variable "senderEmail" does not exist.', 204, $this->source); })()), "html", null, true);
        yield "
            </p>
        </div>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong> - Tu plataforma de cuidado de confianza</p>
            <p style=\"font-size: 12px; margin-top: 10px;\">
                Este es un correo automático, por favor no respondas a este mensaje.
            </p>
        </div>
    </div>
</body>
</html>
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
        return "emails/live_in_payment_request.html.twig";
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
        return array (  292 => 204,  286 => 200,  280 => 197,  276 => 195,  274 => 194,  256 => 179,  232 => 158,  221 => 150,  217 => 149,  209 => 144,  205 => 143,  201 => 142,  195 => 141,  185 => 136,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Pago requerido - Trabajo interno confirmado</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f3f4f6;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #9333ea;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .success-box {
            background-color: #f0fdf4;
            border-left: 4px solid #16a34a;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success-title {
            font-weight: bold;
            color: #15803d;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .payment-box {
            background-color: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: center;
        }
        .payment-title {
            font-weight: bold;
            color: #92400e;
            margin-bottom: 15px;
            font-size: 20px;
        }
        .payment-amount {
            font-size: 32px;
            font-weight: bold;
            color: #9333ea;
            margin: 15px 0;
        }
        .caregiver-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .work-details {
            background-color: #ede9fe;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #9333ea;
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 600;
            font-size: 18px;
            box-shadow: 0 4px 6px rgba(147, 51, 234, 0.3);
            transition: all 0.3s;
        }
        .button:hover {
            background-color: #7c3aed;
            box-shadow: 0 6px 8px rgba(147, 51, 234, 0.4);
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .info-label {
            font-weight: 600;
            color: #374151;
        }
        .info-value {
            color: #6b7280;
        }
        .warning-text {
            font-size: 12px;
            color: #92400e;
            margin-top: 10px;
            font-style: italic;
        }
        .highlight {
            background-color: #fef3c7;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"logo\">QueridoHijo</div>
            <p style=\"color: #6b7280; margin: 0;\">Tu plataforma de cuidado de confianza</p>
        </div>

        <div class=\"success-box\">
            <div class=\"success-title\">✅ ¡Propuesta de trabajo interno aceptada!</div>
            <p style=\"margin: 0;\">
                El cuidador <strong>{{ caregiver.firstName }} {{ caregiver.lastName }}</strong> ha aceptado tu propuesta de trabajo interno. ¡Felicidades!
            </p>
        </div>

        <div class=\"caregiver-info\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">Cuidador:</span> <span class=\"info-value\">{{ caregiver.firstName }} {{ caregiver.lastName }}</span></p>
            <p><span class=\"info-label\">Email:</span> <span class=\"info-value\">{{ caregiver.email }}</span></p>
            <p><span class=\"info-label\">Teléfono:</span> <span class=\"info-value\">{{ caregiver.phone }}</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">Fecha de inicio:</span> <span class=\"info-value\">{{ workSchedule.startDate|date('d/m/Y') }}</span></p>
        </div>

        <div class=\"work-details\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">💼 Tipo de trabajo:</span> <span class=\"info-value\">Trabajo interno (live-in)</span></p>
            <p><span class=\"info-label\">💰 Salario mensual acordado:</span> <span class=\"info-value\">{{ agreedRate|number_format(2, ',', '.') }} €</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">📅 Días libres:</span> <span class=\"info-value\">{{ workSchedule.daysOff }}</span></p>
        </div>

        <div class=\"payment-box\">
            <div class=\"payment-title\">💳 Pago único de puesta en relación</div>
            <p style=\"margin: 10px 0; color: #78350f;\">
                Para completar la contratación, debes abonar <strong>un pago único</strong> por la gestión de la puesta en relación:
            </p>
            <div class=\"payment-amount\">{{ serviceFee|number_format(2, ',', '.') }} €</div>
            <p style=\"margin: 10px 0; font-size: 14px; color: #78350f;\">
                (10% del salario mensual acordado - <strong>pago único, no mensual</strong>)
            </p>
            <p class=\"warning-text\">
                ⏰ Este link de pago expira en 24 horas
            </p>
        </div>

        <p style=\"font-size: 15px; line-height: 1.7;\">
            Esta tarifa única cubre la <strong>gestión de la puesta en relación y protección</strong> de tu contratación, incluyendo:
        </p>

        <ul style=\"color: #374151; line-height: 1.8;\">
            <li>✅ Verificación completa del cuidador</li>
            <li>✅ Soporte durante toda la colaboración</li>
            <li>✅ Mediación en caso de conflictos</li>
            <li>✅ Garantía de calidad del servicio</li>
        </ul>

        <div style=\"text-align: center; margin: 30px 0;\">
            <a href=\"{{ paymentLink }}\" class=\"button\">💳 Pagar ahora con Stripe</a>
        </div>

        <p style=\"background-color: #f3f4f6; padding: 15px; border-radius: 6px; font-size: 14px; color: #4b5563;\">
            <strong>💡 Importante:</strong> Una vez realizado el pago, podrás coordinar directamente con el cuidador los detalles finales del trabajo.
            Te recomendamos establecer un acuerdo por escrito sobre las responsabilidades y condiciones específicas.
        </p>

        <div style=\"background-color: #eff6ff; border-left: 4px solid #2563eb; padding: 15px; margin: 20px 0; border-radius: 4px;\">
            <p style=\"margin: 0; color: #1e40af; font-size: 14px;\">
                <strong>🔒 Pago seguro:</strong> Todos los pagos se procesan de forma segura a través de Stripe,
                líder mundial en procesamiento de pagos online. Nunca almacenamos tu información bancaria.
            </p>
        </div>

        {% if caregiverMessage %}
        <div style=\"background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 15px; border-radius: 6px; margin: 20px 0;\">
            <p style=\"margin-top: 0; font-weight: 600; color: #15803d;\">💬 Mensaje del cuidador:</p>
            <p style=\"margin-bottom: 0; font-style: italic; color: #166534;\">\"{{ caregiverMessage }}\"</p>
        </div>
        {% endif %}

        <div style=\"text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;\">
            <p style=\"color: #6b7280; margin-bottom: 15px;\">¿Necesitas ayuda?</p>
            <p style=\"color: #2563eb; font-weight: 500; margin: 5px 0;\">
                📧 {{ senderEmail }}
            </p>
        </div>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong> - Tu plataforma de cuidado de confianza</p>
            <p style=\"font-size: 12px; margin-top: 10px;\">
                Este es un correo automático, por favor no respondas a este mensaje.
            </p>
        </div>
    </div>
</body>
</html>
", "emails/live_in_payment_request.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/emails/live_in_payment_request.html.twig");
    }
}
