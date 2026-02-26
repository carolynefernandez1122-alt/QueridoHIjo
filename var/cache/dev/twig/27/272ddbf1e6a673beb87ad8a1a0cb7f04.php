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

/* caregiver/messages.html.twig */
class __TwigTemplate_cf8fb018e32283d6ec740f652aa28d70 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/messages.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "caregiver/messages.html.twig"));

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

        yield "Mensajes - Cuidador";
        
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
        yield "<div class=\"mb-6\" x-data=\"caregiverMessages()\">
    <h1 class=\"text-3xl font-bold text-gray-900\">💬 Mensajes</h1>
    <p class=\"text-gray-600 mt-1\">Conversaciones con las familias</p>

    <div class=\"mt-6 flex gap-6 h-[600px]\">
        <!-- Lista de conversaciones -->
        <div class=\"w-80 flex-shrink-0 bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col\">
            <div class=\"p-4 border-b border-gray-200 flex-shrink-0\">
                <h2 class=\"font-semibold text-gray-900\">Conversaciones</h2>
            </div>
            <div class=\"divide-y divide-gray-200 overflow-y-auto flex-1\">
                ";
        // line 17
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 17, $this->source); })())) > 0)) {
            // line 18
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 18, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["conversation"]) {
                // line 19
                yield "                    <div @click=\"selectConversation(";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 19), "id", [], "any", false, false, false, 19), "html", null, true);
                yield ")\"
                         :class=\"selectedUserId === ";
                // line 20
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 20), "id", [], "any", false, false, false, 20), "html", null, true);
                yield " ? 'bg-primary-50' : 'hover:bg-gray-50'\"
                         class=\"p-4 cursor-pointer transition\">
                        <div class=\"flex items-start justify-between\">
                            <div class=\"flex-1 min-w-0\">
                                <div class=\"font-semibold text-gray-900 truncate\">
                                    ";
                // line 25
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 25), "firstName", [], "any", false, false, false, 25), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 25), "lastName", [], "any", false, false, false, 25), "html", null, true);
                yield "
                                    ";
                // line 26
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 26) > 0)) {
                    // line 27
                    yield "                                    <span class=\"ml-2 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-primary-600 rounded-full\">
                                        ";
                    // line 28
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 28), "html", null, true);
                    yield "
                                    </span>
                                    ";
                }
                // line 31
                yield "                                </div>
                                <div class=\"text-sm text-gray-600 mt-1 line-clamp-2\">
                                    ";
                // line 33
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 33), "isSystemMessage", [], "any", false, false, false, 33)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 34
                    yield "                                        <span class=\"text-primary-600\">📅 Solicitud de reunión</span>
                                    ";
                } else {
                    // line 36
                    yield "                                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 36), "content", [], "any", false, false, false, 36), 0, 60), "html", null, true);
                    yield "...
                                    ";
                }
                // line 38
                yield "                                </div>
                            </div>
                            <div class=\"text-xs text-gray-500 ml-2 flex-shrink-0\">
                                ";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 41), "createdAt", [], "any", false, false, false, 41), "d/m"), "html", null, true);
                yield "
                            </div>
                        </div>
                    </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['conversation'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 46
            yield "                ";
        } else {
            // line 47
            yield "                    <div class=\"p-8 text-center text-gray-500\">
                        <div class=\"text-4xl mb-2\">💬</div>
                        <p>No tienes mensajes aún</p>
                    </div>
                ";
        }
        // line 52
        yield "            </div>
        </div>

        <!-- Zone de conversation -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col min-w-0\">
            <template x-if=\"!selectedUserId\">
                <div class=\"flex-1 flex items-center justify-center text-gray-500\">
                    <div class=\"text-center\">
                        <div class=\"text-6xl mb-4\">💬</div>
                        <p class=\"text-lg\">Selecciona una conversación</p>
                    </div>
                </div>
            </template>

            <template x-if=\"selectedUserId\">
                <div class=\"flex flex-col h-full min-h-0\">
                    <!-- Header de la conversation -->
                    <div class=\"p-4 border-b border-gray-200 flex-shrink-0\">
                        <h3 class=\"font-semibold text-gray-900\" x-text=\"selectedUserName\"></h3>
                    </div>

                    <!-- Messages -->
                    <div class=\"flex-1 overflow-y-auto p-4 space-y-4 min-h-0\" x-ref=\"messagesContainer\">
                        <template x-for=\"message in currentMessages\" :key=\"message.id\">
                            <div :class=\"message.senderId === ";
        // line 76
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 76, $this->source); })()), "user", [], "any", false, false, false, 76), "id", [], "any", false, false, false, 76), "html", null, true);
        yield " ? 'flex justify-end' : 'flex justify-start'\">
                                <div :class=\"message.isSystemMessage ? 'w-full' : 'max-w-[75%]'\">
                                    <template x-if=\"message.isSystemMessage\">
                                        <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                                            <div class=\"text-sm text-gray-800\" style=\"white-space: pre-wrap;\" x-text=\"message.content\"></div>
                                        </div>
                                    </template>
                                    <template x-if=\"!message.isSystemMessage\">
                                        <div>
                                            <div :class=\"message.senderId === ";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 85, $this->source); })()), "user", [], "any", false, false, false, 85), "id", [], "any", false, false, false, 85), "html", null, true);
        yield " ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-900'\"
                                                 class=\"rounded-lg px-4 py-2 break-words\">
                                                <div style=\"white-space: pre-wrap;\" x-text=\"message.content\"></div>
                                            </div>
                                            <div class=\"text-xs text-gray-500 mt-1\"
                                                 :class=\"message.senderId === ";
        // line 90
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 90, $this->source); })()), "user", [], "any", false, false, false, 90), "id", [], "any", false, false, false, 90), "html", null, true);
        yield " ? 'text-right' : 'text-left'\"
                                                 x-text=\"formatTime(message.createdAt)\">
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Formulaire d'envoi -->
                    <div class=\"p-4 border-t border-gray-200 flex-shrink-0\">
                        <div class=\"flex gap-2\">
                            <textarea x-model=\"newMessage\"
                                      @keydown.enter.prevent=\"if (!\$event.shiftKey) sendMessage()\"
                                      rows=\"2\"
                                      placeholder=\"Escribe tu mensaje...\"
                                      class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none text-sm\"></textarea>
                            <button type=\"button\"
                                    @click=\"sendMessage()\"
                                    :disabled=\"!newMessage.trim() || sending\"
                                    class=\"px-4 bg-primary-600 text-white rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed font-medium text-sm h-fit self-end\">
                                <span x-show=\"!sending\">Enviar</span>
                                <span x-show=\"sending\">...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function caregiverMessages() {
    return {
        selectedUserId: null,
        selectedUserName: '',
        currentMessages: [],
        newMessage: '',
        sending: false,

        init() {
            // Auto-select conversation from flash message
            ";
        // line 134
        $context["userIdFlash"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 134, $this->source); })()), "flashes", ["select_user_id"], "method", false, false, false, 134);
        // line 135
        yield "            ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["userIdFlash"]) || array_key_exists("userIdFlash", $context) ? $context["userIdFlash"] : (function () { throw new RuntimeError('Variable "userIdFlash" does not exist.', 135, $this->source); })())) > 0)) {
            // line 136
            yield "            const userId = ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["userIdFlash"]) || array_key_exists("userIdFlash", $context) ? $context["userIdFlash"] : (function () { throw new RuntimeError('Variable "userIdFlash" does not exist.', 136, $this->source); })()), 0, [], "array", false, false, false, 136), "html", null, true);
            yield ";
            console.log('Flash userId:', userId);
            this.\$nextTick(() => {
                this.selectConversation(userId);
            });
            ";
        }
        // line 142
        yield "        },

        async selectConversation(userId) {
            this.selectedUserId = userId;

            // Trouver le nom de l'utilisateur
            const conversation = ";
        // line 148
        yield json_encode((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 148, $this->source); })()));
        yield ".find(c => c.user.id === userId);
            if (conversation) {
                this.selectedUserName = `\${conversation.user.firstName} \${conversation.user.lastName}`;
            }

            // Charger les messages
            await this.loadMessages(userId);
        },

        async loadMessages(userId) {
            try {
                const response = await fetch(`/api/messages/conversation/\${userId}`);
                if (!response.ok) throw new Error('Error al cargar mensajes');
                this.currentMessages = await response.json();

                // Scroll vers le bas
                this.\$nextTick(() => {
                    const container = this.\$refs.messagesContainer;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            } catch (error) {
                console.error('Error loading messages:', error);
            }
        },

        async sendMessage() {
            if (!this.newMessage.trim() || this.sending) return;

            this.sending = true;
            try {
                const response = await fetch('/api/messages/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        receiverId: this.selectedUserId,
                        content: this.newMessage.trim()
                    })
                });

                if (!response.ok) throw new Error('Error al enviar mensaje');

                const result = await response.json();
                this.currentMessages.push(result.message);
                this.newMessage = '';

                // Scroll vers le bas
                this.\$nextTick(() => {
                    const container = this.\$refs.messagesContainer;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            } catch (error) {
                console.error('Error sending message:', error);
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: 'Error al enviar el mensaje',
                        type: 'error'
                    }
                }));
            } finally {
                this.sending = false;
            }
        },

        formatTime(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    };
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
        return "caregiver/messages.html.twig";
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
        return array (  308 => 148,  300 => 142,  290 => 136,  287 => 135,  285 => 134,  238 => 90,  230 => 85,  218 => 76,  192 => 52,  185 => 47,  182 => 46,  171 => 41,  166 => 38,  160 => 36,  156 => 34,  154 => 33,  150 => 31,  144 => 28,  141 => 27,  139 => 26,  133 => 25,  125 => 20,  120 => 19,  115 => 18,  113 => 17,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'caregiver/base_dashboard.html.twig' %}

