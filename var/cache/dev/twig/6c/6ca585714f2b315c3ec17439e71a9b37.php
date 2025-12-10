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

/* product/show.html.twig */
class __TwigTemplate_562c53d4bb448cf476368ae6639f7c11 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "product/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 3, $this->source); })()), "name", [], "any", false, false, false, 3), "html", null, true);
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
        yield "<div class=\"row mb-4\">
    <div class=\"col-12\">
        <nav aria-label=\"breadcrumb\">
            <ol class=\"breadcrumb\">
                <li class=\"breadcrumb-item\"><a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\">Accueil</a></li>
                ";
        // line 11
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 11, $this->source); })()), "category", [], "any", false, false, false, 11)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 12
            yield "                    <li class=\"breadcrumb-item\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 12, $this->source); })()), "category", [], "any", false, false, false, 12), "name", [], "any", false, false, false, 12), "html", null, true);
            yield "</li>
                ";
        }
        // line 14
        yield "                <li class=\"breadcrumb-item active\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 14, $this->source); })()), "name", [], "any", false, false, false, 14), "html", null, true);
        yield "</li>
            </ol>
        </nav>
    </div>
</div>

<div class=\"row\">
    <div class=\"col-md-6 mb-4\">
        <div class=\"card\">
            ";
        // line 23
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 23, $this->source); })()), "imageFilename", [], "any", false, false, false, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 24
            yield "                <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 24, $this->source); })()), "imageFilename", [], "any", false, false, false, 24))), "html", null, true);
            yield "\" 
                     class=\"card-img-top\" 
                     alt=\"";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 26, $this->source); })()), "name", [], "any", false, false, false, 26), "html", null, true);
            yield "\"
                     style=\"max-height: 500px; object-fit: cover;\">
            ";
        } else {
            // line 29
            yield "                <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 500px;\">
                    <i class=\"bi bi-image display-1 text-muted\"></i>
                </div>
            ";
        }
        // line 33
        yield "        </div>
    </div>
    <div class=\"col-md-6\">
        <div class=\"card h-100\">
            <div class=\"card-body\">
                ";
        // line 38
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 38, $this->source); })()), "category", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "                    <span class=\"badge bg-primary mb-3\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 39, $this->source); })()), "category", [], "any", false, false, false, 39), "name", [], "any", false, false, false, 39), "html", null, true);
            yield "</span>
                ";
        }
        // line 41
        yield "                <h1 class=\"card-title mb-3\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 41, $this->source); })()), "name", [], "any", false, false, false, 41), "html", null, true);
        yield "</h1>
                
                <div class=\"mb-4\">
                    <span class=\"display-4 text-primary fw-bold\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 44, $this->source); })()), "price", [], "any", false, false, false, 44), "html", null, true);
        yield " TND</span>
                </div>

                <div class=\"mb-4\">
                    <h5>Description</h5>
                    <p class=\"text-muted\">";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 49, $this->source); })()), "description", [], "any", false, false, false, 49), "html", null, true);
        yield "</p>
                </div>

                <div class=\"mb-4\">
                    <h5>Disponibilité</h5>
                    ";
        // line 54
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 54, $this->source); })()), "stock", [], "any", false, false, false, 54) > 0)) {
            // line 55
            yield "                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 55, $this->source); })()), "stock", [], "any", false, false, false, 55) <= 5)) {
                // line 56
                yield "                            <p class=\"text-warning\">
                                <i class=\"bi bi-exclamation-triangle-fill me-2\"></i>
                                Seulement ";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 58, $this->source); })()), "stock", [], "any", false, false, false, 58), "html", null, true);
                yield " disponible(s) !
                            </p>
                        ";
            } else {
                // line 61
                yield "                            <p class=\"text-success\">
                                <i class=\"bi bi-check-circle-fill me-2\"></i>
                                En stock (";
                // line 63
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 63, $this->source); })()), "stock", [], "any", false, false, false, 63), "html", null, true);
                yield " disponible(s))
                            </p>
                        ";
            }
            // line 66
            yield "                    ";
        } else {
            // line 67
            yield "                        <p class=\"text-danger\">
                            <i class=\"bi bi-x-circle-fill me-2\"></i>
                            Rupture de stock
                        </p>
                    ";
        }
        // line 72
        yield "                </div>

                ";
        // line 74
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 74, $this->source); })()), "seller", [], "any", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 75
            yield "                <div class=\"mb-4\">
                    <h5>Vendeur</h5>
                    <p class=\"text-muted\">
                        <i class=\"bi bi-person-circle me-2\"></i>
                        ";
            // line 79
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 79, $this->source); })()), "seller", [], "any", false, false, false, 79), "firstname", [], "any", false, false, false, 79), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 79, $this->source); })()), "seller", [], "any", false, false, false, 79), "lastname", [], "any", false, false, false, 79), "html", null, true);
            yield "
                    </p>
                </div>
                ";
        }
        // line 83
        yield "
                <div class=\"d-grid gap-2\">
                    ";
        // line 85
        if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 85, $this->source); })()), "stock", [], "any", false, false, false, 85) > 0) &&  !$this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 86
            yield "                        <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_add", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 86, $this->source); })()), "id", [], "any", false, false, false, 86)]), "html", null, true);
            yield "\" 
                           class=\"btn btn-success btn-lg\">
                            <i class=\"bi bi-cart-plus me-2\"></i>Ajouter au panier
                        </a>
                    ";
        } elseif (((CoreExtension::getAttribute($this->env, $this->source,         // line 90
(isset($context["product"]) || array_key_exists("product", $context) ? $context["product"] : (function () { throw new RuntimeError('Variable "product" does not exist.', 90, $this->source); })()), "stock", [], "any", false, false, false, 90) > 0) && $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 91
            yield "                        <button class=\"btn btn-secondary btn-lg\" disabled>
                            <i class=\"bi bi-shield-lock me-2\"></i>Les administrateurs ne peuvent pas acheter
                        </button>
                    ";
        } else {
            // line 95
            yield "                        <button class=\"btn btn-secondary btn-lg\" disabled>
                            <i class=\"bi bi-x-circle me-2\"></i>Indisponible
                        </button>
                    ";
        }
        // line 99
        yield "                    <a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\" class=\"btn btn-outline-secondary\">
                        <i class=\"bi bi-arrow-left me-2\"></i>Retour au catalogue
                    </a>
                </div>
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
        return "product/show.html.twig";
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
        return array (  259 => 99,  253 => 95,  247 => 91,  245 => 90,  237 => 86,  235 => 85,  231 => 83,  222 => 79,  216 => 75,  214 => 74,  210 => 72,  203 => 67,  200 => 66,  194 => 63,  190 => 61,  184 => 58,  180 => 56,  177 => 55,  175 => 54,  167 => 49,  159 => 44,  152 => 41,  146 => 39,  144 => 38,  137 => 33,  131 => 29,  125 => 26,  119 => 24,  117 => 23,  104 => 14,  98 => 12,  96 => 11,  92 => 10,  86 => 6,  76 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ product.name }} - SportShop{% endblock %}

