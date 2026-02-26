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

/* emails/proposal_accepted.html.twig */
class __TwigTemplate_403d49ed6bac3349d1c6a160d2a7b7d3 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/proposal_accepted.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/proposal_accepted.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Propuesta aceptada - QueridoHijo</title>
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
            border-bottom: 3px solid #10b981;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .success-box {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success-title {
            font-weight: bold;
            color: #065f46;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .caregiver-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .schedule-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: 500;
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
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"logo\">QueridoHijo</div>
            <p style=\"color: #6b7280; margin: 0;\">Tu plataforma de cuidado de confianza</p>
        </div>

        <div class=\"success-box\">
            <div class=\"success-title\">✅ ¡Propuesta aceptada!</div>
            <p style=\"margin: 0;\">
                ¡Buenas noticias! <strong>";
        // line 98
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 98, $this->source); })()), "firstName", [], "any", false, false, false, 98), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 98, $this->source); })()), "lastName", [], "any", false, false, false, 98), "html", null, true);
        yield "</strong> ha aceptado tu propuesta de trabajo.
            </p>
        </div>

        <div class=\"caregiver-info\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">👤 Cuidador:</span> <span class=\"info-value\">";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 103, $this->source); })()), "firstName", [], "any", false, false, false, 103), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 103, $this->source); })()), "lastName", [], "any", false, false, false, 103), "html", null, true);
        yield "</span></p>
            <p><span class=\"info-label\">📧 Email:</span> <span class=\"info-value\">";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 104, $this->source); })()), "email", [], "any", false, false, false, 104), "html", null, true);
        yield "</span></p>
            <p><span class=\"info-label\">📱 Teléfono:</span> <span class=\"info-value\">";
        // line 105
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 105, $this->source); })()), "phone", [], "any", false, false, false, 105), "html", null, true);
        yield "</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">📅 Fecha de inicio:</span> <span class=\"info-value\">";
        // line 106
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 106, $this->source); })()), "startDate", [], "any", false, false, false, 106), "d/m/Y"), "html", null, true);
        yield "</span></p>
        </div>

        ";
        // line 109
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 109, $this->source); })()), "workMode", [], "any", false, false, false, 109) == "live-in")) {
            // line 110
            yield "            ";
            // line 111
            yield "            <div class=\"schedule-box\">
                <p style=\"margin-top: 0;\"><strong>💼 Tipo de trabajo: Interno</strong></p>
                <p><span class=\"info-label\">🏖️ Días libres:</span> <span class=\"info-value\">";
            // line 113
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 113, $this->source); })()), "daysOff", [], "any", false, false, false, 113), "html", null, true);
            yield "</span></p>
                <p style=\"margin-bottom: 0;\"><span class=\"info-label\">💰 Tarifa acordada:</span> <span class=\"info-value\">";
            // line 114
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 114, $this->source); })()), "agreedRate", [], "any", false, false, false, 114), "html", null, true);
            yield "€/mes</span></p>
            </div>
        ";
        } else {
            // line 117
            yield "            ";
            // line 118
            yield "            <div class=\"schedule-box\">
                <p style=\"margin-top: 0;\"><strong>💼 Tipo de trabajo: Por horas</strong></p>
                <p style=\"margin-bottom: 0;\"><span class=\"info-label\">⏰ Total:</span> <span class=\"info-value\">";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalHours"]) || array_key_exists("totalHours", $context) ? $context["totalHours"] : (function () { throw new RuntimeError('Variable "totalHours" does not exist.', 120, $this->source); })()), "html", null, true);
            yield "h/semana</span></p>
            </div>
        ";
        }
        // line 123
        yield "
        ";
        // line 124
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 124, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 124)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 125
            yield "            <div style=\"background-color: #fef3c7; border: 1px solid #fcd34d; padding: 15px; border-radius: 6px; margin: 20px 0;\">
                <p style=\"margin-top: 0;\"><strong>💬 Mensaje del cuidador:</strong></p>
                <p style=\"margin-bottom: 0; font-style: italic;\">";
            // line 127
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["workSchedule"]) || array_key_exists("workSchedule", $context) ? $context["workSchedule"] : (function () { throw new RuntimeError('Variable "workSchedule" does not exist.', 127, $this->source); })()), "caregiverMessage", [], "any", false, false, false, 127), "html", null, true);
            yield "</p>
            </div>
        ";
        }
        // line 130
        yield "
        <p>
            Ya puedes consultar los detalles completos del planning confirmado y ponerte en contacto con tu cuidador para coordinar los últimos detalles.
        </p>

        <div style=\"text-align: center;\">
            <a href=\"";
        // line 136
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["dashboardUrl"]) || array_key_exists("dashboardUrl", $context) ? $context["dashboardUrl"] : (function () { throw new RuntimeError('Variable "dashboardUrl" does not exist.', 136, $this->source); })()), "html", null, true);
        yield "\" class=\"button\">Ver planning confirmado</a>
        </div>

        <p style=\"margin-top: 30px; text-align: center; color: #6b7280;\">
            Recuerda que puedes revisar y modificar el planning en cualquier momento desde tu dashboard.
        </p>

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
        return "emails/proposal_accepted.html.twig";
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
        return array (  230 => 136,  222 => 130,  216 => 127,  212 => 125,  210 => 124,  207 => 123,  201 => 120,  197 => 118,  195 => 117,  189 => 114,  185 => 113,  181 => 111,  179 => 110,  177 => 109,  171 => 106,  167 => 105,  163 => 104,  157 => 103,  147 => 98,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Propuesta aceptada - QueridoHijo</title>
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
            border-bottom: 3px solid #10b981;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .success-box {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success-title {
            font-weight: bold;
            color: #065f46;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .caregiver-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .schedule-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: 500;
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
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"logo\">QueridoHijo</div>
            <p style=\"color: #6b7280; margin: 0;\">Tu plataforma de cuidado de confianza</p>
        </div>

        <div class=\"success-box\">
            <div class=\"success-title\">✅ ¡Propuesta aceptada!</div>
            <p style=\"margin: 0;\">
                ¡Buenas noticias! <strong>{{ caregiver.firstName }} {{ caregiver.lastName }}</strong> ha aceptado tu propuesta de trabajo.
            </p>
        </div>

        <div class=\"caregiver-info\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">👤 Cuidador:</span> <span class=\"info-value\">{{ caregiver.firstName }} {{ caregiver.lastName }}</span></p>
            <p><span class=\"info-label\">📧 Email:</span> <span class=\"info-value\">{{ caregiver.email }}</span></p>
            <p><span class=\"info-label\">📱 Teléfono:</span> <span class=\"info-value\">{{ caregiver.phone }}</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">📅 Fecha de inicio:</span> <span class=\"info-value\">{{ workSchedule.startDate|date('d/m/Y') }}</span></p>
        </div>

        {% if workSchedule.workMode == 'live-in' %}
            {# Trabajo interno #}
            <div class=\"schedule-box\">
                <p style=\"margin-top: 0;\"><strong>💼 Tipo de trabajo: Interno</strong></p>
                <p><span class=\"info-label\">🏖️ Días libres:</span> <span class=\"info-value\">{{ workSchedule.daysOff }}</span></p>
                <p style=\"margin-bottom: 0;\"><span class=\"info-label\">💰 Tarifa acordada:</span> <span class=\"info-value\">{{ workSchedule.agreedRate }}€/mes</span></p>
            </div>
        {% else %}
            {# Trabajo por horas #}
            <div class=\"schedule-box\">
                <p style=\"margin-top: 0;\"><strong>💼 Tipo de trabajo: Por horas</strong></p>
                <p style=\"margin-bottom: 0;\"><span class=\"info-label\">⏰ Total:</span> <span class=\"info-value\">{{ totalHours }}h/semana</span></p>
            </div>
        {% endif %}

        {% if workSchedule.caregiverMessage %}
            <div style=\"background-color: #fef3c7; border: 1px solid #fcd34d; padding: 15px; border-radius: 6px; margin: 20px 0;\">
                <p style=\"margin-top: 0;\"><strong>💬 Mensaje del cuidador:</strong></p>
                <p style=\"margin-bottom: 0; font-style: italic;\">{{ workSchedule.caregiverMessage }}</p>
            </div>
        {% endif %}

        <p>
            Ya puedes consultar los detalles completos del planning confirmado y ponerte en contacto con tu cuidador para coordinar los últimos detalles.
        </p>

        <div style=\"text-align: center;\">
            <a href=\"{{ dashboardUrl }}\" class=\"button\">Ver planning confirmado</a>
        </div>

        <p style=\"margin-top: 30px; text-align: center; color: #6b7280;\">
            Recuerda que puedes revisar y modificar el planning en cualquier momento desde tu dashboard.
        </p>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong> - Tu plataforma de cuidado de confianza</p>
            <p style=\"font-size: 12px; margin-top: 10px;\">
                Este es un correo automático, por favor no respondas a este mensaje.
            </p>
        </div>
    </div>
</body>
</html>
", "emails/proposal_accepted.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/emails/proposal_accepted.html.twig");
    }
}
