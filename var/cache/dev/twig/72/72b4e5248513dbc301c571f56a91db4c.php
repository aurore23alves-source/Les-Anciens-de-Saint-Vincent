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
class __TwigTemplate_72ff0fef9e755889c325cef6d7f92cf0 extends Template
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

    <p>Nombre d\x27offres trouvées : ";
        // line 38
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["offers"]) || array_key_exists("offers", $context) ? $context["offers"] : (function () { throw new RuntimeError('Variable "offers" does not exist.', 38, $this->source); })())), "html", null, true);
        yield "</p>

    ";
        // line 40
        if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["offers"]) || array_key_exists("offers", $context) ? $context["offers"] : (function () { throw new RuntimeError('Variable "offers" does not exist.', 40, $this->source); })()))) {
            // line 41
            yield "
    <section class=\"max-w-7xl mx-auto p-6\">

        <h2 class=\"text-2xl font-bold\">
            Les dernières offres
        </h2>

        ";
            // line 48
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["offers"]) || array_key_exists("offers", $context) ? $context["offers"] : (function () { throw new RuntimeError('Variable "offers" does not exist.', 48, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["offer"]) {
                // line 49
                yield "
            <article>

                <h3>";
                // line 52
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "title", [], "any", false, false, false, 52), "html", null, true);
                yield "</h3>

                <p>";
                // line 54
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "company", [], "any", false, false, false, 54), "name", [], "any", false, false, false, 54), "html", null, true);
                yield "</p>

                <p>";
                // line 56
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "category", [], "any", false, false, false, 56), "name", [], "any", false, false, false, 56), "html", null, true);
                yield "</p>

                <p>";
                // line 58
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "summary", [], "any", false, false, false, 58), "html", null, true);
                yield "</p>

                <p>";
                // line 60
                yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "publishedAt", [], "any", false, false, false, 60), "d/m/Y"), "html", null, true);
                yield "</p>

            </article>

        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['offer'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 65
            yield "
        <a href=\"/offres\">Voir toutes les offres</a>

    </section>

";
        }
        // line 71
        yield "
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
        return array (  199 => 71,  191 => 65,  179 => 60,  174 => 58,  169 => 56,  164 => 54,  159 => 52,  154 => 49,  150 => 48,  141 => 41,  139 => 40,  134 => 38,  123 => 29,  117 => 27,  115 => 26,  95 => 9,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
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

    <p>Nombre d\x27offres trouvées : {{ offers|length }}</p>

    {% if offers is not empty %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h2 class=\"text-2xl font-bold\">
            Les dernières offres
        </h2>

        {% for offer in offers %}

            <article>

                <h3>{{ offer.title }}</h3>

                <p>{{ offer.company.name }}</p>

                <p>{{ offer.category.name }}</p>

                <p>{{ offer.summary }}</p>

                <p>{{ offer.publishedAt|date(\x27d/m/Y\x27) }}</p>

            </article>

        {% endfor %}

        <a href=\"/offres\">Voir toutes les offres</a>

    </section>

{% endif %}

{% endblock %}", "home/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\home\\index.html.twig");
    }
}
