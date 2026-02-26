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

/* family/messages.html.twig */
class __TwigTemplate_77bad9706d6c3fb5ffcac8c68ae6c61c extends Template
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
        return "family/base_dashboard.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/messages.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "family/messages.html.twig"));

        // line 3
        $context["currentPage"] = "messages";
        // line 1
        $this->parent = $this->load("family/base_dashboard.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 5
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

        yield "Mensajes - Familia";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 7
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

        // line 8
        yield "<div class=\"mb-6\" x-data=\"familyMessages()\">
    <h1 class=\"text-3xl font-bold text-gray-900\">💬 Mensajes</h1>
    <p class=\"text-gray-600 mt-1\">Conversaciones con los cuidadores</p>

    <!-- Info importante -->
    <div class=\"mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800\">
                    Cuando un cuidador acepte tu solicitud, aparecerá aquí para que puedan coordinar la primera reunión gratuita. <strong>Después de la reunión, si estás satisfecho, podrás confirmar que quieres trabajar con este cuidador</strong> para comenzar las prestaciones de servicio a través de QueridoHijo.
                </p>
            </div>
        </div>
    </div>

    <div class=\"mt-6 flex gap-6 h-[600px]\">
        <!-- Lista de conversaciones -->
        <div class=\"w-80 flex-shrink-0 bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col\">
            <div class=\"p-4 border-b border-gray-200 flex-shrink-0\">
                <h2 class=\"font-semibold text-gray-900\">Conversaciones</h2>
            </div>
            <div class=\"divide-y divide-gray-200 overflow-y-auto flex-1\">
                ";
        // line 33
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 33, $this->source); })())) > 0)) {
            // line 34
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 34, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["conversation"]) {
                // line 35
                yield "                    <div @click=\"selectConversation(";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 35), "id", [], "any", false, false, false, 35), "html", null, true);
                yield ")\"
                         :class=\"selectedUserId === ";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 36), "id", [], "any", false, false, false, 36), "html", null, true);
                yield " ? 'bg-primary-50' : 'hover:bg-gray-50'\"
                         class=\"p-4 cursor-pointer transition\">
                        <div class=\"flex items-start justify-between\">
                            <div class=\"flex-1 min-w-0\">
                                <div class=\"font-semibold text-gray-900 truncate\">
                                    ";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 41), "firstName", [], "any", false, false, false, 41), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 41), "lastName", [], "any", false, false, false, 41), "html", null, true);
                yield "
                                    ";
                // line 42
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 42) > 0)) {
                    // line 43
                    yield "                                    <span class=\"ml-2 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-primary-600 rounded-full\">
                                        ";
                    // line 44
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 44), "html", null, true);
                    yield "
                                    </span>
                                    ";
                }
                // line 47
                yield "                                </div>
                                <div class=\"text-sm text-gray-600 mt-1 line-clamp-2\">
                                    ";
                // line 49
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 49), "isSystemMessage", [], "any", false, false, false, 49)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 50
                    yield "                                        <span class=\"text-primary-600\">✅ Solicitud aceptada</span>
                                    ";
                } else {
                    // line 52
                    yield "                                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 52), "content", [], "any", false, false, false, 52), 0, 60), "html", null, true);
                    yield "...
                                    ";
                }
                // line 54
                yield "                                </div>
                            </div>
                            <div class=\"text-xs text-gray-500 ml-2 flex-shrink-0\">
                                ";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 57), "createdAt", [], "any", false, false, false, 57), "d/m"), "html", null, true);
                yield "
                            </div>
                        </div>
                    </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['conversation'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 62
            yield "                ";
        } else {
            // line 63
            yield "                    <div class=\"p-8 text-center text-gray-500\">
                        <div class=\"text-4xl mb-2\">💬</div>
                        <p>No tienes mensajes aún</p>
                    </div>
                ";
        }
        // line 68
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
                        <div class=\"flex items-center justify-between\">
                            <h3 class=\"font-semibold text-gray-900\" x-text=\"selectedUserName\"></h3>

                            <!-- Estado de planning confirmado -->
                            <template x-if=\"isCollaborationConfirmed\">
                                <div class=\"bg-green-100 text-green-800 px-3 py-2 rounded-lg text-sm font-medium\">
                                    ✅ Planning confirmado
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div class=\"flex-1 overflow-y-auto p-4 space-y-4 min-h-0\" x-ref=\"messagesContainer\">
                        <template x-for=\"message in currentMessages\" :key=\"message.id\">
                            <div :class=\"message.senderId === ";
        // line 101
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 101, $this->source); })()), "user", [], "any", false, false, false, 101), "id", [], "any", false, false, false, 101), "html", null, true);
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
        // line 110
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 110, $this->source); })()), "user", [], "any", false, false, false, 110), "id", [], "any", false, false, false, 110), "html", null, true);
        yield " ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-900'\"
                                                 class=\"rounded-lg px-4 py-2 break-words\">
                                                <div style=\"white-space: pre-wrap;\" x-text=\"message.content\"></div>
                                            </div>
                                            <div class=\"text-xs text-gray-500 mt-1\"
                                                 :class=\"message.senderId === ";
        // line 115
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 115, $this->source); })()), "user", [], "any", false, false, false, 115), "id", [], "any", false, false, false, 115), "html", null, true);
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

    <!-- Modal de confirmation de colaboración -->
    <div x-show=\"showConfirmationModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showConfirmationModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\"
             @click.stop>
            <div class=\"bg-green-50 border-b border-green-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-green-900\">✅ Confirmación de colaboración</h3>
            </div>

            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">
                    ¿Confirmas que quieres trabajar con este cuidador a través de QueridoHijo?
                </p>
                <p class=\"text-sm text-gray-600\">
                    Esta acción registrará al cuidador en tu lista de colaboradores contratados.
                </p>
            </div>

            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showConfirmationModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"confirmCollaborationConfirmed()\"
                        :disabled=\"confirmingRequest\"
                        class=\"px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!confirmingRequest\">Sí, confirmar</span>
                    <span x-show=\"confirmingRequest\">Confirmando...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de éxito -->
    <div x-show=\"showSuccessModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showSuccessModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\"
             @click.stop>
            <div class=\"bg-green-50 border-b border-green-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-green-900\">✅ ¡Colaboración confirmada!</h3>
            </div>

            <div class=\"p-6\">
                <p class=\"text-gray-700\">
                    Este cuidador ya forma parte de tus contratados. Podrás gestionar la colaboración desde tu panel de control.
                </p>
            </div>

            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end\">
                <button @click=\"showSuccessModal = false\"
                        class=\"px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium\">
                    Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function familyMessages() {
    return {
        selectedUserId: null,
        selectedUserName: '',
        currentMessages: [],
        newMessage: '',
        sending: false,
        pendingWorkScheduleId: null,
        isCollaborationConfirmed: false,
        showConfirmationModal: false,
        showSuccessModal: false,

        init() {
            // Auto-select conversation from flash message
            ";
        // line 226
        $context["userIdFlash"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 226, $this->source); })()), "flashes", ["select_user_id"], "method", false, false, false, 226);
        // line 227
        yield "            ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["userIdFlash"]) || array_key_exists("userIdFlash", $context) ? $context["userIdFlash"] : (function () { throw new RuntimeError('Variable "userIdFlash" does not exist.', 227, $this->source); })())) > 0)) {
            // line 228
            yield "            const userId = ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["userIdFlash"]) || array_key_exists("userIdFlash", $context) ? $context["userIdFlash"] : (function () { throw new RuntimeError('Variable "userIdFlash" does not exist.', 228, $this->source); })()), 0, [], "array", false, false, false, 228), "html", null, true);
            yield ";
            console.log('Flash userId:', userId);
            this.\$nextTick(() => {
                this.selectConversation(userId);
            });
            ";
        }
        // line 234
        yield "        },

        async selectConversation(userId) {
            this.selectedUserId = userId;

            // Trouver le nom de l'utilisateur
            const conversation = ";
        // line 240
        yield json_encode((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 240, $this->source); })()));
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

                // Chercher s'il y a un WorkSchedule dans cette conversation
                const systemMessage = this.currentMessages.find(m => m.isSystemMessage && m.workScheduleId);
                if (systemMessage) {
                    this.pendingWorkScheduleId = systemMessage.workScheduleId;
                    this.isCollaborationConfirmed = systemMessage.isConfirmed || false;
                } else {
                    this.pendingWorkScheduleId = null;
                    this.isCollaborationConfirmed = false;
                }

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
        return "family/messages.html.twig";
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
        return array (  401 => 240,  393 => 234,  383 => 228,  380 => 227,  378 => 226,  264 => 115,  256 => 110,  244 => 101,  209 => 68,  202 => 63,  199 => 62,  188 => 57,  183 => 54,  177 => 52,  173 => 50,  171 => 49,  167 => 47,  161 => 44,  158 => 43,  156 => 42,  150 => 41,  142 => 36,  137 => 35,  132 => 34,  130 => 33,  103 => 8,  90 => 7,  67 => 5,  56 => 1,  54 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'family/base_dashboard.html.twig' %}

