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

/* admin/product/new.html.twig */
class __TwigTemplate_a16f651b4fe0bc7496f781e3b2cb048d extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/product/new.html.twig"));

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

        yield "Nouveau produit - Administration";
        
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
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-plus-circle me-3\"></i>Créer un nouveau produit</h1>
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
            yield "\" class=\"btn btn-outline-primary\">
                    <i class=\"bi bi-box-seam me-2\"></i>Tous les produits
                </a>
                <a href=\"";
            // line 21
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_approval");
            yield "\" class=\"btn btn-outline-warning\">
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
";
        }
        // line 35
        yield "
<div class=\"row justify-content-center\">
    <div class=\"col-md-8\">
        <div class=\"card\">
            <div class=\"card-body\">
                ";
        // line 40
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 40, $this->source); })()), 'form_start', ["attr" => ["class" => "needs-validation", "novalidate" => ""]]);
        yield "
                
                <div class=\"row mb-3\">
                    <div class=\"col-md-6\">
                        ";
        // line 44
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 44, $this->source); })()), "name", [], "any", false, false, false, 44), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                        ";
        // line 45
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 45, $this->source); })()), "name", [], "any", false, false, false, 45), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 46, $this->source); })()), "name", [], "any", false, false, false, 46), 'errors');
        yield "
                    </div>
                    <div class=\"col-md-6\">
                        ";
        // line 49
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 49, $this->source); })()), "slug", [], "any", false, false, false, 49), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                        ";
        // line 50
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 50, $this->source); })()), "slug", [], "any", false, false, false, 50), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 51
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 51, $this->source); })()), "slug", [], "any", false, false, false, 51), 'errors');
        yield "
                    </div>
                </div>

                <div class=\"mb-3\">
                    ";
        // line 56
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 56, $this->source); })()), "description", [], "any", false, false, false, 56), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                    ";
        // line 57
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 57, $this->source); })()), "description", [], "any", false, false, false, 57), 'widget', ["attr" => ["class" => "form-control", "rows" => "4"]]);
        yield "
                    ";
        // line 58
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 58, $this->source); })()), "description", [], "any", false, false, false, 58), 'errors');
        yield "
                </div>

                <div class=\"row mb-3\">
                    <div class=\"col-md-6\">
                        ";
        // line 63
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 63, $this->source); })()), "price", [], "any", false, false, false, 63), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                        <div class=\"input-group\">
                            ";
        // line 65
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 65, $this->source); })()), "price", [], "any", false, false, false, 65), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                            <span class=\"input-group-text\">TND</span>
                        </div>
                        ";
        // line 68
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 68, $this->source); })()), "price", [], "any", false, false, false, 68), 'errors');
        yield "
                    </div>
                    <div class=\"col-md-6\">
                        ";
        // line 71
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 71, $this->source); })()), "stock", [], "any", false, false, false, 71), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                        ";
        // line 72
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 72, $this->source); })()), "stock", [], "any", false, false, false, 72), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 73
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 73, $this->source); })()), "stock", [], "any", false, false, false, 73), 'errors');
        yield "
                    </div>
                </div>

                <div class=\"mb-3\">
                    ";
        // line 78
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 78, $this->source); })()), "category", [], "any", false, false, false, 78), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                    ";
        // line 79
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 79, $this->source); })()), "category", [], "any", false, false, false, 79), 'widget', ["attr" => ["class" => "form-select"]]);
        yield "
                    ";
        // line 80
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 80, $this->source); })()), "category", [], "any", false, false, false, 80), 'errors');
        yield "
                </div>

                <div class=\"mb-3\">
                    ";
        // line 84
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 84, $this->source); })()), "imageFile", [], "any", false, false, false, 84), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
                    ";
        // line 85
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 85, $this->source); })()), "imageFile", [], "any", false, false, false, 85), 'widget', ["attr" => ["class" => "form-control", "accept" => "image/*"]]);
        yield "
                    <div class=\"form-text\">Formats acceptés: JPG, PNG. Taille max: 5MB</div>
                    ";
        // line 87
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 87, $this->source); })()), "imageFile", [], "any", false, false, false, 87), 'errors');
        yield "
                </div>

                ";
        // line 90
        if ((($tmp = (isset($context["isSeller"]) || array_key_exists("isSeller", $context) ? $context["isSeller"] : (function () { throw new RuntimeError('Variable "isSeller" does not exist.', 90, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 91
            yield "                    <div class=\"alert alert-info\">
                        <i class=\"bi bi-info-circle me-2\"></i>
                        <strong>Note:</strong> Votre produit sera soumis à l'approbation d'un administrateur avant d'être visible sur le site.
                    </div>
                ";
        }
        // line 96
        yield "
                <div class=\"d-grid gap-2 d-md-flex justify-content-md-end\">
                    <a href=\"";
        // line 98
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_product_list");
        yield "\" class=\"btn btn-outline-secondary\">
                        <i class=\"bi bi-arrow-left me-2\"></i>Annuler
                    </a>
                    <button type=\"submit\" class=\"btn btn-success\">
                        <i class=\"bi bi-check-circle me-2\"></i>Enregistrer le produit
                    </button>
                </div>

                ";
        // line 106
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 106, $this->source); })()), 'form_end');
        yield "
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
        return "admin/product/new.html.twig";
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
        return array (  281 => 106,  270 => 98,  266 => 96,  259 => 91,  257 => 90,  251 => 87,  246 => 85,  242 => 84,  235 => 80,  231 => 79,  227 => 78,  219 => 73,  215 => 72,  211 => 71,  205 => 68,  199 => 65,  194 => 63,  186 => 58,  182 => 57,  178 => 56,  170 => 51,  166 => 50,  162 => 49,  156 => 46,  152 => 45,  148 => 44,  141 => 40,  134 => 35,  123 => 27,  117 => 24,  111 => 21,  105 => 18,  99 => 15,  93 => 11,  91 => 10,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Nouveau produit - Administration{% endblock %}

{% block body %}
<div class=\"page-header text-center\">
    <h1 class=\"display-5 mb-3\"><i class=\"bi bi-plus-circle me-3\"></i>Créer un nouveau produit</h1>
</div>

{% if not isSeller %}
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
                <a href=\"{{ path('admin_product_approval') }}\" class=\"btn btn-outline-warning\">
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
{% endif %}

<div class=\"row justify-content-center\">
    <div class=\"col-md-8\">
        <div class=\"card\">
            <div class=\"card-body\">
                {{ form_start(form, {'attr': {'class': 'needs-validation', 'novalidate': ''}}) }}
                
                <div class=\"row mb-3\">
                    <div class=\"col-md-6\">
                        {{ form_label(form.name, null, {'label_attr': {'class': 'form-label'}}) }}
                        {{ form_widget(form.name, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(form.name) }}
                    </div>
                    <div class=\"col-md-6\">
                        {{ form_label(form.slug, null, {'label_attr': {'class': 'form-label'}}) }}
                        {{ form_widget(form.slug, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(form.slug) }}
                    </div>
                </div>

                <div class=\"mb-3\">
                    {{ form_label(form.description, null, {'label_attr': {'class': 'form-label'}}) }}
                    {{ form_widget(form.description, {'attr': {'class': 'form-control', 'rows': '4'}}) }}
                    {{ form_errors(form.description) }}
                </div>

                <div class=\"row mb-3\">
                    <div class=\"col-md-6\">
                        {{ form_label(form.price, null, {'label_attr': {'class': 'form-label'}}) }}
                        <div class=\"input-group\">
                            {{ form_widget(form.price, {'attr': {'class': 'form-control'}}) }}
                            <span class=\"input-group-text\">TND</span>
                        </div>
                        {{ form_errors(form.price) }}
                    </div>
                    <div class=\"col-md-6\">
                        {{ form_label(form.stock, null, {'label_attr': {'class': 'form-label'}}) }}
                        {{ form_widget(form.stock, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(form.stock) }}
                    </div>
                </div>

                <div class=\"mb-3\">
                    {{ form_label(form.category, null, {'label_attr': {'class': 'form-label'}}) }}
                    {{ form_widget(form.category, {'attr': {'class': 'form-select'}}) }}
                    {{ form_errors(form.category) }}
                </div>

                <div class=\"mb-3\">
                    {{ form_label(form.imageFile, null, {'label_attr': {'class': 'form-label'}}) }}
                    {{ form_widget(form.imageFile, {'attr': {'class': 'form-control', 'accept': 'image/*'}}) }}
                    <div class=\"form-text\">Formats acceptés: JPG, PNG. Taille max: 5MB</div>
                    {{ form_errors(form.imageFile) }}
                </div>

                {% if isSeller %}
                    <div class=\"alert alert-info\">
                        <i class=\"bi bi-info-circle me-2\"></i>
                        <strong>Note:</strong> Votre produit sera soumis à l'approbation d'un administrateur avant d'être visible sur le site.
                    </div>
                {% endif %}

                <div class=\"d-grid gap-2 d-md-flex justify-content-md-end\">
                    <a href=\"{{ path('admin_product_list') }}\" class=\"btn btn-outline-secondary\">
                        <i class=\"bi bi-arrow-left me-2\"></i>Annuler
                    </a>
                    <button type=\"submit\" class=\"btn btn-success\">
                        <i class=\"bi bi-check-circle me-2\"></i>Enregistrer le produit
                    </button>
                </div>

                {{ form_end(form) }}
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "admin/product/new.html.twig", "C:\\Users\\KACHBOURI\\Desktop\\symf\\templates\\admin\\product\\new.html.twig");
    }
}
