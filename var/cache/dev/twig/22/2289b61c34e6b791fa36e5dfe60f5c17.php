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

/* admin/product/approval.html.twig */
class __TwigTemplate_21ce2786385c317503f199adb8c62386 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/product/approval.html.twig"));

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

        yield "Approbation des Produits - Admin";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-check-circle me-3\"></i>Approbation des Produits</h1>
    <p class=\"lead\">Approuver ou rejeter les produits soumis par les vendeurs</p>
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
        yield "\" class=\"btn btn-warning\">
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
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 39, $this->source); })()))) {
            // line 40
            yield "                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-inbox display-1 text-muted\"></i>
                        <h3 class=\"mt-3\">Aucun produit en attente</h3>
                        <p class=\"text-muted\">Tous les produits ont été approuvés.</p>
                    </div>
                ";
        } else {
            // line 46
            yield "                    <div class=\"row g-4\">
                        ";
            // line 47
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 47, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 48
                yield "                            <div class=\"col-md-6 col-lg-4\">
                                <div class=\"card h-100\">
                                    ";
                // line 50
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "imageFilename", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 51
                    yield "                                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, $context["product"], "imageFilename", [], "any", false, false, false, 51))), "html", null, true);
                    yield "\" 
                                             class=\"card-img-top\" 
                                             style=\"height: 200px; object-fit: cover;\"
                                             alt=\"";
                    // line 54
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 54), "html", null, true);
                    yield "\">
                                    ";
                } else {
                    // line 56
                    yield "                                        <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 200px;\">
                                            <i class=\"bi bi-image display-4 text-muted\"></i>
                                        </div>
                                    ";
                }
                // line 60
                yield "                                    <div class=\"card-body\">
                                        <h5 class=\"card-title\">";
                // line 61
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 61), "html", null, true);
                yield "</h5>
                                        ";
                // line 62
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 63
                    yield "                                            <span class=\"badge bg-secondary mb-2\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 63), "name", [], "any", false, false, false, 63), "html", null, true);
                    yield "</span>
                                        ";
                }
                // line 65
                yield "                                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "seller", [], "any", false, false, false, 65)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 66
                    yield "                                            <p class=\"text-muted small mb-2\">
                                                <i class=\"bi bi-person-circle me-1\"></i>
                                                Vendeur: ";
                    // line 68
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "seller", [], "any", false, false, false, 68), "firstname", [], "any", false, false, false, 68), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "seller", [], "any", false, false, false, 68), "lastname", [], "any", false, false, false, 68), "html", null, true);
                    yield "
                                            </p>
                                        ";
                }
                // line 71
                yield "                                        <p class=\"card-text text-muted small\">
                                            ";
                // line 72
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 72)) > 100)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 72), 0, 100) . "..."), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 72), "html", null, true)));
                yield "
                                        </p>
                                        <div class=\"d-flex justify-content-between align-items-center mb-3\">
                                            <span class=\"h5 text-primary mb-0\">";
                // line 75
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 75), "html", null, true);
                yield " TND</span>
                                            <span class=\"badge bg-info\">Stock: ";
                // line 76
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 76), "html", null, true);
                yield "</span>
                                        </div>
                                        <div class=\"d-grid gap-2\">
                                            <form method=\"post\" action=\"";
                // line 79
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_approve", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["product"], "id", [], "any", false, false, false, 79)]), "html", null, true);
                yield "\">
                                                <button type=\"submit\" class=\"btn btn-success w-100\" onclick=\"return confirm('Approuver ce produit ?')\">
                                                    <i class=\"bi bi-check-circle me-2\"></i>Approuver
                                                </button>
                                            </form>
                                            <form method=\"post\" action=\"";
                // line 84
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_reject", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["product"], "id", [], "any", false, false, false, 84)]), "html", null, true);
                yield "\">
                                                <button type=\"submit\" class=\"btn btn-danger w-100\" onclick=\"return confirm('Rejeter ce produit ? Il sera supprimé définitivement.')\">
                                                    <i class=\"bi bi-x-circle me-2\"></i>Rejeter
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 94
            yield "                    </div>
                ";
        }
        // line 96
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
        return "admin/product/approval.html.twig";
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
        return array (  253 => 96,  249 => 94,  233 => 84,  225 => 79,  219 => 76,  215 => 75,  209 => 72,  206 => 71,  198 => 68,  194 => 66,  191 => 65,  185 => 63,  183 => 62,  179 => 61,  176 => 60,  170 => 56,  165 => 54,  158 => 51,  156 => 50,  152 => 48,  148 => 47,  145 => 46,  137 => 40,  135 => 39,  120 => 27,  114 => 24,  108 => 21,  102 => 18,  96 => 15,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Approbation des Produits - Admin{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-check-circle me-3\"></i>Approbation des Produits</h1>
    <p class=\"lead\">Approuver ou rejeter les produits soumis par les vendeurs</p>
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
                <a href=\"{{ path('admin_product_approval') }}\" class=\"btn btn-warning\">
                    <i class=\"bi bi-check-circle me-2\"></i>Approbation produits
                </a>
                <a href=\"{{ path('admin_vendor_list') }}\" class=\"btn btn-outline-info\">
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
                {% if products is empty %}
                    <div class=\"text-center py-5\">
                        <i class=\"bi bi-inbox display-1 text-muted\"></i>
                        <h3 class=\"mt-3\">Aucun produit en attente</h3>
                        <p class=\"text-muted\">Tous les produits ont été approuvés.</p>
                    </div>
                {% else %}
                    <div class=\"row g-4\">
                        {% for product in products %}
                            <div class=\"col-md-6 col-lg-4\">
                                <div class=\"card h-100\">
                                    {% if product.imageFilename %}
                                        <img src=\"{{ asset('uploads/products/' ~ product.imageFilename) }}\" 
                                             class=\"card-img-top\" 
                                             style=\"height: 200px; object-fit: cover;\"
                                             alt=\"{{ product.name }}\">
                                    {% else %}
                                        <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 200px;\">
                                            <i class=\"bi bi-image display-4 text-muted\"></i>
                                        </div>
                                    {% endif %}
                                    <div class=\"card-body\">
                                        <h5 class=\"card-title\">{{ product.name }}</h5>
                                        {% if product.category %}
                                            <span class=\"badge bg-secondary mb-2\">{{ product.category.name }}</span>
                                        {% endif %}
                                        {% if product.seller %}
                                            <p class=\"text-muted small mb-2\">
                                                <i class=\"bi bi-person-circle me-1\"></i>
                                                Vendeur: {{ product.seller.firstname }} {{ product.seller.lastname }}
                                            </p>
                                        {% endif %}
                                        <p class=\"card-text text-muted small\">
                                            {{ product.description|length > 100 ? product.description|slice(0, 100) ~ '...' : product.description }}
                                        </p>
                                        <div class=\"d-flex justify-content-between align-items-center mb-3\">
                                            <span class=\"h5 text-primary mb-0\">{{ product.price }} TND</span>
                                            <span class=\"badge bg-info\">Stock: {{ product.stock }}</span>
                                        </div>
                                        <div class=\"d-grid gap-2\">
                                            <form method=\"post\" action=\"{{ path('admin_product_approve', {id: product.id}) }}\">
                                                <button type=\"submit\" class=\"btn btn-success w-100\" onclick=\"return confirm('Approuver ce produit ?')\">
                                                    <i class=\"bi bi-check-circle me-2\"></i>Approuver
                                                </button>
                                            </form>
                                            <form method=\"post\" action=\"{{ path('admin_product_reject', {id: product.id}) }}\">
                                                <button type=\"submit\" class=\"btn btn-danger w-100\" onclick=\"return confirm('Rejeter ce produit ? Il sera supprimé définitivement.')\">
                                                    <i class=\"bi bi-x-circle me-2\"></i>Rejeter
                                                </button>
                                            </form>
                                        </div>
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

", "admin/product/approval.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\admin\\product\\approval.html.twig");
    }
}
