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

/* admin/product/list.html.twig */
class __TwigTemplate_2074791465216cc7f189660382056956 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/product/list.html.twig"));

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

        yield "Administration - Produits";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-gear me-3\"></i>Gestion des Produits</h1>
</div>

";
        // line 10
        if ((($tmp =  !(isset($context["isSeller"]) || array_key_exists("isSeller", $context) ? $context["isSeller"] : (function () { throw new RuntimeError('Variable "isSeller" does not exist.', 10, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "<div class=\"mb-4\">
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
            yield "\" class=\"btn btn-primary\">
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
            yield "\" class=\"btn btn-info\">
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
";
        }
        // line 35
        yield "
<div class=\"d-flex justify-content-between align-items-center mb-4\">
    <div>
        <span class=\"badge bg-primary\">";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 38, $this->source); })())), "html", null, true);
        yield " produit(s)</span>
    </div>
    ";
        // line 40
        if ((($tmp =  !(isset($context["isSeller"]) || array_key_exists("isSeller", $context) ? $context["isSeller"] : (function () { throw new RuntimeError('Variable "isSeller" does not exist.', 40, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 41
            yield "    <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_new");
            yield "\" class=\"btn btn-success\">
        <i class=\"bi bi-plus-circle me-2\"></i>Nouveau produit
    </a>
    ";
        } else {
            // line 45
            yield "    <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_new");
            yield "\" class=\"btn btn-success\">
        <i class=\"bi bi-plus-circle me-2\"></i>Nouveau produit
    </a>
    ";
        }
        // line 49
        yield "</div>

";
        // line 51
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 51, $this->source); })()))) {
            // line 52
            yield "    <div class=\"text-center py-5\">
        <i class=\"bi bi-inbox display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Aucun produit</h3>
        <p class=\"text-muted mb-4\">Commencez par ajouter votre premier produit.</p>
        <a href=\"";
            // line 56
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_new");
            yield "\" class=\"btn btn-primary btn-lg\">
            <i class=\"bi bi-plus-circle me-2\"></i>Ajouter un produit
        </a>
    </div>
";
        } else {
            // line 61
            yield "    <div class=\"card\">
        <div class=\"card-body\">
            <div class=\"table-responsive\">
                <table class=\"table table-hover align-middle\">
                    <thead class=\"table-light\">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ";
            // line 78
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 78, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 79
                yield "                            <tr>
                                <td><strong>#";
                // line 80
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "id", [], "any", false, false, false, 80), "html", null, true);
                yield "</strong></td>
                                <td>
                                    ";
                // line 82
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "imageFilename", [], "any", false, false, false, 82)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 83
                    yield "                                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, $context["product"], "imageFilename", [], "any", false, false, false, 83))), "html", null, true);
                    yield "\" 
                                             alt=\"";
                    // line 84
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 84), "html", null, true);
                    yield "\" 
                                             style=\"width: 50px; height: 50px; object-fit: cover; border-radius: 4px;\">
                                    ";
                } else {
                    // line 87
                    yield "                                        <div class=\"bg-light d-flex align-items-center justify-content-center\" 
                                             style=\"width: 50px; height: 50px; border-radius: 4px;\">
                                            <i class=\"bi bi-image text-muted\"></i>
                                        </div>
                                    ";
                }
                // line 92
                yield "                                </td>
                                <td>
                                    <strong>";
                // line 94
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 94), "html", null, true);
                yield "</strong>
                                    <br>
                                    <small class=\"text-muted\">";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "slug", [], "any", false, false, false, 96), "html", null, true);
                yield "</small>
                                </td>
                                <td>
                                    ";
                // line 99
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 99)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 100
                    yield "                                        <span class=\"badge bg-secondary\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 100), "name", [], "any", false, false, false, 100), "html", null, true);
                    yield "</span>
                                    ";
                } else {
                    // line 102
                    yield "                                        <span class=\"text-muted\">-</span>
                                    ";
                }
                // line 104
                yield "                                </td>
                                <td><strong class=\"text-primary\">";
                // line 105
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 105), "html", null, true);
                yield " TND</strong></td>
                                <td>
                                    ";
                // line 107
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 107) > 10)) {
                    // line 108
                    yield "                                        <span class=\"badge bg-success\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 108), "html", null, true);
                    yield "</span>
                                    ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 109
$context["product"], "stock", [], "any", false, false, false, 109) > 0)) {
                    // line 110
                    yield "                                        <span class=\"badge bg-warning text-dark\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 110), "html", null, true);
                    yield "</span>
                                    ";
                } else {
                    // line 112
                    yield "                                        <span class=\"badge bg-danger\">0</span>
                                    ";
                }
                // line 114
                yield "                                </td>
                                <td>
                                    ";
                // line 116
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "isApproved", [], "any", false, false, false, 116)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 117
                    yield "                                        <span class=\"badge bg-success\">
                                            <i class=\"bi bi-check-circle me-1\"></i>Approuvé
                                        </span>
                                    ";
                } else {
                    // line 121
                    yield "                                        <span class=\"badge bg-warning text-dark\">
                                            <i class=\"bi bi-clock me-1\"></i>En attente
                                        </span>
                                    ";
                }
                // line 125
                yield "                                </td>
                                <td>
                                    <div class=\"btn-group btn-group-sm\">
                                        <a href=\"";
                // line 128
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("product_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["product"], "slug", [], "any", false, false, false, 128)]), "html", null, true);
                yield "\" 
                                           class=\"btn btn-outline-primary\" 
                                           title=\"Voir\">
                                            <i class=\"bi bi-eye\"></i>
                                        </a>
                                        <button class=\"btn btn-outline-warning\" disabled title=\"Modifier\">
                                            <i class=\"bi bi-pencil\"></i>
                                        </button>
                                        <button class=\"btn btn-outline-danger\" disabled title=\"Supprimer\">
                                            <i class=\"bi bi-trash\"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 143
            yield "                    </tbody>
                </table>
            </div>
        </div>
    </div>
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
        return "admin/product/list.html.twig";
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
        return array (  331 => 143,  310 => 128,  305 => 125,  299 => 121,  293 => 117,  291 => 116,  287 => 114,  283 => 112,  277 => 110,  275 => 109,  270 => 108,  268 => 107,  263 => 105,  260 => 104,  256 => 102,  250 => 100,  248 => 99,  242 => 96,  237 => 94,  233 => 92,  226 => 87,  220 => 84,  215 => 83,  213 => 82,  208 => 80,  205 => 79,  201 => 78,  182 => 61,  174 => 56,  168 => 52,  166 => 51,  162 => 49,  154 => 45,  146 => 41,  144 => 40,  139 => 38,  134 => 35,  123 => 27,  117 => 24,  111 => 21,  105 => 18,  99 => 15,  93 => 11,  91 => 10,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Administration - Produits{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-gear me-3\"></i>Gestion des Produits</h1>
</div>

{% if not isSeller %}
<div class=\"mb-4\">
    <div class=\"card\">
        <div class=\"card-body\">
            <div class=\"d-flex flex-wrap gap-2\">
                <a href=\"{{ path('admin_dashboard') }}\" class=\"btn btn-outline-secondary\">
                    <i class=\"bi bi-speedometer2 me-2\"></i>Tableau de bord
                </a>
                <a href=\"{{ path('admin_product_list') }}\" class=\"btn btn-primary\">
                    <i class=\"bi bi-box-seam me-2\"></i>Tous les produits
                </a>
                <a href=\"{{ path('admin_product_approval') }}\" class=\"btn btn-warning\">
                    <i class=\"bi bi-check-circle me-2\"></i>Approbation produits
                </a>
                <a href=\"{{ path('admin_vendor_list') }}\" class=\"btn btn-info\">
                    <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                </a>
                <a href=\"{{ path('admin_order_list') }}\" class=\"btn btn-success\">
                    <i class=\"bi bi-cart-check me-2\"></i>Gestion commandes
                </a>
            </div>
        </div>
    </div>
</div>
{% endif %}

<div class=\"d-flex justify-content-between align-items-center mb-4\">
    <div>
        <span class=\"badge bg-primary\">{{ products|length }} produit(s)</span>
    </div>
    {% if not isSeller %}
    <a href=\"{{ path('admin_product_new') }}\" class=\"btn btn-success\">
        <i class=\"bi bi-plus-circle me-2\"></i>Nouveau produit
    </a>
    {% else %}
    <a href=\"{{ path('admin_product_new') }}\" class=\"btn btn-success\">
        <i class=\"bi bi-plus-circle me-2\"></i>Nouveau produit
    </a>
    {% endif %}
</div>

{% if products is empty %}
    <div class=\"text-center py-5\">
        <i class=\"bi bi-inbox display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Aucun produit</h3>
        <p class=\"text-muted mb-4\">Commencez par ajouter votre premier produit.</p>
        <a href=\"{{ path('admin_product_new') }}\" class=\"btn btn-primary btn-lg\">
            <i class=\"bi bi-plus-circle me-2\"></i>Ajouter un produit
        </a>
    </div>
{% else %}
    <div class=\"card\">
        <div class=\"card-body\">
            <div class=\"table-responsive\">
                <table class=\"table table-hover align-middle\">
                    <thead class=\"table-light\">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for product in products %}
                            <tr>
                                <td><strong>#{{ product.id }}</strong></td>
                                <td>
                                    {% if product.imageFilename %}
                                        <img src=\"{{ asset('uploads/products/' ~ product.imageFilename) }}\" 
                                             alt=\"{{ product.name }}\" 
                                             style=\"width: 50px; height: 50px; object-fit: cover; border-radius: 4px;\">
                                    {% else %}
                                        <div class=\"bg-light d-flex align-items-center justify-content-center\" 
                                             style=\"width: 50px; height: 50px; border-radius: 4px;\">
                                            <i class=\"bi bi-image text-muted\"></i>
                                        </div>
                                    {% endif %}
                                </td>
                                <td>
                                    <strong>{{ product.name }}</strong>
                                    <br>
                                    <small class=\"text-muted\">{{ product.slug }}</small>
                                </td>
                                <td>
                                    {% if product.category %}
                                        <span class=\"badge bg-secondary\">{{ product.category.name }}</span>
                                    {% else %}
                                        <span class=\"text-muted\">-</span>
                                    {% endif %}
                                </td>
                                <td><strong class=\"text-primary\">{{ product.price }} TND</strong></td>
                                <td>
                                    {% if product.stock > 10 %}
                                        <span class=\"badge bg-success\">{{ product.stock }}</span>
                                    {% elseif product.stock > 0 %}
                                        <span class=\"badge bg-warning text-dark\">{{ product.stock }}</span>
                                    {% else %}
                                        <span class=\"badge bg-danger\">0</span>
                                    {% endif %}
                                </td>
                                <td>
                                    {% if product.isApproved %}
                                        <span class=\"badge bg-success\">
                                            <i class=\"bi bi-check-circle me-1\"></i>Approuvé
                                        </span>
                                    {% else %}
                                        <span class=\"badge bg-warning text-dark\">
                                            <i class=\"bi bi-clock me-1\"></i>En attente
                                        </span>
                                    {% endif %}
                                </td>
                                <td>
                                    <div class=\"btn-group btn-group-sm\">
                                        <a href=\"{{ path('product_show', {slug: product.slug}) }}\" 
                                           class=\"btn btn-outline-primary\" 
                                           title=\"Voir\">
                                            <i class=\"bi bi-eye\"></i>
                                        </a>
                                        <button class=\"btn btn-outline-warning\" disabled title=\"Modifier\">
                                            <i class=\"bi bi-pencil\"></i>
                                        </button>
                                        <button class=\"btn btn-outline-danger\" disabled title=\"Supprimer\">
                                            <i class=\"bi bi-trash\"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
{% endif %}
{% endblock %}
", "admin/product/list.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\admin\\product\\list.html.twig");
    }
}
