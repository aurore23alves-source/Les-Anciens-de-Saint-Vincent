<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* home/index.html.twig */
class __TwigTemplate_0bc2aa46122e832f8a7b45a493a32a96 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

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

        yield "Accueil";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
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
        yield "
    <section class=\"relative overflow-hidden\">

        <img src=\"";
        // line 9
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/hero-lycee.jpg"), "html", null, true);
        yield "\"
             alt=\"\"
             class=\"absolute w-full h-full object-cover\">

        <div class=\"absolute inset-0 bg-black/50\"></div>

        <div class=\"relative max-w-7xl mx-auto px-6 py-24 text-white\">

            <h1 class=\"text-4xl font-bold\">
                Les Anciens de Saint-Vincent
            </h1>

            <p class=\"mt-4\">
                Le réseau des élèves et anciens élèves du BTS SIO
                et du Bachelor du lycée Saint-Vincent.
            </p>

            ";
        // line 26
        if (((isset($context["nombreAnciens"]) || array_key_exists("nombreAnciens", $context) ? $context["nombreAnciens"] : (function () { throw new RuntimeError('Variable "nombreAnciens" does not exist.', 26, $this->source); })()) >= 50)) {
            // line 27
            yield "                <p>";
            yield (string) $this->escaper->escape((isset($context["nombreAnciens"]) || array_key_exists("nombreAnciens", $context) ? $context["nombreAnciens"] : (function () { throw new RuntimeError('Variable "nombreAnciens" does not exist.', 27, $this->source); })()), "html", null, true);
            yield " anciens élèves déjà dans le réseau</p>
            ";
        }
        // line 29
        yield "
            <a href=\"/inscription\">
                Rejoindre le réseau
            </a>

        </div>

    </section>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home/index.html.twig";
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
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  123 => 29,  117 => 27,  115 => 26,  95 => 9,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Accueil{% endblock %}

{% block body %}

    <section class=\"relative overflow-hidden\">

        <img src=\"{{ asset(\x27images/hero-lycee.jpg\x27) }}\"
             alt=\"\"
             class=\"absolute w-full h-full object-cover\">

        <div class=\"absolute inset-0 bg-black/50\"></div>

        <div class=\"relative max-w-7xl mx-auto px-6 py-24 text-white\">

            <h1 class=\"text-4xl font-bold\">
                Les Anciens de Saint-Vincent
            </h1>

            <p class=\"mt-4\">
                Le réseau des élèves et anciens élèves du BTS SIO
                et du Bachelor du lycée Saint-Vincent.
            </p>

            {% if nombreAnciens >= 50 %}
                <p>{{ nombreAnciens }} anciens élèves déjà dans le réseau</p>
            {% endif %}

            <a href=\"/inscription\">
                Rejoindre le réseau
            </a>

        </div>

    </section>

{% endblock %}", "home/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\home\\index.html.twig");
    }
}
