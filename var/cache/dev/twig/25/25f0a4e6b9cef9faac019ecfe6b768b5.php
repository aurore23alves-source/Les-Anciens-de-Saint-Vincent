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

/* offer/index.html.twig */
class __TwigTemplate_800adf843d8c27d1a785f275666d34af extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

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

        yield "Offres";
        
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
    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <p>";
        // line 13
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["offers"]) || array_key_exists("offers", $context) ? $context["offers"] : (function () { throw new RuntimeError('Variable "offers" does not exist.', 13, $this->source); })())), "html", null, true);
        yield " offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["offers"]) || array_key_exists("offers", $context) ? $context["offers"] : (function () { throw new RuntimeError('Variable "offers" does not exist.', 17, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["offer"]) {
            // line 18
            yield "
                <article>

                    <p>";
            // line 21
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "category", [], "any", false, false, false, 21), "name", [], "any", false, false, false, 21), "html", null, true);
            yield "</p>

                    <h2>";
            // line 23
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "title", [], "any", false, false, false, 23), "html", null, true);
            yield "</h2>

                    <p>";
            // line 25
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "company", [], "any", false, false, false, 25), "name", [], "any", false, false, false, 25), "html", null, true);
            yield "</p>

                    <p>
                        ";
            // line 28
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "department", [], "any", false, false, false, 28), "name", [], "any", false, false, false, 28), "html", null, true);
            yield "
                        (";
            // line 29
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "department", [], "any", false, false, false, 29), "code", [], "any", false, false, false, 29), "html", null, true);
            yield ")
                    </p>

                    <p>";
            // line 32
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "summary", [], "any", false, false, false, 32), "html", null, true);
            yield "</p>

                    ";
            // line 34
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "applicationDeadline", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 35
                yield "                        <p>
                            Candidature avant le
                            ";
                // line 37
                yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "applicationDeadline", [], "any", false, false, false, 37), "d/m/Y"), "html", null, true);
                yield "
                        </p>
                    ";
            }
            // line 40
            yield "
                    <a href=\"/offres/";
            // line 41
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offer"], "id", [], "any", false, false, false, 41), "html", null, true);
            yield "\">
                        Voir l\x27offre
                    </a>

                </article>

            ";
            $context['_iterated'] = true;
        }
        // line 47
        if (!$context['_iterated']) {
            // line 48
            yield "
                <p>Aucune offre ne correspond à votre recherche.</p>

            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['offer'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 52
        yield "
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
        return "offer/index.html.twig";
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
        return array (  185 => 52,  175 => 48,  173 => 47,  162 => 41,  159 => 40,  153 => 37,  149 => 35,  147 => 34,  142 => 32,  136 => 29,  132 => 28,  126 => 25,  121 => 23,  116 => 21,  111 => 18,  106 => 17,  99 => 13,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <p>{{ offers|length }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                <article>

                    <p>{{ offer.category.name }}</p>

                    <h2>{{ offer.title }}</h2>

                    <p>{{ offer.company.name }}</p>

                    <p>
                        {{ offer.department.name }}
                        ({{ offer.department.code }})
                    </p>

                    <p>{{ offer.summary }}</p>

                    {% if offer.applicationDeadline %}
                        <p>
                            Candidature avant le
                            {{ offer.applicationDeadline|date(\x27d/m/Y\x27) }}
                        </p>
                    {% endif %}

                    <a href=\"/offres/{{ offer.id }}\">
                        Voir l\x27offre
                    </a>

                </article>

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}
