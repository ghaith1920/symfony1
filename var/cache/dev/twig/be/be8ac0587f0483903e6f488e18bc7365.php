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

/* base.html.twig */
class __TwigTemplate_d1e7b09889113ab0757891a9ce4a6057 extends Template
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

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\">
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css\">
  
    ";
        // line 10
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 11
        yield "</head>
<body>
    <nav class=\"navbar navbar-expand-lg navbar-dark bg-dark\">
        <div class=\"container\">
            <a class=\"navbar-brand\" href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\">
                <i class=\"bi bi-trophy-fill me-2\"></i>SportShop
            </a>
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                <ul class=\"navbar-nav me-auto\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 24
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\">
                            <i class=\"bi bi-house-door me-1\"></i>Accueil
                        </a>
                    </li>
                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"categoryDropdown\" role=\"button\" data-bs-toggle=\"dropdown\">
                            <i class=\"bi bi-grid-3x3-gap me-1\"></i>Catégories
                        </a>
                        <ul class=\"dropdown-menu\">
                            <li><a class=\"dropdown-item\" href=\"";
        // line 33
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\">
                                <i class=\"bi bi-list-ul me-2\"></i>Toutes les catégories
                            </a></li>
                            <li><hr class=\"dropdown-divider\"></li>
                            ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable($this->extensions['App\Twig\CategoryExtension']->getCategories());
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 38
            yield "                                <li><a class=\"dropdown-item\" href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("category_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "slug", [], "any", false, false, false, 38)]), "html", null, true);
            yield "\">
                                    ";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 39), "html", null, true);
            yield "
                                </a></li>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 42
        yield "                        </ul>
                    </li>
                    ";
        // line 44
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 44, $this->source); })()), "user", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "                        <li class=\"nav-item\">
                            <a class=\"nav-link\" href=\"";
            // line 46
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_index");
            yield "\">
                                <i class=\"bi bi-person me-1\"></i>Mon compte
                            </a>
                        </li>
                        ";
            // line 50
            if (CoreExtension::inFilter("ROLE_ADMIN", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 50, $this->source); })()), "user", [], "any", false, false, false, 50), "roles", [], "any", false, false, false, 50))) {
                // line 51
                yield "                            <li class=\"nav-item dropdown\">
                                <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"adminDropdown\" role=\"button\" data-bs-toggle=\"dropdown\">
                                    <i class=\"bi bi-gear me-1\"></i>Administration
                                </a>
                                <ul class=\"dropdown-menu\">
                                    <li><a class=\"dropdown-item\" href=\"";
                // line 56
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
                yield "\">
                                        <i class=\"bi bi-speedometer2 me-2\"></i>Tableau de bord
                                    </a></li>
                                    <li><hr class=\"dropdown-divider\"></li>
                                    <li><a class=\"dropdown-item\" href=\"";
                // line 60
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
                yield "\">
                                        <i class=\"bi bi-box-seam me-2\"></i>Produits
                                    </a></li>
                                    <li><a class=\"dropdown-item\" href=\"";
                // line 63
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_approval");
                yield "\">
                                        <i class=\"bi bi-check-circle me-2\"></i>Approbation produits
                                    </a></li>
                                    <li><a class=\"dropdown-item\" href=\"";
                // line 66
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_vendor_list");
                yield "\">
                                        <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                                    </a></li>
                                    <li><a class=\"dropdown-item\" href=\"";
                // line 69
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_order_list");
                yield "\">
                                        <i class=\"bi bi-cart-check me-2\"></i>Commandes
                                    </a></li>
                                </ul>
                            </li>
                        ";
            } elseif ((CoreExtension::inFilter("ROLE_SELLER", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 74
(isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 74, $this->source); })()), "user", [], "any", false, false, false, 74), "roles", [], "any", false, false, false, 74)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 74, $this->source); })()), "user", [], "any", false, false, false, 74), "isSellerApproved", [], "any", false, false, false, 74))) {
                // line 75
                yield "                            <li class=\"nav-item\">
                                <a class=\"nav-link\" href=\"";
                // line 76
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
                yield "\">
                                    <i class=\"bi bi-shop me-1\"></i>Mes Produits
                                </a>
                            </li>
                        ";
            }
            // line 81
            yield "                    ";
        }
        // line 82
        yield "                </ul>
                <ul class=\"navbar-nav\">
                    ";
        // line 84
        if ((($tmp =  !$this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 85
            yield "                    <li class=\"nav-item me-2\">
                        <a href=\"";
            // line 86
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_index");
            yield "\" class=\"btn btn-outline-light position-relative\">
                            <i class=\"bi bi-cart3 me-1\"></i>Panier
                        </a>
                    </li>
                    ";
        }
        // line 91
        yield "                    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 91, $this->source); })()), "user", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 92
            yield "                        <li class=\"nav-item dropdown\">
                            <a class=\"nav-link dropdown-toggle text-white\" href=\"#\" id=\"userDropdown\" role=\"button\" data-bs-toggle=\"dropdown\">
                                <i class=\"bi bi-person-circle me-1\"></i>";
            // line 94
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 94, $this->source); })()), "user", [], "any", false, false, false, 94), "firstname", [], "any", false, false, false, 94), "html", null, true);
            yield "
                            </a>
                            <ul class=\"dropdown-menu dropdown-menu-end\">
                                <li><a class=\"dropdown-item\" href=\"";
            // line 97
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_index");
            yield "\">
                                    <i class=\"bi bi-person me-2\"></i>Mon compte
                                </a></li>
                                <li><a class=\"dropdown-item\" href=\"";
            // line 100
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_orders");
            yield "\">
                                    <i class=\"bi bi-box-seam me-2\"></i>Mes commandes
                                </a></li>
                                <li><a class=\"dropdown-item\" href=\"";
            // line 103
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_messages");
            yield "\">
                                    <i class=\"bi bi-chat-dots me-2\"></i>Mes messages
                                </a></li>
                                <li><a class=\"dropdown-item\" href=\"";
            // line 106
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("account_notifications");
            yield "\">
                                    <i class=\"bi bi-bell me-2\"></i>Mes notifications
                                    ";
            // line 108
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 108, $this->source); })()), "user", [], "any", false, false, false, 108)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 109
                yield "                                        ";
                $context["unreadCount"] = $this->extensions['App\Twig\NotificationExtension']->getUnreadNotificationsCount();
                // line 110
                yield "                                        ";
                if (((isset($context["unreadCount"]) || array_key_exists("unreadCount", $context) ? $context["unreadCount"] : (function () { throw new RuntimeError('Variable "unreadCount" does not exist.', 110, $this->source); })()) > 0)) {
                    // line 111
                    yield "                                            <span class=\"badge bg-danger rounded-pill ms-2\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["unreadCount"]) || array_key_exists("unreadCount", $context) ? $context["unreadCount"] : (function () { throw new RuntimeError('Variable "unreadCount" does not exist.', 111, $this->source); })()), "html", null, true);
                    yield "</span>
                                        ";
                }
                // line 113
                yield "                                    ";
            }
            // line 114
            yield "                                </a></li>
                                <li><hr class=\"dropdown-divider\"></li>
                                <li><a class=\"dropdown-item text-danger\" href=\"";
            // line 116
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\">
                                    <i class=\"bi bi-box-arrow-right me-2\"></i>Déconnexion
                                </a></li>
                            </ul>
                        </li>
                    ";
        } else {
            // line 122
            yield "                        <li class=\"nav-item\">
                            <a href=\"";
            // line 123
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"btn btn-outline-light me-2\">
                                <i class=\"bi bi-box-arrow-in-right me-1\"></i>Connexion
                            </a>
                        </li>
                        <li class=\"nav-item\">
                            <a href=\"";
            // line 128
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\" class=\"btn btn-primary\">
                                <i class=\"bi bi-person-plus me-1\"></i>Inscription
                            </a>
                        </li>
                    ";
        }
        // line 133
        yield "                </ul>
            </div>
        </div>
    </nav>

    <div class=\"main-content\">
        <div class=\"container\">
            ";
        // line 140
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 140, $this->source); })()), "flashes", [], "any", false, false, false, 140));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 141
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 142
                yield "                    <div class=\"alert alert-";
                yield ((($context["label"] == "error")) ? ("danger") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true)));
                yield " alert-dismissible fade show\" role=\"alert\">
                        <i class=\"bi bi-";
                // line 143
                yield ((($context["label"] == "success")) ? ("check-circle") : (((($context["label"] == "error")) ? ("exclamation-triangle") : ("info-circle"))));
                yield "-fill me-2\"></i>
                        ";
                // line 144
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                    </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 148
            yield "            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 149
        yield "
            ";
        // line 150
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 151
        yield "        </div>
    </div>

    <footer class=\"footer mt-auto\">
        <div class=\"container\">
            <div class=\"row\">
                <div class=\"col-md-6\">
                    <h5><i class=\"bi bi-trophy-fill me-2\"></i>SportShop</h5>
                    <p class=\"text-muted\">Votre boutique sportive en ligne. Équipements et vêtements de qualité pour tous les sports.</p>
                </div>
                <div class=\"col-md-6 text-md-end\">
                    <p class=\"text-muted mb-0\">&copy; ";
        // line 162
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " SportShop. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>
    ";
        // line 169
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 170
        yield "</body>
