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

/* emails/verification.html.twig */
class __TwigTemplate_329341bd3566525c3284b065afba3d90 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/verification.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/verification.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html>
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Verifica tu cuenta - QueridoHijo</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #374151;
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .header .emoji {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px 30px;
        }
        .content h2 {
            color: #1f2937;
            font-size: 22px;
            margin-top: 0;
        }
        .content p {
            margin: 15px 0;
            color: #4b5563;
        }
        .button {
            display: inline-block;
            padding: 14px 32px;
            margin: 25px 0;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        .button:hover {
            background-color: #1d4ed8;
        }
        .footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
            color: #6b7280;
        }
        .footer a {
            color: #2563eb;
            text-decoration: none;
        }
        .security-note {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .security-note p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"emoji\">👵</div>
            <h1>QueridoHijo</h1>
        </div>

        <div class=\"content\">
            <h2>¡Bienvenido/a ";
        // line 102
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 102, $this->source); })()), "firstName", [], "any", false, false, false, 102), "html", null, true);
        yield "! 👋</h2>

            <p>Gracias por registrarte en QueridoHijo. Estamos encantados de tenerte en nuestra comunidad.</p>

            <p>Para completar tu registro y activar tu cuenta, por favor verifica tu dirección de correo electrónico haciendo clic en el siguiente botón:</p>

            <div style=\"text-align: center;\">
                <a href=\"";
        // line 109
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["verificationUrl"]) || array_key_exists("verificationUrl", $context) ? $context["verificationUrl"] : (function () { throw new RuntimeError('Variable "verificationUrl" does not exist.', 109, $this->source); })()), "html", null, true);
        yield "\" class=\"button\">Verificar mi cuenta</a>
            </div>

            <p>O copia y pega este enlace en tu navegador:</p>
            <p style=\"word-break: break-all; color: #2563eb; font-size: 14px;\">";
        // line 113
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["verificationUrl"]) || array_key_exists("verificationUrl", $context) ? $context["verificationUrl"] : (function () { throw new RuntimeError('Variable "verificationUrl" does not exist.', 113, $this->source); })()), "html", null, true);
        yield "</p>

            <div class=\"security-note\">
                <p><strong>⚠️ Nota de seguridad:</strong> Si no has creado una cuenta en QueridoHijo, puedes ignorar este email de forma segura.</p>
            </div>
        </div>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong></p>
            <p>La plataforma de confianza para el cuidado de personas mayores</p>
            <p style=\"margin-top: 15px;\">
                <a href=\"#\">Centro de ayuda</a> ·
                <a href=\"#\">Contacto</a> ·
                <a href=\"#\">Privacidad</a>
            </p>
            <p style=\"margin-top: 15px; font-size: 12px; color: #9ca3af;\">
                &copy; ";
        // line 129
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " QueridoHijo. Todos los derechos reservados.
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
        return "emails/verification.html.twig";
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
        return array (  187 => 129,  168 => 113,  161 => 109,  151 => 102,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html>
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Verifica tu cuenta - QueridoHijo</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #374151;
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .header .emoji {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px 30px;
        }
        .content h2 {
            color: #1f2937;
            font-size: 22px;
            margin-top: 0;
        }
        .content p {
            margin: 15px 0;
            color: #4b5563;
        }
        .button {
            display: inline-block;
            padding: 14px 32px;
            margin: 25px 0;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        .button:hover {
            background-color: #1d4ed8;
        }
        .footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
            color: #6b7280;
        }
        .footer a {
            color: #2563eb;
            text-decoration: none;
        }
        .security-note {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .security-note p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"emoji\">👵</div>
            <h1>QueridoHijo</h1>
        </div>

        <div class=\"content\">
            <h2>¡Bienvenido/a {{ user.firstName }}! 👋</h2>

            <p>Gracias por registrarte en QueridoHijo. Estamos encantados de tenerte en nuestra comunidad.</p>

            <p>Para completar tu registro y activar tu cuenta, por favor verifica tu dirección de correo electrónico haciendo clic en el siguiente botón:</p>

            <div style=\"text-align: center;\">
                <a href=\"{{ verificationUrl }}\" class=\"button\">Verificar mi cuenta</a>
            </div>

            <p>O copia y pega este enlace en tu navegador:</p>
            <p style=\"word-break: break-all; color: #2563eb; font-size: 14px;\">{{ verificationUrl }}</p>

            <div class=\"security-note\">
                <p><strong>⚠️ Nota de seguridad:</strong> Si no has creado una cuenta en QueridoHijo, puedes ignorar este email de forma segura.</p>
            </div>
        </div>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong></p>
            <p>La plataforma de confianza para el cuidado de personas mayores</p>
            <p style=\"margin-top: 15px;\">
                <a href=\"#\">Centro de ayuda</a> ·
                <a href=\"#\">Contacto</a> ·
                <a href=\"#\">Privacidad</a>
            </p>
            <p style=\"margin-top: 15px; font-size: 12px; color: #9ca3af;\">
                &copy; {{ \"now\"|date(\"Y\") }} QueridoHijo. Todos los derechos reservados.
            </p>
        </div>
    </div>
</body>
</html>
", "emails/verification.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/emails/verification.html.twig");
    }
}
