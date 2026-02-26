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

/* emails/work_ended_by_caregiver.html.twig */
class __TwigTemplate_2adbf8c3e054b63278fbbac267068e78 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/work_ended_by_caregiver.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/work_ended_by_caregiver.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Trabajo finalizado - QueridoHijo</title>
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
            border-bottom: 3px solid #dc2626;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .alert-box {
            background-color: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .alert-title {
            font-weight: bold;
            color: #991b1b;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .caregiver-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .reason-box {
            background-color: #fff7ed;
            border: 1px solid #fed7aa;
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

        <div class=\"alert-box\">
            <div class=\"alert-title\">⚠️ Trabajo finalizado</div>
            <p style=\"margin: 0;\">
                El cuidador <strong>";
        // line 98
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 98, $this->source); })()), "firstName", [], "any", false, false, false, 98), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 98, $this->source); })()), "lastName", [], "any", false, false, false, 98), "html", null, true);
        yield "</strong> ha finalizado su colaboración contigo.
            </p>
        </div>

        <div class=\"caregiver-info\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">Cuidador:</span> <span class=\"info-value\">";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 103, $this->source); })()), "firstName", [], "any", false, false, false, 103), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 103, $this->source); })()), "lastName", [], "any", false, false, false, 103), "html", null, true);
        yield "</span></p>
            <p><span class=\"info-label\">Email:</span> <span class=\"info-value\">";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 104, $this->source); })()), "email", [], "any", false, false, false, 104), "html", null, true);
        yield "</span></p>
            <p><span class=\"info-label\">Teléfono:</span> <span class=\"info-value\">";
        // line 105
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caregiver"]) || array_key_exists("caregiver", $context) ? $context["caregiver"] : (function () { throw new RuntimeError('Variable "caregiver" does not exist.', 105, $this->source); })()), "phone", [], "any", false, false, false, 105), "html", null, true);
        yield "</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">Fecha de finalización:</span> <span class=\"info-value\">";
        // line 106
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["endDate"]) || array_key_exists("endDate", $context) ? $context["endDate"] : (function () { throw new RuntimeError('Variable "endDate" does not exist.', 106, $this->source); })()), "d/m/Y H:i"), "html", null, true);
        yield "</span></p>
        </div>

        <div class=\"reason-box\">
            <p style=\"margin-top: 0;\"><strong>Motivo de la finalización:</strong></p>
            <p style=\"margin-bottom: 0; font-style: italic;\">";
        // line 111
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["reason"]) || array_key_exists("reason", $context) ? $context["reason"] : (function () { throw new RuntimeError('Variable "reason" does not exist.', 111, $this->source); })()), "html", null, true);
        yield "</p>
        </div>

        <p>
            Lamentamos que esta colaboración haya terminado. Puedes consultar los detalles completos del trabajo en tu panel de control.
        </p>

        <div style=\"text-align: center;\">
            <a href=\"";
        // line 119
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["dashboardUrl"]) || array_key_exists("dashboardUrl", $context) ? $context["dashboardUrl"] : (function () { throw new RuntimeError('Variable "dashboardUrl" does not exist.', 119, $this->source); })()), "html", null, true);
        yield "\" class=\"button\">Ver mis cuidadores</a>
        </div>

        <p style=\"margin-top: 30px;\">
            Si necesitas encontrar un nuevo cuidador, puedes buscar en nuestra plataforma. Estamos aquí para ayudarte a encontrar la mejor atención para tu ser querido.
        </p>

        <div style=\"text-align: center; margin-top: 20px;\">
            <a href=\"";
        // line 127
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["searchUrl"]) || array_key_exists("searchUrl", $context) ? $context["searchUrl"] : (function () { throw new RuntimeError('Variable "searchUrl" does not exist.', 127, $this->source); })()), "html", null, true);
        yield "\" class=\"button\" style=\"background-color: #059669;\">Buscar nuevo cuidador</a>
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
        return "emails/work_ended_by_caregiver.html.twig";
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
        return array (  201 => 127,  190 => 119,  179 => 111,  171 => 106,  167 => 105,  163 => 104,  157 => 103,  147 => 98,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"es\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Trabajo finalizado - QueridoHijo</title>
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
            border-bottom: 3px solid #dc2626;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .alert-box {
            background-color: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .alert-title {
            font-weight: bold;
            color: #991b1b;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .caregiver-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .reason-box {
            background-color: #fff7ed;
            border: 1px solid #fed7aa;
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

        <div class=\"alert-box\">
            <div class=\"alert-title\">⚠️ Trabajo finalizado</div>
            <p style=\"margin: 0;\">
                El cuidador <strong>{{ caregiver.firstName }} {{ caregiver.lastName }}</strong> ha finalizado su colaboración contigo.
            </p>
        </div>

        <div class=\"caregiver-info\">
            <p style=\"margin-top: 0;\"><span class=\"info-label\">Cuidador:</span> <span class=\"info-value\">{{ caregiver.firstName }} {{ caregiver.lastName }}</span></p>
            <p><span class=\"info-label\">Email:</span> <span class=\"info-value\">{{ caregiver.email }}</span></p>
            <p><span class=\"info-label\">Teléfono:</span> <span class=\"info-value\">{{ caregiver.phone }}</span></p>
            <p style=\"margin-bottom: 0;\"><span class=\"info-label\">Fecha de finalización:</span> <span class=\"info-value\">{{ endDate|date('d/m/Y H:i') }}</span></p>
        </div>

        <div class=\"reason-box\">
            <p style=\"margin-top: 0;\"><strong>Motivo de la finalización:</strong></p>
            <p style=\"margin-bottom: 0; font-style: italic;\">{{ reason }}</p>
        </div>

        <p>
            Lamentamos que esta colaboración haya terminado. Puedes consultar los detalles completos del trabajo en tu panel de control.
        </p>

        <div style=\"text-align: center;\">
            <a href=\"{{ dashboardUrl }}\" class=\"button\">Ver mis cuidadores</a>
        </div>

        <p style=\"margin-top: 30px;\">
            Si necesitas encontrar un nuevo cuidador, puedes buscar en nuestra plataforma. Estamos aquí para ayudarte a encontrar la mejor atención para tu ser querido.
        </p>

        <div style=\"text-align: center; margin-top: 20px;\">
            <a href=\"{{ searchUrl }}\" class=\"button\" style=\"background-color: #059669;\">Buscar nuevo cuidador</a>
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
", "emails/work_ended_by_caregiver.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/emails/work_ended_by_caregiver.html.twig");
    }
}