</html>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "SportShop - Votre boutique sportive en ligne";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 150
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 169
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  428 => 169,  412 => 150,  396 => 10,  379 => 6,  369 => 170,  367 => 169,  357 => 162,  344 => 151,  342 => 150,  339 => 149,  333 => 148,  323 => 144,  319 => 143,  314 => 142,  309 => 141,  305 => 140,  296 => 133,  288 => 128,  280 => 123,  277 => 122,  268 => 116,  264 => 114,  261 => 113,  255 => 111,  252 => 110,  249 => 109,  247 => 108,  242 => 106,  236 => 103,  230 => 100,  224 => 97,  218 => 94,  214 => 92,  211 => 91,  203 => 86,  200 => 85,  198 => 84,  194 => 82,  191 => 81,  183 => 76,  180 => 75,  178 => 74,  170 => 69,  164 => 66,  158 => 63,  152 => 60,  145 => 56,  138 => 51,  136 => 50,  129 => 46,  126 => 45,  124 => 44,  120 => 42,  111 => 39,  106 => 38,  102 => 37,  95 => 33,  83 => 24,  71 => 15,  65 => 11,  63 => 10,  56 => 6,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}SportShop - Votre boutique sportive en ligne{% endblock %}</title>
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\">
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css\">
  
    {% block stylesheets %}{% endblock %}
