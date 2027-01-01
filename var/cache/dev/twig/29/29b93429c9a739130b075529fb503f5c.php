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
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804 extends Template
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

        <form method=\"get\"
              action=\"";
        // line 14
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offer_index");
        yield "\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                ";
        // line 20
        yield (string) $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->render("Input", ["id" => "keyword", "name" => "keyword", "value" => (isset($context["keyword"]) || array_key_exists("keyword", $context) ? $context["keyword"] : (function () { throw new RuntimeError('Variable "keyword" does not exist.', 20, $this->source); })()), "placeholder" => "Rechercher une offre"]);
        yield "
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                ";
        // line 26
        $_v0 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v1 = 'Select';
        $_v2 = ["id" => "category", "name" => "category"];
        $preRendered = $_v0->preRender($_v1, $_v2);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v0->startEmbedComponent($_v1, $_v2, $context, "offer/index.html.twig", 35223934461);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
            $this->load("offer/index.html.twig", 26, "35223934461")->display($embeddedContext, $embeddedBlocks);
            $_v0->finishEmbedComponent();
        }
        // line 40
        yield "            </div>

            <div>
                <label for=\"department\">Département</label>

                ";
        // line 45
        $_v3 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v4 = 'Select';
        $_v5 = ["id" => "department", "name" => "department"];
        $preRendered = $_v3->preRender($_v4, $_v5);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v3->startEmbedComponent($_v4, $_v5, $context, "offer/index.html.twig", 5138358661);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
            $this->load("offer/index.html.twig", 45, "5138358661")->display($embeddedContext, $embeddedBlocks);
            $_v3->finishEmbedComponent();
        }
        // line 59
        yield "            </div>

            <div class=\"self-end\">
                ";
        // line 62
        $_v6 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v7 = 'Button';
        $_v8 = ["type" => "submit"];
        $preRendered = $_v6->preRender($_v7, $_v8);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v6->startEmbedComponent($_v7, $_v8, $context, "offer/index.html.twig", 30022339791);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
            $this->load("offer/index.html.twig", 62, "30022339791")->display($embeddedContext, $embeddedBlocks);
            $_v6->finishEmbedComponent();
        }
        // line 65
        yield "            </div>

        </form>

        <p>";
        // line 69
        yield (string) $this->escaper->escape((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 69, $this->source); })()), "html", null, true);
        yield " offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            ";
        // line 73
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["offers"]) || array_key_exists("offers", $context) ? $context["offers"] : (function () { throw new RuntimeError('Variable "offers" does not exist.', 73, $this->source); })()));
        $context['_iterated'] = false;
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["offer"]) {
            // line 74
            yield "
                ";
            // line 75
            yield from $this->load("offer/_card.html.twig", 75)->unwrap()->yield($context);
            // line 76
            yield "
            ";
            $context['_iterated'] = true;
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        // line 77
        if (!$context['_iterated']) {
            // line 78
            yield "
                <p>Aucune offre ne correspond à votre recherche.</p>

            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['offer'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 82
        yield "
        </div>

        ";
        // line 85
        if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 85, $this->source); })()) > 1)) {
            // line 86
            yield "
            ";
            // line 87
            $_v9 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
            $_v10 = 'Pagination';
            $_v11 = [];
            $preRendered = $_v9->preRender($_v10, $_v11);
            if (null !== $preRendered) {
                yield $preRendered; 
            } else {
                $preRenderEvent = $_v9->startEmbedComponent($_v10, $_v11, $context, "offer/index.html.twig", 15453177541);
                $embeddedContext = $preRenderEvent->getVariables();
                $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
                $this->load("offer/index.html.twig", 87, "15453177541")->display($embeddedContext, $embeddedBlocks);
                $_v9->finishEmbedComponent();
            }
            // line 113
            yield "
        ";
        }
        // line 115
        yield "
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
        return array (  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___35223934461 extends Template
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
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 26
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 26, $this->source); })()), 26);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        yield "<option value=\"0\">Toutes</option>

                    ";
        // line 30
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 30, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 31
            yield "                        <option value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 31), "html", null, true);
            yield "\"
                            ";
            // line 32
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 32) == (isset($context["selectedCategory"]) || array_key_exists("selectedCategory", $context) ? $context["selectedCategory"] : (function () { throw new RuntimeError('Variable "selectedCategory" does not exist.', 32, $this->source); })()))) {
                yield "selected";
            }
            yield ">

                            ";
            // line 34
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 34), "html", null, true);
            yield "

                        </option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 38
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
        return array (  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___5138358661 extends Template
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
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 45
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 45, $this->source); })()), 45);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 47
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        yield "<option value=\"0\">Tous</option>

                    ";
        // line 49
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["departments"]) || array_key_exists("departments", $context) ? $context["departments"] : (function () { throw new RuntimeError('Variable "departments" does not exist.', 49, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["department"]) {
            // line 50
            yield "                        <option value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["department"], "id", [], "any", false, false, false, 50), "html", null, true);
            yield "\"
                            ";
            // line 51
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["department"], "id", [], "any", false, false, false, 51) == (isset($context["selectedDepartment"]) || array_key_exists("selectedDepartment", $context) ? $context["selectedDepartment"] : (function () { throw new RuntimeError('Variable "selectedDepartment" does not exist.', 51, $this->source); })()))) {
                yield "selected";
            }
            yield ">

                            ";
            // line 53
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["department"], "name", [], "any", false, false, false, 53), "html", null, true);
            yield " (";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["department"], "code", [], "any", false, false, false, 53), "html", null, true);
            yield ")

                        </option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['department'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 57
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
        return array (  791 => 57,  778 => 53,  771 => 51,  766 => 50,  762 => 49,  749 => 47,  718 => 45,  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___30022339791 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 62
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 62, $this->source); })()), 62);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 63
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        yield "Rechercher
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
        return array (  1011 => 63,  980 => 62,  791 => 57,  778 => 53,  771 => 51,  766 => 50,  762 => 49,  749 => 47,  718 => 45,  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___15453177541 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 87
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 87, $this->source); })()), 87);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 89
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $_v12 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v13 = 'Pagination:Content';
        $_v14 = [];
        $preRendered = $_v12->preRender($_v13, $_v14);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v12->startEmbedComponent($_v13, $_v14, $context, "offer/index.html.twig", 31480546531);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
            $this->load("offer/index.html.twig", 89, "31480546531")->display($embeddedContext, $embeddedBlocks);
            $_v12->finishEmbedComponent();
        }
        // line 111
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
        return array (  1263 => 111,  1240 => 89,  1209 => 87,  1011 => 63,  980 => 62,  791 => 57,  778 => 53,  771 => 51,  766 => 50,  762 => 49,  749 => 47,  718 => 45,  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___31480546531 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 89
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 89, $this->source); })()), 89);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 91
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(range(1, (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 91, $this->source); })())));
        foreach ($context['_seq'] as $context["_key"] => $context["number"]) {
            // line 92
            yield "
                        ";
            // line 93
            $_v15 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
            $_v16 = 'Pagination:Item';
            $_v17 = [];
            $preRendered = $_v15->preRender($_v16, $_v17);
            if (null !== $preRendered) {
                yield $preRendered; 
            } else {
                $preRenderEvent = $_v15->startEmbedComponent($_v16, $_v17, $context, "offer/index.html.twig", 11144622421);
                $embeddedContext = $preRenderEvent->getVariables();
                $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
                $this->load("offer/index.html.twig", 93, "11144622421")->display($embeddedContext, $embeddedBlocks);
                $_v15->finishEmbedComponent();
            }
            // line 107
            yield "
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['number'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 109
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
        return array (  1521 => 109,  1513 => 107,  1499 => 93,  1496 => 92,  1483 => 91,  1452 => 89,  1263 => 111,  1240 => 89,  1209 => 87,  1011 => 63,  980 => 62,  791 => 57,  778 => 53,  771 => 51,  766 => 50,  762 => 49,  749 => 47,  718 => 45,  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___11144622421 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 93
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 93, $this->source); })()), 93);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 95
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $_v18 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v19 = 'Pagination:Link';
        $_v20 = ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offer_index", ["page" =>         // line 96
