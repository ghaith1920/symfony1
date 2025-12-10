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

/* account/messages/conversation.html.twig */
class __TwigTemplate_9a979a23bc235870d4e683c1f379c4ed extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/messages/conversation.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Conversation avec ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 3, $this->source); })()), "firstname", [], "any", false, false, false, 3), "html", null, true);
        yield " - SportShop";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\">
        <i class=\"bi bi-chat-dots me-3\"></i>Conversation avec ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 8, $this->source); })()), "firstname", [], "any", false, false, false, 8), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 8, $this->source); })()), "lastname", [], "any", false, false, false, 8), "html", null, true);
        yield "
    </h1>
</div>

<div class=\"row\">
    <div class=\"col-md-4\">
        <div class=\"card\">
            <div class=\"card-header bg-primary text-white\">
                <h5 class=\"mb-0\"><i class=\"bi bi-people me-2\"></i>Conversations</h5>
            </div>
            <div class=\"list-group list-group-flush\">
                <a href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages");
        yield "\" class=\"list-group-item list-group-item-action\">
                    <i class=\"bi bi-arrow-left me-2\"></i>Retour aux messages
                </a>
                <a href=\"";
        // line 22
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_new");
        yield "\" class=\"list-group-item list-group-item-action\">
                    <i class=\"bi bi-plus-circle me-2\"></i>Nouveau message
                </a>
            </div>
        </div>
    </div>
    <div class=\"col-md-8\">
        <div class=\"card\">
            <div class=\"card-header bg-white d-flex justify-content-between align-items-center\">
                <div>
                    <h5 class=\"mb-0\">";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 32, $this->source); })()), "firstname", [], "any", false, false, false, 32), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 32, $this->source); })()), "lastname", [], "any", false, false, false, 32), "html", null, true);
        yield "</h5>
                    <small class=\"text-muted\">";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 33, $this->source); })()), "email", [], "any", false, false, false, 33), "html", null, true);
        yield "</small>
                </div>
            </div>
            <div class=\"card-body\" id=\"messages-container\" style=\"height: 500px; overflow-y: auto; background-color: #f8f9fa;\">
                ";
        // line 37
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["messages"]) || array_key_exists("messages", $context) ? $context["messages"] : (function () { throw new RuntimeError('Variable "messages" does not exist.', 37, $this->source); })()))) {
            // line 38
            yield "                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-chat-quote display-4 text-muted\"></i>
                        <p class=\"text-muted mt-3\">Aucun message dans cette conversation</p>
                    </div>
                ";
        } else {
            // line 43
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["messages"]) || array_key_exists("messages", $context) ? $context["messages"] : (function () { throw new RuntimeError('Variable "messages" does not exist.', 43, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 44
                yield "                        <div class=\"mb-3 ";
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "sender", [], "any", false, false, false, 44), "id", [], "any", false, false, false, 44) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 44, $this->source); })()), "user", [], "any", false, false, false, 44), "id", [], "any", false, false, false, 44))) {
                    yield "text-end";
                }
                yield "\">
                            <div class=\"d-inline-block ";
                // line 45
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "sender", [], "any", false, false, false, 45), "id", [], "any", false, false, false, 45) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 45, $this->source); })()), "user", [], "any", false, false, false, 45), "id", [], "any", false, false, false, 45))) {
                    yield "bg-primary text-white";
                } else {
                    yield "bg-white border";
                }
                yield " rounded p-3\" 
                                 style=\"max-width: 70%;\">
                                <div class=\"d-flex align-items-center mb-2\">
                                    <strong class=\"me-2\">";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "sender", [], "any", false, false, false, 48), "firstname", [], "any", false, false, false, 48), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "sender", [], "any", false, false, false, 48), "lastname", [], "any", false, false, false, 48), "html", null, true);
                yield "</strong>
                                    <small class=\"";
                // line 49
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "sender", [], "any", false, false, false, 49), "id", [], "any", false, false, false, 49) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 49, $this->source); })()), "user", [], "any", false, false, false, 49), "id", [], "any", false, false, false, 49))) {
                    yield "text-white-50";
                } else {
                    yield "text-muted";
                }
                yield "\">
                                        ";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["message"], "createdAt", [], "any", false, false, false, 50), "d/m/Y H:i"), "html", null, true);
                yield "
                                    </small>
                                    ";
                // line 52
                if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["message"], "sender", [], "any", false, false, false, 52), "id", [], "any", false, false, false, 52) != CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 52, $this->source); })()), "user", [], "any", false, false, false, 52), "id", [], "any", false, false, false, 52)) &&  !CoreExtension::getAttribute($this->env, $this->source, $context["message"], "isRead", [], "any", false, false, false, 52))) {
                    // line 53
                    yield "                                        <span class=\"badge bg-warning text-dark ms-2\">Nouveau</span>
                                    ";
                }
                // line 55
                yield "                                </div>
                                <p class=\"mb-0\">";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["message"], "content", [], "any", false, false, false, 56), "html", null, true);
                yield "</p>
                            </div>
                        </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 60
            yield "                ";
        }
        // line 61
        yield "            </div>
            <div class=\"card-footer bg-white\">
                <form method=\"post\" action=\"";
        // line 63
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_send", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["otherUser"]) || array_key_exists("otherUser", $context) ? $context["otherUser"] : (function () { throw new RuntimeError('Variable "otherUser" does not exist.', 63, $this->source); })()), "id", [], "any", false, false, false, 63)]), "html", null, true);
        yield "\">
                    <div class=\"input-group\">
                        <textarea name=\"content\" class=\"form-control\" rows=\"2\" placeholder=\"Tapez votre message...\" required></textarea>
                        <button type=\"submit\" class=\"btn btn-primary\">
                            <i class=\"bi bi-send me-1\"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-scroll to bottom on page load
    window.addEventListener('load', function() {
        const container = document.getElementById('messages-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    });
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "account/messages/conversation.html.twig";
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
        return array (  215 => 63,  211 => 61,  208 => 60,  198 => 56,  195 => 55,  191 => 53,  189 => 52,  184 => 50,  176 => 49,  170 => 48,  160 => 45,  153 => 44,  148 => 43,  141 => 38,  139 => 37,  132 => 33,  126 => 32,  113 => 22,  107 => 19,  91 => 8,  87 => 6,  77 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Conversation avec {{ otherUser.firstname }} - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\">
        <i class=\"bi bi-chat-dots me-3\"></i>Conversation avec {{ otherUser.firstname }} {{ otherUser.lastname }}
    </h1>
</div>

<div class=\"row\">
    <div class=\"col-md-4\">
        <div class=\"card\">
            <div class=\"card-header bg-primary text-white\">
                <h5 class=\"mb-0\"><i class=\"bi bi-people me-2\"></i>Conversations</h5>
            </div>
            <div class=\"list-group list-group-flush\">
                <a href=\"{{ path('account_messages') }}\" class=\"list-group-item list-group-item-action\">
                    <i class=\"bi bi-arrow-left me-2\"></i>Retour aux messages
                </a>
                <a href=\"{{ path('account_messages_new') }}\" class=\"list-group-item list-group-item-action\">
                    <i class=\"bi bi-plus-circle me-2\"></i>Nouveau message
                </a>
            </div>
        </div>
    </div>
    <div class=\"col-md-8\">
        <div class=\"card\">
            <div class=\"card-header bg-white d-flex justify-content-between align-items-center\">
                <div>
                    <h5 class=\"mb-0\">{{ otherUser.firstname }} {{ otherUser.lastname }}</h5>
                    <small class=\"text-muted\">{{ otherUser.email }}</small>
                </div>
            </div>
            <div class=\"card-body\" id=\"messages-container\" style=\"height: 500px; overflow-y: auto; background-color: #f8f9fa;\">
                {% if messages is empty %}
                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-chat-quote display-4 text-muted\"></i>
                        <p class=\"text-muted mt-3\">Aucun message dans cette conversation</p>
                    </div>
                {% else %}
                    {% for message in messages %}
                        <div class=\"mb-3 {% if message.sender.id == app.user.id %}text-end{% endif %}\">
                            <div class=\"d-inline-block {% if message.sender.id == app.user.id %}bg-primary text-white{% else %}bg-white border{% endif %} rounded p-3\" 
                                 style=\"max-width: 70%;\">
                                <div class=\"d-flex align-items-center mb-2\">
                                    <strong class=\"me-2\">{{ message.sender.firstname }} {{ message.sender.lastname }}</strong>
                                    <small class=\"{% if message.sender.id == app.user.id %}text-white-50{% else %}text-muted{% endif %}\">
                                        {{ message.createdAt|date('d/m/Y H:i') }}
                                    </small>
                                    {% if message.sender.id != app.user.id and not message.isRead %}
                                        <span class=\"badge bg-warning text-dark ms-2\">Nouveau</span>
                                    {% endif %}
                                </div>
                                <p class=\"mb-0\">{{ message.content }}</p>
                            </div>
                        </div>
                    {% endfor %}
                {% endif %}
            </div>
            <div class=\"card-footer bg-white\">
                <form method=\"post\" action=\"{{ path('account_messages_send', {id: otherUser.id}) }}\">
                    <div class=\"input-group\">
                        <textarea name=\"content\" class=\"form-control\" rows=\"2\" placeholder=\"Tapez votre message...\" required></textarea>
                        <button type=\"submit\" class=\"btn btn-primary\">
                            <i class=\"bi bi-send me-1\"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-scroll to bottom on page load
    window.addEventListener('load', function() {
        const container = document.getElementById('messages-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    });
</script>
{% endblock %}

", "account/messages/conversation.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\account\\messages\\conversation.html.twig");
    }
}
