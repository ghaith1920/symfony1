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

/* account/orders.html.twig */
class __TwigTemplate_dfe2897030335704922795f0cfc6f4c1 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/orders.html.twig"));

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

        yield "Mes commandes - SportShop";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-box-seam me-3\"></i>Mes Commandes</h1>
</div>

";
        // line 10
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["orders"]) || array_key_exists("orders", $context) ? $context["orders"] : (function () { throw new RuntimeError('Variable "orders" does not exist.', 10, $this->source); })()))) {
            // line 11
            yield "    <div class=\"text-center py-5\">
        <i class=\"bi bi-inbox display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Aucune commande</h3>
        <p class=\"text-muted mb-4\">Vous n'avez pas encore passé de commande.</p>
        <a href=\"";
            // line 15
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
            yield "\" class=\"btn btn-primary btn-lg\">
            <i class=\"bi bi-arrow-left me-2\"></i>Découvrir nos produits
        </a>
    </div>
";
        } else {
            // line 20
            yield "    <div class=\"row\">
        ";
            // line 21
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["orders"]) || array_key_exists("orders", $context) ? $context["orders"] : (function () { throw new RuntimeError('Variable "orders" does not exist.', 21, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 22
                yield "            <div class=\"col-12 mb-4\">
                <div class=\"card\">
                    <div class=\"card-header bg-white d-flex justify-content-between align-items-center\">
                        <div>
                            <h5 class=\"mb-0\">
                                <i class=\"bi bi-receipt me-2\"></i>Commande #";
                // line 27
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "reference", [], "any", false, false, false, 27), "html", null, true);
                yield "
                            </h5>
                            <small class=\"text-muted\">
                                <i class=\"bi bi-calendar me-1\"></i>
                                ";
                // line 31
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "createdAt", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "createdAt", [], "any", false, false, false, 31), "d/m/Y à H:i"), "html", null, true)) : ("Date non disponible"));
                yield "
                            </small>
                        </div>
                        <div>
                            ";
                // line 35
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "status", [], "any", false, false, false, 35) == "PENDING")) {
                    // line 36
                    yield "                                <span class=\"badge-status bg-warning text-dark\">
                                    <i class=\"bi bi-clock me-1\"></i>En attente
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 39
$context["order"], "status", [], "any", false, false, false, 39) == "PROCESSING")) {
                    // line 40
                    yield "                                <span class=\"badge-status bg-info text-white\">
                                    <i class=\"bi bi-arrow-repeat me-1\"></i>En traitement
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 43
$context["order"], "status", [], "any", false, false, false, 43) == "SHIPPED")) {
                    // line 44
                    yield "                                <span class=\"badge-status bg-primary text-white\">
                                    <i class=\"bi bi-truck me-1\"></i>Expédiée
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 47
$context["order"], "status", [], "any", false, false, false, 47) == "DELIVERED")) {
                    // line 48
                    yield "                                <span class=\"badge-status bg-success text-white\">
                                    <i class=\"bi bi-check-circle me-1\"></i>Livrée
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 51
$context["order"], "status", [], "any", false, false, false, 51) == "CANCELLED")) {
                    // line 52
                    yield "                                <span class=\"badge-status bg-danger text-white\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Annulée
                                </span>
                            ";
                } else {
                    // line 56
                    yield "                                <span class=\"badge-status bg-secondary text-white\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "status", [], "any", false, false, false, 56), "html", null, true);
                    yield "</span>
                            ";
                }
                // line 58
                yield "                        </div>
                    </div>
                    <div class=\"card-body\">
                        <div class=\"row\">
                            <div class=\"col-md-8\">
                                <h6 class=\"mb-3\"><i class=\"bi bi-list-ul me-2\"></i>Articles commandés</h6>
                                <ul class=\"list-group list-group-flush\">
                                    ";
                // line 65
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "items", [], "any", false, false, false, 65));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 66
                    yield "                                        <li class=\"list-group-item d-flex justify-content-between align-items-center\">
                                            <div>
                                                <strong>";
                    // line 68
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 68), "name", [], "any", false, false, false, 68), "html", null, true);
                    yield "</strong>
                                                <br>
                                                <small class=\"text-muted\">
                                                    Quantité: ";
                    // line 71
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 71), "html", null, true);
                    yield " × ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unitPrice", [], "any", false, false, false, 71), "html", null, true);
                    yield " TND
                                                </small>
                                            </div>
                                            <span class=\"badge bg-primary rounded-pill\">
                                                ";
                    // line 75
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "subtotal", [], "any", false, false, false, 75), "html", null, true);
                    yield " TND
                                            </span>
                                        </li>
                                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 79
                yield "                                </ul>
                            </div>
                            <div class=\"col-md-4\">
                                <div class=\"card bg-light\">
                                    <div class=\"card-body\">
                                        <h6 class=\"card-title\">Résumé</h6>
                                        <div class=\"d-flex justify-content-between mb-2\">
                                            <span>Sous-total:</span>
                                            <strong>";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "total", [], "any", false, false, false, 87), "html", null, true);
                yield " TND</strong>
                                        </div>
                                        <hr>
                                        <div class=\"d-flex justify-content-between\">
                                            <span class=\"h6 mb-0\">Total:</span>
                                            <span class=\"h5 text-primary mb-0\">";
                // line 92
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "total", [], "any", false, false, false, 92), "html", null, true);
                yield " TND</span>
                                        </div>
                                    </div>
                                </div>
                                
                                ";
                // line 97
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["order"], "trackings", [], "any", false, false, false, 97)) > 0)) {
                    // line 98
                    yield "                                    <div class=\"card mt-3\">
                                        <div class=\"card-body\">
                                            <h6 class=\"card-title\">
                                                <i class=\"bi bi-geo-alt me-2\"></i>Suivi de commande
                                            </h6>
                                            <div class=\"timeline\">
                                                ";
                    // line 104
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "trackings", [], "any", false, false, false, 104));
                    foreach ($context['_seq'] as $context["_key"] => $context["tracking"]) {
                        // line 105
                        yield "                                                    <div class=\"mb-2\">
                                                        <small class=\"text-muted\">";
                        // line 106
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["tracking"], "trackedAt", [], "any", false, false, false, 106), "d/m/Y H:i"), "html", null, true);
                        yield "</small>
                                                        <div class=\"fw-bold\">";
                        // line 107
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tracking"], "status", [], "any", false, false, false, 107), "html", null, true);
                        yield "</div>
                                                        ";
                        // line 108
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["tracking"], "location", [], "any", false, false, false, 108)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 109
                            yield "                                                            <small class=\"text-muted\">
                                                                <i class=\"bi bi-geo-alt me-1\"></i>";
                            // line 110
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tracking"], "location", [], "any", false, false, false, 110), "html", null, true);
                            yield "
                                                            </small>
                                                        ";
                        }
                        // line 113
                        yield "                                                    </div>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['tracking'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 115
                    yield "                                            </div>
                                        </div>
                                    </div>
                                ";
                }
                // line 119
                yield "                            </div>
                        </div>
                    </div>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['order'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 125
            yield "    </div>
";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "account/orders.html.twig";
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
        return array (  305 => 125,  294 => 119,  288 => 115,  281 => 113,  275 => 110,  272 => 109,  270 => 108,  266 => 107,  262 => 106,  259 => 105,  255 => 104,  247 => 98,  245 => 97,  237 => 92,  229 => 87,  219 => 79,  209 => 75,  200 => 71,  194 => 68,  190 => 66,  186 => 65,  177 => 58,  171 => 56,  165 => 52,  163 => 51,  158 => 48,  156 => 47,  151 => 44,  149 => 43,  144 => 40,  142 => 39,  137 => 36,  135 => 35,  128 => 31,  121 => 27,  114 => 22,  110 => 21,  107 => 20,  99 => 15,  93 => 11,  91 => 10,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mes commandes - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-box-seam me-3\"></i>Mes Commandes</h1>
</div>

{% if orders is empty %}
    <div class=\"text-center py-5\">
        <i class=\"bi bi-inbox display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Aucune commande</h3>
        <p class=\"text-muted mb-4\">Vous n'avez pas encore passé de commande.</p>
        <a href=\"{{ path('home') }}\" class=\"btn btn-primary btn-lg\">
            <i class=\"bi bi-arrow-left me-2\"></i>Découvrir nos produits
        </a>
    </div>
{% else %}
    <div class=\"row\">
        {% for order in orders %}
            <div class=\"col-12 mb-4\">
                <div class=\"card\">
                    <div class=\"card-header bg-white d-flex justify-content-between align-items-center\">
                        <div>
                            <h5 class=\"mb-0\">
                                <i class=\"bi bi-receipt me-2\"></i>Commande #{{ order.reference }}
                            </h5>
                            <small class=\"text-muted\">
                                <i class=\"bi bi-calendar me-1\"></i>
                                {{ order.createdAt ? order.createdAt|date('d/m/Y à H:i') : 'Date non disponible' }}
                            </small>
                        </div>
                        <div>
                            {% if order.status == 'PENDING' %}
                                <span class=\"badge-status bg-warning text-dark\">
                                    <i class=\"bi bi-clock me-1\"></i>En attente
                                </span>
                            {% elseif order.status == 'PROCESSING' %}
                                <span class=\"badge-status bg-info text-white\">
                                    <i class=\"bi bi-arrow-repeat me-1\"></i>En traitement
                                </span>
                            {% elseif order.status == 'SHIPPED' %}
                                <span class=\"badge-status bg-primary text-white\">
                                    <i class=\"bi bi-truck me-1\"></i>Expédiée
                                </span>
                            {% elseif order.status == 'DELIVERED' %}
                                <span class=\"badge-status bg-success text-white\">
                                    <i class=\"bi bi-check-circle me-1\"></i>Livrée
                                </span>
                            {% elseif order.status == 'CANCELLED' %}
                                <span class=\"badge-status bg-danger text-white\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Annulée
                                </span>
                            {% else %}
                                <span class=\"badge-status bg-secondary text-white\">{{ order.status }}</span>
                            {% endif %}
                        </div>
                    </div>
                    <div class=\"card-body\">
                        <div class=\"row\">
                            <div class=\"col-md-8\">
                                <h6 class=\"mb-3\"><i class=\"bi bi-list-ul me-2\"></i>Articles commandés</h6>
                                <ul class=\"list-group list-group-flush\">
                                    {% for item in order.items %}
                                        <li class=\"list-group-item d-flex justify-content-between align-items-center\">
                                            <div>
                                                <strong>{{ item.product.name }}</strong>
                                                <br>
                                                <small class=\"text-muted\">
                                                    Quantité: {{ item.quantity }} × {{ item.unitPrice }} TND
                                                </small>
                                            </div>
                                            <span class=\"badge bg-primary rounded-pill\">
                                                {{ item.subtotal }} TND
                                            </span>
                                        </li>
                                    {% endfor %}
                                </ul>
                            </div>
                            <div class=\"col-md-4\">
                                <div class=\"card bg-light\">
                                    <div class=\"card-body\">
                                        <h6 class=\"card-title\">Résumé</h6>
                                        <div class=\"d-flex justify-content-between mb-2\">
                                            <span>Sous-total:</span>
                                            <strong>{{ order.total }} TND</strong>
                                        </div>
                                        <hr>
                                        <div class=\"d-flex justify-content-between\">
                                            <span class=\"h6 mb-0\">Total:</span>
                                            <span class=\"h5 text-primary mb-0\">{{ order.total }} TND</span>
                                        </div>
                                    </div>
                                </div>
                                
                                {% if order.trackings|length > 0 %}
                                    <div class=\"card mt-3\">
                                        <div class=\"card-body\">
                                            <h6 class=\"card-title\">
                                                <i class=\"bi bi-geo-alt me-2\"></i>Suivi de commande
                                            </h6>
                                            <div class=\"timeline\">
                                                {% for tracking in order.trackings %}
                                                    <div class=\"mb-2\">
                                                        <small class=\"text-muted\">{{ tracking.trackedAt|date('d/m/Y H:i') }}</small>
                                                        <div class=\"fw-bold\">{{ tracking.status }}</div>
                                                        {% if tracking.location %}
                                                            <small class=\"text-muted\">
                                                                <i class=\"bi bi-geo-alt me-1\"></i>{{ tracking.location }}
                                                            </small>
                                                        {% endif %}
                                                    </div>
                                                {% endfor %}
                                            </div>
                                        </div>
                                    </div>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        {% endfor %}
    </div>
{% endif %}
{% endblock %}
", "account/orders.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\account\\orders.html.twig");
    }
}
