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

/* product/index.html.twig */
class __TwigTemplate_a923b37b69eff6b56307081b0b85d9c1 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "product/index.html.twig"));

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

        if (array_key_exists("currentCategory", $context)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["currentCategory"]) || array_key_exists("currentCategory", $context) ? $context["currentCategory"] : (function () { throw new RuntimeError('Variable "currentCategory" does not exist.', 3, $this->source); })()), "name", [], "any", false, false, false, 3), "html", null, true);
            yield " - ";
        }
        yield "Catalogue - SportShop";
        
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
    <h1 class=\"display-4 mb-3\">
        <i class=\"bi bi-grid-3x3-gap me-3\"></i>
        ";
        // line 9
        if (array_key_exists("currentCategory", $context)) {
            // line 10
            yield "            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["currentCategory"]) || array_key_exists("currentCategory", $context) ? $context["currentCategory"] : (function () { throw new RuntimeError('Variable "currentCategory" does not exist.', 10, $this->source); })()), "name", [], "any", false, false, false, 10), "html", null, true);
            yield "
        ";
        } else {
            // line 12
            yield "            Notre Catalogue
        ";
        }
        // line 14
        yield "    </h1>
    <p class=\"lead\">Découvrez notre sélection d'équipements et vêtements sportifs de qualité</p>
    ";
        // line 16
        if (array_key_exists("currentCategory", $context)) {
            // line 17
            yield "        <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
            yield "\" class=\"btn btn-light mt-2\">
            <i class=\"bi bi-arrow-left me-2\"></i>Voir toutes les catégories
        </a>
    ";
        }
        // line 21
        yield "</div>

";
        // line 23
        if (((array_key_exists("categories", $context) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 23, $this->source); })())) > 0)) &&  !array_key_exists("currentCategory", $context))) {
            // line 24
            yield "<div class=\"mb-4\">
    <div class=\"d-flex flex-wrap gap-2 justify-content-center\">
        ";
            // line 26
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 26, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                // line 27
                yield "            <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("category_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "slug", [], "any", false, false, false, 27)]), "html", null, true);
                yield "\" class=\"btn btn-outline-primary\">
                <i class=\"bi bi-tag me-1\"></i>";
                // line 28
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 28), "html", null, true);
                yield "
            </a>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 31
            yield "    </div>
</div>
";
        }
        // line 34
        yield "
