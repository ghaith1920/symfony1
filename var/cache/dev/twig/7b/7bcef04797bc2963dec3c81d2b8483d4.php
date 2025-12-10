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

/* admin/vendor/list.html.twig */
class __TwigTemplate_8b967458c8012df4b98c72bf806acc28 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/vendor/list.html.twig"));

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

        yield "Gestion des Vendeurs - Admin";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-people me-3\"></i>Gestion des Vendeurs</h1>
    <p class=\"lead\">Approuver ou rejeter les demandes de vendeurs</p>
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
        yield "\" class=\"btn btn-info\">
                    <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                </a>
                <a href=\"";
        // line 27
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_order_list");
        yield "\" class=\"btn btn-outline-success\">
                    <i class=\"bi bi-cart-check me-2\"></i>Gestion commandes
                </a>
            </div>
        </div>
    </div>
</div>

<div class=\"row\">
    <div class=\"col-12\">
        <div class=\"card\">
            <div class=\"card-body\">
                ";
        // line 39
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["vendors"]) || array_key_exists("vendors", $context) ? $context["vendors"] : (function () { throw new RuntimeError('Variable "vendors" does not exist.', 39, $this->source); })()))) {
            // line 40
            yield "                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-inbox display-1 text-muted\"></i>
                        <h3 class=\"mt-3\">Aucune demande de vendeur</h3>
                    </div>
                ";
        } else {
            // line 45
            yield "                    <div class=\"table-responsive\">
                        <table class=\"table table-hover\">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Statut</th>
                                    <th>Date de demande</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ";
            // line 57
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["vendors"]) || array_key_exists("vendors", $context) ? $context["vendors"] : (function () { throw new RuntimeError('Variable "vendors" does not exist.', 57, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["vendor"]) {
                // line 58
                yield "                                    <tr>
                                        <td>";
                // line 59
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "firstname", [], "any", false, false, false, 59), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "lastname", [], "any", false, false, false, 59), "html", null, true);
                yield "</td>
                                        <td>";
                // line 60
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "email", [], "any", false, false, false, 60), "html", null, true);
                yield "</td>
                                        <td>
                                            ";
                // line 62
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "isSellerApproved", [], "any", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 63
                    yield "                                                <span class=\"badge bg-success\">
                                                    <i class=\"bi bi-check-circle me-1\"></i>Approuvé
                                                </span>
                                            ";
                } else {
                    // line 67
                    yield "                                                <span class=\"badge bg-warning text-dark\">
                                                    <i class=\"bi bi-clock me-1\"></i>En attente
                                                </span>
                                            ";
                }
                // line 71
                yield "                                        </td>
                                        <td>-</td>
                                        <td>
                                            ";
                // line 74
                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "isSellerApproved", [], "any", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 75
                    yield "                                                <form method=\"post\" action=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_vendor_approve", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "id", [], "any", false, false, false, 75)]), "html", null, true);
                    yield "\" class=\"d-inline\">
                                                    <button type=\"submit\" class=\"btn btn-sm btn-success\" onclick=\"return confirm('Approuver ce vendeur ?')\">
                                                        <i class=\"bi bi-check-circle me-1\"></i>Approuver
                                                    </button>
                                                </form>
                                                <form method=\"post\" action=\"";
                    // line 80
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_vendor_reject", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["vendor"], "id", [], "any", false, false, false, 80)]), "html", null, true);
                    yield "\" class=\"d-inline\">
                                                    <button type=\"submit\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Rejeter cette demande ? Le rôle vendeur sera retiré.')\">
                                                        <i class=\"bi bi-x-circle me-1\"></i>Rejeter
                                                    </button>
                                                </form>
                                            ";
                } else {
                    // line 86
                    yield "                                                <span class=\"text-muted\">Déjà approuvé</span>
                                            ";
                }
                // line 88
                yield "                                        </td>
                                    </tr>
                                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['vendor'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 91
            yield "                            </tbody>
                        </table>
                    </div>
                ";
        }
        // line 95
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
        return "admin/vendor/list.html.twig";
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
        return array (  233 => 95,  227 => 91,  219 => 88,  215 => 86,  206 => 80,  197 => 75,  195 => 74,  190 => 71,  184 => 67,  178 => 63,  176 => 62,  171 => 60,  165 => 59,  162 => 58,  158 => 57,  144 => 45,  137 => 40,  135 => 39,  120 => 27,  114 => 24,  108 => 21,  102 => 18,  96 => 15,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Gestion des Vendeurs - Admin{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-people me-3\"></i>Gestion des Vendeurs</h1>
    <p class=\"lead\">Approuver ou rejeter les demandes de vendeurs</p>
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
                <a href=\"{{ path('admin_vendor_list') }}\" class=\"btn btn-info\">
                    <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                </a>
                <a href=\"{{ path('admin_order_list') }}\" class=\"btn btn-outline-success\">
                    <i class=\"bi bi-cart-check me-2\"></i>Gestion commandes
                </a>
            </div>
        </div>
    </div>
</div>

<div class=\"row\">
    <div class=\"col-12\">
        <div class=\"card\">
            <div class=\"card-body\">
                {% if vendors is empty %}
                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-inbox display-1 text-muted\"></i>
                        <h3 class=\"mt-3\">Aucune demande de vendeur</h3>
                    </div>
                {% else %}
                    <div class=\"table-responsive\">
                        <table class=\"table table-hover\">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Statut</th>
                                    <th>Date de demande</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% for vendor in vendors %}
                                    <tr>
                                        <td>{{ vendor.firstname }} {{ vendor.lastname }}</td>
                                        <td>{{ vendor.email }}</td>
                                        <td>
                                            {% if vendor.isSellerApproved %}
                                                <span class=\"badge bg-success\">
                                                    <i class=\"bi bi-check-circle me-1\"></i>Approuvé
                                                </span>
                                            {% else %}
                                                <span class=\"badge bg-warning text-dark\">
                                                    <i class=\"bi bi-clock me-1\"></i>En attente
                                                </span>
                                            {% endif %}
                                        </td>
                                        <td>-</td>
                                        <td>
                                            {% if not vendor.isSellerApproved %}
                                                <form method=\"post\" action=\"{{ path('admin_vendor_approve', {id: vendor.id}) }}\" class=\"d-inline\">
                                                    <button type=\"submit\" class=\"btn btn-sm btn-success\" onclick=\"return confirm('Approuver ce vendeur ?')\">
                                                        <i class=\"bi bi-check-circle me-1\"></i>Approuver
                                                    </button>
                                                </form>
                                                <form method=\"post\" action=\"{{ path('admin_vendor_reject', {id: vendor.id}) }}\" class=\"d-inline\">
                                                    <button type=\"submit\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Rejeter cette demande ? Le rôle vendeur sera retiré.')\">
                                                        <i class=\"bi bi-x-circle me-1\"></i>Rejeter
                                                    </button>
                                                </form>
                                            {% else %}
                                                <span class=\"text-muted\">Déjà approuvé</span>
                                            {% endif %}
                                        </td>
                                    </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                {% endif %}
            </div>
        </div>
    </div>
</div>

{% endblock %}

", "admin/vendor/list.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\admin\\vendor\\list.html.twig");
    }
}
