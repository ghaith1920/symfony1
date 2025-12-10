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

/* registration/register.html.twig */
class __TwigTemplate_b12f0f9ce025ce391e95c8c3871a87db extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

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

        yield "Inscription - SportShop";
        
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
    <div class=\"col-md-6\">
        <div class=\"card shadow\">
            <div class=\"card-body p-5\">
                <div class=\"text-center mb-4\">
                    <i class=\"bi bi-person-plus display-4 text-success\"></i>
                    <h2 class=\"mt-3\">Créer un compte</h2>
                    <p class=\"text-muted\">Rejoignez SportShop dès aujourd'hui</p>
                </div>

                ";
        // line 16
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 16, $this->source); })()), 'form_start', ["attr" => ["class" => "needs-validation", "novalidate" => ""]]);
        yield "

                <div class=\"row mb-3\">
                    <div class=\"col-md-6\">
                        ";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 20, $this->source); })()), "firstname", [], "any", false, false, false, 20), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                        ";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 21, $this->source); })()), "firstname", [], "any", false, false, false, 21), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
                        ";
        // line 22
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 22, $this->source); })()), "firstname", [], "any", false, false, false, 22), 'errors');
        yield "
                    </div>
                    <div class=\"col-md-6\">
                        ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 25, $this->source); })()), "lastname", [], "any", false, false, false, 25), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                        ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 26, $this->source); })()), "lastname", [], "any", false, false, false, 26), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
                        ";
        // line 27
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 27, $this->source); })()), "lastname", [], "any", false, false, false, 27), 'errors');
        yield "
                    </div>
                </div>

                <div class=\"mb-3\">
                    ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 32, $this->source); })()), "email", [], "any", false, false, false, 32), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                    <div class=\"input-group\">
                        <span class=\"input-group-text\"><i class=\"bi bi-envelope\"></i></span>
                        ";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 35, $this->source); })()), "email", [], "any", false, false, false, 35), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
                    </div>
                    ";
        // line 37
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 37, $this->source); })()), "email", [], "any", false, false, false, 37), 'errors');
        yield "
                </div>

                <div class=\"mb-3\">
                    ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 41, $this->source); })()), "plainPassword", [], "any", false, false, false, 41), "first", [], "any", false, false, false, 41), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                    <div class=\"input-group\">
                        <span class=\"input-group-text\"><i class=\"bi bi-lock\"></i></span>
                        ";
        // line 44
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 44, $this->source); })()), "plainPassword", [], "any", false, false, false, 44), "first", [], "any", false, false, false, 44), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
                    </div>
                    ";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 46, $this->source); })()), "plainPassword", [], "any", false, false, false, 46), "first", [], "any", false, false, false, 46), 'errors');
        yield "
                    <div class=\"form-text\">Minimum 6 caractères</div>
                </div>

                <div class=\"mb-4\">
                    ";
        // line 51
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 51, $this->source); })()), "plainPassword", [], "any", false, false, false, 51), "second", [], "any", false, false, false, 51), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                    <div class=\"input-group\">
                        <span class=\"input-group-text\"><i class=\"bi bi-lock-fill\"></i></span>
                        ";
        // line 54
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 54, $this->source); })()), "plainPassword", [], "any", false, false, false, 54), "second", [], "any", false, false, false, 54), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
                    </div>
                    ";
        // line 56
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 56, $this->source); })()), "plainPassword", [], "any", false, false, false, 56), "second", [], "any", false, false, false, 56), 'errors');
        yield "
                </div>

                <div class=\"d-grid mb-3\">
                    <button type=\"submit\" class=\"btn btn-success btn-lg\">
                        <i class=\"bi bi-person-plus me-2\"></i>Créer mon compte
                    </button>
                </div>

                ";
        // line 65
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 65, $this->source); })()), 'form_end');
        yield "

                <div class=\"text-center\">
                    <p class=\"text-muted mb-0\">
                        Déjà un compte ? 
                        <a href=\"";
        // line 70
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"text-primary text-decoration-none\">
                            <strong>Connectez-vous</strong>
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
        return "registration/register.html.twig";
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
        return array (  202 => 70,  194 => 65,  182 => 56,  177 => 54,  171 => 51,  163 => 46,  158 => 44,  152 => 41,  145 => 37,  140 => 35,  134 => 32,  126 => 27,  122 => 26,  118 => 25,  112 => 22,  108 => 21,  104 => 20,  97 => 16,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Inscription - SportShop{% endblock %}

{% block body %}
<div class=\"row justify-content-center\">
    <div class=\"col-md-6\">
        <div class=\"card shadow\">
            <div class=\"card-body p-5\">
                <div class=\"text-center mb-4\">
                    <i class=\"bi bi-person-plus display-4 text-success\"></i>
                    <h2 class=\"mt-3\">Créer un compte</h2>
                    <p class=\"text-muted\">Rejoignez SportShop dès aujourd'hui</p>
                </div>

                {{ form_start(registrationForm, {'attr': {'class': 'needs-validation', 'novalidate': ''}}) }}

                <div class=\"row mb-3\">
                    <div class=\"col-md-6\">
                        {{ form_label(registrationForm.firstname, null, {'label_attr': {'class': 'form-label'}}) }}
                        {{ form_widget(registrationForm.firstname, {'attr': {'class': 'form-control form-control-lg'}}) }}
                        {{ form_errors(registrationForm.firstname) }}
                    </div>
                    <div class=\"col-md-6\">
                        {{ form_label(registrationForm.lastname, null, {'label_attr': {'class': 'form-label'}}) }}
                        {{ form_widget(registrationForm.lastname, {'attr': {'class': 'form-control form-control-lg'}}) }}
                        {{ form_errors(registrationForm.lastname) }}
                    </div>
                </div>

                <div class=\"mb-3\">
                    {{ form_label(registrationForm.email, null, {'label_attr': {'class': 'form-label'}}) }}
                    <div class=\"input-group\">
                        <span class=\"input-group-text\"><i class=\"bi bi-envelope\"></i></span>
                        {{ form_widget(registrationForm.email, {'attr': {'class': 'form-control form-control-lg'}}) }}
                    </div>
                    {{ form_errors(registrationForm.email) }}
                </div>

                <div class=\"mb-3\">
                    {{ form_label(registrationForm.plainPassword.first, null, {'label_attr': {'class': 'form-label'}}) }}
                    <div class=\"input-group\">
                        <span class=\"input-group-text\"><i class=\"bi bi-lock\"></i></span>
                        {{ form_widget(registrationForm.plainPassword.first, {'attr': {'class': 'form-control form-control-lg'}}) }}
                    </div>
                    {{ form_errors(registrationForm.plainPassword.first) }}
                    <div class=\"form-text\">Minimum 6 caractères</div>
                </div>

                <div class=\"mb-4\">
                    {{ form_label(registrationForm.plainPassword.second, null, {'label_attr': {'class': 'form-label'}}) }}
                    <div class=\"input-group\">
                        <span class=\"input-group-text\"><i class=\"bi bi-lock-fill\"></i></span>
                        {{ form_widget(registrationForm.plainPassword.second, {'attr': {'class': 'form-control form-control-lg'}}) }}
                    </div>
                    {{ form_errors(registrationForm.plainPassword.second) }}
                </div>

                <div class=\"d-grid mb-3\">
                    <button type=\"submit\" class=\"btn btn-success btn-lg\">
                        <i class=\"bi bi-person-plus me-2\"></i>Créer mon compte
                    </button>
                </div>

                {{ form_end(registrationForm) }}

                <div class=\"text-center\">
                    <p class=\"text-muted mb-0\">
                        Déjà un compte ? 
                        <a href=\"{{ path('app_login') }}\" class=\"text-primary text-decoration-none\">
                            <strong>Connectez-vous</strong>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "registration/register.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\registration\\register.html.twig");
    }
}