";
        // line 35
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 35, $this->source); })()))) {
            // line 36
            yield "    <div class=\"text-center py-5\">
        <i class=\"bi bi-inbox display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Aucun produit disponible</h3>
        <p class=\"text-muted\">Revenez bientôt pour découvrir nos nouveaux produits !</p>
    </div>
";
        } else {
            // line 42
            yield "    <div class=\"row g-4\">
        ";
            // line 43
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["products"]) || array_key_exists("products", $context) ? $context["products"] : (function () { throw new RuntimeError('Variable "products" does not exist.', 43, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 44
                yield "            <div class=\"col-md-6 col-lg-4 col-xl-3\">
                <div class=\"card h-100\">
                    ";
                // line 46
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "imageFilename", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 47
                    yield "                        <div class=\"position-relative\" style=\"height: 250px; overflow: hidden;\">
                            <img src=\"";
                    // line 48
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, $context["product"], "imageFilename", [], "any", false, false, false, 48))), "html", null, true);
                    yield "\" 
                                 class=\"card-img-top h-100 w-100\" 
                                 style=\"object-fit: cover;\"
                                 alt=\"";
                    // line 51
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 51), "html", null, true);
                    yield "\">
                            ";
                    // line 52
                    if (((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 52) <= 5) && (CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 52) > 0))) {
                        // line 53
                        yield "                                <span class=\"badge bg-warning position-absolute top-0 end-0 m-2\">
                                    <i class=\"bi bi-exclamation-triangle me-1\"></i>Stock faible
                                </span>
                            ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 56
$context["product"], "stock", [], "any", false, false, false, 56) == 0)) {
                        // line 57
                        yield "                                <span class=\"badge bg-danger position-absolute top-0 end-0 m-2\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Rupture de stock
                                </span>
                            ";
                    }
                    // line 61
                    yield "                        </div>
                    ";
                } else {
                    // line 63
                    yield "                        <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 250px;\">
                            <i class=\"bi bi-image display-4 text-muted\"></i>
                        </div>
                    ";
                }
                // line 67
                yield "                    <div class=\"card-body d-flex flex-column\">
                        <h5 class=\"card-title\">";
                // line 68
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 68), "html", null, true);
                yield "</h5>
                        ";
                // line 69
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 69)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 70
                    yield "                            <span class=\"badge bg-secondary mb-2\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 70), "name", [], "any", false, false, false, 70), "html", null, true);
                    yield "</span>
                        ";
                }
                // line 72
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "seller", [], "any", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 73
                    yield "                            <small class=\"text-muted mb-2\">
                                <i class=\"bi bi-person-circle me-1\"></i>Vendeur: ";
                    // line 74
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "seller", [], "any", false, false, false, 74), "firstname", [], "any", false, false, false, 74), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "seller", [], "any", false, false, false, 74), "lastname", [], "any", false, false, false, 74), "html", null, true);
                    yield "
                            </small>
                        ";
                }
                // line 77
                yield "                        <p class=\"card-text text-muted small flex-grow-1\">
                            ";
                // line 78
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 78)) > 100)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 78), 0, 100) . "..."), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 78), "html", null, true)));
                yield "
                        </p>
                        <div class=\"d-flex justify-content-between align-items-center mt-auto\">
                            <span class=\"h4 text-primary mb-0\">";
                // line 81
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 81), "html", null, true);
                yield " TND</span>
                            ";
                // line 82
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 82) > 0)) {
                    // line 83
                    yield "                                <span class=\"text-success small\">
                                    <i class=\"bi bi-check-circle me-1\"></i>En stock
                                </span>
                            ";
                } else {
                    // line 87
                    yield "                                <span class=\"text-danger small\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Indisponible
                                </span>
                            ";
                }
                // line 91
                yield "                        </div>
                        <div class=\"d-grid gap-2 mt-3\">
                            <a href=\"";
                // line 93
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("product_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["product"], "slug", [], "any", false, false, false, 93)]), "html", null, true);
                yield "\" 
                               class=\"btn btn-outline-primary\">
                                <i class=\"bi bi-eye me-2\"></i>Voir les détails
                            </a>
                            ";
                // line 97
                if (((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stock", [], "any", false, false, false, 97) > 0) &&  !$this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
                    // line 98
                    yield "                                <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_add", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["product"], "id", [], "any", false, false, false, 98)]), "html", null, true);
                    yield "\" 
                                   class=\"btn btn-success\">
                                    <i class=\"bi bi-cart-plus me-2\"></i>Ajouter au panier
                                </a>
                            ";
                } elseif (((CoreExtension::getAttribute($this->env, $this->source,                 // line 102
$context["product"], "stock", [], "any", false, false, false, 102) > 0) && $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
                    // line 103
                    yield "                                <button class=\"btn btn-secondary\" disabled>
                                    <i class=\"bi bi-shield-lock me-2\"></i>Admin ne peut pas acheter
                                </button>
                            ";
                } else {
                    // line 107
                    yield "                                <button class=\"btn btn-secondary\" disabled>
                                    <i class=\"bi bi-x-circle me-2\"></i>Indisponible
                                </button>
                            ";
                }
                // line 111
                yield "                        </div>
                    </div>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 116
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
        return "product/index.html.twig";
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
        return array (  318 => 116,  308 => 111,  302 => 107,  296 => 103,  294 => 102,  286 => 98,  284 => 97,  277 => 93,  273 => 91,  267 => 87,  261 => 83,  259 => 82,  255 => 81,  249 => 78,  246 => 77,  238 => 74,  235 => 73,  232 => 72,  226 => 70,  224 => 69,  220 => 68,  217 => 67,  211 => 63,  207 => 61,  201 => 57,  199 => 56,  194 => 53,  192 => 52,  188 => 51,  182 => 48,  179 => 47,  177 => 46,  173 => 44,  169 => 43,  166 => 42,  158 => 36,  156 => 35,  153 => 34,  148 => 31,  139 => 28,  134 => 27,  130 => 26,  126 => 24,  124 => 23,  120 => 21,  112 => 17,  110 => 16,  106 => 14,  102 => 12,  96 => 10,  94 => 9,  89 => 6,  79 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{% if currentCategory is defined %}{{ currentCategory.name }} - {% endif %}Catalogue - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-4 mb-3\">
        <i class=\"bi bi-grid-3x3-gap me-3\"></i>
        {% if currentCategory is defined %}
            {{ currentCategory.name }}
        {% else %}
            Notre Catalogue
        {% endif %}
    </h1>
    <p class=\"lead\">Découvrez notre sélection d'équipements et vêtements sportifs de qualité</p>
    {% if currentCategory is defined %}
        <a href=\"{{ path('home') }}\" class=\"btn btn-light mt-2\">
            <i class=\"bi bi-arrow-left me-2\"></i>Voir toutes les catégories
        </a>
    {% endif %}
</div>

{% if categories is defined and categories|length > 0 and currentCategory is not defined %}
<div class=\"mb-4\">
    <div class=\"d-flex flex-wrap gap-2 justify-content-center\">
        {% for category in categories %}
            <a href=\"{{ path('category_show', {slug: category.slug}) }}\" class=\"btn btn-outline-primary\">
                <i class=\"bi bi-tag me-1\"></i>{{ category.name }}
            </a>
        {% endfor %}
    </div>
</div>
{% endif %}

{% if products is empty %}
    <div class=\"text-center py-5\">
        <i class=\"bi bi-inbox display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Aucun produit disponible</h3>
        <p class=\"text-muted\">Revenez bientôt pour découvrir nos nouveaux produits !</p>
    </div>
{% else %}
    <div class=\"row g-4\">
        {% for product in products %}
            <div class=\"col-md-6 col-lg-4 col-xl-3\">
                <div class=\"card h-100\">
                    {% if product.imageFilename %}
                        <div class=\"position-relative\" style=\"height: 250px; overflow: hidden;\">
                            <img src=\"{{ asset('uploads/products/' ~ product.imageFilename) }}\" 
                                 class=\"card-img-top h-100 w-100\" 
                                 style=\"object-fit: cover;\"
                                 alt=\"{{ product.name }}\">
                            {% if product.stock <= 5 and product.stock > 0 %}
                                <span class=\"badge bg-warning position-absolute top-0 end-0 m-2\">
                                    <i class=\"bi bi-exclamation-triangle me-1\"></i>Stock faible
                                </span>
                            {% elseif product.stock == 0 %}
                                <span class=\"badge bg-danger position-absolute top-0 end-0 m-2\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Rupture de stock
                                </span>
                            {% endif %}
                        </div>
                    {% else %}
                        <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 250px;\">
                            <i class=\"bi bi-image display-4 text-muted\"></i>
                        </div>
                    {% endif %}
                    <div class=\"card-body d-flex flex-column\">
                        <h5 class=\"card-title\">{{ product.name }}</h5>
                        {% if product.category %}
                            <span class=\"badge bg-secondary mb-2\">{{ product.category.name }}</span>
                        {% endif %}
                        {% if product.seller %}
                            <small class=\"text-muted mb-2\">
                                <i class=\"bi bi-person-circle me-1\"></i>Vendeur: {{ product.seller.firstname }} {{ product.seller.lastname }}
                            </small>
                        {% endif %}
                        <p class=\"card-text text-muted small flex-grow-1\">
                            {{ product.description|length > 100 ? product.description|slice(0, 100) ~ '...' : product.description }}
                        </p>
                        <div class=\"d-flex justify-content-between align-items-center mt-auto\">
                            <span class=\"h4 text-primary mb-0\">{{ product.price }} TND</span>
                            {% if product.stock > 0 %}
                                <span class=\"text-success small\">
                                    <i class=\"bi bi-check-circle me-1\"></i>En stock
                                </span>
                            {% else %}
                                <span class=\"text-danger small\">
                                    <i class=\"bi bi-x-circle me-1\"></i>Indisponible
                                </span>
                            {% endif %}
                        </div>
                        <div class=\"d-grid gap-2 mt-3\">
                            <a href=\"{{ path('product_show', {slug: product.slug}) }}\" 
                               class=\"btn btn-outline-primary\">
                                <i class=\"bi bi-eye me-2\"></i>Voir les détails
                            </a>
                            {% if product.stock > 0 and not is_granted('ROLE_ADMIN') %}
                                <a href=\"{{ path('cart_add', {id: product.id}) }}\" 
                                   class=\"btn btn-success\">
                                    <i class=\"bi bi-cart-plus me-2\"></i>Ajouter au panier
                                </a>
                            {% elseif product.stock > 0 and is_granted('ROLE_ADMIN') %}
                                <button class=\"btn btn-secondary\" disabled>
                                    <i class=\"bi bi-shield-lock me-2\"></i>Admin ne peut pas acheter
                                </button>
                            {% else %}
                                <button class=\"btn btn-secondary\" disabled>
                                    <i class=\"bi bi-x-circle me-2\"></i>Indisponible
                                </button>
                            {% endif %}
                        </div>
                    </div>
                </div>
            </div>
        {% endfor %}
    </div>
{% endif %}
{% endblock %}
", "product/index.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\product\\index.html.twig");
    }
}
