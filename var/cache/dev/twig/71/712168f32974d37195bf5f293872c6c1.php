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

/* admin/order/list.html.twig */
class __TwigTemplate_b748985afcc2bd8762b381b8bac81a7b extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/order/list.html.twig"));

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

        yield "Gestion des Commandes - Admin";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-box-seam me-3\"></i>Gestion des Commandes</h1>
    <p class=\"lead\">Accepter ou rejeter les commandes des utilisateurs</p>
</div>

<div class=\"mb-4\">
    <div class=\"card\">
        <div class=\"card-body\">
            <div class=\"d-flex flex-wrap gap-2\">
                <a href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
        yield "\" class=\"btn btn-outline-secondary\">
                    <i class=\"bi bi-speedometer2 me-2\"></i>Tableau de bord
                </a>
                <a href=\"";
        // line 18
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
        yield "\" class=\"btn btn-outline-primary\">
                    <i class=\"bi bi-box-seam me-2\"></i>Tous les produits
                </a>
                <a href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_approval");
        yield "\" class=\"btn btn-outline-warning\">
                    <i class=\"bi bi-check-circle me-2\"></i>Approbation produits
                </a>
                <a href=\"";
        // line 24
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_vendor_list");
        yield "\" class=\"btn btn-outline-info\">
                    <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                </a>
                <a href=\"";
        // line 27
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_order_list");
        yield "\" class=\"btn btn-success\">
                    <i class=\"bi bi-cart-check me-2\"></i>Gestion commandes
                </a>
            </div>
        </div>
    </div>
</div>

