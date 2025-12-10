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

/* cart/index.html.twig */
class __TwigTemplate_3795f5b1f3f4ec7e14db5f8b5b342c59 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "cart/index.html.twig"));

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

        yield "Mon panier - SportShop";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-cart3 me-3\"></i>Mon Panier</h1>
</div>

";
        // line 10
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 10, $this->source); })()))) {
            // line 11
            yield "    <div class=\"text-center py-5\">
        <i class=\"bi bi-cart-x display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Votre panier est vide</h3>
        <p class=\"text-muted mb-4\">Découvrez nos produits et ajoutez-les à votre panier !</p>
        <a href=\"";
            // line 15
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
            yield "\" class=\"btn btn-primary btn-lg\">
            <i class=\"bi bi-arrow-left me-2\"></i>Continuer mes achats
        </a>
    </div>
";
        } else {
            // line 20
            yield "    <div class=\"row\">
        <div class=\"col-lg-8\">
            <div class=\"card\">
                <div class=\"card-header bg-white\">
                    <h5 class=\"mb-0\"><i class=\"bi bi-list-ul me-2\"></i>Articles dans votre panier</h5>
                </div>
                <div class=\"card-body\">
                    <div class=\"table-responsive\">
                        <table class=\"table align-middle\">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                ";
            // line 39
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 39, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                // line 40
                yield "                                    <tr>
                                        <td>
                                            <div class=\"d-flex align-items-center\">
                                                <div class=\"flex-shrink-0 me-3\">
                                                    ";
                // line 44
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 44), "imageFilename", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 45
                    yield "                                                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 45), "imageFilename", [], "any", false, false, false, 45))), "html", null, true);
                    yield "\" 
                                                             alt=\"";
                    // line 46
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 46), "name", [], "any", false, false, false, 46), "html", null, true);
                    yield "\" 
                                                             style=\"width: 60px; height: 60px; object-fit: cover; border-radius: 8px;\">
                                                    ";
                } else {
                    // line 49
                    yield "                                                        <div class=\"bg-light d-flex align-items-center justify-content-center\" 
                                                             style=\"width: 60px; height: 60px; border-radius: 8px;\">
                                                            <i class=\"bi bi-image text-muted\"></i>
                                                        </div>
                                                    ";
                }
                // line 54
                yield "                                                </div>
                                                <div class=\"flex-grow-1\">
                                                    <h6 class=\"mb-0\">";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 56), "name", [], "any", false, false, false, 56), "html", null, true);
                yield "</h6>
                                                    ";
                // line 57
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 57), "category", [], "any", false, false, false, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 58
                    yield "                                                        <small class=\"text-muted\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 58), "category", [], "any", false, false, false, 58), "name", [], "any", false, false, false, 58), "html", null, true);
                    yield "</small>
                                                    ";
                }
                // line 60
                yield "                                                </div>
                                            </div>
                                        </td>
                                        <td>";
                // line 63
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 63), "price", [], "any", false, false, false, 63), "html", null, true);
                yield " TND</td>
                                        <td>
                                            <span class=\"badge bg-primary\">";
                // line 65
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "quantity", [], "any", false, false, false, 65), "html", null, true);
                yield "</span>
                                        </td>
                                        <td><strong>";
                // line 67
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "subtotal", [], "any", false, false, false, 67), 2, ",", " "), "html", null, true);
                yield " TND</strong></td>
                                        <td>
                                            <a href=\"";
                // line 69
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_remove", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "product", [], "any", false, false, false, 69), "id", [], "any", false, false, false, 69)]), "html", null, true);
                yield "\" 
                                               class=\"btn btn-sm btn-outline-danger\"
                                               onclick=\"return confirm('Êtes-vous sûr de vouloir retirer ce produit ?')\">
                                                <i class=\"bi bi-trash\"></i>
                                            </a>
                                        </td>
                                    </tr>
                                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 77
            yield "                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"col-lg-4\">
            <div class=\"card sticky-top\" style=\"top: 20px;\">
                <div class=\"card-header bg-primary text-white\">
                    <h5 class=\"mb-0\"><i class=\"bi bi-calculator me-2\"></i>Récapitulatif</h5>
                </div>
                <div class=\"card-body\">
                    <div class=\"d-flex justify-content-between mb-3\">
                        <span>Sous-total</span>
                        <strong>";
            // line 91
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 91, $this->source); })()), 2, ",", " "), "html", null, true);
            yield " TND</strong>
                    </div>
                    <hr>
                    <div class=\"d-flex justify-content-between mb-4\">
                        <span class=\"h5 mb-0\">Total</span>
                        <span class=\"h4 text-primary mb-0\">";
            // line 96
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 96, $this->source); })()), 2, ",", " "), "html", null, true);
            yield " TND</span>
                    </div>
                    ";
            // line 98
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 98, $this->source); })()), "user", [], "any", false, false, false, 98)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 99
                yield "                        <a href=\"";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_checkout");
                yield "\" class=\"btn btn-success w-100 btn-lg\">
                            <i class=\"bi bi-check-circle me-2\"></i>Valider la commande
                        </a>
                    ";
            } else {
                // line 103
                yield "                        <div class=\"alert alert-info\">
                            <i class=\"bi bi-info-circle me-2\"></i>
                            <a href=\"";
                // line 105
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
                yield "\" class=\"alert-link\">Connectez-vous</a> pour passer commande
                        </div>
                    ";
            }
            // line 108
            yield "                    <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
            yield "\" class=\"btn btn-outline-secondary w-100 mt-2\">
                        <i class=\"bi bi-arrow-left me-2\"></i>Continuer mes achats
                    </a>
                </div>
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
        return "cart/index.html.twig";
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
        return array (  257 => 108,  251 => 105,  247 => 103,  239 => 99,  237 => 98,  232 => 96,  224 => 91,  208 => 77,  194 => 69,  189 => 67,  184 => 65,  179 => 63,  174 => 60,  168 => 58,  166 => 57,  162 => 56,  158 => 54,  151 => 49,  145 => 46,  140 => 45,  138 => 44,  132 => 40,  128 => 39,  107 => 20,  99 => 15,  93 => 11,  91 => 10,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mon panier - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-cart3 me-3\"></i>Mon Panier</h1>
</div>

{% if items is empty %}
    <div class=\"text-center py-5\">
        <i class=\"bi bi-cart-x display-1 text-muted\"></i>
        <h3 class=\"mt-3\">Votre panier est vide</h3>
        <p class=\"text-muted mb-4\">Découvrez nos produits et ajoutez-les à votre panier !</p>
        <a href=\"{{ path('home') }}\" class=\"btn btn-primary btn-lg\">
            <i class=\"bi bi-arrow-left me-2\"></i>Continuer mes achats
        </a>
    </div>
{% else %}
    <div class=\"row\">
        <div class=\"col-lg-8\">
            <div class=\"card\">
                <div class=\"card-header bg-white\">
                    <h5 class=\"mb-0\"><i class=\"bi bi-list-ul me-2\"></i>Articles dans votre panier</h5>
                </div>
                <div class=\"card-body\">
                    <div class=\"table-responsive\">
                        <table class=\"table align-middle\">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                {% for row in items %}
                                    <tr>
                                        <td>
                                            <div class=\"d-flex align-items-center\">
                                                <div class=\"flex-shrink-0 me-3\">
                                                    {% if row.product.imageFilename %}
                                                        <img src=\"{{ asset('uploads/products/' ~ row.product.imageFilename) }}\" 
                                                             alt=\"{{ row.product.name }}\" 
                                                             style=\"width: 60px; height: 60px; object-fit: cover; border-radius: 8px;\">
                                                    {% else %}
                                                        <div class=\"bg-light d-flex align-items-center justify-content-center\" 
                                                             style=\"width: 60px; height: 60px; border-radius: 8px;\">
                                                            <i class=\"bi bi-image text-muted\"></i>
                                                        </div>
                                                    {% endif %}
                                                </div>
                                                <div class=\"flex-grow-1\">
                                                    <h6 class=\"mb-0\">{{ row.product.name }}</h6>
                                                    {% if row.product.category %}
                                                        <small class=\"text-muted\">{{ row.product.category.name }}</small>
                                                    {% endif %}
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ row.product.price }} TND</td>
                                        <td>
                                            <span class=\"badge bg-primary\">{{ row.quantity }}</span>
                                        </td>
                                        <td><strong>{{ row.subtotal|number_format(2, ',', ' ') }} TND</strong></td>
                                        <td>
                                            <a href=\"{{ path('cart_remove', {id: row.product.id}) }}\" 
                                               class=\"btn btn-sm btn-outline-danger\"
                                               onclick=\"return confirm('Êtes-vous sûr de vouloir retirer ce produit ?')\">
                                                <i class=\"bi bi-trash\"></i>
                                            </a>
                                        </td>
                                    </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"col-lg-4\">
            <div class=\"card sticky-top\" style=\"top: 20px;\">
                <div class=\"card-header bg-primary text-white\">
                    <h5 class=\"mb-0\"><i class=\"bi bi-calculator me-2\"></i>Récapitulatif</h5>
                </div>
                <div class=\"card-body\">
                    <div class=\"d-flex justify-content-between mb-3\">
                        <span>Sous-total</span>
                        <strong>{{ total|number_format(2, ',', ' ') }} TND</strong>
                    </div>
                    <hr>
                    <div class=\"d-flex justify-content-between mb-4\">
                        <span class=\"h5 mb-0\">Total</span>
                        <span class=\"h4 text-primary mb-0\">{{ total|number_format(2, ',', ' ') }} TND</span>
                    </div>
                    {% if app.user %}
                        <a href=\"{{ path('cart_checkout') }}\" class=\"btn btn-success w-100 btn-lg\">
                            <i class=\"bi bi-check-circle me-2\"></i>Valider la commande
                        </a>
                    {% else %}
                        <div class=\"alert alert-info\">
                            <i class=\"bi bi-info-circle me-2\"></i>
                            <a href=\"{{ path('app_login') }}\" class=\"alert-link\">Connectez-vous</a> pour passer commande
                        </div>
                    {% endif %}
                    <a href=\"{{ path('home') }}\" class=\"btn btn-outline-secondary w-100 mt-2\">
                        <i class=\"bi bi-arrow-left me-2\"></i>Continuer mes achats
                    </a>
                </div>
            </div>
        </div>
    </div>
{% endif %}
{% endblock %}
", "cart/index.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\cart\\index.html.twig");
    }
}