(isset($context["number"]) || array_key_exists("number", $context) ? $context["number"] : (function () { throw new RuntimeError('Variable "number" does not exist.', 96, $this->source); })()), "keyword" =>         // line 97
(isset($context["keyword"]) || array_key_exists("keyword", $context) ? $context["keyword"] : (function () { throw new RuntimeError('Variable "keyword" does not exist.', 97, $this->source); })()), "category" =>         // line 98
(isset($context["selectedCategory"]) || array_key_exists("selectedCategory", $context) ? $context["selectedCategory"] : (function () { throw new RuntimeError('Variable "selectedCategory" does not exist.', 98, $this->source); })()), "department" =>         // line 99
(isset($context["selectedDepartment"]) || array_key_exists("selectedDepartment", $context) ? $context["selectedDepartment"] : (function () { throw new RuntimeError('Variable "selectedDepartment" does not exist.', 99, $this->source); })())]), "active" => (        // line 100
(isset($context["number"]) || array_key_exists("number", $context) ? $context["number"] : (function () { throw new RuntimeError('Variable "number" does not exist.', 100, $this->source); })()) == (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 100, $this->source); })()))];
        $preRendered = $_v18->preRender($_v19, $_v20);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v18->startEmbedComponent($_v19, $_v20, $context, "offer/index.html.twig", 28698862311);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
            $this->load("offer/index.html.twig", 95, "28698862311")->display($embeddedContext, $embeddedBlocks);
            $_v18->finishEmbedComponent();
        }
        // line 105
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
        return array (  1769 => 105,  1757 => 100,  1756 => 99,  1755 => 98,  1754 => 97,  1753 => 96,  1741 => 95,  1710 => 93,  1521 => 109,  1513 => 107,  1499 => 93,  1496 => 92,  1483 => 91,  1452 => 89,  1263 => 111,  1240 => 89,  1209 => 87,  1011 => 63,  980 => 62,  791 => 57,  778 => 53,  771 => 51,  766 => 50,  762 => 49,  749 => 47,  718 => 45,  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}