<div class=\"row\">
    ";
        // line 36
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["orders"]) || array_key_exists("orders", $context) ? $context["orders"] : (function () { throw new RuntimeError('Variable "orders" does not exist.', 36, $this->source); })()))) {
            // line 37
            yield "        <div class=\"col-12\">
            <div class=\"text-center py-5\">
                <i class=\"bi bi-inbox display-1 text-muted\"></i>
                <h3 class=\"mt-3\">Aucune commande</h3>
            </div>
        </div>
    ";
        } else {
            // line 44
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["orders"]) || array_key_exists("orders", $context) ? $context["orders"] : (function () { throw new RuntimeError('Variable "orders" does not exist.', 44, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["order"]) {
                // line 45
                yield "            <div class=\"col-12 mb-4\">
                <div class=\"card\">
                    <div class=\"card-header bg-white d-flex justify-content-between align-items-center\">
                        <div>
                            <h5 class=\"mb-0\">
                                <i class=\"bi bi-receipt me-2\"></i>Commande #";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "reference", [], "any", false, false, false, 50), "html", null, true);
                yield "
                            </h5>
                            <small class=\"text-muted\">
                                <i class=\"bi bi-person me-1\"></i>";
                // line 53
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["order"], "user", [], "any", false, false, false, 53), "firstname", [], "any", false, false, false, 53), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["order"], "user", [], "any", false, false, false, 53), "lastname", [], "any", false, false, false, 53), "html", null, true);
                yield " (";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["order"], "user", [], "any", false, false, false, 53), "email", [], "any", false, false, false, 53), "html", null, true);
                yield ")
                            </small>
                            <br>
                            <small class=\"text-muted\">
                                <i class=\"bi bi-calendar me-1\"></i>
                                ";
                // line 58
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["order"], "createdAt", [], "any", false, false, false, 58)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "createdAt", [], "any", false, false, false, 58), "d/m/Y à H:i"), "html", null, true)) : ("Date non disponible"));
                yield "
                            </small>
                        </div>
                        <div>
                            ";
                // line 62
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "status", [], "any", false, false, false, 62) == "PENDING")) {
                    // line 63
                    yield "                                <span class=\"badge-status bg-warning text-dark\">
                                    <i class=\"bi bi-clock me-1\"></i>En attente
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 66
$context["order"], "status", [], "any", false, false, false, 66) == "PROCESSING")) {
                    // line 67
                    yield "                                <span class=\"badge-status bg-info text-white\">
                                    <i class=\"bi bi-arrow-repeat me-1\"></i>En traitement
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 70
$context["order"], "status", [], "any", false, false, false, 70) == "SHIPPED")) {
                    // line 71
                    yield "                                <span class=\"badge-status bg-primary text-white\">
                                    <i class=\"bi bi-truck me-1\"></i>Expédiée
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 74
$context["order"], "status", [], "any", false, false, false, 74) == "DELIVERED")) {
                    // line 75
                    yield "                                <span class=\"badge-status bg-success text-white\">
                                    <i class=\"bi bi-check-circle me-1\"></i>Livrée
                                </span>
                            ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 78
$context["order"], "status", [], "any", false, false, false, 78) == "CANCELLED")) {
                    // line 79
                    yield "                                <span class=\"badge-status bg-danger text-white\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Annulée
                                </span>
                            ";
                } else {
                    // line 83
                    yield "                                <span class=\"badge-status bg-secondary text-white\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "status", [], "any", false, false, false, 83), "html", null, true);
                    yield "</span>
                            ";
                }
                // line 85
                yield "                        </div>
                    </div>
                    <div class=\"card-body\">
                        <div class=\"row\">
                            <div class=\"col-md-8\">
                                <h6 class=\"mb-3\"><i class=\"bi bi-list-ul me-2\"></i>Articles commandés</h6>
                                <ul class=\"list-group list-group-flush\">
                                    ";
                // line 92
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "items", [], "any", false, false, false, 92));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 93
                    yield "                                        <li class=\"list-group-item d-flex justify-content-between align-items-center\">
                                            <div>
                                                <strong>";
                    // line 95
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 95), "name", [], "any", false, false, false, 95), "html", null, true);
                    yield "</strong>
                                                <br>
                                                <small class=\"text-muted\">
                                                    Quantité: ";
                    // line 98
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 98), "html", null, true);
                    yield " × ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unitPrice", [], "any", false, false, false, 98), "html", null, true);
                    yield " TND
                                                </small>
                                            </div>
                                            <span class=\"badge bg-primary rounded-pill\">
                                                ";
                    // line 102
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "subtotal", [], "any", false, false, false, 102), "html", null, true);
                    yield " TND
                                            </span>
                                        </li>
                                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 106
                yield "                                </ul>
                            </div>
                            <div class=\"col-md-4\">
                                <div class=\"card bg-light\">
                                    <div class=\"card-body\">
                                        <h6 class=\"card-title\">Résumé</h6>
                                        <div class=\"d-flex justify-content-between mb-2\">
                                            <span>Sous-total:</span>
                                            <strong>";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "total", [], "any", false, false, false, 114), "html", null, true);
                yield " TND</strong>
                                        </div>
                                        <hr>
                                        <div class=\"d-flex justify-content-between\">
                                            <span class=\"h6 mb-0\">Total:</span>
                                            <span class=\"h5 text-primary mb-0\">";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["order"], "total", [], "any", false, false, false, 119), "html", null, true);
                yield " TND</span>
                                        </div>
                                    </div>
                                </div>
                                
                                ";
                // line 124
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["order"], "status", [], "any", false, false, false, 124) == "PENDING")) {
                    // line 125
                    yield "                                    <div class=\"mt-3\">
                                        <form method=\"post\" action=\"";
                    // line 126
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_order_accept", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["order"], "id", [], "any", false, false, false, 126)]), "html", null, true);
                    yield "\" class=\"mb-2\">
                                            <button type=\"submit\" class=\"btn btn-success w-100\" onclick=\"return confirm('Accepter cette commande ?')\">
                                                <i class=\"bi bi-check-circle me-2\"></i>Accepter
                                            </button>
                                        </form>
                                        <form method=\"post\" action=\"";
                    // line 131
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_order_reject", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["order"], "id", [], "any", false, false, false, 131)]), "html", null, true);
                    yield "\">
                                            <button type=\"submit\" class=\"btn btn-danger w-100\" onclick=\"return confirm('Rejeter cette commande ?')\">
                                                <i class=\"bi bi-x-circle me-2\"></i>Rejeter
                                            </button>
                                        </form>
                                    </div>
                                ";
                }
                // line 138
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
            // line 144
            yield "    ";
        }
        // line 145
        yield "</div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/order/list.html.twig";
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
        return array (  327 => 145,  324 => 144,  313 => 138,  303 => 131,  295 => 126,  292 => 125,  290 => 124,  282 => 119,  274 => 114,  264 => 106,  254 => 102,  245 => 98,  239 => 95,  235 => 93,  231 => 92,  222 => 85,  216 => 83,  210 => 79,  208 => 78,  203 => 75,  201 => 74,  196 => 71,  194 => 70,  189 => 67,  187 => 66,  182 => 63,  180 => 62,  173 => 58,  161 => 53,  155 => 50,  148 => 45,  143 => 44,  134 => 37,  132 => 36,  120 => 27,  114 => 24,  108 => 21,  102 => 18,  96 => 15,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Gestion des Commandes - Admin{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-box-seam me-3\"></i>Gestion des Commandes</h1>
    <p class=\"lead\">Accepter ou rejeter les commandes des utilisateurs</p>
</div>

<div class=\"mb-4\">
    <div class=\"card\">
        <div class=\"card-body\">
            <div class=\"d-flex flex-wrap gap-2\">
                <a href=\"{{ path('admin_dashboard') }}\" class=\"btn btn-outline-secondary\">
                    <i class=\"bi bi-speedometer2 me-2\"></i>Tableau de bord
                </a>
                <a href=\"{{ path('admin_product_list') }}\" class=\"btn btn-outline-primary\">
                    <i class=\"bi bi-box-seam me-2\"></i>Tous les produits
                </a>
                <a href=\"{{ path('admin_product_approval') }}\" class=\"btn btn-outline-warning\">
                    <i class=\"bi bi-check-circle me-2\"></i>Approbation produits
                </a>
                <a href=\"{{ path('admin_vendor_list') }}\" class=\"btn btn-outline-info\">
                    <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                </a>
                <a href=\"{{ path('admin_order_list') }}\" class=\"btn btn-success\">
                    <i class=\"bi bi-cart-check me-2\"></i>Gestion commandes
                </a>
            </div>
        </div>
    </div>
</div>

<div class=\"row\">
    {% if orders is empty %}
        <div class=\"col-12\">
            <div class=\"text-center py-5\">
                <i class=\"bi bi-inbox display-1 text-muted\"></i>
                <h3 class=\"mt-3\">Aucune commande</h3>
            </div>
        </div>
    {% else %}
        {% for order in orders %}
            <div class=\"col-12 mb-4\">
                <div class=\"card\">
                    <div class=\"card-header bg-white d-flex justify-content-between align-items-center\">
                        <div>
                            <h5 class=\"mb-0\">
                                <i class=\"bi bi-receipt me-2\"></i>Commande #{{ order.reference }}
                            </h5>
                            <small class=\"text-muted\">
                                <i class=\"bi bi-person me-1\"></i>{{ order.user.firstname }} {{ order.user.lastname }} ({{ order.user.email }})
                            </small>
                            <br>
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
                                
                                {% if order.status == 'PENDING' %}
                                    <div class=\"mt-3\">
                                        <form method=\"post\" action=\"{{ path('admin_order_accept', {id: order.id}) }}\" class=\"mb-2\">
                                            <button type=\"submit\" class=\"btn btn-success w-100\" onclick=\"return confirm('Accepter cette commande ?')\">
                                                <i class=\"bi bi-check-circle me-2\"></i>Accepter
                                            </button>
                                        </form>
                                        <form method=\"post\" action=\"{{ path('admin_order_reject', {id: order.id}) }}\">
                                            <button type=\"submit\" class=\"btn btn-danger w-100\" onclick=\"return confirm('Rejeter cette commande ?')\">
                                                <i class=\"bi bi-x-circle me-2\"></i>Rejeter
                                            </button>
                                        </form>
                                    </div>
                                {% endif %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        {% endfor %}
    {% endif %}
</div>

{% endblock %}

", "admin/order/list.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\admin\\order\\list.html.twig");
    }
}
