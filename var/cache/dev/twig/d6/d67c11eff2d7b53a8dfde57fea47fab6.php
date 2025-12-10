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

/* security/login.html.twig */
class __TwigTemplate_ed8c144e2b5ee40e700cd0318e6c4cb0 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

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

        yield "Connexion - SportShop";
        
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
        yield "<div class=\"row justify-content-center\">
    <div class=\"col-md-5\">
        <div class=\"card shadow\">
            <div class=\"card-body p-5\">
                <div class=\"text-center mb-4\">
                    <i class=\"bi bi-box-arrow-in-right display-4 text-primary\"></i>
                    <h2 class=\"mt-3\">Connexion</h2>
                    <p class=\"text-muted\">Connectez-vous à votre compte SportShop</p>
                </div>

                ";
        // line 16
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 16, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 17
            yield "                    <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
                        <i class=\"bi bi-exclamation-triangle-fill me-2\"></i>
                        ";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 19, $this->source); })()), "messageKey", [], "any", false, false, false, 19), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 19, $this->source); })()), "messageData", [], "any", false, false, false, 19), "security"), "html", null, true);
            yield "
                        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                    </div>
                ";
        }
        // line 23
        yield "
                <form method=\"post\">
                    <div class=\"mb-3\">
                        <label for=\"username\" class=\"form-label\">
                            <i class=\"bi bi-envelope me-2\"></i>Email
                        </label>
                        <input type=\"email\" 
                               id=\"username\" 
                               name=\"_username\" 
                               class=\"form-control form-control-lg\" 
                               value=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 33, $this->source); })()), "html", null, true);
        yield "\" 
                               required 
                               autofocus
                               placeholder=\"votre@email.com\">
                    </div>

                    <div class=\"mb-3\">
                        <label for=\"password\" class=\"form-label\">
                            <i class=\"bi bi-lock me-2\"></i>Mot de passe
                        </label>
                        <input type=\"password\" 
                               id=\"password\" 
                               name=\"_password\" 
                               class=\"form-control form-control-lg\" 
                               required
                               placeholder=\"••••••••\">
                    </div>

                    <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

                    <div class=\"d-grid mb-3\">
                        <button class=\"btn btn-primary btn-lg\" type=\"submit\">
                            <i class=\"bi bi-box-arrow-in-right me-2\"></i>Se connecter
                        </button>
                    </div>
                </form>

                <div class=\"text-center\">
                    <p class=\"text-muted mb-0\">
                        Pas encore de compte ? 
                        <a href=\"";
        // line 63
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
        yield "\" class=\"text-primary text-decoration-none\">
                            <strong>Créez-en un ici</strong>
                        </a>
                    </p>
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
        return "security/login.html.twig";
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
        return array (  158 => 63,  143 => 51,  122 => 33,  110 => 23,  103 => 19,  99 => 17,  97 => 16,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Connexion - SportShop{% endblock %}

{% block body %}
<div class=\"row justify-content-center\">
    <div class=\"col-md-5\">
        <div class=\"card shadow\">
            <div class=\"card-body p-5\">
                <div class=\"text-center mb-4\">
                    <i class=\"bi bi-box-arrow-in-right display-4 text-primary\"></i>
                    <h2 class=\"mt-3\">Connexion</h2>
                    <p class=\"text-muted\">Connectez-vous à votre compte SportShop</p>
                </div>

                {% if error %}
                    <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
                        <i class=\"bi bi-exclamation-triangle-fill me-2\"></i>
                        {{ error.messageKey|trans(error.messageData, 'security') }}
                        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                    </div>
                {% endif %}

                <form method=\"post\">
                    <div class=\"mb-3\">
                        <label for=\"username\" class=\"form-label\">
                            <i class=\"bi bi-envelope me-2\"></i>Email
                        </label>
                        <input type=\"email\" 
                               id=\"username\" 
                               name=\"_username\" 
                               class=\"form-control form-control-lg\" 
                               value=\"{{ last_username }}\" 
                               required 
                               autofocus
                               placeholder=\"votre@email.com\">
                    </div>

                    <div class=\"mb-3\">
                        <label for=\"password\" class=\"form-label\">
                            <i class=\"bi bi-lock me-2\"></i>Mot de passe
                        </label>
                        <input type=\"password\" 
                               id=\"password\" 
                               name=\"_password\" 
                               class=\"form-control form-control-lg\" 
                               required
                               placeholder=\"••••••••\">
                    </div>

                    <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('authenticate') }}\">

                    <div class=\"d-grid mb-3\">
                        <button class=\"btn btn-primary btn-lg\" type=\"submit\">
                            <i class=\"bi bi-box-arrow-in-right me-2\"></i>Se connecter
                        </button>
                    </div>
                </form>

                <div class=\"text-center\">
                    <p class=\"text-muted mb-0\">
                        Pas encore de compte ? 
                        <a href=\"{{ path('app_register') }}\" class=\"text-primary text-decoration-none\">
                            <strong>Créez-en un ici</strong>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "security/login.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\security\\login.html.twig");
    }
}