/* offer/index.html.twig */
class __TwigTemplate_a9a1e3711be5e35f60643b908b153804___28698862311 extends Template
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
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        // line 95
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 95, $this->source); })()), 95);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offer/index.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 102
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        yield (string) $this->escaper->escape((isset($context["number"]) || array_key_exists("number", $context) ? $context["number"] : (function () { throw new RuntimeError('Variable "number" does not exist.', 102, $this->source); })()), "html", null, true);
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
        return array (  1992 => 102,  1961 => 95,  1769 => 105,  1757 => 100,  1756 => 99,  1755 => 98,  1754 => 97,  1753 => 96,  1741 => 95,  1710 => 93,  1521 => 109,  1513 => 107,  1499 => 93,  1496 => 92,  1483 => 91,  1452 => 89,  1263 => 111,  1240 => 89,  1209 => 87,  1011 => 63,  980 => 62,  791 => 57,  778 => 53,  771 => 51,  766 => 50,  762 => 49,  749 => 47,  718 => 45,  526 => 38,  515 => 34,  508 => 32,  503 => 31,  499 => 30,  486 => 28,  455 => 26,  261 => 115,  257 => 113,  243 => 87,  240 => 86,  238 => 85,  233 => 82,  223 => 78,  221 => 77,  208 => 76,  206 => 75,  203 => 74,  185 => 73,  178 => 69,  172 => 65,  158 => 62,  153 => 59,  139 => 45,  132 => 40,  118 => 26,  109 => 20,  100 => 14,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Offres{% endblock %}

{% block body %}

    <section class=\"max-w-7xl mx-auto p-6\">

        <h1 class=\"text-3xl font-bold\">Offres</h1>

        <p>Retrouvez les offres relayées par les anciens élèves.</p>

        <form method=\"get\"
              action=\"{{ path(\x27app_offer_index\x27) }}\"
              class=\"grid grid-cols-1 md:grid-cols-4 gap-4 my-6\">

            <div>
                <label for=\"keyword\">Mot-clé</label>

                {{ component(\x27Input\x27, { id: \x27keyword\x27, name: \x27keyword\x27, value: keyword, placeholder: \x27Rechercher une offre\x27 }) }}
            </div>

            <div>
                <label for=\"category\">Catégorie</label>

                {% component \x27Select\x27 with { id: \x27category\x27, name: \x27category\x27 } %}

                    {% block content %}<option value=\"0\">Toutes</option>

                    {% for category in categories %}
                        <option value=\"{{ category.id }}\"
                            {% if category.id == selectedCategory %}selected{% endif %}>

                            {{ category.name }}

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div>
                <label for=\"department\">Département</label>

                {% component \x27Select\x27 with { id: \x27department\x27, name: \x27department\x27 } %}

                    {% block content %}<option value=\"0\">Tous</option>

                    {% for department in departments %}
                        <option value=\"{{ department.id }}\"
                            {% if department.id == selectedDepartment %}selected{% endif %}>

                            {{ department.name }} ({{ department.code }})

                        </option>
                    {% endfor %}

                {% endblock %}{% endcomponent %}
            </div>

            <div class=\"self-end\">
                {% component \x27Button\x27 with { type: \x27submit\x27 } %}
                    {% block content %}Rechercher
                {% endblock %}{% endcomponent %}
            </div>

        </form>

        <p>{{ total }} offres · les plus récentes d’abord</p>

        <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">

            {% for offer in offers %}

                {% include \x27offer/_card.html.twig\x27 %}

            {% else %}

                <p>Aucune offre ne correspond à votre recherche.</p>

            {% endfor %}

        </div>

        {% if totalPages > 1 %}

            {% component \x27Pagination\x27 %}

                {% block content %}{% component \x27Pagination:Content\x27 %}

                    {% block content %}{% for number in 1..totalPages %}

                        {% component \x27Pagination:Item\x27 %}

                            {% block content %}{% component \x27Pagination:Link\x27 with { href: path(\x27app_offer_index\x27, {
                                    page: number,
                                    keyword: keyword,
                                    category: selectedCategory,
                                    department: selectedDepartment
                                }), active: number == page } %}

                                {% block content %}{{ number }}

                            {% endblock %}{% endcomponent %}

                        {% endblock %}{% endcomponent %}

                    {% endfor %}

                {% endblock %}{% endcomponent %}

            {% endblock %}{% endcomponent %}

        {% endif %}

    </section>

{% endblock %}", "offer/index.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\offer\\index.html.twig");
    }
}
