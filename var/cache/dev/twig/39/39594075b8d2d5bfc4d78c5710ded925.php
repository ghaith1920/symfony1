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

/* account/index.html.twig */
class __TwigTemplate_eec7c370be6c2c675f6dd34f772f5d6a extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/index.html.twig"));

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

        yield "Mon compte - SportShop";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-person-circle me-3\"></i>Mon Compte</h1>
    <p class=\"lead\">Bienvenue, ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "user", [], "any", false, false, false, 8), "firstname", [], "any", false, false, false, 8), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "user", [], "any", false, false, false, 8), "lastname", [], "any", false, false, false, 8), "html", null, true);
        yield " !</p>
</div>

<div class=\"row g-4\">
    <div class=\"col-md-4\">
        <div class=\"card\">
            <div class=\"card-body text-center\">
                <div class=\"mb-3\">
                    <i class=\"bi bi-person-circle display-1 text-primary\"></i>
                </div>
                <h5>";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 18, $this->source); })()), "user", [], "any", false, false, false, 18), "firstname", [], "any", false, false, false, 18), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 18, $this->source); })()), "user", [], "any", false, false, false, 18), "lastname", [], "any", false, false, false, 18), "html", null, true);
        yield "</h5>
                <p class=\"text-muted\">";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 19, $this->source); })()), "user", [], "any", false, false, false, 19), "email", [], "any", false, false, false, 19), "html", null, true);
        yield "</p>
                ";
        // line 20
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 20, $this->source); })()), "user", [], "any", false, false, false, 20), "address", [], "any", false, false, false, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "                    <p class=\"text-muted small\">
                        <i class=\"bi bi-geo-alt me-1\"></i>
                        ";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 23, $this->source); })()), "user", [], "any", false, false, false, 23), "address", [], "any", false, false, false, 23), "html", null, true);
            yield ", ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 23, $this->source); })()), "user", [], "any", false, false, false, 23), "postalCode", [], "any", false, false, false, 23), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 23, $this->source); })()), "user", [], "any", false, false, false, 23), "city", [], "any", false, false, false, 23), "html", null, true);
            yield "
                    </p>
                ";
        }
        // line 26
        yield "            </div>
        </div>
    </div>
    
    <div class=\"col-md-8\">
        <div class=\"row g-4\">
            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-primary bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-box-seam text-primary fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mes Commandes</h5>
                                <small class=\"text-muted\">Suivez vos commandes</small>
                            </div>
                        </div>
                        <a href=\"";
        // line 44
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_orders");
        yield "\" class=\"btn btn-outline-primary w-100\">
                            <i class=\"bi bi-arrow-right me-2\"></i>Voir mes commandes
                        </a>
                    </div>
                </div>
            </div>
            
            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-info bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-chat-dots text-info fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mes Messages</h5>
                                <small class=\"text-muted\">Communiquez avec les autres</small>
                            </div>
                        </div>
                        <a href=\"";
        // line 63
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages");
        yield "\" class=\"btn btn-outline-info w-100\">
                            <i class=\"bi bi-arrow-right me-2\"></i>Voir mes messages
                        </a>
                    </div>
                </div>
            </div>

            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-warning bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-bell text-warning fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mes Notifications</h5>
                                <small class=\"text-muted\">Restez informé</small>
                            </div>
                        </div>
                        <a href=\"";
        // line 82
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_notifications");
        yield "\" class=\"btn btn-outline-warning w-100\">
                            <i class=\"bi bi-arrow-right me-2\"></i>Voir mes notifications
                        </a>
                    </div>
                </div>
            </div>
            
            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-success bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-person-gear text-success fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mon Profil</h5>
                                <small class=\"text-muted\">Gérez vos informations</small>
                            </div>
                        </div>
                        <button class=\"btn btn-outline-success w-100\" disabled>
                            <i class=\"bi bi-arrow-right me-2\"></i>Modifier mon profil
                        </button>
                    </div>
                </div>
            </div>

            ";
        // line 108
        if ((!CoreExtension::inFilter("ROLE_SELLER", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 108, $this->source); })()), "user", [], "any", false, false, false, 108), "roles", [], "any", false, false, false, 108)) && !CoreExtension::inFilter("ROLE_ADMIN", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 108, $this->source); })()), "user", [], "any", false, false, false, 108), "roles", [], "any", false, false, false, 108)))) {
            // line 109
            yield "            <div class=\"col-md-6\">
                <div class=\"card h-100 border-primary\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-primary bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-shop text-primary fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Devenir Vendeur</h5>
                                <small class=\"text-muted\">Vendez vos produits sur SportShop</small>
                            </div>
                        </div>
                        <form method=\"post\" action=\"";
            // line 121
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_become_seller");
            yield "\">
                            <button type=\"submit\" class=\"btn btn-primary w-100\" onclick=\"return confirm('Êtes-vous sûr de vouloir devenir vendeur ? Vous pourrez créer et gérer vos produits.')\">
                                <i class=\"bi bi-shop me-2\"></i>Devenir vendeur
                            </button>
                        </form>
                        <small class=\"text-muted d-block mt-2\">
                            <i class=\"bi bi-info-circle me-1\"></i>
                            En tant que vendeur, vous pourrez créer et gérer vos propres produits.
                        </small>
                    </div>
                </div>
            </div>
            ";
        }
        // line 134
        yield "            
            ";
        // line 135
        if (CoreExtension::inFilter("ROLE_ADMIN", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 135, $this->source); })()), "user", [], "any", false, false, false, 135), "roles", [], "any", false, false, false, 135))) {
            // line 136
            yield "                <div class=\"col-md-6\">
                    <div class=\"card h-100 border-warning\">
                        <div class=\"card-body\">
                            <div class=\"d-flex align-items-center mb-3\">
                                <div class=\"bg-warning bg-opacity-10 rounded p-3 me-3\">
                                    <i class=\"bi bi-gear text-warning fs-4\"></i>
                                </div>
                                <div>
                                    <h5 class=\"mb-0\">Administration</h5>
                                    <small class=\"text-muted\">Gérer tous les produits</small>
                                </div>
                            </div>
                            <a href=\"";
            // line 148
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
            yield "\" class=\"btn btn-outline-warning w-100\">
                                <i class=\"bi bi-arrow-right me-2\"></i>Accéder à l'admin
                            </a>
                        </div>
                    </div>
                </div>
            ";
        } elseif (CoreExtension::inFilter("ROLE_SELLER", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 154
(isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 154, $this->source); })()), "user", [], "any", false, false, false, 154), "roles", [], "any", false, false, false, 154))) {
            // line 155
            yield "                <div class=\"col-md-6\">
                    <div class=\"card h-100 ";
            // line 156
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 156, $this->source); })()), "user", [], "any", false, false, false, 156), "isSellerApproved", [], "any", false, false, false, 156)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "border-success";
            } else {
                yield "border-warning";
            }
            yield "\">
                        <div class=\"card-body\">
                            <div class=\"d-flex align-items-center mb-3\">
                                <div class=\"";
            // line 159
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 159, $this->source); })()), "user", [], "any", false, false, false, 159), "isSellerApproved", [], "any", false, false, false, 159)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "bg-success";
            } else {
                yield "bg-warning";
            }
            yield " bg-opacity-10 rounded p-3 me-3\">
                                    <i class=\"bi bi-shop ";
            // line 160
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 160, $this->source); })()), "user", [], "any", false, false, false, 160), "isSellerApproved", [], "any", false, false, false, 160)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "text-success";
            } else {
                yield "text-warning";
            }
            yield " fs-4\"></i>
                                </div>
                                <div>
                                    <h5 class=\"mb-0\">Mes Produits</h5>
                                    <small class=\"text-muted\">
                                        ";
            // line 165
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 165, $this->source); })()), "user", [], "any", false, false, false, 165), "isSellerApproved", [], "any", false, false, false, 165)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 166
                yield "                                            Gérer vos produits
                                        ";
            } else {
                // line 168
                yield "                                            En attente d'approbation
                                        ";
            }
            // line 170
            yield "                                    </small>
                                </div>
                            </div>
                            ";
            // line 173
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 173, $this->source); })()), "user", [], "any", false, false, false, 173), "isSellerApproved", [], "any", false, false, false, 173)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 174
                yield "                                <a href=\"";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
                yield "\" class=\"btn btn-outline-success w-100\">
                                    <i class=\"bi bi-arrow-right me-2\"></i>Gérer mes produits
                                </a>
                            ";
            } else {
                // line 178
                yield "                                <button class=\"btn btn-outline-warning w-100\" disabled>
                                    <i class=\"bi bi-clock me-2\"></i>En attente d'approbation
                                </button>
                                <small class=\"text-muted d-block mt-2 text-center\">
                                    <i class=\"bi bi-info-circle me-1\"></i>
                                    Votre demande est en cours d'examen par un administrateur.
                                </small>
                            ";
            }
            // line 186
            yield "                        </div>
                    </div>
                </div>
            ";
        }
        // line 190
        yield "        </div>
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
        return "account/index.html.twig";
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
        return array (  359 => 190,  353 => 186,  343 => 178,  335 => 174,  333 => 173,  328 => 170,  324 => 168,  320 => 166,  318 => 165,  306 => 160,  298 => 159,  288 => 156,  285 => 155,  283 => 154,  274 => 148,  260 => 136,  258 => 135,  255 => 134,  239 => 121,  225 => 109,  223 => 108,  194 => 82,  172 => 63,  150 => 44,  130 => 26,  120 => 23,  116 => 21,  114 => 20,  110 => 19,  104 => 18,  89 => 8,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mon compte - SportShop{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-person-circle me-3\"></i>Mon Compte</h1>
    <p class=\"lead\">Bienvenue, {{ app.user.firstname }} {{ app.user.lastname }} !</p>
</div>

<div class=\"row g-4\">
    <div class=\"col-md-4\">
        <div class=\"card\">
            <div class=\"card-body text-center\">
                <div class=\"mb-3\">
                    <i class=\"bi bi-person-circle display-1 text-primary\"></i>
                </div>
                <h5>{{ app.user.firstname }} {{ app.user.lastname }}</h5>
                <p class=\"text-muted\">{{ app.user.email }}</p>
                {% if app.user.address %}
                    <p class=\"text-muted small\">
                        <i class=\"bi bi-geo-alt me-1\"></i>
                        {{ app.user.address }}, {{ app.user.postalCode }} {{ app.user.city }}
                    </p>
                {% endif %}
            </div>
        </div>
    </div>
    
    <div class=\"col-md-8\">
        <div class=\"row g-4\">
            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-primary bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-box-seam text-primary fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mes Commandes</h5>
                                <small class=\"text-muted\">Suivez vos commandes</small>
                            </div>
                        </div>
                        <a href=\"{{ path('account_orders') }}\" class=\"btn btn-outline-primary w-100\">
                            <i class=\"bi bi-arrow-right me-2\"></i>Voir mes commandes
                        </a>
                    </div>
                </div>
            </div>
            
            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-info bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-chat-dots text-info fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mes Messages</h5>
                                <small class=\"text-muted\">Communiquez avec les autres</small>
                            </div>
                        </div>
                        <a href=\"{{ path('account_messages') }}\" class=\"btn btn-outline-info w-100\">
                            <i class=\"bi bi-arrow-right me-2\"></i>Voir mes messages
                        </a>
                    </div>
                </div>
            </div>

            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-warning bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-bell text-warning fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mes Notifications</h5>
                                <small class=\"text-muted\">Restez informé</small>
                            </div>
                        </div>
                        <a href=\"{{ path('account_notifications') }}\" class=\"btn btn-outline-warning w-100\">
                            <i class=\"bi bi-arrow-right me-2\"></i>Voir mes notifications
                        </a>
                    </div>
                </div>
            </div>
            
            <div class=\"col-md-6\">
                <div class=\"card h-100\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-success bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-person-gear text-success fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Mon Profil</h5>
                                <small class=\"text-muted\">Gérez vos informations</small>
                            </div>
                        </div>
                        <button class=\"btn btn-outline-success w-100\" disabled>
                            <i class=\"bi bi-arrow-right me-2\"></i>Modifier mon profil
                        </button>
                    </div>
                </div>
            </div>

            {% if 'ROLE_SELLER' not in app.user.roles and 'ROLE_ADMIN' not in app.user.roles %}
            <div class=\"col-md-6\">
                <div class=\"card h-100 border-primary\">
                    <div class=\"card-body\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"bg-primary bg-opacity-10 rounded p-3 me-3\">
                                <i class=\"bi bi-shop text-primary fs-4\"></i>
                            </div>
                            <div>
                                <h5 class=\"mb-0\">Devenir Vendeur</h5>
                                <small class=\"text-muted\">Vendez vos produits sur SportShop</small>
                            </div>
                        </div>
                        <form method=\"post\" action=\"{{ path('account_become_seller') }}\">
                            <button type=\"submit\" class=\"btn btn-primary w-100\" onclick=\"return confirm('Êtes-vous sûr de vouloir devenir vendeur ? Vous pourrez créer et gérer vos produits.')\">
                                <i class=\"bi bi-shop me-2\"></i>Devenir vendeur
                            </button>
                        </form>
                        <small class=\"text-muted d-block mt-2\">
                            <i class=\"bi bi-info-circle me-1\"></i>
                            En tant que vendeur, vous pourrez créer et gérer vos propres produits.
                        </small>
                    </div>
                </div>
            </div>
            {% endif %}
            
            {% if 'ROLE_ADMIN' in app.user.roles %}
                <div class=\"col-md-6\">
                    <div class=\"card h-100 border-warning\">
                        <div class=\"card-body\">
                            <div class=\"d-flex align-items-center mb-3\">
                                <div class=\"bg-warning bg-opacity-10 rounded p-3 me-3\">
                                    <i class=\"bi bi-gear text-warning fs-4\"></i>
                                </div>
                                <div>
                                    <h5 class=\"mb-0\">Administration</h5>
                                    <small class=\"text-muted\">Gérer tous les produits</small>
                                </div>
                            </div>
                            <a href=\"{{ path('admin_product_list') }}\" class=\"btn btn-outline-warning w-100\">
                                <i class=\"bi bi-arrow-right me-2\"></i>Accéder à l'admin
                            </a>
                        </div>
                    </div>
                </div>
            {% elseif 'ROLE_SELLER' in app.user.roles %}
                <div class=\"col-md-6\">
                    <div class=\"card h-100 {% if app.user.isSellerApproved %}border-success{% else %}border-warning{% endif %}\">
                        <div class=\"card-body\">
                            <div class=\"d-flex align-items-center mb-3\">
                                <div class=\"{% if app.user.isSellerApproved %}bg-success{% else %}bg-warning{% endif %} bg-opacity-10 rounded p-3 me-3\">
                                    <i class=\"bi bi-shop {% if app.user.isSellerApproved %}text-success{% else %}text-warning{% endif %} fs-4\"></i>
                                </div>
                                <div>
                                    <h5 class=\"mb-0\">Mes Produits</h5>
                                    <small class=\"text-muted\">
                                        {% if app.user.isSellerApproved %}
                                            Gérer vos produits
                                        {% else %}
                                            En attente d'approbation
                                        {% endif %}
                                    </small>
                                </div>
                            </div>
                            {% if app.user.isSellerApproved %}
                                <a href=\"{{ path('admin_product_list') }}\" class=\"btn btn-outline-success w-100\">
                                    <i class=\"bi bi-arrow-right me-2\"></i>Gérer mes produits
                                </a>
                            {% else %}
                                <button class=\"btn btn-outline-warning w-100\" disabled>
                                    <i class=\"bi bi-clock me-2\"></i>En attente d'approbation
                                </button>
                                <small class=\"text-muted d-block mt-2 text-center\">
                                    <i class=\"bi bi-info-circle me-1\"></i>
                                    Votre demande est en cours d'examen par un administrateur.
                                </small>
                            {% endif %}
                        </div>
                    </div>
                </div>
            {% endif %}
        </div>
    </div>
</div>
{% endblock %}
", "account/index.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\account\\index.html.twig");
    }
}