{% block title %}Mensajes - Cuidador{% endblock %}

{% block content %}
<div class=\"mb-6\" x-data=\"caregiverMessages()\">
    <h1 class=\"text-3xl font-bold text-gray-900\">💬 Mensajes</h1>
    <p class=\"text-gray-600 mt-1\">Conversaciones con las familias</p>

    <div class=\"mt-6 flex gap-6 h-[600px]\">
        <!-- Lista de conversaciones -->
        <div class=\"w-80 flex-shrink-0 bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col\">
            <div class=\"p-4 border-b border-gray-200 flex-shrink-0\">
                <h2 class=\"font-semibold text-gray-900\">Conversaciones</h2>
            </div>
            <div class=\"divide-y divide-gray-200 overflow-y-auto flex-1\">
                {% if conversations|length > 0 %}
                    {% for conversation in conversations %}
                    <div @click=\"selectConversation({{ conversation.user.id }})\"
                         :class=\"selectedUserId === {{ conversation.user.id }} ? 'bg-primary-50' : 'hover:bg-gray-50'\"
                         class=\"p-4 cursor-pointer transition\">
                        <div class=\"flex items-start justify-between\">
                            <div class=\"flex-1 min-w-0\">
                                <div class=\"font-semibold text-gray-900 truncate\">
                                    {{ conversation.user.firstName }} {{ conversation.user.lastName }}
                                    {% if conversation.unreadCount > 0 %}
                                    <span class=\"ml-2 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-primary-600 rounded-full\">
                                        {{ conversation.unreadCount }}
                                    </span>
                                    {% endif %}
                                </div>
                                <div class=\"text-sm text-gray-600 mt-1 line-clamp-2\">
                                    {% if conversation.lastMessage.isSystemMessage %}
                                        <span class=\"text-primary-600\">📅 Solicitud de reunión</span>
                                    {% else %}
                                        {{ conversation.lastMessage.content|slice(0, 60) }}...
                                    {% endif %}
                                </div>
                            </div>
                            <div class=\"text-xs text-gray-500 ml-2 flex-shrink-0\">
                                {{ conversation.lastMessage.createdAt|date('d/m') }}
                            </div>
                        </div>
                    </div>
                    {% endfor %}
                {% else %}
                    <div class=\"p-8 text-center text-gray-500\">
                        <div class=\"text-4xl mb-2\">💬</div>
                        <p>No tienes mensajes aún</p>
                    </div>
                {% endif %}
            </div>
        </div>

        <!-- Zone de conversation -->
        <div class=\"flex-1 bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col min-w-0\">
            <template x-if=\"!selectedUserId\">
                <div class=\"flex-1 flex items-center justify-center text-gray-500\">
                    <div class=\"text-center\">
                        <div class=\"text-6xl mb-4\">💬</div>
                        <p class=\"text-lg\">Selecciona una conversación</p>
                    </div>
                </div>
            </template>

            <template x-if=\"selectedUserId\">
                <div class=\"flex flex-col h-full min-h-0\">
                    <!-- Header de la conversation -->
                    <div class=\"p-4 border-b border-gray-200 flex-shrink-0\">
                        <h3 class=\"font-semibold text-gray-900\" x-text=\"selectedUserName\"></h3>
                    </div>

                    <!-- Messages -->
                    <div class=\"flex-1 overflow-y-auto p-4 space-y-4 min-h-0\" x-ref=\"messagesContainer\">
                        <template x-for=\"message in currentMessages\" :key=\"message.id\">
                            <div :class=\"message.senderId === {{ app.user.id }} ? 'flex justify-end' : 'flex justify-start'\">
                                <div :class=\"message.isSystemMessage ? 'w-full' : 'max-w-[75%]'\">
                                    <template x-if=\"message.isSystemMessage\">
                                        <div class=\"bg-blue-50 border border-blue-200 rounded-lg p-4\">
                                            <div class=\"text-sm text-gray-800\" style=\"white-space: pre-wrap;\" x-text=\"message.content\"></div>
                                        </div>
                                    </template>
                                    <template x-if=\"!message.isSystemMessage\">
                                        <div>
                                            <div :class=\"message.senderId === {{ app.user.id }} ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-900'\"
                                                 class=\"rounded-lg px-4 py-2 break-words\">
                                                <div style=\"white-space: pre-wrap;\" x-text=\"message.content\"></div>
                                            </div>
                                            <div class=\"text-xs text-gray-500 mt-1\"
                                                 :class=\"message.senderId === {{ app.user.id }} ? 'text-right' : 'text-left'\"
                                                 x-text=\"formatTime(message.createdAt)\">
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Formulaire d'envoi -->
                    <div class=\"p-4 border-t border-gray-200 flex-shrink-0\">
                        <div class=\"flex gap-2\">
                            <textarea x-model=\"newMessage\"
                                      @keydown.enter.prevent=\"if (!\$event.shiftKey) sendMessage()\"
                                      rows=\"2\"
                                      placeholder=\"Escribe tu mensaje...\"
                                      class=\"flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none text-sm\"></textarea>
                            <button type=\"button\"
                                    @click=\"sendMessage()\"
                                    :disabled=\"!newMessage.trim() || sending\"
                                    class=\"px-4 bg-primary-600 text-white rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed font-medium text-sm h-fit self-end\">
                                <span x-show=\"!sending\">Enviar</span>
                                <span x-show=\"sending\">...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function caregiverMessages() {
    return {
        selectedUserId: null,
        selectedUserName: '',
        currentMessages: [],
        newMessage: '',
        sending: false,

        init() {
            // Auto-select conversation from flash message
            {% set userIdFlash = app.flashes('select_user_id') %}
            {% if userIdFlash|length > 0 %}
            const userId = {{ userIdFlash[0] }};
            console.log('Flash userId:', userId);
            this.\$nextTick(() => {
                this.selectConversation(userId);
            });
            {% endif %}
        },

        async selectConversation(userId) {
            this.selectedUserId = userId;

            // Trouver le nom de l'utilisateur
            const conversation = {{ conversations|json_encode|raw }}.find(c => c.user.id === userId);
            if (conversation) {
                this.selectedUserName = `\${conversation.user.firstName} \${conversation.user.lastName}`;
            }

            // Charger les messages
            await this.loadMessages(userId);
        },

        async loadMessages(userId) {
            try {
                const response = await fetch(`/api/messages/conversation/\${userId}`);
                if (!response.ok) throw new Error('Error al cargar mensajes');
                this.currentMessages = await response.json();

                // Scroll vers le bas
                this.\$nextTick(() => {
                    const container = this.\$refs.messagesContainer;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            } catch (error) {
                console.error('Error loading messages:', error);
            }
        },

        async sendMessage() {
            if (!this.newMessage.trim() || this.sending) return;

            this.sending = true;
            try {
                const response = await fetch('/api/messages/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        receiverId: this.selectedUserId,
                        content: this.newMessage.trim()
                    })
                });

                if (!response.ok) throw new Error('Error al enviar mensaje');

                const result = await response.json();
                this.currentMessages.push(result.message);
                this.newMessage = '';

                // Scroll vers le bas
                this.\$nextTick(() => {
                    const container = this.\$refs.messagesContainer;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            } catch (error) {
                console.error('Error sending message:', error);
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: {
                        message: 'Error al enviar el mensaje',
                        type: 'error'
                    }
                }));
            } finally {
                this.sending = false;
            }
        },

        formatTime(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    };
}
</script>
{% endblock %}
", "caregiver/messages.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/caregiver/messages.html.twig");
    }
}