{% set currentPage = 'messages' %}

{% block title %}Mensajes - Familia{% endblock %}

{% block content %}
<div class=\"mb-6\" x-data=\"familyMessages()\">
    <h1 class=\"text-3xl font-bold text-gray-900\">💬 Mensajes</h1>
    <p class=\"text-gray-600 mt-1\">Conversaciones con los cuidadores</p>

    <!-- Info importante -->
    <div class=\"mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4\">
        <div class=\"flex gap-3\">
            <svg class=\"w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5\" fill=\"currentColor\" viewBox=\"0 0 20 20\">
                <path fill-rule=\"evenodd\" d=\"M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z\" clip-rule=\"evenodd\"/>
            </svg>
            <div class=\"flex-1\">
                <p class=\"text-sm text-blue-800\">
                    Cuando un cuidador acepte tu solicitud, aparecerá aquí para que puedan coordinar la primera reunión gratuita. <strong>Después de la reunión, si estás satisfecho, podrás confirmar que quieres trabajar con este cuidador</strong> para comenzar las prestaciones de servicio a través de QueridoHijo.
                </p>
            </div>
        </div>
    </div>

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
                                        <span class=\"text-primary-600\">✅ Solicitud aceptada</span>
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
                        <div class=\"flex items-center justify-between\">
                            <h3 class=\"font-semibold text-gray-900\" x-text=\"selectedUserName\"></h3>

                            <!-- Estado de planning confirmado -->
                            <template x-if=\"isCollaborationConfirmed\">
                                <div class=\"bg-green-100 text-green-800 px-3 py-2 rounded-lg text-sm font-medium\">
                                    ✅ Planning confirmado
                                </div>
                            </template>
                        </div>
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

    <!-- Modal de confirmation de colaboración -->
    <div x-show=\"showConfirmationModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showConfirmationModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\"
             @click.stop>
            <div class=\"bg-green-50 border-b border-green-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-green-900\">✅ Confirmación de colaboración</h3>
            </div>

            <div class=\"p-6\">
                <p class=\"text-gray-700 mb-4\">
                    ¿Confirmas que quieres trabajar con este cuidador a través de QueridoHijo?
                </p>
                <p class=\"text-sm text-gray-600\">
                    Esta acción registrará al cuidador en tu lista de colaboradores contratados.
                </p>
            </div>

            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex gap-3 justify-end\">
                <button @click=\"showConfirmationModal = false\"
                        class=\"px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium\">
                    Cancelar
                </button>
                <button @click=\"confirmCollaborationConfirmed()\"
                        :disabled=\"confirmingRequest\"
                        class=\"px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed\">
                    <span x-show=\"!confirmingRequest\">Sí, confirmar</span>
                    <span x-show=\"confirmingRequest\">Confirmando...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de éxito -->
    <div x-show=\"showSuccessModal\"
         x-cloak
         style=\"background-color: rgba(0, 0, 0, 0.35);\"
         class=\"fixed inset-0 flex items-center justify-center z-50\"
         @click.self=\"showSuccessModal = false\">
        <div class=\"bg-white rounded-lg shadow-xl max-w-md w-full mx-4\"
             @click.stop>
            <div class=\"bg-green-50 border-b border-green-200 px-6 py-4 rounded-t-lg\">
                <h3 class=\"text-lg font-semibold text-green-900\">✅ ¡Colaboración confirmada!</h3>
            </div>

            <div class=\"p-6\">
                <p class=\"text-gray-700\">
                    Este cuidador ya forma parte de tus contratados. Podrás gestionar la colaboración desde tu panel de control.
                </p>
            </div>

            <div class=\"bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end\">
                <button @click=\"showSuccessModal = false\"
                        class=\"px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium\">
                    Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function familyMessages() {
    return {
        selectedUserId: null,
        selectedUserName: '',
        currentMessages: [],
        newMessage: '',
        sending: false,
        pendingWorkScheduleId: null,
        isCollaborationConfirmed: false,
        showConfirmationModal: false,
        showSuccessModal: false,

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

                // Chercher s'il y a un WorkSchedule dans cette conversation
                const systemMessage = this.currentMessages.find(m => m.isSystemMessage && m.workScheduleId);
                if (systemMessage) {
                    this.pendingWorkScheduleId = systemMessage.workScheduleId;
                    this.isCollaborationConfirmed = systemMessage.isConfirmed || false;
                } else {
                    this.pendingWorkScheduleId = null;
                    this.isCollaborationConfirmed = false;
                }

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
", "family/messages.html.twig", "/home/carolynefernandez/Projects/queridoHijo/templates/family/messages.html.twig");
    }
}