</head>
<body>
    <nav class=\"navbar navbar-expand-lg navbar-dark bg-dark\">
        <div class=\"container\">
            <a class=\"navbar-brand\" href=\"{{ path('home') }}\">
                <i class=\"bi bi-trophy-fill me-2\"></i>SportShop
            </a>
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                <ul class=\"navbar-nav me-auto\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path('home') }}\">
                            <i class=\"bi bi-house-door me-1\"></i>Accueil
                        </a>
                    </li>
                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"categoryDropdown\" role=\"button\" data-bs-toggle=\"dropdown\">
                            <i class=\"bi bi-grid-3x3-gap me-1\"></i>Catégories
                        </a>
                        <ul class=\"dropdown-menu\">
                            <li><a class=\"dropdown-item\" href=\"{{ path('home') }}\">
                                <i class=\"bi bi-list-ul me-2\"></i>Toutes les catégories
                            </a></li>
                            <li><hr class=\"dropdown-divider\"></li>
                            {% for category in get_categories() %}
                                <li><a class=\"dropdown-item\" href=\"{{ path('category_show', {slug: category.slug}) }}\">
                                    {{ category.name }}
                                </a></li>
                            {% endfor %}
                        </ul>
                    </li>
                    {% if app.user %}
                        <li class=\"nav-item\">
                            <a class=\"nav-link\" href=\"{{ path('account_index') }}\">
                                <i class=\"bi bi-person me-1\"></i>Mon compte
                            </a>
                        </li>
                        {% if 'ROLE_ADMIN' in app.user.roles %}
                            <li class=\"nav-item dropdown\">
                                <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"adminDropdown\" role=\"button\" data-bs-toggle=\"dropdown\">
                                    <i class=\"bi bi-gear me-1\"></i>Administration
                                </a>
                                <ul class=\"dropdown-menu\">
                                    <li><a class=\"dropdown-item\" href=\"{{ path('admin_dashboard') }}\">
                                        <i class=\"bi bi-speedometer2 me-2\"></i>Tableau de bord
                                    </a></li>
                                    <li><hr class=\"dropdown-divider\"></li>
                                    <li><a class=\"dropdown-item\" href=\"{{ path('admin_product_list') }}\">
                                        <i class=\"bi bi-box-seam me-2\"></i>Produits
                                    </a></li>
                                    <li><a class=\"dropdown-item\" href=\"{{ path('admin_product_approval') }}\">
                                        <i class=\"bi bi-check-circle me-2\"></i>Approbation produits
                                    </a></li>
                                    <li><a class=\"dropdown-item\" href=\"{{ path('admin_vendor_list') }}\">
                                        <i class=\"bi bi-people me-2\"></i>Gestion vendeurs
                                    </a></li>
                                    <li><a class=\"dropdown-item\" href=\"{{ path('admin_order_list') }}\">
                                        <i class=\"bi bi-cart-check me-2\"></i>Commandes
                                    </a></li>
                                </ul>
                            </li>
                        {% elseif 'ROLE_SELLER' in app.user.roles and app.user.isSellerApproved %}
                            <li class=\"nav-item\">
                                <a class=\"nav-link\" href=\"{{ path('admin_product_list') }}\">
                                    <i class=\"bi bi-shop me-1\"></i>Mes Produits
                                </a>
                            </li>
                        {% endif %}
                    {% endif %}
                </ul>
                <ul class=\"navbar-nav\">
                    {% if not is_granted('ROLE_ADMIN') %}
                    <li class=\"nav-item me-2\">
                        <a href=\"{{ path('cart_index') }}\" class=\"btn btn-outline-light position-relative\">
                            <i class=\"bi bi-cart3 me-1\"></i>Panier
                        </a>
                    </li>
                    {% endif %}
                    {% if app.user %}
                        <li class=\"nav-item dropdown\">
                            <a class=\"nav-link dropdown-toggle text-white\" href=\"#\" id=\"userDropdown\" role=\"button\" data-bs-toggle=\"dropdown\">
                                <i class=\"bi bi-person-circle me-1\"></i>{{ app.user.firstname }}
                            </a>
                            <ul class=\"dropdown-menu dropdown-menu-end\">
                                <li><a class=\"dropdown-item\" href=\"{{ path('account_index') }}\">
                                    <i class=\"bi bi-person me-2\"></i>Mon compte
                                </a></li>
                                <li><a class=\"dropdown-item\" href=\"{{ path('account_orders') }}\">
                                    <i class=\"bi bi-box-seam me-2\"></i>Mes commandes
                                </a></li>
                                <li><a class=\"dropdown-item\" href=\"{{ path('account_messages') }}\">
                                    <i class=\"bi bi-chat-dots me-2\"></i>Mes messages
                                </a></li>
                                <li><a class=\"dropdown-item\" href=\"{{ path('account_notifications') }}\">
                                    <i class=\"bi bi-bell me-2\"></i>Mes notifications
                                    {% if app.user %}
                                        {% set unreadCount = get_unread_notifications_count() %}
                                        {% if unreadCount > 0 %}
                                            <span class=\"badge bg-danger rounded-pill ms-2\">{{ unreadCount }}</span>
                                        {% endif %}
                                    {% endif %}
                                </a></li>
                                <li><hr class=\"dropdown-divider\"></li>
                                <li><a class=\"dropdown-item text-danger\" href=\"{{ path('app_logout') }}\">
                                    <i class=\"bi bi-box-arrow-right me-2\"></i>Déconnexion
                                </a></li>
                            </ul>
                        </li>
                    {% else %}
                        <li class=\"nav-item\">
                            <a href=\"{{ path('app_login') }}\" class=\"btn btn-outline-light me-2\">
                                <i class=\"bi bi-box-arrow-in-right me-1\"></i>Connexion
                            </a>
                        </li>
                        <li class=\"nav-item\">
                            <a href=\"{{ path('app_register') }}\" class=\"btn btn-primary\">
                                <i class=\"bi bi-person-plus me-1\"></i>Inscription
                            </a>
                        </li>
                    {% endif %}
                </ul>
            </div>
        </div>
    </nav>

    <div class=\"main-content\">
        <div class=\"container\">
            {% for label, messages in app.flashes %}
                {% for message in messages %}
                    <div class=\"alert alert-{{ label == 'error' ? 'danger' : label }} alert-dismissible fade show\" role=\"alert\">
                        <i class=\"bi bi-{{ label == 'success' ? 'check-circle' : label == 'error' ? 'exclamation-triangle' : 'info-circle' }}-fill me-2\"></i>
                        {{ message }}
                        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                    </div>
                {% endfor %}
            {% endfor %}

            {% block body %}{% endblock %}
        </div>
    </div>

    <footer class=\"footer mt-auto\">
        <div class=\"container\">
            <div class=\"row\">
                <div class=\"col-md-6\">
                    <h5><i class=\"bi bi-trophy-fill me-2\"></i>SportShop</h5>
                    <p class=\"text-muted\">Votre boutique sportive en ligne. Équipements et vêtements de qualité pour tous les sports.</p>
                </div>
                <div class=\"col-md-6 text-md-end\">
                    <p class=\"text-muted mb-0\">&copy; {{ \"now\"|date(\"Y\") }} SportShop. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>
    {% block javascripts %}{% endblock %}
</body>
</html>
", "base.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\base.html.twig");
    }
}
