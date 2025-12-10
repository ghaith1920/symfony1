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

/* admin/dashboard.html.twig */
class __TwigTemplate_828403ddc60fd4106de965d51632b8ec extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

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

        yield "Tableau de bord - Administration";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-speedometer2 me-3\"></i>Tableau de bord</h1>
    <p class=\"lead\">Vue d'ensemble de votre plateforme</p>
</div>

<div class=\"row g-4 mb-4\">
    <div class=\"col-md-3\">
        <div class=\"card border-primary\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-primary bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-box-seam text-primary fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalProducts"]) || array_key_exists("totalProducts", $context) ? $context["totalProducts"] : (function () { throw new RuntimeError('Variable "totalProducts" does not exist.', 20, $this->source); })()), "html", null, true);
        yield "</h3>
                        <small class=\"text-muted\">Produits totaux</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-3\">
        <div class=\"card border-warning\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-warning bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-check-circle text-warning fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingProducts"]) || array_key_exists("pendingProducts", $context) ? $context["pendingProducts"] : (function () { throw new RuntimeError('Variable "pendingProducts" does not exist.', 36, $this->source); })()), "html", null, true);
        yield "</h3>
                        <small class=\"text-muted\">Produits en attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-3\">
        <div class=\"card border-info\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-info bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-people text-info fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingVendors"]) || array_key_exists("pendingVendors", $context) ? $context["pendingVendors"] : (function () { throw new RuntimeError('Variable "pendingVendors" does not exist.', 52, $this->source); })()), "html", null, true);
        yield "</h3>
                        <small class=\"text-muted\">Vendeurs en attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-3\">
        <div class=\"card border-success\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-success bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-cart-check text-success fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingOrders"]) || array_key_exists("pendingOrders", $context) ? $context["pendingOrders"] : (function () { throw new RuntimeError('Variable "pendingOrders" does not exist.', 68, $this->source); })()), "html", null, true);
        yield "</h3>
                        <small class=\"text-muted\">Commandes en attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class=\"row g-4\">
    <div class=\"col-md-6\">
        <div class=\"card\">
            <div class=\"card-header bg-primary text-white\">
                <h5 class=\"mb-0\"><i class=\"bi bi-lightning-charge me-2\"></i>Actions rapides</h5>
            </div>
            <div class=\"card-body\">
                <div class=\"d-grid gap-2\">
                    <a href=\"";
        // line 85
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
        yield "\" class=\"btn btn-outline-primary\">
                        <i class=\"bi bi-box-seam me-2\"></i>Gérer les produits
                    </a>
                    <a href=\"";
        // line 88
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_approval");
        yield "\" class=\"btn btn-outline-warning\">
                        <i class=\"bi bi-check-circle me-2\"></i>
                        Approuver les produits
                        ";
        // line 91
        if (((isset($context["pendingProducts"]) || array_key_exists("pendingProducts", $context) ? $context["pendingProducts"] : (function () { throw new RuntimeError('Variable "pendingProducts" does not exist.', 91, $this->source); })()) > 0)) {
            // line 92
            yield "                            <span class=\"badge bg-warning text-dark ms-2\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingProducts"]) || array_key_exists("pendingProducts", $context) ? $context["pendingProducts"] : (function () { throw new RuntimeError('Variable "pendingProducts" does not exist.', 92, $this->source); })()), "html", null, true);
            yield "</span>
                        ";
        }
        // line 94
        yield "                    </a>
                    <a href=\"";
        // line 95
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_vendor_list");
        yield "\" class=\"btn btn-outline-info\">
                        <i class=\"bi bi-people me-2\"></i>
                        Gérer les vendeurs
                        ";
        // line 98
        if (((isset($context["pendingVendors"]) || array_key_exists("pendingVendors", $context) ? $context["pendingVendors"] : (function () { throw new RuntimeError('Variable "pendingVendors" does not exist.', 98, $this->source); })()) > 0)) {
            // line 99
            yield "                            <span class=\"badge bg-info text-white ms-2\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingVendors"]) || array_key_exists("pendingVendors", $context) ? $context["pendingVendors"] : (function () { throw new RuntimeError('Variable "pendingVendors" does not exist.', 99, $this->source); })()), "html", null, true);
            yield "</span>
                        ";
        }
        // line 101
        yield "                    </a>
                    <a href=\"";
        // line 102
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_order_list");
        yield "\" class=\"btn btn-outline-success\">
                        <i class=\"bi bi-cart-check me-2\"></i>
                        Gérer les commandes
                        ";
        // line 105
        if (((isset($context["pendingOrders"]) || array_key_exists("pendingOrders", $context) ? $context["pendingOrders"] : (function () { throw new RuntimeError('Variable "pendingOrders" does not exist.', 105, $this->source); })()) > 0)) {
            // line 106
            yield "                            <span class=\"badge bg-success ms-2\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingOrders"]) || array_key_exists("pendingOrders", $context) ? $context["pendingOrders"] : (function () { throw new RuntimeError('Variable "pendingOrders" does not exist.', 106, $this->source); })()), "html", null, true);
            yield "</span>
                        ";
        }
        // line 108
        yield "                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-6\">
        <div class=\"card\">
            <div class=\"card-header bg-info text-white\">
                <h5 class=\"mb-0\"><i class=\"bi bi-info-circle me-2\"></i>Informations</h5>
            </div>
            <div class=\"card-body\">
                <ul class=\"list-unstyled\">
                    <li class=\"mb-3\">
                        <i class=\"bi bi-check-circle text-success me-2\"></i>
                        <strong>Produits approuvés:</strong> ";
        // line 123
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((isset($context["totalProducts"]) || array_key_exists("totalProducts", $context) ? $context["totalProducts"] : (function () { throw new RuntimeError('Variable "totalProducts" does not exist.', 123, $this->source); })()) - (isset($context["pendingProducts"]) || array_key_exists("pendingProducts", $context) ? $context["pendingProducts"] : (function () { throw new RuntimeError('Variable "pendingProducts" does not exist.', 123, $this->source); })())), "html", null, true);
        yield "
                    </li>
                    <li class=\"mb-3\">
                        <i class=\"bi bi-clock text-warning me-2\"></i>
                        <strong>Produits en attente:</strong> ";
        // line 127
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingProducts"]) || array_key_exists("pendingProducts", $context) ? $context["pendingProducts"] : (function () { throw new RuntimeError('Variable "pendingProducts" does not exist.', 127, $this->source); })()), "html", null, true);
        yield "
                    </li>
                    <li class=\"mb-3\">
                        <i class=\"bi bi-people text-info me-2\"></i>
                        <strong>Vendeurs en attente:</strong> ";
        // line 131
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pendingVendors"]) || array_key_exists("pendingVendors", $context) ? $context["pendingVendors"] : (function () { throw new RuntimeError('Variable "pendingVendors" does not exist.', 131, $this->source); })()), "html", null, true);
        yield "
                    </li>
                    <li class=\"mb-3\">
                        <i class=\"bi bi-cart text-success me-2\"></i>
                        <strong>Commandes totales:</strong> ";
        // line 135
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalOrders"]) || array_key_exists("totalOrders", $context) ? $context["totalOrders"] : (function () { throw new RuntimeError('Variable "totalOrders" does not exist.', 135, $this->source); })()), "html", null, true);
        yield "
                    </li>
                </ul>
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
        return "admin/dashboard.html.twig";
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
        return array (  270 => 135,  263 => 131,  256 => 127,  249 => 123,  232 => 108,  226 => 106,  224 => 105,  218 => 102,  215 => 101,  209 => 99,  207 => 98,  201 => 95,  198 => 94,  192 => 92,  190 => 91,  184 => 88,  178 => 85,  158 => 68,  139 => 52,  120 => 36,  101 => 20,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Tableau de bord - Administration{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-speedometer2 me-3\"></i>Tableau de bord</h1>
    <p class=\"lead\">Vue d'ensemble de votre plateforme</p>
</div>

<div class=\"row g-4 mb-4\">
    <div class=\"col-md-3\">
        <div class=\"card border-primary\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-primary bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-box-seam text-primary fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">{{ totalProducts }}</h3>
                        <small class=\"text-muted\">Produits totaux</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-3\">
        <div class=\"card border-warning\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-warning bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-check-circle text-warning fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">{{ pendingProducts }}</h3>
                        <small class=\"text-muted\">Produits en attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-3\">
        <div class=\"card border-info\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-info bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-people text-info fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">{{ pendingVendors }}</h3>
                        <small class=\"text-muted\">Vendeurs en attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-3\">
        <div class=\"card border-success\">
            <div class=\"card-body\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"bg-success bg-opacity-10 rounded p-3 me-3\">
                        <i class=\"bi bi-cart-check text-success fs-2\"></i>
                    </div>
                    <div>
                        <h3 class=\"mb-0\">{{ pendingOrders }}</h3>
                        <small class=\"text-muted\">Commandes en attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class=\"row g-4\">
    <div class=\"col-md-6\">
        <div class=\"card\">
            <div class=\"card-header bg-primary text-white\">
                <h5 class=\"mb-0\"><i class=\"bi bi-lightning-charge me-2\"></i>Actions rapides</h5>
            </div>
            <div class=\"card-body\">
                <div class=\"d-grid gap-2\">
                    <a href=\"{{ path('admin_product_list') }}\" class=\"btn btn-outline-primary\">
                        <i class=\"bi bi-box-seam me-2\"></i>Gérer les produits
                    </a>
                    <a href=\"{{ path('admin_product_approval') }}\" class=\"btn btn-outline-warning\">
                        <i class=\"bi bi-check-circle me-2\"></i>
                        Approuver les produits
                        {% if pendingProducts > 0 %}
                            <span class=\"badge bg-warning text-dark ms-2\">{{ pendingProducts }}</span>
                        {% endif %}
                    </a>
                    <a href=\"{{ path('admin_vendor_list') }}\" class=\"btn btn-outline-info\">
                        <i class=\"bi bi-people me-2\"></i>
                        Gérer les vendeurs
                        {% if pendingVendors > 0 %}
                            <span class=\"badge bg-info text-white ms-2\">{{ pendingVendors }}</span>
                        {% endif %}
                    </a>
                    <a href=\"{{ path('admin_order_list') }}\" class=\"btn btn-outline-success\">
                        <i class=\"bi bi-cart-check me-2\"></i>
                        Gérer les commandes
                        {% if pendingOrders > 0 %}
                            <span class=\"badge bg-success ms-2\">{{ pendingOrders }}</span>
                        {% endif %}
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class=\"col-md-6\">
        <div class=\"card\">
            <div class=\"card-header bg-info text-white\">
                <h5 class=\"mb-0\"><i class=\"bi bi-info-circle me-2\"></i>Informations</h5>
            </div>
            <div class=\"card-body\">
                <ul class=\"list-unstyled\">
                    <li class=\"mb-3\">
                        <i class=\"bi bi-check-circle text-success me-2\"></i>
                        <strong>Produits approuvés:</strong> {{ totalProducts - pendingProducts }}
                    </li>
                    <li class=\"mb-3\">
                        <i class=\"bi bi-clock text-warning me-2\"></i>
                        <strong>Produits en attente:</strong> {{ pendingProducts }}
                    </li>
                    <li class=\"mb-3\">
                        <i class=\"bi bi-people text-info me-2\"></i>
                        <strong>Vendeurs en attente:</strong> {{ pendingVendors }}
                    </li>
                    <li class=\"mb-3\">
                        <i class=\"bi bi-cart text-success me-2\"></i>
                        <strong>Commandes totales:</strong> {{ totalOrders }}
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
{% endblock %}

", "admin/dashboard.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\admin\\dashboard.html.twig");
    }
}
