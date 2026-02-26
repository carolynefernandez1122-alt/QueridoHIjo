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

/* emails/password_reset.html.twig */
class __TwigTemplate_35353f78f1361e1abae951354a3991e6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/password_reset.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "emails/password_reset.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html>
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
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
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        h1 {
            color: #1f2937;
            font-size: 28px;
            margin: 0 0 10px 0;
        }
        .subtitle {
            color: #6b7280;
            font-size: 16px;
            margin: 0;
        }
        .content {
            margin: 30px 0;
        }
        .greeting {
            font-size: 18px;
            color: #374151;
            margin-bottom: 20px;
        }
        .message {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .button-container {
            text-align: center;
            margin: 40px 0;
        }
        .button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            transition: transform 0.2s;
        }
        .button:hover {
            transform: translateY(-2px);
        }
        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 16px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-box p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
            font-size: 14px;
        }
        .security-note {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
        }
        .security-note p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"icon\">🔐</div>
            <h1>Recuperación de contraseña</h1>
            <p class=\"subtitle\">Restablece tu contraseña de QueridoHijo</p>
        </div>

        <div class=\"content\">
            <p class=\"greeting\">Hola <strong>";
        // line 116
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 116, $this->source); })()), "firstName", [], "any", false, false, false, 116), "html", null, true);
        yield "</strong>,</p>

            <p class=\"message\">
                Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en QueridoHijo.
                Si has sido tú, haz clic en el botón de abajo para crear una nueva contraseña.
            </p>

            <div class=\"button-container\">
                <a href=\"";
        // line 124
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["resetUrl"]) || array_key_exists("resetUrl", $context) ? $context["resetUrl"] : (function () { throw new RuntimeError('Variable "resetUrl" does not exist.', 124, $this->source); })()), "html", null, true);
        yield "\" class=\"button\">
                    Restablecer mi contraseña
                </a>
            </div>

            <div class=\"info-box\">
                <p>
                    ⏰ <strong>Este enlace expirará en 1 hora</strong> (";
        // line 131
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["expiresAt"]) || array_key_exists("expiresAt", $context) ? $context["expiresAt"] : (function () { throw new RuntimeError('Variable "expiresAt" does not exist.', 131, $this->source); })()), "d/m/Y H:i"), "html", null, true);
        yield ")
                </p>
            </div>

            <p class=\"message\">
                Si el botón no funciona, copia y pega este enlace en tu navegador:
            </p>
            <p style=\"word-break: break-all; color: #667eea; font-size: 14px; background: #f9fafb; padding: 12px; border-radius: 6px;\">
                ";
        // line 139
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["resetUrl"]) || array_key_exists("resetUrl", $context) ? $context["resetUrl"] : (function () { throw new RuntimeError('Variable "resetUrl" does not exist.', 139, $this->source); })()), "html", null, true);
        yield "
            </p>

            <div class=\"security-note\">
                <p>
                    🛡️ <strong>Nota de seguridad:</strong><br>
                    Si no solicitaste este cambio, puedes ignorar este email de forma segura.
                    Tu contraseña no se modificará hasta que accedas al enlace y establezcas una nueva.
                </p>
            </div>
        </div>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong></p>
            <p style=\"margin: 10px 0; font-size: 13px;\">
                La plataforma de confianza para el cuidado de personas mayores
            </p>
            <p style=\"margin: 15px 0 0 0; font-size: 12px;\">
                © ";
        // line 157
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
        return "emails/password_reset.html.twig";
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
        return array (  218 => 157,  197 => 139,  186 => 131,  176 => 124,  165 => 116,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html>
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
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
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        h1 {
            color: #1f2937;
            font-size: 28px;
            margin: 0 0 10px 0;
        }
        .subtitle {
            color: #6b7280;
            font-size: 16px;
            margin: 0;
        }
        .content {
            margin: 30px 0;
        }
        .greeting {
            font-size: 18px;
            color: #374151;
            margin-bottom: 20px;
        }
        .message {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .button-container {
            text-align: center;
            margin: 40px 0;
        }
        .button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            transition: transform 0.2s;
        }
        .button:hover {
            transform: translateY(-2px);
        }
        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 16px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-box p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
            font-size: 14px;
        }
        .security-note {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
        }
        .security-note p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <div class=\"icon\">🔐</div>
            <h1>Recuperación de contraseña</h1>
            <p class=\"subtitle\">Restablece tu contraseña de QueridoHijo</p>
        </div>

        <div class=\"content\">
            <p class=\"greeting\">Hola <strong>{{ user.firstName }}</strong>,</p>

            <p class=\"message\">
                Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en QueridoHijo.
                Si has sido tú, haz clic en el botón de abajo para crear una nueva contraseña.
            </p>

            <div class=\"button-container\">
                <a href=\"{{ resetUrl }}\" class=\"button\">
                    Restablecer mi contraseña
                </a>
            </div>

            <div class=\"info-box\">
                <p>
                    ⏰ <strong>Este enlace expirará en 1 hora</strong> ({{ expiresAt|date('d/m/Y H:i') }})
                </p>
            </div>

            <p class=\"message\">
                Si el botón no funciona, copia y pega este enlace en tu navegador:
            </p>
            <p style=\"word-break: break-all; color: #667eea; font-size: 14px; background: #f9fafb; padding: 12px; border-radius: 6px;\">
                {{ resetUrl }}
            </p>

            <div class=\"security-note\">
                <p>
                    🛡️ <strong>Nota de seguridad:</strong><br>
                    Si no solicitaste este cambio, puedes ignorar este email de forma segura.
                    Tu contraseña no se modificará hasta que accedas al enlace y establezcas una nueva.
                </p>
            </div>
        </div>

        <div class=\"footer\">
            <p><strong>QueridoHijo</strong></p>
            <p style=\"margin: 10px 0; font-size: 13px;\">
                La plataforma de confianza para el cuidado de personas mayores
            </p>
            <p style=\"margin: 15px 0 0 0; font-size: 12px;\">
                © {{ 'now'|date('Y') }} QueridoHijo. Todos los derechos reservados.
            </p>
        </div>
    </div>
</body>
</html>
", "emails/password_reset.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/emails/password_reset.html.twig");
    }
}
