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

/* account/notifications/index.html.twig */
class __TwigTemplate_8191bfadb33186abde5d02b552482f9e extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/notifications/index.html.twig"));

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

        yield "Mes Notifications - SportShop";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-bell me-3\"></i>Mes Notifications</h1>
</div>

<div class=\"row justify-content-center\">
    <div class=\"col-md-10\">
        <div class=\"card\">
            <div class=\"card-body\">
                ";
        // line 14
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["notifications"]) || array_key_exists("notifications", $context) ? $context["notifications"] : (function () { throw new RuntimeError('Variable "notifications" does not exist.', 14, $this->source); })()))) {
            // line 15
            yield "                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-bell-slash display-1 text-muted\"></i>
                        <h3 class=\"mt-3\">Aucune notification</h3>
                        <p class=\"text-muted\">Vous n'avez pas encore de notifications</p>
                    </div>
                ";
        } else {
            // line 21
            yield "                    <div class=\"list-group\">
                        ";
            // line 22
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["notifications"]) || array_key_exists("notifications", $context) ? $context["notifications"] : (function () { throw new RuntimeError('Variable "notifications" does not exist.', 22, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["notification"]) {
                // line 23
                yield "                            <div class=\"list-group-item ";
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "isRead", [], "any", false, false, false, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "bg-light";
                }
                yield "\">
                                <div class=\"d-flex align-items-start\">
                                    <div class=\"flex-shrink-0 me-3\">
                                        ";
                // line 26
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "type", [], "any", false, false, false, 26) == "message")) {
                    // line 27
                    yield "                                            <i class=\"bi bi-envelope-fill text-primary fs-4\"></i>
                                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 28
$context["notification"], "type", [], "any", false, false, false, 28) == "order")) {
                    // line 29
                    yield "                                            <i class=\"bi bi-box-seam-fill text-success fs-4\"></i>
                                        ";
                } else {
                    // line 31
                    yield "                                            <i class=\"bi bi-bell-fill text-info fs-4\"></i>
                                        ";
                }
                // line 33
                yield "                                    </div>
                                    <div class=\"flex-grow-1\">
                                        <h6 class=\"mb-1\">
                                            ";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "message", [], "any", false, false, false, 36), "html", null, true);
                yield "
                                            ";
                // line 37
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "isRead", [], "any", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 38
                    yield "                                                <span class=\"badge bg-primary rounded-pill ms-2\">Nouveau</span>
                                            ";
                }
                // line 40
                yield "                                        </h6>
                                        <small class=\"text-muted\">
                                            <i class=\"bi bi-clock me-1\"></i>
                                            ";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "createdAt", [], "any", false, false, false, 43), "d/m/Y à H:i"), "html", null, true);
                yield "
                                        </small>
                                        ";
                // line 45
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "relatedMessage", [], "any", false, false, false, 45)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 46
                    yield "                                            <div class=\"mt-2\">
                                                <a href=\"";
                    // line 47
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages_conversation", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["notification"], "relatedMessage", [], "any", false, false, false, 47), "sender", [], "any", false, false, false, 47), "id", [], "any", false, false, false, 47)]), "html", null, true);
                    yield "\" class=\"btn btn-sm btn-outline-primary\">
                                                    <i class=\"bi bi-arrow-right me-1\"></i>Voir le message
                                                </a>
                                            </div>
                                        ";
                }
                // line 52
                yield "                                    </div>
                                </div>
                            </div>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['notification'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 56
            yield "                    </div>
                ";
        }
        // line 58
        yield "            </div>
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
        return "account/notifications/index.html.twig";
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
        return array (  187 => 58,  183 => 56,  174 => 52,  166 => 47,  163 => 46,  161 => 45,  156 => 43,  151 => 40,  147 => 38,  145 => 37,  141 => 36,  136 => 33,  132 => 31,  128 => 29,  126 => 28,  123 => 27,  121 => 26,  112 => 23,  108 => 22,  105 => 21,  97 => 15,  95 => 14,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mes Notifications - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-bell me-3\"></i>Mes Notifications</h1>
</div>

<div class=\"row justify-content-center\">
    <div class=\"col-md-10\">
        <div class=\"card\">
            <div class=\"card-body\">
                {% if notifications is empty %}
                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-bell-slash display-1 text-muted\"></i>
                        <h3 class=\"mt-3\">Aucune notification</h3>
                        <p class=\"text-muted\">Vous n'avez pas encore de notifications</p>
                    </div>
                {% else %}
                    <div class=\"list-group\">
                        {% for notification in notifications %}
                            <div class=\"list-group-item {% if not notification.isRead %}bg-light{% endif %}\">
                                <div class=\"d-flex align-items-start\">
                                    <div class=\"flex-shrink-0 me-3\">
                                        {% if notification.type == 'message' %}
                                            <i class=\"bi bi-envelope-fill text-primary fs-4\"></i>
                                        {% elseif notification.type == 'order' %}
                                            <i class=\"bi bi-box-seam-fill text-success fs-4\"></i>
                                        {% else %}
                                            <i class=\"bi bi-bell-fill text-info fs-4\"></i>
                                        {% endif %}
                                    </div>
                                    <div class=\"flex-grow-1\">
                                        <h6 class=\"mb-1\">
                                            {{ notification.message }}
                                            {% if not notification.isRead %}
                                                <span class=\"badge bg-primary rounded-pill ms-2\">Nouveau</span>
                                            {% endif %}
                                        </h6>
                                        <small class=\"text-muted\">
                                            <i class=\"bi bi-clock me-1\"></i>
                                            {{ notification.createdAt|date('d/m/Y à H:i') }}
                                        </small>
                                        {% if notification.relatedMessage %}
                                            <div class=\"mt-2\">
                                                <a href=\"{{ path('account_messages_conversation', {id: notification.relatedMessage.sender.id}) }}\" class=\"btn btn-sm btn-outline-primary\">
                                                    <i class=\"bi bi-arrow-right me-1\"></i>Voir le message
                                                </a>
                                            </div>
                                        {% endif %}
                                    </div>
                                </div>
                            </div>
                        {% endfor %}
                    </div>
                {% endif %}
            </div>
        </div>
    </div>
</div>
{% endblock %}

", "account/notifications/index.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\account\\notifications\\index.html.twig");
    }
}