{% block body %}
<div class=\"row mb-4\">
    <div class=\"col-12\">
        <nav aria-label=\"breadcrumb\">
            <ol class=\"breadcrumb\">
                <li class=\"breadcrumb-item\"><a href=\"{{ path('home') }}\">Accueil</a></li>
                {% if product.category %}
                    <li class=\"breadcrumb-item\">{{ product.category.name }}</li>
                {% endif %}
                <li class=\"breadcrumb-item active\">{{ product.name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class=\"row\">
    <div class=\"col-md-6 mb-4\">
        <div class=\"card\">
            {% if product.imageFilename %}
                <img src=\"{{ asset('uploads/products/' ~ product.imageFilename) }}\" 
                     class=\"card-img-top\" 
                     alt=\"{{ product.name }}\"
                     style=\"max-height: 500px; object-fit: cover;\">
            {% else %}
                <div class=\"bg-light d-flex align-items-center justify-content-center\" style=\"height: 500px;\">
                    <i class=\"bi bi-image display-1 text-muted\"></i>
                </div>
            {% endif %}
        </div>
    </div>
    <div class=\"col-md-6\">
        <div class=\"card h-100\">
            <div class=\"card-body\">
                {% if product.category %}
                    <span class=\"badge bg-primary mb-3\">{{ product.category.name }}</span>
                {% endif %}
                <h1 class=\"card-title mb-3\">{{ product.name }}</h1>
                
                <div class=\"mb-4\">
                    <span class=\"display-4 text-primary fw-bold\">{{ product.price }} TND</span>
                </div>

                <div class=\"mb-4\">
                    <h5>Description</h5>
                    <p class=\"text-muted\">{{ product.description }}</p>
                </div>

                <div class=\"mb-4\">
                    <h5>Disponibilité</h5>
                    {% if product.stock > 0 %}
                        {% if product.stock <= 5 %}
                            <p class=\"text-warning\">
                                <i class=\"bi bi-exclamation-triangle-fill me-2\"></i>
                                Seulement {{ product.stock }} disponible(s) !
                            </p>
                        {% else %}
                            <p class=\"text-success\">
                                <i class=\"bi bi-check-circle-fill me-2\"></i>
                                En stock ({{ product.stock }} disponible(s))
                            </p>
                        {% endif %}
                    {% else %}
                        <p class=\"text-danger\">
                            <i class=\"bi bi-x-circle-fill me-2\"></i>
                            Rupture de stock
                        </p>
                    {% endif %}
                </div>

                {% if product.seller %}
                <div class=\"mb-4\">
                    <h5>Vendeur</h5>
                    <p class=\"text-muted\">
                        <i class=\"bi bi-person-circle me-2\"></i>
                        {{ product.seller.firstname }} {{ product.seller.lastname }}
                    </p>
                </div>
                {% endif %}

                <div class=\"d-grid gap-2\">
                    {% if product.stock > 0 and not is_granted('ROLE_ADMIN') %}
                        <a href=\"{{ path('cart_add', {id: product.id}) }}\" 
                           class=\"btn btn-success btn-lg\">
                            <i class=\"bi bi-cart-plus me-2\"></i>Ajouter au panier
                        </a>
                    {% elseif product.stock > 0 and is_granted('ROLE_ADMIN') %}
                        <button class=\"btn btn-secondary btn-lg\" disabled>
                            <i class=\"bi bi-shield-lock me-2\"></i>Les administrateurs ne peuvent pas acheter
                        </button>
                    {% else %}
                        <button class=\"btn btn-secondary btn-lg\" disabled>
                            <i class=\"bi bi-x-circle me-2\"></i>Indisponible
                        </button>
                    {% endif %}
                    <a href=\"{{ path('home') }}\" class=\"btn btn-outline-secondary\">
                        <i class=\"bi bi-arrow-left me-2\"></i>Retour au catalogue
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "product/show.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\product\\show.html.twig");
    }
}
