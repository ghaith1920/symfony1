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

/* account/messages/index.html.twig */
class __TwigTemplate_730dca48cdf086e7f7e8ab807ba01416 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/messages/index.html.twig"));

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

        yield "Mes Messages - SportShop";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-chat-dots me-3\"></i>Mes Messages</h1>
    <p class=\"lead\">Communiquez avec les autres utilisateurs</p>
</div>

<div class=\"row\">
    <div class=\"col-md-4\">
        <div class=\"card\">
            <div class=\"card-header bg-primary text-white d-flex justify-content-between align-items-center\">
                <h5 class=\"mb-0\"><i class=\"bi bi-people me-2\"></i>Conversations</h5>
                <a href=\"";
        // line 16
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_new");
        yield "\" class=\"btn btn-sm btn-light\">
                    <i class=\"bi bi-plus-circle me-1\"></i>Nouveau
                </a>
            </div>
            <div class=\"list-group list-group-flush\" style=\"max-height: 600px; overflow-y: auto;\">
                ";
        // line 21
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 21, $this->source); })()))) {
            // line 22
            yield "                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-inbox display-4 text-muted\"></i>
                        <p class=\"text-muted mt-3\">Aucune conversation</p>
                        <a href=\"";
            // line 25
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_new");
            yield "\" class=\"btn btn-primary btn-sm\">
                            <i class=\"bi bi-plus-circle me-1\"></i>Commencer une conversation
                        </a>
                    </div>
                ";
        } else {
            // line 30
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 30, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["conversation"]) {
                // line 31
                yield "                        <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_conversation", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 31), "id", [], "any", false, false, false, 31)]), "html", null, true);
                yield "\" 
                           class=\"list-group-item list-group-item-action ";
                // line 32
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 32) > 0)) {
                    yield "bg-light";
                }
                yield "\">
                            <div class=\"d-flex align-items-center\">
                                <div class=\"flex-shrink-0 me-3\">
                                    <div class=\"bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center\" 
                                         style=\"width: 50px; height: 50px;\">
                                        <i class=\"bi bi-person-circle text-primary fs-4\"></i>
                                    </div>
                                </div>
                                <div class=\"flex-grow-1\">
                                    <h6 class=\"mb-1\">
                                        ";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 42), "firstname", [], "any", false, false, false, 42), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "user", [], "any", false, false, false, 42), "lastname", [], "any", false, false, false, 42), "html", null, true);
                yield "
                                        ";
                // line 43
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 43) > 0)) {
                    // line 44
                    yield "                                            <span class=\"badge bg-primary rounded-pill ms-2\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "unreadCount", [], "any", false, false, false, 44), "html", null, true);
                    yield "</span>
                                        ";
                }
                // line 46
                yield "                                    </h6>
                                    <p class=\"mb-0 text-muted small\">
                                        ";
                // line 48
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 48), "content", [], "any", false, false, false, 48)) > 30)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 48), "content", [], "any", false, false, false, 48), 0, 30) . "..."), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 48), "content", [], "any", false, false, false, 48), "html", null, true)));
                yield "
                                    </p>
                                    <small class=\"text-muted\">
                                        ";
                // line 51
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["conversation"], "lastMessage", [], "any", false, false, false, 51), "createdAt", [], "any", false, false, false, 51), "d/m/Y H:i"), "html", null, true);
                yield "
                                    </small>
                                </div>
                            </div>
                        </a>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['conversation'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 57
            yield "                ";
        }
        // line 58
        yield "            </div>
        </div>
    </div>
    <div class=\"col-md-8\">
        <div class=\"card\">
            <div class=\"card-body text-center py-5\">
                <i class=\"bi bi-chat-quote display-1 text-muted\"></i>
                <h3 class=\"mt-3\">Sélectionnez une conversation</h3>
                <p class=\"text-muted\">Choisissez une conversation dans la liste ou créez-en une nouvelle</p>
                <a href=\"";
        // line 67
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_new");
        yield "\" class=\"btn btn-primary\">
                    <i class=\"bi bi-plus-circle me-2\"></i>Nouveau message
                </a>
            </div>
        </div>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "account/messages/index.html.twig";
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
        return array (  195 => 67,  184 => 58,  181 => 57,  169 => 51,  163 => 48,  159 => 46,  153 => 44,  151 => 43,  145 => 42,  130 => 32,  125 => 31,  120 => 30,  112 => 25,  107 => 22,  105 => 21,  97 => 16,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mes Messages - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-chat-dots me-3\"></i>Mes Messages</h1>
    <p class=\"lead\">Communiquez avec les autres utilisateurs</p>
</div>

<div class=\"row\">
    <div class=\"col-md-4\">
        <div class=\"card\">
            <div class=\"card-header bg-primary text-white d-flex justify-content-between align-items-center\">
                <h5 class=\"mb-0\"><i class=\"bi bi-people me-2\"></i>Conversations</h5>
                <a href=\"{{ path('account_messages_new') }}\" class=\"btn btn-sm btn-light\">
                    <i class=\"bi bi-plus-circle me-1\"></i>Nouveau
                </a>
            </div>
            <div class=\"list-group list-group-flush\" style=\"max-height: 600px; overflow-y: auto;\">
                {% if conversations is empty %}
                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-inbox display-4 text-muted\"></i>
                        <p class=\"text-muted mt-3\">Aucune conversation</p>
                        <a href=\"{{ path('account_messages_new') }}\" class=\"btn btn-primary btn-sm\">
                            <i class=\"bi bi-plus-circle me-1\"></i>Commencer une conversation
                        </a>
                    </div>
                {% else %}
                    {% for conversation in conversations %}
                        <a href=\"{{ path('account_messages_conversation', {id: conversation.user.id}) }}\" 
                           class=\"list-group-item list-group-item-action {% if conversation.unreadCount > 0 %}bg-light{% endif %}\">
                            <div class=\"d-flex align-items-center\">
                                <div class=\"flex-shrink-0 me-3\">
                                    <div class=\"bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center\" 
                                         style=\"width: 50px; height: 50px;\">
                                        <i class=\"bi bi-person-circle text-primary fs-4\"></i>
                                    </div>
                                </div>
                                <div class=\"flex-grow-1\">
                                    <h6 class=\"mb-1\">
                                        {{ conversation.user.firstname }} {{ conversation.user.lastname }}
                                        {% if conversation.unreadCount > 0 %}
                                            <span class=\"badge bg-primary rounded-pill ms-2\">{{ conversation.unreadCount }}</span>
                                        {% endif %}
                                    </h6>
                                    <p class=\"mb-0 text-muted small\">
                                        {{ conversation.lastMessage.content|length > 30 ? conversation.lastMessage.content|slice(0, 30) ~ '...' : conversation.lastMessage.content }}
                                    </p>
                                    <small class=\"text-muted\">
                                        {{ conversation.lastMessage.createdAt|date('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </a>
                    {% endfor %}
                {% endif %}
            </div>
        </div>
    </div>
    <div class=\"col-md-8\">
        <div class=\"card\">
            <div class=\"card-body text-center py-5\">
                <i class=\"bi bi-chat-quote display-1 text-muted\"></i>
                <h3 class=\"mt-3\">Sélectionnez une conversation</h3>
                <p class=\"text-muted\">Choisissez une conversation dans la liste ou créez-en une nouvelle</p>
                <a href=\"{{ path('account_messages_new') }}\" class=\"btn btn-primary\">
                    <i class=\"bi bi-plus-circle me-2\"></i>Nouveau message
                </a>
            </div>
        </div>
    </div>
</div>
{% endblock %}

", "account/messages/index.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\account\\messages\\index.html.twig");
    }
}
